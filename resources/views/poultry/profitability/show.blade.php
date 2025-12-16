@extends('layouts.dashboard')

@section('title', 'Batch Profitability Details - ' . $batch->batch_number)

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.profitability.index') }}">Profitability</a></li>
            <li class="breadcrumb-item active">{{ $batch->batch_number }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Batch {{ $batch->batch_number }} - Profitability Analysis</h1>
            <p class="text-muted">
                {{ ucfirst($batch->batch_type) }} | {{ $batch->farm->name }} | 
                Started {{ $batch->start_date->format('M d, Y') }}
            </p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('poultry.profitability.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-primary">
                <i class="fas fa-info-circle"></i> Batch Details
            </a>
        </div>
    </div>

    <!-- Profitability Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Cost</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($profitability['total_cost'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Revenue</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($profitability['total_revenue'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-{{ $profitability['gross_profit'] >= 0 ? 'success' : 'danger' }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-{{ $profitability['gross_profit'] >= 0 ? 'success' : 'danger' }} text-uppercase mb-1">Gross Profit</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($profitability['gross_profit'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">ROI</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($profitability['roi'], 1) }}%</div>
                    <small class="text-muted">Profit Margin: {{ number_format($profitability['profit_margin'], 1) }}%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Cost Breakdown -->
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Breakdown</h6>
                </div>
                <div class="card-body">
                    <canvas id="costBreakdownChart" height="200"></canvas>
                    <div class="mt-3">
                        <table class="table table-sm">
                            @foreach($costBreakdown as $type => $data)
                                <tr>
                                    <td>{{ ucwords(str_replace('_', ' ', $type)) }}</td>
                                    <td class="text-right">KES {{ number_format($data['amount'], 2) }}</td>
                                    <td class="text-right">{{ number_format($data['percentage'], 1) }}%</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Performance Metrics</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="border-left-primary pl-3">
                                <div class="text-xs text-muted">Survival Rate</div>
                                <div class="h5 font-weight-bold">{{ number_format($performanceMetrics['survival_rate'], 1) }}%</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border-left-info pl-3">
                                <div class="text-xs text-muted">FCR</div>
                                <div class="h5 font-weight-bold">{{ number_format($performanceMetrics['fcr'], 2) }}</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border-left-warning pl-3">
                                <div class="text-xs text-muted">Cost per Bird</div>
                                <div class="h5 font-weight-bold">KES {{ number_format($performanceMetrics['cost_per_bird'], 2) }}</div>
                            </div>
                        </div>
                        @if($batch->batch_type === 'broilers' && $performanceMetrics['cost_per_kg'] > 0)
                            <div class="col-6 mb-3">
                                <div class="border-left-success pl-3">
                                    <div class="text-xs text-muted">Cost per Kg</div>
                                    <div class="h5 font-weight-bold">KES {{ number_format($performanceMetrics['cost_per_kg'], 2) }}</div>
                                </div>
                            </div>
                        @endif
                        @if($batch->batch_type === 'layers' && $performanceMetrics['cost_per_dozen'] > 0)
                            <div class="col-6 mb-3">
                                <div class="border-left-success pl-3">
                                    <div class="text-xs text-muted">Cost per Dozen</div>
                                    <div class="h5 font-weight-bold">KES {{ number_format($performanceMetrics['cost_per_dozen'], 2) }}</div>
                                </div>
                            </div>
                        @endif
                        <div class="col-12">
                            <div class="border-left-primary pl-3">
                                <div class="text-xs text-muted">Production Efficiency</div>
                                <div class="h5 font-weight-bold">{{ number_format($performanceMetrics['production_efficiency'], 1) }}%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Farm Comparison -->
    @if($comparison['farm_average'])
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Comparison with Farm Average</h6>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $comparison['comparison'] }}</p>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Survival Rate:</strong><br>
                            This Batch: {{ number_format($comparison['batch_metrics']['survival_rate'], 1) }}%<br>
                            Farm Avg: {{ number_format($comparison['farm_average']['survival_rate'], 1) }}%
                        </div>
                        <div class="col-md-4">
                            <strong>FCR:</strong><br>
                            This Batch: {{ number_format($comparison['batch_metrics']['fcr'], 2) }}<br>
                            Farm Avg: {{ number_format($comparison['farm_average']['fcr'], 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Cost per Bird:</strong><br>
                            This Batch: KES {{ number_format($comparison['batch_metrics']['cost_per_bird'], 2) }}<br>
                            Farm Avg: KES {{ number_format($comparison['farm_average']['cost_per_bird'], 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Cost Timeline -->
    @if(!empty($costTimeline))
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Timeline</h6>
                </div>
                <div class="card-body">
                    <canvas id="costTimelineChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Cost Breakdown Pie Chart
const costBreakdownCtx = document.getElementById('costBreakdownChart');
new Chart(costBreakdownCtx, {
    type: 'doughnut',
    data: {
        labels: [
            @foreach($costBreakdown as $type => $data)
                '{{ ucwords(str_replace("_", " ", $type)) }}',
            @endforeach
        ],
        datasets: [{
            data: [
                @foreach($costBreakdown as $type => $data)
                    {{ $data['amount'] }},
                @endforeach
            ],
            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#2e59d9']
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right'
            }
        }
    }
});

// Cost Timeline Chart
@if(!empty($costTimeline))
const costTimelineCtx = document.getElementById('costTimelineChart');
new Chart(costTimelineCtx, {
    type: 'line',
    data: {
        labels: [
            @foreach($costTimeline as $week)
                '{{ $week['period'] }}',
            @endforeach
        ],
        datasets: [{
            label: 'Weekly Cost',
            data: [
                @foreach($costTimeline as $week)
                    {{ $week['total'] }},
                @endforeach
            ],
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.1)',
            tension: 0.3
        }]
    },
    options: {
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
@endif
</script>
@endpush
@endsection
