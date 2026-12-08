@extends('layouts.packages')
@php($editing = $animalType->exists)
@section('title', $editing ? 'Edit jenis hewan' : 'Tambah jenis hewan')
@section('content')
<div class="heading"><div><p class="eyebrow">Data master M2</p><h1>{{ $editing ? 'Edit jenis hewan' : 'Tambah jenis hewan' }}</h1><p class="muted">Kode, nama jenis hewan, dan deskripsi.</p></div><a class="btn secondary" href="{{ route('admin.animal-types.index') }}">Kembali</a></div>
<div class="panel form-panel"><form action="{{ $editing ? route('admin.animal-types.update', $animalType) : route('admin.animal-types.store') }}" method="POST">@csrf @if($editing)@method('PUT')@endif<div class="form-grid">
<div><label for="code">Kode jenis hewan</label><input id="code" name="code" maxlength="30" value="{{ old('code', $animalType->code) }}" placeholder="Contoh: DOG" required>@error('code')<span class="field-error">{{ $message }}</span>@enderror</div>
<div><label for="name">Nama jenis hewan</label><input id="name" name="name" maxlength="100" value="{{ old('name', $animalType->name) }}" placeholder="Contoh: Anjing" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="wide"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="4" maxlength="5000" placeholder="Informasi singkat tentang jenis hewan">{{ old('description', $animalType->description) }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="wide actions"><button class="btn" type="submit">Simpan jenis hewan</button><a class="btn secondary" href="{{ route('admin.animal-types.index') }}">Batal</a></div>
</div></form></div>
@endsection