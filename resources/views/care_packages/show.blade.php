@extends('layouts.packages')
@section('title', $package->name)
@section('content')
    <div class="heading"><div><p class="eyebrow">{{ $adminView ? 'Admin / Detail paket' : 'Katalog / Detail paket' }}</p><h1>{{ $package->name }}</h1></div><a class="btn secondary" href="{{ $adminView ? route('admin.care-packages.index') : route('packages.catalog') }}">Kembali</a></div>
    <div class="panel detail">
        <div>@include('care_packages.media')</div>
        <div>
            <span class="tag">{{ $package->animalType->name }}</span>
            @if($adminView)<p class="muted">Kode: {{ $package->code }} · {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}</p>@endif
            <p class="price">Rp{{ number_format($package->daily_price, 2, ',', '.') }} <small>/ hari</small></p>
            <h2>Fasilitas</h2><p class="preserve">{{ $package->facilities }}</p>
            <h2>Deskripsi</h2><p class="preserve">{{ $package->description ?: 'Belum ada deskripsi.' }}</p>
            @if($adminView)
                <a class="btn" href="{{ route('admin.care-packages.edit', $package) }}">Edit paket</a>
            @elseif(Route::has('pengguna.bookings.create') && auth()->user()?->hasRole('pengguna'))
                <a class="btn" href="{{ route('pengguna.bookings.create', ['care_package_id' => $package->id]) }}">Pesan paket</a>
            @elseif(auth()->guest())
                <a class="btn" href="{{ route('login') }}">Masuk ke akun</a>
            @else
                <p class="muted">Fitur pemesanan belum tersedia pada tahap ini.</p>
            @endif
        </div>
    </div>
@endsection
