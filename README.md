# PetCare — Sistem Informasi Penitipan dan Perawatan Hewan

Project UAS Pengembangan Perangkat Lunak Web (Framework) Praktikum. PetCare mengelola katalog paket, reservasi beberapa hewan, kamar penitipan, konfirmasi, check-in, check-out, pembayaran manual dan laporan. Aplikasi menggunakan Laravel 12, Blade, Eloquent, Query Builder, PostgreSQL dan Git/GitHub. SQLite in-memory hanya digunakan untuk automated testing.

**Status:** dokumentasi kandidat final anggota 1–4. Acuan source: `petcare(3).zip`, develop `0eadb4e` (PR #7), ditambah patch finalisasi 01–04. Hasil pengujian yang sudah dilaporkan: 50 passed / 314 assertions pada integrasi; 52 passed / 328 assertions setelah patch 01. Target setelah semua patch: 58 tes lulus. Hasil akhir, instalasi baru dan pengujian PostgreSQL masih perlu dibuktikan sebelum pengumpulan.

## Anggota dan kontribusi

Isi nama/NIM asli dan lengkapi bukti kontribusi, termasuk review PR. Pembagian tanggung jawab mengikuti bagian 4.2 PDF UAS; bantuan lintas anggota dicatat terpisah.

| Anggota | Nama / NIM | Tanggung jawab | Kontribusi tercatat / perlu dilengkapi |
|---|---|---|---|
| 1 (ketua) | [Nama 1] / [NIM 1] | Repo, branch, auth, RBAC, seeder akun, M1, T1 | Fondasi aplikasi dan integrasi PR #5; penyempurnaan M1 |
| 2 | [Nama 2] / [NIM 2] | Layout Blade, Guest, dashboard, M2, T2 | M2/T2 dan bantuan M3/T3 (commit `046751d`, PR #4) |
| 3 | [Nama 3] / [NIM 3] | Automated testing, README, ERD, M3, T3; Docker opsional | CRUD kamar (commit `74954ee`); lengkapi bukti T3, testing dan dokumentasi yang benar-benar dikerjakan |
| 4 | [Nama 4] / [NIM 4] | T4, T5, Query Builder, review PR | T4/T5/laporan dan tes (PR #7); lengkapi bukti review aktual |

## Data master dan transaksi

| ID | Modul | Pelaku | Implementasi utama |
|---|---|---|---|
| M1 | Paket perawatan | Admin | CarePackageController, care_packages |
| M2 | Jenis hewan | Admin | AnimalTypeController, animal_types |
| M3 | Kamar penitipan | Admin | RoomController, rooms |
| T1 | Pemesanan header-detail | Pengguna | BookingController, bookings + booking_details |
| T2 | Konfirmasi / penolakan | Admin | AdminBookingController, bookings |
| T3 | Check-in dan kondisi awal per hewan | Keeper | KeeperCheckInController, bookings + booking_details + rooms |
| T4 | Check-out, kondisi akhir per booking | Keeper | CheckoutController, checkouts + bookings + rooms |
| T5 | Pembayaran manual dan verifikasi | Pengguna, Admin | PaymentController, AdminPaymentController, payments + bookings |
| — | Laporan rekap Query Builder | Admin | ReportController |

### Alur bisnis

`pending` → `confirmed` → `checked_in` → `checked_out` → `awaiting_verification` → `completed`.

- T2 dapat mengubah pending menjadi rejected (ditolak). Konfirmasi tidak mengubah kamar menjadi occupied.
- T1: satu kamar untuk satu booking pada jadwal yang bertabrakan; beberapa hewan dalam satu booking diperbolehkan sesuai kapasitas dan jenis kamar. Tanggal masuk inklusif, tanggal keluar eksklusif. Harga disalin dari database ke detail booking; perubahan harga paket tidak mengubah nominal historis.
- T3: hanya booking confirmed dalam rentang tanggal, kamar available; simpan kondisi awal tiap hewan dan ubah kamar menjadi occupied. Booking checked_in yang lewat tanggal keluar masih tampil di dashboard Keeper (patch 02).
- T4: hanya booking checked_in, satu checkout per booking. Catat kondisi akhir dan Keeper/waktu. Kamar kembali available bila tidak ada booking checked_in lain pada kamar itu.
- T5: hanya pemilik booking checked_out dapat mengajukan pembayaran. Nominal dari total_price; metode transfer, QRIS atau tunai adalah simulasi pencatatan manual, bukan payment gateway. Admin mengonfirmasi atau menolak. Jika ditolak, booking kembali checked_out, histori pembayaran tetap ada dan pengguna boleh mengajukan ulang. Status payment tersendiri: pending, confirmed, rejected.
- Laporan: pendapatan per bulan dan jenis hewan (hanya pembayaran confirmed; filter periode WIB berdasarkan confirmed_at), booking per status, penggunaan paket (tidak menghitung rejected), penggunaan kamar (hari reservasi, bukan durasi aktual; tidak menghitung pending/rejected). Tiga rekap terakhir tidak mengikuti filter pendapatan.

## ERD dan dokumen

![ERD bisnis PetCare](docs/PetCare_ERD_Final.png)

- [ERD SVG](docs/PetCare_ERD_Final.svg) · [DBML](docs/PetCare_ERD_Final.dbml)
- [Kamus data](docs/Kamus_Data.md)
- [Matriks hak akses lengkap](docs/Matriks_Hak_Akses.md)
- [Checklist UAS](docs/Checklist_UAS.md)
- [Ringkasan implementasi anggota 4](docs/Panduan_Anggota_4.md)

ERD bisnis terdiri dari 9 tabel dan 14 FK, tidak mencakup tabel infrastruktur Laravel. Cocokkan dengan migration dan PostgreSQL aktual.

## Matriks hak akses ringkas

| Fitur | Guest | Admin (Role 1) | Pengguna (Role 2) | Keeper (tambahan) |
|---|---|---|---|---|
| Beranda | R | R | R | R |
| Login / registrasi | C sesi / akun | — | — | — |
| Dashboard | — | R sendiri | R sendiri | R sendiri |
| Logout | — | U sesi | U sesi | U sesi |
| M1 paket | R aktif | CRUD | R aktif | R aktif |
| M2 jenis hewan | R* | CRUD | R* | R* |
| M3 kamar | — | CRUD | R* | R* |
| T1 booking | — | R | CR miliknya | R terbatas* |
| T2 konfirmasi / penolakan | — | RU | R status miliknya* | R booking confirmed* |
| T3 check-in | — | R informasi* | R status miliknya* | RU booking + kondisi awal |
| T4 check-out | — | R status booking* | R status miliknya* | CR checkout melalui proses T4 |
| T5 pembayaran | — | RU verifikasi | CR miliknya | — |
| Laporan Query Builder | — | R | — | — |

R* = informasi melalui halaman yang diizinkan. Lihat matriks lengkap untuk route dan batasan.

## Instalasi baru (Windows / PowerShell)

Prasyarat: Git, Composer, PHP minimal 8.2 sesuai composer.json dan composer.lock, PostgreSQL, ekstensi pdo_pgsql dan pdo_sqlite (tes), ekstensi lain sesuai kebutuhan Composer. GitHub repository harus dapat diakses oleh akun yang digunakan. Layout saat ini memakai CSS publik langsung (tidak memerlukan npm untuk halaman yang tersedia). Foto/font eksternal mungkin membutuhkan internet.

```powershell
git clone -b develop https://github.com/mohilhammaulana/petcare.git
cd petcare
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Untuk instalasi bersih, buat database PostgreSQL kosong melalui pgAdmin, contoh `petcare_demo_baru`. Ubah konfigurasi `.env` sesuai kredensial lokal (jangan commit file ini):

```ini
APP_ENV=local
APP_URL=http://127.0.0.1:9876
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=petcare_demo_baru
DB_USERNAME=postgres
DB_PASSWORD=isi_password_lokal
```

```powershell
php artisan optimize:clear
php artisan migrate --seed
php artisan storage:link
php artisan migrate:status
php -S 127.0.0.1:9876 -t public
```

Buka http://127.0.0.1:9876/ . Jika storage link sudah ada, tidak perlu dibuat ulang. Gunakan `php artisan serve --port=9876` sebagai alternatif. Jika menggunakan port lain, sesuaikan APP_URL.

Seeder memanggil RoleSeeder, UserSeeder, AnimalTypeSeeder, CarePackageSeeder, RoomSeeder. Pada database kosong: 3 role login, 3 akun, 3 jenis hewan, 9 paket, 9 kamar. Data transaksi dibuat melalui UI saat demo; tidak disediakan oleh seeder utama.

### Akun demo lokal

| Role | Email | Password demo |
|---|---|---|
| Admin | admin@petcare.test | Admin123! |
| Pengguna | pengguna@petcare.test | Pengguna123! |
| Keeper | keeper@petcare.test | Keeper123! |

Akun ini hanya di-seed pada APP_ENV local/testing. UserSeeder menggunakan firstOrCreate dan tidak mereset password akun lama. Jangan gunakan password demo di produksi.

### Memperbarui project yang sudah ada

Periksa perubahan lokal dengan `git status`; simpan pekerjaan yang belum di-commit secara terpisah. Pada develop yang bersih, jalankan `git pull --ff-only origin develop`, `composer install`, `php artisan optimize:clear` dan `php artisan migrate:status`. Cadangkan database sebelum `php artisan migrate`. Jangan menjalankan migrate:fresh pada database berisi data penting. Jangan menyalin .env dari komputer lain.

## Testing

```powershell
php artisan optimize:clear
php artisan test
```

phpunit.xml memaksa SQLite in-memory untuk memisahkan pengujian dari PostgreSQL utama. Terdapat 58 fungsi test setelah patch 01–04. Bukti terakhir 52 passed, 328 assertions; target 58 passed belum diverifikasi di laptop kelompok. Catat hasil aktual di sini setelah menjalankan ulang. Pengujian SQLite tidak menggantikan pengujian PostgreSQL, termasuk lockForUpdate dan ekspresi SQL laporan.

## Demo singkat

1. Login Admin: periksa CRUD master dan proteksi penghapusan.
2. Login Pengguna: pesan satu kamar dan paket sesuai jenis; tanggal masuk hari ini, tanggal keluar setelahnya.
3. Login Admin: konfirmasi booking pending.
4. Login Keeper: check-in, isi kondisi awal per hewan; cek status kamar occupied.
5. Login Keeper: check-out, isi kondisi akhir; cek booking checked_out dan kamar available bila kosong.
6. Login Pengguna: ajukan pembayaran manual simulasi.
7. Login Admin: konfirmasi pembayaran dan lihat laporan; booking completed. Uji penolakan dan pengajuan ulang pada booking lain.

## Git dan pengumpulan

Branch develop merupakan basis integrasi. Penyempurnaan melalui feature/finalisasi-uas dan PR setelah review dan tes lulus. Pastikan versi main yang lama tidak menimpa develop; lakukan rekonsiliasi dengan tim sebelum rilis. Jangan commit .env, vendor, node_modules, log, kredensial atau patch lokal. Buat arsip source dari commit final menggunakan git archive setelah memeriksa file tracked. Docker opsional, bukan syarat wajib.
