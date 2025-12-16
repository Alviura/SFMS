@extends('layouts.dashboard')

@section('title', 'Weight Records')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-weight mr-2"></i>Weight Records</h1>
            <p class="text-muted mb-0">Track and monitor livestock weight changes and growth patterns</p>
        </div>
        <div>
            <a href="{{ route('weight-records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Record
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
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ $totalRecords ?? '387' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 18%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-arrow-up"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Weight Gained</span>
                    <span class="info-box-number">{{ $totalGainKg ?? '1,245' }}kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Healthy growth
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Average Weight</span>
                    <span class="info-box-number">{{ $averageWeight ?? '485' }}kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> 3.2%
                        </span>
                        vs last check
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
                    <span class="info-box-text">Weight Loss</span>
                    <span class="info-box-number">{{ $weightLossCows ?? '7' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Weight Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Weight Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="trend_filter">
                                <option value="">All Trends</option>
                                <option value="gaining" {{ request('trend') == 'gaining' ? 'selected' : '' }}>Gaining</option>
                                <option value="losing" {{ request('trend') == 'losing' ? 'selected' : '' }}>Losing</option>
                                <option value="stable" {{ request('trend') == 'stable' ? 'selected' : '' }}>Stable</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="cow_filter">
                                <option value="">All Cows</option>
                                @foreach($cows ?? [] as $cow)
                                    <option value="{{ $cow->id }}" {{ request('cow_id') == $cow->id ? 'selected' : '' }}>
                                        {{ $cow->tag_id }}
                                    </option>
                                @endforeach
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
                                    <th>Record Details</th>
                                    <th>Cow</th>
                                    <th>Current Weight</th>
                                    <th>Previous Weight</th>
                                    <th>Change</th>
                                    <th>Trend</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($weightRecords ?? [] as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-weight text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">WR-{{ $record->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $record->recorded_at ? $record->recorded_at->format('M d, Y') : 'Sep 15, 2024' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->cow->tag_id ?? 'COW-001' }}</div>
                                            <small class="text-muted">{{ $record->cow->name ?? 'Bessie' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->weight ?? '485' }} kg</div>
                                            <small class="text-muted">Current weight</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">{{ $record->previous_weight ?? '478' }} kg</td>
                                    <td>
                                        @php 
                                            $change = ($record->weight ?? 485) - ($record->previous_weight ?? 478);
                                            $changeClass = $change > 0 ? 'text-success' : ($change < 0 ? 'text-danger' : 'text-muted');
                                            $changeIcon = $change > 0 ? 'fa-arrow-up' : ($change < 0 ? 'fa-arrow-down' : 'fa-minus');
                                        @endphp
                                        <div class="{{ $changeClass }}">
                                            <i class="fas {{ $changeIcon }}"></i>
                                            <strong>{{ abs($change) }} kg</strong>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            if($change > 5) {
                                                $trend = 'gaining';
                                                $trendColor = 'success';
                                            } elseif($change < -5) {
                                                $trend = 'losing';
                                                $trendColor = 'danger';
                                            } else {
                                                $trend = 'stable';
                                                $trendColor = 'info';
                                            }
                                        @endphp
                                        <span class="badge badge-{{ $trendColor }}">
                                            {{ ucfirst($trend) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('weight-records.show', $record->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('weight-records.edit', $record->id ?? 1) }}" class="btn btn-sm btn-warning">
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
                                            <i class="fas fa-weight fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Weight Records Found</h5>
                                            <p class="text-muted">Start recording weights to track livestock growth.</p>
                                            <a href="{{ route('weight-records.create') }}" class="btn btn-primary">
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportWeightRecords()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printWeightRecords()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($weightRecords ?? []) }} weight records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Weight Distribution Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Weight Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="weight-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="weightChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Weight Alerts -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Weight Alerts
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="weight-alerts">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">COW-032 - Weight Loss</div>
                                <div class="text-muted small">Lost 15kg in last month</div>
                                <small class="text-danger"><i class="fas fa-arrow-down"></i> Requires attention</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">COW-018 - Slow Growth</div>
                                <div class="text-muted small">Below expected weight gain</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Monitor closely</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">COW-025 - Excellent Growth</div>
                                <div class="text-muted small">Gained 22kg in last month</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> Healthy progress</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('weight-records.create') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-plus mr-1"></i>Record Weight
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Weight Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Weight Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">485kg</h5>
                                <span class="description-text text-success">AVG WEIGHT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">+7kg</h5>
                                <span class="description-text text-info">THIS MONTH</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">1,245kg</h5>
                                <span class="description-text">TOTAL GAIN</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">387</h5>
                                <span class="description-text">TOTAL</span>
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
.weight-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Weight Distribution Chart
$(function() {
    var ctx = document.getElementById('weightChart').getContext('2d');
    var weightChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['300-350kg', '350-400kg', '400-450kg', '450-500kg', '500-550kg', '550+kg'],
            datasets: [{
                label: 'Number of Cows',
                data: [5, 12, 18, 25, 15, 8],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Cows'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Weight Range'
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
    if (confirm('Are you sure you want to delete this weight record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/livestock/weight-records/' + recordId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportWeightRecords() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printWeightRecords() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="trend_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('trend', this.value);
    } else {
        params.delete('trend');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="cow_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('cow_id', this.value);
    } else {
        params.delete('cow_id');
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
