<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feed;
use App\Models\User;

class FeedsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        // Create sample feeds
        $feeds = [
            [
                'name' => 'Dairy Meal',
                'type' => 'concentrate',
                'description' => 'High protein dairy concentrate for lactating cows',
                'unit' => 'kg',
                'cost_per_unit' => 45.00,
                'current_quantity' => 2500.00,
                'minimum_quantity' => 500.00,
                'storage_location' => 'Feed Store A',
                'supplier' => 'KFA Feeds Ltd',
                'nutritional_value' => json_encode([
                    'protein' => 16.5,
                    'fat' => 3.2,
                    'fiber' => 12.0,
                    'calcium' => 0.8,
                    'phosphorus' => 0.6
                ]),
                'notes' => 'Feed at 2kg per cow per milking session',
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Napier Grass',
                'type' => 'forage',
                'description' => 'Fresh cut napier grass from farm fields',
                'unit' => 'kg',
                'cost_per_unit' => 5.00,
                'current_quantity' => 8000.00,
                'minimum_quantity' => 1000.00,
                'storage_location' => 'Field Storage Area',
                'supplier' => 'Farm Grown',
                'nutritional_value' => json_encode([
                    'protein' => 7.5,
                    'fat' => 1.8,
                    'fiber' => 30.5,
                    'calcium' => 0.3,
                    'phosphorus' => 0.2
                ]),
                'notes' => 'Feed as main forage source, 15-20kg per cow per day',
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Maize Silage',
                'type' => 'silage',
                'description' => 'Fermented whole maize plant silage',
                'unit' => 'kg',
                'cost_per_unit' => 8.50,
                'current_quantity' => 12000.00,
                'minimum_quantity' => 2000.00,
                'storage_location' => 'Silage Pit 1',
                'supplier' => 'Farm Grown',
                'nutritional_value' => json_encode([
                    'protein' => 8.0,
                    'fat' => 3.0,
                    'fiber' => 21.0,
                    'calcium' => 0.25,
                    'phosphorus' => 0.2
                ]),
                'notes' => 'Feed 10-15kg per cow per day, excellent energy source',
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Mineral Supplement',
                'type' => 'supplement',
                'description' => 'Balanced mineral mix for dairy cattle',
                'unit' => 'kg',
                'cost_per_unit' => 120.00,
                'current_quantity' => 500.00,
                'minimum_quantity' => 100.00,
                'storage_location' => 'Feed Store B',
                'supplier' => 'Mineral Masters Ltd',
                'nutritional_value' => json_encode([
                    'calcium' => 18.0,
                    'phosphorus' => 10.0,
                    'magnesium' => 3.5,
                    'sodium' => 8.0,
                    'copper' => 0.15,
                    'zinc' => 0.3,
                    'selenium' => 0.003
                ]),
                'notes' => 'Feed 100g per cow per day, essential for health and reproduction',
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Hay - Rhodes Grass',
                'type' => 'hay',
                'description' => 'Dry Rhodes grass hay bales',
                'unit' => 'kg',
                'cost_per_unit' => 15.00,
                'current_quantity' => 3500.00,
                'minimum_quantity' => 500.00,
                'storage_location' => 'Hay Barn',
                'supplier' => 'Greenfields Farm',
                'nutritional_value' => json_encode([
                    'protein' => 8.5,
                    'fat' => 2.0,
                    'fiber' => 28.0,
                    'calcium' => 0.4,
                    'phosphorus' => 0.2
                ]),
                'notes' => 'Good quality hay for dry cows and supplemental feeding',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($feeds as $feed) {
            Feed::create($feed);
        }
    }
}
