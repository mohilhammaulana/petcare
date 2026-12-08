@extends('layouts.app')
@section('title', 'Tinjau pemesanan')
@section('content')
<div class="breadcrumb"><a href="{{ route('admin.bookings.index') }}">Kelola pemesanan</a><span>/</span><span>#{{ str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT) }}</span></div><div class="page-heading"><div><span class="eyebrow">TINJAUAN RESERVASI</span><h1>Pemesanan #{{ str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT) }}</h1><p>Diajukan {{ $booking->created_at->format('d M Y, H:i') }} oleh {{ $booking->customer->name }}.</p></div><span class="status-pill status-{{ $booking->status }} status-large"><i></i>{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'rejected' => 'Ditolak'][$booking->status] }}</span></div>
<div class="detail-grid admin-detail-grid"><section class="panel detail-panel"><div class="panel-heading"><div><span class="eyebrow">JADWAL PENITIPAN</span><h2>{{ $booking->pet->name }}</h2></div><span class="pet-profile-icon small-profile">🐾</span></div><div class="detail-rows"><div><span>Pelanggan</span><strong>{{ $booking->customer->name }} <small>{{ $booking->customer->email }}</small></strong></div><div><span>Hewan</span><strong>{{ $booking->pet->name }} · {{ $booking->pet->animalType->name }}</strong></div><div><span>Jenis dan ras</span><strong>{{ $booking->pet->animalType->name }}{{ $booking->pet->breed ? ' · '.$booking->pet->breed : '' }}</strong></div><div><span>Tanggal masuk</span><strong>{{ $booking->check_in->format('d F Y') }}</strong></div><div><span>Tanggal pulang</span><strong>{{ $booking->check_out->format('d F Y') }} <small>{{ $booking->check_in->diffInDays($booking->check_out) }} malam</small></strong></div><div><span>Catatan pelanggan</span><strong class="detail-notes">{{ $booking->notes ?: 'Tidak ada catatan khusus.' }}</strong></div><div><span>Catatan perawatan</span><strong class="detail-notes">{{ $booking->pet->care_notes ?: 'Belum ada catatan khusus.' }}</strong></div></div></section>
<aside class="panel review-panel"><span class="eyebrow">TINDAKAN ADMIN</span><h2>{{ $booking->status === 'pending' ? 'Periksa ketersediaan' : 'Catatan pemrosesan' }}</h2>
@if($booking->status === 'pending')
    @if($availableRooms->isEmpty())<div class="availability-note availability-empty"><strong>Belum ada kamar tersedia</strong><p>Semua kamar aktif sudah terisi pada rentang tanggal ini. Anda masih dapat menolak permintaan atau menambahkan kamar.</p><a href="{{ route('rooms.create') }}" class="text-link">Tambah kamar <span>→</span></a></div>@else<div class="availability-note"><strong>{{ $availableRooms->count() }} kamar tersedia</strong><p>Kamar berikut tidak memiliki pemesanan yang bertabrakan dengan jadwal ini.</p></div><form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}" class="form-stack">@csrf<label class="field"><span>Pilih kamar <b>*</b></span><select name="room_id" required><option value="">Pilih kamar tersedia</option>@foreach($availableRooms as $room)<option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->code }} · {{ $room->name }}</option>@endforeach</select>@error('room_id')<small class="field-error">{{ $message }}</small>@enderror</label><button type="submit" class="button button-primary button-wide">Konfirmasi pemesanan <span>✓</span></button></form>@endif
    <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" data-confirm="Tolak permintaan penitipan ini? Status akan berubah menjadi ditolak dan tidak bisa diproses lagi.">@csrf<button type="submit" class="button button-outline-danger button-wide">Tolak pemesanan</button></form>
@else
    <div class="review-result">
        <span class="review-result-icon">{{ $booking->status === 'confirmed' ? '✓' : '!' }}</span>
        <strong>{{ $booking->status === 'confirmed' ? 'Pemesanan dikonfirmasi' : 'Pemesanan ditolak' }}</strong>
        <p>Diproses pada {{ $booking->reviewed_at?->format('d M Y, H:i') ?: '—' }}.</p>
        @if($booking->room)
            <div class="assigned-room"><span>Kamar ditetapkan</span><strong>{{ $booking->room->code }} · {{ $booking->room->name }}</strong></div>
        @endif
        @if($booking->reviewer)
            <small>Oleh {{ $booking->reviewer->name }}</small>
        @endif
    </div>
@endif
</aside></div><a href="{{ route('admin.bookings.index') }}" class="back-home">← Kembali ke semua pemesanan</a>
@endsection
