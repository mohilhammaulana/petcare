<?php

namespace Tests\Feature;

use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesBookings;
use Tests\TestCase;

class KeeperDashboardTest extends TestCase
{
    use RefreshDatabase, CreatesBookings;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAccounts();
    }

    public function test_keeper_dashboard_keeps_overdue_checked_in_bookings_visible(): void
    {
        $today = now('Asia/Jakarta')->startOfDay();
        $overdue = $this->makeBooking(Booking::STATUS_CHECKED_IN);
        $overdue->update(['start_date' => $today->copy()->subDays(4)->toDateString(), 'end_date' => $today->copy()->subDay()->toDateString()]);
        $dueToday = $this->makeBooking(Booking::STATUS_CHECKED_IN);
        $dueToday->update(['start_date' => $today->copy()->subDay()->toDateString(), 'end_date' => $today->toDateString()]);
        $upcoming = $this->makeBooking(Booking::STATUS_CONFIRMED);
        $upcoming->update(['start_date' => $today->copy()->addDay()->toDateString(), 'end_date' => $today->copy()->addDays(3)->toDateString()]);
        $expired = $this->makeBooking(Booking::STATUS_CONFIRMED);
        $expired->update(['start_date' => $today->copy()->subDays(2)->toDateString(), 'end_date' => $today->toDateString()]);
        $finished = $this->makeBooking('checked_out');

        $this->actingAs($this->keeper)->get(route('keeper.dashboard'))
            ->assertOk()
            ->assertViewHas('confirmedCount', 1)
            ->assertViewHas('checkedInCount', 2)
            ->assertSee($overdue->booking_code)
            ->assertSee('Terlambat diambil')
            ->assertSee($dueToday->booking_code)
            ->assertSee('Jadwal pengambilan hari ini')
            ->assertSee($upcoming->booking_code)
            ->assertDontSee($expired->booking_code)
            ->assertDontSee($finished->booking_code);
    }

    public function test_keeper_dashboard_paginates_all_active_bookings(): void
    {
        $today = now('Asia/Jakarta')->startOfDay();
        $bookings = collect();
        for ($i = 0; $i < 7; $i++) {
            $booking = $this->makeBooking(Booking::STATUS_CHECKED_IN);
            $booking->update(['start_date' => $today->copy()->subDays(10)->toDateString(), 'end_date' => $today->copy()->addDays($i - 3)->toDateString()]);
            $bookings->push($booking);
        }

        $this->actingAs($this->keeper)->get(route('keeper.dashboard'))
            ->assertOk()
            ->assertViewHas('checkedInCount', 7)
            ->assertViewHas('activeBookings', fn ($page) => $page->total() === 7 && $page->count() === 6)
            ->assertSee($bookings->first()->booking_code)
            ->assertDontSee($bookings->last()->booking_code);

        $this->get(route('keeper.dashboard', ['page' => 2]))
            ->assertOk()
            ->assertSee($bookings->last()->booking_code);
    }
}
