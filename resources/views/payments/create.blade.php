@extends('layouts.packages')

@section('title', 'Form Pembayaran')

@section('content')

<div class="heading">
    <div>
        <p class="eyebrow">Pengguna / Pembayaran (T5)</p>
        <h1>Bayar Tagihan</h1>
        <p class="muted">
            Pilih metode pembayaran. Admin akan memverifikasi pembayaranmu.
        </p>
    </div>

    <a class="btn secondary" href="{{ route('pengguna.payments.index') }}">
        Kembali
    </a>
</div>

<div class="panel" style="margin-bottom:20px;">
    <h2>Ringkasan Tagihan</h2>

    <p style="overflow-wrap:anywhere;">
        <small class="muted">Nomor Pemesanan</small><br>
        <strong>{{ $booking->booking_code }}</strong>
    </p>

    <p>
        <small class="muted">Kamar</small><br>
        <strong>{{ $booking->room->name }}</strong>
        ({{ $booking->room->animalType->name }})
    </p>

    <p>
        <small class="muted">Jadwal Penitipan</small><br>
        {{ $booking->start_date->format('d/m/Y') }}
        -
        {{ $booking->end_date->format('d/m/Y') }}
    </p>

    <ul class="featurelist">
        @foreach($booking->details as $detail)
            <li>
                {{ $detail->pet_name }}
                <span class="muted">
                    — {{ $detail->carePackage->name }},
                    {{ $detail->duration }} hari
                    × Rp{{ number_format($detail->daily_price, 2, ',', '.') }}
                </span>
            </li>
        @endforeach
    </ul>

    <p>
        <small class="muted">Total yang harus dibayar</small><br>
        <span class="price">
            Rp{{ number_format($booking->total_price, 2, ',', '.') }}
        </span>
    </p>
</div>

<div class="panel">
    <h2>Metode Pembayaran</h2>

    <form method="POST"
          action="{{ route('pengguna.payments.store', $booking) }}">
        @csrf

        <div class="form-grid">
            <div class="wide">
                <label for="method">Metode pembayaran</label>
                <select id="method" name="method" required>
                    <option value="">Pilih metode</option>
                    @foreach($methods as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('method') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('method')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
            <button class="btn" type="submit">Konfirmasi Pembayaran</button>
            <a class="btn secondary"
               href="{{ route('pengguna.payments.index') }}">Batal</a>
        </div>
    </form>
</div>

@endsection
