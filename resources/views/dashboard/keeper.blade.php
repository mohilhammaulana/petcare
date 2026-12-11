@extends('layouts.packages')
@section('title', 'Dashboard Keeper')
@section('content')
<div class="heading">
    <div><p class="eyebrow">Dashboard / Keeper</p><h1>Selamat datang, {{ auth()->user()->name }}</h1><p class="muted">Pantau kedatangan dan hewan yang sedang dititipkan.</p></div>
    <a class="btn" href="{{ route('keeper.check-ins.index') }}">Buka antrean check-in</a>
    <a class="btn secondary" href="{{ route('keeper.checkouts.index') }}">Buka antrean check-out</a>
</div>
<div class="stats-grid two-cols">
    <article class="stat-card"><span>Menunggu check-in</span><strong>{{ $confirmedCount }}</strong><small>Pemesanan terkonfirmasi, belum melewati batas check-in</small></article>
    <article class="stat-card"><span>Sudah check-in</span><strong>{{ $checkedInCount }}</strong><small>Penitipan berjalan</small></article>
</div>
<div class="panel">
    <div class="heading"><h2>Jadwal aktif</h2></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Hewan</th><th>Jadwal</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($activeBookings as $booking)
                    <tr>
                        <td>{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->details->pluck('pet_name')->join(', ') }}</td>
                        <td>{{ $booking->start_date->format('d M Y') }} – {{ $booking->end_date->format('d M Y') }}</td>
                        <td>
                            {{ $booking->status }}
                            @if($booking->status === \App\Models\Booking::STATUS_CHECKED_IN)
                                @if($booking->end_date->toDateString() < $today)
                                    <br><span class="tag">Terlambat diambil</span>
                                @elseif($booking->end_date->toDateString() === $today)
                                    <br><span class="tag">Jadwal pengambilan hari ini</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Tidak ada jadwal aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($activeBookings->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:24px;">
            @if($activeBookings->previousPageUrl())
                <a class="btn secondary" href="{{ $activeBookings->previousPageUrl() }}">Sebelumnya</a>
            @else
                <span></span>
            @endif
            <span>Halaman {{ $activeBookings->currentPage() }} dari {{ $activeBookings->lastPage() }}</span>
            @if($activeBookings->nextPageUrl())
                <a class="btn secondary" href="{{ $activeBookings->nextPageUrl() }}">Selanjutnya</a>
            @else
                <span></span>
            @endif
        </div>
    @endif
</div>
@endsection
