@extends('layouts.packages')
@section('title', 'Kelola Kamar')
@section('content')
    <div class="heading">
        <div>
            <p class="eyebrow">Admin / Data master M3</p>
            <h1>Manajemen kamar</h1>
            <p class="muted">Kelola jenis hewan, kapasitas, dan informasi kamar penitipan.</p>
        </div>
        <div class="actions">
            <a class="btn secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="btn" href="{{ route('admin.rooms.create') }}">+ Tambah kamar</a>
        </div>
    </div>
    <div class="panel">
        <form class="searchbar" action="{{ route('admin.rooms.index') }}" method="GET">
            <label class="sr-only" for="search">Cari kamar</label>
            <input id="search" name="search" type="search" maxlength="100"
                   value="{{ request('search') }}" placeholder="Cari nama atau kode kamar">
            <button class="btn" type="submit">Cari</button>
            @if(request()->filled('search'))
                <a class="btn secondary" href="{{ route('admin.rooms.index') }}">Reset</a>
            @endif
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kamar</th><th>Jenis hewan</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($rooms as $room)
                        <tr>
                            <td><strong>{{ $room->name }}</strong><br><small class="muted">{{ $room->code }}</small></td>
                            <td>{{ $room->animalType->name }}</td>
                            <td>{{ $room->capacity }} hewan</td>
                            <td>
                                <span class="tag {{ $room->status === 'available' ? '' : 'off' }}">
                                    {{ $room->status === 'available' ? 'Tersedia' : ($room->status === 'occupied' ? 'Terisi' : $room->status) }}
                                </span>
                            </td>
                            <td><div class="actions">
                                <a class="btn secondary" href="{{ route('admin.rooms.show', $room) }}">Detail</a>
                                <a class="btn secondary" href="{{ route('admin.rooms.edit', $room) }}">Edit</a>
                                @if($room->status === 'available')
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit">Hapus</button>
                                    </form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada kamar yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rooms->hasPages())
            <nav class="pagination" aria-label="Halaman daftar kamar">
                @if($rooms->onFirstPage())
                    <span class="muted">Sebelumnya</span>
                @else
                    <a class="btn secondary" href="{{ $rooms->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif
                <span class="active" aria-current="page">{{ $rooms->currentPage() }}</span>
                @if($rooms->hasMorePages())
                    <a class="btn secondary" href="{{ $rooms->nextPageUrl() }}" rel="next">Berikutnya</a>
                @else
                    <span class="muted">Berikutnya</span>
                @endif
            </nav>
        @endif
        <p class="muted" style="margin-top:12px">{{ $rooms->total() }} kamar sesuai pencarian · halaman {{ $rooms->currentPage() }} dari {{ $rooms->lastPage() }}</p>
    </div>
    <p class="muted" style="margin-top:16px">Status tersedia berarti kamar tidak sedang ditempati. Ketersediaan tanggal pemesanan tetap diperiksa oleh sistem T1.</p>
@endsection
