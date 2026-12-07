@extends('layouts.auth')

@section('title', 'Registrasi')

@section('authContent')

    <h2>Buat akun baru</h2>

    <form action="{{ route('register.process') }}" method="POST">

        @csrf

        <label for="name">Nama lengkap</label>

        <input type="text"
               id="name"
               name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap"
               required>

        <label for="email">Email</label>

        <input type="email"
               id="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email"
               autocomplete="email"
               required>

        <label for="password">Password</label>

        <input type="password"
               id="password"
               name="password"
               placeholder="Minimal 8 karakter"
               autocomplete="new-password"
               required>

        <label for="password_confirmation">
            Konfirmasi password
        </label>

        <input type="password"
               id="password_confirmation"
               name="password_confirmation"
               placeholder="Ulangi password"
               autocomplete="new-password"
               required>

        <button type="submit" class="btn">Daftar</button>

    </form>

    <div class="footer">
        Sudah memiliki akun?
        <a href="{{ route('login') }}">Login</a>
    </div>

@endsection
