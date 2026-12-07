# Catatan cross-check PetCare — anggota 1

## Temuan dari ZIP awal

- Laravel 12.75.0, PostgreSQL dikonfigurasi, kode AuthController, RoleMiddleware, DashboardController, User/Role serta seeder tersedia.
- `storage/logs/laravel.log` mencatat `SQLSTATE[42P01]` karena tabel `animal_types` belum tersedia ketika migration `care_packages` dijalankan. Juga ada error historis penulisan `pqsql` dan namespace PHP; lint kode sumber saat ini tidak menunjukkan error sintaks tersebut.
- Controller dan route M1 ada, tetapi seluruh view M1 belum tersedia; `DatabaseSeeder` hanya memanggil role dan user.
- `.env.example` masih SQLite, `UserFactory` belum memiliki `role_id`, tampilan masih layout hijau sederhana dan halaman welcome bawaan Laravel.
- ZIP awal mengandung `.env`, `.git`, vendor, database SQLite dan log. Semuanya dikecualikan dari ZIP sumber bersih; jangan menimpa riwayat Git atau konfigurasi lokal saat menyalin.

## Perubahan

1. Tambah migration `2026_12_07_000300_create_animal_types_table.php`, model AnimalType dan AnimalTypeSeeder sebagai fondasi bersama M2 yang diperlukan M1. Anggota 2 tetap memiliki CRUD dan pengembangan M2.
2. Pertahankan nama migration roles `2026_12_07_114655`, users-role `2026_12_07_115100`, dan care_packages `2026_12_07_121808` untuk menghindari migration ulang. Jangan rename file yang sudah pernah dijalankan. Migration M2 baru diurutkan sebelum care_packages.
3. Sambungkan seeder dengan urutan role, user, jenis hewan, paket; contoh awal 3 jenis hewan × 3 paket. Seeder akun demo dibatasi lingkungan local/testing, tanpa reset akun lama.
4. Lengkapi view admin (daftar, form tambah/edit, detail, hapus), katalog publik, pagination, media/foto, layout bersama, CSS tosca, landing dan dashboard sementara. Foto belum diisi secara default: tersedia placeholder dan upload admin. Desain final tetap milik anggota 2.
5. Rapikan route, pencarian lintas database `whereLike`, pengurutan pagination, validasi kata kunci, tampilan status, dan penanganan kegagalan FK. Akses CRUD melalui auth dan role:admin; katalog hanya aktif.
6. Sesuaikan `.env.example` PostgreSQL, factory user, tes autentikasi/RBAC dan CRUD M1. Password demo bukan password produksi.

## Langkah aman setelah menyalin file

1. Backup folder project dan database bila berisi data penting. Salin isi folder `petcare` pada ZIP ke `C:\laragon\www\petcare` (atau lokasi aktual), jangan hapus `.git` atau `.env` asli. Jika ada pekerjaan setelah ZIP dibuat, bandingkan dulu sebelum menimpa file.
2. Di terminal project: `git status`, `php artisan config:clear`, `php artisan migrate:status`, `php artisan migrate`, `php artisan db:seed`, `php artisan storage:link`.
3. Jika migration menampilkan `care_packages already exists` atau `animal_types already exists`, jangan menghapus tabel maupun memakai migrate:fresh. Periksa `php artisan migrate:status` dan struktur tabel di pgAdmin; selesaikan perbedaan migration dengan anggota terkait terlebih dahulu. PostgreSQL biasanya membatalkan DDL migration yang gagal di dalam transaksi.
4. Jalankan website dan uji login 3 role, akses 403, katalog, CRUD, pencarian, halaman 2, upload foto dan paket nonaktif. Tes otomatis tersedia tetapi belum bisa dijalankan di lingkungan pemeriksaan ini karena ekstensi PHP tidak tersedia.
5. Sebelum push, `git check-ignore .env`, `git ls-files .env` (seharusnya kosong), periksa `git status`. Commit di feature/anggota1 dan koordinasikan perubahan fondasi M2 lewat PR ke develop.

## Ketergantungan tahap selanjutnya

- Nama migration yang disepakati sebelumnya untuk T1 (000600/000700) **jangan dipakai** jika berurutan sebelum `121808_create_care_packages_table`. Usulkan `2026_12_07_121900_create_rooms_table.php`, `122000_create_bookings_table.php`, `122100_create_booking_details_table.php`, `122200_create_booking_confirmations_table.php`, `122300_create_check_ins_table.php`, `122400_create_check_outs_table.php`, `122500_create_payments_table.php`. Hanya berlaku bagi migration yang belum dibuat/dijalankan; sepakati dengan tim.
- T1 perlu tabel rooms dan FK ke care_packages melalui booking_details. Implementasikan header-detail, DB::transaction(), kapasitas, tanggal, harga server, kepemilikan, dan booking overlap. Proteksi hapus paket bergantung pada FK restrictOnDelete di booking_details (belum ada).
- T2–T5, CRUD M2/M3, laporan, ERD lengkap, README final dan integrasi belum selesai. Syarat PDF belum terpenuhi 100%.
