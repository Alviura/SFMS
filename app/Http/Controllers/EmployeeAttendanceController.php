<?php

namespace App\Http\Controllers;

use App\Models\EmployeeAttendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $attendances = EmployeeAttendance::with('employee')
            ->orderBy('attendance_date', 'desc')
            ->paginate(15);

        return view('employee-attendances.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-attendances.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in_time' => 'required',
            'check_out_time' => 'nullable',
'status' => 'required|in:present,absent,late,half_day,leave,sick,holiday',
            'notes' => 'nullable|string|max:500'
        ]);

        EmployeeAttendance::create([
            'employee_id' => $request->employee_id,
            'attendance_date' => $request->attendance_date,
            'check_in_time' => $request->check_in_time,
            'check_out_time' => $request->check_out_time,
            'status' => $request->status,
            'notes' => $request->notes,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('employee-attendances.index')
            ->with('success', 'Employee attendance recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeAttendance $employeeAttendance)
    {
        $employeeAttendance->load('employee', 'creator');
        
        // Pass as 'attendance' to match the view expectations
        $attendance = $employeeAttendance;
        return view('employee-attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeAttendance $employeeAttendance)
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-attendances.edit', compact('employeeAttendance', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeAttendance $employeeAttendance)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in_time' => 'required',
            'check_out_time' => 'nullable',
'status' => 'required|in:present,absent,late,half_day,leave,sick,holiday',
            'notes' => 'nullable|string|max:500'
        ]);

        $employeeAttendance->update([
            'employee_id' => $request->employee_id,
            'attendance_date' => $request->attendance_date,
            'check_in_time' => $request->check_in_time,
            'check_out_time' => $request->check_out_time,
            'status' => $request->status,
            'notes' => $request->notes,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('employee-attendances.index')
            ->with('success', 'Employee attendance updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeAttendance $employeeAttendance)
    {
        $employeeAttendance->delete();

        return redirect()->route('employee-attendances.index')
            ->with('success', 'Employee attendance deleted successfully.');
    }

    /**
     * Display attendance report
     */
    public function report(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $employeeId = $request->get('employee_id');

        $query = EmployeeAttendance::with('employee')
            ->whereMonth('attendance_date', '=', date('m', strtotime($month)))
            ->whereYear('attendance_date', '=', date('Y', strtotime($month)));

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->get();
        $employees = Employee::where('is_active', true)->get();

        return view('employee-attendances.report', compact('attendances', 'employees', 'month', 'employeeId'));
    }
}
