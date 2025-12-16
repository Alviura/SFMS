@extends('layouts.dashboard')

@section('title', 'Training Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-graduation-cap mr-2"></i>Training #{{ $training->id }} <small class="text-muted">({{ $training->training_name }})</small></h1>
            <p class="text-muted mb-0">Employee training program, progress tracking and certification management</p>
        </div>
        <div>
            <a href="{{ route('employee-trainings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Trainings
            </a>
            <a href="{{ route('employee-trainings.edit', $training) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Training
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

    <!-- Training Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-plus"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Start Date</span>
                    <span class="info-box-number">{{ $training->start_date ? $training->start_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Training begins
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
                    <span class="info-box-text">End Date</span>
                    <span class="info-box-number">{{ $training->end_date ? $training->end_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $training->end_date ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Target completion
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }} elevation-1">
                    <i class="fas fa-{{ $training->status == 'completed' ? 'check-circle' : ($training->status == 'in_progress' ? 'spinner' : ($training->status == 'cancelled' ? 'times-circle' : 'clock')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Training Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $training->status)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Duration</span>
                    <span class="info-box-number">
                        @if($training->start_date && $training->end_date)
                            {{ $training->start_date->diffInDays($training->end_date) + 1 }}d
                        @else
                            N/A
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Training duration
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Training Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="trainingTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-list mr-1"></i> Training Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="progress-tab" data-toggle="tab" href="#progress" role="tab" aria-controls="progress" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Progress Tracking
                            </a>
                        </li>
                        @if($training->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="trainingTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Training Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Training ID</th>
                                                <td><span class="badge badge-primary">{{ $training->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-graduation-cap mr-2 text-info"></i>Training Program</th>
                                                <td><strong>{{ $training->training_name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-success"></i>Employee</th>
                                                <td>
                                                    <a href="{{ route('employees.show', $training->employee) }}" class="text-decoration-none">
                                                        <strong>{{ $training->employee->first_name }} {{ $training->employee->last_name }}</strong>
                                                        @if($training->employee->employee_id)
                                                            ({{ $training->employee->employee_id }})
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @if($training->training_type)
                                            <tr>
                                                <th><i class="fas fa-tags mr-2 text-info"></i>Training Type</th>
                                                <td>
                                                    <span class="badge badge-light text-dark">
                                                        {{ ucfirst(str_replace('_', ' ', $training->training_type)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar-plus mr-2 text-primary"></i>Start Date</th>
                                                <td>{{ $training->start_date ? $training->start_date->format('F d, Y') . ' (' . $training->start_date->diffForHumans() . ')' : 'Not specified' }}</td>
                                            </tr>
                                            @if($training->end_date)
                                            <tr>
                                                <th><i class="fas fa-calendar-check mr-2 text-warning"></i>End Date</th>
                                                <td>
                                                    {{ $training->end_date->format('F d, Y') }}
                                                    @if($training->end_date->isPast() && $training->status != 'completed')
                                                        <span class="badge badge-danger ml-2">Overdue</span>
                                                    @elseif($training->end_date->diffInDays() <= 3 && $training->status != 'completed')
                                                        <span class="badge badge-warning ml-2">Due Soon</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-tasks mr-2 text-info"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }}">
                                                        {{ ucfirst(str_replace('_', ' ', $training->status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @if($training->trainer)
                                            <tr>
                                                <th><i class="fas fa-chalkboard-teacher mr-2 text-success"></i>Trainer</th>
                                                <td>{{ $training->trainer }}</td>
                                            </tr>
                                            @endif
                                            @if($training->location)
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Location</th>
                                                <td>{{ $training->location }}</td>
                                            </tr>
                                            @endif
                                            @if($training->cost)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Cost</th>
                                                <td><span class="fw-medium text-success">KSh {{ number_format($training->cost, 2) }}</span></td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $training->user->name ?? 'System' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $training->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $training->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Training Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-list mr-2"></i>Training Details</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card border-success">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Training Description</h6>
                                                </div>
                                                <div class="card-body">
                                                    @if($training->description)
                                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $training->description }}</p>
                                                    @else
                                                        <p class="text-muted mb-0">No detailed description provided for this training program.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-cogs mr-2"></i>Training Settings</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Training Type:</th>
                                                            <td>{{ ucfirst(str_replace('_', ' ', $training->training_type ?? 'General')) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Current Status:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }}">
                                                                    {{ ucfirst(str_replace('_', ' ', $training->status)) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Trainer:</th>
                                                            <td>{{ $training->trainer ?? 'Not specified' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Location:</th>
                                                            <td>{{ $training->location ?? 'Not specified' }}</td>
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
                                                            <th>Start:</th>
                                                            <td>{{ $training->start_date ? $training->start_date->format('M d, Y') : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>End:</th>
                                                            <td>{{ $training->end_date ? $training->end_date->format('M d, Y') : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Duration:</th>
                                                            <td>
                                                                @if($training->start_date && $training->end_date)
                                                                    {{ $training->start_date->diffInDays($training->end_date) + 1 }} days
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Cost:</th>
                                                            <td>{{ $training->cost ? 'KSh ' . number_format($training->cost, 2) : 'Not specified' }}</td>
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
                                            <h6 class="mb-0"><i class="fas fa-percentage mr-2"></i>Training Progress</h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $progressPercentage = 0;
                                                if ($training->status == 'completed') {
                                                    $progressPercentage = 100;
                                                } elseif ($training->status == 'in_progress') {
                                                    $progressPercentage = 50;
                                                } elseif ($training->status == 'scheduled') {
                                                    $progressPercentage = 10;
                                                }
                                            @endphp
                                            <div class="progress mb-3" style="height: 30px;">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : 'warning') }}" 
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
                                                                <span class="badge badge-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }}">
                                                                    {{ ucfirst(str_replace('_', ' ', $training->status)) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Time Remaining:</th>
                                                            <td>
                                                                @if($training->end_date && $training->status != 'completed')
                                                                    @if($training->end_date->isFuture())
                                                                        <span class="text-success">{{ $training->end_date->diffForHumans() }}</span>
                                                                    @else
                                                                        <span class="text-danger">Ended {{ $training->end_date->diffForHumans() }}</span>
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
                                                        <h6><i class="fas fa-info-circle mr-2"></i>Training Status Guide</h6>
                                                        <ul class="mb-0 pl-3">
                                                            <li><strong>Scheduled:</strong> Training planned but not started</li>
                                                            <li><strong>In Progress:</strong> Currently undergoing training</li>
                                                            <li><strong>Completed:</strong> Training finished successfully</li>
                                                            <li><strong>Cancelled:</strong> Training was cancelled</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($training->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Training Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $training->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('employee-trainings.destroy', $training) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this training record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Training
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
                        Training Participant
                    </h3>
                </div>
                <div class="card-body text-center">
                    @if($training->employee->photo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $training->employee->photo) }}" alt="Employee Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <h5>{{ $training->employee->first_name }} {{ $training->employee->last_name }}</h5>
                    <p class="text-muted">{{ $training->employee->job_title ?? 'Employee' }}</p>
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Employee ID:</th>
                                <td><span class="badge badge-primary">{{ $training->employee->employee_id ?? 'N/A' }}</span></td>
                            </tr>
                            <tr>
                                <th>Position:</th>
                                <td>{{ $training->employee->job_title ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Department:</th>
                                <td>{{ $training->employee->department ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($training->employee->is_active ?? true)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('employees.show', $training->employee) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Employee Details
                    </a>
                </div>
            </div>

            <!-- Training Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Training Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $training->id }}</h5>
                                <span class="description-text">TRAINING ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $training->start_date ? $training->start_date->diffInDays() : '--' }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'info' : 'danger') }}">
                                    <i class="fas fa-{{ $training->status == 'completed' ? 'check' : ($training->status == 'in_progress' ? 'spinner' : 'clock') }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">
                                    @if($training->start_date && $training->end_date)
                                        {{ $training->start_date->diffInDays($training->end_date) + 1 }}
                                    @else
                                        --
                                    @endif
                                </h5>
                                <span class="description-text">DAYS</span>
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
                        @if($training->status != 'completed')
                        <form action="{{ route('employee-trainings.update', $training) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="employee_id" value="{{ $training->employee_id }}">
                            <input type="hidden" name="training_name" value="{{ $training->training_name }}">
                            <input type="hidden" name="start_date" value="{{ $training->start_date->format('Y-m-d') }}">
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-check mr-2"></i> Mark Complete
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('employee-trainings.create') }}?employee_id={{ $training->employee->id }}" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> Schedule New Training
                        </a>
                        <a href="{{ route('employee-attendances.create') }}?employee_id={{ $training->employee->id }}" class="btn btn-warning btn-block">
                            <i class="fas fa-clock mr-2"></i> Add Attendance
                        </a>
                        <a href="{{ route('employee-trainings.index') }}?employee_id={{ $training->employee->id }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-history mr-2"></i> View All Trainings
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
