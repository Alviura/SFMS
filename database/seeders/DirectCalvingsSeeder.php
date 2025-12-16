<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Calving;
use App\Models\Cow;
use App\Models\User;
use Carbon\Carbon;

class DirectCalvingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $vet = User::where('role', 'veterinarian')->first();
        $farmManager = User::where('role', 'farm_manager')->first();
        
        // Get female cows
        $femaleCows = Cow::where('gender', 'female')
            ->whereIn('reproductive_status', ['open', 'pregnant', 'lactating', 'dry'])
            ->get();
        
        if ($femaleCows->isEmpty()) {
            $this->command->info('No female cows found for calving records.');
            return;
        }
        
        // Calving ease options
        $calvingEaseOptions = ['easy', 'moderate', 'difficult', 'assisted', 'cesarean'];
        
        // Probability weights for calving ease (more likely to be easy/moderate)
        $easeWeights = [70, 20, 5, 3, 2]; // Percentages
        
        // Create dummy calving records
        foreach ($femaleCows as $cow) {
            // Create 1-2 calving records per cow
            $numCalvings = rand(1, 2);
            
            for ($i = 0; $i < $numCalvings; $i++) {
                // Calving date between 3 months and 2 years ago
                $calvingDate = Carbon::now()->subDays(rand(90, 730));
                
                // Determine calving ease based on weighted probabilities
                $random = rand(1, 100);
                $cumulativeWeight = 0;
                $calvingEase = 'easy'; // Default
                
                for ($j = 0; $j < count($easeWeights); $j++) {
                    $cumulativeWeight += $easeWeights[$j];
                    if ($random <= $cumulativeWeight) {
                        $calvingEase = $calvingEaseOptions[$j];
                        break;
                    }
                }
                
                // Determine calf gender (roughly 50/50)
                $calfGender = rand(0, 1) ? 'male' : 'female';
                
                // Determine calf weight
                $calfWeight = rand(30, 45);
                
                // Determine if calf is alive
                $isAlive = rand(1, 100) <= 95; // 95% survival rate
                
                // Determine if retained placenta
                $isRetainedPlacenta = rand(1, 100) <= 10; // 10% chance
                
                // Generate calf tag ID for female calves that survived
                $calfTagId = null;
                if ($isAlive && $calfGender === 'female') {
                    // Format: KSF + 3-digit number
                    $calfTagId = 'KSF' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                    
                    // Ensure tag ID is unique
                    while (Cow::where('tag_id', $calfTagId)->exists()) {
                        $calfTagId = 'KSF' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                    }
                }
                
                // Generate notes
                $notes = "Calving occurred on " . $calvingDate->format('Y-m-d') . ". ";
                
                if (!$isAlive) {
                    $notes .= "Unfortunately, the calf did not survive. ";
                }
                
                if ($isRetainedPlacenta) {
                    $notes .= "Dam experienced retained placenta and was treated accordingly. ";
                }
                
                // Create the calving record
                $calving = Calving::create([
                    'dam_id' => $cow->id,
                    'insemination_id' => null,
                    'user_id' => $vet ? $vet->id : ($farmManager ? $farmManager->id : $admin->id),
                    'calving_date' => $calvingDate->format('Y-m-d'),
                    'calving_ease' => $calvingEase,
                    'calf_gender' => $calfGender,
                    'calf_weight' => $calfWeight,
                    'calf_tag_id' => $calfTagId,
                    'is_alive' => $isAlive,
                    'is_retained_placenta' => $isRetainedPlacenta,
                    'notes' => $notes,
                ]);
                
                // If female calf survived, create a new cow record
                if ($isAlive && $calfGender === 'female' && $calfTagId) {
                    // Create a new cow record for the female calf
                    Cow::create([
                        'tag_id' => $calfTagId,
                        'name' => 'Calf of ' . $cow->name,
                        'breed' => $cow->breed, // Same breed as mother
                        'gender' => 'female',
                        'date_of_birth' => $calvingDate->format('Y-m-d'),
                        'origin' => 'born',
                        'reproductive_status' => 'heifer',
                        'status' => 'active',
                        'dam_id' => $cow->id,
                        'sire_id' => null,
                        'purchase_price' => 0, // Born on farm
                        'current_weight' => $calfWeight,
                        'notes' => "Born on " . $calvingDate->format('Y-m-d') . ". Dam: " . $cow->name . " (ID: " . $cow->tag_id . ").",
                    ]);
                }
            }
        }
    }
}
