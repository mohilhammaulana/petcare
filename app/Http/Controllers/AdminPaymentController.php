<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminPaymentController extends Controller
{
    // Menampilkan seluruh pembayaran, yang menunggu verifikasi lebih dulu
    public function index()
    {
        $payments = Payment::with(['booking.room', 'user'])
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [Payment::STATUS_PENDING])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    // Admin mengonfirmasi pembayaran: pemesanan menjadi selesai
    public function confirm(Request $request, Payment $payment)
    {
        $this->process(
            $request,
            $payment,
            Payment::STATUS_CONFIRMED,
            Booking::STATUS_COMPLETED
        );

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran dikonfirmasi. Pemesanan selesai.');
    }

    // Admin menolak pembayaran: pengguna boleh membayar ulang
    public function reject(Request $request, Payment $payment)
    {
        $this->process(
            $request,
            $payment,
            Payment::STATUS_REJECTED,
            Booking::STATUS_CHECKED_OUT
        );

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Pembayaran ditolak. Pengguna dapat membayar ulang.');
    }

    // Memproses keputusan Admin dalam satu transaksi database
    private function process(
        Request $request,
        Payment $payment,
        string $paymentStatus,
        string $bookingStatus
    ): void {
        DB::transaction(function () use (
            $request,
            $payment,
            $paymentStatus,
            $bookingStatus
        ) {
            // Mengunci pembayaran lalu memeriksa ulang statusnya
            $locked = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Payment::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini sudah diproses sebelumnya.',
                ]);
            }

            // Mencatat Admin yang memutuskan beserta waktunya
            $locked->update([
                'status' => $paymentStatus,
                'confirmed_by' => $request->user()->id,
                'confirmed_at' => now(),
            ]);

            // Mengubah status pemesanan
            Booking::whereKey($locked->booking_id)
                ->lockForUpdate()
                ->firstOrFail()
                ->update(['status' => $bookingStatus]);
        }, 3);
    }
}
