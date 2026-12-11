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

    public function test_room_report_sums_reserved_days_across_month_and_year(): void
    {
        $room = $this->makeRoom();

        $this->makeBooking('completed', null, $room)->update([
            'start_date' => '2026-12-29',
            'end_date' => '2027-01-02',
        ]);
        $this->makeBooking('confirmed', null, $room)->update([
            'start_date' => '2027-01-03',
            'end_date' => '2027-01-06',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => '2026-01-01', 'to' => '2026-01-31']))
            ->assertOk()
            ->assertViewHas('rooms', function ($rows) use ($room) {
                $row = $rows->firstWhere('code', $room->code);

                return $row !== null
                    && (int) $row->jumlah_pemesanan === 2
                    && (int) $row->total_hari === 7;
            })
            ->assertSee('Total Hari Reservasi');
    }

    public function test_room_report_excludes_pending_and_rejected_and_keeps_unused_rooms(): void
    {
        $room = $this->makeRoom();
        $unused = $this->makeRoom('maintenance');

        $this->makeBooking('checked_in', null, $room)->update([
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-04',
        ]);
        $this->makeBooking('pending', null, $room);
        $this->makeBooking('rejected', null, $room);
        $this->makeBooking('rejected', null, $unused);

        $this->actingAs($this->admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertViewHas('rooms', function ($rows) use ($room, $unused) {
                $usedRow = $rows->firstWhere('code', $room->code);
                $unusedRow = $rows->firstWhere('code', $unused->code);

                return $usedRow !== null && $unusedRow !== null
                    && (int) $usedRow->jumlah_pemesanan === 1
                    && (int) $usedRow->total_hari === 3
                    && (int) $unusedRow->jumlah_pemesanan === 0
                    && (int) $unusedRow->total_hari === 0;
            })
            ->assertSee('Dalam Perawatan');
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
