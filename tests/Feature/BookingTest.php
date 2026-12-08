<?php

namespace Tests\Feature;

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
}
