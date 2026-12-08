@extends('layouts.packages')
@php($editing = isset($room) && $room->exists)
@section('title', $editing ? 'Edit kamar' : 'Tambah kamar')
@section('content')
<div class="heading"><div><p class="eyebrow">Data master M3</p><h1>{{ $editing ? 'Edit kamar' : 'Tambah kamar' }}</h1><p class="muted">Lengkapi informasi kamar penitipan.</p></div><a class="btn secondary" href="{{ route('admin.rooms.index') }}">Kembali</a></div>
<div class="panel form-panel">@if($animalTypes->isEmpty())<p class="alert error">Tambahkan jenis hewan sebelum membuat kamar.</p>@endif
<form action="{{ $editing ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}" method="POST">@csrf @if($editing)@method('PUT')@endif<div class="form-grid">
<div><label for="code">Kode kamar</label><input id="code" name="code" maxlength="30" value="{{ old('code', $room->code ?? '') }}" placeholder="Contoh: DOG-R04" required>@error('code')<span class="field-error">{{ $message }}</span>@enderror</div>
<div><label for="name">Nama kamar</label><input id="name" name="name" maxlength="150" value="{{ old('name', $room->name ?? '') }}" placeholder="Contoh: Kamar Taman" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
<div><label for="animal_type_id">Jenis hewan</label><select id="animal_type_id" name="animal_type_id" required><option value="">Pilih jenis hewan</option>@foreach($animalTypes as $type)<option value="{{ $type->id }}" @selected((string) old('animal_type_id', $room->animal_type_id ?? '') === (string) $type->id)>{{ $type->name }}</option>@endforeach</select>@error('animal_type_id')<span class="field-error">{{ $message }}</span>@enderror</div>
<div><label for="capacity">Kapasitas</label><input id="capacity" name="capacity" type="number" min="1" max="20" value="{{ old('capacity', $room->capacity ?? 1) }}" required><small class="muted">Maksimal 20 hewan.</small>@error('capacity')<span class="field-error">{{ $message }}</span>@enderror</div>
<div><label for="status">Status kamar</label><select id="status" name="status" required>@foreach(['available' => 'Tersedia', 'occupied' => 'Terisi', 'maintenance' => 'Perawatan'] as $value => $label)<option value="{{ $value }}" @selected(old('status', $room->status ?? 'available') === $value)>{{ $label }}</option>@endforeach</select><small class="muted">Check-in akan mengubah status kamar menjadi Terisi.</small>@error('status')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="wide"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="4" maxlength="5000">{{ old('description', $room->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</div>
<div class="wide actions"><button class="btn" type="submit" @disabled($animalTypes->isEmpty())>Simpan kamar</button><a class="btn secondary" href="{{ route('admin.rooms.index') }}">Batal</a></div>
</div></form></div>
@endsection