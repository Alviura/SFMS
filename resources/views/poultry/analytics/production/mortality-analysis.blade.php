@extends('layouts.dashboard')

@section('title', 'Mortality Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-skull-crossbones mr-2"></i>Mortality Analysis</h1>
            <p class="text-muted mb-0">Track and analyze bird mortality patterns</p>
        </div>
        <div>
            <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>Back to Analytics
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Date Filter -->
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter mr-1"></i>Filter Period</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.analytics.production.mortality-analysis') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" 
                                   value="{{ $startDate }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" 
                                   value="{{ $endDate }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search mr-1"></i>Apply Filter
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($dailyMortality->sum('total')) }}</h3>
                    <p>Total Deaths</p>
                </div>
                <div class="icon">
                    <i class="fas fa-skull-crossbones"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($dailyMortality->avg('total'), 1) }}</h3>
                    <p>Avg Daily Deaths</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $batchMortality->count() }}</h3>
                    <p>Affected Batches</p>
                </div>
                <div class="icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $mortalityCauses->count() }}</h3>
                    <p>Recorded Causes</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daily Mortality Trend -->
        <div class="col-md-8">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Daily Mortality Trend
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="dailyMortalityChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Mortality by Cause -->
        <div class="col-md-4">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Mortality by Cause
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="mortalityCauseChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 10 Batches with Highest Mortality -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Top 10 Batches with Highest Mortality
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Batch Code</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th>Initial Qty</th>
                                    <th>Current Qty</th>
                                    <th>Total Deaths</th>
                                    <th>Mortality Rate</th>
                                    <th>Age (Days)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batchMortality as $index => $batch)
                                <tr>
                                    <td><strong>#{{ $index + 1 }}</strong></td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $batch->id) }}">
                                            {{ $batch->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $batch->farm->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $batch->batch_type == 'broiler' ? 'danger' : 'warning' }}">
                                            {{ ucfirst($batch->batch_type) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($batch->initial_quantity) }}</td>
                                    <td>{{ number_format($batch->current_quantity) }}</td>
                                    <td class="text-danger">
                                        <strong>{{ number_format($batch->total_mortality) }}</strong>
                                    </td>
                                    <td>
                                        @php
                                            $rate = ($batch->total_mortality / $batch->initial_quantity) * 100;
                                            $badgeClass = $rate > 10 ? 'danger' : ($rate > 5 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ number_format($rate, 2) }}%
                                        </span>
                                    </td>
                                    <td>{{ $batch->current_age }}</td>
                                    <td>
                                        <span class="badge badge-{{ $batch->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($batch->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        No mortality data available for the selected period
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mortality by Farm -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-industry mr-1"></i>
                        Average Mortality Rate by Farm
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="farmMortalityChart" style="height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Recommendations
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5><i class="icon fas fa-info-circle"></i> Key Insights:</h5>
                        <ul class="mb-0">
                            @if($dailyMortality->avg('total') > 50)
                                <li><strong>High Average Daily Mortality:</strong> Consider reviewing biosecurity measures and health protocols.</li>
                            @endif
                            @if($batchMortality->where('total_mortality', '>', function($b) { return $b->initial_quantity * 0.1; })->count() > 0)
                                <li><strong>Batches with >10% Mortality:</strong> Investigate environmental conditions and feed quality.</li>
                            @endif
                            @if($mortalityCauses->where('total', '>', 100)->count() > 0)
                                <li><strong>Major Mortality Causes Identified:</strong> Focus on preventive measures for top causes.</li>
                            @endif
                            <li><strong>Regular Monitoring:</strong> Continue daily health checks and maintain detailed records.</li>
                            <li><strong>Vaccination Schedule:</strong> Ensure all batches follow the recommended vaccination program.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.small-box > .icon {
    font-size: 70px;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Daily Mortality Trend Chart
var dailyCtx = document.getElementById('dailyMortalityChart').getContext('2d');
var dailyChart = new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($dailyMortality->pluck('date')->map(function($d) { return \Carbon\Carbon::parse($d)->format('M d'); })) !!},
        datasets: [{
            label: 'Daily Deaths',
            data: {!! json_encode($dailyMortality->pluck('total')) !!},
            borderColor: 'rgb(220, 53, 69)',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.4,
            fill: true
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
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// Mortality by Cause Chart
@if($mortalityCauses->isNotEmpty())
var causeCtx = document.getElementById('mortalityCauseChart').getContext('2d');
var causeChart = new Chart(causeCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($mortalityCauses->pluck('mortality_reason')) !!},
        datasets: [{
            data: {!! json_encode($mortalityCauses->pluck('total')) !!},
            backgroundColor: [
                'rgba(220, 53, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(0, 123, 255, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(108, 117, 125, 0.8)',
                'rgba(23, 162, 184, 0.8)'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12,
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});
@else
// Show empty state message
document.getElementById('mortalityCauseChart').parentElement.innerHTML = 
    '<div class="text-center py-5 text-muted"><i class="fas fa-chart-pie fa-3x mb-3"></i><p>No mortality cause data available</p></div>';
@endif

// Farm Mortality Chart
@if($farmMortality->isNotEmpty())
var farmCtx = document.getElementById('farmMortalityChart').getContext('2d');
var farmChart = new Chart(farmCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($farmMortality->map(function($f) { return $f->farm->name ?? 'Unknown'; })) !!},
        datasets: [{
            label: 'Average Mortality Rate (%)',
            data: {!! json_encode($farmMortality->pluck('avg_rate')) !!},
            backgroundColor: function(context) {
                var value = context.parsed.y;
                if (value > 10) return 'rgba(220, 53, 69, 0.8)';
                if (value > 5) return 'rgba(255, 193, 7, 0.8)';
                return 'rgba(40, 167, 69, 0.8)';
            },
            borderWidth: 1,
            borderColor: '#fff'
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
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});
@else
document.getElementById('farmMortalityChart').parentElement.innerHTML = 
    '<div class="text-center py-5 text-muted"><i class="fas fa-chart-bar fa-3x mb-3"></i><p>No farm mortality data available</p></div>';
@endif
</script>
@stop
