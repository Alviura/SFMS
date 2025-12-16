<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MilkRecord;
use App\Models\Cow;
use App\Models\User;
use App\Models\Employee;
use Carbon\Carbon;

class MilkRecordsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $milker = Employee::where('job_title', 'Milker')->first();
        $cows = Cow::where('gender', 'female')
                  ->whereIn('reproductive_status', ['lactating', 'pregnant'])
                  ->get();
        
        // Create milk records for the past 7 days
        for ($day = 6; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day)->format('Y-m-d');
            
            // Morning milking (around 5:00 AM)
            $morningTime = Carbon::parse($date . ' 05:00:00');
            foreach ($cows as $cow) {
                // Randomize milk quantity based on cow's reproductive status
                if ($cow->reproductive_status == 'lactating') {
                    $quantity = mt_rand(80, 120) / 10; // 8.0 to 12.0 liters
                } else { // pregnant
                    $quantity = mt_rand(50, 90) / 10; // 5.0 to 9.0 liters
                }
                
                MilkRecord::create([
                    'cow_id' => $cow->id,
                    'user_id' => $admin->id,
                    'record_date' => $date,
                    'record_time' => $morningTime->format('H:i:s'),
                    'session' => 'morning',
                    'quantity' => $quantity,
                    'fat_percentage' => mt_rand(35, 45) / 10, // 3.5% to 4.5%
                    'protein_percentage' => mt_rand(30, 35) / 10, // 3.0% to 3.5%
                    'temperature' => mt_rand(350, 370) / 10, // 35.0 to 37.0 degrees Celsius
                    'milker_name' => $milker->name,
                    'notes' => null,
                ]);
            }
            
            // Afternoon milking (around 1:00 PM)
            $afternoonTime = Carbon::parse($date . ' 13:00:00');
            foreach ($cows as $cow) {
                // Afternoon yield is typically slightly lower
                if ($cow->reproductive_status == 'lactating') {
                    $quantity = mt_rand(70, 110) / 10; // 7.0 to 11.0 liters
                } else { // pregnant
                    $quantity = mt_rand(40, 80) / 10; // 4.0 to 8.0 liters
                }
                
                MilkRecord::create([
                    'cow_id' => $cow->id,
                    'user_id' => $admin->id,
                    'record_date' => $date,
                    'record_time' => $afternoonTime->format('H:i:s'),
                    'session' => 'afternoon',
                    'quantity' => $quantity,
                    'fat_percentage' => mt_rand(35, 45) / 10, // 3.5% to 4.5%
                    'protein_percentage' => mt_rand(30, 35) / 10, // 3.0% to 3.5%
                    'temperature' => mt_rand(350, 370) / 10, // 35.0 to 37.0 degrees Celsius
                    'milker_name' => $milker->name,
                    'notes' => null,
                ]);
            }
            
            // Evening milking (around 7:00 PM)
            $eveningTime = Carbon::parse($date . ' 19:00:00');
            foreach ($cows as $cow) {
                // Evening yield varies
                if ($cow->reproductive_status == 'lactating') {
                    $quantity = mt_rand(75, 115) / 10; // 7.5 to 11.5 liters
                } else { // pregnant
                    $quantity = mt_rand(45, 85) / 10; // 4.5 to 8.5 liters
                }
                
                MilkRecord::create([
                    'cow_id' => $cow->id,
                    'user_id' => $admin->id,
                    'record_date' => $date,
                    'record_time' => $eveningTime->format('H:i:s'),
                    'session' => 'evening',
                    'quantity' => $quantity,
                    'fat_percentage' => mt_rand(35, 45) / 10, // 3.5% to 4.5%
                    'protein_percentage' => mt_rand(30, 35) / 10, // 3.0% to 3.5%
                    'temperature' => mt_rand(350, 370) / 10, // 35.0 to 37.0 degrees Celsius
                    'milker_name' => $milker->name,
                    'notes' => null,
                ]);
            }
        }
    }
}
