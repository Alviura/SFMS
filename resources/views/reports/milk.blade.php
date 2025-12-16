@extends('layouts.dashboard')

@section('title', 'Milk Production Reports')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Milk Production Reports</h1>
            <p class="text-muted mb-0">Comprehensive milk production analytics and performance tracking</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Milk Record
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
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Production</span>
                    <span class="info-box-number">{{ number_format($totalMilkToday ?? 450, 2) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 8%
                        </span>
                        vs yesterday
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-week"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">This Week</span>
                    <span class="info-box-number">{{ number_format($totalMilkThisWeek ?? 3150, 2) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last week
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">This Month</span>
                    <span class="info-box-number">{{ number_format($totalMilkThisMonth ?? 13500, 2) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> 15%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Per Cow/Day</span>
                    <span class="info-box-number">{{ number_format(($totalMilkToday ?? 450) / 25, 1) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Above target
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Top Producing Cows Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Top Producing Cows (Last 30 Days)
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="30">Last 30 Days</option>
                                <option value="7">Last 7 Days</option>
                                <option value="1">Today</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="cow_filter">
                                <option value="">All Cows</option>
                                <option value="lactating">Lactating Only</option>
                                <option value="top10">Top 10</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Cow Details</th>
                                    <th>Breed</th>
                                    <th>Total Production</th>
                                    <th>Daily Average</th>
                                    <th>Status</th>
                                    <th>Last Record</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($milkByCow ?? [] as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cow text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $record->cow->tag_id ?? 'COW-001' }}</div>
                                                <small class="text-muted">{{ $record->cow->name ?? 'Bessie' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light">
                                            {{ $record->cow->breed ?? 'Holstein' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">{{ number_format($record->total_quantity ?? 850, 2) }}L</div>
                                            <small class="text-muted">30 days</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-primary">{{ number_format(($record->total_quantity ?? 850) / 30, 1) }}L</td>
                                    <td>
                                        <span class="badge badge-success">Lactating</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $record->last_record ?? date('M d, Y') }}</div>
                                            <small class="text-muted">{{ $record->last_time ?? '06:30 AM' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('cows.show', $record->cow_id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-records.records.index', ['cow_id' => $record->cow_id ?? 1]) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-tint"></i>
                                            </a>
                                            <a href="{{ route('milk-records.records.create', ['cow_id' => $record->cow_id ?? 1]) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-cow fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Production Data</h5>
                                            <p class="text-muted">Start recording milk production to see analytics.</p>
                                            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary">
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
                            <a href="{{ route('milk-records.records.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list mr-1"></i>All Records
                            </a>
                            <a href="{{ route('milk-records.analytics') }}" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-chart-bar mr-1"></i>Analytics
                            </a>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($milkByCow ?? []) }} producing cows
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Daily Production Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Production Trend
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="production-chart" style="height: 250px;">
                        <canvas id="dailyProductionChart" style="width: 100%; height: 100%;"></canvas>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Production Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Production Statistics
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="production-stats">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Highest Daily</div>
                                <div class="text-muted small">Peak Production Day</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($dailyProduction->max('total_quantity') ?? 520, 1) }}L</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Average Daily</div>
                                <div class="text-muted small">30-Day Average</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 78%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($dailyProduction->avg('total_quantity') ?? 405, 1) }}L</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Lowest Daily</div>
                                <div class="text-muted small">Minimum Production</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 65%"></div>
                                </div>
                                <small class="text-muted">{{ number_format($dailyProduction->min('total_quantity') ?? 330, 1) }}L</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-eye mr-1"></i>Detailed Report
                    </button>
                </div>
            </div>
            <!-- /.card -->

            <!-- Session Distribution -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Session Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">40%</h5>
                                <span class="description-text text-info">MORNING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">35%</h5>
                                <span class="description-text text-success">AFTERNOON</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">25%</h5>
                                <span class="description-text">EVENING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">25</h5>
                                <span class="description-text">ACTIVE COWS</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="chart">
                            <canvas id="sessionChart" style="height: 150px;"></canvas>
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
.production-chart {
    border: 2px dashed #dee2e6;
    border-radius: 0.25rem;
}
</style>
@stop

@section('js')
<script>
// Daily Production Chart
$(function() {
    var ctx = document.getElementById('dailyProductionChart').getContext('2d');
    var dailyProductionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sep 10', 'Sep 11', 'Sep 12', 'Sep 13', 'Sep 14', 'Sep 15', 'Sep 16'],
            datasets: [{
                label: 'Milk Production (L)',
                data: [450, 420, 380, 465, 490, 410, 455],
                backgroundColor: 'rgba(60,141,188,0.2)',
                borderColor: 'rgba(60,141,188,1)',
                pointRadius: 4,
                pointHoverRadius: 6,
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
                        text: 'Liters'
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
    
    // Session Distribution Chart
    var sessionCtx = document.getElementById('sessionChart').getContext('2d');
    var sessionChart = new Chart(sessionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Morning', 'Afternoon', 'Evening'],
            datasets: [{
                data: [40, 35, 25],
                backgroundColor: ['#17a2b8', '#28a745', '#ffc107'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});

// Filter functionality
document.querySelector('select[name="period_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('period', this.value);
    } else {
        params.delete('period');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="cow_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('cow_filter', this.value);
    } else {
        params.delete('cow_filter');
    }
    window.location.search = params.toString();
});
</script>
@stop
