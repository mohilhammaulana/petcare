<?php

namespace Tests\Feature;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesBookings;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase, CreatesBookings;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAccounts();
    }

    // Membuat satu pembayaran. Waktu konfirmasi ditulis dalam UTC.
    private function pay(float $amount, string $status, string $confirmedAtUtc): void
    {
        $booking = $this->makeBooking('completed');

        Payment::forceCreate([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'method' => 'qris',
            'amount' => $amount,
            'status' => $status,
            'paid_at' => now(),
            'confirmed_by' => $status === 'confirmed' ? $this->admin->id : null,
            'confirmed_at' => $status === 'confirmed' ? $confirmedAtUtc : null,
        ]);
    }

    public function test_admin_can_open_reports(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports.index'))
            ->assertOk();
    }

    public function test_pengguna_gets_403_on_reports(): void
    {
        $this->actingAs($this->pengguna)
            ->get(route('admin.reports.index'))
            ->assertForbidden();
    }

    public function test_revenue_counts_only_confirmed_payments(): void
    {
        $this->pay(50000, 'confirmed', '2026-12-05 03:00:00');
        $this->pay(30000, 'confirmed', '2026-12-06 03:00:00');
        $this->pay(99999, 'pending', '2026-12-06 03:00:00');
        $this->pay(88888, 'rejected', '2026-12-06 03:00:00');

        $this->actingAs($this->admin)
            ->get(route('admin.reports.index'))
            ->assertViewHas('byType', function ($rows) {
                $row = $rows->first();

                return $rows->count() === 1
                    && (float) $row->total_pendapatan === 80000.0
                    && (int) $row->jumlah_pembayaran === 2;
            })
            ->assertViewHas('revenue', function ($rows) {
                return $rows->count() === 1
                    && $rows->first()->bulan === '2026-12'
                    && (float) $rows->first()->total_pendapatan === 80000.0;
            });
    }

    public function test_period_filter_uses_wib_day_boundaries(): void
    {
        // Semua waktu di bawah dalam UTC; WIB = UTC + 7 jam.
        $this->pay(10000, 'confirmed', '2026-11-30 16:00:00'); // 30 Nov 23:00 WIB, di luar
        $this->pay(20000, 'confirmed', '2026-11-30 17:00:00'); // 1 Des 00:00 WIB, masuk
        $this->pay(40000, 'confirmed', '2026-12-31 16:59:59'); // 31 Des 23:59:59 WIB, masuk
        $this->pay(70000, 'confirmed', '2026-12-31 17:00:00'); // 1 Jan 00:00 WIB, di luar

        $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => '2026-12-01', 'to' => '2026-12-31']))
            ->assertViewHas('byType', function ($rows) {
                $row = $rows->first();

                return $rows->count() === 1
                    && (float) $row->total_pendapatan === 60000.0
                    && (int) $row->jumlah_pembayaran === 2;
            });
    }

    public function test_end_date_before_start_date_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => '2026-12-31', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_invalid_date_format_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => 'kemarin']))
            ->assertSessionHasErrors('from');
    }
}
