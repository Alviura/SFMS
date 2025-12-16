@extends('layouts.dashboard')

@section('title', 'Employee Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user mr-2"></i>Employee #{{ $employee->employee_id }} <small class="text-muted">({{ $employee->first_name }} {{ $employee->last_name }})</small></h1>
            <p class="text-muted mb-0">Employee profile, employment details and performance tracking</p>
        </div>
        <div>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Employees
            </a>
            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Employee
            </a>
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

    <!-- Employee Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Years of Service</span>
                    <span class="info-box-number">{{ $employee->date_of_joining ? $employee->date_of_joining->diffInYears() : 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min((($employee->date_of_joining ? $employee->date_of_joining->diffInYears() : 0) / 10) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Years with company
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $employee->employment_type == 'full_time' ? 'success' : ($employee->employment_type == 'part_time' ? 'info' : 'warning') }} elevation-1">
                    <i class="fas fa-{{ $employee->employment_type == 'full_time' ? 'clock' : ($employee->employment_type == 'part_time' ? 'clock-o' : 'file-contract') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Employment Type</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $employee->employment_type == 'full_time' ? 'success' : ($employee->employment_type == 'part_time' ? 'info' : 'warning') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Work arrangement
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $employee->is_active ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $employee->is_active ? 'user-check' : 'user-times' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $employee->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $employee->is_active ? 'success' : 'danger' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Employment status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Salary</span>
                    <span class="info-box-number">
                        @if($employee->salary)
                            KSH {{ number_format($employee->salary, 0) }}
                        @else
                            N/A
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $employee->salary ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current salary
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Employee Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="employeeTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="employment-tab" data-toggle="tab" href="#employment" role="tab" aria-controls="employment" aria-selected="false">
                                <i class="fas fa-briefcase mr-1"></i> Employment Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">
                                <i class="fas fa-address-book mr-1"></i> Contact & Emergency
                            </a>
                        </li>
                        @if($employee->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="employeeTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Personal Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Employee ID</th>
                                                <td><span class="badge badge-primary">{{ $employee->employee_id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Full Name</th>
                                                <td><strong>{{ $employee->first_name }} {{ $employee->last_name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-envelope mr-2 text-primary"></i>Email</th>
                                                <td>
                                                    @if($employee->email)
                                                        <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                <td>
                                                    @if($employee->phone)
                                                        <a href="tel:{{ $employee->phone }}">{{ $employee->phone }}</a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($employee->date_of_birth)
                                            <tr>
                                                <th><i class="fas fa-birthday-cake mr-2 text-warning"></i>Date of Birth</th>
                                                <td>{{ $employee->date_of_birth->format('F d, Y') }} ({{ $employee->date_of_birth->age }} years old)</td>
                                            </tr>
                                            @endif
                                            @if($employee->address)
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Address</th>
                                                <td>{{ $employee->address }}</td>
                                            </tr>
                                            @endif
                                            @if($employee->national_id)
                                            <tr>
                                                <th><i class="fas fa-id-card mr-2 text-secondary"></i>National ID</th>
                                                <td>{{ $employee->national_id }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Employment Details Tab -->
                        <div class="tab-pane fade" id="employment" role="tabpanel" aria-labelledby="employment-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-briefcase mr-2"></i>Employment Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-user-tie mr-2 bg-success"></i>Position & Type</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Job Title:</th>
                                                            <td><strong>{{ $employee->job_title ?? 'Not specified' }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Employment Type:</th>
                                                            <td>
                                                                @if ($employee->employment_type == 'full_time')
                                                                    <span class="badge badge-success">Full Time</span>
                                                                @elseif ($employee->employment_type == 'part_time')
                                                                    <span class="badge badge-info">Part Time</span>
                                                                @elseif ($employee->employment_type == 'contract')
                                                                    <span class="badge badge-warning">Contract</span>
                                                                @else
                                                                    <span class="badge badge-secondary">{{ ucfirst($employee->employment_type ?? 'Not specified') }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                @if($employee->is_active)
                                                                    <span class="badge badge-success">Active</span>
                                                                @else
                                                                    <span class="badge badge-danger">Inactive</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2 bg-info"></i>Employment Timeline</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Start Date:</th>
                                                            <td>{{ $employee->date_of_joining ? $employee->date_of_joining->format('M d, Y') : 'Not recorded' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Years of Service:</th>
                                                            <td><strong>{{ $employee->date_of_joining ? $employee->date_of_joining->diffInYears() : 0 }} years</strong></td>
                                                        </tr>
                                                        @if($employee->contract_end_date)
                                                        <tr>
                                                            <th>Contract End:</th>
                                                            <td>
                                                                {{ $employee->contract_end_date->format('M d, Y') }}
                                                                @if($employee->contract_end_date->isPast())
                                                                    <span class="badge badge-danger ml-2">Expired</span>
                                                                @elseif($employee->contract_end_date->diffInDays() <= 30)
                                                                    <span class="badge badge-warning ml-2">Expiring Soon</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($employee->salary)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-money-bill-wave mr-2"></i>Compensation Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <table class="table table-sm mb-0">
                                                                <tr>
                                                                    <th>Monthly Salary:</th>
                                                                    <td><strong class="text-success">KSH {{ number_format($employee->salary, 2) }}</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Salary Type:</th>
                                                                    <td>{{ ucfirst($employee->salary_type ?? 'Fixed') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Payment Schedule:</th>
                                                                    <td>{{ ucfirst(str_replace('_', ' ', $employee->payment_schedule ?? 'Monthly')) }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="alert alert-info mb-0">
                                                                <h6><i class="fas fa-info-circle mr-2"></i>Salary Information</h6>
                                                                <p class="mb-0">Current monthly salary as of {{ now()->format('M Y') }}. Contact HR for salary history and adjustments.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Emergency Tab -->
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-address-book mr-2"></i>Contact & Emergency Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-phone mr-2 bg-primary"></i>Emergency Contact</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($employee->emergency_contact_name || $employee->emergency_contact_phone)
                                                    <table class="table table-sm mb-0">
                                                        @if($employee->emergency_contact_name)
                                                        <tr>
                                                            <th>Contact Name:</th>
                                                            <td><strong>{{ $employee->emergency_contact_name }}</strong></td>
                                                        </tr>
                                                        @endif
                                                        @if($employee->emergency_contact_phone)
                                                        <tr>
                                                            <th>Contact Phone:</th>
                                                            <td><a href="tel:{{ $employee->emergency_contact_phone }}">{{ $employee->emergency_contact_phone }}</a></td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                    @else
                                                    <p class="text-muted mb-0">No emergency contact information provided.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-university mr-2 bg-success"></i>Bank Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($employee->bank_name || $employee->bank_account)
                                                    <table class="table table-sm mb-0">
                                                        @if($employee->bank_name)
                                                        <tr>
                                                            <th>Bank Name:</th>
                                                            <td><strong>{{ $employee->bank_name }}</strong></td>
                                                        </tr>
                                                        @endif
                                                        @if($employee->bank_account)
                                                        <tr>
                                                            <th>Account Number:</th>
                                                            <td><code>{{ $employee->bank_account }}</code></td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                    @else
                                                    <p class="text-muted mb-0">No banking information provided.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($employee->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Employee Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $employee->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Employee
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Employee Photo & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        Employee Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    @if($employee->photo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $employee->photo) }}" alt="Employee Photo" class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #007bff;">
                    </div>
                    @else
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-user fa-4x text-muted"></i>
                        </div>
                    </div>
                    @endif
                    
                    <h4>{{ $employee->first_name }} {{ $employee->last_name }}</h4>
                    <p class="text-muted">{{ $employee->job_title ?? 'Employee' }}</p>
                    <p>
                        @if($employee->is_active)
                            <span class="badge badge-success">Active Employee</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $employee->employee_id }}</h5>
                                <span class="description-text">EMP ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $employee->date_of_joining ? $employee->date_of_joining->diffInYears() : 0 }}</h5>
                                <span class="description-text">YEARS</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Profile
                    </a>
                </div>
            </div>

            <!-- Employment Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-briefcase mr-1"></i>
                        Employment Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Position:</span>
                        <span class="font-weight-bold">{{ $employee->job_title ?? 'Not specified' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Type:</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Start Date:</span>
                        <span>{{ $employee->date_of_joining ? $employee->date_of_joining->format('M Y') : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Salary:</span>
                        <span class="text-success font-weight-bold">{{ $employee->salary ? 'KSH ' . number_format($employee->salary, 0) : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($employee->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('employee-attendances.create') }}?employee_id={{ $employee->id }}" class="btn btn-info btn-block">
                            <i class="fas fa-clock mr-2"></i> Add Attendance
                        </a>
                        <a href="{{ route('employee-tasks.create') }}?employee_id={{ $employee->id }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tasks mr-2"></i> Assign Task
                        </a>
                        <a href="{{ route('employee-payrolls.create') }}?employee_id={{ $employee->id }}" class="btn btn-success btn-block">
                            <i class="fas fa-money-bill-wave mr-2"></i> Process Payroll
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
