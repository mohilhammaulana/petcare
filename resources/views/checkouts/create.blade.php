@extends('layouts.packages')

@section('title', 'Form Check-out')

@section('content')

<div class="heading">
    <div>
        <p class="eyebrow">Keeper / Check-out (T4)</p>
        <h1>Check-out Hewan</h1>
        <p class="muted">
            Catat kondisi akhir hewan sebelum diserahkan kepada pemiliknya.
        </p>
    </div>

    <a class="btn secondary" href="{{ route('keeper.checkouts.index') }}">
        Kembali
    </a>
</div>

<div class="panel" style="margin-bottom:20px;">
    <h2>Ringkasan Pemesanan</h2>

    <p style="overflow-wrap:anywhere;">
        <small class="muted">Nomor Pemesanan</small><br>
        <strong>{{ $booking->booking_code }}</strong>
    </p>

    <p>
        <small class="muted">Pemilik</small><br>
        <strong>{{ $booking->user->name }}</strong>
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

    <p>
        <small class="muted">Hewan</small>
    </p>
    <ul class="featurelist">
        @foreach($booking->details as $detail)
            <li>
                {{ $detail->pet_name }}
                <span class="muted">
                    — {{ $detail->carePackage->name }}
                </span>
            </li>
        @endforeach
    </ul>
</div>

<div class="panel">
    <h2>Kondisi Akhir Hewan</h2>

    <form method="POST"
          action="{{ route('keeper.checkouts.store', $booking) }}">
        @csrf

        <div class="form-grid">

            <div class="wide">
                <label for="final_condition">Kondisi akhir hewan</label>
                <textarea id="final_condition"
                          name="final_condition"
                          rows="4"
                          required>{{ old('final_condition') }}</textarea>
                @error('final_condition')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="wide">
                <label for="notes">Catatan tambahan (opsional)</label>
                <textarea id="notes"
                          name="notes"
                          rows="3">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
            <button class="btn" type="submit">Konfirmasi Check-out</button>
            <a class="btn secondary"
               href="{{ route('keeper.checkouts.index') }}">Batal</a>
        </div>
    </form>
</div>

@endsection
