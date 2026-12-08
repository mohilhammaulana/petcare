<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun dengan password tetap hanya untuk lingkungan demo dan pengujian.
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $accounts = [
            [
                'name' => 'Administrator',
                'email' => 'admin@petcare.test',
                'password' => 'Admin123!',
                'role' => 'admin',
            ],
            [
                'name' => 'Pengguna PetCare',
                'email' => 'pengguna@petcare.test',
                'password' => 'Pengguna123!',
                'role' => 'pengguna',
            ],
            [
                'name' => 'Keeper PetCare',
                'email' => 'keeper@petcare.test',
                'password' => 'Keeper123!',
                'role' => 'keeper',
            ],
        ];

        foreach ($accounts as $account) {
            $role = Role::where('name', $account['role'])
                ->firstOrFail();

            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role_id' => $role->id,
                ]
            );
        }
    }
}
