<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesBookings;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class PaymentTest extends TestCase
{
    use RefreshDatabase, CreatesBookings;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAccounts();
    }

    private function makePendingPayment($booking): Payment
    {
        return Payment::forceCreate([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'method' => 'qris',
            'amount' => $booking->total_price,
            'status' => 'pending',
            'paid_at' => now(),
        ]);
    }

    public function test_pengguna_can_pay_own_checked_out_booking(): void
    {
        $booking = $this->makeBooking('checked_out');

        $this->actingAs($this->pengguna)
            ->post(route('pengguna.payments.store', $booking), [
                'method' => 'qris',
                'amount' => 1, // harus diabaikan server
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'user_id' => $this->pengguna->id,
            'method' => 'qris',
            'status' => 'pending',
            'amount' => 50000,
        ]);
        $this->assertSame('awaiting_verification', $booking->fresh()->status);
    }

    public function test_pengguna_cannot_pay_someone_elses_booking(): void
    {
        $other = User::forceCreate([
            'name' => 'Pengguna Lain',
            'email' => 'lain@petcare.test',
            'password' => bcrypt('Rahasia123!'),
            'role_id' => $this->pengguna->role_id,
        ]);
        $booking = $this->makeBooking('checked_out', $other);

        $this->actingAs($this->pengguna)
            ->post(route('pengguna.payments.store', $booking), ['method' => 'qris'])
            ->assertForbidden();

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame('checked_out', $booking->fresh()->status);
    }

    public function test_booking_not_checked_out_cannot_be_paid(): void
    {
        $booking = $this->makeBooking('confirmed');

        $this->actingAs($this->pengguna)
            ->post(route('pengguna.payments.store', $booking), ['method' => 'qris']);

        $this->assertDatabaseCount('payments', 0);
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_invalid_payment_method_is_rejected(): void
    {
        $booking = $this->makeBooking('checked_out');

        $this->actingAs($this->pengguna)
            ->post(route('pengguna.payments.store', $booking), ['method' => 'bitcoin'])
            ->assertSessionHasErrors('method');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_admin_can_confirm_payment(): void
    {
        $booking = $this->makeBooking('awaiting_verification');
        $payment = $this->makePendingPayment($booking);

        $this->actingAs($this->admin)
            ->post(route('admin.payments.confirm', $payment))
            ->assertSessionHasNoErrors();

        $payment->refresh();
        $this->assertSame('confirmed', $payment->status);
        $this->assertSame($this->admin->id, (int) $payment->confirmed_by);
        $this->assertNotNull($payment->confirmed_at);
        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_admin_can_reject_payment_and_booking_returns_to_checked_out(): void
    {
        $booking = $this->makeBooking('awaiting_verification');
        $payment = $this->makePendingPayment($booking);

        $this->actingAs($this->admin)
            ->post(route('admin.payments.reject', $payment))
            ->assertSessionHasNoErrors();

        $this->assertSame('rejected', $payment->fresh()->status);
        $this->assertSame('checked_out', $booking->fresh()->status);
    }

    public function test_pengguna_gets_403_on_admin_payment_pages(): void
    {
        $booking = $this->makeBooking('awaiting_verification');
        $payment = $this->makePendingPayment($booking);

        $this->actingAs($this->pengguna)
            ->get(route('admin.payments.index'))
            ->assertForbidden();

        $this->actingAs($this->pengguna)
            ->post(route('admin.payments.confirm', $payment))
            ->assertForbidden();

        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_pengguna_gets_403_on_admin_reports(): void
    {
        $this->actingAs($this->pengguna)
            ->get(route('admin.reports.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_reports(): void
{
    if (DB::connection()->getDriverName() !== 'pgsql') {
        $this->markTestSkipped('Laporan memakai SQL khusus PostgreSQL.');
    }

    $this->actingAs($this->admin)
        ->get(route('admin.reports.index'))
        ->assertOk();
}
}
