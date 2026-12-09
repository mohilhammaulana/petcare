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
    <h2>Filter Periode Pendapatan</h2>

    @if($errors->any())
        <ul style="color:#b91c1c; margin:8px 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('admin.reports.index') }}"
          style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
        <div>
            <label for="from">Dari</label><br>
            <input type="date" id="from" name="from" value="{{ $from }}">
        </div>
        <div>
            <label for="to">Sampai</label><br>
            <input type="date" id="to" name="to" value="{{ $to }}">
        </div>
        <div>
            <button type="submit" class="btn">Terapkan</button>
            <a href="{{ route('admin.reports.index') }}">Reset</a>
        </div>
    </form>

    <p class="muted" style="margin-top:12px;">
        Tanggal memakai WIB dan hanya berlaku untuk rekap pendapatan.
        @if($from || $to)
            Periode aktif: {{ $from ?: 'awal' }} sampai {{ $to ?: 'sekarang' }}.
        @else
            Tanpa filter: semua waktu.
        @endif
    </p>
</div>

<div class="panel" style="margin-bottom:24px;">
    <small class="muted">Total pendapatan (pembayaran terkonfirmasi{{ ($from || $to) ? ', sesuai periode' : '' }})</small>
    <p class="price">{{ $rupiah($totalRevenue) }}</p>
</div>

<div class="panel" style="margin-bottom:24px;">
    <h2>Rekap Pendapatan per Bulan</h2>

    @if($revenue->isEmpty())
        <p class="muted">Belum ada pembayaran yang dikonfirmasi pada periode ini.</p>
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
    <h2>Rekap Pendapatan per Jenis Hewan</h2>

    @if($byType->isEmpty())
        <p class="muted">Belum ada pembayaran yang dikonfirmasi pada periode ini.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Jenis Hewan</th>
                        <th>Jumlah Pembayaran</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($byType as $row)
                        <tr>
                            <td>{{ $row->jenis }}</td>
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
