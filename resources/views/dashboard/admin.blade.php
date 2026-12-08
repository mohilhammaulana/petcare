
@extends('layouts.packages')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="heading">
        <div>
            <p class="eyebrow">Dashboard / Admin</p>

            <h1>Selamat datang, {{ auth()->user()->name }}</h1>

            <p class="muted">
                Role: {{ auth()->user()->role->name }}
            </p>
        </div>
    </div>

    <div class="panel">

        <h2>Fitur tersedia</h2>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">

            {{-- M1 - Master Paket Perawatan --}}
            <a class="btn"
               href="{{ route('admin.care-packages.index') }}">
                Kelola paket perawatan
            </a>

            {{-- M3 - Master Kamar Penitipan --}}
            @if(Route::has('admin.rooms.index'))
                <a class="btn"
                   href="{{ route('admin.rooms.index') }}">
                    Kelola kamar penitipan
                </a>
            @endif

        </div>

        <h2 style="margin-top:24px">
            Modul selanjutnya
        </h2>

        <ul class="featurelist">

            <li>
                Jenis hewan (M2)
                <span class="muted">
                    — dalam pengembangan
                </span>
            </li>

            <li>
                Konfirmasi pemesanan (T2)
                <span class="muted">
                    — dalam pengembangan
                </span>
            </li>

            <li>
                Verifikasi pembayaran (T5)
                <span class="muted">
                    — dalam pengembangan
                </span>
            </li>

            <li>
                Laporan transaksi
                <span class="muted">
                    — dalam pengembangan
                </span>
            </li>

        </ul>

    </div>

@endsection
