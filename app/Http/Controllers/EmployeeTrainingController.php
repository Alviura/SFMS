<?php

namespace App\Http\Controllers;

use App\Models\EmployeeTraining;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeTrainingController extends Controller
{
    public function index()
    {
        $trainings = EmployeeTraining::with('employee')->latest()->paginate(10);
        return view('employee-trainings.index', compact('trainings'));
    }

    public function create()
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-trainings.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'training_name' => 'required|string|max:255',
            'training_type' => 'nullable|in:orientation,safety,technical,compliance,leadership,equipment,soft_skills,other',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'duration_hours' => 'nullable|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'trainer' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:scheduled,in_progress,completed,cancelled,postponed',
            'description' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        // Prepare data for database (excluding fields that don't exist in DB schema)
        $data = [
            'employee_id' => $request->employee_id,
            'user_id' => Auth::id(),
            'training_name' => $request->training_name,
            'description' => $request->description,
            'trainer' => $request->trainer,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?: 'scheduled',
            'cost' => $request->cost,
            'notes' => $request->notes,
        ];

        EmployeeTraining::create($data);

        return redirect()->route('employee-trainings.index')->with('success', 'Training record created successfully.');
    }

    public function show(EmployeeTraining $employeeTraining)
    {
        $employeeTraining->load('employee');
        
        // Pass as $training to match the view expectations
        $training = $employeeTraining;
        return view('employee-trainings.show', compact('training'));
    }

    public function edit(EmployeeTraining $employeeTraining)
    {
        $employees = Employee::where('is_active', true)->get();
        
        // Pass as $training to match the view expectations
        $training = $employeeTraining;
        return view('employee-trainings.edit', compact('training', 'employees'));
    }

    public function update(Request $request, EmployeeTraining $employeeTraining)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'training_name' => 'required|string|max:255',
            'training_type' => 'nullable|in:orientation,safety,technical,compliance,leadership,equipment,soft_skills,other',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'duration_hours' => 'nullable|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'trainer' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'status' => 'nullable|in:scheduled,in_progress,completed,cancelled,postponed',
            'description' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        // Prepare data for database (excluding fields that don't exist in DB schema)
        $data = [
            'employee_id' => $request->employee_id,
            'training_name' => $request->training_name,
            'description' => $request->description,
            'trainer' => $request->trainer,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status ?: 'scheduled',
            'cost' => $request->cost,
            'notes' => $request->notes,
        ];

        $employeeTraining->update($data);

        return redirect()->route('employee-trainings.show', $employeeTraining)->with('success', 'Training record updated successfully.');
    }

    public function destroy(EmployeeTraining $employeeTraining)
    {
        $employeeTraining->delete();
        return redirect()->route('employee-trainings.index')->with('success', 'Training record deleted successfully.');
    }
}
