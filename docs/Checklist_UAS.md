# Checklist verifikasi UAS — PetCare T1–T3

Dasar ketentuan: Tugas_Project_UAS_PWBF (1)(2).pdf, halaman 1–5. Dasar implementasi: PetCare_Develop_Terbaru.zip dan patch integrasi; hasil tes dari screenshot ketua (28 passed, 263 assertions; PR #5). Tidak menganggap uji manual selesai tanpa bukti.

| Ketentuan PDF | Kondisi / bukti | Tindakan |
|---|---|---|
| 2: 3–4 mahasiswa, satu tema terdaftar | PetCare, 4 anggota menurut kelompok | Isi nama/NIM dan konfirmasi pendaftaran tema |
| 2: Laravel + PostgreSQL | Laravel 12; konfigurasi contoh pgsql | Cek DB aktual, semua migration Ran; SQLite hanya tes |
| 2: Docker opsional | Tidak diperlukan | Opsional |
| 3.1: Guest dan dua role, roles FK users, middleware, 403/login | Guest, Admin, Pengguna, Keeper; role tersimpan di DB; tes autentikasi | Konfirmasi izin role tambahan Keeper; cek matriks |
| 3.2: tiga master resource CRUD, seed, validasi, search/pagination, relasi, safe delete | M1–M3 tersedia; tes master lulus; resource M2 kecuali show | Uji tiap operasi di PostgreSQL; cek tampilan error |
| 3.3: lima proses transaksi berbeda | T1–T3 tersedia; T4/T5 belum | Anggota 4 implementasi |
| 3.3: tiap transaksi mengacu master, pelaku/waktu | T1 user/created_at; T2 reviewer/reviewed_at; T3 keeper/checked_in_at; semua melalui room_id | Lengkapi T4/T5 |
| 3.3: dua transaksi mengubah data lain | T3 membuat room occupied | T4 mengembalikan available |
| 3.3: alur status dua role | T1 Pengguna → T2 Admin | Uji status & akses |
| 3.3: header-detail DB::transaction | bookings/booking_details, rollback diuji | Uji integrasi PostgreSQL |
| 3.3: laporan Query Builder | Belum tersedia | Anggota 4 |
| 3.4: migration PK/FK, ERD | 7 tabel bisnis, 9 FK dari migration | Cocokkan database aktual, update setelah T4/T5 |
| 3.4: fillable, hash, CSRF, validasi server, Blade | Tersedia pada baseline | Audit ulang modul tambahan dan form |
| 4.2: kontribusi tiap anggota seluruh lapisan | Ada riwayat bantuan lintas anggota | Catat kontribusi aktual dan review; jangan klaim coding yang tidak dikerjakan |
| 6 + Lampiran A/B: README, ERD, matriks, daftar modul/akun, instalasi, seed | Dokumen sementara tersedia | Lengkapi nama/NIM, hasil final, uji instalasi bersih |

## Uji manual sebelum anggota 4

- [ ] `git status` dan commit baseline sesuai remote develop; tidak ada perubahan kode yang belum disimpan.
- [ ] Koneksi aplikasi `pgsql` ke database integrasi; seluruh migration Ran.
- [ ] `php artisan test` dengan SQLite in-memory: minimal baseline 28 tes lulus.
- [ ] Beranda, login, registrasi, dashboard tiap role dan desain anggota 2 tampil.
- [ ] CRUD M1, M2, M3: cari, pagination (pakai data cukup), validasi, hapus data belum digunakan, cegah hapus data terpakai.
- [ ] Login Pengguna, pilih kamar available dan paket sesuai jenis; buat booking dua hewan dengan tanggal masuk hari ini dan keluar esok/lebih jauh. Cek biaya, detail, status pending.
- [ ] Pemesanan bentrok ditolak; jadwal bersebelahan tidak dianggap bentrok; kapasitas dan jenis paket salah ditolak.
- [ ] Login Admin, lihat detail, setujui; booking confirmed, reviewer/waktu tercatat. Coba penolakan pada booking berbeda dan percobaan proses ulang.
- [ ] Login Keeper, check-in booking confirmed dalam rentang; isi kondisi awal setiap hewan; booking checked_in, kamar occupied. Check-in di luar jadwal atau ulang ditolak.
- [ ] Login Pengguna, lihat status miliknya, akses booking akun lain ditolak; guest diarahkan login, non-Admin gagal akses master.
- [ ] Cek data aktor dan timestamp di PostgreSQL; catat hasil. Uji penguncian paralel pada database uji terpisah (bukan SQLite).

T4, T5 dan laporan tetap belum selesai. Jangan mengubah status database manual agar demo terlihat selesai. Setelah anggota 4 bekerja, lakukan uji T1–T5 dan rilis final melalui PR.
