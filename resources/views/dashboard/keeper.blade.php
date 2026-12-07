@extends('layouts.auth')

@section('title', 'Dashboard Keeper')

@section('content')

    <h2>Dashboard Keeper</h2>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>

    <p>Role: {{ auth()->user()->role->name }}</p>

    <hr>

    <p>Fitur Keeper:</p>

    <ul>
        <li>Melihat pemesanan terkonfirmasi</li>
        <li>Check-in hewan</li>
        <li>Memantau kamar penitipan</li>
        <li>Perawatan hewan</li>
        <li>Check-out hewan</li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

@endsection
