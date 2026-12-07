@extends('layouts.auth')

@section('title', 'Login')

@section('authContent')

    <h2>Masuk ke akun</h2>

    <form action="{{ route('login.process') }}" method="POST">

        @csrf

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
               placeholder="Masukkan password"
               autocomplete="current-password"
               required>

        <button type="submit" class="btn">Login</button>

    </form>

    <div class="footer">
        Belum memiliki akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

@endsection
