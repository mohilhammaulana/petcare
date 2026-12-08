@extends('layouts.packages')
@php($editing = isset($package))
@section('title', $editing ? 'Edit Paket' : 'Tambah Paket')
@section('content')
    <div class="heading"><div><p class="eyebrow">Admin / M1</p><h1>{{ $editing ? 'Edit paket' : 'Tambah paket' }}</h1></div><a class="btn secondary" href="{{ route('admin.care-packages.index') }}">Kembali</a></div>
    <div class="panel">
        @if($animalTypes->isEmpty())<p class="alert error">Belum ada jenis hewan. Jalankan AnimalTypeSeeder atau tambahkan jenis hewan melalui M2.</p>@endif
        <form action="{{ $editing ? route('admin.care-packages.update', $package) : route('admin.care-packages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($editing) @method('PUT') @endif
            <div class="form-grid">
                <div><label for="code">Kode paket</label><input id="code" name="code" maxlength="30" value="{{ old('code', $package->code ?? '') }}" required></div>
                <div><label for="name">Nama paket</label><input id="name" name="name" maxlength="150" value="{{ old('name', $package->name ?? '') }}" required></div>
                <div><label for="animal_type_id">Jenis hewan</label><select id="animal_type_id" name="animal_type_id" required><option value="">Pilih jenis hewan</option>@foreach($animalTypes as $type)<option value="{{ $type->id }}" @selected((string) old('animal_type_id', $package->animal_type_id ?? '') === (string) $type->id)>{{ $type->name }}</option>@endforeach</select></div>
                <div><label for="daily_price">Harga per hari (Rp)</label><input type="number" id="daily_price" name="daily_price" min="1" max="999999999999" step="0.01" value="{{ old('daily_price', $package->daily_price ?? '') }}" required></div>
                <div class="wide"><label for="facilities">Fasilitas</label><textarea id="facilities" name="facilities" rows="3" maxlength="5000" required>{{ old('facilities', $package->facilities ?? '') }}</textarea></div>
                <div class="wide"><label for="description">Deskripsi (opsional)</label><textarea id="description" name="description" rows="4" maxlength="5000">{{ old('description', $package->description ?? '') }}</textarea></div>
                <div><label for="image">Foto paket (opsional)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"><small class="muted">JPG, PNG, WEBP · maksimal 2 MB. Kosongkan jika foto lama tidak diubah.</small>@if($editing && $package->image)<div style="margin-top:10px;max-width:180px">@include('care_packages.media')</div>@endif</div>
                <div><label for="is_active">Status</label><select id="is_active" name="is_active" required><option value="1" @selected((string) old('is_active', (int) ($package->is_active ?? true)) === '1')>Aktif</option><option value="0" @selected((string) old('is_active', (int) ($package->is_active ?? true)) === '0')>Nonaktif</option></select></div>
                <div class="wide actions"><button type="submit" class="btn">Simpan paket</button><a class="btn secondary" href="{{ route('admin.care-packages.index') }}">Batal</a></div>
            </div>
        </form>
    </div>
@endsection
