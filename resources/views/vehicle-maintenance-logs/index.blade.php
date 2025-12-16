@extends('layouts.dashboard')

@section('title', 'Vehicle Maintenance Logs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-wrench mr-2"></i>Vehicle Maintenance Logs</h1>
            <p class="text-muted mb-0">Track vehicle maintenance activities, schedules, and service history</p>
        </div>
        <div>
            <a href="{{ route('vehicle-maintenance-logs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Maintenance Record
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
                    <i class="fas fa-wrench"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ $totalMaintenanceRecords ?? '89' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 15%
                        </span>
                        vs last month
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
                    <span class="info-box-number">{{ $completedMaintenance ?? '67' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-thumbs-up"></i> 75% completion
                        </span>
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
                    <span class="info-box-number">{{ $pendingMaintenance ?? '15' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 17%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Scheduled
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Cost</span>
                    <span class="info-box-number">KSh {{ $monthlyMaintenanceCost ?? '185' }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-bar"></i> Within budget
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Maintenance Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="preventive" {{ request('type') == 'preventive' ? 'selected' : '' }}>Preventive</option>
                                <option value="corrective" {{ request('type') == 'corrective' ? 'selected' : '' }}>Corrective</option>
                                <option value="emergency" {{ request('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search records..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Vehicle Details</th>
                                    <th>Maintenance Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Cost</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($maintenanceLogs ?? [] as $log)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-wrench text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $log->vehicle->make ?? 'Toyota' }} {{ $log->vehicle->model ?? 'Hilux' }}</div>
                                                <small class="text-muted">{{ $log->vehicle->registration_number ?? 'KCA 123D' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $log->maintenance_type ?? 'preventive';
                                            $typeColors = [
                                                'preventive' => 'success',
                                                'corrective' => 'warning',
                                                'emergency' => 'danger'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $log->description ?? 'Oil Change & Filter Replacement' }}</div>
                                            <small class="text-muted">{{ $log->service_provider ?? 'Main Garage Services' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $log->maintenance_date ? $log->maintenance_date->format('M d, Y') : 'Sep 12, 2024' }}</div>
                                            <small class="text-muted">{{ $log->maintenance_date ? $log->maintenance_date->diffForHumans() : '5 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">KSh {{ number_format($log->cost ?? 15000) }}</div>
                                            <small class="text-muted">{{ $log->parts_cost ? 'Parts: KSh ' . number_format($log->parts_cost) : 'Inc. parts' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $log->status ?? 'completed';
                                            $statusColors = [
                                                'completed' => 'success',
                                                'pending' => 'warning',
                                                'in_progress' => 'info',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('vehicle-maintenance-logs.show', $log->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle-maintenance-logs.edit', $log->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $log->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-wrench fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Maintenance Records Found</h5>
                                            <p class="text-muted">Start tracking vehicle maintenance to ensure optimal performance.</p>
                                            <a href="{{ route('vehicle-maintenance-logs.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Record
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
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportMaintenanceLogs()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printMaintenanceLogs()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($maintenanceLogs ?? []) }} maintenance records
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Maintenance Types
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="maintenanceChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Upcoming Maintenance
                    </h3>
                </div>
                <div class="card-body">
                    <div class="upcoming-maintenance">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">KCA 123D - Toyota Hilux</div>
                                <div class="text-muted small">Oil change due in 3 days</div>
                                <small class="text-warning"><i class="fas fa-calendar-alt"></i> Scheduled maintenance</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">KCB 456E - Ford Tractor</div>
                                <div class="text-muted small">Major service overdue</div>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Immediate attention</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">KCC 789F - Isuzu Truck</div>
                                <div class="text-muted small">Brake inspection due</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Next week</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('vehicle-maintenance-logs.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Record
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Maintenance Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">89</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">67</h5>
                                <span class="description-text text-success">COMPLETED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">15</h5>
                                <span class="description-text text-warning">PENDING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">185K</h5>
                                <span class="description-text text-info">COST</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    var ctx = document.getElementById('maintenanceChart').getContext('2d');
    var maintenanceChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Preventive', 'Corrective', 'Emergency'],
            datasets: [{
                data: [55, 30, 15],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

function confirmDelete(logId) {
    if (confirm('Are you sure you want to delete this maintenance record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/vehicle-maintenance-logs/' + logId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportMaintenanceLogs() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printMaintenanceLogs() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const typeFilter = document.querySelector('select[name="type_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('status', this.value);
            } else {
                params.delete('status');
            }
            window.location.search = params.toString();
        });
    }

    if (typeFilter) {
        typeFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('type', this.value);
            } else {
                params.delete('type');
            }
            window.location.search = params.toString();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const params = new URLSearchParams(window.location.search);
                if (this.value) {
                    params.set('search', this.value);
                } else {
                    params.delete('search');
                }
                window.location.search = params.toString();
            }
        });
    }
});
</script>
@stop
