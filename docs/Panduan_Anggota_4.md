# Panduan serah terima anggota 4

**Belum merupakan implementasi.** T4, T5, laporan dan pengujian tambahannya tetap dikerjakan oleh anggota 4 sesuai PDF bagian 4.2. Baseline: remote develop `9c99102` (PR #5), 28 tes / 263 assertions berdasarkan screenshot ketua. PostgreSQL untuk aplikasi, SQLite in-memory untuk pengujian.

## 1. Mulai dari branch yang benar

Untuk clone yang sudah ada, simpan pekerjaan terlebih dahulu. `git status` harus bersih sebelum switch. Gunakan akun GitHub sendiri dan konfigurasi author Git sesuai identitas sendiri; jangan memakai email orang lain. Pastikan sudah menerima undangan repository.

```powershell
git status
git fetch origin
git --no-pager log origin/develop..origin/feature/anggota4 --oneline
git switch feature/anggota4
git merge --ff-only origin/develop
```

Jika branch lokal belum ada: `git switch --track origin/feature/anggota4`. Jika remote juga belum ada, buat `git switch -c feature/anggota4 origin/develop`. Bila terdapat commit unik atau merge gagal, berhenti dan koordinasikan, jangan reset atau force push. Untuk clone baru, lihat README.

Gunakan PostgreSQL lokal dengan database tersendiri; jangan menimpa database anggota lain. Ikuti README untuk migrasi dan seeder. Pastikan 28 tes baseline lulus sebelum mengubah source. Untuk uji manual, buat booking baru hari ini, konfirmasi sebagai Admin, lalu check-in sebagai Keeper.

## 2. T4 — Check-out (usulan rancangan)

- Pertahankan struktur T2/T3 di `bookings` dan `booking_details`. Usulan kolom migration baru: `bookings.checked_out_by` (FK users), `checked_out_at` (timestamp), `booking_details.final_condition` (text). Nullable untuk riwayat lama. Tambahkan fillable/cast/relasi yang sesuai. Jangan edit migration yang sudah dijalankan.
- Tambahkan konstanta `STATUS_CHECKED_OUT = 'checked_out'`. Hanya booking `checked_in` yang boleh diproses Keeper, satu kali. Catat kondisi akhir setiap detail, pelaku dari sesi dan waktu dari server. Sepakati apakah pulang lebih awal diizinkan; jangan mengubah biaya historis T1 tanpa aturan kelompok.
- Gunakan `DB::transaction()` dan `lockForUpdate()` dengan urutan yang sama seperti T3: kamar → booking → detail. Periksa relasi kamar dan status setelah lock. Pastikan ID kondisi tepat sama dengan seluruh detail milik booking. Ubah booking menjadi checked_out dan kamar menjadi available setelah memastikan tidak ada booking checked_in lain. Jangan membuka kamar jika masih ditempati.
- T4 menjadi transaksi kedua yang mengubah master (setelah T3); status kamar tidak diubah manual melalui CRUD untuk menggantikan T4.
- Usulan file: migration baru, `app/Http/Controllers/KeeperCheckOutController.php`, `resources/views/keeper/check_outs/`, route `keeper.check-outs.*` di grup `auth` + `role:keeper`, serta `tests/Feature/CheckOutTest.php`. Sesuaikan sidebar `resources/views/layouts/packages.blade.php` dan dashboard.
- Tes minimum: sukses, duplikasi ditolak, role salah 403, status awal salah, detail kurang/asing ditolak, rollback, kamar tersedia setelah checkout.

## 3. T5 — Pembayaran manual simulasi (usulan rancangan)

Tidak ada uang sungguhan atau payment gateway. Usulan tabel `payments`: id, booking_id (FK), room_id (FK), user_id (FK), amount decimal(14,2), method, status, paid_at (waktu pengajuan), verified_by (FK users nullable), verified_at nullable, notes nullable, timestamps. Pilihan rancangan: satu baris per booking (unique booking_id), dengan pengajuan ulang memperbarui pembayaran ditolak; jika ingin riwayat setiap percobaan, sepakati model one-to-many dan proteksi satu pembayaran aktif sebelum membuat migration. Jangan membuat kedua rancangan sekaligus.

Alur: booking checked_out → Pengguna pemilik mengajukan pembayaran → awaiting_verification → Admin memverifikasi → completed. Bila ditolak, kembali ke checked_out agar dapat mengajukan ulang. Status pembayaran terpisah dari booking (misalnya pending, verified, rejected). Tetapkan nama status konsisten di model, filter, view, dan laporan.

- Jumlah bayar diambil dari `bookings.total_price` pada server, bukan input pengguna. Pastikan room_id konsisten dengan booking; user_id berasal dari akun pemilik. Tolak pembayaran milik orang lain, status salah, duplikasi, dan verifikasi ulang. Catat pelaku/waktu keputusan, alasan penolakan bila disepakati. Gunakan transaksi dan penguncian yang konsisten.
- Usulan file: migration baru, `Payment.php`, `PaymentController.php`, `AdminPaymentController.php`, views pengguna/admin, routes dilindungi middleware, `PaymentTest.php`.
- Tes minimum: pengajuan sah, bukan pemilik ditolak, jumlah server benar, role salah, verifikasi berhasil, penolakan dan pengajuan ulang, duplikasi dan rollback.

## 4. Laporan Query Builder

Gunakan `DB::table()` bukan sekadar Eloquent dashboard. Usulan join payments → bookings → rooms → animal_types. Jumlahkan hanya pembayaran verified; gunakan periode berdasarkan verified_at dengan batas akhir eksklusif dan timezone yang konsisten. Hindari join langsung ke booking_details yang dapat melipatgandakan nilai booking. Tampilkan jumlah transaksi dan total pendapatan per jenis hewan, beserta periode. Validasi tanggal, batasi route ke Admin, gunakan pagination bila menampilkan detail. Jika desain pembayaran one-to-many, cegah hitung ganda. Uji agregat dengan data yang diketahui dan akses non-Admin.

## 5. Integrasi dan serah terima

- Perbarui status filter `AdminBookingController`, tampilan booking pengguna/admin, dashboard dan sidebar untuk status/route baru. Jangan menimpa CSS/layout anggota 2.
- Jalankan migration baru setelah backup dan cek database; jalankan `php artisan view:cache` serta seluruh tes. Uji alur T1→T5 di PostgreSQL lokal, termasuk check-out kamar tersedia dan pembayaran terverifikasi.
- Perbarui ERD PNG/DBML, kamus data, matriks akses, README dan bukti kontribusi bersama anggota 3. Anggota 4 juga meninjau PR sesuai tugas.
- Commit dan push branch sendiri, PR base develop. Jangan push .env, vendor, atau data pengguna. Setelah review, ketua menggabungkan, kemudian memeriksa semua syarat PDF sebelum finalisasi main.
