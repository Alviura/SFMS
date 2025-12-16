<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@kingsmart.farm',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create farm manager user
        User::create([
            'name' => 'Farm Manager',
            'email' => 'manager@kingsmart.farm',
            'password' => Hash::make('password'),
            'role' => 'farm_manager',
            'email_verified_at' => now(),
        ]);

        // Create veterinarian user
        User::create([
            'name' => 'Veterinarian',
            'email' => 'vet@kingsmart.farm',
            'password' => Hash::make('password'),
            'role' => 'veterinarian',
            'email_verified_at' => now(),
        ]);

        // Create milker user
        User::create([
            'name' => 'Milker',
            'email' => 'milker@kingsmart.farm',
            'password' => Hash::make('password'),
            'role' => 'milker',
            'email_verified_at' => now(),
        ]);

        // Create accountant user
        User::create([
            'name' => 'Accountant',
            'email' => 'accountant@kingsmart.farm',
            'password' => Hash::make('password'),
            'role' => 'accountant',
            'email_verified_at' => now(),
        ]);
    }
}
