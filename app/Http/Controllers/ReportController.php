<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Menampilkan seluruh laporan rekap untuk Admin (Query Builder)
    public function index()
    {
        // 1. Rekap pendapatan per bulan.
        // Hanya pembayaran yang sudah dikonfirmasi Admin yang dihitung.
        // Waktu disimpan dalam UTC, jadi dikonversi ke WIB sebelum dikelompokkan.
        $revenue = DB::table('payments')
            ->where('status', 'confirmed')
            ->selectRaw("to_char(confirmed_at AT TIME ZONE 'UTC' AT TIME ZONE 'Asia/Jakarta', 'YYYY-MM') AS bulan")
            ->selectRaw('COUNT(*) AS jumlah_pembayaran')
            ->selectRaw('SUM(amount) AS total_pendapatan')
            ->groupBy('bulan')
            ->orderByDesc('bulan')
            ->get();

        // 2. Rekap pemesanan per status.
        $bookingsByStatus = DB::table('bookings')
            ->select('status')
            ->selectRaw('COUNT(*) AS jumlah')
            ->selectRaw('SUM(total_price) AS total_nilai')
            ->groupBy('status')
            ->orderByDesc('jumlah')
            ->get();

        // 3. Rekap paket perawatan: join tiga tabel, pemesanan yang
        // ditolak tidak ikut dihitung.
        $packages = DB::table('bookings AS b')
            ->join('booking_details AS bd', 'bd.booking_id', '=', 'b.id')
            ->join('care_packages AS cp', 'cp.id', '=', 'bd.care_package_id')
            ->where('b.status', '!=', 'rejected')
            ->select('cp.id', 'cp.name')
            ->selectRaw('COUNT(bd.id) AS jumlah_hewan')
            ->selectRaw('SUM(bd.duration) AS total_hari')
            ->selectRaw('SUM(bd.subtotal) AS total_nilai')
            ->groupBy('cp.id', 'cp.name')
            ->orderByDesc('jumlah_hewan')
            ->get();

        // 4. Rekap penggunaan kamar: left join supaya kamar yang belum
        // pernah dipakai tetap tampil dengan nilai 0.
        $rooms = DB::table('rooms AS r')
            ->join('animal_types AS at', 'at.id', '=', 'r.animal_type_id')
            ->leftJoin('bookings AS b', function ($join) {
                $join->on('b.room_id', '=', 'r.id')
                    ->whereIn('b.status', [
                        'confirmed',
                        'checked_in',
                        'checked_out',
                        'awaiting_verification',
                        'completed',
                    ]);
            })
            ->select('r.code', 'r.name', 'r.status', 'at.name AS jenis')
            ->selectRaw('COUNT(b.id) AS jumlah_pemesanan')
            ->selectRaw('COALESCE(SUM(b.end_date - b.start_date), 0) AS total_hari')
            ->groupBy('r.id', 'r.code', 'r.name', 'r.status', 'at.name')
            ->orderByDesc('jumlah_pemesanan')
            ->orderBy('r.code')
            ->get();

        $totalRevenue = $revenue->sum('total_pendapatan');

        return view('admin.reports.index', compact(
            'revenue',
            'bookingsByStatus',
            'packages',
            'rooms',
            'totalRevenue'
        ));
    }
}
