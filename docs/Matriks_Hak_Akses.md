# Matriks hak akses PetCare — anggota 1–4

Acuan: routes/web.php, controller, RoleMiddleware dan view pada develop 0eadb4e + patch finalisasi 01–04. C = create, R = read, U = update, D = delete; — = tidak tersedia. R* berarti informasi referensi yang terlihat melalui katalog, dashboard atau transaksi, bukan akses CRUD master atau halaman khusus role lain.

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

Admin tidak memiliki route khusus melihat detail checkout; R* pada T4 berarti dapat melihat status booking, bukan seluruh catatan checkout. Keeper hanya melihat booking relevan dalam dashboard, check-in dan check-out; tidak memiliki akses halaman pembayaran. Pengguna hanya mengakses booking/pembayaran miliknya. M2 memakai resource controller tanpa route show terpisah; baca tersedia dari index. D pada master dibatasi jika data telah dipakai. Keeper merupakan role tambahan; konfirmasi penerimaan empat tingkat akses kepada dosen karena PDF bagian 3.1 menyebut Guest dan dua role.

## Route dan pengamanan

| Fitur | URL utama | Pelindung |
|---|---|---|
| Beranda, katalog | `/`, `/paket`, `/paket/{carePackage}` | Publik; katalog paket aktif |
| Login/register | `/login`, `/register` | guest; throttle untuk POST |
| Dashboard | `/dashboard` | auth; diarahkan berdasarkan role |
| M1–M3 | `/admin/care-packages`, `/admin/animal-types`, `/admin/rooms` | auth, role:admin |
| T1 | `/pengguna/bookings` | auth, role:pengguna, kepemilikan pada detail |
| T2 | `/admin/bookings` | auth, role:admin, validasi transisi |
| T3 | `/keeper/check-ins` | auth, role:keeper, validasi status, jadwal dan kamar |
| T4 | `/keeper/checkouts` | auth, role:keeper, validasi status dan checkout tunggal |
| T5 pengguna | `/pengguna/payments` | auth, role:pengguna, kepemilikan dan status |
| T5 admin | `/admin/payments` | auth, role:admin, pembayaran pending saja |
| Laporan | `/admin/reports` | auth, role:admin |

Middleware role terdaftar di bootstrap/app.php; role diperoleh melalui relasi user ke roles. Guest diarahkan login untuk route privat dan role yang tidak diizinkan mendapat 403. Kontrol akses bukan sekadar menyembunyikan menu Blade. Uji akses silang dan POST dengan CSRF sebelum demo.
