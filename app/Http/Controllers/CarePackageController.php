<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\CarePackage;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CarePackageController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100']);

        $packages = CarePackage::with('animalType')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', "%{$search}%")
                        ->orWhereLike('code', "%{$search}%");
                });
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('care_packages.index', compact('packages'));
    }

    public function create()
    {
        $animalTypes = AnimalType::orderBy('name')->get();

        return view('care_packages.form', compact('animalTypes'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePackage($request);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        try {
            CarePackage::create($data);
        } catch (\Throwable $e) {
            if (! empty($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.care-packages.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function show(CarePackage $carePackage)
    {
        $carePackage->load('animalType');

        return view('care_packages.show', [
            'package' => $carePackage,
            'adminView' => true,
        ]);
    }

    public function edit(CarePackage $carePackage)
    {
        $animalTypes = AnimalType::orderBy('name')->get();

        return view('care_packages.form', [
            'package' => $carePackage,
            'animalTypes' => $animalTypes,
        ]);
    }

    public function update(Request $request, CarePackage $carePackage)
    {
        $data = $this->validatePackage($request, $carePackage);

        unset($data['image']);

        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $this->storeImage($request);
            $data['image'] = $newImage;
        }

        try {
            $oldImage = DB::transaction(function () use ($data, $carePackage) {
                $lockedPackage = CarePackage::whereKey($carePackage->id)
                    ->lockForUpdate()->firstOrFail();

                if ((int) $data['animal_type_id'] !== (int) $lockedPackage->animal_type_id
                    && $lockedPackage->bookingDetails()->exists()) {
                    throw ValidationException::withMessages([
                        'animal_type_id' => 'Jenis hewan tidak dapat diubah karena paket sudah digunakan dalam pemesanan.',
                    ]);
                }

                $previousImage = $lockedPackage->image;
                $lockedPackage->update($data);

                return $previousImage;
            }, 3);
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.care-packages.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(CarePackage $carePackage)
    {
        $image = $carePackage->image;

        try {
            $carePackage->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23503'
                || ($e->errorInfo[0] ?? null) === '23503'
                || (($e->errorInfo[0] ?? null) === '23000'
                    && str_contains($e->getMessage(), 'FOREIGN KEY constraint failed'))) {
                return back()->withErrors([
                    'delete' => 'Paket sudah digunakan dalam transaksi dan tidak dapat dihapus.',
                ]);
            }

            throw $e;
        }

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.care-packages.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    public function catalog(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100']);

        $packages = CarePackage::with('animalType')
            ->where('is_active', true)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($q) use ($search) {
                    $q->whereLike('name', "%{$search}%")
                        ->orWhereLike('code', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('care_packages.catalog', compact('packages'));
    }

    public function catalogShow(CarePackage $carePackage)
    {
        abort_unless($carePackage->is_active, 404);

        $carePackage->load('animalType');

        return view('care_packages.show', [
            'package' => $carePackage,
            'adminView' => false,
        ]);
    }

    private function validatePackage(
        Request $request,
        ?CarePackage $package = null
    ): array {
        $uniqueCode = Rule::unique('care_packages', 'code');

        if ($package) {
            $uniqueCode->ignore($package->id);
        }

        return $request->validate([
            'animal_type_id' => 'required|exists:animal_types,id',
            'code' => ['required', 'string', 'max:30', $uniqueCode],
            'name' => 'required|string|max:150',
            'daily_price' => 'required|numeric|min:1|max:999999999999|decimal:0,2',
            'facilities' => 'required|string|max:5000',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'required|boolean',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'code.unique' => 'Kode paket sudah digunakan.',
            'animal_type_id.exists' => 'Jenis hewan tidak tersedia.',
            'daily_price.min' => 'Harga harus lebih dari nol.',
            'daily_price.numeric' => 'Harga harus berupa angka.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG atau WEBP.',
        ]);
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')
            ->store('care-packages', 'public');

        if (! $path) {
            throw ValidationException::withMessages([
                'image' => 'Foto gagal disimpan.',
            ]);
        }

        return $path;
    }
}
