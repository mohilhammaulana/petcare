@extends('layouts.packages')

@section('title', 'Pemesanan Paket')

@section('content')

<style>
    .booking-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }

    .booking-card {
        background: #ffffff;
        border: 1px solid #dce8e6;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .booking-card h2 {
        margin-top: 0;
        color: #134e4a;
        font-size: 20px;
    }

    .booking-field {
        margin-bottom: 16px;
    }

    .booking-field label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .booking-field input,
    .booking-field select,
    .booking-field textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
    }

    .booking-field input:focus,
    .booking-field select:focus,
    .booking-field textarea:focus {
        outline: 2px solid #99f6e4;
        border-color: #0d9488;
    }

    .booking-two {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .pet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .pet-item {
        border: 1px solid #dce8e6;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 16px;
    }

    .pet-preview {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #f0fdfa;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 18px;
    }

    .pet-preview img,
    .pet-placeholder {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .pet-placeholder {
        background: #ccfbf1;
        font-size: 36px;
        text-align: center;
        line-height: 100px;
    }

    .pet-preview [hidden] {
        display: none !important;
    }

    .remove-pet {
        background: #fee2e2;
        border: none;
        color: #b91c1c;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
    }

    .add-pet {
        width: 100%;
        padding: 12px;
        background: #f0fdfa;
        color: #0d9488;
        border: 1px dashed #0d9488;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .add-pet:disabled,
    .remove-pet:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .booking-summary {
        position: sticky;
        top: 20px;
    }

    .summary-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin: 14px 0;
    }

    .booking-total {
        border-top: 1px solid #dce8e6;
        padding-top: 16px;
        font-size: 25px;
        font-weight: 800;
        color: #0d9488;
    }

    .booking-submit {
        width: 100%;
        padding: 14px;
        background: #0d9488;
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .booking-submit:hover {
        background: #134e4a;
    }

    @media (max-width: 768px) {
        .booking-grid,
        .booking-two {
            grid-template-columns: 1fr;
        }

        .booking-summary {
            position: static;
        }
    }
</style>

@php
    $initialPets = old('pets', [
        [
            'care_package_id' => $selectedPackageId,
            'pet_name' => '',
            'pet_age' => '',
            'special_notes' => '',
        ]
    ]);
@endphp

<div class="heading">
    <div>
        <p class="eyebrow">
            PetCare / Pemesanan
        </p>

        <h1>Pesan Perawatan Hewan</h1>

        <p class="muted">
            Lengkapi informasi penitipan dan
            kebutuhan perawatan hewanmu.
        </p>
    </div>

    <a href="{{ route('pengguna.bookings.index') }}"
       class="btn secondary">
        Pemesanan Saya
    </a>
</div>

<form method="POST"
      action="{{ route('pengguna.bookings.store') }}"
      id="bookingForm">

    @csrf

    <div class="booking-grid">

        <div>

            {{-- Informasi penitipan --}}
            <div class="booking-card">

                <h2>1. Informasi Penitipan</h2>

                <div class="booking-field">
                    <label for="room_id">
                        Kamar Penitipan
                    </label>

                    <select name="room_id"
                            id="room_id"
                            required>

                        <option value="">
                            -- Pilih Kamar --
                        </option>

                        @foreach($rooms as $room)

                            <option
                                value="{{ $room->id }}"
                                data-type="{{ $room->animal_type_id }}"
                                data-capacity="{{ $room->capacity }}"
                                @selected(old('room_id') == $room->id)
                            >
                                {{ $room->name }}
                                - {{ $room->animalType->name }}
                                (Maks. {{ $room->capacity }} hewan)
                            </option>

                        @endforeach

                    </select>

                    <small class="muted">
                        Ketersediaan kamar diperiksa
                        berdasarkan tanggal pemesanan.
                    </small>
                </div>

                <div class="booking-two">

                    <div class="booking-field">
                        <label for="start_date">
                            Tanggal Masuk
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            min="{{ now('Asia/Jakarta')->toDateString() }}"
                            value="{{ old('start_date') }}"
                            required
                        >
                    </div>

                    <div class="booking-field">
                        <label for="end_date">
                            Tanggal Keluar
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            value="{{ old('end_date') }}"
                            required
                        >
                    </div>

                </div>

            </div>

            {{-- Informasi hewan --}}
            <div class="booking-card">

                <h2>2. Informasi Hewan</h2>

                <p class="muted">
                    Tambahkan setiap hewan yang
                    akan dititipkan.
                </p>

                <div id="petContainer"></div>

                <button type="button"
                        class="add-pet"
                        id="addPet">
                    + Tambah Hewan
                </button>

                <noscript>
                    Aktifkan JavaScript untuk menggunakan
                    formulir pemesanan ini.
                </noscript>

            </div>

        </div>

        {{-- Ringkasan pemesanan --}}
        <aside class="booking-summary">

            <div class="booking-card">

                <h2>Ringkasan Pemesanan</h2>

                <div class="summary-line">
                    <span>Durasi penitipan</span>
                    <strong id="totalDays">0 hari</strong>
                </div>

                <div class="summary-line">
                    <span>Jumlah hewan</span>
                    <strong id="totalPets">1 ekor</strong>
                </div>

                <div class="summary-line">
                    <span>Kapasitas kamar</span>
                    <strong id="roomCapacity">-</strong>
                </div>

                <div class="booking-total"
                     id="totalPrice"
                     aria-live="polite">
                    Rp0
                </div>

                <p class="muted">
                    Estimasi total biaya perawatan.
                    Total akhir dihitung oleh server.
                </p>

                <button type="submit"
                        class="booking-submit">
                    Ajukan Pemesanan
                </button>

                <p class="muted">
                    Pemesanan akan menunggu
                    konfirmasi Admin.
                </p>

            </div>

        </aside>

    </div>

</form>

{{-- Template untuk menambahkan hewan --}}
<template id="petTemplate">

    <div class="pet-item">

        <div class="pet-header">

            <strong class="pet-title">
                Hewan
            </strong>

            <button type="button"
                    class="remove-pet">
                Hapus
            </button>

        </div>

        <div class="pet-preview">

            <img class="preview-image"
                 alt="Foto paket perawatan"
                 hidden>

            <div class="pet-placeholder">
                🐾
            </div>

            <div>
                <strong class="preview-name">
                    Pilih paket perawatan
                </strong>

                <p class="preview-price">
                    Rp0 / hari
                </p>
            </div>

        </div>

        <div class="booking-field">

            <label>
                Paket Perawatan

                <select class="package-select"
                        data-field="care_package_id"
                        required>

                    <option value="">
                        -- Pilih Paket --
                    </option>

                    @foreach($packages as $package)

                        <option
                            value="{{ $package->id }}"
                            data-price="{{ $package->daily_price }}"
                            data-type="{{ $package->animal_type_id }}"
                            data-name="{{ $package->name }}"
                            data-image="{{ $package->image
                                ? asset('storage/'.$package->image)
                                : '' }}"
                        >
                            {{ $package->name }}
                            - Rp{{ number_format(
                                $package->daily_price,
                                2, ',', '.'
                            ) }}/hari
                        </option>

                    @endforeach

                </select>
            </label>

        </div>

        <div class="booking-two">

            <div class="booking-field">

                <label>
                    Nama Hewan

                    <input
                        type="text"
                        data-field="pet_name"
                        maxlength="150"
                        placeholder="Contoh: Milo"
                        required
                    >
                </label>

            </div>

            <div class="booking-field">

                <label>
                    Usia Hewan (Bulan)

                    <input
                        type="number"
                        data-field="pet_age"
                        min="0"
                        max="600"
                        placeholder="Contoh: 12"
                    >
                </label>

            </div>

        </div>

        <div class="booking-field">

            <label>
                Catatan Khusus

                <textarea
                    data-field="special_notes"
                    rows="3"
                    maxlength="2000"
                    placeholder="Makanan, kebutuhan, atau kondisi hewan..."
                ></textarea>
            </label>

        </div>

        <div class="summary-line">
            <span>Subtotal hewan</span>

            <strong class="pet-subtotal">
                Rp0
            </strong>
        </div>

    </div>

</template>

<script>

    const petContainer =
        document.getElementById('petContainer');

    const petTemplate =
        document.getElementById('petTemplate');

    const roomSelect =
        document.getElementById('room_id');

    const startDate =
        document.getElementById('start_date');

    const endDate =
        document.getElementById('end_date');

    const addPetButton =
        document.getElementById('addPet');

    const initialPets =
        {{ \Illuminate\Support\Js::from($initialPets) }};

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });

    // Mengambil seluruh form hewan
    function getPets() {
        return Array.from(
            petContainer.querySelectorAll('.pet-item')
        );
    }

    // Menghitung durasi penitipan
    function getDuration() {

        if (!startDate.value || !endDate.value) {
            return 0;
        }

        const start = new Date(
            startDate.value + 'T00:00:00Z'
        );

        const end = new Date(
            endDate.value + 'T00:00:00Z'
        );

        const days =
            (end - start) / (1000 * 60 * 60 * 24);

        return days > 0 ? Math.round(days) : 0;
    }

    // Mengambil kapasitas kamar
    function getCapacity() {

        const option =
            roomSelect.selectedOptions[0];

        return Number(
            option?.dataset.capacity || 20
        );
    }

    // Mengatur nama input agar sesuai controller
    function reindexPets() {

        const pets = getPets();

        pets.forEach((pet, index) => {

            pet.querySelector('.pet-title')
                .textContent = 'Hewan ' + (index + 1);

            pet.querySelectorAll('[data-field]')
                .forEach(field => {

                    field.name =
                        `pets[${index}][${field.dataset.field}]`;

                });

            pet.querySelector('.remove-pet')
                .disabled = pets.length === 1;

        });

    }

    // Menampilkan foto paket yang dipilih
    function updatePreview(pet) {

        const select =
            pet.querySelector('.package-select');

        const option =
            select.selectedOptions[0];

        const image =
            pet.querySelector('.preview-image');

        const placeholder =
            pet.querySelector('.pet-placeholder');

        pet.querySelector('.preview-name')
            .textContent =
                option?.dataset.name ||
                'Pilih paket perawatan';

        pet.querySelector('.preview-price')
            .textContent =
                rupiah.format(
                    Number(option?.dataset.price || 0)
                ) + ' / hari';

        const imageUrl =
            option?.dataset.image;

        if (imageUrl) {

            image.src = imageUrl;
            image.hidden = false;
            placeholder.hidden = true;

        } else {

            image.removeAttribute('src');
            image.hidden = true;
            placeholder.hidden = false;

        }

    }

    // Menyesuaikan paket dengan jenis kamar
    function filterPackages() {

        const roomType =
            roomSelect.selectedOptions[0]?.dataset.type;

        getPets().forEach(pet => {

            const select =
                pet.querySelector('.package-select');

            Array.from(select.options).forEach(option => {

                if (!option.value) return;

                const invalid =
                    roomType &&
                    option.dataset.type !== roomType;

                option.hidden = Boolean(invalid);
                option.disabled = Boolean(invalid);

            });

            if (select.selectedOptions[0]?.disabled) {
                select.value = '';
            }

            updatePreview(pet);

        });

    }

    // Menghitung estimasi total biaya
    function calculateTotal() {

        const duration = getDuration();

        const pets = getPets();

        let totalCents = 0;

        pets.forEach(pet => {

            const option = pet
                .querySelector('.package-select')
                .selectedOptions[0];

            const dailyPrice = Number(
                option?.dataset.price || 0
            );

            const subtotalCents =
                Math.round(dailyPrice * 100) * duration;

            totalCents += subtotalCents;

            pet.querySelector('.pet-subtotal')
                .textContent =
                    rupiah.format(subtotalCents / 100);

            updatePreview(pet);

        });

        document.getElementById('totalDays')
            .textContent = duration + ' hari';

        document.getElementById('totalPets')
            .textContent = pets.length + ' ekor';

        document.getElementById('roomCapacity')
            .textContent = roomSelect.value
                ? getCapacity() + ' ekor'
                : '-';

        document.getElementById('totalPrice')
            .textContent = rupiah.format(totalCents / 100);

        addPetButton.disabled =
            pets.length >= Math.min(getCapacity(), 20);

    }

    // Menambahkan form hewan
    function addPet(data = {}) {

        const fragment =
            petTemplate.content.cloneNode(true);

        const pet =
            fragment.querySelector('.pet-item');

        pet.querySelectorAll('[data-field]')
            .forEach(field => {

                field.value =
                    data[field.dataset.field] ?? '';

            });

        pet.querySelector('.remove-pet')
            .addEventListener('click', function () {

                if (getPets().length > 1) {

                    pet.remove();

                    reindexPets();

                    calculateTotal();

                }

            });

        pet.querySelector('.package-select')
            .addEventListener('change', calculateTotal);

        pet.querySelector('.preview-image')
            .addEventListener('error', function () {

                this.hidden = true;

                pet.querySelector('.pet-placeholder')
                    .hidden = false;

            });

        petContainer.appendChild(fragment);

        reindexPets();

        filterPackages();

        calculateTotal();

    }

    // Tombol tambah hewan
    addPetButton.addEventListener('click', function () {

        if (getPets().length >= Math.min(getCapacity(), 20)) {

            alert('Kapasitas kamar sudah tercapai.');

            return;

        }

        addPet();

    });

    // Ketika pilihan kamar berubah
    roomSelect.addEventListener('change', function () {

        filterPackages();

        calculateTotal();

    });

    // Ketika tanggal berubah
    startDate.addEventListener('change', calculateTotal);

    endDate.addEventListener('change', calculateTotal);

    // Validasi sebelum form dikirim
    document.getElementById('bookingForm')
        .addEventListener('submit', function (event) {

            if (getDuration() < 1 || getDuration() > 365) {

                event.preventDefault();

                alert('Durasi penitipan harus 1 sampai 365 hari.');

                return;

            }

            if (getPets().length > getCapacity()) {

                event.preventDefault();

                alert('Jumlah hewan melebihi kapasitas kamar.');

            }

        });

    // Memulihkan isian jika validasi gagal
    const savedPets = initialPets &&
        typeof initialPets === 'object'
        ? Object.values(initialPets)
        : [];

    if (savedPets.length > 0) {

        savedPets.slice(0, 20).forEach(data => {

            addPet(data || {});

        });

    } else {

        addPet();

    }

</script>

@endsection
