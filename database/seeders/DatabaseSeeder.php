<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersTableSeeder::class,
            EmployeesTableSeeder::class,
            CowsTableSeeder::class,
            FeedsTableSeeder::class,
            WeightRecordsTableSeeder::class,
            HealthRecordsTableSeeder::class,
            VaccinationsTableSeeder::class,
            InseminationsTableSeeder::class,
            CalvingsTableSeeder::class,
            DirectCalvingsSeeder::class,
            MilkRecordsTableSeeder::class,
            FeedingRecordsTableSeeder::class,
            EmployeeAttendancesTableSeeder::class,
            EmployeeTasksTableSeeder::class,
            PoultryAccountsSeeder::class, // Poultry-specific accounts for financial integration
        ]);
    }
}
