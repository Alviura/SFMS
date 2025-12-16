@extends('layouts.dashboard')

@section('title', 'Add Employee Payroll')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-check-alt mr-2"></i>Add Employee Payroll</h1>
            <p class="text-muted mb-0">Process comprehensive payroll with earnings, deductions, and calculations</p>
        </div>
        <div>
            <a href="{{ route('employee-payrolls.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Payrolls
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Employees</span>
                    <span class="info-box-number">{{ $totalEmployees ?? 35 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-user-check"></i> Active staff
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calculator"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Payroll</span>
                    <span class="info-box-number">{{ $totalPayroll ?? '2.1M' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-money-bill-wave"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-percent"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Deductions</span>
                    <span class="info-box-number">{{ $avgDeductions ?? '18%' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 72%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-chart-pie"></i> Tax & NHIF
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Payroll Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Payroll Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-check-alt mr-1"></i>
                        Payroll Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee-payrolls.store') }}" method="POST" id="payrollForm">
                        @csrf
                        
                        <!-- Employee Selection -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employee_id"><i class="fas fa-user mr-1"></i>Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" id="employee_id" class="form-control select2 @error('employee_id') is-invalid @enderror" required onchange="loadEmployeeDetails()">
                                        <option value="">Select Employee</option>
                                        @if(isset($employees))
                                            @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}" 
                                                        data-salary="{{ $employee->salary ?? 0 }}"
                                                        data-position="{{ $employee->position ?? '' }}"
                                                        data-department="{{ $employee->department ?? '' }}"
                                                        {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->first_name }} {{ $employee->last_name }} 
                                                    @if(isset($employee->employee_id))
                                                        ({{ $employee->employee_id }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date"><i class="fas fa-calendar-day mr-1"></i>Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date"><i class="fas fa-calendar-day mr-1"></i>End Date <span class="text-danger">*</span></label>
                                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_date"><i class="fas fa-calendar mr-1"></i>Pay Date <span class="text-danger">*</span></label>
                                    <input type="date" name="payment_date" id="payment_date" class="form-control @error('payment_date') is-invalid @enderror" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                    @error('payment_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hours_worked"><i class="fas fa-clock mr-1"></i>Hours Worked <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="hours_worked" id="hours_worked" class="form-control @error('hours_worked') is-invalid @enderror" value="{{ old('hours_worked') }}" placeholder="Enter hours worked" onchange="calculatePay()">
                                    @error('hours_worked')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Employee Details Card -->
                        <div id="employeeDetails" class="card bg-light mb-4" style="display: none;">
                            <div class="card-body">
                                <h6 class="card-title mb-3"><i class="fas fa-info-circle mr-1"></i>Employee Details</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Position:</small>
                                        <div id="employeePosition" class="font-weight-bold">-</div>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Base Salary:</small>
                                        <div id="employeeSalary" class="font-weight-bold text-success">KSh 0</div>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Department:</small>
                                        <div id="employeeDepartment" class="font-weight-bold">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings Section -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-plus-circle mr-2"></i>Earnings
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="basic_salary"><i class="fas fa-money-bill mr-1"></i>Basic Salary <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" name="basic_salary" id="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" value="{{ old('basic_salary') }}" required onchange="calculatePay()">
                                            @error('basic_salary')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="overtime_amount"><i class="fas fa-clock mr-1"></i>Overtime Amount</label>
                                            <input type="number" step="0.01" min="0" name="overtime_amount" id="overtime_amount" class="form-control @error('overtime_amount') is-invalid @enderror" value="{{ old('overtime_amount', 0) }}" onchange="calculatePay()">
                                            @error('overtime_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="allowances"><i class="fas fa-hand-holding-usd mr-1"></i>Allowances</label>
                                            <input type="number" step="0.01" min="0" name="allowances" id="allowances" class="form-control @error('allowances') is-invalid @enderror" value="{{ old('allowances', 0) }}" onchange="calculatePay()">
                                            @error('allowances')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bonuses"><i class="fas fa-gift mr-1"></i>Bonuses</label>
                                            <input type="number" step="0.01" min="0" name="bonuses" id="bonuses" class="form-control @error('bonuses') is-invalid @enderror" value="{{ old('bonuses', 0) }}" onchange="calculatePay()">
                                            @error('bonuses')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-success">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong><i class="fas fa-plus-circle mr-1"></i>Total Earnings:</strong>
                                        <strong class="h5 mb-0" id="totalEarnings">KSh 0.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Deductions Section -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">
                                    <i class="fas fa-minus-circle mr-2"></i>Deductions
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tax_deductions"><i class="fas fa-receipt mr-1"></i>Tax Deductions (PAYE)</label>
                                            <input type="number" step="0.01" min="0" name="tax_deductions" id="tax_deductions" class="form-control @error('tax_deductions') is-invalid @enderror" value="{{ old('tax_deductions', 0) }}" onchange="calculatePay()">
                                            @error('tax_deductions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nhif_deductions"><i class="fas fa-heart mr-1"></i>NHIF Deductions</label>
                                            <input type="number" step="0.01" min="0" name="nhif_deductions" id="nhif_deductions" class="form-control @error('nhif_deductions') is-invalid @enderror" value="{{ old('nhif_deductions', 0) }}" onchange="calculatePay()">
                                            @error('nhif_deductions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nssf_deductions"><i class="fas fa-shield-alt mr-1"></i>NSSF Deductions</label>
                                            <input type="number" step="0.01" min="0" name="nssf_deductions" id="nssf_deductions" class="form-control @error('nssf_deductions') is-invalid @enderror" value="{{ old('nssf_deductions', 0) }}" onchange="calculatePay()">
                                            @error('nssf_deductions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="loan_deductions"><i class="fas fa-credit-card mr-1"></i>Loan Deductions</label>
                                            <input type="number" step="0.01" min="0" name="loan_deductions" id="loan_deductions" class="form-control @error('loan_deductions') is-invalid @enderror" value="{{ old('loan_deductions', 0) }}" onchange="calculatePay()">
                                            @error('loan_deductions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="other_deductions"><i class="fas fa-minus mr-1"></i>Other Deductions</label>
                                            <input type="number" step="0.01" min="0" name="other_deductions" id="other_deductions" class="form-control @error('other_deductions') is-invalid @enderror" value="{{ old('other_deductions', 0) }}" onchange="calculatePay()">
                                            @error('other_deductions')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong><i class="fas fa-minus-circle mr-1"></i>Total Deductions:</strong>
                                        <strong class="h5 mb-0" id="totalDeductions">KSh 0.00</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden fields for calculated values -->
                        <input type="hidden" name="net_salary" id="net_salary_hidden">
                        <input type="hidden" name="status" id="status_hidden" value="pending">

                        <!-- Notes Section -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes, comments, or special instructions">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Process Payroll
                                        </button>
                                        <a href="{{ route('employee-payrolls.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Payroll Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Payroll Summary
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Total Earnings</small>
                            <div class="font-weight-bold text-success h5" id="summaryEarnings">KSh 0.00</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Total Deductions</small>
                            <div class="font-weight-bold text-danger h5" id="summaryDeductions">KSh 0.00</div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="text-primary">Net Pay:</strong>
                        <strong class="h3 text-primary" id="netPay">KSh 0.00</strong>
                    </div>
                    
                    <div class="mt-3">
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" id="netPayBar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">Net pay as percentage of gross</small>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="payroll-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="calculateStandardDeductions()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Standard Deductions
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="previewPayslip()">
                            <i class="fas fa-eye mr-2"></i>Preview Payslip
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="saveAsDraft()">
                            <i class="fas fa-save mr-2"></i>Save as Draft
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="fillTodayDate()">
                            <i class="fas fa-calendar mr-2"></i>Use Today's Date
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payroll Guidelines -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Payroll Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="payroll-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-info-circle mr-2"></i>Tax Information</h6>
                            <ul class="mb-0 pl-3">
                                <li>PAYE rates vary by income bracket</li>
                                <li>Personal relief: KSh 2,400/month</li>
                                <li>Insurance relief cap: KSh 5,000/month</li>
                                <li>Pension contributions: Max 20,000/month</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify employee details before processing</li>
                                <li>Ensure statutory deductions are current</li>
                                <li>Keep payroll records for audit purposes</li>
                                <li>Process payments by end of month</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

<!-- Professional Payslip Preview Modal -->
<div class="modal fade" id="payslipModal" tabindex="-1" role="dialog" aria-labelledby="payslipModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="payslipModalLabel">
                    <i class="fas fa-receipt mr-2"></i>Payslip Preview
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="payslip-content" class="payslip-document">
                    <!-- Company Header -->
                    <div class="payslip-header bg-primary text-white p-4">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <i class="fas fa-seedling fa-3x"></i>
                            </div>
                            <div class="col-md-8">
                                <h2 class="mb-1">KingSmart Farm</h2>
                                <p class="mb-0">Advanced Dairy Farm Management System</p>
                                <small>P.O. Box 12345-00100, Nairobi, Kenya | Tel: +254-700-000-000</small>
                            </div>
                            <div class="col-md-2 text-right">
                                <div class="payslip-number">
                                    <small>PAYSLIP NO.</small>
                                    <div class="font-weight-bold">#PS-{{ date('Ym') }}-001</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Employee Information Section -->
                    <div class="payslip-employee-info p-4 bg-light">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">Employee Information</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Name:</td>
                                        <td id="payslip-employee-name">-</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Employee ID:</td>
                                        <td id="payslip-employee-code">-</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Position:</td>
                                        <td id="payslip-position">-</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Department:</td>
                                        <td id="payslip-department">-</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">Pay Period Information</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Pay Period:</td>
                                        <td id="payslip-pay-period">-</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Pay Date:</td>
                                        <td id="payslip-pay-date">-</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Generated:</td>
                                        <td>{{ date('d M Y, H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings and Deductions Section -->
                    <div class="payslip-details p-4">
                        <div class="row">
                            <!-- Earnings -->
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>Earnings</h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>Basic Salary</td>
                                                    <td class="text-right" id="payslip-basic-salary">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>Overtime</td>
                                                    <td class="text-right" id="payslip-overtime">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>Allowances</td>
                                                    <td class="text-right" id="payslip-allowances">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>Bonuses</td>
                                                    <td class="text-right" id="payslip-bonuses">KSh 0.00</td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-success text-white">
                                                <tr>
                                                    <th>Total Earnings</th>
                                                    <th class="text-right" id="payslip-total-earnings">KSh 0.00</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Deductions -->
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0"><i class="fas fa-minus-circle mr-2"></i>Deductions</h6>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>PAYE Tax</td>
                                                    <td class="text-right" id="payslip-tax">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>NHIF</td>
                                                    <td class="text-right" id="payslip-nhif">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>NSSF</td>
                                                    <td class="text-right" id="payslip-nssf">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>Loan Deductions</td>
                                                    <td class="text-right" id="payslip-loan">KSh 0.00</td>
                                                </tr>
                                                <tr>
                                                    <td>Other Deductions</td>
                                                    <td class="text-right" id="payslip-other-deductions">KSh 0.00</td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-warning text-dark">
                                                <tr>
                                                    <th>Total Deductions</th>
                                                    <th class="text-right" id="payslip-total-deductions">KSh 0.00</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Net Pay Section -->
                    <div class="payslip-net-pay bg-primary text-white p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="mb-1">NET PAY</h4>
                                <small>Amount to be paid to the employee</small>
                            </div>
                            <div class="col-md-4 text-right">
                                <h2 class="mb-0 font-weight-bold" id="payslip-net-pay">KSh 0.00</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="payslip-footer p-3 bg-light border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <strong>Note:</strong> This is a system-generated payslip. 
                                    Please verify all details before processing payment.
                                </small>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-muted">
                                    Generated by KingSmart Farm Management System<br>
                                    {{ date('l, F j, Y \a\t g:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
                <button type="button" class="btn btn-info" onclick="printPayslip()">
                    <i class="fas fa-print mr-2"></i>Print Payslip
                </button>
                <button type="button" class="btn btn-success">
                    <i class="fas fa-download mr-2"></i>Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

@section('css')
<style>
.payroll-actions, .payroll-tips {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.select2-container {
    width: 100% !important;
}

.progress {
    border-radius: 10px;
}

.card.border-success {
    border: 2px solid #28a745 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.bg-success.text-white {
    background-color: #28a745 !important;
}

.bg-warning.text-dark {
    background-color: #ffc107 !important;
}

/* Professional Payslip Styling */
.payslip-document {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.payslip-header {
    border-bottom: 3px solid #0056b3;
}

.payslip-number {
    background: rgba(255,255,255,0.1);
    padding: 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.85rem;
}

.payslip-employee-info {
    border-bottom: 1px solid #dee2e6;
}

.payslip-employee-info h5 {
    color: #0056b3;
    font-weight: 600;
    border-bottom: 2px solid #0056b3;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
}

.payslip-details .card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.payslip-details .card-header {
    font-weight: 600;
    border-bottom: none;
}

.payslip-details table {
    font-size: 0.9rem;
}

.payslip-details tbody tr:nth-child(even) {
    background-color: rgba(0,0,0,0.02);
}

.payslip-net-pay {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    border-top: 3px solid #004085;
}

.payslip-footer {
    font-size: 0.8rem;
    color: #6c757d;
}

.payslip-footer strong {
    color: #495057;
}

/* Print styles */
@media print {
    .payslip-document {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
    }
    
    .payslip-header {
        color: #000 !important;
        background: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
    }
    
    .modal-header, .modal-footer {
        display: none !important;
    }
    
    .card-header.bg-success {
        background: #28a745 !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
    }
    
    .card-header.bg-warning {
        background: #ffc107 !important;
        color: #212529 !important;
        -webkit-print-color-adjust: exact;
    }
    
    .payslip-net-pay {
        background: #007bff !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
    }
}

/* Modal responsive adjustments */
@media (max-width: 1200px) {
    .modal-xl {
        max-width: 95%;
    }
    
    .payslip-details .col-md-6 {
        margin-bottom: 1rem;
    }
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Initialize calculations on page load
    calculatePay();
});

function loadEmployeeDetails() {
    const employeeSelect = document.getElementById('employee_id');
    const selectedOption = employeeSelect.selectedOptions[0];
    
    if (selectedOption && selectedOption.value) {
        const salary = parseFloat(selectedOption.dataset.salary || 0);
        const position = selectedOption.dataset.position || '';
        const department = selectedOption.dataset.department || '';
        
        // Show employee details card
        document.getElementById('employeeDetails').style.display = 'block';
        document.getElementById('employeePosition').textContent = position;
        document.getElementById('employeeSalary').textContent = 'KSh ' + salary.toLocaleString();
        document.getElementById('employeeDepartment').textContent = department;
        
        // Set basic salary
        document.getElementById('basic_salary').value = salary;
        
        // Calculate standard deductions automatically
        setTimeout(function() {
            calculateStandardDeductions();
            calculatePay();
        }, 100);
    } else {
        document.getElementById('employeeDetails').style.display = 'none';
        document.getElementById('basic_salary').value = '';
        calculatePay();
    }
}

function calculateStandardDeductions() {
    const basicSalary = parseFloat(document.getElementById('basic_salary').value || 0);
    
    if (basicSalary === 0) {
        alert('Please enter basic salary first.');
        return;
    }
    
    // Calculate PAYE (Kenya tax rates - simplified)
    let taxDeductions = 0;
    const monthlyRelief = 2400;
    const taxableIncome = Math.max(0, basicSalary - monthlyRelief);
    
    if (taxableIncome > 0) {
        if (taxableIncome <= 24000) {
            taxDeductions = taxableIncome * 0.1;
        } else if (taxableIncome <= 32333) {
            taxDeductions = 24000 * 0.1 + (taxableIncome - 24000) * 0.25;
        } else {
            taxDeductions = 24000 * 0.1 + 8333 * 0.25 + (taxableIncome - 32333) * 0.3;
        }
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
    
    // Calculate NSSF deductions (6% of pensionable pay, max 1080)
    let nssfDeductions = Math.min(basicSalary * 0.06, 1080);
    
    // Set calculated values
    document.getElementById('tax_deductions').value = Math.max(0, taxDeductions).toFixed(2);
    document.getElementById('nhif_deductions').value = nhifDeductions.toFixed(2);
    document.getElementById('nssf_deductions').value = nssfDeductions.toFixed(2);
    
    // Recalculate totals
    calculatePay();
}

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
    const netPay = Math.max(0, totalEarnings - totalDeductions);
    
    // Calculate net pay percentage
    const netPayPercentage = totalEarnings > 0 ? (netPay / totalEarnings) * 100 : 0;
    
    // Update displays
    const formatter = new Intl.NumberFormat('en-KE', {
        style: 'currency',
        currency: 'KES',
        minimumFractionDigits: 2
    });
    
    document.getElementById('totalEarnings').textContent = formatter.format(totalEarnings).replace('KES', 'KSh');
    document.getElementById('totalDeductions').textContent = formatter.format(totalDeductions).replace('KES', 'KSh');
    document.getElementById('summaryEarnings').textContent = formatter.format(totalEarnings).replace('KES', 'KSh');
    document.getElementById('summaryDeductions').textContent = formatter.format(totalDeductions).replace('KES', 'KSh');
    document.getElementById('netPay').textContent = formatter.format(netPay).replace('KES', 'KSh');
    
    // Update hidden input for net_salary
    document.getElementById('net_salary_hidden').value = netPay.toFixed(2);

    // Update progress bar
    const progressBar = document.getElementById('netPayBar');
    if (progressBar) {
        progressBar.style.width = netPayPercentage.toFixed(1) + '%';
        progressBar.setAttribute('aria-valuenow', netPayPercentage.toFixed(1));
    }
}

function previewPayslip() {
    // Basic validation
    const employeeId = document.getElementById('employee_id').value;
    const basicSalary = document.getElementById('basic_salary').value;
    
    if (!employeeId || !basicSalary) {
        alert('Please select an employee and enter basic salary first.');
        return;
    }
    
    // Get all the payroll data
    const employeeSelect = document.getElementById('employee_id');
    const selectedOption = employeeSelect.selectedOptions[0];
    const employeeName = selectedOption.text.split('(')[0].trim();
    const employeeCode = selectedOption.text.match(/\(([^)]+)\)/)?.[1] || '';
    const position = selectedOption.dataset.position || 'Employee';
    const department = selectedOption.dataset.department || '';
    
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const payDate = document.getElementById('payment_date').value;
    
    const basicSal = parseFloat(document.getElementById('basic_salary').value || 0);
    const overtime = parseFloat(document.getElementById('overtime_amount').value || 0);
    const allowances = parseFloat(document.getElementById('allowances').value || 0);
    const bonuses = parseFloat(document.getElementById('bonuses').value || 0);
    
    const taxDed = parseFloat(document.getElementById('tax_deductions').value || 0);
    const nhifDed = parseFloat(document.getElementById('nhif_deductions').value || 0);
    const nssfDed = parseFloat(document.getElementById('nssf_deductions').value || 0);
    const loanDed = parseFloat(document.getElementById('loan_deductions').value || 0);
    const otherDed = parseFloat(document.getElementById('other_deductions').value || 0);
    
    const totalEarnings = basicSal + overtime + allowances + bonuses;
    const totalDeductions = taxDed + nhifDed + nssfDed + loanDed + otherDed;
    const netPay = totalEarnings - totalDeductions;
    
    // Populate modal with data
    document.getElementById('payslip-employee-name').textContent = employeeName;
    document.getElementById('payslip-employee-code').textContent = employeeCode;
    document.getElementById('payslip-position').textContent = position;
    document.getElementById('payslip-department').textContent = department;
    document.getElementById('payslip-pay-period').textContent = formatDate(startDate) + ' - ' + formatDate(endDate);
    document.getElementById('payslip-pay-date').textContent = formatDate(payDate);
    
    // Earnings
    document.getElementById('payslip-basic-salary').textContent = formatCurrency(basicSal);
    document.getElementById('payslip-overtime').textContent = formatCurrency(overtime);
    document.getElementById('payslip-allowances').textContent = formatCurrency(allowances);
    document.getElementById('payslip-bonuses').textContent = formatCurrency(bonuses);
    document.getElementById('payslip-total-earnings').textContent = formatCurrency(totalEarnings);
    
    // Deductions
    document.getElementById('payslip-tax').textContent = formatCurrency(taxDed);
    document.getElementById('payslip-nhif').textContent = formatCurrency(nhifDed);
    document.getElementById('payslip-nssf').textContent = formatCurrency(nssfDed);
    document.getElementById('payslip-loan').textContent = formatCurrency(loanDed);
    document.getElementById('payslip-other-deductions').textContent = formatCurrency(otherDed);
    document.getElementById('payslip-total-deductions').textContent = formatCurrency(totalDeductions);
    
    // Net pay
    document.getElementById('payslip-net-pay').textContent = formatCurrency(netPay);
    
    // Show modal
    $('#payslipModal').modal('show');
}

function formatCurrency(amount) {
    return 'KSh ' + amount.toLocaleString('en-KE', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function printPayslip() {
    const printContent = document.getElementById('payslip-content').innerHTML;
    const originalContent = document.body.innerHTML;
    
    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;
    location.reload(); // Reload to restore functionality
}

function saveAsDraft() {
    // Set status to draft and submit
    document.getElementById('status_hidden').value = 'draft';
    document.getElementById('payrollForm').submit();
}

function fillTodayDate() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('payment_date').value = today;
}

// Form validation
document.getElementById('payrollForm').addEventListener('submit', function(e) {
    const requiredFields = ['employee_id', 'payroll_period', 'payment_date', 'basic_salary'];
    let isValid = true;
    let errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        const field = document.getElementById(fieldId);
        if (!field.value) {
            errorMessages.push('Please fill in the ' + fieldId.replace('_', ' '));
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Validate basic salary is positive
    const basicSalary = parseFloat(document.getElementById('basic_salary').value || 0);
    if (basicSalary <= 0) {
        errorMessages.push('Basic salary must be greater than zero');
        document.getElementById('basic_salary').classList.add('is-invalid');
        isValid = false;
    }
    
    // Check if pay date is not in the future by more than 30 days
    const payDate = new Date(document.getElementById('payment_date').value);
    const today = new Date();
    const diffDays = Math.ceil((payDate - today) / (1000 * 60 * 60 * 24));
    
    if (diffDays > 30) {
        errorMessages.push('Pay date should not be more than 30 days in the future');
        document.getElementById('payment_date').classList.add('is-invalid');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        
        // Show error message
        let errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
            '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
            '<ul class="mb-0">';
        
        errorMessages.forEach(function(message) {
            errorHtml += '<li>' + message + '</li>';
        });
        
        errorHtml += '</ul>' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span>' +
            '</button>' +
            '</div>';
        
        // Remove existing error alerts
        document.querySelectorAll('.alert-danger').forEach(function(alert) {
            alert.remove();
        });
        
        // Add new alert at top of content
        const content = document.querySelector('.content');
        if (content) {
            content.insertAdjacentHTML('afterbegin', errorHtml);
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        return false;
    }
    
    return true;
});
</script>
@stop
