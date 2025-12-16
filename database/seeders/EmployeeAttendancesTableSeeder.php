<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmployeeAttendance;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;

class EmployeeAttendancesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();
        
        if ($employees->isEmpty()) {
            $this->command->info('No employees found for attendance records.');
            return;
        }
        
        // Create attendance records for the past 30 days
        for ($day = 0; $day < 30; $day++) {
            $date = Carbon::now()->subDays($day);
            
            // Skip weekends (Saturday and Sunday)
            if ($date->isWeekend()) {
                continue;
            }
            
            foreach ($employees as $employee) {
                // Randomly determine if employee was absent or on leave (10% chance)
                $isAbsent = rand(1, 100) <= 10;
                
                if ($isAbsent) {
                    // Employee was absent or on leave
                    $status = rand(0, 1) == 0 ? 'absent' : 'leave';
                    $leaveType = ['sick', 'casual', 'annual'][rand(0, 2)];
                    $clockIn = null;
                    $clockOut = null;
                    $notes = "Employee was " . ($status == 'absent' ? 'absent' : 'on ' . $leaveType . ' leave') . ".";
                } else {
                    // Employee was present
                    // Clock in between 7:30 AM and 8:30 AM
                    $clockIn = $date->copy()->setHour(7)->setMinute(30)->addMinutes(rand(0, 60));
                    
                    // Clock out between 4:30 PM and 5:30 PM
                    $clockOut = $date->copy()->setHour(16)->setMinute(30)->addMinutes(rand(0, 60));
                    
                    // Randomly determine if employee was late (15% chance)
                    $isLate = rand(1, 100) <= 15;
                    
                    if ($isLate) {
                        // Add 15-60 minutes to clock in time
                        $clockIn->addMinutes(rand(15, 60));
                        $status = 'late';
                        $notes = "Employee arrived late by " . $clockIn->diffInMinutes($date->copy()->setHour(8)->setMinute(0)) . " minutes.";
                    } else {
                        $status = 'present';
                        $notes = "Regular attendance.";
                        
                        // Randomly add some notes (20% chance)
                        if (rand(1, 100) <= 20) {
                            $notes = ["Employee was very productive today.", 
                                     "Employee completed all assigned tasks.", 
                                     "Employee helped others with their tasks.", 
                                     "Employee attended a training session in the afternoon.",
                                     "Employee had a meeting with the manager."][rand(0, 4)];
                        }
                    }
                }
                
                // Calculate hours worked if present
                $hoursWorked = null;
                if ($clockIn && $clockOut) {
                    $hoursWorked = $clockIn->diffInMinutes($clockOut) / 60;
                    $hoursWorked = round($hoursWorked, 2);
                }
                
                // Get admin user for recording attendance
                $admin = User::where('role', 'admin')->first() ?? User::first();
                
                EmployeeAttendance::create([
                    'employee_id' => $employee->id,
                    'user_id' => $admin->id,
                    'attendance_date' => $date->format('Y-m-d'),
                    'status' => $status,
                    'check_in_time' => $clockIn ? $clockIn->format('H:i:s') : null,
                    'check_out_time' => $clockOut ? $clockOut->format('H:i:s') : null,
                    'hours_worked' => $hoursWorked,
                    'overtime_hours' => $hoursWorked && $hoursWorked > 8 ? $hoursWorked - 8 : null,
                    'leave_type' => $status === 'absent' ? ['sick', 'casual', 'annual'][rand(0, 2)] : null,
                    'notes' => $notes,
                ]);
            }
        }
    }
}
