<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetCare') · PetCare</title>
    <meta name="description" content="Penitipan hewan yang aman, hangat, dan penuh perhatian.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/petcare-public-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petcare-public.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petcare.css') }}">
    <link rel="stylesheet" href="{{ asset('css/petcare-workspace.css') }}">
    @stack('styles')
</head>
<body class="{{ auth()->check() ? 'has-workspace' : 'has-public-nav' }}">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="PetCare beranda">
                <span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 18.2c-2.7 0-7.6 3.1-7.6 6.4 0 2.7 2.4 3.7 4.5 2.6 1.8-1 4.4-1 6.2 0 2.1 1.1 4.5.1 4.5-2.6 0-3.3-4.9-6.4-7.6-6.4ZM8.1 16.3c1.8 0 3-2.2 2.5-4.3-.4-1.8-1.8-2.8-3.2-2.2-1.6.7-2.2 3.3-1.3 5.2.4.8 1.1 1.3 2 1.3Zm15.8 0c.9 0 1.6-.5 2-1.3.9-1.9.3-4.5-1.3-5.2-1.4-.6-2.8.4-3.2 2.2-.5 2.1.7 4.3 2.5 4.3ZM13.3 12c1.4-.2 2.1-2.2 1.8-4.4-.3-1.8-1.4-3-2.7-2.7-1.7.4-2.5 3.1-1.6 5.3.5 1.2 1.4 1.9 2.5 1.8Zm5.4 0c1.1.1 2-.6 2.5-1.8.9-2.2.1-4.9-1.6-5.3-1.3-.3-2.4.9-2.7 2.7-.3 2.2.4 4.2 1.8 4.4Z"/></svg></span>
                <span>Pet<span>Care</span></span>
            </a>
            @auth
                <button class="mobile-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-menu-toggle>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="topbar-user">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="role-label">{{ ['admin' => 'Admin', 'keeper' => 'Keeper', 'pengguna' => 'Pengguna'][auth()->user()->role?->name] ?? 'Pengguna' }}</span>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="icon-button" type="submit" aria-label="Keluar" title="Keluar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></button></form>
                </div>
            @else
                <nav class="public-nav" aria-label="Navigasi utama">
                    <a href="{{ route('packages.catalog') }}">Paket perawatan</a>
                    <a href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                    <a href="{{ route('register') }}" class="button button-primary button-small">Mulai sekarang <span>↗</span></a>
                </nav>
            @endauth
        </div>
    </header>

    @auth
        @php
            $role = auth()->user()->role?->name;
                        $menu = match ($role) {
                'admin' => [
                    ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'admin.care-packages.index', 'label' => 'Paket perawatan', 'icon' => 'paw'],
                    ['route' => 'admin.animal-types.index', 'label' => 'Jenis hewan', 'icon' => 'paw'],
                    ['route' => 'admin.rooms.index', 'label' => 'Kamar', 'icon' => 'room'],
                    ['route' => 'admin.bookings.index', 'label' => 'Konfirmasi pemesanan', 'icon' => 'calendar'],
                    ['route' => 'admin.payments.index', 'label' => 'Verifikasi pembayaran', 'icon' => 'clock'], // baru
                    ['route' => 'admin.reports.index', 'label' => 'Laporan', 'icon' => 'grid'], // baru
                ],
                'keeper' => [
                    ['route' => 'keeper.dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'keeper.bookings.index', 'label' => 'Jadwal penitipan', 'icon' => 'calendar'],
                    ['route' => 'keeper.check-ins.index', 'label' => 'Check-in', 'icon' => 'calendar'],
                    ['route' => 'keeper.checkouts.index', 'label' => 'Check-out', 'icon' => 'clock'], // nama route diperbaiki
                ],
                'pengguna' => [
                    ['route' => 'pengguna.dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'packages.catalog', 'label' => 'Katalog paket', 'icon' => 'paw'],
                    ['route' => 'pengguna.bookings.create', 'label' => 'Buat pemesanan', 'icon' => 'plus'],
                    ['route' => 'pengguna.bookings.index', 'label' => 'Pemesanan saya', 'icon' => 'calendar'],
                    ['route' => 'pengguna.payments.index', 'label' => 'Pembayaran', 'icon' => 'clock'], // baru
                ],
                default => [],
            };
        @endphp
        <div class="workspace-shell">
            <aside class="sidebar" data-sidebar>
                <div class="sidebar-heading">MENU UTAMA</div>
                <nav class="sidebar-nav" aria-label="Menu {{ $role }}">
                    @foreach ($menu as $item)
                        @if (Route::has($item['route']))
                            <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['route']) || (str_ends_with($item['route'], '.index') && request()->routeIs(substr($item['route'], 0, -6).'.*') && !request()->routeIs('pengguna.bookings.create')) ? 'active' : '' }}">
                                @include('partials.petcare-icon', ['name' => $item['icon']])
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                    @if ($role !== 'pengguna')
                        <a href="{{ route('packages.catalog') }}" class="sidebar-link {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                            @include('partials.petcare-icon', ['name' => 'paw']) <span>Katalog paket</span>
                        </a>
                    @endif
                    <a href="{{ route('home') }}" class="sidebar-link">
                        @include('partials.petcare-icon', ['name' => 'arrow']) <span>Beranda</span>
                    </a>
                </nav>
                @if ($role === 'pengguna' && Route::has('pengguna.bookings.create'))
                    <div class="sidebar-tip">
                        <span class="tip-spark">✦</span>
                        <strong>Siap untuk liburan?</strong>
                        <p>Tempat aman dan nyaman untuk sahabat berbulu Anda.</p>
                        <a href="{{ route('pengguna.bookings.create') }}">Buat pemesanan <span>→</span></a>
                    </div>
                @endif
                <div class="sidebar-bottom"><span class="status-dot"></span> Perawatan penuh perhatian</div>
            </aside>
            <main class="workspace-main">
                <div class="workspace-content">
                    @include('layouts.messages')
                    @yield('content')
                </div>
                @include('partials.public-footer')
            </main>
        </div>
    @else
        <main class="shell main">@include('layouts.messages') @yield('content')</main>
        @include('partials.public-footer')
    @endauth

    <script>
        document.querySelector('[data-menu-toggle]')?.addEventListener('click', (event) => {
            const button = event.currentTarget;
            const open = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!open));
            document.querySelector('[data-sidebar]')?.classList.toggle('is-open', !open);
        });
        document.querySelectorAll('[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        }));
    </script>
    @stack('scripts')
</body>
</html>
