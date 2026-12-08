<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));
        $bookings = Booking::query()->with(['customer', 'pet.animalType', 'room'])
            ->when(in_array($status, [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED, Booking::STATUS_REJECTED], true), fn ($query) => $query->where('status', $status))
            ->when($search, fn ($query) => $query->where(fn ($query) => $query
                ->whereHas('customer', fn ($customer) => $customer->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('pet', fn ($pet) => $pet->where('name', 'like', "%{$search}%"))))
            ->latest()->paginate(12)->withQueryString();
        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['customer', 'pet.animalType', 'room', 'reviewer']);
        $availableRooms = Room::query()->where('is_active', true)
            ->whereDoesntHave('bookings', fn ($query) => $query->where('status', Booking::STATUS_CONFIRMED)
                ->where('check_in', '<', $booking->check_out->toDateString())
                ->where('check_out', '>', $booking->check_in->toDateString()))
            ->orderBy('code')->get();
        return view('admin.bookings.show', compact('booking', 'availableRooms'));
    }

    public function confirm(Request $request, Booking $booking): RedirectResponse
    {
        $attributes = $request->validate(['room_id' => ['required', 'integer', Rule::exists('rooms', 'id')->where('is_active', true)]]);
        DB::transaction(function () use ($booking, $request, $attributes) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($lockedBooking->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages(['status' => 'Pemesanan ini sudah diproses dan tidak dapat diproses ulang.']);
            }
            $room = Room::whereKey($attributes['room_id'])->where('is_active', true)->lockForUpdate()->first();
            if (! $room) {
                throw ValidationException::withMessages(['room_id' => 'Kamar ini tidak aktif atau sudah tidak tersedia.']);
            }
            $overlappingBooking = Booking::where('room_id', $room->id)->where('status', Booking::STATUS_CONFIRMED)
                ->where('check_in', '<', $lockedBooking->check_out->toDateString())
                ->where('check_out', '>', $lockedBooking->check_in->toDateString())
                ->lockForUpdate()->first();
            if ($overlappingBooking) {
                throw ValidationException::withMessages(['room_id' => 'Kamar telah dipesan pada rentang tanggal ini. Pilih kamar lain.']);
            }
            $lockedBooking->update([
                'room_id' => $room->id, 'status' => Booking::STATUS_CONFIRMED,
                'reviewed_by' => $request->user()->id, 'reviewed_at' => now(),
            ]);
        });
        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Pemesanan berhasil dikonfirmasi.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($booking, $request) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($lockedBooking->status !== Booking::STATUS_PENDING) {
                throw ValidationException::withMessages(['status' => 'Pemesanan ini sudah diproses dan tidak dapat diproses ulang.']);
            }
            $lockedBooking->update(['status' => Booking::STATUS_REJECTED, 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        });
        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Pemesanan berhasil ditolak.');
    }
}
