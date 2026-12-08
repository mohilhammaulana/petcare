<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'status' => ['nullable', 'in:pending,confirmed,rejected,checked_in'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim((string) $request->query('search'));
        $bookings = Booking::with(['user', 'room.animalType', 'details.carePackage.animalType', 'reviewer'])
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->query('status')))
            ->when($search, fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->where('booking_code', 'like', "%{$search}%")
                ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('details', fn (Builder $details) => $details->where('pet_name', 'like', "%{$search}%"))))
            ->latest()->paginate(12)->withQueryString();

        return view('admin.bookings.index', ['bookings' => $bookings, 'status' => $request->query('status'), 'search' => $search]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'room.animalType', 'details.carePackage.animalType', 'reviewer', 'keeper']);
        $animalCount = $booking->details->count();
        $reservedElsewhere = 0;
        if ($booking->room) {
            $reservedElsewhere = BookingDetail::whereHas('booking', fn (Builder $query) => $query
                ->where('room_id', $booking->room_id)
                ->where('id', '<>', $booking->id)
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->where('start_date', '<', $booking->end_date->toDateString())
                ->where('end_date', '>', $booking->start_date->toDateString()))->count();
        }
        $roomAvailable = $booking->room
            && $booking->room->status !== 'maintenance'
            && $reservedElsewhere + $animalCount <= $booking->room->capacity;

        return view('admin.bookings.show', compact('booking', 'animalCount', 'reservedElsewhere', 'roomAvailable'));
    }

    public function confirm(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages(['status' => 'Pemesanan ini sudah diproses dan tidak dapat diproses ulang.']);
            }

            $room = Room::whereKey($locked->room_id)->lockForUpdate()->first();
            if (! $room || $room->status === 'maintenance') {
                throw ValidationException::withMessages(['room' => 'Kamar tidak tersedia atau sedang dalam perawatan.']);
            }

            $details = $locked->details()->with('carePackage')->lockForUpdate()->get();
            if ($details->isEmpty()) {
                throw ValidationException::withMessages(['booking' => 'Pemesanan tidak memiliki data hewan.']);
            }
            if ($details->contains(fn ($detail) => (int) $detail->carePackage->animal_type_id !== (int) $room->animal_type_id)) {
                throw ValidationException::withMessages(['room' => 'Jenis hewan pada paket tidak sesuai dengan jenis kamar.']);
            }

            $otherAnimals = BookingDetail::whereHas('booking', fn (Builder $query) => $query
                ->where('room_id', $room->id)
                ->where('id', '<>', $locked->id)
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->where('start_date', '<', $locked->end_date->toDateString())
                ->where('end_date', '>', $locked->start_date->toDateString()))->count();
            if ($otherAnimals + $details->count() > $room->capacity) {
                throw ValidationException::withMessages(['room' => 'Kapasitas kamar tidak mencukupi untuk tanggal pemesanan ini.']);
            }

            $locked->update([
                'status' => Booking::STATUS_CONFIRMED,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        }, 3);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Pemesanan berhasil dikonfirmasi.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking) {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages(['status' => 'Pemesanan ini sudah diproses dan tidak dapat diproses ulang.']);
            }

            $locked->update([
                'status' => Booking::STATUS_REJECTED,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        }, 3);

        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Pemesanan berhasil ditolak.');
    }
}
