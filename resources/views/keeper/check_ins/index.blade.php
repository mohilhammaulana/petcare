@extends('layouts.packages')
@section('title', 'Check-in hewan')
@section('content')
<div class="heading"><div><p class="eyebrow">T3 · Check-in hewan</p><h1>Pemesanan terkonfirmasi</h1><p class="muted">Pilih pemesanan saat hewan tiba untuk mencatat kondisi awalnya.</p></div></div>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Hewan</th><th>Jadwal</th><th>Kamar</th><th>Aksi</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td><span class="code-chip">{{ $booking->booking_code }}</span></td><td>{{ $booking->user->name }}</td><td>{{ $booking->details->pluck('pet_name')->join(', ') }}</td><td>{{ $booking->start_date->format('d M Y') }} – {{ $booking->end_date->format('d M Y') }}</td><td>{{ $booking->room->name }}</td><td><a class="btn" href="{{ route('keeper.check-ins.show', $booking) }}">Catat kedatangan</a></td></tr>@empty<tr><td colspan="6" class="empty-cell">Tidak ada pemesanan yang menunggu check-in.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $bookings->links() }}</div></div>
@endsection