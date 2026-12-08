<?php

namespace Database\Seeders;

use App\Models\AnimalType;
use Illuminate\Database\Seeder;

class AnimalTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['code' => 'CAT', 'name' => 'Kucing', 'description' => 'Penitipan kucing.'],
            ['code' => 'DOG', 'name' => 'Anjing', 'description' => 'Penitipan anjing.'],
            ['code' => 'RBT', 'name' => 'Kelinci', 'description' => 'Penitipan kelinci.'],
        ] as $type) {
            AnimalType::firstOrCreate(['code' => $type['code']], $type);
        }
    }
}
