@extends('layouts.packages')

@section('title', 'Pembayaran Saya')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Verifikasi',
        'confirmed' => 'Dikonfirmasi',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="heading">
    <div>
        <p class="eyebrow">Pengguna / Pembayaran (T5)</p>
        <h1>Pembayaran Saya</h1>
        <p class="muted">
            Bayar tagihan setelah hewanmu diambil dan lihat riwayat pembayaranmu.
        </p>
    </div>
</div>

<div class="panel" style="margin-bottom:24px;">
    <h2>Tagihan yang Harus Dibayar</h2>

    @if($bills->isEmpty())
        <p class="muted">Tidak ada tagihan saat ini.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pemesanan</th>
                        <th>Kamar</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bills as $bill)
                        <tr>
                            <td style="overflow-wrap:anywhere;">
                                {{ $bill->booking_code }}
                            </td>
                            <td>{{ $bill->room->name }}</td>
                            <td>
                                {{ $bill->start_date->format('d/m/Y') }}
                                -
                                {{ $bill->end_date->format('d/m/Y') }}
                            </td>
                            <td>
                                Rp{{ number_format($bill->total_price, 2, ',', '.') }}
                            </td>
                            <td>
                                <a class="btn"
                                   href="{{ route('pengguna.payments.create', $bill) }}">
                                    Bayar
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="panel">
    <h2>Riwayat Pembayaran</h2>

    @if($payments->isEmpty())
        <p class="muted">Belum ada pembayaran.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pemesanan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>
                                {{ $payment->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </td>
                            <td style="overflow-wrap:anywhere;">
                                {{ $payment->booking->booking_code }}
                            </td>
                            <td>
                                {{ \App\Models\Payment::METHODS[$payment->method] ?? $payment->method }}
                            </td>
                            <td>
                                Rp{{ number_format($payment->amount, 2, ',', '.') }}
                            </td>
                            <td>
                                <span class="tag {{ $payment->status === 'rejected' ? 'off' : '' }}">
                                    {{ $statusLabels[$payment->status] ?? $payment->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:24px;">
                @if($payments->previousPageUrl())
                    <a class="btn secondary" href="{{ $payments->previousPageUrl() }}">Sebelumnya</a>
                @else
                    <span></span>
                @endif

                <span>Halaman {{ $payments->currentPage() }} dari {{ $payments->lastPage() }}</span>

                @if($payments->nextPageUrl())
                    <a class="btn secondary" href="{{ $payments->nextPageUrl() }}">Selanjutnya</a>
                @else
                    <span></span>
                @endif
            </div>
        @endif
    @endif
</div>

@endsection
