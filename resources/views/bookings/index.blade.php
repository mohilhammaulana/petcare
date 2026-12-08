@extends('layouts.app')
@section('title', 'Pemesanan saya')
@section('content')
<div class="page-heading"><div><span class="eyebrow">RIWAYAT PENITIPAN</span><h1>Pemesanan saya</h1><p>Pantau permintaan dan status konfirmasi penitipan.</p></div><a href="{{ route('bookings.create') }}" class="button button-primary"><span class="button-icon">+</span> Buat pemesanan</a></div>
<section class="panel table-panel"><div class="panel-heading"><div><h2>Semua pemesanan <span class="heading-count">{{ $bookings->total() }}</span></h2><p>Status terbaru untuk seluruh permintaan Anda.</p></div></div>@include('partials.booking-table', ['bookings' => $bookings, 'admin' => false])<div class="pagination-wrap">{{ $bookings->links() }}</div></section>
@endsection
