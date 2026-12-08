@extends('layouts.packages')

@section('title', 'Pemesanan Saya')

@section('content')

<style>
    .booking-list {
        display: grid;
        gap: 16px;
    }

    .history-card {
        background: white;
        border: 1px solid #dce8e6;
        border-radius: 14px;
        padding: 24px;
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .history-info {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 20px 0;
    }

    .history-status {
        background: #ccfbf1;
        color: #134e4a;
        border-radius: 20px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: bold;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-completed {
        background: #dcfce7;
        color: #166534;
    }

    .history-footer {
        border-top: 1px solid #e2e8f0;
        padding-top: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .history-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 24px;
    }

    @media (max-width: 768px) {
        .history-info {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $statuses = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'rejected' => 'Ditolak',
        'checked_in' => 'Dalam Penitipan',
        'checked_out' => 'Sudah Diambil',
        'awaiting_verification' => 'Verifikasi Pembayaran',
        'completed' => 'Selesai',
    ];
@endphp

<div class="heading">

    <div>
        <p class="eyebrow">
            PetCare / Riwayat Pemesanan
        </p>

        <h1>Pemesanan Saya</h1>

        <p class="muted">
            Pantau seluruh pemesanan perawatan hewanmu.
        </p>
    </div>

    <a class="btn"
       href="{{ route('packages.catalog') }}">
        + Pesan Paket
    </a>

</div>

<div class="booking-list">

    @forelse($bookings as $booking)

        <div class="history-card">

            <div class="history-header">

                <div>
                    <small class="muted">
                        Nomor Pemesanan
                    </small>

                    <p style="overflow-wrap: anywhere;">
                        <strong>
                            {{ $booking->booking_code }}
                        </strong>
                    </p>
                </div>

                <span class="history-status status-{{ $booking->status }}">
                    {{ $statuses[$booking->status] ?? $booking->status }}
                </span>

            </div>

            <div class="history-info">

                <div>
                    <small class="muted">
                        Kamar Penitipan
                    </small>

                    <p>
                        <strong>
                            {{ $booking->room->name }}
                        </strong>
                    </p>

                    <p>
                        {{ $booking->room->animalType->name }}
                    </p>
                </div>

                <div>
                    <small class="muted">
                        Jadwal Penitipan
                    </small>

                    <p>
                        {{ $booking->start_date->format('d/m/Y') }}
                        -
                        {{ $booking->end_date->format('d/m/Y') }}
                    </p>
                </div>

                <div>
                    <small class="muted">
                        Jumlah Hewan
                    </small>

                    <p>
                        <strong>
                            {{ $booking->details_count }} ekor
                        </strong>
                    </p>
                </div>

            </div>

            <div class="history-footer">

                <div>
                    <small class="muted">
                        Total Biaya
                    </small>

                    <p class="price">
                        Rp{{ number_format(
                            $booking->total_price,
                            2, ',', '.'
                        ) }}
                    </p>
                </div>

                <a class="btn"
                   href="{{ route(
                       'pengguna.bookings.show',
                       $booking
                   ) }}">
                    Lihat Detail
                </a>

            </div>

        </div>

    @empty

        <div class="panel"
             style="text-align:center;padding:50px;">

            <div style="font-size:50px;">🐾</div>

            <h2>Belum Ada Pemesanan</h2>

            <p class="muted">
                Kamu belum melakukan pemesanan
                paket perawatan hewan.
            </p>

            <a class="btn"
               href="{{ route('packages.catalog') }}">
                Lihat Katalog Paket
            </a>

        </div>

    @endforelse

</div>

@if($bookings->hasPages())

    <div class="history-pagination">

        @if($bookings->previousPageUrl())
            <a class="btn secondary"
               href="{{ $bookings->previousPageUrl() }}">
                Sebelumnya
            </a>
        @else
            <span></span>
        @endif

        <span>
            Halaman {{ $bookings->currentPage() }}
            dari {{ $bookings->lastPage() }}
        </span>

        @if($bookings->nextPageUrl())
            <a class="btn secondary"
               href="{{ $bookings->nextPageUrl() }}">
                Selanjutnya
            </a>
        @else
            <span></span>
        @endif

    </div>

@endif

@endsection
