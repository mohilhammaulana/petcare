@extends('layouts.auth')

@section('title', 'Dashboard Pengguna')

@section('content')

    <h2>Dashboard Pengguna</h2>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>

    <p>Role: {{ auth()->user()->role->name }}</p>

    <hr>

    <p>Fitur Pengguna:</p>

    <ul>
        <li>Melihat paket perawatan</li>
        <li>Melakukan pemesanan</li>
        <li>Melihat status penitipan</li>
        <li>Melakukan pembayaran</li>
        <li>Riwayat transaksi</li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

@endsection
