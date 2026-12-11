<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private const TZ = 'Asia/Jakarta';

    // Menampilkan seluruh laporan rekap untuk Admin (Query Builder)
    public function index(Request $request)
    {
        // Filter periode (tanggal WIB). Keduanya boleh kosong = semua waktu.
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ], [
            'from.date_format' => 'Tanggal awal harus berformat tahun-bulan-hari.',
            'to.date_format' => 'Tanggal akhir harus berformat tahun-bulan-hari.',
            'to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $from = $request->query('from');
        $to = $request->query('to');

        // Batas periode dihitung dalam WIB lalu diubah ke UTC (waktu di database).
        // Batas akhir eksklusif: hari terakhir dihitung penuh sampai 23:59:59 WIB.
        $fromUtc = $from
            ? Carbon::createFromFormat('Y-m-d', $from, self::TZ)->startOfDay()->utc()->format('Y-m-d H:i:s')
            : null;
        $toUtc = $to
            ? Carbon::createFromFormat('Y-m-d', $to, self::TZ)->addDay()->startOfDay()->utc()->format('Y-m-d H:i:s')
            : null;

        $period = function ($query, string $column) use ($fromUtc, $toUtc) {
            if ($fromUtc) {
                $query->where($column, '>=', $fromUtc);
            }
            if ($toUtc) {
                $query->where($column, '<', $toUtc);
            }

            return $query;
        };

        // 1. Rekap pendapatan per bulan (WIB).
        // Hanya pembayaran yang sudah dikonfirmasi Admin yang dihitung.
        $revenue = $period(
            DB::table('payments')->where('status', Payment::STATUS_CONFIRMED),
            'confirmed_at'
        )
            ->selectRaw($this->monthExpression() . ' AS bulan')
            ->selectRaw('COUNT(*) AS jumlah_pembayaran')
            ->selectRaw('SUM(amount) AS total_pendapatan')
            ->groupBy('bulan')
            ->orderByDesc('bulan')
            ->get();

        // 2. Rekap pendapatan per jenis hewan.
        // payments -> bookings -> rooms -> animal_types. Tidak join ke
        // booking_details supaya nilai satu pembayaran tidak terhitung ganda.
        $byType = $period(
            DB::table('payments AS p')->where('p.status', Payment::STATUS_CONFIRMED),
            'p.confirmed_at'
        )
            ->join('bookings AS b', 'b.id', '=', 'p.booking_id')
            ->join('rooms AS r', 'r.id', '=', 'b.room_id')
            ->join('animal_types AS atp', 'atp.id', '=', 'r.animal_type_id')
            ->select('atp.id', 'atp.name AS jenis')
            ->selectRaw('COUNT(p.id) AS jumlah_pembayaran')
            ->selectRaw('SUM(p.amount) AS total_pendapatan')
            ->groupBy('atp.id', 'atp.name')
            ->orderByDesc('total_pendapatan')
            ->get();

        // 3. Rekap pemesanan per status.
        $bookingsByStatus = DB::table('bookings')
            ->select('status')
            ->selectRaw('COUNT(*) AS jumlah')
            ->selectRaw('SUM(total_price) AS total_nilai')
            ->groupBy('status')
            ->orderByDesc('jumlah')
            ->get();

        // 4. Rekap paket perawatan: join tiga tabel, pemesanan yang
        // ditolak tidak ikut dihitung.
        $packages = DB::table('bookings AS b')
            ->join('booking_details AS bd', 'bd.booking_id', '=', 'b.id')
            ->join('care_packages AS cp', 'cp.id', '=', 'bd.care_package_id')
            ->where('b.status', '!=', Booking::STATUS_REJECTED)
            ->select('cp.id', 'cp.name')
            ->selectRaw('COUNT(bd.id) AS jumlah_hewan')
            ->selectRaw('SUM(bd.duration) AS total_hari')
            ->selectRaw('SUM(bd.subtotal) AS total_nilai')
            ->groupBy('cp.id', 'cp.name')
            ->orderByDesc('jumlah_hewan')
            ->get();

        // 5. Rekap penggunaan kamar: left join supaya kamar yang belum
        // pernah dipesan tetap tampil dengan nilai 0. Durasi adalah hari
        // reservasi, bukan lama penitipan aktual. Satu booking dihitung sekali.
        $rooms = DB::table('rooms AS r')
            ->join('animal_types AS atp', 'atp.id', '=', 'r.animal_type_id')
            ->leftJoin('bookings AS b', function ($join) {
                $join->on('b.room_id', '=', 'r.id')
                    ->whereIn('b.status', [
                        Booking::STATUS_CONFIRMED,
                        Booking::STATUS_CHECKED_IN,
                        Booking::STATUS_CHECKED_OUT,
                        Booking::STATUS_AWAITING_VERIFICATION,
                        Booking::STATUS_COMPLETED,
                    ]);
            })
            ->select('r.code', 'r.name', 'r.status', 'atp.name AS jenis')
            ->selectRaw('COUNT(b.id) AS jumlah_pemesanan')
            ->selectRaw('COALESCE(SUM(' . $this->roomDaysExpression() . '), 0) AS total_hari')
            ->groupBy('r.id', 'r.code', 'r.name', 'r.status', 'atp.name')
            ->orderByDesc('jumlah_pemesanan')
            ->orderBy('r.code')
            ->get();

        $totalRevenue = $revenue->sum('total_pendapatan');

        return view('admin.reports.index', compact(
            'revenue',
            'byType',
            'bookingsByStatus',
            'packages',
            'rooms',
            'totalRevenue',
            'from',
            'to'
        ));
    }

    // PostgreSQL memakai kolom DATE; SQLite dapat menyimpan tanggal
    // sebagai teks dengan jam. Normalisasi ke tanggal sebelum menghitung.
    private function roomDaysExpression(): string
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            return '(b.end_date - b.start_date)';
        }

        return 'CAST(julianday(date(b.end_date)) - julianday(date(b.start_date)) AS INTEGER)';
    }

    // Ekspresi bulan (WIB). Aplikasi memakai PostgreSQL; cabang lain hanya
    // agar pengujian di SQLite tetap bisa menjalankan halaman ini.
    private function monthExpression(): string
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            return "to_char(confirmed_at AT TIME ZONE 'UTC' AT TIME ZONE 'Asia/Jakarta', 'YYYY-MM')";
        }

        return "strftime('%Y-%m', confirmed_at, '+7 hours')";
    }
}
