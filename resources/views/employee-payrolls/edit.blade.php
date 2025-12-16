@extends('layouts.dashboard')

@section('title', 'Edit Employee Payroll')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Employee Payroll</h1>
            <p class="text-muted mb-0">Update payroll information for {{ $employeePayroll->employee->first_name ?? 'Unknown' }} {{ $employeePayroll->employee->last_name ?? 'Employee' }}</p>
        </div>
        <div>
            <a href="{{ route('employee-payrolls.show', $employeePayroll) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

<form action="{{ route('employee-payrolls.update', $employeePayroll) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Payroll Details -->
        <div class="col-lg-8">
            <!-- Basic Payroll Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-check mr-2"></i>
                        Payroll Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required onchange="loadEmployeeDetails()">
                                    <option value="">Select Employee</option>
                                    @if(isset($employees))
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" 
                                                    data-salary="{{ $employee->salary ?? 0 }}"
                                                    data-position="{{ $employee->job_title ?? '' }}"
                                                    data-department="{{ $employee->employment_type ?? '' }}"
                                                    {{ old('employee_id', $employeePayroll->employee_id) == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                                @if($employee->employee_id)
                                                    ({{ $employee->employee_id }})
                                                @endif
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select an employee.</div>
                                @error('employee_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                       value="{{ old('start_date', $employeePayroll->start_date ? $employeePayroll->start_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select a start date.</div>
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">End Date <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                       value="{{ old('end_date', $employeePayroll->end_date ? $employeePayroll->end_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select an end date.</div>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_date">Pay Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" id="payment_date" class="form-control @error('payment_date') is-invalid @enderror" 
                                       value="{{ old('payment_date', $employeePayroll->payment_date ? $employeePayroll->payment_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select pay date.</div>
                                @error('payment_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hours_worked">Hours Worked</label>
                                <input type="number" step="0.5" min="0" name="hours_worked" id="hours_worked" class="form-control @error('hours_worked') is-invalid @enderror" 
                                       value="{{ old('hours_worked', $employeePayroll->hours_worked) }}"
                                       placeholder="e.g. 160" onchange="calculatePay()">
                                @error('hours_worked')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Payroll Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="draft" {{ old('status', $employeePayroll->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="pending" {{ old('status', $employeePayroll->status) == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                    <option value="approved" {{ old('status', $employeePayroll->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="paid" {{ old('status', $employeePayroll->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="cancelled" {{ old('status', $employeePayroll->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <div class="invalid-feedback">Please select status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings Section -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Earnings
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="basic_salary">Basic Salary <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="basic_salary" id="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" 
                                           value="{{ old('basic_salary', $employeePayroll->basic_salary) }}" required
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                <div class="invalid-feedback">Please enter basic salary.</div>
                                @error('basic_salary')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="overtime_amount">Overtime Amount</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="overtime_amount" id="overtime_amount" class="form-control @error('overtime_amount') is-invalid @enderror" 
                                           value="{{ old('overtime_amount', $employeePayroll->overtime_amount ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('overtime_amount')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="allowances">Allowances</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="allowances" id="allowances" class="form-control @error('allowances') is-invalid @enderror" 
                                           value="{{ old('allowances', $employeePayroll->allowances ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('allowances')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bonuses">Bonuses</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="bonuses" id="bonuses" class="form-control @error('bonuses') is-invalid @enderror" 
                                           value="{{ old('bonuses', $employeePayroll->bonuses ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('bonuses')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Earnings:</strong>
                            <strong class="h5 mb-0" id="totalEarnings">KSH 0.00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deductions Section -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-minus-circle mr-2"></i>
                        Deductions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tax_deductions">Tax Deductions (PAYE)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="tax_deductions" id="tax_deductions" class="form-control @error('tax_deductions') is-invalid @enderror" 
                                           value="{{ old('tax_deductions', $employeePayroll->tax_amount ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('tax_deductions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nhif_deductions">NHIF Deductions</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="nhif_deductions" id="nhif_deductions" class="form-control @error('nhif_deductions') is-invalid @enderror" 
                                           value="{{ old('nhif_deductions', $employeePayroll->deductions ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('nhif_deductions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nssf_deductions">NSSF Deductions</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="nssf_deductions" id="nssf_deductions" class="form-control @error('nssf_deductions') is-invalid @enderror" 
                                           value="{{ old('nssf_deductions', $employeePayroll->nssf_deductions ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('nssf_deductions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="loan_deductions">Loan Deductions</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="loan_deductions" id="loan_deductions" class="form-control @error('loan_deductions') is-invalid @enderror" 
                                           value="{{ old('loan_deductions', $employeePayroll->loan_deductions ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('loan_deductions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="other_deductions">Other Deductions</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="other_deductions" id="other_deductions" class="form-control @error('other_deductions') is-invalid @enderror" 
                                           value="{{ old('other_deductions', $employeePayroll->other_deductions ?? 0) }}"
                                           placeholder="0.00" onchange="calculatePay()">
                                </div>
                                @error('other_deductions')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Deductions:</strong>
                            <strong class="h5 mb-0" id="totalDeductions">KSH 0.00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-sticky-note mr-2"></i>
                        Additional Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4"
                                  placeholder="Any additional notes, comments, or special considerations for this payroll...">{{ old('notes', $employeePayroll->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Payroll Summary -->
        <div class="col-lg-4">
            <!-- Current Payroll Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Payroll</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee:</span>
                            <span class="font-weight-bold">{{ $employeePayroll->employee->first_name ?? 'N/A' }} {{ $employeePayroll->employee->last_name ?? '' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Period:</span>
                            <span class="badge badge-info">{{ $employeePayroll->start_date->format('M d, Y') }} - {{ $employeePayroll->end_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $employeePayroll->status == 'paid' ? 'success' : ($employeePayroll->status == 'approved' ? 'primary' : ($employeePayroll->status == 'cancelled' ? 'danger' : 'warning')) }}">
                                {{ ucfirst($employeePayroll->status ?? 'N/A') }}
                            </span>
                        </div>
                        @if($employeePayroll->payment_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pay Date:</span>
                            <span class="font-weight-bold">{{ $employeePayroll->payment_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($employeePayroll->hours_worked)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Hours:</span>
                            <span class="font-weight-bold">{{ $employeePayroll->hours_worked }}h</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Employee Information -->
            @if($employeePayroll->employee)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employee Information</h3>
                </div>
                <div class="card-body">
                    <div class="employee-info" id="employeeDetails">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee ID:</span>
                            <span class="font-weight-bold">{{ $employeePayroll->employee->employee_id ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Position:</span>
                            <span class="font-weight-bold" id="employeePosition">{{ $employeePayroll->employee->job_title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="font-weight-bold" id="employeeDepartment">{{ ucfirst(str_replace('_', ' ', $employeePayroll->employee->employment_type ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Base Salary:</span>
                            <span class="font-weight-bold" id="employeeSalary">KSH {{ number_format($employeePayroll->employee->salary ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $employeePayroll->employee->is_active ? 'success' : 'secondary' }}">
                                {{ $employeePayroll->employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Payroll Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Updated Summary</h3>
                </div>
                <div class="card-body">
                    <div class="summary-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Earnings:</span>
                            <span class="font-weight-bold text-success" id="summaryEarnings">KSH 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Deductions:</span>
                            <span class="font-weight-bold text-warning" id="summaryDeductions">KSH 0.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Net Pay:</strong>
                            <strong class="h4 text-primary" id="netPay">KSH 0.00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Original Values -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Original Values</h3>
                </div>
                <div class="card-body">
                    <div class="original-values">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Basic Salary:</span>
                            <span class="font-weight-bold">KSH {{ number_format($employeePayroll->basic_salary ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Earnings:</span>
                            <span class="font-weight-bold text-success">
                                KSH {{ number_format(($employeePayroll->basic_salary ?? 0) + ($employeePayroll->overtime_amount ?? 0) + ($employeePayroll->allowances ?? 0) + ($employeePayroll->bonuses ?? 0), 2) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Deductions:</span>
                            <span class="font-weight-bold text-warning">
                                KSH {{ number_format(($employeePayroll->tax_amount ?? 0) + ($employeePayroll->deductions ?? 0), 2) }}
                            </span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Net Pay:</span>
                            <span class="font-weight-bold text-primary">
                                KSH {{ number_format((($employeePayroll->basic_salary ?? 0) + ($employeePayroll->overtime_amount ?? 0) + ($employeePayroll->allowances ?? 0) + ($employeePayroll->bonuses ?? 0)) - (($employeePayroll->tax_amount ?? 0) + ($employeePayroll->deductions ?? 0)), 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="calculateStandardDeductions()">
                            <i class="fas fa-calculator mr-2"></i>Auto-Calculate Deductions
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="resetToOriginal()">
                            <i class="fas fa-undo mr-2"></i>Reset to Original
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="markAsPaid()">
                            <i class="fas fa-check mr-2"></i>Mark as Paid
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Payroll
                        </button>
                        <div>
                            <a href="{{ route('employee-payrolls.show', $employeePayroll) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" name="save_type" value="draft" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-save mr-2"></i>Save as Draft
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check mr-2"></i>Update Payroll
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this payroll record?</p>
                <p class="text-center text-muted">
                    <strong>{{ $employeePayroll->employee->first_name ?? 'Unknown' }} {{ $employeePayroll->employee->last_name ?? 'Employee' }}</strong><br>
                    Payroll for {{ $employeePayroll->start_date ? $employeePayroll->start_date->format('M Y') : 'N/A' }}
                </p>
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('employee-payrolls.destroy', $employeePayroll) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Payroll</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .employee-info, .summary-info, .original-values {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 .btn + .btn {
    margin-top: 0.5rem;
}
</style>
@stop

@section('js')
<script>
var originalPayroll = null;

// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Load employee details
function loadEmployeeDetails() {
    const employeeSelect = document.getElementById('employee_id');
    const selectedOption = employeeSelect.selectedOptions[0];
    
    if (selectedOption && selectedOption.value) {
        const salary = parseFloat(selectedOption.dataset.salary || 0);
        const position = selectedOption.dataset.position || '';
        const department = selectedOption.dataset.department || '';
        
        // Update employee details display
        document.getElementById('employeePosition').textContent = position;
        document.getElementById('employeeDepartment').textContent = department.replace('_', ' ');
        document.getElementById('employeeSalary').textContent = 'KSH ' + salary.toLocaleString('en-US', {minimumFractionDigits: 2});
        
        // Update basic salary if it's empty or user confirms
        const basicSalaryField = document.getElementById('basic_salary');
        const currentBasicSalary = parseFloat(basicSalaryField.value || 0);
        if (currentBasicSalary === 0 || confirm('Update basic salary to match employee\'s current salary?')) {
            basicSalaryField.value = salary.toFixed(2);
            calculateStandardDeductions();
        }
        
        calculatePay();
    }
}

// Calculate standard deductions based on Kenyan tax rates
function calculateStandardDeductions() {
    const basicSalary = parseFloat(document.getElementById('basic_salary').value || 0);
    
    // Calculate PAYE (simplified Kenya tax rates)
    let taxDeductions = 0;
    if (basicSalary > 24000) {
        taxDeductions = (basicSalary - 24000) * 0.1; // 10% for income above 24,000
    }
    if (basicSalary > 32333) {
        taxDeductions = 833 + (basicSalary - 32333) * 0.25; // 25% for income above 32,333
    }
    if (basicSalary > 500000) {
        taxDeductions = 42500 + (basicSalary - 500000) * 0.3; // 30% for income above 500,000
    }
    
    // Calculate NHIF deductions (Kenya rates)
    let nhifDeductions = 0;
    if (basicSalary > 0) {
        if (basicSalary <= 5999) nhifDeductions = 150;
        else if (basicSalary <= 7999) nhifDeductions = 300;
        else if (basicSalary <= 11999) nhifDeductions = 400;
        else if (basicSalary <= 14999) nhifDeductions = 500;
        else if (basicSalary <= 19999) nhifDeductions = 600;
        else if (basicSalary <= 24999) nhifDeductions = 750;
        else if (basicSalary <= 29999) nhifDeductions = 850;
        else if (basicSalary <= 34999) nhifDeductions = 900;
        else if (basicSalary <= 39999) nhifDeductions = 950;
        else if (basicSalary <= 44999) nhifDeductions = 1000;
        else if (basicSalary <= 49999) nhifDeductions = 1100;
        else if (basicSalary <= 59999) nhifDeductions = 1200;
        else if (basicSalary <= 69999) nhifDeductions = 1300;
        else if (basicSalary <= 79999) nhifDeductions = 1400;
        else if (basicSalary <= 89999) nhifDeductions = 1500;
        else if (basicSalary <= 99999) nhifDeductions = 1600;
        else nhifDeductions = 1700;
    }
    
    // Calculate NSSF deductions (6% of salary, max 1080)
    let nssfDeductions = Math.min(basicSalary * 0.06, 1080);
    
    // Set calculated values
    document.getElementById('tax_deductions').value = taxDeductions.toFixed(2);
    document.getElementById('nhif_deductions').value = nhifDeductions.toFixed(2);
    document.getElementById('nssf_deductions').value = nssfDeductions.toFixed(2);
    
    // Recalculate totals
    calculatePay();
}

// Calculate pay totals
function calculatePay() {
    // Get earnings
    const basicSalary = parseFloat(document.getElementById('basic_salary').value || 0);
    const overtimeAmount = parseFloat(document.getElementById('overtime_amount').value || 0);
    const allowances = parseFloat(document.getElementById('allowances').value || 0);
    const bonuses = parseFloat(document.getElementById('bonuses').value || 0);
    
    // Calculate total earnings
    const totalEarnings = basicSalary + overtimeAmount + allowances + bonuses;
    
    // Get deductions
    const taxDeductions = parseFloat(document.getElementById('tax_deductions').value || 0);
    const nhifDeductions = parseFloat(document.getElementById('nhif_deductions').value || 0);
    const nssfDeductions = parseFloat(document.getElementById('nssf_deductions').value || 0);
    const loanDeductions = parseFloat(document.getElementById('loan_deductions').value || 0);
    const otherDeductions = parseFloat(document.getElementById('other_deductions').value || 0);
    
    // Calculate total deductions
    const totalDeductions = taxDeductions + nhifDeductions + nssfDeductions + loanDeductions + otherDeductions;
    
    // Calculate net pay
    const netPay = totalEarnings - totalDeductions;
    
    // Update displays
    const formatter = new Intl.NumberFormat('en-US', {minimumFractionDigits: 2});
    document.getElementById('totalEarnings').textContent = 'KSH ' + formatter.format(totalEarnings);
    document.getElementById('totalDeductions').textContent = 'KSH ' + formatter.format(totalDeductions);
    document.getElementById('summaryEarnings').textContent = 'KSH ' + formatter.format(totalEarnings);
    document.getElementById('summaryDeductions').textContent = 'KSH ' + formatter.format(totalDeductions);
    document.getElementById('netPay').textContent = 'KSH ' + formatter.format(netPay);
}

// Reset to original values
function resetToOriginal() {
    if (confirm('Reset all values to original payroll data?')) {
        const payroll = originalPayroll;
        if (payroll.basic_salary) document.getElementById('basic_salary').value = payroll.basic_salary;
        if (payroll.overtime_amount) document.getElementById('overtime_amount').value = payroll.overtime_amount;
        if (payroll.allowances) document.getElementById('allowances').value = payroll.allowances;
        if (payroll.bonuses) document.getElementById('bonuses').value = payroll.bonuses;
        if (payroll.tax_deductions) document.getElementById('tax_deductions').value = payroll.tax_deductions;
        if (payroll.nhif_deductions) document.getElementById('nhif_deductions').value = payroll.nhif_deductions;
        if (payroll.nssf_deductions) document.getElementById('nssf_deductions').value = payroll.nssf_deductions;
        if (payroll.loan_deductions) document.getElementById('loan_deductions').value = payroll.loan_deductions;
        if (payroll.other_deductions) document.getElementById('other_deductions').value = payroll.other_deductions;
        if (payroll.hours_worked) document.getElementById('hours_worked').value = payroll.hours_worked;
        if (payroll.notes) document.getElementById('notes').value = payroll.notes;
        
        calculatePay();
    }
}

// Mark as paid
function markAsPaid() {
    if (confirm('Mark this payroll as paid? This action will update the status.')) {
        document.getElementById('status').value = 'paid';
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Initialize calculations on page load
document.addEventListener('DOMContentLoaded', function() {
    calculatePay();
});
</script>
@stop
