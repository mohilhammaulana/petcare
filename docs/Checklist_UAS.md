# Checklist verifikasi UAS PetCare — kandidat final

Acuan ketentuan: Tugas_Project_UAS_PWBF (1)(2).pdf, halaman 1–5. Acuan kode: petcare(3).zip, develop 0eadb4e + patch finalisasi 01–04. Checklist ini membedakan ketersediaan kode dari hasil uji aktual; tidak menyatakan seluruh persyaratan sudah disetujui dosen.

| Bagian PDF | Bukti dalam kode/dokumen | Verifikasi tersisa |
|---|---|---|
| 2: 3–4 mahasiswa dan tema terdaftar | PetCare, 4 anggota | Isi nama/NIM; pastikan tema terdaftar |
| 2: Laravel + PostgreSQL | Laravel 12, .env.example pgsql | Uji PostgreSQL aktual dan instalasi bersih |
| 2: Docker | Opsional | Tidak wajib |
| 3.1: tiga tingkat akses, role database, middleware, 403/login, matriks | Guest, Admin, Pengguna, Keeper; roles/users, RoleMiddleware, matriks | Konfirmasi role tambahan ke dosen; uji akses |
| 3.2: tiga master resource CRUD | M1 paket, M2 jenis, M3 kamar | Uji CRUD, M2 baca via index |
| 3.2: migration/seeder, validasi, pencarian/pagination, relasi, proteksi hapus | Controller, model, seeder dan tes tersedia | Uji semua kasus di PostgreSQL, pagination dengan data cukup |
| 3.3: lima proses berbeda | T1 pemesanan, T2 keputusan, T3 check-in, T4 check-out, T5 pembayaran | Demo lengkap |
| 3.3: masing-masing transaksi merujuk master lewat FK | T1–T3 via bookings.room_id dan detail paket; T4/T5 melalui FK booking_id ke bookings, lalu master | Konfirmasi dosen apakah FK tidak langsung diterima; jangan mengklaim FK langsung pada checkout/payment |
| 3.3: pelaku dan waktu | T1 user_id/created_at; T2 reviewed_by/reviewed_at; T3 checked_in_by/checked_in_at; T4 keeper_id/checked_out_at; T5 user_id/paid_at dan confirmed_by/confirmed_at | Periksa baris database aktual |
| 3.3: dua transaksi mengubah data lain | T3 occupied, T4 available jika kosong | Uji perubahan status kamar |
| 3.3: status lintas role | T1–T2, T5 pengguna/Admin | Uji setuju/tolak/ulang |
| 3.3: header-detail DB::transaction | bookings dan booking_details | Uji rollback dan konkurensi PostgreSQL |
| 3.3: Query Builder rekap | ReportController: lima rekap dengan join/agregat | Uji nilai, periode WIB, hari reservasi di PostgreSQL |
| 3.4: migration PK/FK, ERD | 13 migration; 9 tabel bisnis, 14 FK; ERD final tahap 59 | Bandingkan migration aktual dan ERD |
| 3.4: fillable, hash, CSRF, validasi server, Blade | Model, seeder/auth, controller dan Blade | Uji form dan akses |
| 4.2: kontribusi per anggota | README berisi pembagian dan bantuan lintas anggota | Isi identitas, kontribusi aktual, bukti PR/review |
| 6: luaran README lengkap dan aplikasi berjalan dengan seeder | README, ERD, matriks, daftar modul, langkah dan akun demo | Uji clone/instalasi baru dan jalankan |

## Checklist demo dan finalisasi (centang setelah benar-benar diuji)

- [ ] Seluruh patch finalisasi 01–04 diterapkan; git diff --check bersih.
- [ ] `php artisan test` mencapai target 58 passed; catat jumlah assertions aktual.
- [ ] `.env` lokal memakai pgsql; backup PostgreSQL; migration 13 Ran.
- [ ] Beranda, login/registrasi/logout, dashboard tiap role dan CSS tampil.
- [ ] M1–M3: tambah, baca, ubah, hapus data bebas; search, pagination, validasi, proteksi data terpakai; paket yang dipakai tidak boleh berubah jenis.
- [ ] T1: multi-hewan, harga server, detail, kapasitas/jenis valid; jadwal bertabrakan ditolak, jadwal bersebelahan diizinkan.
- [ ] T2: Admin konfirmasi/penolakan satu kali; aktor dan waktu tercatat.
- [ ] T3: Keeper check-in sesuai jadwal, kondisi awal per hewan, kamar occupied; check-in ganda ditolak; booking terlambat tetap tampil pada dashboard.
- [ ] T4: check-out hanya setelah check-in, kondisi akhir per booking, checkout unik, kamar available jika kosong.
- [ ] T5: hanya pemilik dapat membayar booking checked_out, nominal server; Admin konfirmasi -> completed; penolakan -> checked_out, bayar ulang menyimpan histori.
- [ ] Laporan: hanya confirmed payment dihitung sebagai pendapatan; periode WIB tepat; penggunaan paket/kamar sesuai definisi; kamar tanpa booking tampil 0.
- [ ] Guest diarahkan login, role yang salah 403, pengguna tidak dapat membaca atau membayar booking akun lain.
- [ ] Verifikasi aktor, tanggal, status, FK dan konsistensi nominal dengan query baca di pgAdmin; uji penguncian paralel di database terpisah.
- [ ] Instalasi baru dari source bersih pada DB kosong, composer install, key generate, migrate --seed, storage:link, login demo.
- [ ] ERD, matriks, README dan kontribusi final cocok dengan kode; nama/NIM diisi; review PR tercatat.
- [ ] Tidak ada file sensitif yang dilacak; PR finalisasi ke develop disetujui; rilis main tanpa menimpa hasil integrasi.

Bukti terakhir: 50 passed/314 assertions pada integrasi; 52 passed/328 assertions setelah patch 01. Target 58 tes setelah patch 04. Hasil PostgreSQL dan instalasi baru belum terverifikasi. Jangan mengubah status transaksi dengan SQL hanya agar demo terlihat selesai.
