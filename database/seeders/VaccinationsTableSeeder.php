<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vaccination;
use App\Models\Cow;
use App\Models\User;
use App\Models\Employee;
use Carbon\Carbon;

class VaccinationsTableSeeder extends Seeder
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
        
        // Common vaccines for dairy cows
        $vaccines = [
            [
                'vaccine_name' => 'Foot and Mouth Disease Vaccine',
                'vaccine_type' => 'Viral',
                'cost' => 1200.00,
                'frequency_months' => 6, // Vaccination frequency in months
                'notes' => 'Standard FMD vaccination as per government regulations.'
            ],
            [
                'vaccine_name' => 'Blackleg Vaccine',
                'vaccine_type' => 'Bacterial',
                'cost' => 800.00,
                'frequency_months' => 12,
                'notes' => 'Annual blackleg vaccination for all cattle.'
            ],
            [
                'vaccine_name' => 'Brucellosis Vaccine (RB51)',
                'vaccine_type' => 'Bacterial',
                'cost' => 1500.00,
                'frequency_months' => null, // One-time vaccination
                'notes' => 'One-time vaccination for heifers between 4-12 months of age.'
            ],
            [
                'vaccine_name' => 'Bovine Viral Diarrhea (BVD)',
                'vaccine_type' => 'Viral',
                'cost' => 1800.00,
                'frequency_months' => 12,
                'notes' => 'Annual BVD vaccination for breeding stock.'
            ],
            [
                'vaccine_name' => 'Anthrax Vaccine',
                'vaccine_type' => 'Bacterial',
                'cost' => 1000.00,
                'frequency_months' => 12,
                'notes' => 'Annual anthrax vaccination for all cattle in endemic areas.'
            ],
            [
                'vaccine_name' => 'Lumpy Skin Disease Vaccine',
                'vaccine_type' => 'Viral',
                'cost' => 1300.00,
                'frequency_months' => 12,
                'notes' => 'Annual LSD vaccination before the rainy season.'
            ],
            [
                'vaccine_name' => 'East Coast Fever (ECF) Vaccine',
                'vaccine_type' => 'Parasitic',
                'cost' => 2500.00,
                'frequency_months' => null, // One-time vaccination
                'notes' => 'One-time ECF vaccination for calves. Includes antibiotic treatment.'
            ],
            [
                'vaccine_name' => 'Rift Valley Fever Vaccine',
                'vaccine_type' => 'Viral',
                'cost' => 1400.00,
                'frequency_months' => 12,
                'notes' => 'Annual RVF vaccination in high-risk areas.'
            ]
        ];
        
        // Batch numbers for vaccines
        $batchNumbers = [
            'FMD-2024-001', 'FMD-2024-002', 'BLG-2024-001', 'BRC-2024-001', 
            'BVD-2024-001', 'ANT-2024-001', 'LSD-2024-001', 'ECF-2024-001', 
            'RVF-2024-001', 'FMD-2023-005', 'BLG-2023-004', 'BVD-2023-003'
        ];
        
        // Create vaccination records
        foreach ($cows as $cow) {
            // Each cow gets 2-4 random vaccinations
            $numVaccinations = rand(2, 4);
            $selectedVaccines = array_rand($vaccines, $numVaccinations);
            
            if (!is_array($selectedVaccines)) {
                $selectedVaccines = [$selectedVaccines];
            }
            
            foreach ($selectedVaccines as $index) {
                $vaccine = $vaccines[$index];
                
                // Random date in the past year
                $vaccinationDate = Carbon::now()->subDays(rand(1, 365));
                
                // Calculate next vaccination date if applicable
                $nextVaccinationDate = null;
                if ($vaccine['frequency_months']) {
                    $nextVaccinationDate = $vaccinationDate->copy()->addMonths($vaccine['frequency_months']);
                }
                
                // Random batch number
                $batchNumber = $batchNumbers[array_rand($batchNumbers)];
                
                // Administered by (vet employee or external vet)
                $administeredBy = $vetEmployee 
                    ? $vetEmployee->first_name . ' ' . $vetEmployee->last_name 
                    : 'Dr. ' . ['James', 'Mary', 'John', 'Sarah', 'Robert'][rand(0, 4)] . ' ' . 
                      ['Kamau', 'Wanjiku', 'Ochieng', 'Muthoni', 'Kipchoge'][rand(0, 4)];
                
                Vaccination::create([
                    'cow_id' => $cow->id,
                    'user_id' => $vet ? $vet->id : $admin->id,
                    'vaccine_name' => $vaccine['vaccine_name'],
                    'vaccine_type' => $vaccine['vaccine_type'],
                    'batch_number' => $batchNumber,
                    'administered_by' => $administeredBy,
                    'cost' => $vaccine['cost'] * (rand(90, 110) / 100), // Vary cost slightly
                    'vaccination_date' => $vaccinationDate->format('Y-m-d'),
                    'next_vaccination_date' => $nextVaccinationDate ? $nextVaccinationDate->format('Y-m-d') : null,
                    'notes' => $vaccine['notes'],
                ]);
            }
        }
    }
}
