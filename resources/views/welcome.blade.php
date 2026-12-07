@extends('layouts.packages')
@section('title', 'Beranda')
@section('content')
    <section class="hero">
        <p class="eyebrow">Tempat nyaman untuk hewan kesayangan</p>
        <h1>Titipkan hewanmu dengan tenang.</h1>
        <p class="muted">PetCare membantu pemilik hewan memilih paket penitipan dan perawatan yang sesuai kebutuhan.</p>
        <div class="actions"><a class="btn" href="{{ route('packages.catalog') }}">Lihat paket perawatan</a>@guest<a class="btn secondary" href="{{ route('register') }}">Buat akun</a>@endguest</div>
    </section>
    <div class="grid">
        <div class="panel"><p class="eyebrow">01 / Pilih</p><h2>Paket sesuai kebutuhan</h2><p class="muted">Lihat fasilitas dan harga paket aktif.</p></div>
        <div class="panel"><p class="eyebrow">02 / Titip</p><h2>Penitipan teratur</h2><p class="muted">Check-in dan pengambilan hewan akan ditangani Keeper.</p></div>
        <div class="panel"><p class="eyebrow">03 / Selesai</p><h2>Transaksi tercatat</h2><p class="muted">Pemesanan dan pembayaran sedang dikembangkan sebagai modul transaksi.</p></div>
    </div>
@endsection
