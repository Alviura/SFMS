<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Calving;
use App\Models\Cow;
use App\Models\Insemination;
use App\Models\User;
use Carbon\Carbon;

class CalvingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $vet = User::where('role', 'veterinarian')->first();
        $farmManager = User::where('role', 'farm_manager')->first();
        
        // Get inseminations - for demo purposes, we'll use all inseminations
        $inseminations = Insemination::all();
        
        // Calving ease options
        $calvingEaseOptions = ['easy', 'moderate', 'difficult', 'assisted', 'cesarean'];
        
        // Probability weights for calving ease (more likely to be easy/moderate)
        $easeWeights = [70, 20, 5, 3, 2]; // Percentages
        
        // If no inseminations exist, create some dummy calving records
        if ($inseminations->isEmpty()) {
            // Get female cows
            $femaleCows = Cow::where('gender', 'female')
                ->where('reproductive_status', '!=', 'calf')
                ->get();
            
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
                            'reproductive_status' => 'calf',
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
            
            return; // Exit after creating dummy records
        }
        
        // Process actual inseminations
        $successfulInseminations = $inseminations->where('status', 'successful');
        
        // Calving ease options
        $calvingEaseOptions = ['easy', 'moderate', 'difficult', 'assisted', 'cesarean'];
        
        // Probability weights for calving ease (more likely to be easy/moderate)
        $easeWeights = [70, 20, 5, 3, 2]; // Percentages
        
        // Create calving records for successful inseminations
        foreach ($successfulInseminations as $insemination) {
            // Get the dam (mother cow)
            $dam = $insemination->cow;
            
            // Skip if dam doesn't exist (shouldn't happen, but just in case)
            if (!$dam) {
                continue;
            }
            
            // Calculate calving date (approximately 280 days after insemination, with some variation)
            $calvingDate = Carbon::parse($insemination->insemination_date)->addDays(rand(275, 285));
            
            // Skip if calving date is in the future
            if ($calvingDate->isFuture()) {
                continue;
            }
            
            // Determine calving ease based on weighted probabilities
            $random = rand(1, 100);
            $cumulativeWeight = 0;
            $calvingEase = 'easy'; // Default
            
            for ($i = 0; $i < count($easeWeights); $i++) {
                $cumulativeWeight += $easeWeights[$i];
                if ($random <= $cumulativeWeight) {
                    $calvingEase = $calvingEaseOptions[$i];
                    break;
                }
            }
            
            // Determine calf gender (roughly 50/50)
            $calfGender = rand(0, 1) ? 'male' : 'female';
            
            // Determine calf weight based on breed and gender
            // Males typically heavier than females
            $baseWeight = $calfGender === 'male' ? 40 : 35;
            
            // Adjust weight based on breed
            switch ($dam->breed) {
                case 'Holstein':
                    $baseWeight += 5;
                    break;
                case 'Jersey':
                    $baseWeight -= 5;
                    break;
                case 'Ayrshire':
                    $baseWeight += 2;
                    break;
                case 'Guernsey':
                    $baseWeight -= 2;
                    break;
                // Add other breeds as needed
            }
            
            // Add some random variation
            $calfWeight = $baseWeight + (rand(-5, 5) / 2); // +/- 2.5 kg
            
            // Determine if calf is alive (higher chance of mortality with difficult calvings)
            $isAlive = true;
            if ($calvingEase === 'difficult' || $calvingEase === 'assisted' || $calvingEase === 'cesarean') {
                $isAlive = rand(1, 100) <= 85; // 85% survival rate for difficult calvings
            } else {
                $isAlive = rand(1, 100) <= 98; // 98% survival rate for easy/moderate calvings
            }
            
            // Determine if retained placenta (higher chance with difficult calvings)
            $isRetainedPlacenta = false;
            if ($calvingEase === 'difficult' || $calvingEase === 'assisted' || $calvingEase === 'cesarean') {
                $isRetainedPlacenta = rand(1, 100) <= 30; // 30% chance for difficult calvings
            } else {
                $isRetainedPlacenta = rand(1, 100) <= 5; // 5% chance for easy/moderate calvings
            }
            
            // Generate calf tag ID for female calves that survived (to be added to the herd)
            $calfTagId = null;
            if ($isAlive && $calfGender === 'female') {
                // Format: KSF + 3-digit number
                $calfTagId = 'KSF' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                
                // Ensure tag ID is unique
                while (Cow::where('tag_id', $calfTagId)->exists()) {
                    $calfTagId = 'KSF' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
                }
            }
            
            // Generate notes based on calving conditions
            $notes = "Calving occurred on " . $calvingDate->format('Y-m-d') . ". ";
            
            if ($calvingEase === 'easy') {
                $notes .= "Normal calving without assistance. ";
            } elseif ($calvingEase === 'moderate') {
                $notes .= "Some minor assistance required. ";
            } elseif ($calvingEase === 'difficult') {
                $notes .= "Difficult calving requiring significant assistance. ";
            } elseif ($calvingEase === 'assisted') {
                $notes .= "Required veterinary assistance. ";
            } else {
                $notes .= "Cesarean section performed by veterinarian. ";
            }
            
            if (!$isAlive) {
                $notes .= "Unfortunately, the calf did not survive. ";
            }
            
            if ($isRetainedPlacenta) {
                $notes .= "Dam experienced retained placenta and was treated accordingly. ";
            }
            
            if ($isAlive && $calfGender === 'female') {
                $notes .= "Female calf added to the herd with tag ID: $calfTagId. ";
            } elseif ($isAlive && $calfGender === 'male') {
                $notes .= "Male calf will be raised for " . (rand(0, 1) ? "beef production." : "sale.");
            }
            
            // Create the calving record
            $calving = Calving::create([
                'dam_id' => $dam->id,
                'insemination_id' => $insemination->id,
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
                    'name' => 'Calf of ' . $dam->name,
                    'breed' => $dam->breed, // Same breed as mother
                    'gender' => 'female',
                    'date_of_birth' => $calvingDate->format('Y-m-d'),
                    'origin' => 'born',
                    'reproductive_status' => 'calf',
                    'status' => 'active',
                    'dam_id' => $dam->id,
                    'sire_id' => $insemination->bull_id,
                    'purchase_price' => 0, // Born on farm
                    'current_weight' => $calfWeight,
                    'notes' => "Born on " . $calvingDate->format('Y-m-d') . ". Dam: " . $dam->name . " (ID: " . $dam->tag_id . "). Sire: " . $insemination->bull_name . " (ID: " . $insemination->bull_id . ").",
                ]);
            }
        }
    }
}
