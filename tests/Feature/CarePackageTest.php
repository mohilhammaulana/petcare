<?php

namespace Tests\Feature;

use App\Models\AnimalType;
use App\Models\CarePackage;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CarePackageTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $overrides = []): array
    {
        $type = AnimalType::firstOrCreate(['code' => 'CAT'], ['name' => 'Kucing']);
        return array_replace([
            'animal_type_id' => $type->id,
            'code' => 'BSC-CAT', 'name' => 'Basic Care', 'daily_price' => 50000,
            'facilities' => 'Makanan dan penitipan', 'description' => 'Paket dasar', 'is_active' => true,
        ], $overrides);
    }

    private function admin(): User
    {
        return User::factory()->create(['role_id' => Role::firstOrCreate(['name' => 'admin'])->id]);
    }

    public function test_admin_can_create_read_update_and_delete_package(): void
    {
        $this->actingAs($this->admin());
        $this->get(route('admin.care-packages.create'))->assertOk();
        $data = $this->data();
        $this->post(route('admin.care-packages.store'), $data)->assertRedirect(route('admin.care-packages.index'));
        $package = CarePackage::where('code', $data['code'])->firstOrFail();
        $this->get(route('admin.care-packages.index'))->assertOk()->assertSee('Basic Care');
        $this->get(route('admin.care-packages.show', $package))->assertOk();
        $this->get(route('admin.care-packages.edit', $package))->assertOk();
        $this->put(route('admin.care-packages.update', $package), array_replace($data, ['daily_price' => 75000]))
            ->assertRedirect(route('admin.care-packages.index'));
        $this->assertEquals('75000.00', $package->fresh()->daily_price);
        $this->delete(route('admin.care-packages.destroy', $package))->assertRedirect(route('admin.care-packages.index'));
        $this->assertModelMissing($package);
    }

    public function test_guest_and_non_admin_cannot_manage_packages(): void
    {
        $url = route('admin.care-packages.index');
        $this->get($url)->assertRedirect(route('login'));
        foreach (['pengguna', 'keeper'] as $name) {
            $this->actingAs(User::factory()->create(['role_id' => Role::firstOrCreate(['name' => $name])->id]));
            $this->get($url)->assertForbidden();
            $this->post(route('admin.care-packages.store'), $this->data())->assertForbidden();
        }
    }

    public function test_public_catalog_only_shows_active_packages_with_search_and_pagination(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            CarePackage::create($this->data(['code' => 'ACT-'.$i, 'name' => 'Aktif '.$i]));
        }
        $inactive = CarePackage::create($this->data(['code' => 'OFF', 'name' => 'Paket Tersembunyi', 'is_active' => false]));
        $this->get(route('packages.catalog'))->assertOk()->assertSee('7 paket')->assertDontSee('Paket Tersembunyi');
        $this->get(route('packages.catalog', ['page' => 2]))->assertOk()->assertSee('halaman 2');
        $this->get(route('packages.catalog', ['search' => 'aktif 7']))->assertOk()->assertSee('Aktif 7')->assertDontSee('Aktif 1');
        $this->get(route('packages.show', $inactive))->assertNotFound();
    }

    public function test_invalid_price_and_duplicate_code_are_rejected(): void
    {
        $this->actingAs($this->admin());
        $data = $this->data();
        CarePackage::create($data);
        $this->post(route('admin.care-packages.store'), array_replace($data, ['daily_price' => -1]))
            ->assertSessionHasErrors(['daily_price', 'code']);
    }

    public function test_admin_can_upload_and_remove_photo(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        // PNG valid 1x1, tidak membutuhkan GD untuk membuat file tes.
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lWQAAAAASUVORK5CYII=');
        $image = UploadedFile::fake()->createWithContent('pet.png', $png);
        $this->post(route('admin.care-packages.store'), $this->data(['image' => $image]))
            ->assertRedirect(route('admin.care-packages.index'));
        $package = CarePackage::where('code', 'BSC-CAT')->firstOrFail();
        $this->assertNotEmpty($package->image);
        Storage::disk('public')->assertExists($package->image);
        $this->delete(route('admin.care-packages.destroy', $package))->assertRedirect(route('admin.care-packages.index'));
        Storage::disk('public')->assertMissing($package->image);
    }

    public function test_used_package_cannot_change_animal_type_but_can_change_price(): void
    {
        $data = $this->data();
        $package = CarePackage::create($data);
        $otherType = AnimalType::create(['code' => 'DOG', 'name' => 'Anjing']);
        $room = Room::create([
            'animal_type_id' => $package->animal_type_id,
            'code' => 'TEST-CAT', 'name' => 'Kamar Uji',
            'capacity' => 1, 'status' => 'available',
        ]);
        $owner = User::factory()->create([
            'role_id' => Role::firstOrCreate(['name' => 'pengguna'])->id,
        ]);
        $this->actingAs($owner)->post(route('pengguna.bookings.store'), [
            'room_id' => $room->id,
            'start_date' => now('Asia/Jakarta')->addDays(1)->toDateString(),
            'end_date' => now('Asia/Jakarta')->addDays(3)->toDateString(),
            'pets' => [['care_package_id' => $package->id, 'pet_name' => 'Milo']],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('booking_details', ['care_package_id' => $package->id]);

        $this->actingAs($this->admin())->putJson(
            route('admin.care-packages.update', $package),
            array_replace($data, ['animal_type_id' => $otherType->id])
        )->assertUnprocessable()->assertJsonValidationErrors('animal_type_id');
        $this->assertEquals($data['animal_type_id'], $package->fresh()->animal_type_id);

        $this->put(route('admin.care-packages.update', $package),
            array_replace($data, ['daily_price' => 75000]))
            ->assertRedirect(route('admin.care-packages.index'));
        $this->assertEquals('75000.00', $package->fresh()->daily_price);
        $this->assertDatabaseHas('booking_details', [
            'care_package_id' => $package->id, 'daily_price' => 50000,
        ]);
    }

    public function test_unused_package_can_change_animal_type(): void
    {
        $data = $this->data();
        $package = CarePackage::create($data);
        $otherType = AnimalType::create(['code' => 'DOG', 'name' => 'Anjing']);

        $this->actingAs($this->admin())->put(
            route('admin.care-packages.update', $package),
            array_replace($data, ['animal_type_id' => $otherType->id])
        )->assertRedirect(route('admin.care-packages.index'));
        $this->assertEquals($otherType->id, $package->fresh()->animal_type_id);
    }
}
