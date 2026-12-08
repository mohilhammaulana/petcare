<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pawstay') · Pawstay</title>
    <meta name="description" content="Penitipan hewan yang aman, hangat, dan penuh perhatian.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="{{ auth()->check() ? 'has-workspace' : 'has-public-nav' }}">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="Pawstay beranda">
                <span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 18.2c-2.7 0-7.6 3.1-7.6 6.4 0 2.7 2.4 3.7 4.5 2.6 1.8-1 4.4-1 6.2 0 2.1 1.1 4.5.1 4.5-2.6 0-3.3-4.9-6.4-7.6-6.4ZM8.1 16.3c1.8 0 3-2.2 2.5-4.3-.4-1.8-1.8-2.8-3.2-2.2-1.6.7-2.2 3.3-1.3 5.2.4.8 1.1 1.3 2 1.3Zm15.8 0c.9 0 1.6-.5 2-1.3.9-1.9.3-4.5-1.3-5.2-1.4-.6-2.8.4-3.2 2.2-.5 2.1.7 4.3 2.5 4.3ZM13.3 12c1.4-.2 2.1-2.2 1.8-4.4-.3-1.8-1.4-3-2.7-2.7-1.7.4-2.5 3.1-1.6 5.3.5 1.2 1.4 1.9 2.5 1.8Zm5.4 0c1.1.1 2-.6 2.5-1.8.9-2.2.1-4.9-1.6-5.3-1.3-.3-2.4.9-2.7 2.7-.3 2.2.4 4.2 1.8 4.4Z"/></svg></span>
                <span>paw<span>stay</span></span>
            </a>
            @auth
                <button class="mobile-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-menu-toggle>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="topbar-user">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="role-label">{{ ['admin' => 'Admin', 'keeper' => 'Keeper', 'user' => 'Pengguna'][auth()->user()->role] ?? 'Pengguna' }}</span>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="icon-button" type="submit" aria-label="Keluar" title="Keluar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></button></form>
                </div>
            @else
                <nav class="public-nav" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}#layanan">Layanan</a>
                    <a href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                    <a href="{{ route('register') }}" class="button button-primary button-small">Mulai sekarang <span>↗</span></a>
                </nav>
            @endauth
        </div>
    </header>

    @auth
        @php
            $role = auth()->user()->role;
            $menu = match ($role) {
                'admin' => [
                    ['route' => 'dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'admin.bookings.index', 'label' => 'Pemesanan', 'icon' => 'calendar'],
                    ['route' => 'animal-types.index', 'label' => 'Jenis hewan', 'icon' => 'paw'],
                    ['route' => 'rooms.index', 'label' => 'Kamar', 'icon' => 'room'],
                ],
                'keeper' => [
                    ['route' => 'dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'keeper.bookings.index', 'label' => 'Jadwal penitipan', 'icon' => 'calendar'],
                ],
                default => [
                    ['route' => 'dashboard', 'label' => 'Ringkasan', 'icon' => 'grid'],
                    ['route' => 'bookings.index', 'label' => 'Pemesanan saya', 'icon' => 'calendar'],
                    ['route' => 'pets.index', 'label' => 'Hewan saya', 'icon' => 'paw'],
                ],
            };
        @endphp
        <div class="workspace-shell">
            <aside class="sidebar" data-sidebar>
                <div class="sidebar-heading">MENU UTAMA</div>
                <nav class="sidebar-nav" aria-label="Menu {{ $role }}">
                    @foreach ($menu as $item)
                        <a href="{{ route($item['route']) }}" class="sidebar-link {{ request()->routeIs($item['route']) || ($item['route'] !== 'dashboard' && request()->routeIs($item['route'].'.*')) ? 'active' : '' }}">
                            @include('partials.icon', ['name' => $item['icon']])
                            <span>{{ $item['label'] }}</span>
                            @if ($item['route'] === 'admin.bookings.index' && \App\Models\Booking::where('status', 'pending')->count() > 0)
                                <span class="sidebar-count">{{ \App\Models\Booking::where('status', 'pending')->count() }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
                @if ($role === 'user')
                    <div class="sidebar-tip">
                        <span class="tip-spark">✦</span>
                        <strong>Siap untuk liburan?</strong>
                        <p>Tempat aman dan nyaman untuk sahabat berbulu Anda.</p>
                        <a href="{{ route('bookings.create') }}">Buat pemesanan <span>→</span></a>
                    </div>
                @endif
                <div class="sidebar-bottom"><span class="status-dot"></span> Perawatan penuh perhatian</div>
            </aside>
            <main class="workspace-main">
                <div class="workspace-content">
                    @include('partials.feedback')
                    @yield('content')
                </div>
                @include('partials.footer')
            </main>
        </div>
    @else
        <main>@include('partials.feedback') @yield('content')</main>
        @include('partials.footer')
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
