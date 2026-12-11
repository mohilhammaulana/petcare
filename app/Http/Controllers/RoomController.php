<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $search = trim((string) $request->query('search'));
        $rooms = Room::query()
            ->with('animalType')
            ->withCount('bookings')
            ->when($search, fn ($query) => $query->where(fn ($query) => $query
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhereHas('animalType', fn ($type) => $type->where('name', 'like', "%{$search}%"))))
            ->orderBy('code')->paginate(10)->withQueryString();

        return view('rooms.index', compact('rooms', 'search'));
    }

    public function create(): View
    {
        return view('rooms.form', ['room' => new Room(), 'animalTypes' => AnimalType::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $data = $this->validated($request);
        if ($data['status'] === 'occupied') {
            throw ValidationException::withMessages(['status' => 'Status terisi hanya dapat dihasilkan oleh check-in.']);
        }
        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room): View
    {
        $room->load('animalType');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        return view('rooms.form', ['room' => $room, 'animalTypes' => AnimalType::orderBy('name')->get()]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $data = $this->validated($request, $room);

        DB::transaction(function () use ($data, $room) {
            $lockedRoom = Room::whereKey($room->id)->lockForUpdate()->firstOrFail();
            $hasBookings = $lockedRoom->bookings()->exists();
            if ($hasBookings && (int) $data['animal_type_id'] !== (int) $lockedRoom->animal_type_id) {
                throw ValidationException::withMessages(['animal_type_id' => 'Jenis hewan tidak dapat diubah karena kamar sudah memiliki riwayat pemesanan.']);
            }

            $occupied = $lockedRoom->bookings()->where('status', Booking::STATUS_CHECKED_IN)->exists();
            if (! $occupied && $data['status'] === 'occupied') {
                throw ValidationException::withMessages(['status' => 'Status terisi hanya dapat dihasilkan oleh check-in.']);
            }
            if ($occupied && $data['status'] !== 'occupied') {
                throw ValidationException::withMessages(['status' => 'Status kamar tidak dapat diubah selama masih ada hewan yang check-in.']);
            }

            if ($data['status'] === 'maintenance' && $lockedRoom->bookings()->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])->exists()) {
                throw ValidationException::withMessages(['status' => 'Kamar memiliki pemesanan aktif dan tidak dapat dipindahkan ke status perawatan.']);
            }

            $peakAnimalCount = $this->peakActiveOccupancy($lockedRoom->id);
            if ($peakAnimalCount > (int) $data['capacity']) {
                throw ValidationException::withMessages(['capacity' => 'Kapasitas tidak dapat lebih kecil dari jumlah hewan pada pemesanan aktif.']);
            }

            $lockedRoom->update($data);
        }, 3);

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->bookings()->exists() || $room->status === 'occupied') {
            return back()->withErrors(['delete' => 'Kamar yang pernah dipakai atau sedang ditempati tidak dapat dihapus.']);
        }

        try {
            $room->delete();
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Kamar masih dipakai oleh data lain.']);
        }

        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'animal_type_id' => ['required', 'integer', Rule::exists('animal_types', 'id')],
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('rooms', 'code')->ignore($room?->id)],
            'name' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', Rule::in(['available', 'occupied', 'maintenance'])],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function peakActiveOccupancy(int $roomId): int
    {
        $events = [];
        $bookings = Booking::withCount('details')->where('room_id', $roomId)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED_IN])->get();

        foreach ($bookings as $booking) {
            $count = (int) $booking->details_count;
            $events[] = [$booking->start_date->toDateString(), $count];
            $events[] = [$booking->end_date->toDateString(), -$count];
        }

        usort($events, fn ($left, $right) => [$left[0], $left[1]] <=> [$right[0], $right[1]]);
        $current = 0;
        $peak = 0;
        foreach ($events as [, $delta]) {
            $current += $delta;
            $peak = max($peak, $current);
        }

        return $peak;
    }
}
