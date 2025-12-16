@extends('layouts.dashboard')

@section('title', 'Task Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tasks mr-2"></i>Task #{{ $employeeTask->id }} <small class="text-muted">({{ $employeeTask->task_title }})</small></h1>
            <p class="text-muted mb-0">Employee task assignment, progress tracking and completion management</p>
        </div>
        <div>
            <a href="{{ route('employee-tasks.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Tasks
            </a>
            <a href="{{ route('employee-tasks.edit', $employeeTask) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Task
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

    <!-- Task Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-plus"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Assigned Date</span>
                    <span class="info-box-number">{{ $employeeTask->assigned_date ? $employeeTask->assigned_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Task assignment
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Due Date</span>
                    <span class="info-box-number">{{ $employeeTask->due_date ? $employeeTask->due_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $employeeTask->due_date ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Target completion
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : ($employeeTask->status == 'overdue' ? 'danger' : 'secondary')) }} elevation-1">
                    <i class="fas fa-{{ $employeeTask->status == 'completed' ? 'check-circle' : ($employeeTask->status == 'in_progress' ? 'spinner' : ($employeeTask->status == 'overdue' ? 'exclamation-triangle' : 'clock')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Task Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $employeeTask->status)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : ($employeeTask->status == 'overdue' ? 'danger' : 'secondary')) }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $employeeTask->priority == 'high' ? 'danger' : ($employeeTask->priority == 'medium' ? 'warning' : 'success') }} elevation-1">
                    <i class="fas fa-{{ $employeeTask->priority == 'high' ? 'exclamation' : ($employeeTask->priority == 'medium' ? 'minus' : 'arrow-down') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Priority Level</span>
                    <span class="info-box-number">{{ ucfirst($employeeTask->priority) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $employeeTask->priority == 'high' ? 'danger' : ($employeeTask->priority == 'medium' ? 'warning' : 'success') }}" style="width: {{ $employeeTask->priority == 'high' ? '100' : ($employeeTask->priority == 'medium' ? '70' : '40') }}%"></div>
                    </div>
                    <span class="progress-description">
                        Task priority
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Task Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="taskTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-list mr-1"></i> Task Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="progress-tab" data-toggle="tab" href="#progress" role="tab" aria-controls="progress" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Progress Tracking
                            </a>
                        </li>
                        @if($employeeTask->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="taskTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Task Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Task ID</th>
                                                <td><span class="badge badge-primary">{{ $employeeTask->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-heading mr-2 text-info"></i>Task Title</th>
                                                <td><strong>{{ $employeeTask->task_title }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-success"></i>Assigned To</th>
                                                <td>
                                                    <a href="{{ route('employees.show', $employeeTask->employee) }}" class="text-decoration-none">
                                                        <strong>{{ $employeeTask->employee->first_name }} {{ $employeeTask->employee->last_name }}</strong>
                                                        ({{ $employeeTask->employee->employee_id }})
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-plus mr-2 text-primary"></i>Assigned Date</th>
                                                <td>{{ $employeeTask->assigned_date ? $employeeTask->assigned_date->format('F d, Y') . ' (' . $employeeTask->assigned_date->diffForHumans() . ')' : 'Not specified' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-check mr-2 text-warning"></i>Due Date</th>
                                                <td>
                                                    @if($employeeTask->due_date)
                                                        {{ $employeeTask->due_date->format('F d, Y') }}
                                                        @if($employeeTask->due_date->isPast() && $employeeTask->status != 'completed')
                                                            <span class="badge badge-danger ml-2">Overdue</span>
                                                        @elseif($employeeTask->due_date->diffInDays() <= 3 && $employeeTask->status != 'completed')
                                                            <span class="badge badge-warning ml-2">Due Soon</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tasks mr-2 text-info"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : ($employeeTask->status == 'overdue' ? 'danger' : 'secondary')) }}">
                                                        {{ ucfirst(str_replace('_', ' ', $employeeTask->status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-exclamation-triangle mr-2 text-danger"></i>Priority</th>
                                                <td>
                                                    <span class="badge badge-{{ $employeeTask->priority == 'high' ? 'danger' : ($employeeTask->priority == 'medium' ? 'warning' : 'success') }}">
                                                        {{ ucfirst($employeeTask->priority) }} Priority
                                                    </span>
                                                </td>
                                            </tr>
                                            @if($employeeTask->completion_date)
                                            <tr>
                                                <th><i class="fas fa-check-circle mr-2 text-success"></i>Completed Date</th>
                                                <td>{{ $employeeTask->completion_date->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Created By</th>
                                                <td>{{ $employeeTask->creator->name ?? 'System' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $employeeTask->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $employeeTask->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Task Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-list mr-2"></i>Task Details</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card border-success">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Task Description</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($employeeTask->description)
                                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $employeeTask->description }}</p>
                                                    @else
                                                        <p class="text-muted mb-0">No detailed description provided for this task.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-cogs mr-2"></i>Task Settings</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Task Category:</th>
                                                            <td>{{ ucfirst(str_replace('_', ' ', $employeeTask->task_category ?? 'General')) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Priority Level:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $employeeTask->priority == 'high' ? 'danger' : ($employeeTask->priority == 'medium' ? 'warning' : 'success') }}">
                                                                    {{ ucfirst($employeeTask->priority) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Estimated Hours:</th>
                                                            <td>{{ $employeeTask->estimated_hours ?? 'Not specified' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Actual Hours:</th>
                                                            <td>{{ $employeeTask->actual_hours ?? 'Not recorded' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Timeline</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Assigned:</th>
                                                            <td>{{ $employeeTask->assigned_date ? $employeeTask->assigned_date->format('M d, Y') : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Due:</th>
                                                            <td>{{ $employeeTask->due_date ? $employeeTask->due_date->format('M d, Y') : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Duration:</th>
                                                            <td>
                                                                @if($employeeTask->assigned_date && $employeeTask->due_date)
                                                                    {{ $employeeTask->assigned_date->diffInDays($employeeTask->due_date) }} days
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Completed:</th>
                                                            <td>{{ $employeeTask->completion_date ? $employeeTask->completion_date->format('M d, Y') : 'Not completed' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Tracking Tab -->
                        <div class="tab-pane fade" id="progress" role="tabpanel" aria-labelledby="progress-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Progress Tracking</h5>
                                    
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-percentage mr-2"></i>Task Progress</h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $progressPercentage = 0;
                                                if ($employeeTask->status == 'completed') {
                                                    $progressPercentage = 100;
                                                } elseif ($employeeTask->status == 'in_progress') {
                                                    $progressPercentage = 50;
                                                } elseif ($employeeTask->status == 'pending') {
                                                    $progressPercentage = 10;
                                                }
                                            @endphp
                                            <div class="progress mb-3" style="height: 30px;">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : 'warning') }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $progressPercentage }}%" 
                                                     aria-valuenow="{{ $progressPercentage }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $progressPercentage }}%
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Current Status:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : ($employeeTask->status == 'overdue' ? 'danger' : 'secondary')) }}">
                                                                    {{ ucfirst(str_replace('_', ' ', $employeeTask->status)) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Time Remaining:</th>
                                                            <td>
                                                                @if($employeeTask->due_date && $employeeTask->status != 'completed')
                                                                    @if($employeeTask->due_date->isFuture())
                                                                        <span class="text-success">{{ $employeeTask->due_date->diffForHumans() }}</span>
                                                                    @else
                                                                        <span class="text-danger">Overdue by {{ $employeeTask->due_date->diffForHumans() }}</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">N/A</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Progress:</th>
                                                            <td><strong>{{ $progressPercentage }}% Complete</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="alert alert-info mb-0">
                                                        <h6><i class="fas fa-info-circle mr-2"></i>Task Status Guide</h6>
                                                        <ul class="mb-0 pl-3">
                                                            <li><strong>Pending:</strong> Task not yet started</li>
                                                            <li><strong>In Progress:</strong> Currently being worked on</li>
                                                            <li><strong>Completed:</strong> Task finished successfully</li>
                                                            <li><strong>Overdue:</strong> Past due date</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($employeeTask->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Task Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $employeeTask->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('employee-tasks.destroy', $employeeTask) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Task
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
                        Assigned Employee
                    </h3>
                </div>
                <div class="card-body text-center">
                    @if($employeeTask->employee->photo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $employeeTask->employee->photo) }}" alt="Employee Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <h5>{{ $employeeTask->employee->first_name }} {{ $employeeTask->employee->last_name }}</h5>
                    <p class="text-muted">{{ $employeeTask->employee->job_title ?? 'Employee' }}</p>
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Employee ID:</th>
                                <td><span class="badge badge-primary">{{ $employeeTask->employee->employee_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Position:</th>
                                <td>{{ $employeeTask->employee->job_title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $employeeTask->employee->employment_type)) }}</span></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($employeeTask->employee->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('employees.show', $employeeTask->employee) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Employee Details
                    </a>
                </div>
            </div>

            <!-- Task Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Task Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $employeeTask->id }}</h5>
                                <span class="description-text">TASK ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $employeeTask->assigned_date ? $employeeTask->assigned_date->diffInDays() : '--' }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $employeeTask->status == 'completed' ? 'success' : ($employeeTask->status == 'in_progress' ? 'info' : 'danger') }}">
                                    <i class="fas fa-{{ $employeeTask->status == 'completed' ? 'check' : ($employeeTask->status == 'in_progress' ? 'spinner' : 'clock') }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-{{ $employeeTask->priority == 'high' ? 'danger' : ($employeeTask->priority == 'medium' ? 'warning' : 'success') }}">
                                    {{ strtoupper(substr($employeeTask->priority, 0, 3)) }}
                                </h5>
                                <span class="description-text">PRIORITY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($employeeTask->status != 'completed')
                        <form action="{{ route('employee-tasks.update', $employeeTask) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <input type="hidden" name="completion_date" value="{{ now() }}">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-check mr-2"></i> Mark Complete
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('employee-tasks.create') }}?employee_id={{ $employeeTask->employee->id }}" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> Assign New Task
                        </a>
                        <a href="{{ route('employee-attendances.create') }}?employee_id={{ $employeeTask->employee->id }}" class="btn btn-warning btn-block">
                            <i class="fas fa-clock mr-2"></i> Add Attendance
                        </a>
                        <a href="{{ route('employee-tasks.index') }}?employee_id={{ $employeeTask->employee->id }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-history mr-2"></i> View All Tasks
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
