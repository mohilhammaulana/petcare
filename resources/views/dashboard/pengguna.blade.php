@extends('layouts.packages')
@section('title', 'Dashboard Pengguna')
@section('content')
    <div class="heading"><div><p class="eyebrow">Dashboard / Pengguna</p><h1>Selamat datang, {{ auth()->user()->name }}</h1><p class="muted">Role: {{ auth()->user()->role->name }}</p></div></div>
    <div class="panel"><h2>Fitur tersedia</h2><a class="btn" href="{{ route('packages.catalog') }}">Lihat katalog paket</a><h2 style="margin-top:24px">Modul selanjutnya</h2><ul class="featurelist"><li>Pemesanan (T1) <span class="muted">— dalam pengembangan</span></li>
<li>Status penitipan <span class="muted">— dalam pengembangan</span></li>
<li>Pembayaran (T5) <span class="muted">— dalam pengembangan</span></li>
<li>Riwayat transaksi <span class="muted">— dalam pengembangan</span></li>
</ul></div>

<div style="
    background: white;
    padding: 24px;
    border-radius: 16px;
    margin-top: 24px;
    border: 1px solid #dce8e6;
">

    <h2 style="color: #134e4a;">
        Layanan Perawatan Hewan
    </h2>

    <p>
        Pilih paket perawatan dan pantau
        status pemesanan hewanmu.
    </p>

    <div style="
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    ">

        <a href="{{ route('packages.catalog') }}"
           style="
               background: #0d9488;
               color: white;
               padding: 12px 20px;
               border-radius: 8px;
               text-decoration: none;
           ">
            Lihat Katalog Paket
        </a>

        <a href="{{ route('pengguna.bookings.create') }}"
           style="
               background: #134e4a;
               color: white;
               padding: 12px 20px;
               border-radius: 8px;
               text-decoration: none;
           ">
            Buat Pemesanan
        </a>

        <a href="{{ route('pengguna.bookings.index') }}"
           style="
               border: 1px solid #0d9488;
               color: #0d9488;
               padding: 12px 20px;
               border-radius: 8px;
               text-decoration: none;
           ">
            Pemesanan Saya
        </a>

    </div>

</div>

@endsection
