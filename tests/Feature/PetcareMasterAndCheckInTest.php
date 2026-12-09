<?php

namespace Tests\Feature;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\CarePackage;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PetcareMasterAndCheckInTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());

        $this->artisan('migrate')->assertExitCode(0);
        $this->seed();
    }

    private function account(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function bookingPayload(array $pets = []): array
    {
        $room = Room::where('capacity', '>=', 2)->where('status', 'available')->firstOrFail();
        $package = CarePackage::where('animal_type_id', $room->animal_type_id)->where('is_active', true)->firstOrFail();

        return [
            'room_id' => $room->id,
            'start_date' => now('Asia/Jakarta')->addDays(9)->toDateString(),
            'end_date' => now('Asia/Jakarta')->addDays(12)->toDateString(),
            'pets' => $pets ?: [
                ['care_package_id' => $package->id, 'pet_name' => 'Milo'],
                ['care_package_id' => $package->id, 'pet_name' => 'Mochi'],
            ],
        ];
    }

    private function createBooking(User $user, array $payload): Booking
    {
        $this->actingAs($user)->post(route('pengguna.bookings.store'), $payload)->assertSessionHasNoErrors();

        return Booking::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    public function test_admin_can_manage_animal_types_with_search_and_safe_delete(): void
    {
        $admin = $this->account('admin@petcare.test');

        $this->actingAs($admin)->post(route('admin.animal-types.store'), [
            'code' => 'bird', 'name' => 'Burung', 'description' => 'Jenis burung.',
        ])->assertRedirect(route('admin.animal-types.index'));

        $type = AnimalType::where('code', 'BIRD')->firstOrFail();
        $this->assertSame('BIRD', $type->code);
        $this->get(route('admin.animal-types.index', ['search' => 'BIRD']))->assertOk()->assertSee('Burung');
        $this->put(route('admin.animal-types.update', $type), [
            'code' => 'BIRD', 'name' => 'Burung domestik', 'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.animal-types.index'));
        $this->assertDatabaseHas('animal_types', ['id' => $type->id, 'name' => 'Burung domestik']);
        $this->delete(route('admin.animal-types.destroy', $type))->assertRedirect(route('admin.animal-types.index'));
        $this->assertDatabaseMissing('animal_types', ['id' => $type->id]);
    }

    public function test_admin_can_manage_room_fields_and_non_admin_cannot(): void
    {
        $admin = $this->account('admin@petcare.test');
        $user = $this->account('pengguna@petcare.test');
        $animalType = AnimalType::where('code', 'DOG')->firstOrFail();

        $this->actingAs($user)->get(route('admin.rooms.index'))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'animal_type_id' => $animalType->id, 'code' => 'dog-extra-1', 'name' => 'Kamar Extra',
            'capacity' => 3, 'status' => 'available', 'description' => 'Dekat taman.',
        ])->assertRedirect(route('admin.rooms.index'));

        $room = Room::where('code', 'DOG-EXTRA-1')->firstOrFail();
        $this->assertSame(3, $room->capacity);
        $this->get(route('admin.rooms.index', ['search' => 'DOG-EXTRA-1']))->assertOk()->assertSee('Kamar Extra')->assertSee('3 hewan');
        $this->put(route('admin.rooms.update', $room), [
            'animal_type_id' => $animalType->id, 'code' => $room->code, 'name' => $room->name,
            'capacity' => 4, 'status' => 'maintenance', 'description' => 'Sedang dirawat.',
        ])->assertRedirect(route('admin.rooms.index'));
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'capacity' => 4, 'status' => 'maintenance']);
        $this->get(route('admin.rooms.show', $room))->assertOk()->assertSee('Sedang dirawat.');
    }

    public function test_admin_confirms_or_rejects_once_and_records_the_review(): void
    {
        $owner = $this->account('pengguna@petcare.test');
        $admin = $this->account('admin@petcare.test');
        $booking = $this->createBooking($owner, $this->bookingPayload());

        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk()->assertSee('Kapasitas kamar');
        $this->post(route('admin.bookings.confirm', $booking))->assertRedirect(route('admin.bookings.show', $booking));
        $booking->refresh();
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->status);
        $this->assertSame($admin->id, $booking->reviewed_by);
        $this->assertNotNull($booking->reviewed_at);

        $reviewedAt = $booking->reviewed_at->toDateTimeString();
        $this->post(route('admin.bookings.reject', $booking))->assertSessionHasErrors('status');
        $this->assertSame($reviewedAt, $booking->fresh()->reviewed_at->toDateTimeString());
        $this->actingAs($owner)->get(route('admin.bookings.index'))->assertForbidden();
    }

    public function test_keeper_check_in_records_each_animal_and_updates_room_once(): void
    {
        $owner = $this->account('pengguna@petcare.test');
        $admin = $this->account('admin@petcare.test');
        $keeper = $this->account('keeper@petcare.test');
        $booking = $this->createBooking($owner, array_replace($this->bookingPayload(), ['start_date' => now('Asia/Jakarta')->toDateString()]));
        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))->assertRedirect();

        $this->actingAs($keeper)->get(route('keeper.check-ins.index'))->assertOk()->assertSee($booking->booking_code);
        $this->get(route('keeper.check-ins.show', $booking))->assertOk()->assertSee('Catat kondisi awal');
        $conditions = [];
        foreach ($booking->details as $detail) {
            $conditions[$detail->id] = 'Kondisi baik saat tiba: '.$detail->pet_name;
        }
        $this->post(route('keeper.check-ins.store', $booking), ['conditions' => $conditions])
            ->assertRedirect(route('keeper.check-ins.index'));

        $booking->refresh();
        $this->assertSame(Booking::STATUS_CHECKED_IN, $booking->status);
        $this->assertSame($keeper->id, $booking->checked_in_by);
        $this->assertNotNull($booking->checked_in_at);
        $this->assertSame('occupied', $booking->room->fresh()->status);
        foreach ($booking->details as $detail) {
            $this->assertSame('Kondisi baik saat tiba: '.$detail->pet_name, $detail->fresh()->initial_condition);
        }
        $this->actingAs($owner)->get(route('pengguna.bookings.show', $booking))->assertOk()->assertSee('Dalam Penitipan');
        $this->actingAs($keeper)->post(route('keeper.check-ins.store', $booking), ['conditions' => $conditions])
            ->assertSessionHasErrors('status');
    }

    public function test_kamar_tidak_boleh_dipesan_bersamaan_meski_kapasitas_cukup(): void
    {
        $payload = $this->bookingPayload();
        Room::findOrFail($payload['room_id'])->update(['capacity' => 10]);
        $owner = $this->account('pengguna@petcare.test');
        $this->createBooking($owner, $payload);
        $this->actingAs($owner)->postJson(route('pengguna.bookings.store'), $payload)
            ->assertUnprocessable()->assertJsonValidationErrors('room_id');
        $this->assertDatabaseCount('bookings', 1);
        $payload['start_date'] = $payload['end_date'];
        $payload['end_date'] = now('Asia/Jakarta')->addDays(14)->toDateString();
        $this->createBooking($owner, $payload);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_keeper_tidak_boleh_check_in_sebelum_jadwal(): void
    {
        $booking = $this->createBooking($this->account('pengguna@petcare.test'), $this->bookingPayload());
        $this->actingAs($this->account('admin@petcare.test'))->post(route('admin.bookings.confirm', $booking))->assertSessionHasNoErrors();
        $conditions = $booking->details->mapWithKeys(fn ($detail) => [$detail->id => 'Baik'])->all();
        $this->actingAs($this->account('keeper@petcare.test'))->post(route('keeper.check-ins.store', $booking), ['conditions' => $conditions])
            ->assertSessionHasErrors('status');
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
        $this->assertSame('available', $booking->room->fresh()->status);
    }

    public function test_admin_tidak_boleh_konfirmasi_jadwal_terlewat(): void
    {
        $booking = $this->createBooking($this->account('pengguna@petcare.test'), $this->bookingPayload());
        $booking->update(['start_date' => now('Asia/Jakarta')->subDay()->toDateString()]);
        $this->actingAs($this->account('admin@petcare.test'))->post(route('admin.bookings.confirm', $booking))->assertSessionHasErrors('status');
        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
        $this->assertNull($booking->fresh()->reviewed_at);
    }
}
