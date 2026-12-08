<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\AnimalType;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $rooms = Room::with('animalType')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', "%{$search}%")
                      ->orWhereLike('code', "%{$search}%");
                });
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $animalTypes = AnimalType::orderBy('name')->get();

        return view('rooms.form', compact('animalTypes'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRoom($request);

        $data['status'] = 'available';

        Room::create($data);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load('animalType');

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $animalTypes = AnimalType::orderBy('name')->get();

        return view('rooms.form', compact(
            'room',
            'animalTypes'
        ));
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validateRoom($request, $room);

        DB::transaction(function () use ($data, $room) {

            $lockedRoom = Room::whereKey($room->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasBooking = Booking::where(
                'room_id',
                $lockedRoom->id
            )->exists();

            if (
                $hasBooking &&
                (int) $data['animal_type_id'] !==
                (int) $lockedRoom->animal_type_id
            ) {
                throw ValidationException::withMessages([
                    'animal_type_id' =>
                        'Jenis hewan tidak dapat diubah karena kamar sudah digunakan dalam pemesanan.',
                ]);
            }

            $hasActiveBooking = Booking::where(
                'room_id',
                $lockedRoom->id
            )->whereIn('status', [
                'pending',
                'confirmed',
                'checked_in',
            ])->exists();

            if (
                ($hasActiveBooking || $lockedRoom->status === 'occupied') &&
                (int) $data['capacity'] < $lockedRoom->capacity
            ) {
                throw ValidationException::withMessages([
                    'capacity' =>
                        'Kapasitas tidak dapat dikurangi selama masih ada pemesanan aktif atau kamar sedang ditempati.',
                ]);
            }

            $lockedRoom->update($data);

        }, 3);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        try {
            DB::transaction(function () use ($room) {

                $lockedRoom = Room::whereKey($room->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $hasBooking = Booking::where(
                    'room_id',
                    $lockedRoom->id
                )->exists();

                if (
                    $hasBooking ||
                    $lockedRoom->status === 'occupied'
                ) {
                    throw ValidationException::withMessages([
                        'delete' =>
                            'Kamar sudah digunakan atau sedang ditempati sehingga tidak dapat dihapus.',
                    ]);
                }

                $lockedRoom->delete();

            }, 3);

        } catch (QueryException $e) {

            $sqlState = (string) (
                $e->errorInfo[0] ?? $e->getCode()
            );

            if (
                $sqlState === '23503' ||
                (
                    $sqlState === '23000' &&
                    str_contains(
                        $e->getMessage(),
                        'FOREIGN KEY constraint failed'
                    )
                )
            ) {
                return back()->withErrors([
                    'delete' =>
                        'Kamar masih digunakan oleh data lain.',
                ]);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    private function validateRoom(
        Request $request,
        ?Room $room = null
    ): array {

        $uniqueCode = Rule::unique('rooms', 'code');

        if ($room) {
            $uniqueCode->ignore($room->id);
        }

        return $request->validate([
            'animal_type_id' => [
                'required',
                'integer',
                'exists:animal_types,id',
            ],
            'code' => [
                'required',
                'string',
                'max:30',
                $uniqueCode,
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:20',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ], [
            'required' =>
                'Kolom :attribute wajib diisi.',
            'animal_type_id.exists' =>
                'Jenis hewan tidak tersedia.',
            'code.unique' =>
                'Kode kamar sudah digunakan.',
            'capacity.integer' =>
                'Kapasitas harus berupa bilangan bulat.',
            'capacity.min' =>
                'Kapasitas minimal 1 hewan.',
            'capacity.max' =>
                'Kapasitas maksimal 20 hewan.',
        ]);
    }
}
