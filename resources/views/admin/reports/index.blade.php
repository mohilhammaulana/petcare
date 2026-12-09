@extends('layouts.packages')

@section('title', 'Laporan dan Rekap')

@section('content')

@php
    $bookingStatuses = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'rejected' => 'Ditolak',
        'checked_in' => 'Dalam Penitipan',
        'checked_out' => 'Sudah Diambil',
        'awaiting_verification' => 'Verifikasi Pembayaran',
        'completed' => 'Selesai',
    ];

    $roomStatuses = [
        'available' => 'Tersedia',
        'occupied' => 'Terisi',
    ];

    $rupiah = fn ($value) => 'Rp' . number_format((float) $value, 2, ',', '.');
@endphp

<div class="heading">
    <div>
        <p class="eyebrow">Admin / Laporan</p>
        <h1>Laporan dan Rekap</h1>
        <p class="muted">
            Rekap pendapatan, pemesanan, paket perawatan, dan penggunaan kamar.
        </p>
    </div>
</div>

<div class="panel" style="margin-bottom:24px;">
    <small class="muted">Total pendapatan (pembayaran terkonfirmasi)</small>
    <p class="price">{{ $rupiah($totalRevenue) }}</p>
</div>

<div class="panel" style="margin-bottom:24px;">
    <h2>Rekap Pendapatan per Bulan</h2>

    @if($revenue->isEmpty())
        <p class="muted">Belum ada pembayaran yang dikonfirmasi.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Pembayaran</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($revenue as $row)
                        <tr>
                            <td>{{ $row->bulan }}</td>
                            <td>{{ $row->jumlah_pembayaran }}</td>
                            <td>{{ $rupiah($row->total_pendapatan) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="panel" style="margin-bottom:24px;">
    <h2>Rekap Pemesanan per Status</h2>

    @if($bookingsByStatus->isEmpty())
        <p class="muted">Belum ada pemesanan.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Jumlah Pemesanan</th>
                        <th>Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookingsByStatus as $row)
                        <tr>
                            <td>{{ $bookingStatuses[$row->status] ?? $row->status }}</td>
                            <td>{{ $row->jumlah }}</td>
                            <td>{{ $rupiah($row->total_nilai) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="panel" style="margin-bottom:24px;">
    <h2>Rekap Paket Perawatan</h2>
    <p class="muted">Pemesanan yang ditolak tidak dihitung.</p>

    @if($packages->isEmpty())
        <p class="muted">Belum ada paket yang dipesan.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Paket</th>
                        <th>Jumlah Hewan</th>
                        <th>Total Hari</th>
                        <th>Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($packages as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->jumlah_hewan }}</td>
                            <td>{{ $row->total_hari }}</td>
                            <td>{{ $rupiah($row->total_nilai) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="panel">
    <h2>Rekap Penggunaan Kamar</h2>
    <p class="muted">Pemesanan yang menunggu konfirmasi atau ditolak tidak dihitung.</p>

    @if($rooms->isEmpty())
        <p class="muted">Belum ada kamar.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kamar</th>
                        <th>Jenis Hewan</th>
                        <th>Status Kamar</th>
                        <th>Jumlah Pemesanan</th>
                        <th>Total Hari Terpakai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $row)
                        <tr>
                            <td>{{ $row->code }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->jenis }}</td>
                            <td>{{ $roomStatuses[$row->status] ?? $row->status }}</td>
                            <td>{{ $row->jumlah_pemesanan }}</td>
                            <td>{{ $row->total_hari }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
