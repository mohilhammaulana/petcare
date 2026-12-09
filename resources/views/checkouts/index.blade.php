@extends('layouts.packages')

@section('title', 'Check-out Hewan')

@section('content')

<div class="heading">
    <div>
        <p class="eyebrow">Keeper / Check-out (T4)</p>
        <h1>Pengambilan Hewan</h1>
        <p class="muted">
            Pemesanan yang hewannya masih dititipkan dan siap diambil pemiliknya.
        </p>
    </div>
</div>

@if($bookings->isEmpty())

    <div class="panel" style="text-align:center;padding:50px;">
        <div style="font-size:50px;">🐾</div>
        <h2>Tidak Ada Hewan yang Perlu Diambil</h2>
        <p class="muted">
            Belum ada pemesanan berstatus dititipkan (checked-in).
        </p>
    </div>

@else

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pemesanan</th>
                    <th>Pemilik</th>
                    <th>Kamar</th>
                    <th>Hewan</th>
                    <th>Jadwal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    @php
                        $isDue = $booking->end_date->toDateString()
                            <= now('Asia/Jakarta')->toDateString();
                    @endphp
                    <tr>
                        <td style="overflow-wrap:anywhere;">
                            {{ $booking->booking_code }}
                        </td>
                        <td>{{ $booking->user->name }}</td>
                        <td>
                            {{ $booking->room->name }}<br>
                            <span class="muted">
                                {{ $booking->room->animalType->name }}
                            </span>
                        </td>
                        <td>
                            {{ $booking->details->pluck('pet_name')->implode(', ') }}
                        </td>
                        <td>
                            {{ $booking->start_date->format('d/m/Y') }}
                            -
                            {{ $booking->end_date->format('d/m/Y') }}
                            @if($isDue)
                                <br><span class="tag">Waktunya diambil</span>
                            @endif
                        </td>
                        <td>
                            <a class="btn"
                               href="{{ route('keeper.checkouts.create', $booking) }}">
                                Check-out
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:24px;">
            @if($bookings->previousPageUrl())
                <a class="btn secondary" href="{{ $bookings->previousPageUrl() }}">Sebelumnya</a>
            @else
                <span></span>
            @endif

            <span>Halaman {{ $bookings->currentPage() }} dari {{ $bookings->lastPage() }}</span>

            @if($bookings->nextPageUrl())
                <a class="btn secondary" href="{{ $bookings->nextPageUrl() }}">Selanjutnya</a>
            @else
                <span></span>
            @endif
        </div>
    @endif

@endif

@endsection
