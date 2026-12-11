<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Checkout;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan pemesanan yang hewannya masih dititipkan
    public function index()
    {
        $bookings = Booking::with(['user', 'room.animalType', 'details'])
            ->where('status', Booking::STATUS_CHECKED_IN)
            ->orderBy('end_date')
            ->paginate(10);

        return view('checkouts.index', compact('bookings'));
    }

    // Menampilkan form check-out untuk satu pemesanan
    public function create(Booking $booking)
    {
        if ($booking->status !== Booking::STATUS_CHECKED_IN) {
            return redirect()
                ->route('keeper.checkouts.index')
                ->withErrors([
                    'booking' => 'Pemesanan ini tidak berstatus dititipkan, sehingga belum bisa di-check-out.',
                ]);
        }

        $booking->load([
            'user',
            'room.animalType',
            'details.carePackage',
        ]);

        return view('checkouts.create', compact('booking'));
    }

    // Menyimpan transaksi check-out
    public function store(Request $request, Booking $booking)
    {
        // 1. Validasi input Keeper
        $data = $request->validate([
            'final_condition' => ['required', 'string', 'min:3', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // 2. Satu transaksi database: semua berhasil atau semua dibatalkan
        DB::transaction(function () use ($data, $request, $booking) {

            // Urutan penguncian sama dengan T3: kamar -> pemesanan.
            // Urutan yang seragam mencegah dua proses saling menunggu (deadlock).
            // room_id pada pemesanan tidak pernah berubah, jadi aman dibaca
            // sebelum pemesanannya sendiri dikunci.
            $room = Room::whereKey($booking->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci pemesanan lalu memeriksa ulang statusnya,
            // supaya klik ganda tidak membuat dua check-out
            $locked = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Booking::STATUS_CHECKED_IN) {
                throw ValidationException::withMessages([
                    'booking' => 'Pemesanan ini sudah di-check-out atau belum di-check-in.',
                ]);
            }

            // Kamar yang terkunci harus kamar milik pemesanan ini
            if ((int) $locked->room_id !== (int) $room->id) {
                throw ValidationException::withMessages([
                    'booking' => 'Data kamar pemesanan tidak konsisten.',
                ]);
            }

            // 3. Mencatat check-out beserta Keeper dan waktunya
            Checkout::create([
                'booking_id' => $locked->id,
                'keeper_id' => $request->user()->id,
                'checked_out_at' => now(),
                'final_condition' => $data['final_condition'],
                'notes' => $data['notes'] ?? null,
            ]);

            // 4. Mengubah status pemesanan
            $locked->update(['status' => Booking::STATUS_CHECKED_OUT]);

            // 5. Mengubah status kamar menjadi available,
            // kecuali masih ada hewan lain di kamar yang sama
            $stillOccupied = Booking::where('room_id', $room->id)
                ->where('status', Booking::STATUS_CHECKED_IN)
                ->exists();

            if (! $stillOccupied) {
                $room->update(['status' => 'available']);
            }
        }, 3);

        return redirect()
            ->route('keeper.checkouts.index')
            ->with('success', 'Check-out berhasil dicatat. Pemesanan kini menunggu pembayaran.');
    }
}
