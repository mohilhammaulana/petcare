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
    @stack('styles')
</head>
<body class="has-public-nav">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="PetCare beranda">
                <span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 18.2c-2.7 0-7.6 3.1-7.6 6.4 0 2.7 2.4 3.7 4.5 2.6 1.8-1 4.4-1 6.2 0 2.1 1.1 4.5.1 4.5-2.6 0-3.3-4.9-6.4-7.6-6.4ZM8.1 16.3c1.8 0 3-2.2 2.5-4.3-.4-1.8-1.8-2.8-3.2-2.2-1.6.7-2.2 3.3-1.3 5.2.4.8 1.1 1.3 2 1.3Zm15.8 0c.9 0 1.6-.5 2-1.3.9-1.9.3-4.5-1.3-5.2-1.4-.6-2.8.4-3.2 2.2-.5 2.1.7 4.3 2.5 4.3ZM13.3 12c1.4-.2 2.1-2.2 1.8-4.4-.3-1.8-1.4-3-2.7-2.7-1.7.4-2.5 3.1-1.6 5.3.5 1.2 1.4 1.9 2.5 1.8Zm5.4 0c1.1.1 2-.6 2.5-1.8.9-2.2.1-4.9-1.6-5.3-1.3-.3-2.4.9-2.7 2.7-.3 2.2.4 4.2 1.8 4.4Z"/></svg></span>
                <span>Pet<span>Care</span></span>
            </a>
            <nav class="public-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#layanan">Layanan</a>
                <a href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                @guest
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                    <a href="{{ route('register') }}" class="button button-primary button-small">Mulai sekarang <span>↗</span></a>
                @else
                    <a href="{{ route('packages.catalog') }}">Paket perawatan</a>
                    <a href="{{ route('dashboard') }}" class="button button-primary button-small">Dashboard <span>↗</span></a>
                @endguest
            </nav>
        </div>
    </header>
    <main>
        @include('partials.public-feedback')
        @yield('content')
    </main>
    @include('partials.public-footer')
    @stack('scripts')
</body>
</html>
