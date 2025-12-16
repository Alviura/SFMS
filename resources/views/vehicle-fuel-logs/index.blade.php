@extends('layouts.dashboard')

@section('title', 'Vehicle Fuel Logs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-gas-pump mr-2"></i>Vehicle Fuel Logs</h1>
            <p class="text-muted mb-0">Track fuel consumption, costs, and vehicle efficiency across the fleet</p>
        </div>
        <div>
            <a href="{{ route('vehicle-fuel-logs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Fuel Record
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
                    <i class="fas fa-gas-pump"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Fuel Records</span>
                    <span class="info-box-number">{{ $totalFuelRecords ?? '156' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 12%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Cost</span>
                    <span class="info-box-number">KSh {{ $monthlyFuelCost ?? '245' }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-down"></i> 8% decrease
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tachometer-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Efficiency</span>
                    <span class="info-box-number">{{ $avgEfficiency ?? '12.5' }} km/L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-leaf"></i> Excellent
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-drum"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Liters</span>
                    <span class="info-box-number">{{ $totalLiters ?? '2,450' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-chart-bar"></i> This month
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
                        Fuel Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="vehicle_filter">
                                <option value="">All Vehicles</option>
                                <option value="truck" {{ request('vehicle') == 'truck' ? 'selected' : '' }}>Trucks</option>
                                <option value="tractor" {{ request('vehicle') == 'tractor' ? 'selected' : '' }}>Tractors</option>
                                <option value="van" {{ request('vehicle') == 'van' ? 'selected' : '' }}>Vans</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="">All Periods</option>
                                <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>This Month</option>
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
                                    <th>Fuel Amount</th>
                                    <th>Cost</th>
                                    <th>Mileage</th>
                                    <th>Efficiency</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fuelLogs ?? [] as $log)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-gas-pump text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $log->vehicle->make ?? 'Toyota' }} {{ $log->vehicle->model ?? 'Hilux' }}</div>
                                                <small class="text-muted">{{ $log->vehicle->registration_number ?? 'KCA 123D' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $log->fuel_amount ?? '50.0' }} L</div>
                                            <small class="text-muted">{{ $log->fuel_type ?? 'Diesel' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">KSh {{ number_format($log->cost_per_liter ?? 180) }}/L</div>
                                            <small class="text-muted">Total: KSh {{ number_format(($log->fuel_amount ?? 50) * ($log->cost_per_liter ?? 180)) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ number_format($log->odometer_reading ?? 45250) }} km</div>
                                            <small class="text-muted">+{{ $log->distance_traveled ?? '420' }} km</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $efficiency = ($log->distance_traveled ?? 420) / ($log->fuel_amount ?? 50);
                                            $efficiencyColor = $efficiency > 12 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger');
                                        @endphp
                                        <span class="badge badge-{{ $efficiencyColor }}">
                                            {{ number_format($efficiency, 1) }} km/L
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $log->fuel_date ? $log->fuel_date->format('M d, Y') : 'Sep 15, 2024' }}</div>
                                            <small class="text-muted">{{ $log->fuel_date ? $log->fuel_date->diffForHumans() : '2 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('vehicle-fuel-logs.show', $log->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle-fuel-logs.edit', $log->id ?? 1) }}" class="btn btn-sm btn-warning">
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
                                            <i class="fas fa-gas-pump fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Fuel Records Found</h5>
                                            <p class="text-muted">Start tracking fuel consumption and vehicle efficiency.</p>
                                            <a href="{{ route('vehicle-fuel-logs.create') }}" class="btn btn-primary">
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportFuelLogs()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printFuelLogs()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($fuelLogs ?? []) }} fuel records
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
                        Fuel Consumption
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="fuelChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Efficient Vehicles
                    </h3>
                </div>
                <div class="card-body">
                    <div class="efficient-vehicles">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">KCA 123D - Toyota Hilux</div>
                                <div class="text-muted small">15.2 km/L average</div>
                                <small class="text-success"><i class="fas fa-leaf"></i> Most efficient</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">KCB 456E - Isuzu Truck</div>
                                <div class="text-muted small">12.8 km/L average</div>
                                <small class="text-info"><i class="fas fa-medal"></i> Good efficiency</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">KCC 789F - Ford Tractor</div>
                                <div class="text-muted small">8.5 km/L average</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Needs attention</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('vehicle-fuel-logs.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Record
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Fuel Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">156</h5>
                                <span class="description-text text-primary">RECORDS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">245K</h5>
                                <span class="description-text text-success">MONTHLY COST</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">2,450</h5>
                                <span class="description-text text-info">LITERS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">12.5</h5>
                                <span class="description-text text-warning">AVG KM/L</span>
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
    var ctx = document.getElementById('fuelChart').getContext('2d');
    var fuelChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Trucks', 'Tractors', 'Vans', 'Others'],
            datasets: [{
                data: [45, 30, 20, 5],
                backgroundColor: ['#007bff', '#28a745', '#17a2b8', '#ffc107'],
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
    if (confirm('Are you sure you want to delete this fuel record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/vehicle-fuel-logs/' + logId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportFuelLogs() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printFuelLogs() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const vehicleFilter = document.querySelector('select[name="vehicle_filter"]');
    const periodFilter = document.querySelector('select[name="period_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (vehicleFilter) {
        vehicleFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('vehicle', this.value);
            } else {
                params.delete('vehicle');
            }
            window.location.search = params.toString();
        });
    }

    if (periodFilter) {
        periodFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('period', this.value);
            } else {
                params.delete('period');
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
