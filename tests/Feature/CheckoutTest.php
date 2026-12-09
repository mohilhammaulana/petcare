<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesBookings;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, CreatesBookings;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAccounts();
    }

    public function test_keeper_can_check_out_a_checked_in_booking(): void
    {
        $booking = $this->makeBooking('checked_in');

        $this->actingAs($this->keeper)
            ->post(route('keeper.checkouts.store', $booking), [
                'final_condition' => 'Sehat, nafsu makan baik',
                'notes' => 'Diambil pemilik',
            ])
            ->assertSessionHasNoErrors();

        // Tiga perubahan dalam satu transaksi.
        $this->assertDatabaseHas('checkouts', [
            'booking_id' => $booking->id,
            'keeper_id' => $this->keeper->id,
            'final_condition' => 'Sehat, nafsu makan baik',
        ]);
        $this->assertSame('checked_out', $booking->fresh()->status);
        $this->assertSame('available', $booking->room->fresh()->status);
    }

    public function test_booking_not_checked_in_cannot_be_checked_out(): void
    {
        $booking = $this->makeBooking('confirmed');

        $this->actingAs($this->keeper)
            ->post(route('keeper.checkouts.store', $booking), [
                'final_condition' => 'Sehat',
            ]);

        $this->assertDatabaseCount('checkouts', 0);
        $this->assertSame('confirmed', $booking->fresh()->status);
    }

    public function test_booking_cannot_be_checked_out_twice(): void
    {
        $booking = $this->makeBooking('checked_in');
        $url = route('keeper.checkouts.store', $booking);

        $this->actingAs($this->keeper)->post($url, ['final_condition' => 'Sehat']);
        $this->actingAs($this->keeper)->post($url, ['final_condition' => 'Sehat lagi']);

        $this->assertDatabaseCount('checkouts', 1);
    }

    public function test_final_condition_is_required(): void
    {
        $booking = $this->makeBooking('checked_in');

        $this->actingAs($this->keeper)
            ->post(route('keeper.checkouts.store', $booking), ['final_condition' => ''])
            ->assertSessionHasErrors('final_condition');

        $this->assertDatabaseCount('checkouts', 0);
        $this->assertSame('checked_in', $booking->fresh()->status);
    }

    public function test_pengguna_gets_403_on_keeper_pages(): void
    {
        $booking = $this->makeBooking('checked_in');

        $this->actingAs($this->pengguna)
            ->get(route('keeper.checkouts.index'))
            ->assertForbidden();

        $this->actingAs($this->pengguna)
            ->post(route('keeper.checkouts.store', $booking), ['final_condition' => 'x'])
            ->assertForbidden();

        $this->assertDatabaseCount('checkouts', 0);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('keeper.checkouts.index'))
            ->assertRedirect(route('login'));
    }

    public function test_room_stays_occupied_while_another_booking_is_checked_in(): void
    {
        $room = $this->makeRoom('occupied');
        $first = $this->makeBooking('checked_in', null, $room);
        $this->makeBooking('checked_in', null, $room);

        $this->actingAs($this->keeper)
            ->post(route('keeper.checkouts.store', $first), [
                'final_condition' => 'Sehat',
            ]);

        $this->assertSame('checked_out', $first->fresh()->status);
        $this->assertSame('occupied', $room->fresh()->status);
    }
}
