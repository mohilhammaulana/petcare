@extends('layouts.packages')
@section('title', 'Katalog Paket')
@section('content')
    <div class="hero"><p class="eyebrow">PetCare / Paket perawatan</p><h1>Perawatan terbaik untuk sahabatmu.</h1><p class="muted">Temukan paket penitipan sesuai jenis hewan, fasilitas dan kebutuhanmu.</p></div>
    <form class="searchbar" action="{{ route('packages.catalog') }}" method="GET">
        <label class="sr-only" for="search">Cari paket</label><input id="search" name="search" type="search" maxlength="100" value="{{ request('search') }}" placeholder="Cari nama atau kode paket">
        <button class="btn" type="submit">Cari paket</button>
        @if(request()->filled('search'))<a class="btn secondary" href="{{ route('packages.catalog') }}">Reset</a>@endif
    </form>
    <div class="grid">
        @forelse($packages as $package)
            <article class="package">@include('care_packages.media')<div class="package-body"><span class="tag">{{ $package->animalType->name }}</span><h3>{{ $package->name }}</h3><p class="muted">{{ \Illuminate\Support\Str::limit($package->facilities, 100) }}</p><p class="price">Rp{{ number_format($package->daily_price, 2, ',', '.') }} <small>/ hari</small></p><a class="btn" href="{{ route('packages.show', $package) }}">Lihat paket</a></div></article>
        @empty
            <p class="empty wide">Belum ada paket aktif yang sesuai dengan pencarian.</p>
        @endforelse
    </div>
    {{ $packages->links('care_packages.pagination') }}
@endsection
