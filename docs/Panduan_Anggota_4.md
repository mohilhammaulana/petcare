# Ringkasan implementasi anggota 4 — T4, T5 dan laporan

Dokumen ini menggantikan panduan rencana sebelum implementasi. Acuan: PR #7 pada develop 0eadb4e, source petcare(3).zip, patch finalisasi 03–04. Kontribusi dan review harus dicatat sesuai pekerjaan sebenarnya.

| Bagian | File utama | Fungsi |
|---|---|---|
| T4 | app/Http/Controllers/CheckoutController.php, app/Models/Checkout.php, resources/views/checkouts/ | Check-out setelah check-in, kondisi akhir per booking, Keeper dan waktu, status booking dan kamar |
| T5 | app/Http/Controllers/PaymentController.php, AdminPaymentController.php, app/Models/Payment.php, resources/views/payments/ dan admin/payments/ | Tagihan sendiri, pencatatan pembayaran simulasi, verifikasi atau penolakan Admin |
| Laporan | app/Http/Controllers/ReportController.php, resources/views/admin/reports/index.blade.php | Lima rekap Query Builder |
| Migration | 2026_12_09_100000_create_checkouts_table.php, 2026_12_09_100100_create_payments_table.php | Checkout unik per booking; payment dapat berulang |
| Tes | tests/Feature/CheckoutTest.php, PaymentTest.php, ReportTest.php | Skenario transaksi, penolakan akses dan laporan |

T4 memakai DB::transaction dan mengunci kamar sebelum booking (urutan sama dengan T3). Hanya booking checked_in diterima. Check-out tidak memproses pembayaran. T5 menggunakan total_price dari booking, menyimpan metode dan paid_at, lalu menunggu keputusan Admin. Payment yang ditolak tidak dihapus; booking kembali checked_out. Tidak ada integrasi payment gateway.

Laporan pendapatan berdasarkan confirmed_at dalam WIB; pembayaran pending/rejected tidak dihitung. Rekap kamar menghitung durasi reservasi, bukan waktu penitipan aktual. Penggunaan paket mengecualikan rejected. Filter periode hanya untuk dua rekap pendapatan. Patch 03 menyesuaikan ekspresi tanggal untuk PostgreSQL dan SQLite. Patch 04 menyeragamkan konstanta status booking.

## Uji anggota 4

```powershell
php artisan test --filter=CheckoutTest
php artisan test --filter=PaymentTest
php artisan test --filter=ReportTest
```

Lanjutkan pengujian manual memakai PostgreSQL dan checklist UAS. Siapkan bukti review PR yang benar-benar dilakukan, serta dokumentasikan kontribusi anggota lain bila membantu.
