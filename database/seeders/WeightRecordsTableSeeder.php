<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WeightRecord;
use App\Models\Cow;
use App\Models\User;
use Carbon\Carbon;

class WeightRecordsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $cows = Cow::all();
        
        // Create monthly weight records for the past 6 months
        foreach ($cows as $cow) {
            // Initial weight based on current weight in cows table
            $currentWeight = $cow->current_weight;
            
            // Create a weight record for each month (going back 6 months)
            for ($month = 5; $month >= 0; $month--) {
                $recordDate = Carbon::now()->subMonths($month);
                
                // Adjust weight slightly for each month (random growth pattern)
                // Younger cows grow faster
                if (Carbon::parse($cow->date_of_birth)->diffInYears(Carbon::now()) < 2) {
                    // Younger cows - faster growth
                    $weightChange = mt_rand(10, 25);
                } else {
                    // Older cows - slower growth
                    $weightChange = mt_rand(-5, 15);
                }
                
                // Calculate the weight for this month
                // For past months, subtract the accumulated growth to get the previous weight
                $monthWeight = $currentWeight - ($weightChange * $month / 2);
                
                WeightRecord::create([
                    'cow_id' => $cow->id,
                    'user_id' => $admin->id, // Changed from recorded_by to user_id
                    'record_date' => $recordDate->format('Y-m-d'),
                    'weight' => round($monthWeight, 1),
                    'notes' => 'Regular monthly weight check. Cow appears healthy.',
                ]);
            }
        }
    }
}
