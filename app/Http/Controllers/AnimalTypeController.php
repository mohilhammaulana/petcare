<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnimalTypeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $animalTypes = AnimalType::query()
            ->when($search, fn ($query) => $query->where(fn ($query) => $query->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")))
            ->withCount('pets')->orderBy('name')->paginate(10)->withQueryString();
        return view('animal-types.index', compact('animalTypes', 'search'));
    }

    public function create(): View { return view('animal-types.create', ['animalType' => new AnimalType()]); }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $attributes = $this->validated($request);
        AnimalType::create($attributes);
        return redirect()->route('animal-types.index')->with('success', 'Jenis hewan berhasil ditambahkan.');
    }

    public function edit(AnimalType $animalType): View { return view('animal-types.edit', compact('animalType')); }

    public function update(Request $request, AnimalType $animalType): RedirectResponse
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);
        $attributes = $this->validated($request, $animalType);
        $animalType->update($attributes);
        return redirect()->route('animal-types.index')->with('success', 'Jenis hewan berhasil diperbarui.');
    }

    public function destroy(AnimalType $animalType): RedirectResponse
    {
        if ($animalType->pets()->exists()) {
            return back()->withErrors(['delete' => 'Jenis hewan ini sudah digunakan oleh data hewan dan tidak dapat dihapus.']);
        }
        $animalType->delete();
        return redirect()->route('animal-types.index')->with('success', 'Jenis hewan berhasil dihapus.');
    }

    private function validated(Request $request, ?AnimalType $animalType = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9_-]+$/', Rule::unique('animal_types', 'code')->ignore($animalType?->id)],
            'name' => ['required', 'string', 'max:100', Rule::unique('animal_types', 'name')->ignore($animalType?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], ['code.regex' => 'Kode hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.', 'code.unique' => 'Kode jenis hewan sudah digunakan.', 'name.unique' => 'Nama jenis hewan sudah digunakan.']);
    }
}
