<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetController extends Controller
{
    public function index(Request $request): View
    {
        $pets = $request->user()->pets()->with('animalType')->withCount('bookings')->orderBy('name')->paginate(10);
        return view('pets.index', compact('pets'));
    }

    public function create(): View
    {
        return view('pets.create', ['pet' => new Pet(), 'animalTypes' => AnimalType::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->pets()->create($this->validated($request));
        return redirect()->route('pets.index')->with('success', 'Profil hewan berhasil ditambahkan.');
    }

    public function edit(Request $request, Pet $pet): View
    {
        $pet = $request->user()->pets()->findOrFail($pet->id);
        return view('pets.edit', ['pet' => $pet, 'animalTypes' => AnimalType::orderBy('name')->get()]);
    }

    public function update(Request $request, Pet $pet): RedirectResponse
    {
        $pet = $request->user()->pets()->findOrFail($pet->id);
        $pet->update($this->validated($request));
        return redirect()->route('pets.index')->with('success', 'Profil hewan berhasil diperbarui.');
    }

    public function destroy(Request $request, Pet $pet): RedirectResponse
    {
        $pet = $request->user()->pets()->findOrFail($pet->id);
        return DB::transaction(function () use ($pet) {
            if ($pet->bookings()->exists()) {
                return back()->withErrors(['delete' => 'Hewan yang sudah memiliki riwayat pemesanan tidak dapat dihapus.']);
            }
            $pet->delete();
            return redirect()->route('pets.index')->with('success', 'Profil hewan berhasil dihapus.');
        });
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'animal_type_id' => ['required', 'integer', Rule::exists('animal_types', 'id')],
            'name' => ['required', 'string', 'max:100'], 'breed' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'], 'care_notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
