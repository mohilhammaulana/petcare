<?php

namespace Tests\Concerns;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\AnimalTypeSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;

trait CreatesBookings
{
    protected User $admin;
    protected User $pengguna;
    protected User $keeper;

    protected function setUpAccounts(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(AnimalTypeSeeder::class);

        $this->admin = User::where('email', 'admin@petcare.test')->firstOrFail();
        $this->pengguna = User::where('email', 'pengguna@petcare.test')->firstOrFail();
        $this->keeper = User::where('email', 'keeper@petcare.test')->firstOrFail();
    }

    protected function makeRoom(string $status = 'available'): Room
    {
        static $n = 0;
        $n++;

        return Room::create([
            'animal_type_id' => AnimalType::query()->firstOrFail()->id,
            'code' => 'TST-' . $n,
            'name' => 'Kamar Uji ' . $n,
            'capacity' => 1,
            'status' => $status,
        ]);
    }

    protected function makeBooking(string $status, ?User $owner = null, ?Room $room = null): Booking
    {
        static $n = 0;
        $n++;

        $room ??= $this->makeRoom($status === 'checked_in' ? 'occupied' : 'available');

        return Booking::create([
            'booking_code' => 'BK-TEST-' . $n,
            'user_id' => ($owner ?? $this->pengguna)->id,
            'room_id' => $room->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'total_price' => 50000,
            'status' => $status,
        ]);
    }
}
