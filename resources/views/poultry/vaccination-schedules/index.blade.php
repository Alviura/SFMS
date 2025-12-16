@extends('layouts.dashboard')

@section('title', 'Vaccination Schedules Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>Vaccination Schedules Management</h1>
            <p class="text-muted mb-0">Plan and track vaccination programs for disease prevention</p>
        </div>
        <div>
            <a href="{{ route('poultry.vaccination-schedules.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Schedule
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Schedules</span>
                    <span class="info-box-number">{{ $schedules->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Vaccination
                        </span>
                        plans created
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Completed</span>
                    <span class="info-box-number">{{ $schedules->where('status', 'completed')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $schedules->total() > 0 ? round(($schedules->where('status', 'completed')->count() / $schedules->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> Successfully
                        </span>
                        administered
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
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $schedules->where('status', 'scheduled')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $schedules->total() > 0 ? round(($schedules->where('status', 'scheduled')->count() / $schedules->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Awaiting
                        </span>
                        administration
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Overdue</span>
                    <span class="info-box-number">{{ $schedules->where('status', 'scheduled')->filter(function($s) { return $s->vaccination_date < now(); })->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-bell"></i> Requires
                        </span>
                        immediate action
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Vaccination Schedules Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Vaccination Schedules
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 130px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Schedule Details</th>
                                    <th>Batch</th>
                                    <th>Vaccine</th>
                                    <th>Disease Target</th>
                                    <th>Method</th>
                                    <th>Birds</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schedules as $schedule)
                                <tr class="{{ $schedule->status == 'scheduled' && $schedule->vaccination_date < now() ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-syringe text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $schedule->vaccination_date->format('M d, Y') }}</div>
                                                @if($schedule->status == 'scheduled' && $schedule->vaccination_date < now())
                                                    <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                                @else
                                                    <small class="text-muted">Age: {{ $schedule->bird_age_days }} days</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $schedule->batch->batch_number }}</div>
                                            <small class="text-muted">{{ $schedule->batch->farm->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $schedule->vaccine_name }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $schedule->disease_target }}</span>
                                    </td>
                                    <td>
                                        <small>{{ ucfirst(str_replace('_', ' ', $schedule->administration_method)) }}</small>
                                    </td>
                                    <td>
                                        @if($schedule->number_of_birds)
                                            <div class="font-weight-bold">{{ number_format($schedule->number_of_birds) }}</div>
                                        @else
                                            <span class="text-muted">TBD</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $schedule->status == 'completed' ? 'success' : ($schedule->status == 'scheduled' ? 'primary' : ($schedule->status == 'missed' ? 'danger' : 'secondary')) }}">
                                            <i class="fas fa-{{ $schedule->status == 'completed' ? 'check' : ($schedule->status == 'scheduled' ? 'clock' : 'times') }}"></i>
                                            {{ ucfirst($schedule->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.vaccination-schedules.show', $schedule) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($schedule->status != 'completed')
                                            <a href="{{ route('poultry.vaccination-schedules.edit', $schedule) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Vaccination Schedules</h5>
                                            <p class="text-muted">Plan your vaccination program by adding schedules.</p>
                                            <a href="{{ route('poultry.vaccination-schedules.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Schedule
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        {{ $schedules->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $schedules->firstItem() ?? 0 }} to {{ $schedules->lastItem() ?? 0 }} of {{ $schedules->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Status Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Status Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $schedules->where('status', 'completed')->count() }}</h5>
                                <span class="description-text">COMPLETED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ $schedules->where('status', 'scheduled')->count() }}</h5>
                                <span class="description-text">SCHEDULED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-danger">{{ $schedules->where('status', 'missed')->count() }}</h5>
                                <span class="description-text">MISSED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-secondary">{{ $schedules->where('status', 'cancelled')->count() }}</h5>
                                <span class="description-text">CANCELLED</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Schedules -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Upcoming This Week
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $upcomingWeek = $schedules->where('status', 'scheduled')->filter(function($s) { 
                            return $s->vaccination_date >= now() && $s->vaccination_date <= now()->addWeek(); 
                        });
                    @endphp
                    @forelse($upcomingWeek->take(5) as $upcoming)
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-primary">{{ $upcoming->vaccine_name }}</div>
                            <div class="text-muted small">{{ $upcoming->batch->batch_number }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 70%"></div>
                            </div>
                            <small class="text-muted">{{ $upcoming->vaccination_date->format('M d, Y') }}</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted">
                        <i class="fas fa-calendar-check fa-2x mb-2"></i>
                        <p>No upcoming vaccinations this week</p>
                    </div>
                    @endforelse
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.health-records.index') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-heartbeat mr-1"></i>Health Records
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $schedules->total() }}</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($schedules->sum('number_of_birds')) }}</h5>
                                <span class="description-text text-success">BIRDS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $schedules->pluck('vaccine_name')->unique()->count() }}</h5>
                                <span class="description-text">VACCINES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $schedules->pluck('batch_id')->unique()->count() }}</h5>
                                <span class="description-text">BATCHES</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-layer-group mr-1"></i>Batches
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-heartbeat mr-1"></i>Health
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Search Modal -->
    <div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-search mr-2"></i>Advanced Search
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('poultry.vaccination-schedules.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id">Batch</label>
                                    <select class="form-control" id="batch_id" name="batch_id">
                                        <option value="">All Batches</option>
                                        @foreach($batches ?? [] as $batch)
                                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">From Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">To Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vaccine_name">Vaccine Name</label>
                                    <input type="text" class="form-control" id="vaccine_name" name="vaccine_name" value="{{ request('vaccine_name') }}" placeholder="Enter vaccine name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="disease_target">Disease Target</label>
                                    <input type="text" class="form-control" id="disease_target" name="disease_target" value="{{ request('disease_target') }}" placeholder="Enter disease">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo mr-1"></i>Reset
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
.table td {
    vertical-align: middle;
}
.table-warning {
    background-color: #fff3cd !important;
}
.info-box-number {
    font-size: 1.8rem;
    font-weight: 700;
}
.progress {
    background-color: #f4f4f4;
}
.description-header {
    margin: 0;
    padding: 0;
    font-weight: bold;
    font-size: 1.5rem;
}
.description-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
}
</style>
@stop

@section('js')
<script>
// Filter function
function filterByStatus(status) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
