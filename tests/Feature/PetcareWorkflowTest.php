<?php

namespace Tests\Feature;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\Pet;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetcareWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_landing_and_role_dashboards_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Liburan tenang.');
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        foreach (['admin', 'user', 'keeper'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee($user->name);
        }
    }

    public function test_registration_always_creates_a_regular_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Rani', 'email' => 'rani@example.test', 'password' => 'password123',
            'password_confirmation' => 'password123', 'role' => 'admin',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'rani@example.test', 'role' => 'user']);
    }

    public function test_admin_can_manage_animal_types_and_other_roles_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('animal-types.index'))->assertForbidden();
        $this->actingAs($admin)->post(route('animal-types.store'), [
            'code' => 'cat', 'name' => 'Kucing', 'description' => 'Hewan rumahan.',
        ])->assertRedirect(route('animal-types.index'));

        $animalType = AnimalType::firstOrFail();
        $this->assertSame('CAT', $animalType->code);
        $this->actingAs($admin)->put(route('animal-types.update', $animalType), [
            'code' => 'CAT', 'name' => 'Kucing domestik', 'description' => 'Catatan diperbarui.',
        ])->assertRedirect(route('animal-types.index'));
        $this->assertDatabaseHas('animal_types', ['id' => $animalType->id, 'name' => 'Kucing domestik']);
        $this->actingAs($admin)->delete(route('animal-types.destroy', $animalType))->assertRedirect(route('animal-types.index'));
        $this->assertDatabaseMissing('animal_types', ['id' => $animalType->id]);
    }

    public function test_animal_type_code_and_name_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        AnimalType::create(['code' => 'DOG', 'name' => 'Anjing']);

        $this->actingAs($admin)->post(route('animal-types.store'), [
            'code' => 'dog', 'name' => 'Anjing', 'description' => '',
        ])->assertSessionHasErrors(['code', 'name']);
    }

    public function test_users_can_only_book_their_own_pets_and_admin_can_confirm_once(): void
    {
        [$owner, $pet] = $this->makePetFor('user');
        [$otherOwner, $otherPet] = $this->makePetFor('user');
        $admin = User::factory()->create(['role' => 'admin']);
        $room = Room::create(['code' => 'ROOM-1', 'name' => 'Kamar taman', 'is_active' => true]);

        $dates = ['check_in' => today()->addDays(8)->toDateString(), 'check_out' => today()->addDays(11)->toDateString()];
        $this->actingAs($owner)->post(route('bookings.store'), ['pet_id' => $otherPet->id, ...$dates])->assertSessionHasErrors('pet_id');
        $this->actingAs($owner)->post(route('bookings.store'), ['pet_id' => $pet->id, ...$dates])
            ->assertRedirect(route('bookings.show', Booking::firstOrFail()));

        $booking = Booking::firstOrFail();
        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking), ['room_id' => $room->id])
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id, 'status' => 'confirmed', 'room_id' => $room->id,
            'reviewed_by' => $admin->id,
        ]);
        $this->assertNotNull($booking->fresh()->reviewed_at);
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk()->assertSee('Pemesanan dikonfirmasi');
        $this->actingAs($owner)->get(route('bookings.show', $booking))->assertOk();

        $reviewedAt = $booking->fresh()->reviewed_at->toDateTimeString();
        $this->actingAs($admin)->post(route('admin.bookings.reject', $booking))->assertSessionHasErrors('status');
        $this->assertSame($reviewedAt, $booking->fresh()->reviewed_at->toDateTimeString());
    }

    public function test_admin_cannot_double_book_a_room_for_overlapping_dates(): void
    {
        [, $firstPet] = $this->makePetFor('user');
        [, $secondPet] = $this->makePetFor('user');
        $admin = User::factory()->create(['role' => 'admin']);
        $room = Room::create(['code' => 'ROOM-2', 'name' => 'Kamar nyaman', 'is_active' => true]);
        $this->actingAs($admin)->post(route('rooms.store'), [
            'code' => 'room-2', 'name' => 'Kode duplikat', 'is_active' => '1',
        ])->assertSessionHasErrors('code');
        $checkIn = today()->addDays(10)->toDateString();
        $checkOut = today()->addDays(13)->toDateString();
        $existing = $this->booking($firstPet, $room, $checkIn, $checkOut, 'confirmed');
        $pending = $this->booking($secondPet, null, today()->addDays(12)->toDateString(), today()->addDays(15)->toDateString());

        $this->actingAs($admin)->post(route('admin.bookings.confirm', $pending), ['room_id' => $room->id])
            ->assertSessionHasErrors('room_id');
        $this->assertSame('confirmed', $existing->fresh()->status);
        $this->assertSame('pending', $pending->fresh()->status);
        $this->assertNull($pending->fresh()->room_id);
        $this->assertNull($pending->fresh()->reviewed_at);
    }

    public function test_admin_can_reject_a_pending_booking_and_record_the_action(): void
    {
        [, $pet] = $this->makePetFor('user');
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = $this->booking($pet, null, today()->addDays(20)->toDateString(), today()->addDays(22)->toDateString());

        $this->actingAs($admin)->post(route('admin.bookings.reject', $booking))->assertRedirect(route('admin.bookings.show', $booking));
        $booking->refresh();
        $this->assertSame('rejected', $booking->status);
        $this->assertSame($admin->id, $booking->reviewed_by);
        $this->assertNotNull($booking->reviewed_at);
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk()->assertSee('Pemesanan ditolak');
    }

    public function test_pet_owner_data_and_keeper_access_are_role_scoped(): void
    {
        [$owner, $pet] = $this->makePetFor('user');
        $otherOwner = User::factory()->create(['role' => 'user']);
        $keeper = User::factory()->create(['role' => 'keeper']);

        $this->actingAs($otherOwner)->get(route('pets.edit', $pet))->assertNotFound();
        $this->actingAs($keeper)->get(route('pets.index'))->assertForbidden();
        $this->actingAs($keeper)->get(route('keeper.bookings.index'))->assertOk();
        $this->actingAs($owner)->get(route('admin.bookings.index'))->assertForbidden();
    }

    public function test_role_specific_resource_pages_render(): void
    {
        [$owner, $pet] = $this->makePetFor('user');
        $admin = User::factory()->create(['role' => 'admin']);
        $keeper = User::factory()->create(['role' => 'keeper']);
        $animalType = $pet->animalType;
        $room = Room::create(['code' => 'VIEW-1', 'name' => 'Kamar preview', 'is_active' => true]);
        $booking = $this->booking($pet, null, today()->addDays(5)->toDateString(), today()->addDays(7)->toDateString());

        $this->actingAs($admin)->get(route('animal-types.index'))->assertOk();
        $this->get(route('animal-types.create'))->assertOk();
        $this->get(route('animal-types.edit', $animalType))->assertOk();
        $this->get(route('rooms.index'))->assertOk();
        $this->get(route('rooms.create'))->assertOk();
        $this->get(route('rooms.edit', $room))->assertOk();
        $this->get(route('admin.bookings.index'))->assertOk();
        $this->get(route('admin.bookings.show', $booking))->assertOk();

        $this->actingAs($owner)->get(route('pets.index'))->assertOk();
        $this->get(route('pets.create'))->assertOk();
        $this->get(route('pets.edit', $pet))->assertOk();
        $this->get(route('bookings.index'))->assertOk();
        $this->get(route('bookings.create'))->assertOk();
        $this->get(route('bookings.show', $booking))->assertOk();

        $this->actingAs($keeper)->get(route('keeper.bookings.index'))->assertOk();
    }

    private function makePetFor(string $role): array
    {
        $owner = User::factory()->create(['role' => $role]);
        $animalType = AnimalType::firstOrCreate(['code' => 'DOG'], ['name' => 'Anjing']);
        $pet = $owner->pets()->create(['animal_type_id' => $animalType->id, 'name' => 'Milo']);

        return [$owner, $pet];
    }

    private function booking(Pet $pet, ?Room $room, string $checkIn, string $checkOut, string $status = 'pending'): Booking
    {
        return $pet->owner->bookings()->create([
            'pet_id' => $pet->id, 'room_id' => $room?->id, 'check_in' => $checkIn, 'check_out' => $checkOut, 'status' => $status,
        ]);
    }
}
