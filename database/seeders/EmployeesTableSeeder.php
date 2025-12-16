<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\User;

class EmployeesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        // Create sample employees
        $employees = [
            [
                'employee_id' => 'EMP001',
                'first_name' => 'John',
                'last_name' => 'Kamau',
                'date_of_birth' => '1985-05-15',
                'national_id' => '22334455',
                'phone' => '0712345678',
                'email' => 'john.kamau@example.com',
                'address' => 'P.O. Box 123, Nakuru',
                'emergency_contact_name' => 'Mary Kamau',
                'emergency_contact_phone' => '0723456789',
                'job_title' => 'Farm Manager',
                'employment_type' => 'full_time',
                'date_of_joining' => '2020-01-15',
                'contract_end_date' => null,
                'is_active' => true,
                'salary' => 45000.00,
                'salary_type' => 'fixed',
                'payment_schedule' => 'monthly',
                'bank_name' => 'Equity Bank',
                'bank_account' => '0123456789',
                'notes' => 'Experienced farm manager with 10 years in dairy farming',
                'created_by' => $admin->id,
            ],
            [
                'employee_id' => 'EMP002',
                'first_name' => 'Grace',
                'last_name' => 'Wanjiku',
                'date_of_birth' => '1990-08-22',
                'national_id' => '33445566',
                'phone' => '0723456789',
                'email' => 'grace.wanjiku@example.com',
                'address' => 'P.O. Box 456, Nakuru',
                'emergency_contact_name' => 'Peter Wanjiku',
                'emergency_contact_phone' => '0734567890',
                'job_title' => 'Veterinarian',
                'employment_type' => 'full_time',
                'date_of_joining' => '2021-03-10',
                'contract_end_date' => null,
                'is_active' => true,
                'salary' => 60000.00,
                'salary_type' => 'fixed',
                'payment_schedule' => 'monthly',
                'bank_name' => 'KCB Bank',
                'bank_account' => '9876543210',
                'notes' => 'Qualified veterinarian with specialization in dairy cattle',
                'created_by' => $admin->id,
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'David',
                'last_name' => 'Mwangi',
                'date_of_birth' => '1988-11-10',
                'national_id' => '44556677',
                'phone' => '0734567890',
                'email' => 'david.mwangi@example.com',
                'address' => 'P.O. Box 789, Nakuru',
                'emergency_contact_name' => 'Sarah Mwangi',
                'emergency_contact_phone' => '0745678901',
                'job_title' => 'Milker',
                'employment_type' => 'full_time',
                'date_of_joining' => '2020-06-15',
                'contract_end_date' => null,
                'is_active' => true,
                'salary' => 25000.00,
                'salary_type' => 'fixed',
                'payment_schedule' => 'monthly',
                'bank_name' => 'Cooperative Bank',
                'bank_account' => '5678901234',
                'notes' => 'Experienced milker with good animal handling skills',
                'created_by' => $admin->id,
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Jane',
                'last_name' => 'Njeri',
                'date_of_birth' => '1992-04-18',
                'national_id' => '55667788',
                'phone' => '0745678901',
                'email' => 'jane.njeri@example.com',
                'address' => 'P.O. Box 101, Nakuru',
                'emergency_contact_name' => 'James Njeri',
                'emergency_contact_phone' => '0756789012',
                'job_title' => 'Accountant',
                'employment_type' => 'full_time',
                'date_of_joining' => '2021-01-05',
                'contract_end_date' => null,
                'is_active' => true,
                'salary' => 50000.00,
                'salary_type' => 'fixed',
                'payment_schedule' => 'monthly',
                'bank_name' => 'Absa Bank',
                'bank_account' => '6789012345',
                'notes' => 'CPA qualified accountant with 5 years experience',
                'created_by' => $admin->id,
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Samuel',
                'last_name' => 'Ochieng',
                'date_of_birth' => '1995-09-25',
                'national_id' => '66778899',
                'phone' => '0756789012',
                'email' => 'samuel.ochieng@example.com',
                'address' => 'P.O. Box 202, Nakuru',
                'emergency_contact_name' => 'Ruth Ochieng',
                'emergency_contact_phone' => '0767890123',
                'job_title' => 'Feeder',
                'employment_type' => 'full_time',
                'date_of_joining' => '2022-02-10',
                'contract_end_date' => null,
                'is_active' => true,
                'salary' => 22000.00,
                'salary_type' => 'fixed',
                'payment_schedule' => 'monthly',
                'bank_name' => 'Family Bank',
                'bank_account' => '7890123456',
                'notes' => 'Responsible for feed mixing and distribution',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
