# PetCare — Penitipan dan Perawatan Hewan

Project UAS PWBF. Laravel 12 dan PostgreSQL. Aplikasi ini mempertahankan autentikasi/RBAC, paket perawatan, dan transaksi pemesanan multi-hewan sambil melengkapi modul PetCare.

## Menjalankan project

Syarat: PHP >= 8.2 sesuai composer.lock (aktifkan PDO PostgreSQL (`pdo_pgsql`), mbstring, DOM/XML dan ekstensi Composer yang diperlukan), Composer, PostgreSQL, Git. Tampilan memakai CSS lokal di `public/css/`; tidak membutuhkan npm. Foto dan font publik masih memerlukan koneksi internet.

Untuk laptop yang sudah memiliki project, **jangan ganti `.env`, jangan hapus `.git`, dan jangan jalankan `migrate:fresh`**. Salin file hasil perbaikan ke project lokal setelah membuat backup. Untuk instalasi baru:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Untuk **instalasi baru**, buat database PostgreSQL kosong `petcare_db` melalui pgAdmin, sesuaikan `DB_CONNECTION=pgsql`, `DB_PORT=5432`, `DB_USERNAME` dan `DB_PASSWORD` di `.env`, kemudian jalankan perintah berikut. Gunakan migration dan seeder Laravel; `database/mysql_petcare.sql` adalah artefak versi MySQL lama, **jangan diimpor ke PostgreSQL**. Untuk database yang sudah berisi data, tinjau migration pending dan buat backup database sebelum menjalankan migration; jangan mengulang seeder tanpa memeriksa isinya.

```powershell
php artisan config:clear
php artisan migrate:status
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=9000 --no-reload
```

Jika storage link sudah ada, tidak perlu membuatnya ulang. Setelah memindahkan project dari folder lama, periksa apakah link masih mengarah ke folder yang benar. Gunakan port lain yang sebelumnya berfungsi jika 9000 tidak tersedia, misalnya `php -S 127.0.0.1:9876 -t public` dari root project, dan sesuaikan APP_URL pada `.env`.

Alamat: `http://127.0.0.1:9000/`, `/login`, `/register`, `/paket`, `/admin/care-packages`, `/admin/animal-types`, `/admin/rooms`, `/admin/bookings`, `/keeper/check-ins`.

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
| 2 | Layout/Guest/dashboard, M2 jenis hewan, T2 konfirmasi; integrasi M3 kamar dan T3 check-in |
| 3 | Pengujian otomatis, README/ERD, Docker opsional |
| 4 | Query Builder laporan, review PR, T4 check-out, T5 pembayaran |

**Catatan integrasi:** CRUD jenis hewan memakai tabel `animal_types` yang sudah tersedia sebagai dependensi paket perawatan. Kamar mempertahankan `rooms` yang sudah ada, dengan tipe hewan, kapasitas, dan status. T2 menyimpan admin/waktu tinjauan; T3 menyimpan keeper/waktu check-in serta kondisi awal tiap hewan di `booking_details`.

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

T1 tetap memakai header `bookings` dan detail per hewan di `booking_details`. Reservasi berstatus pending ikut memesan kapasitas; penolakan melepaskan kapasitas kamar. Status ruang occupied berubah otomatis saat check-in.

## ERD ringkas / rencana

```mermaid
erDiagram
    ROLES ||--o{ USERS : role_id
    ANIMAL_TYPES ||--o{ CARE_PACKAGES : animal_type_id
    ANIMAL_TYPES ||--o{ ROOMS : animal_type_id
    USERS ||--o{ BOOKINGS : user_id
    USERS ||--o{ BOOKINGS : reviewed_by
    USERS ||--o{ BOOKINGS : checked_in_by
    ROOMS ||--o{ BOOKINGS : room_id
    BOOKINGS ||--o{ BOOKING_DETAILS : booking_id
    CARE_PACKAGES ||--o{ BOOKING_DETAILS : care_package_id
```

Skema aktif didefinisikan oleh migration Laravel. Informasi admin/waktu konfirmasi disimpan di `bookings`; keeper/waktu check-in di `bookings`; kondisi awal disimpan per hewan di `booking_details`.

## Pengujian

```powershell
php artisan optimize:clear
php artisan route:list
php artisan test
```

`phpunit.xml` menggunakan SQLite `:memory:` secara eksplisit untuk pengujian lokal terisolasi, bukan database PostgreSQL project. Aktifkan `pdo_sqlite`, `mbstring`, `dom`, `xmlwriter` dan ekstensi PHPUnit lain. Pengujian SQLite tidak menggantikan pengujian integrasi dan penguncian transaksi pada PostgreSQL. Jangan arahkan RefreshDatabase ke database kerja.

## Git workflow

`main` untuk versi final, `develop` untuk integrasi, `feature/anggota1` sampai `feature/anggota4` untuk masing-masing anggota. Cek `git status`, commit, push, dan ajukan PR ke `develop`. Jangan push `.env`, `vendor`, database lokal, atau log. README final dan nama anggota masih menjadi tanggung jawab anggota 3.
