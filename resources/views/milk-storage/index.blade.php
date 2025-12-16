@extends('layouts.dashboard')

@section('title', 'Milk Storage')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>Milk Storage</h1>
            <p class="text-muted mb-0">Monitor and manage milk storage tanks and inventory levels</p>
        </div>
        <div>
            <a href="{{ route('milk-storage.storage.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Storage Record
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
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Capacity</span>
                    <span class="info-box-number">{{ $totalCapacity ?? '15,000' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-info-circle"></i> Maximum capacity
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Storage</span>
                    <span class="info-box-number">{{ $currentStorage ?? '12,450' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 83%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 83%
                        </span>
                        capacity used
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-thermometer-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Average Temp</span>
                    <span class="info-box-number">{{ $averageTemp ?? '4.1' }}°C</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 82%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> Optimal range
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Alerts</span>
                    <span class="info-box-number">{{ $totalAlerts ?? '2' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-bell"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Storage Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Storage Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="full" {{ request('status') == 'full' ? 'selected' : '' }}>Full</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="tank_filter">
                                <option value="">All Tanks</option>
                                <option value="tank-1" {{ request('tank') == 'tank-1' ? 'selected' : '' }}>Tank 1</option>
                                <option value="tank-2" {{ request('tank') == 'tank-2' ? 'selected' : '' }}>Tank 2</option>
                                <option value="tank-3" {{ request('tank') == 'tank-3' ? 'selected' : '' }}>Tank 3</option>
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
                                    <th>Tank Details</th>
                                    <th>Capacity</th>
                                    <th>Current Level</th>
                                    <th>Temperature</th>
                                    <th>Quality</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($milkStorages ?? [] as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-warehouse text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $record->tank_id ?? 'TANK-001' }}</div>
                                                <small class="text-muted">{{ $record->tank_name ?? 'Storage Tank A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">{{ $record->capacity ?? '5,000' }}L</td>
                                    <td>
                                        @php 
                                            $level = $record->current_volume ?? 4150;
                                            $capacity = $record->capacity ?? 5000;
                                            $percentage = ($level / $capacity) * 100;
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold">{{ number_format($level) }}L</div>
                                            <small class="text-muted">{{ number_format($percentage, 1) }}% full</small>
                                        </div>
                                        <div class="progress progress-sm mt-1">
                                            <div class="progress-bar @if($percentage >= 90) bg-danger @elseif($percentage >= 75) bg-warning @else bg-success @endif" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        @php $temp = $record->temperature ?? 4.1; @endphp
                                        <div class="font-weight-bold @if($temp > 6) text-danger @elseif($temp > 4.5) text-warning @else text-success @endif">
                                            {{ $temp }}°C
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $quality = $record->quality_grade ?? 'A';
                                            $qualityColors = [
                                                'A' => 'success',
                                                'B' => 'info',
                                                'C' => 'warning',
                                                'D' => 'danger'
                                            ];
                                            $qualityColor = $qualityColors[$quality] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $qualityColor }}">
                                            Grade {{ $quality }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $status = $record->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'full' => 'warning',
                                                'maintenance' => 'danger',
                                                'empty' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('milk-storage.storage.show', $record->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-storage.storage.edit', $record->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $record->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-warehouse fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Storage Records Found</h5>
                                            <p class="text-muted">Start recording storage data to monitor tank levels.</p>
                                            <a href="{{ route('milk-storage.storage.create') }}" class="btn btn-primary">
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportStorage()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printStorage()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($milkStorages ?? []) }} storage records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Tank Levels Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Tank Levels
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="storage-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="storageChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Storage Alerts -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Storage Alerts
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="storage-alerts">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">TANK-002 - Near Capacity</div>
                                <div class="text-muted small">Currently at 95% capacity</div>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Urgent action needed</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">TANK-001 - Temperature Alert</div>
                                <div class="text-muted small">Temperature: 5.2°C (High)</div>
                                <small class="text-warning"><i class="fas fa-thermometer-half"></i> Monitor closely</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">TANK-003 - Optimal</div>
                                <div class="text-muted small">All parameters normal</div>
                                <small class="text-success"><i class="fas fa-check"></i> Operating well</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-storage.storage.create') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-plus mr-1"></i>Add Tank Record
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Storage Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Storage Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">83%</h5>
                                <span class="description-text text-success">CAPACITY USED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">4.1°C</h5>
                                <span class="description-text text-info">AVG TEMP</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">5</h5>
                                <span class="description-text">ACTIVE TANKS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">15,000L</h5>
                                <span class="description-text">TOTAL CAPACITY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.storage-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Storage Tank Levels Chart
$(function() {
    var ctx = document.getElementById('storageChart').getContext('2d');
    var storageChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Tank 1', 'Tank 2', 'Tank 3', 'Tank 4', 'Tank 5'],
            datasets: [{
                label: 'Current Level (%)',
                data: [83, 95, 67, 78, 45],
                backgroundColor: [
                    '#dc3545', // Tank 1 - Red
                    '#dc3545', // Tank 2 - Red (95%)
                    '#28a745', // Tank 3 - Green (67%)
                    '#ffc107', // Tank 4 - Yellow (78%)
                    '#28a745'  // Tank 5 - Green (45%)
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Capacity (%)'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});

// Quick actions
function confirmDelete(recordId) {
    if (confirm('Are you sure you want to delete this storage record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk/storage/' + recordId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportStorage() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printStorage() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="tank_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('tank', this.value);
    } else {
        params.delete('tank');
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
