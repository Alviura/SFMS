@extends('layouts.dashboard')

@section('title', 'Vehicle Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck mr-2"></i>Vehicle Management</h1>
            <p class="text-muted mb-0">Manage farm vehicles, maintenance schedules, and transportation logistics</p>
        </div>
        <div>
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Vehicle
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
                    <i class="fas fa-truck"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Vehicles</span>
                    <span class="info-box-number">{{ $totalVehicles ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 2 new
                        </span>
                        this month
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
                    <span class="info-box-text">Active Vehicles</span>
                    <span class="info-box-number">{{ $activeVehicles ?? '10' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 83%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-thumbs-up"></i> 83% operational
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-wrench"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Under Maintenance</span>
                    <span class="info-box-number">{{ $maintenanceVehicles ?? '2' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 17%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-tools"></i> Scheduled service
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-gas-pump"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Fuel Cost (Month)</span>
                    <span class="info-box-number">KSh {{ $monthlyFuelCost ?? '125' }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-bar"></i> 65% of budget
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
                        Vehicle Fleet
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="truck" {{ request('type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                <option value="tractor" {{ request('type') == 'tractor' ? 'selected' : '' }}>Tractor</option>
                                <option value="van" {{ request('type') == 'van' ? 'selected' : '' }}>Van</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search vehicles..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Vehicle Details</th>
                                    <th>Type</th>
                                    <th>Registration</th>
                                    <th>Driver</th>
                                    <th>Last Service</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicles ?? [] as $vehicle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-truck text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $vehicle->make ?? 'Toyota' }} {{ $vehicle->model ?? 'Hilux' }}</div>
                                                <small class="text-muted">{{ $vehicle->year ?? '2020' }} • {{ $vehicle->color ?? 'White' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $vehicle->vehicle_type ?? 'truck';
                                            $typeColors = [
                                                'truck' => 'primary',
                                                'tractor' => 'success',
                                                'van' => 'info',
                                                'motorcycle' => 'warning'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $vehicle->registration_number ?? 'KCA 123D' }}</div>
                                            <small class="text-muted">{{ $vehicle->chassis_number ?? 'CHV123456789' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $vehicle->driver->name ?? 'John Doe' }}</div>
                                            <small class="text-muted">{{ $vehicle->driver->phone ?? '+254 712 345 678' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $vehicle->last_service ? $vehicle->last_service->format('M d, Y') : 'Aug 15, 2024' }}</div>
                                            <small class="text-muted">{{ $vehicle->last_service ? $vehicle->last_service->diffForHumans() : '1 month ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $vehicle->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'maintenance' => 'warning',
                                                'inactive' => 'secondary',
                                                'repair' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('vehicles.show', $vehicle->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicles.edit', $vehicle->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $vehicle->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Vehicles Found</h5>
                                            <p class="text-muted">Start building your vehicle fleet for farm operations.</p>
                                            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Vehicle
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportVehicles()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printVehicles()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($vehicles ?? []) }} vehicle records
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
                        Fleet Status
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="vehicleChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Maintenance Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="maintenance-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">KCA 123D - Toyota Hilux</div>
                                <div class="text-muted small">Service due in 5 days</div>
                                <small class="text-warning"><i class="fas fa-wrench"></i> Scheduled maintenance</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">KCB 456E - Ford Tractor</div>
                                <div class="text-muted small">Oil change overdue</div>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Immediate attention</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">KCC 789F - Isuzu Truck</div>
                                <div class="text-muted small">Tire rotation needed</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Next week</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('vehicles.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Vehicle
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Fleet Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">12</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">10</h5>
                                <span class="description-text text-success">ACTIVE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">2</h5>
                                <span class="description-text text-warning">MAINTENANCE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">125K</h5>
                                <span class="description-text text-info">FUEL COST</span>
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
    var ctx = document.getElementById('vehicleChart').getContext('2d');
    var vehicleChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Maintenance', 'Inactive'],
            datasets: [{
                data: [10, 2, 0],
                backgroundColor: ['#28a745', '#ffc107', '#6c757d'],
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

function confirmDelete(vehicleId) {
    if (confirm('Are you sure you want to delete this vehicle record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/vehicles/' + vehicleId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportVehicles() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printVehicles() {
    window.print();
}

document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="type_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('type', this.value);
    } else {
        params.delete('type');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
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
</script>
@stop
