<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cow;
use App\Models\User;

class CowsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        // Create sample cows
        $cows = [
            [
                'tag_id' => 'KSF001',
                'name' => 'Bella',
                'breed' => 'Holstein',
                'date_of_birth' => '2020-05-15',
                'gender' => 'female',
                'status' => 'active',
                'reproductive_status' => 'lactating',
                'origin' => 'purchased',
                'purchase_date' => '2021-03-10',
                'purchase_price' => 85000,
                'purchase_from' => 'Dairy Excellence Farm',
                'color' => 'Black and White',
                'weight_at_birth' => 35.5,
                'current_weight' => 550.2,
                'dam_id' => null,
                'sire_id' => null,
                'notes' => 'High milk producer, excellent health record',
                'created_by' => $admin->id,
            ],
            [
                'tag_id' => 'KSF002',
                'name' => 'Daisy',
                'breed' => 'Jersey',
                'date_of_birth' => '2019-08-22',
                'gender' => 'female',
                'status' => 'active',
                'reproductive_status' => 'pregnant',
                'origin' => 'purchased',
                'purchase_date' => '2021-03-10',
                'purchase_price' => 78000,
                'purchase_from' => 'Dairy Excellence Farm',
                'color' => 'Brown',
                'weight_at_birth' => 30.2,
                'current_weight' => 480.5,
                'dam_id' => null,
                'sire_id' => null,
                'notes' => 'Due to calve in 2 months, high butterfat content in milk',
                'created_by' => $admin->id,
            ],
            [
                'tag_id' => 'KSF003',
                'name' => 'Buttercup',
                'breed' => 'Guernsey',
                'date_of_birth' => '2020-01-10',
                'gender' => 'female',
                'status' => 'active',
                'reproductive_status' => 'open',
                'origin' => 'purchased',
                'purchase_date' => '2021-03-10',
                'purchase_price' => 75000,
                'purchase_from' => 'Dairy Excellence Farm',
                'color' => 'Fawn and White',
                'weight_at_birth' => 32.0,
                'current_weight' => 510.8,
                'dam_id' => null,
                'sire_id' => null,
                'notes' => 'Ready for insemination in next heat cycle',
                'created_by' => $admin->id,
            ],
            [
                'tag_id' => 'KSF004',
                'name' => 'Midnight',
                'breed' => 'Holstein',
                'date_of_birth' => '2021-02-18',
                'gender' => 'female',
                'status' => 'active',
                'reproductive_status' => 'heifer',
                'origin' => 'farm_bred',
                'purchase_date' => null,
                'purchase_price' => null,
                'purchase_from' => null,
                'color' => 'Black and White',
                'weight_at_birth' => 33.5,
                'current_weight' => 320.0,
                'dam_id' => 'KSF001',
                'sire_id' => 'BULL001',
                'notes' => 'Growing well, daughter of Bella',
                'created_by' => $admin->id,
            ],
            [
                'tag_id' => 'KSF005',
                'name' => 'Ferdinand',
                'breed' => 'Holstein',
                'date_of_birth' => '2020-11-05',
                'gender' => 'male',
                'status' => 'active',
                'reproductive_status' => 'bull',
                'origin' => 'purchased',
                'purchase_date' => '2021-06-15',
                'purchase_price' => 95000,
                'purchase_from' => 'Elite Genetics Farm',
                'color' => 'Black and White',
                'weight_at_birth' => 40.0,
                'current_weight' => 750.5,
                'dam_id' => null,
                'sire_id' => null,
                'notes' => 'Breeding bull with excellent genetics',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($cows as $cow) {
            Cow::create($cow);
        }
    }
}
