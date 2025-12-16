@extends('layouts.dashboard')

@section('title', 'Production Trends Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Production Trends Analysis</h1>
            <p class="text-muted mb-0">Historical performance overview and patterns</p>
        </div>
        <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Time Period Selector -->
    <div class="card card-primary card-outline collapsed-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-calendar mr-1"></i>Time Period
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.analytics.production.trends') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Analysis Period</label>
                            <select name="months" class="form-control" onchange="this.form.submit()">
                                <option value="3" {{ request('months', 6) == 3 ? 'selected' : '' }}>Last 3 Months</option>
                                <option value="6" {{ request('months', 6) == 6 ? 'selected' : '' }}>Last 6 Months</option>
                                <option value="12" {{ request('months', 6) == 12 ? 'selected' : '' }}>Last 12 Months</option>
                                <option value="24" {{ request('months', 6) == 24 ? 'selected' : '' }}>Last 24 Months</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Viewing trends for the last {{ $months }} months</strong> - 
                            Use the dropdown to adjust the time period for analysis
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="info-box elevation-2 bg-success">
                <span class="info-box-icon">
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Eggs Collected</span>
                    <span class="info-box-number">
                        {{ number_format($eggTrends->sum('total')) }}
                    </span>
                    <small>Past {{ $months }} months</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="info-box elevation-2 bg-info">
                <span class="info-box-icon">
                    <i class="fas fa-kiwi-bird"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Birds Placed</span>
                    <span class="info-box-number">
                        {{ number_format($populationTrends->sum('total')) }}
                    </span>
                    <small>Past {{ $months }} months</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="info-box elevation-2 bg-warning">
                <span class="info-box-icon">
                    <i class="fas fa-box"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Consumed</span>
                    <span class="info-box-number">
                        {{ number_format($feedTrends->sum('total'), 0) }} kg
                    </span>
                    <small>Past {{ $months }} months</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Egg Production Trends -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Egg Production Trends
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="card-refresh" 
                                data-source="widgets.html" data-source-selector="#card-refresh-content">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="eggTrendsChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Population and Feed Trends -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>Bird Population Trends
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="populationTrendsChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>Feed Consumption Trends
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="feedTrendsChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Combined Multi-Metric View -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>Combined Production Metrics Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="combinedMetricsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics Table -->
    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Monthly Statistics Breakdown
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th>Month</th>
                            <th>Eggs Collected</th>
                            <th>Birds Placed</th>
                            <th>Feed Consumed (kg)</th>
                            <th>Avg Daily Eggs</th>
                            <th>Avg Daily Feed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Merge all data by month
                            $allMonths = collect();
                            
                            foreach($eggTrends as $egg) {
                                $allMonths[$egg->month] = [
                                    'eggs' => $egg->total,
                                    'population' => 0,
                                    'feed' => 0
                                ];
                            }
                            
                            foreach($populationTrends as $pop) {
                                if(!isset($allMonths[$pop->month])) {
                                    $allMonths[$pop->month] = ['eggs' => 0, 'population' => 0, 'feed' => 0];
                                }
                                $allMonths[$pop->month]['population'] = $pop->total;
                            }
                            
                            foreach($feedTrends as $feed) {
                                if(!isset($allMonths[$feed->month])) {
                                    $allMonths[$feed->month] = ['eggs' => 0, 'population' => 0, 'feed' => 0];
                                }
                                $allMonths[$feed->month]['feed'] = $feed->total;
                            }
                            
                            $allMonths = $allMonths->sortKeys();
                        @endphp
                        
                        @forelse($allMonths as $month => $data)
                            @php
                                $daysInMonth = 30; // Approximate
                                $avgDailyEggs = $data['eggs'] / $daysInMonth;
                                $avgDailyFeed = $data['feed'] / $daysInMonth;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ date('M Y', strtotime($month . '-01')) }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-success">{{ number_format($data['eggs']) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ number_format($data['population']) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">{{ number_format($data['feed'], 1) }}</span>
                                </td>
                                <td>{{ number_format($avgDailyEggs, 0) }}</td>
                                <td>{{ number_format($avgDailyFeed, 1) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-2"></i>No production data available for the selected period
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($allMonths->isNotEmpty())
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td>TOTALS</td>
                                <td>
                                    <span class="badge badge-success">{{ number_format($eggTrends->sum('total')) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ number_format($populationTrends->sum('total')) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">{{ number_format($feedTrends->sum('total'), 1) }}</span>
                                </td>
                                <td colspan="2">-</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Insights Section -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Pattern Analysis & Insights
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-chart-line text-success mr-2"></i>Observed Trends</h5>
                    <ul>
                        @php
                            $avgEggsPerMonth = $eggTrends->count() > 0 ? $eggTrends->sum('total') / $eggTrends->count() : 0;
                            $avgPopPerMonth = $populationTrends->count() > 0 ? $populationTrends->sum('total') / $populationTrends->count() : 0;
                            $avgFeedPerMonth = $feedTrends->count() > 0 ? $feedTrends->sum('total') / $feedTrends->count() : 0;
                            
                            // Check for growth trends
                            $recentEggs = $eggTrends->take(-3)->sum('total');
                            $olderEggs = $eggTrends->take(3)->sum('total');
                            $eggGrowth = $olderEggs > 0 ? (($recentEggs - $olderEggs) / $olderEggs) * 100 : 0;
                        @endphp
                        
                        @if($avgEggsPerMonth > 0)
                            <li class="text-info">
                                Average monthly egg production: <strong>{{ number_format($avgEggsPerMonth, 0) }}</strong> eggs
                            </li>
                        @endif
                        
                        @if($eggGrowth > 10)
                            <li class="text-success">
                                Egg production showing <strong>{{ number_format($eggGrowth, 1) }}%</strong> growth trend
                            </li>
                        @elseif($eggGrowth < -10)
                            <li class="text-warning">
                                Egg production declined by <strong>{{ number_format(abs($eggGrowth), 1) }}%</strong> - investigate causes
                            </li>
                        @else
                            <li class="text-info">
                                Egg production relatively stable
                            </li>
                        @endif
                        
                        @if($avgPopPerMonth > 0)
                            <li class="text-info">
                                Average monthly bird placements: <strong>{{ number_format($avgPopPerMonth, 0) }}</strong> birds
                            </li>
                        @endif
                        
                        @if($avgFeedPerMonth > 0)
                            <li class="text-info">
                                Average monthly feed consumption: <strong>{{ number_format($avgFeedPerMonth, 0) }}</strong> kg
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Action Items</h5>
                    <ul>
                        @if($eggGrowth < -10)
                            <li class="text-danger">
                                <strong>Priority:</strong> Investigate declining egg production - check flock health and nutrition
                            </li>
                        @endif
                        
                        @if($populationTrends->isEmpty())
                            <li class="text-warning">
                                Consider planning new batch placements to maintain production levels
                            </li>
                        @endif
                        
                        <li class="text-info">
                            Monitor seasonal patterns to optimize production planning
                        </li>
                        
                        <li class="text-info">
                            Compare feed consumption with production output for efficiency gains
                        </li>
                        
                        <li class="text-info">
                            Use trend data to forecast future production and plan accordingly
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-bolt mr-1"></i>Quick Actions
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-outline-primary btn-block">
                        <i class="fas fa-layer-group mr-1"></i>View All Batches
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('poultry.analytics.production.feed-efficiency') }}" class="btn btn-outline-success btn-block">
                        <i class="fas fa-box mr-1"></i>Feed Efficiency
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('poultry.reports.cost.index') }}" class="btn btn-outline-warning btn-block">
                        <i class="fas fa-chart-pie mr-1"></i>Cost Reports
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-outline-secondary btn-block">
                        <i class="fas fa-home mr-1"></i>Analytics Home
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.info-box {
    min-height: 90px;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Prepare data
    var eggData = @json($eggTrends);
    var populationData = @json($populationTrends);
    var feedData = @json($feedTrends);
    
    // Create comprehensive month list
    var allMonths = new Set();
    eggData.forEach(item => allMonths.add(item.month));
    populationData.forEach(item => allMonths.add(item.month));
    feedData.forEach(item => allMonths.add(item.month));
    
    var months = Array.from(allMonths).sort();
    var monthLabels = months.map(function(month) {
        var date = new Date(month + '-01');
        return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
    });
    
    // Map data to months
    var eggValues = months.map(month => {
        var found = eggData.find(item => item.month === month);
        return found ? parseInt(found.total) : 0;
    });
    
    var populationValues = months.map(month => {
        var found = populationData.find(item => item.month === month);
        return found ? parseInt(found.total) : 0;
    });
    
    var feedValues = months.map(month => {
        var found = feedData.find(item => item.month === month);
        return found ? parseFloat(found.total) : 0;
    });
    
    // Egg Production Trends Chart
    var eggCtx = document.getElementById('eggTrendsChart').getContext('2d');
    new Chart(eggCtx, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Eggs Collected',
                data: eggValues,
                borderColor: 'rgba(40, 167, 69, 1)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7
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
                            return 'Eggs: ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Eggs'
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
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
    
    // Population Trends Chart
    var popCtx = document.getElementById('populationTrendsChart').getContext('2d');
    new Chart(popCtx, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Birds Placed',
                data: populationValues,
                backgroundColor: 'rgba(23, 162, 184, 0.7)',
                borderColor: 'rgba(23, 162, 184, 1)',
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
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Birds'
                    }
                }
            }
        }
    });
    
    // Feed Trends Chart
    var feedCtx = document.getElementById('feedTrendsChart').getContext('2d');
    new Chart(feedCtx, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [{
                label: 'Feed Consumed (kg)',
                data: feedValues,
                backgroundColor: 'rgba(255, 193, 7, 0.7)',
                borderColor: 'rgba(255, 193, 7, 1)',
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
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Feed (kg)'
                    }
                }
            }
        }
    });
    
    // Combined Metrics Chart
    var combinedCtx = document.getElementById('combinedMetricsChart').getContext('2d');
    new Chart(combinedCtx, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [
                {
                    label: 'Eggs (scaled)',
                    data: eggValues.map(v => v / 100), // Scale down for visibility
                    borderColor: 'rgba(40, 167, 69, 1)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y'
                },
                {
                    label: 'Birds Placed',
                    data: populationValues,
                    borderColor: 'rgba(23, 162, 184, 1)',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y1'
                },
                {
                    label: 'Feed (kg)',
                    data: feedValues,
                    borderColor: 'rgba(255, 193, 7, 1)',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y2'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Eggs (÷100)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Birds'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                },
                y2: {
                    type: 'linear',
                    display: false,
                    position: 'right'
                }
            }
        }
    });
});
</script>
@stop
