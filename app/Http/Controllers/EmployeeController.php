<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::orderBy('created_at', 'desc')->paginate(15);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|unique:employees,employee_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'employment_type' => 'required|in:full_time,part_time,contract,casual',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['photo', 'position', 'department', 'hire_date', 'status', 'account_number']);
        
        // Map form fields to model fields
        $data['job_title'] = $request->position;
        $data['department'] = $request->department;
        $data['employment_type'] = $request->employment_type;
        $data['date_of_joining'] = $request->hire_date;
        $data['is_active'] = $request->status === 'active';
        $data['bank_account'] = $request->account_number;
        $data['created_by'] = Auth::id();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('employees', 'public');
            $data['photo'] = $photoPath;
        }

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load('creator', 'attendances', 'tasks', 'payrolls');
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_id' => 'required|unique:employees,employee_id,' . $employee->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'employment_type' => 'required|in:full_time,part_time,contract',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['photo', 'position', 'department', 'hire_date', 'status', 'account_number']);
        
        // Map form fields to model fields
        $data['job_title'] = $request->position;
        $data['department'] = $request->department;
        $data['employment_type'] = $request->employment_type;
        $data['date_of_joining'] = $request->hire_date;
        $data['is_active'] = $request->status === 'active';
        $data['bank_account'] = $request->account_number;
        $data['updated_by'] = Auth::id();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }
            
            $photoPath = $request->file('photo')->store('employees', 'public');
            $data['photo'] = $photoPath;
        }

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        // Delete photo if exists
        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Get active employees for API
     */
    public function getActiveEmployees()
    {
        $employees = Employee::where('is_active', true)
            ->select('id', 'employee_id', 'first_name', 'last_name', 'job_title')
            ->get();

        return response()->json($employees);
    }

    /**
     * Display employee report
     */
    public function report()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('is_active', true)->count();
        $inactiveEmployees = Employee::where('is_active', false)->count();
        
        $departmentStats = Employee::selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->get();
            
        $positionStats = Employee::selectRaw('position, COUNT(*) as count')
            ->groupBy('position')
            ->get();

        return view('employees.report', compact(
            'totalEmployees', 
            'activeEmployees', 
            'inactiveEmployees',
            'departmentStats',
            'positionStats'
        ));
    }
}
