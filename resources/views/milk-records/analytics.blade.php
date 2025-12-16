@extends('layouts.dashboard')

@section('title', 'Milk Analytics')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Milk Analytics</h1>
            <p class="text-muted mb-0">Advanced milk production analytics and performance insights</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.index') }}" class="btn btn-outline-primary mr-2">
                <i class="fas fa-arrow-left mr-2"></i>Back to Records
            </a>
            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Record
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
                    <span class="info-box-text">Total Production</span>
                    <span class="info-box-number">{{ $totalProduction ?? '78,650' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Daily Average</span>
                    <span class="info-box-number">{{ $dailyAverage ?? '2,537' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 87%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Trending up
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Quality Index</span>
                    <span class="info-box-number">{{ $qualityIndex ?? '94.2' }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 94%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-award"></i> Excellent
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Revenue</span>
                    <span class="info-box-number">{{ $totalRevenue ?? '$42,850' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 91%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 8.5%
                        </span>
                        increase
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Production Analytics Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Production Analytics
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('period', 'month') == 'month' ? 'selected' : '' }}>This Month</option>
                                <option value="quarter" {{ request('period') == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                                <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>This Year</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="chart_type">
                                <option value="line" {{ request('chart_type', 'line') == 'line' ? 'selected' : '' }}>Line Chart</option>
                                <option value="bar" {{ request('chart_type') == 'bar' ? 'selected' : '' }}>Bar Chart</option>
                                <option value="area" {{ request('chart_type') == 'area' ? 'selected' : '' }}>Area Chart</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="analytics-chart" style="height: 400px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="productionChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 text-center">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 12%</span>
                                <h5 class="description-header">78,650L</h5>
                                <span class="description-text">TOTAL PRODUCTION</span>
                            </div>
                        </div>
                        <div class="col-sm-3 text-center">
                            <div class="description-block border-right">
                                <span class="description-percentage text-info"><i class="fas fa-caret-up"></i> 3.5%</span>
                                <h5 class="description-header">2,537L</h5>
                                <span class="description-text">DAILY AVERAGE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 text-center">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 5.2%</span>
                                <h5 class="description-header">94.2%</h5>
                                <span class="description-text">QUALITY INDEX</span>
                            </div>
                        </div>
                        <div class="col-sm-3 text-center">
                            <div class="description-block">
                                <span class="description-percentage text-warning"><i class="fas fa-caret-up"></i> 8.5%</span>
                                <h5 class="description-header">$42,850</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Performance Comparison -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>
                        Performance Comparison
                    </h3>
                </div>
                <div class="card-body">
                    <div class="comparison-chart" style="height: 300px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="comparisonChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Top Performers -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Performers
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="top-performers">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">COW-025</div>
                                <small class="text-muted">Holstein Friesian</small>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold">847L</div>
                                <small class="text-success">+12.5%</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">COW-032</div>
                                <small class="text-muted">Jersey</small>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold">782L</div>
                                <small class="text-info">+8.3%</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">COW-018</div>
                                <small class="text-muted">Ayrshire</small>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold">756L</div>
                                <small class="text-warning">+5.7%</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-primary">COW-041</div>
                                <small class="text-muted">Guernsey</small>
                            </div>
                            <div class="text-right">
                                <div class="font-weight-bold">723L</div>
                                <small class="text-primary">+3.2%</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-records.records.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-list mr-1"></i>View All Records
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quality Metrics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-microscope mr-1"></i>
                        Quality Metrics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="quality-chart" style="height: 200px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="qualityChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">3.8%</h5>
                                <span class="description-text">AVG FAT</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">3.2%</h5>
                                <span class="description-text">PROTEIN</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">4.9</h5>
                                <span class="description-text">PH LEVEL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Trends Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Trends Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="trends-list">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-sm">Morning Production</span>
                                <span class="text-success font-weight-bold">+15.2%</span>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-sm">Evening Production</span>
                                <span class="text-info font-weight-bold">+8.7%</span>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-info" style="width: 72%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-sm">Quality Score</span>
                                <span class="text-warning font-weight-bold">+5.3%</span>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning" style="width: 94%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-sm">Feed Efficiency</span>
                                <span class="text-primary font-weight-bold">+3.1%</span>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-primary" style="width: 78%"></div>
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
.analytics-chart, .comparison-chart, .quality-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Production Analytics Chart
$(function() {
    var ctx = document.getElementById('productionChart').getContext('2d');
    var productionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Milk Production (L)',
                data: [18500, 19200, 18800, 20150],
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }, {
                label: 'Quality Score',
                data: [92, 94, 93, 96],
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 3,
                fill: false,
                tension: 0.4,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    min: 15000,
                    title: {
                        display: true,
                        text: 'Production (Liters)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    min: 80,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Quality Score'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
    
    // Performance Comparison Chart
    var ctx2 = document.getElementById('comparisonChart').getContext('2d');
    var comparisonChart = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['This Month', 'Last Month', 'Same Month Last Year'],
            datasets: [{
                label: 'Production (L)',
                data: [78650, 70200, 65800],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107'],
                borderWidth: 1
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
                        text: 'Production (Liters)'
                    }
                }
            }
        }
    });
    
    // Quality Metrics Chart
    var ctx3 = document.getElementById('qualityChart').getContext('2d');
    var qualityChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Fat Content', 'Protein', 'Lactose', 'Other'],
            datasets: [{
                data: [3.8, 3.2, 4.7, 88.3],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#f8f9fa'],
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

document.querySelector('select[name="chart_type"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('chart_type', this.value);
    } else {
        params.delete('chart_type');
    }
    window.location.search = params.toString();
});
</script>
@stop
