@extends('layouts.packages')
@section('title', 'Dashboard Pengguna')
@section('content')
    <div class="heading"><div><p class="eyebrow">Dashboard / Pengguna</p><h1>Selamat datang, {{ auth()->user()->name }}</h1><p class="muted">Role: {{ auth()->user()->role->name }}</p></div></div>
    <div class="panel"><h2>Fitur tersedia</h2><a class="btn" href="{{ route('packages.catalog') }}">Lihat katalog paket</a><h2 style="margin-top:24px">Modul selanjutnya</h2><ul class="featurelist"><li>Pemesanan (T1) <span class="muted">— dalam pengembangan</span></li>
<li>Status penitipan <span class="muted">— dalam pengembangan</span></li>
<li>Pembayaran (T5) <span class="muted">— dalam pengembangan</span></li>
<li>Riwayat transaksi <span class="muted">— dalam pengembangan</span></li>
</ul></div>
@endsection
