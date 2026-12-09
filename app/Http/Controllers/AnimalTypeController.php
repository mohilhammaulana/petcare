<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnimalTypeController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['search' => ['nullable', 'string', 'max:100']]);
        $search = trim((string) $request->query('search'));
        $animalTypes = AnimalType::query()
            ->when($search, fn ($query) => $query->where(fn ($query) => $query
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->withCount(['carePackages', 'rooms'])
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('animal_types.index', compact('animalTypes', 'search'));
    }

    public function create(): View
    {
        return view('animal_types.form', ['animalType' => new AnimalType()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        AnimalType::create($this->validated($request));

        return redirect()->route('admin.animal-types.index')->with('success', 'Jenis hewan berhasil ditambahkan.');
    }

    public function edit(AnimalType $animalType): View
    {
        return view('animal_types.form', compact('animalType'));
    }

    public function update(Request $request, AnimalType $animalType): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $animalType->update($this->validated($request, $animalType));

        return redirect()->route('admin.animal-types.index')->with('success', 'Jenis hewan berhasil diperbarui.');
    }

    public function destroy(AnimalType $animalType): RedirectResponse
    {
        if ($animalType->carePackages()->exists() || $animalType->rooms()->exists()) {
            return back()->withErrors(['delete' => 'Jenis hewan masih digunakan oleh paket atau kamar.']);
        }

        try {
            DB::transaction(fn () => $animalType->delete());
        } catch (QueryException) {
            return back()->withErrors(['delete' => 'Jenis hewan masih dipakai oleh data lain.']);
        }

        return redirect()->route('admin.animal-types.index')->with('success', 'Jenis hewan berhasil dihapus.');
    }

    private function validated(Request $request, ?AnimalType $animalType = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('animal_types', 'code')->ignore($animalType?->id)],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
