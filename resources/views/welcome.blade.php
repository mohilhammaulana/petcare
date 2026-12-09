@extends('layouts.public')

@section('title', 'Penitipan hewan penuh perhatian')

@section('content')
<section class="hero-section">
    <div class="hero-inner">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> PENITIPAN HEWAN, DENGAN HATI</span>
            <h1>Liburan tenang.<br><span>Sahabat tetap</span> bahagia.</h1>
            <p class="hero-lede">Tempat yang terasa seperti rumah kedua. Kami menjaga setiap detail, dari waktu bermain sampai rutinitas kesayangan mereka.</p>
            <div class="hero-actions"><a href="{{ route('packages.catalog') }}" class="button button-primary">Pesan tempat menginap <span>↗</span></a><a href="#cara-kerja" class="text-link">Kenali PetCare <span>↓</span></a></div>
            <div class="hero-trust"><div class="trust-avatars"><span>🐶</span><span>🐱</span><span>🐾</span></div><div><strong>Perhatian untuk setiap sahabat</strong><small>Ruang aman, hangat, dan penuh kasih</small></div></div>
        </div>
        <div class="hero-visual">
            <div class="hero-image-wrap"><img src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1100&q=88" alt="Anjing golden retriever menikmati hari yang cerah" fetchpriority="high"><div class="image-wash"></div></div>
            <div class="floating-note note-top"><span class="note-icon">✦</span><span><strong>Dirawat sepenuh hati</strong><small>Rutinitas mereka tetap terjaga</small></span></div>
            <div class="floating-note note-bottom"><span class="note-paw">🐾</span><span><strong>Ruang yang nyaman</strong><small>Setiap sahabat punya tempat</small></span></div>
            <span class="hero-orbit orbit-one"></span><span class="hero-orbit orbit-two"></span>
        </div>
    </div>
    <div class="hero-bottomline"><span>Teman terbaik Anda, dirawat dengan cinta.</span><span class="scroll-cue">GULIR UNTUK MENJELAJAH <span>↓</span></span></div>
</section>

<section class="intro-section" id="layanan">
    <div class="section-heading"><span class="eyebrow">HARI YANG LEBIH BAIK UNTUK MEREKA</span><h2>Lebih dari sekadar tempat singgah.</h2><p>Perawatan yang disesuaikan dengan kebiasaan, kebutuhan, dan kepribadian setiap hewan.</p></div>
    <div class="service-grid">
        <article class="service-card"><span class="service-icon icon-teal">♡</span><span class="card-index">01 / NYAMAN</span><h3>Ruang pribadi</h3><p>Tempat istirahat yang tenang, bersih, dan terasa akrab bagi mereka.</p><a href="{{ route('packages.catalog') }}">Jelajahi layanan <span>↗</span></a></article>
        <article class="service-card"><span class="service-icon icon-amber">✦</span><span class="card-index">02 / PERHATIAN</span><h3>Rutinitas terjaga</h3><p>Jadwal makan, waktu bermain, dan catatan perawatan selalu kami ikuti.</p><a href="{{ route('packages.catalog') }}">Lihat paket perawatan <span>↗</span></a></article>
        <article class="service-card"><span class="service-icon icon-sage">⌁</span><span class="card-index">03 / TERPERCAYA</span><h3>Penitipan teratur</h3><p>Pemesanan mudah dengan proses konfirmasi yang jelas dan transparan.</p><a href="{{ route('packages.catalog') }}">Mulai pemesanan <span>↗</span></a></article>
    </div>
</section>

<section class="process-section" id="cara-kerja"><div class="process-photo"><img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1100&q=85" alt="Dua anjing bermain di ruang terbuka" loading="lazy"><div class="photo-caption"><span>WAKTU BERMAIN ADALAH BAGIAN DARI PERAWATAN</span><strong>Hari-hari kecil yang terasa menyenangkan.</strong></div></div><div class="process-copy"><span class="eyebrow">MUDAH DARI AWAL</span><h2>Langkah sederhana.<br>Hati yang lebih tenang.</h2><div class="step-list"><div class="step"><span>01</span><div><strong>Pilih paket perawatan</strong><p>Pilih paket sesuai jenis hewan, fasilitas, dan harga.</p></div></div><div class="step"><span>02</span><div><strong>Pilih jadwal menginap</strong><p>Pilih kamar, tanggal, dan isi detail hewan untuk pemesanan.</p></div></div><div class="step"><span>03</span><div><strong>Serahkan dengan tenang</strong><p>Admin memeriksa pemesanan dan mengonfirmasi atau menolaknya.</p></div></div></div><a href="{{ route('packages.catalog') }}" class="button button-primary">Mulai bersama PetCare <span>↗</span></a></div></section>

<section class="closing-cta"><div class="cta-paw">✳</div><span class="eyebrow">MEREKA LAYAK MENDAPAT YANG TERBAIK</span><h2>Rencanakan perjalanan Anda.<br>Biarkan kami menjaga sisanya.</h2><a href="{{ route('packages.catalog') }}" class="button button-light">Lihat paket dan mulai <span>↗</span></a></section>
@endsection
