<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\CarePackage;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class BookingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Mencegah pengujian menggunakan database utama
        $this->assertSame(
            'sqlite',
            config('database.default')
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->artisan('migrate')->assertExitCode(0);
        $this->seed();
    }

    private function bookingData(): array
    {
        $room = Room::where('capacity', '>=', 2)
            ->firstOrFail();

        $package = CarePackage::where(
            'animal_type_id',
            $room->animal_type_id
        )
            ->where('is_active', true)
            ->firstOrFail();

        return [
            'room_id' => $room->id,

            'start_date' => now('Asia/Jakarta')
                ->addDays(7)->toDateString(),

            'end_date' => now('Asia/Jakarta')
                ->addDays(10)->toDateString(),

            'pets' => [
                [
                    'care_package_id' => $package->id,
                    'pet_name' => 'Milo',
                    'pet_age' => 12,
                ],
                [
                    'care_package_id' => $package->id,
                    'pet_name' => 'Mochi',
                    'pet_age' => 10,
                ],
            ],
        ];
    }

    public function test_pengguna_dapat_memesan(): void
    {
        $user = User::where(
            'email',
            'pengguna@petcare.test'
        )->firstOrFail();

        $response = $this->actingAs($user)
            ->post(
                route('pengguna.bookings.store'),
                $this->bookingData()
            );

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseCount('bookings', 1);

        $this->assertDatabaseCount(
            'booking_details',
            2
        );

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_transaksi_rollback_jika_detail_gagal(): void
    {
        $user = User::where(
            'email',
            'pengguna@petcare.test'
        )->firstOrFail();

        $data = $this->bookingData();

        // Simulasi kegagalan penyimpanan detail kedua
        BookingDetail::creating(function ($detail) {
            if ($detail->pet_name === 'Mochi') {
                throw new RuntimeException(
                    'Simulasi detail gagal'
                );
            }
        });

        $this->withoutExceptionHandling();

        try {

            $this->actingAs($user)->post(
                route('pengguna.bookings.store'),
                $data
            );

            $this->fail(
                'Transaksi seharusnya gagal.'
            );

        } catch (RuntimeException $e) {

            $this->assertSame(
                'Simulasi detail gagal',
                $e->getMessage()
            );

        }

        // Header dan detail pertama harus ikut dibatalkan
        $this->assertDatabaseCount('bookings', 0);

        $this->assertDatabaseCount(
            'booking_details',
            0
        );
    }

    // Mengambil akun pengguna dari seeder pengujian.
    private function pengguna(): User
    {
        return User::where('email', 'pengguna@petcare.test')
            ->firstOrFail();
    }

    // Membuat pemesanan melalui controller, bukan langsung dari database.
    private function buatPemesanan(User $user, array $data): Booking
    {
        $this->actingAs($user)
            ->post(route('pengguna.bookings.store'), $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        return Booking::where('user_id', $user->id)
            ->latest('id')->firstOrFail();
    }

    public function test_jadwal_kamar_bertabrakan_ditolak(): void
    {
        $user = $this->pengguna();
        $data = $this->bookingData();
        $this->buatPemesanan($user, $data);

        $this->actingAs($user)
            ->postJson(route('pengguna.bookings.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['room_id']);

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('booking_details', 2);
    }

    public function test_jumlah_hewan_melebihi_kapasitas_ditolak(): void
    {
        $data = $this->bookingData();
        Room::findOrFail($data['room_id'])->update(['capacity' => 1]);

        $this->actingAs($this->pengguna())
            ->postJson(route('pengguna.bookings.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['pets']);

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_details', 0);
    }

    public function test_paket_berbeda_jenis_dengan_kamar_ditolak(): void
    {
        $data = $this->bookingData();
        $room = Room::findOrFail($data['room_id']);
        $package = CarePackage::where('animal_type_id', '!=', $room->animal_type_id)
            ->where('is_active', true)->firstOrFail();
        $data['pets'][0]['care_package_id'] = $package->id;

        $this->actingAs($this->pengguna())
            ->postJson(route('pengguna.bookings.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['pets.0.care_package_id']);

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_details', 0);
    }

    public function test_paket_nonaktif_ditolak(): void
    {
        $data = $this->bookingData();
        CarePackage::findOrFail($data['pets'][0]['care_package_id'])
            ->update(['is_active' => false]);

        $this->actingAs($this->pengguna())
            ->postJson(route('pengguna.bookings.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['pets.0.care_package_id']);

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_details', 0);
    }

    public function test_kamar_dengan_hewan_belum_diambil_ditolak(): void
    {
        $user = $this->pengguna();
        $data = $this->bookingData();
        $booking = $this->buatPemesanan($user, $data);

        // Simulasi data check-in yang telah melewati jadwal keluar.
        // T3 dan T4 belum diperlukan untuk menjalankan tes T1 ini.
        $booking->update([
            'status' => 'checked_in',
            'start_date' => now('Asia/Jakarta')->subDays(4)->toDateString(),
            'end_date' => now('Asia/Jakarta')->subDay()->toDateString(),
        ]);
        $booking->room()->update(['status' => 'occupied']);

        // Jadwal baru tidak bertabrakan dengan tanggal lama,
        // tetapi kamar masih ditempati sehingga harus ditolak.
        $this->actingAs($user)
            ->postJson(route('pengguna.bookings.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['room_id']);

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('booking_details', 2);
    }

    public function test_pengguna_tidak_dapat_mengakses_pemesanan_orang_lain(): void
    {
        $owner = $this->pengguna();
        $booking = $this->buatPemesanan($owner, $this->bookingData());

        $other = User::create([
            'name' => 'Pengguna Lain',
            'email' => 'pengguna-lain@petcare.test',
            'password' => 'Testing123!',
            'role_id' => $owner->role_id,
        ]);

        $this->actingAs($owner)
            ->get(route('pengguna.bookings.show', $booking))
            ->assertOk();

        $this->actingAs($other)
            ->get(route('pengguna.bookings.show', $booking))
            ->assertForbidden();

        $this->actingAs($other)
            ->get(route('pengguna.bookings.index'))
            ->assertOk()
            ->assertViewHas('bookings', fn ($bookings) => $bookings->total() === 0);
    }

    public function test_paket_yang_sudah_digunakan_tidak_bisa_dihapus(): void
    {
        $data = $this->bookingData();
        $this->buatPemesanan($this->pengguna(), $data);

        $package = CarePackage::findOrFail($data['pets'][0]['care_package_id']);
        $admin = User::where('email', 'admin@petcare.test')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.care-packages.index'))
            ->delete(route('admin.care-packages.destroy', $package))
            ->assertRedirect(route('admin.care-packages.index'))
            ->assertSessionHasErrors(['delete']);

        $this->assertDatabaseHas('care_packages', ['id' => $package->id]);
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('booking_details', 2);
    }

    public function test_hanya_pengguna_boleh_mengajukan_pemesanan(): void
    {
        $data = $this->bookingData();
        $create = route('pengguna.bookings.create');
        $store = route('pengguna.bookings.store');

        $this->get($create)->assertRedirect(route('login'));
        $this->post($store, $data)->assertRedirect(route('login'));

        foreach (['admin@petcare.test', 'keeper@petcare.test'] as $email) {
            $user = User::where('email', $email)->firstOrFail();
            $this->actingAs($user)->get($create)->assertForbidden();
            $this->actingAs($user)->post($store, $data)->assertForbidden();
        }

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_details', 0);
    }

}
