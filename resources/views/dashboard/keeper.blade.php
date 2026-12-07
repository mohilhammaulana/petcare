@extends('layouts.packages')
@section('title', 'Dashboard Keeper')
@section('content')
    <div class="heading"><div><p class="eyebrow">Dashboard / Keeper</p><h1>Selamat datang, {{ auth()->user()->name }}</h1><p class="muted">Role: {{ auth()->user()->role->name }}</p></div></div>
    <div class="panel"><h2>Fitur tersedia</h2><a class="btn" href="{{ route('packages.catalog') }}">Lihat katalog paket</a><h2 style="margin-top:24px">Modul selanjutnya</h2><ul class="featurelist"><li>Pemesanan terkonfirmasi <span class="muted">— dalam pengembangan</span></li>
<li>Check-in (T3) <span class="muted">— dalam pengembangan</span></li>
<li>Pantau kamar <span class="muted">— dalam pengembangan</span></li>
<li>Check-out (T4) <span class="muted">— dalam pengembangan</span></li>
</ul></div>
@endsection
