@extends('layouts.dashboard')

@section('title', 'Attendance Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-clock mr-2"></i>Attendance Record #{{ $attendance->id }} <small class="text-muted">({{ $attendance->attendance_date ? $attendance->attendance_date->format('M d, Y') : 'No Date' }})</small></h1>
            <p class="text-muted mb-0">Employee attendance tracking and time management information</p>
        </div>
        <div>
            <a href="{{ route('employee-attendances.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Attendance
            </a>
            <a href="{{ route('employee-attendances.edit', $attendance) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Record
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

    <!-- Attendance Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-sign-in-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Check In Time</span>
                    <span class="info-box-number">{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('g:i A') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Start of workday
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-sign-out-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Check Out Time</span>
                    <span class="info-box-number">{{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('g:i A') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $attendance->check_out_time ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        End of workday
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : 'danger') }} elevation-1">
                    <i class="fas fa-{{ $attendance->status == 'present' ? 'user-check' : ($attendance->status == 'late' ? 'user-clock' : 'user-times') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Attendance Status</span>
                    <span class="info-box-number">{{ ucfirst($attendance->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : 'danger') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Daily status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-hourglass-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Hours Worked</span>
                    <span class="info-box-number">
                        @if($attendance->check_in_time && $attendance->check_out_time)
                            {{ number_format(\Carbon\Carbon::parse($attendance->check_in_time)->diffInHours(\Carbon\Carbon::parse($attendance->check_out_time)), 1) }}h
                        @else
                            N/A
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ ($attendance->check_in_time && $attendance->check_out_time) ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total duration
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Attendance Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="attendanceTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="timing-tab" data-toggle="tab" href="#timing" role="tab" aria-controls="timing" aria-selected="false">
                                <i class="fas fa-clock mr-1"></i> Time Tracking
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="employee-tab" data-toggle="tab" href="#employee" role="tab" aria-controls="employee" aria-selected="false">
                                <i class="fas fa-user mr-1"></i> Employee Info
                            </a>
                        </li>
                        @if($attendance->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="attendanceTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Attendance Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $attendance->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Employee</th>
                                                <td>
                                                    <a href="{{ route('employees.show', $attendance->employee) }}" class="text-decoration-none">
                                                        <strong>{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</strong>
                                                        ({{ $attendance->employee->employee_id }})
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Attendance Date</th>
                                                <td>{{ $attendance->attendance_date ? $attendance->attendance_date->format('F d, Y') . ' (' . $attendance->attendance_date->diffForHumans() . ')' : 'No date recorded' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-check mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : ($attendance->status == 'absent' ? 'danger' : ($attendance->status == 'half_day' ? 'info' : 'secondary'))) }}">
                                                        {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-sign-in-alt mr-2 text-primary"></i>Check In</th>
                                                <td>{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('g:i A') : 'Not recorded' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-sign-out-alt mr-2 text-info"></i>Check Out</th>
                                                <td>{{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('g:i A') : 'Not recorded' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $attendance->creator->name ?? 'System' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $attendance->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $attendance->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Time Tracking Tab -->
                        <div class="tab-pane fade" id="timing" role="tabpanel" aria-labelledby="timing-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-clock mr-2"></i>Time Tracking Analysis</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-stopwatch mr-2"></i>Time Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Check In Time:</th>
                                                            <td>
                                                                @if($attendance->check_in_time)
                                                                    <strong class="text-success">{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('g:i A') }}</strong>
                                                                    <br><small class="text-muted">{{ \Carbon\Carbon::parse($attendance->check_in_time)->format('l, F j, Y') }}</small>
                                                                @else
                                                                    <span class="text-muted">Not recorded</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Check Out Time:</th>
                                                            <td>
                                                                @if($attendance->check_out_time)
                                                                    <strong class="text-primary">{{ \Carbon\Carbon::parse($attendance->check_out_time)->format('g:i A') }}</strong>
                                                                    <br><small class="text-muted">{{ \Carbon\Carbon::parse($attendance->check_out_time)->format('l, F j, Y') }}</small>
                                                                @else
                                                                    <span class="text-muted">Not recorded</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Hours:</th>
                                                            <td>
                                                                @if($attendance->check_in_time && $attendance->check_out_time)
                                                                    @php
                                                                        $checkIn = \Carbon\Carbon::parse($attendance->check_in_time);
                                                                        $checkOut = \Carbon\Carbon::parse($attendance->check_out_time);
                                                                        $totalHours = $checkIn->diffInHours($checkOut);
                                                                        $totalMinutes = $checkIn->diffInMinutes($checkOut) % 60;
                                                                    @endphp
                                                                    <strong class="text-info">{{ $totalHours }}h {{ $totalMinutes }}m</strong>
                                                                    @if($totalHours >= 8)
                                                                        <span class="badge badge-success ml-2">Full Day</span>
                                                                    @elseif($totalHours >= 4)
                                                                        <span class="badge badge-info ml-2">Half Day</span>
                                                                    @else
                                                                        <span class="badge badge-warning ml-2">Short Day</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Cannot calculate</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Performance Analysis</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Punctuality:</th>
                                                            <td>
                                                                @if($attendance->check_in_time)
                                                                    @php
                                                                        $checkInTime = \Carbon\Carbon::parse($attendance->check_in_time);
                                                                        $standardStart = \Carbon\Carbon::parse('08:00:00');
                                                                        $standardStart->setDate($checkInTime->year, $checkInTime->month, $checkInTime->day);
                                                                    @endphp
                                                                    @if($checkInTime <= $standardStart)
                                                                        <span class="badge badge-success">On Time</span>
                                                                    @elseif($checkInTime <= $standardStart->copy()->addMinutes(15))
                                                                        <span class="badge badge-warning">Late ({{ $checkInTime->diffInMinutes($standardStart) }}min)</span>
                                                                    @else
                                                                        <span class="badge badge-danger">Very Late ({{ $checkInTime->diffInMinutes($standardStart) }}min)</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">N/A</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Day Status:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : 'danger') }}">
                                                                    {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Record Date:</th>
                                                            <td>{{ $attendance->attendance_date ? $attendance->attendance_date->format('M d, Y') : 'Not specified' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Employee Info Tab -->
                        <div class="tab-pane fade" id="employee" role="tabpanel" aria-labelledby="employee-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-user mr-2"></i>Employee Information</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-id-badge mr-2"></i>Employee Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Employee ID:</th>
                                                            <td><span class="badge badge-primary">{{ $attendance->employee->employee_id }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Full Name:</th>
                                                            <td><strong>{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Job Title:</th>
                                                            <td>{{ $attendance->employee->job_title ?? 'Not specified' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Employment Type:</th>
                                                            <td>{{ ucfirst(str_replace('_', ' ', $attendance->employee->employment_type)) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Contact:</th>
                                                            <td>
                                                                @if($attendance->employee->phone)
                                                                    <a href="tel:{{ $attendance->employee->phone }}">{{ $attendance->employee->phone }}</a>
                                                                @else
                                                                    <span class="text-muted">Not available</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="text-center">
                                                        @if($attendance->employee->photo)
                                                            <img src="{{ asset('storage/' . $attendance->employee->photo) }}" alt="Employee Photo" class="img-fluid rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                                                        @else
                                                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                                                <i class="fas fa-user fa-3x text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <br>
                                                        <a href="{{ route('employees.show', $attendance->employee) }}" class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye mr-1"></i> View Profile
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($attendance->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Attendance Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $attendance->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('employee-attendances.destroy', $attendance) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this attendance record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Record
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
                <div class="card-body text-center">
                    @if($attendance->employee->photo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $attendance->employee->photo) }}" alt="Employee Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <h5>{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</h5>
                    <p class="text-muted">{{ $attendance->employee->job_title ?? 'Employee' }}</p>
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Employee ID:</th>
                                <td><span class="badge badge-primary">{{ $attendance->employee->employee_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Position:</th>
                                <td>{{ $attendance->employee->job_title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $attendance->employee->employment_type)) }}</span></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($attendance->employee->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('employees.show', $attendance->employee) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Employee Details
                    </a>
                </div>
            </div>

            <!-- Attendance Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Attendance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $attendance->attendance_date ? $attendance->attendance_date->format('d') : '--' }}</h5>
                                <span class="description-text">DAY</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $attendance->attendance_date ? $attendance->attendance_date->diffInDays() : '--' }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $attendance->status == 'present' ? 'success' : 'danger' }}">
                                    <i class="fas fa-{{ $attendance->status == 'present' ? 'check' : 'times' }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-success">
                                    @if($attendance->check_in_time && $attendance->check_out_time)
                                        {{ number_format(\Carbon\Carbon::parse($attendance->check_in_time)->diffInHours(\Carbon\Carbon::parse($attendance->check_out_time)), 1) }}
                                    @else
                                        0
                                    @endif
                                </h5>
                                <span class="description-text">HOURS</span>
                            </div>
                        </div>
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
                        <a href="{{ route('employee-attendances.create') }}?employee_id={{ $attendance->employee->id }}" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Attendance
                        </a>
                        <a href="{{ route('employee-tasks.create') }}?employee_id={{ $attendance->employee->id }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tasks mr-2"></i> Assign Task
                        </a>
                        <a href="{{ route('employee-attendances.index') }}?employee_id={{ $attendance->employee->id }}" class="btn btn-success btn-block">
                            <i class="fas fa-history mr-2"></i> Attendance History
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
