@extends('layouts.dashboard')

@section('title', 'Poultry Staff Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-users-cog mr-2"></i>Poultry Staff Management</h1>
            <p class="text-muted mb-0">Comprehensive staff assignments, performance tracking, and workforce analytics</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportStaffReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <a href="{{ route('poultry.staff.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i>New Assignment
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Staff Assigned</span>
                    <span class="info-box-number">{{ $assignments->total() ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 10%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Assignments</span>
                    <span class="info-box-number">{{ $activeCount ?? $assignments->where('status', 'active')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Currently Active
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clipboard-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Completed Assignments</span>
                    <span class="info-box-number">{{ $completedCount ?? $assignments->where('status', 'completed')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-tasks"></i> This Month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg. Assignment Duration</span>
                    <span class="info-box-number">{{ $avgDuration ?? 45 }} days</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 72%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar-alt"></i> Average period
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Role-Specific Metrics -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>{{ $supervisorCount ?? 12 }}</h3>
                    <p>Supervisors Assigned</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <a href="{{ route('poultry.staff.index', ['role' => 'supervisor']) }}" class="small-box-footer">
                    View Details <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>{{ $feederCount ?? 25 }}</h3>
                    <p>Feeders & Caretakers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <a href="{{ route('poultry.staff.index', ['role' => 'feeder']) }}" class="small-box-footer">
                    View Details <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>{{ $collectorCount ?? 18 }}</h3>
                    <p>Egg Collectors</p>
                </div>
                <div class="icon">
                    <i class="fas fa-egg"></i>
                </div>
                <a href="{{ route('poultry.staff.index', ['role' => 'collector']) }}" class="small-box-footer">
                    View Details <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-danger elevation-2">
                <div class="inner">
                    <h3>{{ $healthOfficerCount ?? 8 }}</h3>
                    <p>Health Officers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <a href="{{ route('poultry.staff.index', ['role' => 'health_officer']) }}" class="small-box-footer">
                    View Details <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Staff Assignment Trends Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Staff Assignment Trends
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex flex-wrap">
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 120px;" id="periodFilter">
                                <option value="monthly" selected>Monthly</option>
                                <option value="quarterly">Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 140px;" id="roleFilter">
                                <option value="all">All Roles</option>
                                <option value="supervisor">Supervisors</option>
                                <option value="feeder">Feeders</option>
                                <option value="collector">Collectors</option>
                                <option value="health_officer">Health Officers</option>
                            </select>
                            <input type="date" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="staffTrendChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 10%
                                </span>
                                <h5 class="description-header">{{ $assignments->total() ?? 0 }}</h5>
                                <span class="description-text">TOTAL STAFF</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-check"></i> Active
                                </span>
                                <h5 class="description-header">{{ $activeCount ?? 0 }}</h5>
                                <span class="description-text">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-clock"></i> Avg
                                </span>
                                <h5 class="description-header">{{ $avgDuration ?? 45 }}d</h5>
                                <span class="description-text">DURATION</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-percentage"></i> Rate
                                </span>
                                <h5 class="description-header">95%</h5>
                                <span class="description-text">EFFICIENCY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Distribution Chart -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Staff Distribution by Role
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="roleDistributionChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-legend">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Supervisors</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-success">{{ $supervisorCount ?? 12 }}</div>
                                        <small class="text-muted">19% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Feeders</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-info">{{ $feederCount ?? 25 }}</div>
                                        <small class="text-muted">40% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Egg Collectors</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-warning">{{ $collectorCount ?? 18 }}</div>
                                        <small class="text-muted">29% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Health Officers</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-danger">{{ $healthOfficerCount ?? 8 }}</div>
                                        <small class="text-muted">12% of total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Filters -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i>
                        Advanced Filters
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('poultry.staff.index') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-clipboard-check mr-1"></i>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-warehouse mr-1"></i>Farm</label>
                                    <select name="farm_id" class="form-control">
                                        <option value="">All Farms</option>
                                        @foreach($farms as $farm)
                                        <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                            {{ $farm->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-home mr-1"></i>House</label>
                                    <select name="house_id" class="form-control">
                                        <option value="">All Houses</option>
                                        @foreach($houses ?? [] as $house)
                                        <option value="{{ $house->id }}" {{ request('house_id') == $house->id ? 'selected' : '' }}>
                                            {{ $house->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-user mr-1"></i>Employee</label>
                                    <select name="employee_id" class="form-control">
                                        <option value="">All Employees</option>
                                        @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-user-tag mr-1"></i>Role</label>
                                    <select name="role" class="form-control">
                                        <option value="">All Roles</option>
                                        <option value="supervisor" {{ request('role') == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                                        <option value="feeder" {{ request('role') == 'feeder' ? 'selected' : '' }}>Feeder</option>
                                        <option value="collector" {{ request('role') == 'collector' ? 'selected' : '' }}>Egg Collector</option>
                                        <option value="health_officer" {{ request('role') == 'health_officer' ? 'selected' : '' }}>Health Officer</option>
                                        <option value="cleaner" {{ request('role') == 'cleaner' ? 'selected' : '' }}>Cleaner</option>
                                        <option value="technician" {{ request('role') == 'technician' ? 'selected' : '' }}>Technician</option>
                                        <option value="guard" {{ request('role') == 'guard' ? 'selected' : '' }}>Security Guard</option>
                                        <option value="driver" {{ request('role') == 'driver' ? 'selected' : '' }}>Driver</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt mr-1"></i>Start Date From</label>
                                    <input type="date" name="start_date_from" class="form-control" value="{{ request('start_date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar-alt mr-1"></i>Start Date To</label>
                                    <input type="date" name="start_date_to" class="form-control" value="{{ request('start_date_to') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary btn-block mr-1">
                                            <i class="fas fa-filter mr-1"></i>Apply Filters
                                        </button>
                                        <a href="{{ route('poultry.staff.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Staff Assignments Table -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Staff Assignments Details
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th>Assignment Details</th>
                                    <th>Location</th>
                                    <th>Role & Duration</th>
                                    <th>Dates</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignments as $assignment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle mr-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px; background-color: {{ $assignment->status == 'active' ? '#28a745' : '#6c757d' }};">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $assignment->employee->name ?? 'N/A' }}</div>
                                                <small class="text-muted">
                                                    ID: #{{ $assignment->id }} | 
                                                    {{ $assignment->employee->position ?? 'Staff Member' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">
                                                <i class="fas fa-warehouse text-primary"></i>
                                                {{ $assignment->farm->name ?? 'N/A' }}
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-home"></i>
                                                {{ $assignment->house->name ?? 'N/A' }}
                                                @if($assignment->batch)
                                                | Batch: {{ $assignment->batch->batch_number }}
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-info badge-lg mb-1">
                                                <i class="fas fa-user-tag mr-1"></i>
                                                {{ ucwords(str_replace('_', ' ', $assignment->role)) }}
                                            </span>
                                            <div class="text-muted small">
                                                <i class="fas fa-clock"></i>
                                                {{ $assignment->duration }} days
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $assignment->start_date->format('M d, Y') }}</div>
                                            <small class="text-muted">
                                                @if($assignment->end_date)
                                                to {{ $assignment->end_date->format('M d, Y') }}
                                                @else
                                                <span class="text-success">Ongoing</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($assignment->status == 'active')
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                        @else
                                        <span class="badge badge-secondary badge-lg">
                                            <i class="fas fa-check"></i> Completed
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.staff.show', $assignment) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.staff.edit', $assignment) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($assignment->status == 'active')
                                            <form action="{{ route('poultry.staff.complete', $assignment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success" title="Mark as Completed" 
                                                        onclick="return confirm('Mark this assignment as completed?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <form action="{{ route('poultry.staff.destroy', $assignment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" 
                                                        onclick="return confirm('Are you sure you want to delete this assignment?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                            <h5>No staff assignments found</h5>
                                            <p>Try adjusting your filters or create a new assignment.</p>
                                            <a href="{{ route('poultry.staff.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-1"></i>Create New Assignment
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            Showing {{ $assignments->firstItem() ?? 0 }} to {{ $assignments->lastItem() ?? 0 }} 
                            of {{ $assignments->total() }} assignments
                        </div>
                        <div>
                            {{ $assignments->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Farm Distribution -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Farm Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="farmDistributionChart" style="height: 220px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-warehouse"></i>
                                </span>
                                <h5 class="description-header">{{ $farms->count() }}</h5>
                                <span class="description-text">FARMS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-home"></i>
                                </span>
                                <h5 class="description-header">{{ $houses->count() ?? 0 }}</h5>
                                <span class="description-text">HOUSES</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staff Performance Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Workforce Performance Metrics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="performance-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Assignment Completion Rate</div>
                                <div class="text-muted small">Successfully completed assignments</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 92%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-check"></i> 92% completion</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Staff Utilization</div>
                                <div class="text-muted small">Percentage of active assignments</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: 85%"></div>
                                </div>
                                <small class="text-info"><i class="fas fa-users"></i> 85% utilization</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Average Efficiency</div>
                                <div class="text-muted small">Overall workforce productivity</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 88%"></div>
                                </div>
                                <small class="text-warning"><i class="fas fa-chart-bar"></i> 88% efficiency</small>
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
                    <div class="list-group list-group-flush">
                        <a href="{{ route('poultry.staff.create') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-plus-circle text-primary mr-2"></i>
                                <span class="font-weight-bold">New Staff Assignment</span>
                                <p class="mb-0 small text-muted">Assign staff to farms & houses</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('poultry.staff.index', ['status' => 'active']) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span class="font-weight-bold">View Active Assignments</span>
                                <p class="mb-0 small text-muted">Currently active staff</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="#" onclick="generateStaffReport(); return false;" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-file-alt text-info mr-2"></i>
                                <span class="font-weight-bold">Generate Report</span>
                                <p class="mb-0 small text-muted">Staff performance reports</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="#" onclick="bulkAssignment(); return false;" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-layer-group text-warning mr-2"></i>
                                <span class="font-weight-bold">Bulk Assignment</span>
                                <p class="mb-0 small text-muted">Assign multiple staff at once</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Staff Alerts & Notifications -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Staff Alerts & Notifications
                    </h3>
                </div>
                <div class="card-body">
                    <div class="staff-alerts">
                        <div class="alert alert-success mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-check-circle"></i> High Performance
                            </h5>
                            <p class="mb-0 small">Staff efficiency increased by 12% this month. Excellent work!</p>
                        </div>
                        <div class="alert alert-warning mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-clock"></i> Assignments Ending Soon
                            </h5>
                            <p class="mb-0 small">5 staff assignments will end within the next 7 days.</p>
                        </div>
                        <div class="alert alert-info mb-0">
                            <h5 class="alert-heading">
                                <i class="fas fa-info-circle"></i> Training Recommended
                            </h5>
                            <p class="mb-0 small">Consider scheduling training sessions for health officers.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Monthly Staff Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $assignments->total() ?? 0 }}</h5>
                                <span class="description-text">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ $activeCount ?? 0 }}</h5>
                                <span class="description-text">ACTIVE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $completedCount ?? 0 }}</h5>
                                <span class="description-text">COMPLETED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $avgDuration ?? 45 }}d</h5>
                                <span class="description-text">AVG DAYS</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary mr-1" onclick="viewStaffSchedule()">
                        <i class="fas fa-calendar-week mr-1"></i>View Schedule
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="staffPerformance()">
                        <i class="fas fa-chart-line mr-1"></i>Performance
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Additional Information -->
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Staff Management Information & Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="fas fa-users mr-1"></i> Staff Roles & Responsibilities</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Supervisors:</strong> Oversee daily operations, manage teams, ensure productivity
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Feeders:</strong> Distribute feed, monitor consumption, maintain feeding schedules
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Egg Collectors:</strong> Gather eggs, sort by quality, maintain collection records
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Health Officers:</strong> Monitor bird health, administer treatments, vaccination programs
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Cleaners:</strong> Maintain hygiene, sanitize facilities, waste management
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Technicians:</strong> Equipment maintenance, repair systems, technical support
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="fas fa-star mr-1"></i> Management Best Practices</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-calendar text-info mr-1"></i>
                                    <strong>Assignment Planning:</strong> Plan staff assignments based on farm needs
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-sync text-info mr-1"></i>
                                    <strong>Regular Reviews:</strong> Conduct periodic performance evaluations
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-graduation-cap text-info mr-1"></i>
                                    <strong>Training Programs:</strong> Ongoing skill development and training
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-chart-bar text-info mr-1"></i>
                                    <strong>Performance Tracking:</strong> Monitor KPIs and productivity metrics
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-shield-alt text-info mr-1"></i>
                                    <strong>Safety Protocols:</strong> Ensure compliance with safety standards
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-trophy text-info mr-1"></i>
                                    <strong>Recognition Programs:</strong> Reward high performance and dedication
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    background-color: #f8f9fa;
    padding-left: 1.5rem;
}
.chart-legend .border-bottom:last-child {
    border-bottom: none !important;
}
.badge-lg {
    font-size: 0.9rem;
    padding: 0.4rem 0.6rem;
}
@media print {
    .btn, .card-tools, .sidebar, .main-header, .main-footer {
        display: none !important;
    }
    .card {
        page-break-inside: avoid;
    }
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    // Staff Trend Chart
    var ctx = document.getElementById('staffTrendChart').getContext('2d');
    var staffTrendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
            datasets: [{
                label: 'Total Assignments',
                data: [55, 58, 62, 65, 63, 68, 70, 72, 75, 73, 78],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Active Assignments',
                data: [48, 51, 54, 56, 55, 59, 61, 63, 65, 64, 68],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Completed',
                data: [7, 7, 8, 9, 8, 9, 9, 9, 10, 9, 10],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Role Distribution Chart
    var ctx2 = document.getElementById('roleDistributionChart').getContext('2d');
    var roleDistributionChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Supervisors', 'Feeders', 'Egg Collectors', 'Health Officers', 'Others'],
            datasets: [{
                data: [12, 25, 18, 8, 15],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545', '#6c757d'],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Farm Distribution Chart
    var ctx3 = document.getElementById('farmDistributionChart').getContext('2d');
    var farmDistributionChart = new Chart(ctx3, {
        type: 'pie',
        data: {
            labels: ['Main Farm', 'North Farm', 'South Farm', 'East Farm', 'West Farm'],
            datasets: [{
                data: [30, 20, 18, 16, 16],
                backgroundColor: [
                    '#007bff',
                    '#28a745',
                    '#ffc107',
                    '#17a2b8',
                    '#dc3545'
                ],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 10,
                        usePointStyle: true,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value + ' staff (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Filter handlers
    $('#periodFilter, #roleFilter').on('change', function() {
        console.log('Filter changed:', this.id, this.value);
    });
});

function exportStaffReport() {
    Swal.fire({
        title: 'Export Staff Report',
        html: `
            <div class="form-group text-left">
                <label>Export Format:</label>
                <select class="form-control" id="exportFormat">
                    <option value="pdf">PDF Document</option>
                    <option value="excel">Excel Spreadsheet</option>
                    <option value="csv">CSV File</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="all">All Assignments</option>
                    <option value="active">Active Only</option>
                    <option value="completed">Completed Only</option>
                    <option value="by_role">By Role</option>
                    <option value="by_farm">By Farm</option>
                </select>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-download mr-1"></i> Export',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Exporting...',
                text: 'Please wait while we generate your report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Staff report exported successfully', 'success');
            });
        }
    });
}

function generateStaffReport() {
    Swal.fire({
        title: 'Generate Staff Report',
        html: `
            <div class="form-group text-left">
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="performance">Performance Analysis</option>
                    <option value="utilization">Staff Utilization</option>
                    <option value="attendance">Attendance Report</option>
                    <option value="efficiency">Efficiency Metrics</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Period:</label>
                <select class="form-control" id="reportPeriod">
                    <option value="current_month">Current Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="quarter">Current Quarter</option>
                    <option value="year">Current Year</option>
                </select>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-chart-bar mr-1"></i> Generate',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#007bff'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait while we compile staff data',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Report generated successfully', 'success');
            });
        }
    });
}

function bulkAssignment() {
    Swal.fire({
        title: 'Bulk Staff Assignment',
        html: `
            <div class="form-group text-left">
                <label>Select Farm:</label>
                <select class="form-control" id="bulkFarm">
                    <option value="">Choose farm...</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Select Staff (Multiple):</label>
                <select class="form-control" id="bulkStaff" multiple style="height: 120px;">
                    <option value="1">John Doe - Supervisor</option>
                    <option value="2">Jane Smith - Feeder</option>
                    <option value="3">Mike Johnson - Collector</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Assignment Duration:</label>
                <input type="number" class="form-control" id="bulkDuration" value="30" min="1">
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-layer-group mr-1"></i> Assign All',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ffc107',
        width: '600px'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success!', 'Staff members assigned successfully', 'success');
        }
    });
}

function viewStaffSchedule() {
    Swal.fire({
        title: 'Staff Schedule',
        text: 'Opening staff schedule view...',
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
}

function staffPerformance() {
    Swal.fire({
        title: 'Performance Analytics',
        text: 'Loading staff performance metrics...',
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
}
</script>
@stop
