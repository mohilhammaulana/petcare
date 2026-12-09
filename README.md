# PetCare — Sistem Informasi Penitipan dan Perawatan Hewan

Project UAS Pengembangan Perangkat Lunak Web (Framework), kelompok 4 anggota. PetCare menyediakan katalog paket, reservasi beberapa hewan, pengelolaan kamar, persetujuan Admin, dan check-in Keeper. Laravel 12, Blade, PostgreSQL, Git/GitHub. SQLite hanya untuk automated testing.

**Status dokumen:** serah terima T1–T3, bukan versi final UAS. Acuan: develop `5774bf5`, patch desain dan penyelarasan T1–T3, perbaikan perbandingan tanggal Room, serta bukti pengujian integrasi commit `ca70086` (PR #5, remote develop `9c99102`): 28 passed, 263 assertions. Struktur PostgreSQL aktual dan uji manual masih harus diverifikasi pada laptop kelompok. T4, T5, dan laporan belum diimplementasikan pada acuan ini.

## Anggota dan pembagian tanggung jawab

Isi nama/NIM serta bukti kontribusi asli sebelum pengumpulan. Penanggung jawab sesuai PDF bagian 4.2; bantuan lintas anggota harus dicatat apa adanya.

| Anggota | Nama / NIM | Penanggung jawab | Kontribusi yang diketahui / perlu dilengkapi |
|---|---|---|---|
| 1 (ketua) | [isi nama dan NIM] | Repository, branch, autentikasi, RBAC, seeder akun, M1, T1 | Fondasi aplikasi; integrasi gabungan PR #5. |
| 2 | [isi nama dan NIM] | Layout Blade, Guest, dashboard, M2, T2 | Desain dan implementasi M2/T2; ikut mengerjakan M3/T3 pada commit `046751d`. |
| 3 | [isi nama dan NIM] | Automated testing, README, ERD, M3, T3; Docker opsional | Commit `74954ee` CRUD kamar; lengkapi kontribusi aktual T3, pengujian dan dokumen. |
| 4 | [isi nama dan NIM] | T4, T5, laporan Query Builder, review PR | Belum dikerjakan pada baseline; isi setelah pelaksanaan. |

## Modul

| ID | Modul | Pelaku | Status implementasi |
|---|---|---|---|
| M1 | Paket perawatan | Admin | Tersedia |
| M2 | Jenis hewan | Admin | Tersedia |
| M3 | Kamar penitipan | Admin | Tersedia |
| T1 | Pemesanan header-detail | Pengguna | Tersedia |
| T2 | Konfirmasi / penolakan | Admin | Tersedia |
| T3 | Check-in dan kondisi awal tiap hewan | Keeper | Tersedia |
| T4 | Check-out | Keeper | Rencana anggota 4 |
| T5 | Pembayaran manual simulasi dan verifikasi | Pengguna, Admin | Rencana anggota 4 |
| — | Laporan transaksi Query Builder | Admin | Rencana anggota 4 |

T1: `pending` → T2: `confirmed` atau `rejected` → T3: `checked_in` (hanya jika confirmed). Satu kamar untuk satu pemesanan pada jadwal yang sama; beberapa hewan boleh berada pada satu booking sesuai kapasitas dan jenis kamar. Rentang tanggal masuk inklusif, keluar eksklusif. Check-in mengubah kamar `available` menjadi `occupied`; kamar `maintenance` tidak menerima booking. Checkout belum ada, jadi jangan mengubah status kamar manual untuk menyimulasikan checkout.

## ERD dan dokumentasi

![ERD bisnis T1–T3](docs/PetCare_ERD_T1_T3.png)

- [Sumber ERD DBML](docs/PetCare_ERD_T1_T3.dbml)
- [Kamus data](docs/Kamus_Data.md)
- [Matriks hak akses](docs/Matriks_Hak_Akses.md)
- [Panduan anggota 4](docs/Panduan_Anggota_4.md)
- [Checklist UAS dan verifikasi](docs/Checklist_UAS.md)

## Matriks akses ringkas (aktual T1–T3)

C = create, R = read, U = update, D = delete; — = tidak ada akses langsung. Pengguna hanya dapat membaca booking sendiri. Akses tidak langsung ditandai dengan *.

| Fitur | Guest | Admin | Pengguna | Keeper |
|---|---|---|---|---|
| M1 paket | R aktif | CRUD | R aktif | R aktif |
| M2 jenis | R* | CRUD | R* | R* |
| M3 kamar | — | CRUD | R* | R* |
| T1 booking | — | R | CR miliknya | R terbatas |
| T2 keputusan | — | RU | R miliknya | R terkonfirmasi |
| T3 check-in | — | R | R miliknya | CRU melalui check-in |
| T4, T5, laporan | — | Belum tersedia | Belum tersedia | Belum tersedia |

*Informasi terkait di katalog/form/booking, bukan hak membuka route admin. Keeper adalah role tambahan; pastikan dosen mengizinkan empat tingkat akses (Guest + tiga role login). Rencana matriks T4/T5 tersedia pada dokumen terpisah.

## Instalasi baru (Windows / PowerShell)

Prasyarat: PHP >= 8.2 (ikuti kebutuhan composer.lock), Composer, Git, PostgreSQL, `pdo_pgsql`, `pdo_sqlite` untuk tes, serta ekstensi PHP yang diminta Composer/PHPUnit. CSS lokal tidak memerlukan npm untuk tampilan saat ini. Foto/font dari internet dapat memerlukan koneksi; siapkan aset lokal berizin sebelum demo offline.

Gunakan akun GitHub yang sudah memperoleh akses repository. Untuk instalasi **baru**:

```powershell
git clone -b develop https://github.com/mohilhammaulana/petcare.git
cd petcare
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Buat database PostgreSQL **kosong** melalui pgAdmin, misalnya `petcare_integrasi`. Isi `.env` dengan kredensial PostgreSQL milik sendiri (jangan commit atau bagikan).

```ini
APP_ENV=local
APP_URL=http://127.0.0.1:9876
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=petcare_integrasi
DB_USERNAME=postgres
DB_PASSWORD=
```

Isi DB_PASSWORD sesuai pengaturan lokal, sesuaikan username bila berbeda. Pastikan DB_URL tidak menimpa konfigurasi tersebut. Jangan impor `database/mysql_petcare.sql` (artefak MySQL lama).

```powershell
php artisan config:clear
php artisan tinker --execute="dump(config('database.default'), DB::connection()->getDatabaseName());"
```

Pastikan `pgsql` dan nama database baru benar. Untuk database kosong saja:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan migrate:status
php -S 127.0.0.1:9876 -t public
```

Buka http://127.0.0.1:9876. Jangan tutup terminal server. Jika storage link sudah ada, periksa targetnya. Alternatif server: `php artisan serve --host=127.0.0.1 --port=9876` apabila berfungsi di laptop masing-masing.

### Instalasi yang sudah ada

Jangan salin `.env.example` menimpa `.env` lama, jangan membuat ulang APP_KEY, jangan hapus `.git` atau menjalankan `migrate:fresh`. Backup data, cek `git status`, `git fetch origin`, dan tinjau migration pending sebelum `php artisan migrate`. Seeder hanya dijalankan bila diperlukan setelah meninjau dampaknya. Database lama `petcare_db` tidak otomatis dipindahkan ke `petcare_integrasi`.

## Akun seeder khusus local/testing

| Role | Email | Password demo |
|---|---|---|
| Admin | admin@petcare.test | Admin123! |
| Pengguna | pengguna@petcare.test | Pengguna123! |
| Keeper | keeper@petcare.test | Keeper123! |

Akun sudah ada tidak otomatis direset. Password demo bukan kredensial produksi. Registrasi selalu memberi role `pengguna`.

## Halaman utama

`/`, `/login`, `/register`, `/paket`, `/dashboard`, `/admin/care-packages`, `/admin/animal-types`, `/admin/rooms`, `/admin/bookings`, `/pengguna/bookings`, `/keeper/check-ins`.

## Pengujian

Pastikan `phpunit.xml` menggunakan `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `DB_URL` kosong dan foreign keys aktif. Jalankan di terminal lain:

```powershell
php artisan optimize:clear
php artisan view:cache
php artisan route:list
php artisan test
```

Baseline yang dilaporkan: 28 tests / 263 assertions. SQLite tidak membuktikan penguncian baris PostgreSQL; verifikasi manual dan uji transaksi paralel pada database PostgreSQL uji terpisah diperlukan. Lihat checklist untuk skenario demo T1–T3.

## Git workflow

`develop` adalah fondasi integrasi. Branch per anggota: `feature/anggota1`–`feature/anggota4`. Branch `main` hanya untuk rilis final setelah rekonsiliasi versi lama dan review. Jangan force push atau merge versi lama tanpa audit. Commit hanya file terkait, jangan `.env`, log, vendor, atau dump data pribadi. Setiap perubahan diajukan melalui PR ke develop. Simpan bukti review dan kontribusi aktual.
