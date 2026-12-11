<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // Menampilkan tagihan dan riwayat pembayaran milik pengguna
    public function index(Request $request)
    {
        // Tagihan: pemesanan milik sendiri yang hewannya sudah diambil
        $bills = $request->user()
            ->bookings()
            ->where('status', Booking::STATUS_CHECKED_OUT)
            ->with(['room.animalType', 'details'])
            ->latest()
            ->get();

        // Riwayat: seluruh pembayaran milik sendiri
        $payments = Payment::where('user_id', $request->user()->id)
            ->with('booking')
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('bills', 'payments'));
    }

    // Menampilkan form pembayaran untuk satu tagihan
    public function create(Request $request, Booking $booking)
    {
        // Pengguna hanya boleh membayar pemesanan miliknya
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            403
        );

        if ($booking->status !== Booking::STATUS_CHECKED_OUT) {
            return redirect()
                ->route('pengguna.payments.index')
                ->withErrors([
                    'booking' => 'Pemesanan ini belum bisa dibayar atau sudah dibayar.',
                ]);
        }

        $booking->load(['room.animalType', 'details.carePackage']);

        $methods = Payment::METHODS;

        return view('payments.create', compact('booking', 'methods'));
    }

    // Menyimpan pembayaran dari pengguna
    public function store(Request $request, Booking $booking)
    {
        abort_unless(
            (int) $booking->user_id === (int) $request->user()->id,
            403
        );

        // 1. Validasi metode pembayaran
        $data = $request->validate([
            'method' => [
                'required',
                Rule::in(array_keys(Payment::METHODS)),
            ],
        ]);

        // 2. Satu transaksi database
        DB::transaction(function () use ($data, $request, $booking) {

            // Mengunci pemesanan lalu memeriksa ulang statusnya
            $locked = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Booking::STATUS_CHECKED_OUT) {
                throw ValidationException::withMessages([
                    'booking' => 'Pemesanan ini belum bisa dibayar atau sudah dibayar.',
                ]);
            }

            // 3. Mencatat pembayaran; jumlah diambil dari database,
            // bukan dari input pengguna
            Payment::create([
                'booking_id' => $locked->id,
                'user_id' => $request->user()->id,
                'method' => $data['method'],
                'amount' => $locked->total_price,
                'status' => Payment::STATUS_PENDING,
                'paid_at' => now(),
            ]);

            // 4. Pemesanan menunggu verifikasi Admin
            $locked->update(['status' => Booking::STATUS_AWAITING_VERIFICATION]);
        }, 3);

        return redirect()
            ->route('pengguna.payments.index')
            ->with('success', 'Pembayaran tercatat. Silakan tunggu verifikasi Admin.');
    }
}
