<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeedingRecord;
use App\Models\Cow;
use App\Models\Feed;
use App\Models\User;
use Carbon\Carbon;

class FeedingRecordsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cows = Cow::all();
        $feeds = Feed::all();
        $users = User::whereIn('role', ['farm_manager', 'admin'])->get();
        
        if ($cows->isEmpty() || $feeds->isEmpty() || $users->isEmpty()) {
            $this->command->info('No cows, feeds, or users found for feeding records.');
            return;
        }
        
        $farmManager = $users->where('role', 'farm_manager')->first() ?? $users->first();
        
        // Create feeding records for the past 30 days
        for ($day = 0; $day < 30; $day++) {
            $date = Carbon::now()->subDays($day);
            
            // Morning feeding (around 7 AM)
            $morningTime = $date->copy()->setHour(7)->setMinute(rand(0, 59));
            
            // Evening feeding (around 5 PM)
            $eveningTime = $date->copy()->setHour(17)->setMinute(rand(0, 59));
            
            foreach ($cows as $cow) {
                // Skip some days randomly to make data more realistic
                if (rand(1, 10) > 8) {
                    continue;
                }
                
                // Morning feeding
                $this->createFeedingRecord($cow, $feeds->random(), $farmManager, $morningTime, 'morning');
                
                // Evening feeding
                $this->createFeedingRecord($cow, $feeds->random(), $farmManager, $eveningTime, 'evening');
            }
        }
    }
    
    /**
     * Create a feeding record
     */
    private function createFeedingRecord($cow, $feed, $user, $feedingTime, $feedingSession)
    {
        // Determine quantity based on cow's age, weight, etc.
        $baseQuantity = 0;
        
        if ($cow->reproductive_status === 'lactating') {
            $baseQuantity = rand(8, 12); // Lactating cows need more feed
        } elseif ($cow->reproductive_status === 'pregnant') {
            $baseQuantity = rand(6, 10); // Pregnant cows need more feed
        } elseif ($cow->reproductive_status === 'heifer') {
            $baseQuantity = rand(4, 6); // Heifers need moderate feed
        } else {
            $baseQuantity = rand(5, 8); // Other cows get standard feed
        }
        
        // Adjust quantity based on feed type
        $quantity = $baseQuantity;
        if ($feed->type === 'concentrate') {
            $quantity = $baseQuantity * 0.3; // Concentrates are given in smaller quantities
        } elseif ($feed->type === 'supplement') {
            $quantity = $baseQuantity * 0.1; // Supplements are given in even smaller quantities
        }
        
        // Round to 1 decimal place
        $quantity = round($quantity, 1);
        
        // Create notes
        $notes = "{$feedingSession} feeding of {$feed->name} for cow {$cow->tag_id}. ";
        
        if ($cow->reproductive_status === 'lactating') {
            $notes .= "Increased ration for milk production. ";
        } elseif ($cow->reproductive_status === 'pregnant') {
            $notes .= "Adjusted ration for pregnancy needs. ";
        }
        
        if (rand(1, 10) > 8) {
            $notes .= "Cow showed " . ['good', 'excellent', 'moderate', 'poor'][rand(0, 3)] . " appetite. ";
        }
        
                FeedingRecord::create([
                    'cow_id' => $cow->id,
                    'feed_id' => $feed->id,
                    'user_id' => $user->id,
                    'feeding_date' => $feedingTime->format('Y-m-d'),
                    'feeding_time' => $feedingSession,
                    'quantity' => $quantity,
                    'was_consumed' => rand(1, 100) <= 95, // 95% chance it was consumed
                    'notes' => $notes,
                ]);
    }
}
