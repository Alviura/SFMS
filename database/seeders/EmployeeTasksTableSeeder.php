<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmployeeTask;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;

class EmployeeTasksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();
        $users = User::whereIn('role', ['farm_manager', 'admin'])->get();
        
        if ($employees->isEmpty() || $users->isEmpty()) {
            $this->command->info('No employees or users found for task records.');
            return;
        }
        
        $farmManager = $users->where('role', 'farm_manager')->first() ?? $users->first();
        
        // Task categories
        $taskCategories = [
            'milking' => [
                'Morning milking session',
                'Evening milking session',
                'Clean milking equipment',
                'Maintain milking records',
                'Check milk quality'
            ],
            'feeding' => [
                'Prepare feed for cows',
                'Distribute feed to all animals',
                'Check water availability',
                'Clean feeding troughs',
                'Inventory feed supplies'
            ],
            'health' => [
                'Administer vaccinations',
                'Check animals for signs of illness',
                'Assist veterinarian with treatments',
                'Isolate sick animals',
                'Maintain health records'
            ],
            'maintenance' => [
                'Clean cow sheds',
                'Repair fencing',
                'Maintain farm equipment',
                'Clean water troughs',
                'General farm cleaning'
            ],
            'field' => [
                'Plant new crops',
                'Apply fertilizer',
                'Harvest crops',
                'Weed control',
                'Irrigation management'
            ],
            'administrative' => [
                'Update farm records',
                'Order supplies',
                'Prepare reports',
                'Staff training',
                'Inventory management'
            ]
        ];
        
        // Priority levels
        $priorities = ['low', 'medium', 'high', 'urgent'];
        
        // Status options
        $statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
        
        // Create tasks for the past 30 days
        for ($day = 0; $day < 30; $day++) {
            $date = Carbon::now()->subDays($day);
            
            // Create 3-5 tasks per day
            $numTasks = rand(3, 5);
            
            for ($i = 0; $i < $numTasks; $i++) {
                // Select random category and task
                $category = array_rand($taskCategories);
                $taskDescription = $taskCategories[$category][array_rand($taskCategories[$category])];
                
                // Select random employee
                $employee = $employees->random();
                
                // Determine due date (1-7 days from assigned date)
                $dueDate = $date->copy()->addDays(rand(1, 7));
                
                // Determine priority
                $priority = $priorities[array_rand($priorities)];
                
                // Determine status based on due date
                if ($dueDate->isPast()) {
                    // Task is in the past, so it's either completed or cancelled
                    $status = rand(0, 100) <= 85 ? 'completed' : 'cancelled';
                    $completedDate = $dueDate->copy()->subDays(rand(0, 2));
                } else {
                    // Task is in the future or today
                    if (rand(0, 100) <= 30) {
                        $status = 'pending';
                        $completedDate = null;
                    } else {
                        $status = 'in_progress';
                        $completedDate = null;
                    }
                }
                
                // Generate notes
                $notes = "Task assigned by " . $farmManager->name . ". ";
                
                if ($status === 'completed') {
                    $notes .= "Task completed on " . $completedDate->format('Y-m-d') . ". ";
                    
                    // Add random completion notes
                    $completionNotes = [
                        "Task completed successfully.",
                        "Task completed with minor issues.",
                        "Task took longer than expected but was completed.",
                        "Employee did an excellent job.",
                        "Task was completed ahead of schedule."
                    ];
                    
                    $notes .= $completionNotes[array_rand($completionNotes)];
                } elseif ($status === 'cancelled') {
                    $cancellationReasons = [
                        "Task no longer needed.",
                        "Task postponed due to weather conditions.",
                        "Task reassigned to another employee.",
                        "Equipment needed for task was unavailable.",
                        "Task priority changed."
                    ];
                    
                    $notes .= "Task cancelled: " . $cancellationReasons[array_rand($cancellationReasons)];
                } elseif ($status === 'in_progress') {
                    $progressNotes = [
                        "Task is progressing as expected.",
                        "Task is slightly behind schedule.",
                        "Employee has reported some challenges.",
                        "Task is ahead of schedule.",
                        "Additional resources may be needed to complete this task."
                    ];
                    
                    $notes .= $progressNotes[array_rand($progressNotes)];
                }
                
                EmployeeTask::create([
                    'employee_id' => $employee->id,
                    'user_id' => $farmManager->id,
                    'title' => $taskDescription,
                    'description' => "Perform {$taskDescription} in the {$category} area of the farm.",
                    'priority' => $priority,
                    'status' => $status,
                    'start_date' => $date->format('Y-m-d'),
                    'due_date' => $dueDate->format('Y-m-d'),
                    'completed_date' => $completedDate ? $completedDate->format('Y-m-d') : null,
                    'completion_notes' => $status === 'completed' ? "Task completed successfully on " . ($completedDate ? $completedDate->format('Y-m-d') : 'N/A') : null,
                    'notes' => $notes,
                ]);
            }
        }
    }
}
