# Matriks hak akses PetCare — baseline T1–T3

Acuan: routes/web.php, middleware role, controller dan tampilan dari develop + patch integrasi. Guest tidak login. Admin = Role 1, Pengguna = Role 2, Keeper = role tambahan yang perlu dikonfirmasi ke dosen. Format C/R/U/D mengikuti Lampiran A PDF UAS.

| Fitur | Guest | Admin | Pengguna | Keeper |
|---|---|---|---|---|
| Beranda | R | R | R | R |
| Login / registrasi | C (sesi / akun) | — | — | — |
| Dashboard | — | R sendiri | R sendiri | R sendiri |
| M1 paket | R aktif | CRUD | R aktif | R aktif |
| M2 jenis hewan | R* | CRUD | R* | R* |
| M3 kamar | — | CRUD | R* | R* |
| T1 pengajuan | — | R | CR miliknya | R terbatas |
| T2 keputusan | — | RU | R miliknya | R terkonfirmasi |
| T3 check-in | — | R | R miliknya | CRU melalui check-in |
| T4 check-out | — | Belum tersedia | Belum tersedia | Belum tersedia |
| T5 pembayaran | — | Belum tersedia | Belum tersedia | — |
| Laporan | — | Belum tersedia | — | — |

R* berarti informasi referensi dalam katalog atau proses transaksi, bukan route pengelolaan master. M2 menampilkan daftar (resource kecuali show), tetap menyediakan operasi CRUD. Admin melihat seluruh booking, Keeper melihat booking relevan pada dashboard/check-in, Pengguna dibatasi pemilik booking. T2 dan T3 memperbarui booking yang sudah ada; tidak ada CRUD tabel konfirmasi/check-in tersendiri. Guest diarahkan ke login untuk halaman privat; role yang tidak berhak ditolak dengan 403 oleh middleware. UI bukan satu-satunya proteksi.

## Rencana tambahan (belum aktif)

| Fitur | Guest | Admin | Pengguna | Keeper |
|---|---|---|---|---|
| T4 check-out | — | R | R miliknya | RU (catat pengambilan) |
| T5 pembayaran simulasi | — | RU (verifikasi) | CR miliknya | — |
| Laporan Query Builder | — | R | — | — |

Perbarui matriks setelah route/controller T4/T5 dibuat. Jangan memberi hak Admin/Keeper mengubah booking sembarangan di luar transisi bisnis.
