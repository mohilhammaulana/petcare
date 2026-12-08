<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PetCare') | PetCare</title>
    <link rel="stylesheet" href="{{ asset('css/petcare.css') }}">
</head>
<body>
    <header class="nav">
        <div class="shell">
            <a class="brand" href="{{ route('home') }}">🐾 Pet<span>Care</span></a>
            <nav class="navlinks" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('packages.catalog') }}">Paket perawatan</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.care-packages.index') }}">Kelola paket</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn secondary">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a class="btn" href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>
    <main class="shell main">
        @include('layouts.messages')
        @yield('content')
    </main>
    <footer class="footer"><div class="shell">PetCare · Project UAS PWBF · Penitipan dan Perawatan Hewan</div></footer>
</body>
</html>
