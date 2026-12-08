<?php

namespace Database\Seeders;

use App\Models\AnimalType;
use App\Models\CarePackage;
use Illuminate\Database\Seeder;

class CarePackageSeeder extends Seeder
{
    public function run(): void
    {
        $types = AnimalType::all();

        if ($types->isEmpty()) {
            throw new \RuntimeException(
                'Jalankan AnimalTypeSeeder terlebih dahulu.'
            );
        }

        $packages = [
            [
                'code' => 'BSC',
                'name' => 'Basic Care',
                'daily_price' => 50000,
                'facilities' => 'Penitipan, makanan dan air minum.',
                'description' => 'Paket penitipan kebutuhan dasar.',
            ],
            [
                'code' => 'STD',
                'name' => 'Standard Care',
                'daily_price' => 75000,
                'facilities' => 'Penitipan, makanan dan kebersihan harian.',
                'description' => 'Paket dengan perawatan harian.',
            ],
            [
                'code' => 'PRM',
                'name' => 'Premium Care',
                'daily_price' => 100000,
                'facilities' => 'Penitipan dan perawatan tambahan sesuai jenis hewan.',
                'description' => 'Paket perawatan yang lebih lengkap.',
            ],
        ];

        foreach ($types as $type) {
            foreach ($packages as $package) {
                CarePackage::firstOrCreate(
                    [
                        'code' => $package['code'].'-'.$type->id,
                    ],
                    [
                        'animal_type_id' => $type->id,
                        'name' => $package['name'].' - '.$type->name,
                        'daily_price' => $package['daily_price'],
                        'facilities' => $package['facilities'],
                        'description' => $package['description'],
                        'image' => null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
