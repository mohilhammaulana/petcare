@extends('layouts.auth')

@section('title', 'Dashboard Admin')

@section('content')

    <h2>Dashboard Admin</h2>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>

    <p>Role: {{ auth()->user()->role->name }}</p>

    <hr>

    <p>Fitur Admin:</p>

    <ul>
        <li>Kelola paket perawatan</li>
        <li>Kelola jenis hewan</li>
        <li>Kelola kamar penitipan</li>
        <li>Konfirmasi pemesanan</li>
        <li>Verifikasi pembayaran</li>
        <li>Laporan transaksi</li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

@endsection
