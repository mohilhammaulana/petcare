# Kamus data PetCare — T1–T3

Acuan migration pada PetCare_Develop_Terbaru.zip dan dua patch integrasi; tidak ada perubahan migration pada patch. Tipe PostgreSQL ditulis secara logis (bigint untuk ID, timestamp tanpa zona waktu sesuai migration biasa). Ini bukan hasil introspeksi database laptop. Tabel bawaan Laravel tidak ditampilkan.

PK = primary key, FK = foreign key, UQ = unique. Nullable berarti kolom boleh NULL. Default hanya dicantumkan jika ditetapkan pada migration.

## roles
Jenis role login (admin, pengguna, keeper).

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `name` | `varchar(50)` | Tidak | UQ | Nama role. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## users
Akun dan autentikasi.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `role_id` | `bigint` | Tidak | FK → roles.id; ON DELETE RESTRICT | Hak akses akun. |
| `name` | `varchar(255)` | Tidak | — | Nama pengguna. |
| `email` | `varchar(255)` | Tidak | UQ | Alamat email untuk login. |
| `email_verified_at` | `timestamp` | Ya | — | Waktu verifikasi email (kolom bawaan; fitur verifikasi tidak diasumsikan aktif). |
| `password` | `varchar(255)` | Tidak | — | Hash kata sandi, bukan teks asli. |
| `remember_token` | `varchar(100)` | Ya | — | Token pengingat sesi Laravel. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## animal_types
M2: referensi jenis hewan.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `code` | `varchar(30)` | Tidak | UQ | Kode unik data master. |
| `name` | `varchar(100)` | Tidak | — | Nama jenis hewan. |
| `description` | `text` | Ya | — | Keterangan tambahan. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## care_packages
M1: paket penitipan/perawatan.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `animal_type_id` | `bigint` | Tidak | FK → animal_types.id; ON DELETE RESTRICT | Jenis hewan yang sesuai. |
| `code` | `varchar(30)` | Tidak | UQ | Kode unik data master. |
| `name` | `varchar(150)` | Tidak | — | Nama paket. |
| `daily_price` | `decimal(14,2)` | Tidak | — | Tarif per hari dalam rupiah. |
| `facilities` | `text` | Tidak | — | Fasilitas paket. |
| `description` | `text` | Ya | — | Keterangan tambahan. |
| `image` | `varchar(255)` | Ya | — | Path gambar paket. |
| `is_active` | `boolean` | Tidak | Default true | Paket dapat ditampilkan/dipesan ketika aktif. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## rooms
M3: kamar penitipan.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `animal_type_id` | `bigint` | Tidak | FK → animal_types.id; ON DELETE RESTRICT | Jenis hewan yang sesuai. |
| `code` | `varchar(30)` | Tidak | UQ | Kode unik data master. |
| `name` | `varchar(150)` | Tidak | — | Nama kamar. |
| `capacity` | `integer` | Tidak | Default 1 | Jumlah maksimal hewan per booking. |
| `status` | `varchar(30)` | Tidak | Default 'available' | available, occupied, maintenance (validasi aplikasi). |
| `description` | `text` | Ya | — | Keterangan tambahan. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## bookings
Header T1; keputusan T2; pelaku dan waktu T3.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `booking_code` | `varchar(50)` | Tidak | UQ | Kode unik pemesanan. |
| `user_id` | `bigint` | Tidak | FK → users.id; ON DELETE RESTRICT | Pemilik pemesanan. |
| `room_id` | `bigint` | Tidak | FK → rooms.id; ON DELETE RESTRICT | Kamar yang dipesan. |
| `start_date` | `date` | Tidak | — | Tanggal masuk inklusif. |
| `end_date` | `date` | Tidak | — | Tanggal keluar eksklusif. |
| `total_price` | `decimal(14,2)` | Tidak | — | Total seluruh subtotal detail. |
| `status` | `varchar(30)` | Tidak | Default 'pending' | pending, confirmed, rejected, checked_in (status aktif aplikasi). |
| `reviewed_by` | `bigint` | Ya | FK → users.id; ON DELETE SET NULL | Admin yang menyetujui/menolak. |
| `reviewed_at` | `timestamp` | Ya | — | Waktu keputusan Admin. |
| `checked_in_by` | `bigint` | Ya | FK → users.id; ON DELETE SET NULL | Keeper yang mencatat kedatangan. |
| `checked_in_at` | `timestamp` | Ya | — | Waktu check-in. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

Indeks gabungan `(room_id, status, start_date, end_date)` membantu pencarian benturan jadwal.

## booking_details
Detail satu hewan dalam T1; kondisi awal T3.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas unik baris (primary key). |
| `booking_id` | `bigint` | Tidak | FK → bookings.id; ON DELETE RESTRICT | Header pemesanan terkait. |
| `care_package_id` | `bigint` | Tidak | FK → care_packages.id; ON DELETE RESTRICT | Paket yang dipilih untuk hewan. |
| `pet_name` | `varchar(150)` | Tidak | — | Nama hewan. |
| `pet_age` | `integer` | Ya | — | Umur dalam bulan (opsional). |
| `daily_price` | `decimal(14,2)` | Tidak | — | Salinan tarif pada waktu pemesanan; harga historis tidak mengikuti perubahan master. |
| `duration` | `integer` | Tidak | — | Durasi penitipan dalam hari. |
| `subtotal` | `decimal(14,2)` | Tidak | — | Tarif historis per hari × durasi. |
| `special_notes` | `text` | Ya | — | Catatan kebutuhan khusus. |
| `initial_condition` | `text` | Ya | — | Kondisi awal setiap hewan saat T3. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## Catatan integritas

Terdapat 9 FK bisnis: tujuh RESTRICT dan dua SET NULL. FK pelaku tinjauan/check-in nullable sesuai migration; penghapusan akun dapat mengosongkan referensinya. Tidak ada route penghapusan akun pada baseline. Aturan status, kapasitas, kesamaan jenis hewan dan jadwal ditegakkan aplikasi, bukan CHECK constraint pada migration. Nama jenis hewan bukan unique constraint pada skema. T4 dan T5 belum memiliki kolom/tabel aktif. Jangan menambahkan skema rencana ke ERD aktual sampai migration diimplementasikan.

## Verifikasi struktur PostgreSQL (read-only)

Jalankan pada Query Tool database petcare_integrasi yang benar:

```sql
SELECT current_database();
SELECT table_name, column_name, data_type, is_nullable, column_default
FROM information_schema.columns
WHERE table_schema = 'public'
AND table_name IN ('roles','users','animal_types','care_packages','rooms','bookings','booking_details')
ORDER BY table_name, ordinal_position;
```

Periksa pula `php artisan migrate:status`. Jangan menghapus tabel lama atau mengubah data hanya untuk menyamakan dokumen.
