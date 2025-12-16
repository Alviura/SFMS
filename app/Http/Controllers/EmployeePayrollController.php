<?php

namespace App\Http\Controllers;

use App\Models\EmployeePayroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeePayrollController extends Controller
{
    public function index()
    {
        $payrolls = EmployeePayroll::with('employee')->latest()->paginate(10);
        return view('employee-payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'hours_worked' => 'required|numeric|min:0',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'overtime_amount' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'status' => 'required|in:draft,pending,approved,paid,cancelled'
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['payroll_id'] = 'PAY-' . $data['employee_id'] . '-' . time();

        EmployeePayroll::create($data);

        return redirect()->route('employee-payrolls.index')->with('success', 'Payroll record created successfully.');
    }

    public function show(EmployeePayroll $employeePayroll)
    {
        $employeePayroll->load('employee');
        return view('employee-payrolls.show', compact('employeePayroll'));
    }

    public function edit(EmployeePayroll $employeePayroll)
    {
        $employees = Employee::where('is_active', true)->get();
        return view('employee-payrolls.edit', compact('employeePayroll', 'employees'));
    }

    public function update(Request $request, EmployeePayroll $employeePayroll)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'overtime_amount' => 'nullable|numeric|min:0',
            'bonuses' => 'nullable|numeric|min:0',
            'tax_deductions' => 'nullable|numeric|min:0',
            'nhif_deductions' => 'nullable|numeric|min:0',
            'nssf_deductions' => 'nullable|numeric|min:0',
            'loan_deductions' => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'hours_worked' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'status' => 'required|in:draft,pending,approved,paid,cancelled',
            'notes' => 'nullable|string'
        ]);

        // Calculate net salary
        $totalEarnings = ($request->basic_salary ?? 0) + 
                        ($request->overtime_amount ?? 0) + 
                        ($request->allowances ?? 0) + 
                        ($request->bonuses ?? 0);
                        
        $totalDeductions = ($request->tax_deductions ?? 0) + 
                          ($request->nhif_deductions ?? 0) + 
                          ($request->nssf_deductions ?? 0) + 
                          ($request->loan_deductions ?? 0) + 
                          ($request->other_deductions ?? 0);
                          
        $netSalary = $totalEarnings - $totalDeductions;

        // Prepare data for update - only include fields that exist in database
        $data = [
            'employee_id' => $request->employee_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'payment_date' => $request->payment_date,
            'basic_salary' => $request->basic_salary ?? 0,
            'overtime_amount' => $request->overtime_amount ?? 0,
            'allowances' => $request->allowances ?? 0,
            'bonus' => $request->bonuses ?? 0, // Map bonuses to bonus field
            'deductions' => ($request->nhif_deductions ?? 0) + ($request->other_deductions ?? 0), // Combine deductions
            'tax' => $request->tax_deductions ?? 0, // Map tax_deductions to tax field
            'overtime_hours' => $request->hours_worked ?? 0, // Map hours_worked to overtime_hours
            'net_salary' => $netSalary,
            'status' => $request->status,
            'notes' => $request->notes,
        ];

        $employeePayroll->update($data);

        return redirect()->route('employee-payrolls.show', $employeePayroll)->with('success', 'Payroll record updated successfully.');
    }

    public function destroy(EmployeePayroll $employeePayroll)
    {
        $employeePayroll->delete();
        return redirect()->route('employee-payrolls.index')->with('success', 'Payroll record deleted successfully.');
    }
}
