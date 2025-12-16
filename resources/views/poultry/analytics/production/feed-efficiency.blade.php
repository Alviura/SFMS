@extends('layouts.dashboard')

@section('title', 'Feed Efficiency Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-box mr-2"></i>Feed Efficiency Analysis</h1>
            <p class="text-muted mb-0">Analyze feed conversion ratios and optimization opportunities</p>
        </div>
        <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-success">
                <span class="info-box-icon">
                    <i class="fas fa-trophy"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Best FCR</span>
                    <span class="info-box-number">
                        @if($bestPerformers->isNotEmpty())
                            {{ number_format($bestPerformers->first()['fcr'], 2) }}
                        @else
                            N/A
                        @endif
                    </span>
                    <small>Top performing batch</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-info">
                <span class="info-box-icon">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Average FCR</span>
                    <span class="info-box-number">
                        @php
                            $avgFCR = $fcrData->avg('fcr');
                        @endphp
                        {{ $avgFCR > 0 ? number_format($avgFCR, 2) : 'N/A' }}
                    </span>
                    <small>Across all batches</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-warning">
                <span class="info-box-icon">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Feed Used</span>
                    <span class="info-box-number">
                        {{ number_format($fcrData->sum('total_feed'), 0) }}
                    </span>
                    <small>Kilograms</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="info-box elevation-2 bg-danger">
                <span class="info-box-icon">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Feed Cost</span>
                    <span class="info-box-number">
                        ${{ number_format($fcrData->sum('feed_cost'), 0) }}
                    </span>
                    <small>All batches</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>FCR by Batch
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="fcrByBatchChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>FCR Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="fcrDistributionChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Trends -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Monthly FCR Trends
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="monthlyFCRChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top and Bottom Performers -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>Top 5 Best Performers
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="30%">Batch</th>
                                <th width="20%">Farm</th>
                                <th width="20%">FCR</th>
                                <th width="20%">Feed (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bestPerformers as $index => $item)
                                <tr>
                                    <td>
                                        @if($index == 0)
                                            <i class="fas fa-trophy text-warning"></i>
                                        @elseif($index == 1)
                                            <i class="fas fa-medal text-secondary"></i>
                                        @elseif($index == 2)
                                            <i class="fas fa-medal text-bronze"></i>
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $item['batch']->id) }}">
                                            {{ $item['batch']->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $item['batch']->farm->name }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ number_format($item['fcr'], 2) }}</span>
                                    </td>
                                    <td>{{ number_format($item['total_feed'], 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Top 5 Needs Improvement
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="30%">Batch</th>
                                <th width="20%">Farm</th>
                                <th width="20%">FCR</th>
                                <th width="20%">Feed (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($worstPerformers as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $item['batch']->id) }}">
                                            {{ $item['batch']->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $item['batch']->farm->name }}</td>
                                    <td>
                                        <span class="badge badge-danger">{{ number_format($item['fcr'], 2) }}</span>
                                    </td>
                                    <td>{{ number_format($item['total_feed'], 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analysis Table -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Detailed Feed Efficiency Analysis
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th>Batch Code</th>
                            <th>Farm</th>
                            <th>Type</th>
                            <th>FCR</th>
                            <th>Total Feed (kg)</th>
                            <th>Feed Cost</th>
                            <th>Cost/kg Feed</th>
                            <th>Performance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fcrData as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item['batch']->batch_code }}</strong>
                                </td>
                                <td>{{ $item['batch']->farm->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $item['batch']->batch_type == 'broiler' ? 'primary' : 'success' }}">
                                        {{ ucfirst($item['batch']->batch_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $item['fcr'] <= 1.8 ? 'success' : ($item['fcr'] <= 2.2 ? 'warning' : 'danger') }}">
                                        {{ number_format($item['fcr'], 2) }}
                                    </span>
                                </td>
                                <td>{{ number_format($item['total_feed'], 1) }}</td>
                                <td>${{ number_format($item['feed_cost'], 2) }}</td>
                                <td>
                                    @if($item['total_feed'] > 0)
                                        ${{ number_format($item['feed_cost'] / $item['total_feed'], 2) }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @if($item['fcr'] <= 1.8)
                                        <span class="badge badge-success">Excellent</span>
                                    @elseif($item['fcr'] <= 2.2)
                                        <span class="badge badge-warning">Good</span>
                                    @else
                                        <span class="badge badge-danger">Needs Attention</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('poultry.batches.show', $item['batch']->id) }}" 
                                       class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox mr-2"></i>No feed efficiency data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Insights and Recommendations -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Feed Efficiency Insights & Recommendations
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success mr-2"></i>Key Strengths</h5>
                    <ul>
                        @php
                            $excellentFCR = $fcrData->filter(function($item) { return $item['fcr'] <= 1.8; })->count();
                            $totalBatches = $fcrData->count();
                        @endphp
                        @if($excellentFCR > 0)
                            <li class="text-success">
                                <strong>{{ $excellentFCR }} batch(es)</strong> achieving excellent FCR (≤1.8)
                            </li>
                        @endif
                        @if($bestPerformers->isNotEmpty())
                            <li class="text-success">
                                Best performing batch achieved FCR of <strong>{{ number_format($bestPerformers->first()['fcr'], 2) }}</strong>
                            </li>
                        @endif
                        @if($avgFCR > 0 && $avgFCR <= 2.0)
                            <li class="text-success">
                                Average FCR of <strong>{{ number_format($avgFCR, 2) }}</strong> is within industry standards
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Improvement Opportunities</h5>
                    <ul>
                        @php
                            $poorFCR = $fcrData->filter(function($item) { return $item['fcr'] > 2.2; })->count();
                        @endphp
                        @if($poorFCR > 0)
                            <li class="text-warning">
                                <strong>{{ $poorFCR }} batch(es)</strong> with high FCR (>2.2) need attention
                            </li>
                        @endif
                        @if($avgFCR > 2.0)
                            <li class="text-danger">
                                Average FCR of <strong>{{ number_format($avgFCR, 2) }}</strong> exceeds target - review feeding protocols
                            </li>
                        @endif
                        <li class="text-info">
                            <strong>Feed Quality:</strong> Ensure consistent feed quality and proper storage
                        </li>
                        <li class="text-info">
                            <strong>Feeding Schedule:</strong> Optimize feeding times and portions
                        </li>
                        <li class="text-info">
                            <strong>Health Management:</strong> Maintain good health to maximize feed efficiency
                        </li>
                    </ul>
                </div>
            </div>

            <hr>

            <h5><i class="fas fa-chart-line text-primary mr-2"></i>Optimization Strategies</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="callout callout-success">
                        <h6><i class="fas fa-check mr-1"></i>Feed Quality</h6>
                        <p class="mb-0">Use high-quality, properly formulated feeds appropriate for bird age and type</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-info">
                        <h6><i class="fas fa-clock mr-1"></i>Feeding Schedule</h6>
                        <p class="mb-0">Maintain consistent feeding times and avoid feed wastage through proper feeders</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-warning">
                        <h6><i class="fas fa-temperature-high mr-1"></i>Environment</h6>
                        <p class="mb-0">Optimize temperature and ventilation to reduce feed energy waste</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.text-bronze {
    color: #cd7f32;
}
.callout {
    border-left: 4px solid;
    padding: 10px;
    margin-bottom: 10px;
}
.callout-success {
    border-color: #28a745;
    background-color: #d4edda;
}
.callout-info {
    border-color: #17a2b8;
    background-color: #d1ecf1;
}
.callout-warning {
    border-color: #ffc107;
    background-color: #fff3cd;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // FCR by Batch Chart
    var fcrData = @json($fcrData->pluck('fcr')->values());
    var batchLabels = @json($fcrData->pluck('batch.batch_code')->values());
    
    if (fcrData.length > 0) {
        var fcrByBatchCtx = document.getElementById('fcrByBatchChart').getContext('2d');
        new Chart(fcrByBatchCtx, {
            type: 'bar',
            data: {
                labels: batchLabels,
                datasets: [{
                    label: 'Feed Conversion Ratio',
                    data: fcrData,
                    backgroundColor: fcrData.map(function(fcr) {
                        if (fcr <= 1.8) return 'rgba(40, 167, 69, 0.7)';
                        if (fcr <= 2.2) return 'rgba(255, 193, 7, 0.7)';
                        return 'rgba(220, 53, 69, 0.7)';
                    }),
                    borderColor: fcrData.map(function(fcr) {
                        if (fcr <= 1.8) return 'rgba(40, 167, 69, 1)';
                        if (fcr <= 2.2) return 'rgba(255, 193, 7, 1)';
                        return 'rgba(220, 53, 69, 1)';
                    }),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = 'FCR: ' + context.parsed.y.toFixed(2);
                                if (context.parsed.y <= 1.8) {
                                    label += ' (Excellent)';
                                } else if (context.parsed.y <= 2.2) {
                                    label += ' (Good)';
                                } else {
                                    label += ' (Needs Improvement)';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Feed Conversion Ratio'
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    }

    // FCR Distribution Pie Chart
    var excellentCount = fcrData.filter(function(fcr) { return fcr <= 1.8; }).length;
    var goodCount = fcrData.filter(function(fcr) { return fcr > 1.8 && fcr <= 2.2; }).length;
    var poorCount = fcrData.filter(function(fcr) { return fcr > 2.2; }).length;
    
    if (fcrData.length > 0) {
        var distributionCtx = document.getElementById('fcrDistributionChart').getContext('2d');
        new Chart(distributionCtx, {
            type: 'pie',
            data: {
                labels: ['Excellent (≤1.8)', 'Good (1.8-2.2)', 'Needs Improvement (>2.2)'],
                datasets: [{
                    data: [excellentCount, goodCount, poorCount],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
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
    }

    // Monthly FCR Trends Chart
    var monthlyData = @json($monthlyFCR);
    var months = Object.keys(monthlyData);
    var monthlyFCRValues = months.map(function(month) {
        return monthlyData[month].avg_fcr;
    });
    
    if (months.length > 0) {
        var monthlyCtx = document.getElementById('monthlyFCRChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Average FCR',
                    data: monthlyFCRValues,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Average FCR'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
    }
});
</script>
@stop
