@extends('layouts.packages')

@section('title', 'Verifikasi Pembayaran')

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
        <p class="eyebrow">Admin / Pembayaran (T5)</p>
        <h1>Verifikasi Pembayaran</h1>
        <p class="muted">
            Konfirmasi atau tolak pembayaran dari pengguna.
        </p>
    </div>
</div>

@if($payments->isEmpty())

    <div class="panel" style="text-align:center;padding:50px;">
        <div style="font-size:50px;">🐾</div>
        <h2>Belum Ada Pembayaran</h2>
        <p class="muted">Pembayaran dari pengguna akan muncul di sini.</p>
    </div>

@else

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pemesanan</th>
                    <th>Pengguna</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th></th>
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
                        <td>{{ $payment->user->name }}</td>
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
                        <td>
                            @if($payment->status === 'pending')
                                <form method="POST"
                                      action="{{ route('admin.payments.confirm', $payment) }}"
                                      style="display:inline;">
                                    @csrf
                                    <button class="btn" type="submit">Konfirmasi</button>
                                </form>

                                <form method="POST"
                                      action="{{ route('admin.payments.reject', $payment) }}"
                                      style="display:inline;"
                                      onsubmit="return confirm('Tolak pembayaran ini?');">
                                    @csrf
                                    <button class="btn danger" type="submit">Tolak</button>
                                </form>
                            @endif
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

@endsection
