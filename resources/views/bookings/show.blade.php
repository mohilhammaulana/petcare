@extends('layouts.packages')

@section('title', 'Detail Pemesanan')

@section('content')

<style>
    .detail-booking-card {
        background: white;
        border: 1px solid #dce8e6;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .detail-booking-card h2 {
        color: #134e4a;
        margin-top: 0;
    }

    .booking-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .booking-pet {
        display: flex;
        gap: 20px;
        padding: 18px;
        border: 1px solid #dce8e6;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .booking-pet img,
    .booking-placeholder {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .booking-placeholder {
        background: #ccfbf1;
        display: grid;
        place-items: center;
        font-size: 40px;
    }

    .booking-status-box {
        background: #f0fdfa;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
        color: #134e4a;
    }

    .detail-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 24px;
        color: #0d9488;
        font-weight: bold;
    }

    @media (max-width: 768px) {
        .booking-info-grid {
            grid-template-columns: 1fr;
        }

        .booking-pet {
            flex-direction: column;
        }
    }
</style>

@php
    $statuses = \App\Models\Booking::STATUS_LABELS;
@endphp

<div class="heading">

    <div>
        <p class="eyebrow">
            PetCare / Detail Pemesanan
        </p>

        <h1>Detail Pemesanan</h1>

        <p class="muted"
           style="overflow-wrap:anywhere;">
            {{ $booking->booking_code }}
        </p>
    </div>

    <a class="btn secondary"
       href="{{ route('pengguna.bookings.index') }}">
        Kembali
    </a>

</div>

<div class="booking-status-box">

    <strong>
        Status:
        {{ $statuses[$booking->status] ?? $booking->status }}
    </strong>

    @if($booking->status === \App\Models\Booking::STATUS_PENDING)

        <p>
            Pemesananmu sedang menunggu
            konfirmasi dari Admin PetCare.
        </p>

    @elseif($booking->status === \App\Models\Booking::STATUS_CONFIRMED)

        <p>
            Pemesanan telah dikonfirmasi.
            Silakan datang sesuai jadwal penitipan.
        </p>

    @elseif($booking->status === \App\Models\Booking::STATUS_CHECKED_IN)

        <p>
            Hewan telah check-in pada {{ $booking->checked_in_at?->format('d/m/Y H:i') ?? '—' }}
            dan dicatat oleh Keeper {{ $booking->keeper?->name ?? '—' }}.
        </p>

    @elseif($booking->status === \App\Models\Booking::STATUS_REJECTED)

        <p>
            Pengajuan pemesanan tidak disetujui.
        </p>

    @elseif($booking->status === \App\Models\Booking::STATUS_CHECKED_OUT)
        <p>Hewan sudah diambil. Silakan lanjutkan pembayaran melalui menu Pembayaran.</p>
    @elseif($booking->status === \App\Models\Booking::STATUS_AWAITING_VERIFICATION)
        <p>Pembayaran sedang menunggu verifikasi Admin.</p>
    @elseif($booking->status === \App\Models\Booking::STATUS_COMPLETED)

        <p>
            Seluruh proses transaksi telah selesai.
            Terima kasih telah menggunakan PetCare.
        </p>

    @endif

</div>

<div class="detail-booking-card">

    <h2>Informasi Pemesanan</h2>

    <div class="booking-info-grid">

        <div>
            <small class="muted">
                Nama Pemesan
            </small>

            <p>
                <strong>{{ auth()->user()->name }}</strong>
            </p>
        </div>

        <div>
            <small class="muted">
                Kamar Penitipan
            </small>

            <p>
                <strong>
                    {{ $booking->room->name }}
                </strong>
            </p>
        </div>

        <div>
            <small class="muted">
                Tanggal Masuk
            </small>

            <p>
                {{ $booking->start_date->format('d/m/Y') }}
            </p>
        </div>

        <div>
            <small class="muted">
                Tanggal Keluar
            </small>

            <p>
                {{ $booking->end_date->format('d/m/Y') }}
            </p>
        </div>

        <div>
            <small class="muted">
                Jumlah Hewan
            </small>

            <p>{{ $booking->details->count() }} ekor</p>
        </div>

        <div>
            <small class="muted">
                Waktu Pemesanan
            </small>

            <p>
                {{ $booking->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

    </div>

</div>

<div class="detail-booking-card">

    <h2>Detail Hewan dan Paket Perawatan</h2>

    @foreach($booking->details as $detail)

        <div class="booking-pet">

            @if($detail->carePackage->image)

                <img src="{{ asset(
                    'storage/'.$detail->carePackage->image
                ) }}"
                alt="{{ $detail->carePackage->name }}">

            @else

                <div class="booking-placeholder">
                    🐾
                </div>

            @endif

            <div style="flex:1;">

                <h3>{{ $detail->pet_name }}</h3>

                <p>
                    Jenis:
                    {{ $detail->carePackage->animalType->name }}
                </p>

                <p>
                    Usia:
                    {{ $detail->pet_age !== null
                        ? $detail->pet_age.' bulan'
                        : '-' }}
                </p>

                <p>
                    Paket:
                    <strong>
                        {{ $detail->carePackage->name }}
                    </strong>
                </p>

                <p>
                    Harga per hari:
                    Rp{{ number_format(
                        $detail->daily_price,
                        2, ',', '.'
                    ) }}
                </p>

                <p>
                    Durasi: {{ $detail->duration }} hari
                </p>

                <p>
                    Catatan:
                    {{ $detail->special_notes ?: '-' }}
                </p>

                @if($detail->initial_condition)
                    <p><strong>Kondisi awal saat check-in:</strong> {{ $detail->initial_condition }}</p>
                @endif

                <p class="price">
                    Subtotal:
                    Rp{{ number_format(
                        $detail->subtotal,
                        2, ',', '.'
                    ) }}
                </p>

            </div>

        </div>

    @endforeach

</div>

<div class="detail-booking-card">

    <div class="detail-total">

        <span>Total Biaya</span>

        <span>
            Rp{{ number_format(
                $booking->total_price,
                2, ',', '.'
            ) }}
        </span>

    </div>

</div>

<a class="btn"
   href="{{ route('pengguna.bookings.index') }}">
    Lihat Semua Pemesanan
</a>

@endsection
