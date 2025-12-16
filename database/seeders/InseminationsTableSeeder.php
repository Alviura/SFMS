<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Insemination;
use App\Models\Cow;
use App\Models\User;
use App\Models\Employee;
use Carbon\Carbon;

class InseminationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $vet = User::where('role', 'veterinarian')->first();
        $vetEmployee = Employee::where('job_title', 'Veterinarian')->first();
        
        // Get only female cows that are of breeding age (not calves)
        $cows = Cow::where('gender', 'female')
                  ->whereIn('reproductive_status', ['open', 'pregnant'])
                  ->get();
        
        // Bull information for artificial insemination
        $bulls = [
            [
                'bull_id' => 'BULL001',
                'bull_name' => 'Champion',
                'bull_breed' => 'Holstein',
                'cost' => 3500.00,
                'notes' => 'High milk production genetics, A2A2 milk protein.'
            ],
            [
                'bull_id' => 'BULL002',
                'bull_name' => 'King',
                'bull_breed' => 'Jersey',
                'cost' => 3200.00,
                'notes' => 'Excellent butterfat content, good for crossbreeding.'
            ],
            [
                'bull_id' => 'BULL003',
                'bull_name' => 'Hercules',
                'bull_breed' => 'Holstein',
                'cost' => 4000.00,
                'notes' => 'Superior conformation traits, high daughter pregnancy rate.'
            ],
            [
                'bull_id' => 'BULL004',
                'bull_name' => 'Duke',
                'bull_breed' => 'Ayrshire',
                'cost' => 3000.00,
                'notes' => 'Good for heat tolerance, moderate production.'
            ],
            [
                'bull_id' => 'BULL005',
                'bull_name' => 'Samson',
                'bull_breed' => 'Guernsey',
                'cost' => 3300.00,
                'notes' => 'A2 milk genetics, good components.'
            ],
        ];
        
        // Technician names
        $technicians = [
            'James Mwangi', 
            'Sarah Wanjiku', 
            'Peter Ochieng', 
            'Grace Muthoni', 
            'David Kipchoge'
        ];
        
        // Create insemination records
        foreach ($cows as $cow) {
            // Determine number of insemination attempts (1-3)
            $attempts = rand(1, 3);
            
            for ($i = 0; $i < $attempts; $i++) {
                // Random bull
                $bull = $bulls[array_rand($bulls)];
                
                // Random date in the past year, with more recent dates for later attempts
                $inseminationDate = Carbon::now()->subDays(rand(30 + ($i * 30), 365));
                
                // Heat date is typically 1-2 days before insemination
                $heatDate = $inseminationDate->copy()->subDays(rand(1, 2));
                
                // Expected pregnancy check date (21-30 days after insemination)
                $expectedPregnancyCheckDate = $inseminationDate->copy()->addDays(rand(21, 30));
                
                // Expected calving date (approximately 280 days after insemination)
                $expectedCalvingDate = $inseminationDate->copy()->addDays(280);
                
                // Determine status based on attempt number and randomness
                $status = 'pending';
                
                if ($i < $attempts - 1) {
                    // Previous attempts failed
                    $status = 'failed';
                } else {
                    // Last attempt - determine based on current date and success probability
                    if ($expectedPregnancyCheckDate->isPast()) {
                        // Pregnancy check date has passed, determine outcome
                        $status = rand(0, 100) < 70 ? 'successful' : 'failed'; // 70% success rate
                    } else {
                        // Still waiting for pregnancy check
                        $status = 'pending';
                    }
                }
                
                // If cow is currently pregnant, ensure at least one successful insemination
                if ($cow->reproductive_status == 'pregnant' && $i == $attempts - 1) {
                    $status = 'successful';
                }
                
                // Random technician
                $technician = $technicians[array_rand($technicians)];
                
                // Determine method (mostly artificial, occasionally natural)
                $method = rand(1, 10) <= 9 ? 'artificial' : 'natural';
                
                // For natural breeding, use farm bull instead of AI bull
                if ($method == 'natural') {
                    $bull = [
                        'bull_id' => 'KSF005', // Farm bull ID from CowsTableSeeder
                        'bull_name' => 'Ferdinand',
                        'bull_breed' => 'Holstein',
                        'cost' => 0.00, // No direct cost for natural breeding
                        'notes' => 'Natural breeding with farm bull.'
                    ];
                    $technician = null; // No technician for natural breeding
                }
                
                Insemination::create([
                    'cow_id' => $cow->id,
                    'user_id' => $vet ? $vet->id : $admin->id,
                    'bull_id' => $bull['bull_id'],
                    'bull_name' => $bull['bull_name'],
                    'bull_breed' => $bull['bull_breed'],
                    'method' => $method,
                    'technician_name' => $technician,
                    'cost' => $method == 'artificial' ? $bull['cost'] * (rand(90, 110) / 100) : 0, // Vary cost slightly for AI
                    'insemination_date' => $inseminationDate->format('Y-m-d'),
                    'heat_date' => $heatDate->format('Y-m-d'),
                    'expected_pregnancy_check_date' => $expectedPregnancyCheckDate->format('Y-m-d'),
                    'expected_calving_date' => $expectedCalvingDate->format('Y-m-d'),
                    'status' => $status,
                    'notes' => $bull['notes'] . ($status == 'failed' ? ' Insemination unsuccessful.' : ''),
                ]);
            }
        }
    }
}
