@extends('layouts.dashboard')

@section('title', 'Batch Performance Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-pie mr-2"></i>Batch Performance Analysis</h1>
            <p class="text-muted mb-0">Compare efficiency metrics across all batches</p>
        </div>
        <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Filters -->
    <div class="card card-primary card-outline collapsed-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-1"></i>Filters
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.analytics.production.batch-performance') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Farm</label>
                            <select name="farm_id" class="form-control">
                                <option value="">All Farms</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                        {{ $farm->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Batch Type</label>
                            <select name="batch_type" class="form-control">
                                <option value="">All Types</option>
                                <option value="broiler" {{ request('batch_type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                <option value="layer" {{ request('batch_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Performance Overview Charts -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>FCR Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="fcrChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>Mortality Rate Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="mortalityChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>Top 5 Performing Batches (Best FCR)
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="15%">Batch Code</th>
                                <th width="20%">Farm</th>
                                <th width="10%">Type</th>
                                <th width="10%">Age (Days)</th>
                                <th width="10%">FCR</th>
                                <th width="10%">Mortality %</th>
                                <th width="10%">Birds</th>
                                <th width="10%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $topPerformers = $batchMetrics->sortBy('fcr')->take(5);
                                $rank = 1;
                            @endphp
                            @forelse($topPerformers as $metric)
                                <tr>
                                    <td>
                                        @if($rank == 1)
                                            <i class="fas fa-trophy text-warning"></i>
                                        @elseif($rank == 2)
                                            <i class="fas fa-medal text-secondary"></i>
                                        @elseif($rank == 3)
                                            <i class="fas fa-medal text-bronze"></i>
                                        @else
                                            {{ $rank }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $metric['batch']->id) }}">
                                            {{ $metric['batch']->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $metric['batch']->farm->name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $metric['batch']->batch_type == 'broiler' ? 'primary' : 'success' }}">
                                            {{ ucfirst($metric['batch']->batch_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $metric['age'] }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ number_format($metric['fcr'], 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $metric['mortality_rate'] > 5 ? 'danger' : 'warning' }}">
                                            {{ number_format($metric['mortality_rate'], 2) }}%
                                        </span>
                                    </td>
                                    <td>{{ number_format($metric['batch']->current_quantity) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $metric['batch']->status == 'active' ? 'primary' : 'secondary' }}">
                                            {{ ucfirst($metric['batch']->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @php $rank++; @endphp
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle mr-2"></i>No data available
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- All Batch Performance Details -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Detailed Batch Performance ({{ $batches->total() }} batches)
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
                            <th>Age</th>
                            <th>Birds</th>
                            <th>FCR</th>
                            <th>Mortality</th>
                            <th>Feed Consumed</th>
                            <th>Daily Gain</th>
                            @if(request('batch_type') == 'layer')
                                <th>Eggs</th>
                            @endif
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($batchMetrics as $metric)
                            <tr>
                                <td>
                                    <strong>{{ $metric['batch']->batch_code }}</strong>
                                </td>
                                <td>{{ $metric['batch']->farm->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $metric['batch']->batch_type == 'broiler' ? 'primary' : 'success' }}">
                                        {{ ucfirst($metric['batch']->batch_type) }}
                                    </span>
                                </td>
                                <td>{{ $metric['age'] }} days</td>
                                <td>
                                    <strong>{{ number_format($metric['batch']->current_quantity) }}</strong>
                                    <small class="text-muted d-block">
                                        / {{ number_format($metric['batch']->initial_quantity) }}
                                    </small>
                                </td>
                                <td>
                                    @if($metric['fcr'] > 0)
                                        <span class="badge badge-{{ $metric['fcr'] <= 1.8 ? 'success' : ($metric['fcr'] <= 2.2 ? 'warning' : 'danger') }}">
                                            {{ number_format($metric['fcr'], 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $metric['mortality_rate'] <= 3 ? 'success' : ($metric['mortality_rate'] <= 5 ? 'warning' : 'danger') }}">
                                        {{ number_format($metric['mortality_rate'], 2) }}%
                                    </span>
                                </td>
                                <td>{{ number_format($metric['feed_consumed'], 1) }} kg</td>
                                <td>
                                    @if($metric['daily_gain'] > 0)
                                        {{ number_format($metric['daily_gain'], 3) }} kg
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                @if(request('batch_type') == 'layer')
                                    <td>{{ number_format($metric['eggs_collected']) }}</td>
                                @endif
                                <td>
                                    <span class="badge badge-{{ $metric['batch']->status == 'active' ? 'primary' : 'secondary' }}">
                                        {{ ucfirst($metric['batch']->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('poultry.batches.show', $metric['batch']->id) }}" 
                                       class="btn btn-sm btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox mr-2"></i>No batches found matching the criteria
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($batches->hasPages())
            <div class="card-footer">
                {{ $batches->links() }}
            </div>
        @endif
    </div>

    <!-- Performance Insights -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Performance Insights
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success mr-2"></i>Best Practices Observed</h5>
                    <ul>
                        @php
                            $lowFCR = $batchMetrics->filter(function($m) { return $m['fcr'] > 0 && $m['fcr'] <= 1.8; })->count();
                            $lowMortality = $batchMetrics->filter(function($m) { return $m['mortality_rate'] <= 3; })->count();
                        @endphp
                        @if($lowFCR > 0)
                            <li class="text-success">{{ $lowFCR }} batch(es) achieving excellent FCR (≤1.8)</li>
                        @endif
                        @if($lowMortality > 0)
                            <li class="text-success">{{ $lowMortality }} batch(es) with low mortality (≤3%)</li>
                        @endif
                        <li class="text-info">Regular monitoring enables early intervention</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Areas Needing Attention</h5>
                    <ul>
                        @php
                            $highFCR = $batchMetrics->filter(function($m) { return $m['fcr'] > 2.2; })->count();
                            $highMortality = $batchMetrics->filter(function($m) { return $m['mortality_rate'] > 5; })->count();
                        @endphp
                        @if($highFCR > 0)
                            <li class="text-warning">{{ $highFCR }} batch(es) with high FCR (>2.2) - Review feeding practices</li>
                        @endif
                        @if($highMortality > 0)
                            <li class="text-danger">{{ $highMortality }} batch(es) with concerning mortality (>5%) - Check health protocols</li>
                        @endif
                        <li class="text-info">Compare top performers to identify best practices</li>
                    </ul>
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
.table-responsive {
    overflow-x: auto;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // FCR Distribution Chart
    var fcrData = @json($batchMetrics->pluck('fcr')->filter(function($fcr) { return $fcr > 0; })->values());
    var batchLabels = @json($batchMetrics->filter(function($m) { return $m['fcr'] > 0; })->pluck('batch.batch_code')->values());
    
    if (fcrData.length > 0) {
        var fcrCtx = document.getElementById('fcrChart').getContext('2d');
        new Chart(fcrCtx, {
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
                                return 'FCR: ' + context.parsed.y.toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'FCR'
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

    // Mortality Rate Distribution Chart
    var mortalityData = @json($batchMetrics->pluck('mortality_rate')->values());
    var mortalityLabels = @json($batchMetrics->pluck('batch.batch_code')->values());
    
    if (mortalityData.length > 0) {
        var mortalityCtx = document.getElementById('mortalityChart').getContext('2d');
        new Chart(mortalityCtx, {
            type: 'bar',
            data: {
                labels: mortalityLabels,
                datasets: [{
                    label: 'Mortality Rate (%)',
                    data: mortalityData,
                    backgroundColor: mortalityData.map(function(rate) {
                        if (rate <= 3) return 'rgba(40, 167, 69, 0.7)';
                        if (rate <= 5) return 'rgba(255, 193, 7, 0.7)';
                        return 'rgba(220, 53, 69, 0.7)';
                    }),
                    borderColor: mortalityData.map(function(rate) {
                        if (rate <= 3) return 'rgba(40, 167, 69, 1)';
                        if (rate <= 5) return 'rgba(255, 193, 7, 1)';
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
                                return 'Mortality: ' + context.parsed.y.toFixed(2) + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Mortality Rate (%)'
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
});
</script>
@stop
