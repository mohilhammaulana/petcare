# Kamus data PetCare — T1–T5

Acuan: 13 migration pada petcare(3).zip (develop 0eadb4e). Patch finalisasi 01–04 tidak mengubah migration. Tipe PostgreSQL ditulis secara logis (bigint untuk ID, timestamp tanpa zona waktu sesuai migration biasa). Ini bukan hasil introspeksi database laptop. Tabel bawaan Laravel tidak ditampilkan.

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
| `status` | `varchar(30)` | Tidak | Default 'pending' | pending, confirmed, rejected, checked_in, checked_out, awaiting_verification, completed (validasi aplikasi). |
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
| `pet_age` | `integer` | Ya | — | Umur hewan dalam bulan (opsional). |
| `daily_price` | `decimal(14,2)` | Tidak | — | Salinan tarif pada waktu pemesanan; harga historis tidak mengikuti perubahan master. |
| `duration` | `integer` | Tidak | — | Durasi penitipan dalam hari. |
| `subtotal` | `decimal(14,2)` | Tidak | — | Tarif historis per hari × durasi. |
| `special_notes` | `text` | Ya | — | Catatan kebutuhan khusus. |
| `initial_condition` | `text` | Ya | — | Kondisi awal setiap hewan saat T3. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## checkouts
T4: pencatatan pengambilan hewan oleh Keeper. Satu booking memiliki paling banyak satu checkout.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas checkout. |
| `booking_id` | `bigint` | Tidak | FK → bookings.id; ON DELETE RESTRICT; UQ | Pemesanan yang di-check-out, hanya sekali. |
| `keeper_id` | `bigint` | Tidak | FK → users.id; ON DELETE RESTRICT | Keeper yang mencatat pengambilan. |
| `checked_out_at` | `timestamp` | Tidak | — | Waktu pencatatan pengambilan. |
| `final_condition` | `text` | Tidak | — | Kondisi akhir untuk satu booking (bukan per detail hewan). |
| `notes` | `text` | Ya | — | Catatan tambahan pengambilan. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

## payments
T5: pengajuan pembayaran manual dan keputusan Admin. Satu booking dapat memiliki banyak percobaan pembayaran.

| Kolom | Tipe | Boleh NULL | Aturan | Keterangan |
|---|---|---|---|---|
| `id` | `bigint` | Tidak | PK, auto ID | Identitas pembayaran. |
| `booking_id` | `bigint` | Tidak | FK → bookings.id; ON DELETE RESTRICT | Pemesanan terkait; tidak unik agar pengajuan ulang dimungkinkan. |
| `user_id` | `bigint` | Tidak | FK → users.id; ON DELETE RESTRICT | Pengguna yang mengajukan pembayaran. |
| `method` | `varchar(30)` | Tidak | — | transfer, qris, tunai (validasi aplikasi). |
| `amount` | `decimal(14,2)` | Tidak | — | Nominal disalin dari bookings.total_price, bukan input nominal pengguna. |
| `status` | `varchar(30)` | Tidak | Default 'pending' | pending, confirmed, rejected (status pembayaran, berbeda dari status booking). |
| `paid_at` | `timestamp` | Tidak | — | Waktu pengajuan pembayaran manual; bukan bukti transfer eksternal. |
| `confirmed_by` | `bigint` | Ya | FK → users.id; ON DELETE RESTRICT | Admin yang menyetujui atau menolak pembayaran. |
| `confirmed_at` | `timestamp` | Ya | — | Waktu keputusan Admin, termasuk penolakan. |
| `created_at` | `timestamp` | Ya | — | Waktu data dibuat. |
| `updated_at` | `timestamp` | Ya | — | Waktu perubahan terakhir. |

Indeks gabungan `(booking_id, status)` membantu pencarian pembayaran berdasarkan pemesanan dan status.

## Catatan integritas dan alur transaksi

- 9 tabel bisnis, 14 FK: 12 RESTRICT, 2 SET NULL (`bookings.reviewed_by`, `bookings.checked_in_by`). Tabel infrastruktur Laravel tidak dihitung.
- `bookings` ke `checkouts`: 1 ke 0 atau 1, dijamin UNIQUE pada `checkouts.booking_id`. `bookings` ke `payments`: 1 ke 0 atau banyak; pengajuan ulang menyimpan riwayat penolakan.
- Semua FK menuju `users.id` mengacu tabel akun yang sama; role pelaku ditentukan middleware dan aturan aplikasi, bukan tipe FK yang terpisah.
- Status booking: `pending` → `confirmed` → `checked_in` → `checked_out` → `awaiting_verification` → `completed`. T2 dapat menghasilkan `rejected`; penolakan pembayaran mengembalikan booking ke `checked_out`.
- T3 mengubah kamar menjadi `occupied`; T4 mengubah menjadi `available` jika tidak ada booking lain yang masih `checked_in` pada kamar itu.
- Status pembayaran hanya `pending`, `confirmed`, `rejected`. Pembayaran manual bukan payment gateway; laporan pendapatan menghitung pembayaran confirmed.
- Aturan status, kapasitas, kesamaan jenis hewan dan jadwal ditegakkan aplikasi, bukan CHECK constraint pada migration. Nama jenis hewan bukan unique constraint.
- FK aktor T2/T3 nullable dengan SET NULL; `payments.confirmed_by` nullable tetapi RESTRICT ketika terisi.
- Jenis integer unsigned pada migration ditulis sebagai integer PostgreSQL; tidak diasumsikan ada CHECK nonnegatif yang tidak didefinisikan migration.

## Verifikasi struktur PostgreSQL (read-only)

Jalankan pada Query Tool pgAdmin di database `petcare_integrasi` (atau database lokal yang benar):

```sql
SELECT current_database();
SELECT table_name, column_name, data_type, character_maximum_length,
       numeric_precision, numeric_scale, is_nullable, column_default
FROM information_schema.columns
WHERE table_schema = 'public'
AND table_name IN ('roles','users','animal_types','care_packages','rooms',
                   'bookings','booking_details','checkouts','payments')
ORDER BY table_name, ordinal_position;

SELECT conrelid::regclass AS tabel, conname AS nama_constraint,
       pg_get_constraintdef(oid) AS definisi
FROM pg_constraint
WHERE contype IN ('p','f','u')
AND conrelid IN (
    SELECT c.oid FROM pg_class c JOIN pg_namespace n ON n.oid = c.relnamespace
    WHERE n.nspname = 'public'
    AND c.relname IN ('roles','users','animal_types','care_packages','rooms',
                      'bookings','booking_details','checkouts','payments')
)
ORDER BY tabel, nama_constraint;
```

Periksa pula `php artisan migrate:status` untuk semua 13 migration. Dokumen ini merepresentasikan source code, bukan hasil introspeksi database aktual. Jangan menghapus tabel atau data untuk menyamakan dokumen.
