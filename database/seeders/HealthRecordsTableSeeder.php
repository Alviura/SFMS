<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HealthRecord;
use App\Models\Cow;
use App\Models\User;
use App\Models\Employee;
use Carbon\Carbon;

class HealthRecordsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $vet = User::where('role', 'veterinarian')->first();
        $vetEmployee = Employee::where('job_title', 'Veterinarian')->first();
        $cows = Cow::all();
        
        // Common health issues for dairy cows
        $healthIssues = [
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Mastitis',
                'treatment' => 'Antibiotics and frequent milking',
                'medication' => 'Ceftiofur 2ml injection',
                'cost' => 2500.00,
                'notes' => 'Mild case of mastitis in right front quarter. Milk to be discarded for 5 days.'
            ],
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Lameness',
                'treatment' => 'Hoof trimming and anti-inflammatory',
                'medication' => 'Flunixin meglumine 10ml',
                'cost' => 1800.00,
                'notes' => 'Hoof overgrowth causing discomfort. Trimmed and treated.'
            ],
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Milk Fever',
                'treatment' => 'Calcium infusion',
                'medication' => 'Calcium borogluconate 500ml IV',
                'cost' => 3200.00,
                'notes' => 'Post-calving hypocalcemia. Cow responded well to treatment.'
            ],
            [
                'record_type' => 'Deworming',
                'diagnosis' => null,
                'treatment' => 'Routine deworming',
                'medication' => 'Albendazole 25ml oral',
                'cost' => 800.00,
                'notes' => 'Routine deworming as per schedule.'
            ],
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Diarrhea',
                'treatment' => 'Fluid therapy and probiotics',
                'medication' => 'Electrolyte solution 2L and probiotic paste',
                'cost' => 1500.00,
                'notes' => 'Mild diarrhea possibly due to feed change. Monitoring closely.'
            ],
            [
                'record_type' => 'Routine Check',
                'diagnosis' => null,
                'treatment' => null,
                'medication' => null,
                'cost' => 500.00,
                'notes' => 'Routine health check. All parameters normal.'
            ],
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Retained Placenta',
                'treatment' => 'Manual removal and antibiotics',
                'medication' => 'Oxytetracycline 20ml injection',
                'cost' => 2800.00,
                'notes' => 'Placenta retained for 24 hours post-calving. Manually removed and antibiotics administered.'
            ],
            [
                'record_type' => 'Treatment',
                'diagnosis' => 'Ketosis',
                'treatment' => 'Propylene glycol and B vitamins',
                'medication' => 'Propylene glycol 300ml oral and B-complex injection',
                'cost' => 1900.00,
                'notes' => 'Early lactation ketosis. Adjusting feed ration and providing supplements.'
            ]
        ];
        
        // Create health records
        // Some cows will have multiple records, some will have none (healthy)
        $cowsWithHealthIssues = $cows->random(ceil($cows->count() * 0.7)); // 70% of cows have health issues
        
        foreach ($cowsWithHealthIssues as $cow) {
            // Each cow with health issues gets 1-3 random health records
            $numRecords = rand(1, 3);
            
            for ($i = 0; $i < $numRecords; $i++) {
                // Random health issue
                $issue = $healthIssues[array_rand($healthIssues)];
                
                // Random date in the past 6 months
                $recordDate = Carbon::now()->subDays(rand(1, 180));
                
                // Determine if follow-up is needed (30% chance)
                $needsFollowUp = (rand(1, 100) <= 30);
                $followUpDate = $needsFollowUp ? $recordDate->copy()->addDays(rand(7, 14)) : null;
                
                // Determine status based on dates
                $status = 'completed'; // Default
                
                if ($needsFollowUp) {
                    if ($followUpDate->isFuture()) {
                        // Follow-up is in the future
                        $status = rand(0, 1) ? 'pending' : 'in_progress';
                    } else {
                        // Follow-up date has passed
                        $status = rand(0, 1) ? 'completed' : 'resolved';
                    }
                } else {
                    // No follow-up needed
                    $status = rand(0, 1) ? 'completed' : 'resolved';
                }
                
                HealthRecord::create([
                    'cow_id' => $cow->id,
                    'user_id' => $vet ? $vet->id : $admin->id,
                    'record_type' => $issue['record_type'],
                    'diagnosis' => $issue['diagnosis'],
                    'treatment' => $issue['treatment'],
                    'medication' => $issue['medication'],
                    'cost' => $issue['cost'] * (rand(80, 120) / 100), // Vary cost slightly
                    'vet_name' => $vetEmployee ? $vetEmployee->first_name . ' ' . $vetEmployee->last_name : 'External Vet',
                    'record_date' => $recordDate->format('Y-m-d'),
                    'follow_up_date' => $followUpDate ? $followUpDate->format('Y-m-d') : null,
                    'status' => $status,
                    'notes' => $issue['notes'],
                ]);
            }
        }
    }
}
