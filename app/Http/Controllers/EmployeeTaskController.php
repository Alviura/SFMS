<?php

namespace App\Http\Controllers;

use App\Models\EmployeeTask;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = EmployeeTask::with('employee')->orderBy('created_at', 'desc')->paginate(15);
        return view('employee-tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-tasks.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date|after:start_date',
            'priority' => 'required|in:Low,Medium,High,Urgent,Critical',
            'status' => 'nullable|in:Pending,In Progress,On Hold,Completed,Cancelled',
            'notes' => 'nullable|string'
        ]);

        // Prepare data for database
        $data = [
            'employee_id' => $request->employee_id,
            'user_id' => Auth::id(), // This is who assigned the task
            'title' => $request->title,
            'description' => $request->description,
            'priority' => strtolower($request->priority), // Convert to lowercase
            'status' => $request->status ? str_replace(' ', '_', strtolower($request->status)) : 'pending', // Convert to lowercase with underscores
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ];

        EmployeeTask::create($data);

        return redirect()->route('employee-tasks.index')
            ->with('success', 'Employee task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeTask $employeeTask)
    {
        $employeeTask->load('employee', 'assignedBy');
        
        return view('employee-tasks.show', compact('employeeTask'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeTask $employeeTask)
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-tasks.edit', compact('employeeTask', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeTask $employeeTask)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'due_date' => 'nullable|date|after:start_date',
            'priority' => 'required|in:Low,Medium,High,Urgent,Critical',
            'status' => 'nullable|in:Pending,In Progress,On Hold,Completed,Cancelled',
            'notes' => 'nullable|string'
        ]);

        // Prepare data for database
        $data = [
            'employee_id' => $request->employee_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => strtolower($request->priority), // Convert to lowercase
            'status' => $request->status ? str_replace(' ', '_', strtolower($request->status)) : 'pending', // Convert to lowercase with underscores
            'start_date' => $request->start_date,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ];

        $employeeTask->update($data);

        return redirect()->route('employee-tasks.index')
            ->with('success', 'Employee task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeTask $employeeTask)
    {
        $employeeTask->delete();

        return redirect()->route('employee-tasks.index')
            ->with('success', 'Employee task deleted successfully.');
    }
}
