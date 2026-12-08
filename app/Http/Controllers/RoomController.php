<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $rooms = Room::query()->when($search, fn ($query) => $query->where(fn ($query) => $query->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")))
            ->withCount('bookings')->orderBy('code')->paginate(10)->withQueryString();
        return view('rooms.index', compact('rooms', 'search'));
    }

    public function create(): View { return view('rooms.create', ['room' => new Room()]); }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $attributes = $this->validated($request);
        $attributes['is_active'] = $request->boolean('is_active');
        Room::create($attributes);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View { return view('rooms.edit', compact('room')); }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $attributes = $this->validated($request, $room);
        $attributes['is_active'] = $request->boolean('is_active');
        $room->update($attributes);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        return DB::transaction(function () use ($room) {
            $room = Room::whereKey($room->id)->lockForUpdate()->firstOrFail();
            if ($room->bookings()->exists()) {
                return back()->withErrors(['delete' => 'Kamar yang pernah terhubung dengan pemesanan tidak dapat dihapus. Nonaktifkan kamar untuk menghentikan pemakaian baru.']);
            }
            $room->delete();
            return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
        });
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9_-]+$/', Rule::unique('rooms', 'code')->ignore($room?->id)],
            'name' => ['required', 'string', 'max:100'], 'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
