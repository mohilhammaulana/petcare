<?php

namespace Tests\Feature;

use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesBookings;
use Tests\TestCase;

class BookingStatusDisplayTest extends TestCase
{
    use RefreshDatabase, CreatesBookings;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAccounts();
    }

    public function test_admin_can_filter_new_booking_statuses(): void
    {
        $checkedOut = $this->makeBooking('checked_out');
        $awaiting = $this->makeBooking('awaiting_verification');
        $completed = $this->makeBooking('completed');

        $this->actingAs($this->admin)
            ->get(route('admin.bookings.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee($completed->booking_code)
            ->assertDontSee($checkedOut->booking_code)
            ->assertDontSee($awaiting->booking_code)
            ->assertSee('Sudah Diambil')
            ->assertSee('Verifikasi Pembayaran')
            ->assertSee('Selesai');

        $this->getJson(route('admin.bookings.index', ['status' => 'unknown']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
    }

    public function test_admin_and_owner_see_consistent_completed_status(): void
    {
        $booking = $this->makeBooking('completed');
        $this->assertSame('completed', Booking::STATUS_COMPLETED);

        $this->actingAs($this->admin)
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Selesai');

        $this->actingAs($this->pengguna)
            ->get(route('pengguna.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Selesai');
    }
}
