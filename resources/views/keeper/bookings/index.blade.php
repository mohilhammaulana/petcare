@extends('layouts.app')
@section('title', 'Jadwal penitipan')
@section('content')
<div class="page-heading"><div><span class="eyebrow">PERSIAPAN PERAWATAN</span><h1>Jadwal penitipan</h1><p>Lihat sahabat yang sedang menginap dan akan datang.</p></div></div><section class="panel table-panel"><div class="panel-heading"><div><h2>Jadwal aktif <span class="heading-count">{{ $bookings->total() }}</span></h2><p>Hanya jadwal terkonfirmasi yang tampil di sini.</p></div></div>@include('partials.booking-table', ['bookings' => $bookings, 'admin' => true])<div class="pagination-wrap">{{ $bookings->links() }}</div></section>
@endsection
