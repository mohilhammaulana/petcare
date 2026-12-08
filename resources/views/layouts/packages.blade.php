<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetCare') | PetCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/petcare.css') }}">
</head>
<body>
<header class="nav"><div class="shell nav-inner">
    <a class="brand" href="{{ route('home') }}" aria-label="PetCare beranda"><span class="brand-paw">🐾</span> Pet<span>Care</span></a>
    @auth<button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-label="Buka menu">☰</button>@endauth
    <nav class="navlinks" aria-label="Navigasi utama">
        @guest
            <a href="{{ route('home') }}">Beranda</a><a href="{{ route('packages.catalog') }}">Paket perawatan</a><a href="{{ route('login') }}">Masuk</a><a class="btn" href="{{ route('register') }}">Buat akun</a>
        @else
            <a href="{{ route('home') }}">Beranda</a><span class="top-user">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn secondary">Keluar</button></form>
        @endguest
    </nav>
</div></header>
@if(auth()->check())
    @php
        $roleName = auth()->user()->role?->name;
        $menu = match($roleName) {
            'admin' => [
                ['route' => 'admin.dashboard', 'label' => 'Ringkasan'],
                ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'label' => 'Pemesanan'],
                ['route' => 'admin.animal-types.index', 'pattern' => 'admin.animal-types.*', 'label' => 'Jenis hewan'],
                ['route' => 'admin.rooms.index', 'pattern' => 'admin.rooms.*', 'label' => 'Kamar penitipan'],
                ['route' => 'admin.care-packages.index', 'pattern' => 'admin.care-packages.*', 'label' => 'Paket perawatan'],
            ],
            'keeper' => [
                ['route' => 'keeper.dashboard', 'label' => 'Ringkasan'],
                ['route' => 'keeper.check-ins.index', 'pattern' => 'keeper.check-ins.*', 'label' => 'Check-in hewan'],
                ['route' => 'packages.catalog', 'pattern' => 'packages.*', 'label' => 'Katalog paket'],
            ],
            default => [
                ['route' => 'pengguna.dashboard', 'label' => 'Ringkasan'],
                ['route' => 'packages.catalog', 'pattern' => 'packages.*', 'label' => 'Paket perawatan'],
                ['route' => 'pengguna.bookings.index', 'pattern' => 'pengguna.bookings.*', 'label' => 'Pemesanan saya'],
                ['route' => 'pengguna.bookings.create', 'pattern' => 'pengguna.bookings.create', 'label' => 'Buat pemesanan'],
            ],
        };
    @endphp
    <div class="workspace shell">
        <aside class="sidebar" data-sidebar>
            <p class="sidebar-label">MENU {{ strtoupper($roleName ?? 'PENGGUNA') }}</p>
            <nav aria-label="Menu {{ $roleName }}">
                @foreach($menu as $item)
                    <a class="sidebar-link {{ request()->routeIs($item['pattern'] ?? $item['route']) ? 'active' : '' }}" href="{{ route($item['route']) }}"><span class="sidebar-mark">✦</span>{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="sidebar-note"><span>🐾</span><strong>PetCare</strong><small>Perawatan hangat untuk sahabatmu.</small></div>
        </aside>
        <main class="workspace-main">
            @include('layouts.messages')
            @yield('content')
        </main>
    </div>
@else
    <main class="shell main">
        @include('layouts.messages')
        @yield('content')
    </main>
@endif
<footer class="site-footer"><div class="shell footer-inner"><a class="brand footer-brand" href="{{ route('home') }}">🐾 Pet<span>Care</span></a><p>Tempat nyaman untuk sahabat terbaik Anda.</p><span>© {{ date('Y') }} PetCare · Dirawat dengan sepenuh hati.</span></div></footer>
<script>
    document.querySelector('[data-menu-toggle]')?.addEventListener('click', (event) => {
        const button = event.currentTarget;
        const open = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!open));
        document.querySelector('[data-sidebar]')?.classList.toggle('is-open', !open);
    });
    document.querySelectorAll('form[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    }));
</script>
</body>
</html>
