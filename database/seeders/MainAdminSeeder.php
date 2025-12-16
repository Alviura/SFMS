<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MainAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update main admin user
        $mainAdmin = User::updateOrCreate(
            ['email' => 'admin@kingsmart.com'],
            [
                'name' => 'Main Administrator',
                'email' => 'admin@kingsmart.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_main_admin' => true,
                'approval_status' => 'approved',
                'is_active' => true,
                'approved_at' => now(),
                'approved_by' => null, // Self-approved
            ]
        );
        
        // Self-approve the main admin
        $mainAdmin->update(['approved_by' => $mainAdmin->id]);

        echo "Main Admin Created/Updated:\n";
        echo "Name: {$mainAdmin->name}\n";
        echo "Email: {$mainAdmin->email}\n";
        echo "Password: admin123\n";
        echo "Role: {$mainAdmin->role}\n";
        echo "Is Main Admin: " . ($mainAdmin->is_main_admin ? 'Yes' : 'No') . "\n";
        echo "Status: {$mainAdmin->approval_status}\n";
    }
}
