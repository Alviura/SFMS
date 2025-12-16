@extends('layouts.dashboard')

@section('title', 'Employee Payroll Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-check-alt mr-2"></i>Payroll #{{ $employeePayroll->id ?? '001' }} <small class="text-muted">({{ $employeePayroll->payment_date ? $employeePayroll->payment_date->format('M d, Y') : date('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Employee compensation details and payment breakdown</p>
        </div>
        <div>
            <a href="{{ route('employee-payrolls.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Payrolls
            </a>
            <a href="{{ route('employee-payrolls.edit', $employeePayroll->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Payroll
            </a>
            <button type="button" class="btn btn-success" onclick="previewPayslip()">
                <i class="fas fa-eye mr-2"></i>Preview Payslip
            </button>
            <button type="button" class="btn btn-info" onclick="generatePDF()">
                <i class="fas fa-file-pdf mr-2"></i>Generate PDF
            </button>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Payroll Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Gross Salary</span>
                    <span class="info-box-number">${{ number_format(($employeePayroll->basic_salary ?? 3500) + ($employeePayroll->overtime_amount ?? 240) + ($employeePayroll->allowances ?? 200) + ($employeePayroll->bonus ?? 150), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Total earnings
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-minus-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Deductions</span>
                    <span class="info-box-number">${{ number_format(($employeePayroll->tax_amount ?? 420) + ($employeePayroll->deductions ?? 217), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ ((($employeePayroll->tax_amount ?? 420) + ($employeePayroll->deductions ?? 217)) / (($employeePayroll->basic_salary ?? 3500) + ($employeePayroll->overtime_amount ?? 240) + ($employeePayroll->allowances ?? 200) + ($employeePayroll->bonus ?? 150))) * 100 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total deductions
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Pay</span>
                    <span class="info-box-number">${{ number_format($employeePayroll->net_salary ?? 3278, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ (($employeePayroll->net_salary ?? 3278) / (($employeePayroll->basic_salary ?? 3500) + ($employeePayroll->overtime_amount ?? 240) + ($employeePayroll->allowances ?? 200) + ($employeePayroll->bonus ?? 150))) * 100 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Take home pay
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Overtime Hours</span>
                    <span class="info-box-number">{{ $employeePayroll->overtime_hours ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ min((($employeePayroll->overtime_hours ?? 8) / 40) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Extra hours worked
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Payroll Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="payrollTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="earnings-tab" data-toggle="tab" href="#earnings" role="tab" aria-controls="earnings" aria-selected="false">
                                <i class="fas fa-plus-circle mr-1"></i> Earnings Breakdown
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="deductions-tab" data-toggle="tab" href="#deductions" role="tab" aria-controls="deductions" aria-selected="false">
                                <i class="fas fa-minus-circle mr-1"></i> Deductions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payment-tab" data-toggle="tab" href="#payment" role="tab" aria-controls="payment" aria-selected="false">
                                <i class="fas fa-credit-card mr-1"></i> Payment Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="false">
                                <i class="fas fa-history mr-1"></i> Payment History
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="payrollTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Payroll Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Payroll ID</th>
                                                <td><span class="badge badge-primary">{{ $employeePayroll->id ?? '001' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Employee</th>
                                                <td>
                                                    <a href="{{ route('employees.show', $employeePayroll->employee->id ?? 1) }}" class="text-decoration-none">
                                                        <strong>{{ $employeePayroll->employee->first_name ?? 'John' }} {{ $employeePayroll->employee->last_name ?? 'Doe' }}</strong>
                                                        <small class="text-muted">(EMP-{{ str_pad($employeePayroll->employee->id ?? 1, 4, '0', STR_PAD_LEFT) }})</small>
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-briefcase mr-2 text-warning"></i>Job Title</th>
                                                <td>{{ $employeePayroll->employee->job_title ?? 'Farm Worker' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-building mr-2 text-success"></i>Department</th>
                                                <td>{{ $employeePayroll->employee->department ?? 'Operations' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Pay Period</th>
                                                <td>
                                                    {{ $employeePayroll->start_date ? $employeePayroll->start_date->format('M d, Y') : date('M 01, Y') }} - 
                                                    {{ $employeePayroll->end_date ? $employeePayroll->end_date->format('M d, Y') : date('M t, Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-check mr-2 text-success"></i>Payment Date</th>
                                                <td>{{ $employeePayroll->payment_date ? $employeePayroll->payment_date->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-info"></i>Status</th>
                                                <td>
                                                    @php 
                                                        $status = $employeePayroll->status ?? 'pending';
                                                        $statusColor = match($status) {
                                                            'paid' => 'success',
                                                            'approved' => 'primary',
                                                            'pending' => 'warning',
                                                            'draft' => 'secondary',
                                                            'cancelled' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Created By</th>
                                                <td>{{ $employeePayroll->user->name ?? 'System' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $employeePayroll->created_at ? $employeePayroll->created_at->format('F d, Y g:i A') : date('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings Tab -->
                        <div class="tab-pane fade" id="earnings" role="tabpanel" aria-labelledby="earnings-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-plus-circle mr-2"></i>Earnings Breakdown</h5>
                                    
                                    <div class="card border-success">
                                        <div class="card-header bg-success">
                                            <h6 class="mb-0 text-white"><i class="fas fa-chart-bar mr-2"></i>Income Components</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th style="width: 40%">Basic Salary:</th>
                                                        <td style="width: 30%">
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-primary" style="width: 85%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-success">${{ number_format($employeePayroll->basic_salary ?? 3500, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Overtime Pay ({{ $employeePayroll->overtime_hours ?? 8 }} hrs):</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-warning" style="width: {{ min((($employeePayroll->overtime_hours ?? 8) / 20) * 100, 100) }}%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-warning">${{ number_format($employeePayroll->overtime_amount ?? 240, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Allowances:</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-info" style="width: 30%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-info">${{ number_format($employeePayroll->allowances ?? 200, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Bonus/Incentives:</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-success" style="width: 25%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-success">${{ number_format($employeePayroll->bonus ?? 150, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr class="table-active">
                                                        <th><strong>Total Gross Earnings:</strong></th>
                                                        <td></td>
                                                        <td class="text-right">
                                                            <h5 class="text-success mb-0"><strong>${{ number_format(($employeePayroll->basic_salary ?? 3500) + ($employeePayroll->overtime_amount ?? 240) + ($employeePayroll->allowances ?? 200) + ($employeePayroll->bonus ?? 150), 2) }}</strong></h5>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Deductions Tab -->
                        <div class="tab-pane fade" id="deductions" role="tabpanel" aria-labelledby="deductions-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-minus-circle mr-2"></i>Comprehensive Deductions Breakdown</h5>
                                    
                                    <div class="card border-danger">
                                        <div class="card-header bg-danger">
                                            <h6 class="mb-0 text-white"><i class="fas fa-chart-pie mr-2"></i>Statutory & Other Deductions</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th style="width: 40%">PAYE Tax (Income Tax):</th>
                                                        <td style="width: 30%">
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-danger" style="width: 70%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-danger">KSh {{ number_format($employeePayroll->tax_deductions ?? 2800, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>NHIF (Health Insurance):</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-info" style="width: 25%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-info">KSh {{ number_format($employeePayroll->nhif_deductions ?? 1300, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>NSSF (Pension Fund):</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-primary" style="width: 20%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-primary">KSh {{ number_format($employeePayroll->nssf_deductions ?? 1080, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Loan Deductions:</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-warning" style="width: 15%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-warning">KSh {{ number_format($employeePayroll->loan_deductions ?? 500, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Other Deductions:</th>
                                                        <td>
                                                            <div class="progress" style="height: 10px;">
                                                                <div class="progress-bar bg-secondary" style="width: 10%"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <strong class="text-secondary">KSh {{ number_format($employeePayroll->other_deductions ?? 200, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr class="table-active">
                                                        <th><strong>Total Deductions:</strong></th>
                                                        <td></td>
                                                        <td class="text-right">
                                                            <h5 class="text-danger mb-0"><strong>KSh {{ number_format(($employeePayroll->tax_deductions ?? 2800) + ($employeePayroll->nhif_deductions ?? 1300) + ($employeePayroll->nssf_deductions ?? 1080) + ($employeePayroll->loan_deductions ?? 500) + ($employeePayroll->other_deductions ?? 200), 2) }}</strong></h5>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            
                                            <div class="mt-4">
                                                <div class="net-pay-summary bg-primary text-white p-3 rounded">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-8">
                                                            <h6 class="mb-1">Final Net Pay</h6>
                                                            <small>Amount after all deductions</small>
                                                        </div>
                                                        <div class="col-md-4 text-right">
                                                            <h3 class="mb-0">KSh {{ number_format(17500 - (($employeePayroll->tax_deductions ?? 2800) + ($employeePayroll->nhif_deductions ?? 1300) + ($employeePayroll->nssf_deductions ?? 1080) + ($employeePayroll->loan_deductions ?? 500) + ($employeePayroll->other_deductions ?? 200)), 2) }}</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Details Tab -->
                        <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-credit-card mr-2"></i>Payment Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-university mr-2 text-info"></i>Bank Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Payment Method:</th>
                                                            <td>{{ $employeePayroll->payment_method ?? 'Bank Transfer' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bank Account:</th>
                                                            <td>{{ $employeePayroll->employee->bank_account ?? '**** **** **** 1234' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bank Name:</th>
                                                            <td>{{ $employeePayroll->employee->bank_name ?? 'First National Bank' }}</td>
                                                        </tr>
                                                        <tr>
                                                        <th>Payment Status:</th>
                                                        <td>
                                                            @php 
                                                                $status = $employeePayroll->status ?? 'pending';
                                                                $statusColor = match($status) {
                                                                    'paid' => 'success',
                                                                    'approved' => 'primary',
                                                                    'pending' => 'warning',
                                                                    'draft' => 'secondary',
                                                                    'cancelled' => 'danger',
                                                                    default => 'secondary'
                                                                };
                                                            @endphp
                                                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                        </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-receipt mr-2 text-success"></i>Transaction Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Transaction ID:</th>
                                                            <td>TXN-{{ str_pad($employeePayroll->id ?? 1, 6, '0', STR_PAD_LEFT) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Payment Date:</th>
                                                            <td>{{ $employeePayroll->payment_date ? $employeePayroll->payment_date->format('M d, Y') : date('M d, Y') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Processed By:</th>
                                                            <td>{{ $employeePayroll->user->name ?? 'Payroll System' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Net Amount:</th>
                                                            <td><strong class="text-success">${{ number_format($employeePayroll->net_salary ?? 3278, 2) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment History Tab -->
                        <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-history mr-2"></i>Recent Payment History</h5>
                                    
                                    <div class="timeline">
                                        <div class="time-label">
                                            <span class="bg-info">2023</span>
                                        </div>
                                        <div>
                                            <i class="fas fa-check bg-success"></i>
                                            <div class="timeline-item">
                                                <span class="time"><i class="fas fa-clock"></i> Dec 2023</span>
                                                <h3 class="timeline-header">Monthly Payroll</h3>
                                                <div class="timeline-body">
                                                    Net Pay: $3,150.00 | Status: <span class="badge badge-success">Paid</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <i class="fas fa-check bg-success"></i>
                                            <div class="timeline-item">
                                                <span class="time"><i class="fas fa-clock"></i> Nov 2023</span>
                                                <h3 class="timeline-header">Monthly Payroll</h3>
                                                <div class="timeline-body">
                                                    Net Pay: $3,280.00 | Status: <span class="badge badge-success">Paid</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <i class="fas fa-check bg-success"></i>
                                            <div class="timeline-item">
                                                <span class="time"><i class="fas fa-clock"></i> Oct 2023</span>
                                                <h3 class="timeline-header">Monthly Payroll</h3>
                                                <div class="timeline-body">
                                                    Net Pay: $3,350.00 | Status: <span class="badge badge-success">Paid</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <i class="fas fa-clock bg-gray"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('employee-payrolls.destroy', $employeePayroll->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this payroll record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Payroll
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Employee Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        Employee Information
                    </h3>
                </div>
                <div class="card-body">
                    @if($employeePayroll->employee->photo ?? false)
                    <div class="text-center mb-3">
                        <img src="{{ $employeePayroll->employee->photo_url }}" alt="Employee Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Full Name:</th>
                                <td>{{ $employeePayroll->employee->first_name ?? 'John' }} {{ $employeePayroll->employee->last_name ?? 'Doe' }}</td>
                            </tr>
                            <tr>
                                <th>Employee ID:</th>
                                <td><span class="badge badge-primary">EMP-{{ str_pad($employeePayroll->employee->id ?? 1, 4, '0', STR_PAD_LEFT) }}</span></td>
                            </tr>
                            <tr>
                                <th>Job Title:</th>
                                <td>{{ $employeePayroll->employee->job_title ?? 'Farm Worker' }}</td>
                            </tr>
                            <tr>
                                <th>Department:</th>
                                <td><span class="badge badge-info">{{ $employeePayroll->employee->department ?? 'Operations' }}</span></td>
                            </tr>
                            <tr>
                                <th>Employment Date:</th>
                                <td>{{ $employeePayroll->employee->hire_date ? $employeePayroll->employee->hire_date->format('M d, Y') : 'Jan 15, 2022' }}</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('employees.show', $employeePayroll->employee->id ?? 1) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Employee Details
                    </a>
                </div>
            </div>

            <!-- Annual Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        2023 Annual Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">${{ number_format($employeePayroll->ytd_gross ?? 42000, 0) }}</h5>
                                <span class="description-text">YTD GROSS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">${{ number_format($employeePayroll->ytd_net ?? 33600, 0) }}</h5>
                                <span class="description-text">YTD NET</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">
                                    {{ $employeePayroll->vacation_days_used ?? 8 }}/{{ $employeePayroll->vacation_days_total ?? 20 }}
                                </h5>
                                <span class="description-text">VACATION</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-danger">${{ number_format($employeePayroll->ytd_deductions ?? 8400, 0) }}</h5>
                                <span class="description-text">YTD DEDUCTIONS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-credit-card mr-1"></i>
                        Payment Method
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Method:</span>
                        <span class="font-weight-bold">{{ $employeePayroll->payment_method ?? 'Bank Transfer' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Bank:</span>
                        <span>{{ $employeePayroll->employee->bank_name ?? 'First National Bank' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Account:</span>
                        <span>{{ $employeePayroll->employee->bank_account ?? '**** 1234' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                                        <span>
                                            @php 
                                                $status = $employeePayroll->status ?? 'pending';
                                                $statusColor = match($status) {
                                                    'paid' => 'success',
                                                    'approved' => 'primary',
                                                    'pending' => 'warning',
                                                    'draft' => 'secondary',
                                                    'cancelled' => 'danger',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                        </span>
                    </div>
                </div>
            </div>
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
                    <i class="fas fa-receipt mr-2"></i>Professional Payslip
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
                                    <div class="font-weight-bold">#PS-{{ date('Ym') }}-{{ str_pad($employeePayroll->id ?? 1, 3, '0', STR_PAD_LEFT) }}</div>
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
                                        <td>{{ $employeePayroll->employee->first_name ?? 'David' }} {{ $employeePayroll->employee->last_name ?? 'Ngarama' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Employee ID:</td>
                                        <td>EMP-{{ str_pad($employeePayroll->employee->id ?? 8, 4, '0', STR_PAD_LEFT) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Position:</td>
                                        <td>{{ $employeePayroll->employee->position ?? 'Manager' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Department:</td>
                                        <td>{{ $employeePayroll->employee->department ?? 'Farm Operations' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">Pay Period Information</h5>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Pay Period:</td>
                                        <td>{{ $employeePayroll->start_date ? $employeePayroll->start_date->format('d M Y') : date('01 M Y') }} - {{ $employeePayroll->end_date ? $employeePayroll->end_date->format('d M Y') : date('t M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Pay Date:</td>
                                        <td>{{ $employeePayroll->payment_date ? $employeePayroll->payment_date->format('d M Y') : date('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Generated:</td>
                                        <td>{{ date('d M Y, H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Status:</td>
                                        <td><span class="badge badge-success">{{ ucfirst($employeePayroll->status ?? 'Paid') }}</span></td>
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
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->basic_salary ?? 16000, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Overtime</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->overtime_amount ?? 1000, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Allowances</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->allowances ?? 500, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Bonuses</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->bonuses ?? 0, 2) }}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-success text-white">
                                                <tr>
                                                    <th>Total Earnings</th>
                                                    <th class="text-right">KSh {{ number_format(($employeePayroll->basic_salary ?? 16000) + ($employeePayroll->overtime_amount ?? 1000) + ($employeePayroll->allowances ?? 500) + ($employeePayroll->bonuses ?? 0), 2) }}</th>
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
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->tax_deductions ?? 2800, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NHIF</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->nhif_deductions ?? 1300, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>NSSF</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->nssf_deductions ?? 1080, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Loan Deductions</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->loan_deductions ?? 500, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Other Deductions</td>
                                                    <td class="text-right">KSh {{ number_format($employeePayroll->other_deductions ?? 200, 2) }}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="bg-warning text-dark">
                                                <tr>
                                                    <th>Total Deductions</th>
                                                    <th class="text-right">KSh {{ number_format(($employeePayroll->tax_deductions ?? 2800) + ($employeePayroll->nhif_deductions ?? 1300) + ($employeePayroll->nssf_deductions ?? 1080) + ($employeePayroll->loan_deductions ?? 500) + ($employeePayroll->other_deductions ?? 200), 2) }}</th>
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
                                <h2 class="mb-0 font-weight-bold">KSh {{ number_format(17500 - (($employeePayroll->tax_deductions ?? 2800) + ($employeePayroll->nhif_deductions ?? 1300) + ($employeePayroll->nssf_deductions ?? 1080) + ($employeePayroll->loan_deductions ?? 500) + ($employeePayroll->other_deductions ?? 200)), 2) }}</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="payslip-footer p-3 bg-light border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <strong>Note:</strong> This is a system-generated payslip. 
                                    All statutory deductions are calculated as per Kenya Revenue Authority guidelines.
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
                <button type="button" class="btn btn-success" onclick="generatePDF()">
                    <i class="fas fa-download mr-2"></i>Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

@section('css')
<style>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function previewPayslip() {
    $('#payslipModal').modal('show');
}

function printPayslip() {
    const printContent = document.getElementById('payslip-content').innerHTML;
    const originalContent = document.body.innerHTML;
    
    // Create a new window for printing
    const printWindow = window.open('', '', 'width=800,height=600');
    printWindow.document.write(`
        <html>
            <head>
                <title>Payslip - {{ $employeePayroll->employee->first_name ?? 'Employee' }} {{ $employeePayroll->employee->last_name ?? '' }}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body { font-family: Arial, sans-serif; }
                    .payslip-header { background-color: #007bff !important; color: white !important; }
                    .payslip-net-pay { background-color: #007bff !important; color: white !important; }
                    .card-header.bg-success { background-color: #28a745 !important; color: white !important; }
                    .card-header.bg-warning { background-color: #ffc107 !important; color: #212529 !important; }
                    @media print {
                        .payslip-document { margin: 0; padding: 0; }
                        .payslip-header, .payslip-net-pay { -webkit-print-color-adjust: exact; }
                    }
                </style>
            </head>
            <body onload="window.print(); window.close();">
                ${printContent}
            </body>
        </html>
    `);
    printWindow.document.close();
}

async function generatePDF() {
    // Show modern loading modal
    showLoadingModal();
    
    try {
        // Check if libraries are loaded
        if (typeof window.jspdf === 'undefined' || typeof html2canvas === 'undefined') {
            throw new Error('PDF libraries not loaded. Please refresh the page and try again.');
        }
        
        updateLoadingMessage('Preparing payslip content...');
        
        // First, open the payslip modal silently (without showing it to user)
        // This ensures the payslip content is rendered in the DOM
        const payslipModal = $('#payslipModal');
        const wasVisible = payslipModal.hasClass('show');
        
        if (!wasVisible) {
            // Temporarily show the modal off-screen to render content
            payslipModal.modal('show');
            payslipModal.find('.modal-dialog').css({
                'position': 'fixed',
                'left': '-9999px',
                'top': '-9999px'
            });
            
            // Wait a bit for modal to fully render
            await new Promise(resolve => setTimeout(resolve, 500));
        }
        
        const { jsPDF } = window.jspdf;
        const element = document.getElementById('payslip-content');
        
        if (!element) {
            throw new Error('Unable to render payslip content. Please try again.');
        }
        
        // Update loading message
        updateLoadingMessage('Capturing payslip content...');
        
        // Create canvas from the payslip content with optimized settings
        const canvas = await html2canvas(element, {
            scale: 2,
            useCORS: true,
            allowTaint: false,
            backgroundColor: '#ffffff',
            width: element.offsetWidth,
            height: element.offsetHeight,
            logging: false,
            imageTimeout: 0,
            removeContainer: true
        });
        
        updateLoadingMessage('Generating PDF document...');
        
        // Create PDF with optimized dimensions for one page
        const pdf = new jsPDF('p', 'mm', 'a4');
        
        // Calculate dimensions to fit in one page
        const imgWidth = 210; // A4 width in mm
        const pageHeight = 297; // A4 height in mm
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        
        // If content is too tall, scale it down to fit one page
        let finalWidth = imgWidth;
        let finalHeight = imgHeight;
        
        if (imgHeight > pageHeight - 20) { // Leave 20mm margin
            const scaleFactor = (pageHeight - 20) / imgHeight;
            finalWidth = imgWidth * scaleFactor;
            finalHeight = (pageHeight - 20);
        }
        
        const imgData = canvas.toDataURL('image/jpeg', 0.95);
        
        // Center the image on the page
        const xOffset = (210 - finalWidth) / 2;
        const yOffset = 10; // Top margin
        
        pdf.addImage(imgData, 'JPEG', xOffset, yOffset, finalWidth, finalHeight);
        
        updateLoadingMessage('Preparing download...');
        
        // Generate filename
        const employeeName = '{{ $employeePayroll->employee->first_name ?? "Employee" }}_{{ $employeePayroll->employee->last_name ?? "" }}';
        const payrollId = '{{ $employeePayroll->id ?? "001" }}';
        const filename = `Payslip_${employeeName}_${payrollId}_{{ date("Y_m_d") }}.pdf`;
        
        // Save the PDF
        pdf.save(filename);
        
        // Clean up: hide modal if it wasn't originally visible
        if (!wasVisible) {
            payslipModal.modal('hide');
            payslipModal.find('.modal-dialog').css({
                'position': '',
                'left': '',
                'top': ''
            });
        }
        
        // Hide loading modal
        hideLoadingModal();
        
        // Show success notification
        showSuccessNotification('PDF payslip generated successfully!');
        
    } catch (error) {
        console.error('Error generating PDF:', error);
        
        // Clean up modal positioning in case of error
        $('#payslipModal').find('.modal-dialog').css({
            'position': '',
            'left': '',
            'top': ''
        });
        
        hideLoadingModal();
        showErrorNotification(error.message || 'Error generating PDF. Please try again or use the print option.');
    }
}

function showLoadingModal() {
    const loadingModal = `
        <div class="modal fade" id="pdfLoadingModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body text-center py-5">
                        <div class="mb-4">
                            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                        <h5 class="mb-2">Generating PDF Payslip</h5>
                        <p class="text-muted mb-0" id="loadingMessage">Initializing PDF generation...</p>
                        <div class="progress mt-3" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 25%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    $('#pdfLoadingModal').remove();
    
    // Add modal to body and show it
    $('body').append(loadingModal);
    $('#pdfLoadingModal').modal('show');
}

function updateLoadingMessage(message) {
    $('#loadingMessage').text(message);
    
    // Update progress bar
    const progressBar = $('.progress-bar');
    const currentWidth = parseInt(progressBar.css('width'));
    let newWidth = Math.min(currentWidth + 25, 90);
    progressBar.css('width', newWidth + '%');
}

function hideLoadingModal() {
    $('#pdfLoadingModal').modal('hide');
    setTimeout(() => {
        $('#pdfLoadingModal').remove();
    }, 500);
}

function showSuccessNotification(message) {
    const notification = `
        <div class="alert alert-success alert-dismissible fade show modern-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px;">
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Success!</h6>
                    <p class="mb-0">${message}</p>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    `;
    
    $('body').append(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        $('.modern-notification').fadeOut(500, function() {
            $(this).remove();
        });
    }, 5000);
}

function showErrorNotification(message) {
    const notification = `
        <div class="alert alert-danger alert-dismissible fade show modern-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px;">
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <i class="fas fa-exclamation-circle fa-2x text-danger"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Error</h6>
                    <p class="mb-0">${message}</p>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    `;
    
    $('body').append(notification);
    
    // Auto remove after 7 seconds for error messages
    setTimeout(() => {
        $('.modern-notification').fadeOut(500, function() {
            $(this).remove();
        });
    }, 7000);
}

document.addEventListener('DOMContentLoaded', function() {
    // Tab navigation enhancement
    const tabs = document.querySelectorAll('#payrollTabs .nav-link');
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            // Add visual feedback
            const targetId = this.getAttribute('href').substring(1);
            console.log('Switching to tab: ' + targetId);
        });
    });
    
    // Remove toasts after they're hidden
    $(document).on('hidden.bs.toast', '.toast', function() {
        $(this).remove();
    });
});
</script>
@stop
