@extends('layouts.packages')
@section('title', $room->name)
@section('content')
    <div class="heading">
        <div>
            <p class="eyebrow">Admin / Detail kamar M3</p>
            <h1>{{ $room->name }}</h1>
            <p class="muted">Kode: {{ $room->code }}</p>
        </div>
        <a class="btn secondary" href="{{ route('admin.rooms.index') }}">Kembali</a>
    </div>
    <div class="panel">
        <div class="form-grid">
            <div><h2>Jenis hewan</h2><p>{{ $room->animalType->name }}</p></div>
            <div><h2>Kapasitas</h2><p>{{ $room->capacity }} hewan</p></div>
            <div><h2>Status kamar</h2><p><span class="tag {{ $room->status === 'available' ? '' : 'off' }}">{{ $room->status === 'available' ? 'Tersedia' : ($room->status === 'occupied' ? 'Terisi' : $room->status) }}</span></p></div>
            <div><h2>Terakhir diperbarui</h2><p>{{ $room->updated_at?->format('d/m/Y H:i') ?? '-' }}</p></div>
            <div class="wide"><h2>Deskripsi</h2><p class="preserve">{{ $room->description ?: 'Belum ada deskripsi.' }}</p></div>
            <div class="wide actions">
                <a class="btn" href="{{ route('admin.rooms.edit', $room) }}">Edit kamar</a>
                <a class="btn secondary" href="{{ route('admin.rooms.index') }}">Daftar kamar</a>
            </div>
        </div>
    </div>
@endsection
