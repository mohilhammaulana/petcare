<?php

namespace Database\Seeders;

use App\Models\AnimalType;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $animalTypes = AnimalType::all();

        foreach ($animalTypes as $type) {

            for ($i = 1; $i <= 3; $i++) {

                Room::firstOrCreate(
                    [
                        'code' => $type->code . '-R0' . $i,
                    ],
                    [
                        'animal_type_id' => $type->id,
                        'name' => 'Kamar ' . $type->name . ' 0' . $i,
                        'capacity' => 2,
                        'status' => 'available',
                        'description' => 'Kamar penitipan ' . $type->name,
                    ]
                );

            }
        }
    }
}
