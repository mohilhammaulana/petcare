<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\CarePackage;
use App\Models\Room;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Menampilkan riwayat pemesanan pengguna
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['room.animalType'])
            ->withCount('details')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    // Menampilkan form pemesanan
    public function create(Request $request)
    {
        $packages = CarePackage::with('animalType')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $rooms = Room::with('animalType')->whereIn('status', ['available', 'occupied'])
            ->orderBy('name')
            ->get();

        $selectedPackageId = $request->integer('care_package_id');

        return view('bookings.create', compact(
            'packages',
            'rooms',
            'selectedPackageId'
        ));
    }

    // Menyimpan transaksi pemesanan
    public function store(Request $request)
    {
        $today = now('Asia/Jakarta')->toDateString();

        // 1. Validasi input pengguna
        $data = $request->validate([
            'room_id' => [
                'required',
                'integer',
                'exists:rooms,id',
            ],

            'start_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $today,
            ],

            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after:start_date',
            ],

            'pets' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'pets.*.care_package_id' => [
                'required',
                'integer',
                'exists:care_packages,id',
            ],

            'pets.*.pet_name' => [
                'required',
                'string',
                'max:150',
            ],

            'pets.*.pet_age' => [
                'nullable',
                'integer',
                'min:0',
                'max:600',
            ],

            'pets.*.special_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // 2. Menghitung durasi penitipan
        $startDate = CarbonImmutable::parse(
            $data['start_date'],
            'Asia/Jakarta'
        );

        $endDate = CarbonImmutable::parse(
            $data['end_date'],
            'Asia/Jakarta'
        );

        $duration = (int) $startDate->diffInDays($endDate);

        if ($duration < 1 || $duration > 365) {
            throw ValidationException::withMessages([
                'end_date' => 'Durasi penitipan harus antara 1 dan 365 hari.',
            ]);
        }

        // 3. Memulai transaksi database
        $booking = DB::transaction(function () use (
            $data,
            $request,
            $duration
        ) {
            // Mengunci data kamar selama transaksi
            $room = Room::whereKey($data['room_id'])
                ->lockForUpdate()
                ->first();

            if (!$room) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar tidak ditemukan.',
                ]);
            }

            if (! in_array($room->status, ['available', 'occupied'], true)) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar sedang tidak menerima pemesanan.',
                ]);
            }

            // 4. Memeriksa kapasitas kamar
            if (count($data['pets']) > $room->capacity) {
                throw ValidationException::withMessages([
                    'pets' => 'Jumlah hewan melebihi kapasitas kamar.',
                ]);
            }

            // 5. Memeriksa hewan yang belum diambil
            $hasOverduePet = Booking::where('room_id', $room->id)
                ->where('status', 'checked_in')
                ->whereDate(
                    'end_date',
                    '<=',
                    now('Asia/Jakarta')->toDateString()
                )
                ->exists();

            if ($hasOverduePet) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar masih ditempati hewan yang belum diambil. Silakan pilih kamar lain.',
                ]);
            }

            // 6. Memeriksa total hewan pada jadwal yang bertumpang tindih.
            $reservedAnimals = BookingDetail::whereHas('booking', function ($query) use ($room, $data) {
                $query->where('room_id', $room->id)
                    ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                    ->where('start_date', '<', $data['end_date'])
                    ->where('end_date', '>', $data['start_date']);
            })->count();

            if ($reservedAnimals + count($data['pets']) > $room->capacity) {
                throw ValidationException::withMessages([
                    'room_id' => 'Kapasitas kamar tidak cukup pada tanggal tersebut. Pilih kamar atau tanggal lain.',
                ]);
            }

            // 7. Mengambil paket dari database
            $packageIds = collect($data['pets'])
                ->pluck('care_package_id')
                ->unique()
                ->values();

            $packages = CarePackage::whereIn('id', $packageIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $details = [];
            $totalCents = 0;

            // 8. Memeriksa paket dan menghitung harga
            foreach ($data['pets'] as $index => $pet) {

                $package = $packages->get(
                    $pet['care_package_id']
                );

                // Memeriksa ketersediaan paket
                if (!$package || !$package->is_active) {
                    throw ValidationException::withMessages([
                        "pets.$index.care_package_id" =>
                            'Paket perawatan tidak tersedia.',
                    ]);
                }

                // Jenis paket harus sesuai dengan kamar
                if (
                    (int) $package->animal_type_id !==
                    (int) $room->animal_type_id
                ) {
                    throw ValidationException::withMessages([
                        "pets.$index.care_package_id" =>
                            'Jenis hewan pada paket tidak sesuai dengan kamar.',
                    ]);
                }

                // Perhitungan dalam satuan 1/100 rupiah
                $priceCents = $this->toCents(
                    $package->daily_price
                );

                $subtotalCents = $priceCents * $duration;

                $totalCents += $subtotalCents;

                // Menyiapkan data detail
                $details[] = [
                    'care_package_id' => $package->id,
                    'pet_name' => $pet['pet_name'],
                    'pet_age' => $pet['pet_age'] ?? null,
                    'daily_price' => $package->daily_price,
                    'duration' => $duration,
                    'subtotal' => $this->fromCents(
                        $subtotalCents
                    ),
                    'special_notes' =>
                        $pet['special_notes'] ?? null,
                ];
            }

            // Memastikan total sesuai kapasitas decimal(14,2)
            if ($totalCents > 99999999999999) {
                throw ValidationException::withMessages([
                    'pets' => 'Total pemesanan melebihi batas sistem.',
                ]);
            }

            // 9. Menyimpan header pemesanan
            $booking = Booking::create([
                'booking_code' => 'BOOK-' . Str::uuid(),
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_price' => $this->fromCents(
                    $totalCents
                ),
                'status' => 'pending',
            ]);

            // 10. Menyimpan seluruh detail hewan
            $booking->details()->createMany($details);

            return $booking;

        }, 3);

        // 11. Mengarahkan pengguna ke detail pemesanan
        return redirect()
            ->route('pengguna.bookings.show', $booking)
            ->with(
                'success',
                'Pemesanan berhasil diajukan. Silakan tunggu konfirmasi Admin.'
            );
    }

    // Menampilkan detail pemesanan
    public function show(Request $request, Booking $booking)
    {
        // Pengguna hanya dapat membuka pemesanan sendiri
        abort_unless(
            (int) $booking->user_id ===
            (int) $request->user()->id,
            403
        );

        $booking->load([
            'room.animalType',
            'details.carePackage.animalType',
            'reviewer',
            'keeper',
        ]);

        return view('bookings.show', compact('booking'));
    }

    // Mengubah harga desimal menjadi bilangan bulat
    private function toCents($value): int
    {
        $parts = explode('.', (string) $value, 2);

        return ((int) $parts[0] * 100)
            + (int) str_pad(
                $parts[1] ?? '',
                2,
                '0'
            );
    }

    // Mengubah bilangan bulat menjadi harga desimal
    private function fromCents(int $value): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($value, 100),
            $value % 100
        );
    }
}
