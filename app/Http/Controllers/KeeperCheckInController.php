<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KeeperCheckInController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['user', 'room', 'details.carePackage.animalType'])
            ->where('status', Booking::STATUS_CONFIRMED)->orderBy('start_date')->paginate(12);

        return view('keeper.check_ins.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->status === Booking::STATUS_CONFIRMED, 404);
        $booking->load(['user', 'room.animalType', 'details.carePackage.animalType']);

        return view('keeper.check_ins.show', compact('booking'));
    }

    public function store(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'conditions' => ['required', 'array', 'min:1'],
            'conditions.*' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $booking, $data) {
            $room = Room::whereKey($booking->room_id)->lockForUpdate()->firstOrFail();
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ((int) $locked->room_id !== (int) $room->id) {
                throw ValidationException::withMessages(['room' => 'Data kamar berubah. Muat ulang halaman.']);
            }
            if ($locked->status !== Booking::STATUS_CONFIRMED) {
                throw ValidationException::withMessages(['status' => 'Hanya pemesanan terkonfirmasi yang dapat di-check-in.']);
            }

            $today = now('Asia/Jakarta')->toDateString();
            if ($today < $locked->start_date->toDateString() || $today >= $locked->end_date->toDateString()) {
                throw ValidationException::withMessages(['status' => 'Check-in hanya dapat dilakukan dalam rentang tanggal penitipan.']);
            }
            if ($room->status !== 'available' || $room->bookings()->where('id', '!=', $locked->id)
                ->where('status', Booking::STATUS_CHECKED_IN)->exists()) {
                throw ValidationException::withMessages(['room' => 'Kamar belum kosong atau sedang dalam perawatan.']);
            }

            $details = $locked->details()->lockForUpdate()->get();
            $expectedIds = $details->pluck('id')->map(fn ($id) => (int) $id)->sort()->values();
            $submittedIds = collect(array_keys($data['conditions']))->map(fn ($id) => (int) $id)->sort()->values();
            if ($expectedIds->isEmpty() || $expectedIds->all() !== $submittedIds->all()) {
                throw ValidationException::withMessages(['conditions' => 'Kondisi awal harus dicatat untuk setiap hewan pada pemesanan ini.']);
            }

            if ($details->count() > $room->capacity) {
                throw ValidationException::withMessages(['room' => 'Jumlah hewan melebihi kapasitas kamar.']);
            }
            if ($room->hasScheduleConflict($locked->start_date->toDateString(), $locked->end_date->toDateString(), $locked->id)) {
                throw ValidationException::withMessages(['room' => 'Jadwal kamar bertabrakan dengan pemesanan lain.']);
            }

            foreach ($details as $detail) {
                $detail->update(['initial_condition' => trim($data['conditions'][$detail->id])]);
            }
            $locked->update([
                'status' => Booking::STATUS_CHECKED_IN,
                'checked_in_at' => now(),
                'checked_in_by' => $request->user()->id,
            ]);
            $room->update(['status' => 'occupied']);
        }, 3);

        return redirect()->route('keeper.check-ins.index')->with('success', 'Check-in hewan berhasil dicatat.');
    }
}
