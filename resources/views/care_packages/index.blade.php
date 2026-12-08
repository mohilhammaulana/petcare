@extends('layouts.packages')
@section('title', 'Kelola Paket')
@section('content')
    <div class="heading">
        <div><p class="eyebrow">Admin / Data master M1</p><h1>Paket perawatan</h1><p class="muted">Kelola harga, fasilitas, jenis hewan dan ketersediaan paket.</p></div>
        <a class="btn" href="{{ route('admin.care-packages.create') }}">+ Tambah paket</a>
    </div>
    <div class="panel">
        <form class="searchbar" action="{{ route('admin.care-packages.index') }}" method="GET">
            <label class="sr-only" for="search">Cari paket</label>
            <input id="search" name="search" type="search" maxlength="100" value="{{ request('search') }}" placeholder="Cari nama atau kode paket">
            <button class="btn" type="submit">Cari</button>
            @if(request()->filled('search'))<a class="btn secondary" href="{{ route('admin.care-packages.index') }}">Reset</a>@endif
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Paket</th><th>Jenis hewan</th><th>Harga / hari</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($packages as $package)
                        <tr>
                            <td><div class="namecell">@include('care_packages.media', ['class' => 'thumb'])<div><strong>{{ $package->name }}</strong><br><small class="muted">{{ $package->code }}</small></div></div></td>
                            <td>{{ $package->animalType->name }}</td>
                            <td>Rp{{ number_format($package->daily_price, 2, ',', '.') }}</td>
                            <td><span class="tag {{ $package->is_active ? '' : 'off' }}">{{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><div class="actions">
                                <a class="btn secondary" href="{{ route('admin.care-packages.show', $package) }}">Detail</a>
                                <a class="btn secondary" href="{{ route('admin.care-packages.edit', $package) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.care-packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada paket yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $packages->links('care_packages.pagination') }}
    </div>
@endsection
