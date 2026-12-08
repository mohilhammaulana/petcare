# PetCare — Penitipan dan Perawatan Hewan

Project UAS PWBF. Laravel 12 dan PostgreSQL. Versi ini merupakan fondasi autentikasi/RBAC dan M1 anggota 1, bukan aplikasi kelompok yang telah selesai.

## Menjalankan project

Syarat: PHP >= 8.2 sesuai composer.lock (aktifkan PDO PostgreSQL, mbstring, DOM/XML dan ekstensi Composer yang diperlukan), Composer, PostgreSQL, Git. Tampilan sementara memakai CSS lokal di `public/css/petcare.css`; tidak membutuhkan npm untuk halaman ini.

Untuk laptop yang sudah memiliki project, **jangan ganti `.env`, jangan hapus `.git`, dan jangan jalankan `migrate:fresh`**. Salin file hasil perbaikan ke project lokal setelah membuat backup. Untuk instalasi baru:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database `petcare_db` di PostgreSQL jika belum ada. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` pada `.env`, lalu jalankan:

```powershell
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=9000 --no-reload
```

Jika storage link sudah ada, tidak perlu membuatnya ulang. Setelah memindahkan project dari folder lama, periksa apakah link masih mengarah ke folder yang benar. Gunakan port lain yang sebelumnya berfungsi jika 9000 tidak tersedia, dan sesuaikan APP_URL pada `.env`.

Alamat: `http://127.0.0.1:9000/`, `/login`, `/register`, `/paket`, `/admin/care-packages`.

## Akun seeder lokal/demo

| Role | Email | Password demo |
|---|---|---|
| Admin | admin@petcare.test | Admin123! |
| Pengguna | pengguna@petcare.test | Pengguna123! |
| Keeper | keeper@petcare.test | Keeper123! |

`UserSeeder` hanya membuat akun tetap ini pada environment local/testing. Akun yang sudah ada tidak direset otomatis; gunakan password lokal yang sudah ditetapkan. Registrasi publik selalu memberi role `pengguna`.

## Pembagian tugas (nama/NIM dilengkapi kelompok)

| Anggota | Tanggung jawab |
|---|---|
| 1 / Ketua | GitHub, autentikasi, RBAC, seeder akun, M1 paket perawatan, T1 pemesanan |
| 2 | Layout/Guest/dashboard, M2 jenis hewan, T2 konfirmasi |
| 3 | Pengujian otomatis, README/ERD, M3 kamar, T3 check-in, Docker opsional |
| 4 | Query Builder laporan, review PR, T4 check-out, T5 pembayaran |

**Catatan integrasi:** migration, model, dan seeder `animal_types` dasar ditambahkan di versi ini sebagai dependensi M1. CRUD M2 tetap dikerjakan anggota 2. Sepakati kontribusi ini sebelum merge, dan jangan buat migration/model/seeder kedua untuk tabel yang sama. Layout publik/dashboard saat ini sementara, anggota 2 dapat melanjutkan dari layout `layouts/packages.blade.php` dan stylesheet bersama.

## Matriks akses rancangan

| Fitur | Guest | Admin | Pengguna | Keeper |
|---|---|---|---|---|
| M1 paket | R (aktif) | CRUD | R (aktif) | R (aktif) |
| M2 jenis hewan | - | CRUD | R | R |
| M3 kamar | - | CRUD | - | R |
| T1 pemesanan | - | R | CR miliknya | R |
| T2 konfirmasi | - | CR | R miliknya | R |
| T3 check-in | - | R | R miliknya | CR |
| T4 pengambilan | - | R | R miliknya | CR |
| T5 pembayaran | - | RU | CR miliknya | - |
| Laporan | - | R | - | - |

Hanya autentikasi, dashboard sementara, katalog dan CRUD M1 yang tersedia dalam versi ini. Baris M2–T5 adalah rancangan, bukan fitur yang sudah selesai. Role Keeper tambahan serta T2 konfirmasi perlu konfirmasi dosen apabila belum disepakati.

## ERD ringkas / rencana

```mermaid
erDiagram
    ROLES ||--o{ USERS : role_id
    ANIMAL_TYPES ||--o{ CARE_PACKAGES : animal_type_id
    ANIMAL_TYPES ||--o{ ROOMS : animal_type_id
    USERS ||--o{ BOOKINGS : user_id
    ROOMS ||--o{ BOOKINGS : room_id
    BOOKINGS ||--o{ BOOKING_DETAILS : booking_id
    CARE_PACKAGES ||--o{ BOOKING_DETAILS : care_package_id
    BOOKINGS ||--o| BOOKING_CONFIRMATIONS : booking_id
    BOOKINGS ||--o| CHECK_INS : booking_id
    BOOKINGS ||--o| CHECK_OUTS : booking_id
    BOOKINGS ||--o| PAYMENTS : booking_id
```

Tabel `rooms`, `bookings`, `booking_details`, `booking_confirmations`, `check_ins`, `check_outs`, `payments` belum dibuat di versi ini. ERD di atas adalah rancangan ringkas; anggota 3 perlu menambahkan FK langsung ke kamar dan pelaku pada transaksi saat finalisasi.

## Pengujian

```powershell
php artisan optimize:clear
php artisan route:list
php artisan test
```

`phpunit.xml` menggunakan SQLite `:memory:` secara eksplisit untuk pengujian lokal terisolasi, bukan database PostgreSQL project. Aktifkan `pdo_sqlite`, `mbstring`, `dom`, `xmlwriter` dan ekstensi PHPUnit lain. Pengujian SQLite tidak menggantikan pengujian PostgreSQL manual. Jangan arahkan RefreshDatabase ke database kerja. Pengujian proteksi penghapusan paket harus ditambahkan ketika FK `booking_details.care_package_id` (restrictOnDelete) sudah tersedia.

## Git workflow

`main` untuk versi final, `develop` untuk integrasi, `feature/anggota1` sampai `feature/anggota4` untuk masing-masing anggota. Cek `git status`, commit, push, dan ajukan PR ke `develop`. Jangan push `.env`, `vendor`, database lokal, atau log. README final dan nama anggota masih menjadi tanggung jawab anggota 3.
