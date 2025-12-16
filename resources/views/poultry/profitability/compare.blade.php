@extends('layouts.dashboard')

@section('title', 'Batch Comparison')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.profitability.index') }}">Profitability</a></li>
            <li class="breadcrumb-item active">Compare Batches</li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Batch Comparison</h1>
            <p class="text-muted">Comparing {{ $comparisonData->count() }} batches</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('poultry.profitability.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Average Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Avg ROI</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($averages['roi'], 1) }}%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Avg Profit Margin</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($averages['profit_margin'], 1) }}%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Survival Rate</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($averages['survival_rate'], 1) }}%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg FCR</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($averages['fcr'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comparison Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detailed Comparison</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Farm</th>
                            <th class="text-right">Total Cost</th>
                            <th class="text-right">Revenue</th>
                            <th class="text-right">Profit</th>
                            <th class="text-right">ROI %</th>
                            <th class="text-right">Margin %</th>
                            <th class="text-right">Survival %</th>
                            <th class="text-right">FCR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comparisonData as $data)
                            @php
                                $batch = $data['batch'];
                                $prof = $data['profitability'];
                                $metrics = $data['metrics'];
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.profitability.show', $batch) }}">{{ $batch->batch_number }}</a>
                                    <br><small class="text-muted">{{ $batch->start_date->format('M d, Y') }}</small>
                                </td>
                                <td>{{ $batch->farm->name }}</td>
                                <td class="text-right">KES {{ number_format($prof['total_cost'], 0) }}</td>
                                <td class="text-right">KES {{ number_format($prof['total_revenue'], 0) }}</td>
                                <td class="text-right {{ $prof['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    KES {{ number_format($prof['gross_profit'], 0) }}
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $prof['roi'] >= $averages['roi'] ? 'success' : 'warning' }}">
                                        {{ number_format($prof['roi'], 1) }}%
                                    </span>
                                </td>
                                <td class="text-right">{{ number_format($prof['profit_margin'], 1) }}%</td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $metrics['survival_rate'] >= 90 ? 'success' : 'warning' }}">
                                        {{ number_format($metrics['survival_rate'], 1) }}%
                                    </span>
                                </td>
                                <td class="text-right">{{ number_format($metrics['fcr'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Comparison Charts -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Comparison</h6>
                </div>
                <div class="card-body">
                    <canvas id="costChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">ROI Comparison</h6>
                </div>
                <div class="card-body">
                    <canvas id="roiChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Cost Comparison Chart
const costCtx = document.getElementById('costChart');
new Chart(costCtx, {
    type: 'bar',
    data: {
        labels: [
            @foreach($comparisonData as $data)
                '{{ $data["batch"]->batch_number }}',
            @endforeach
        ],
        datasets: [{
            label: 'Total Cost',
            data: [
                @foreach($comparisonData as $data)
                    {{ $data['profitability']['total_cost'] }},
                @endforeach
            ],
            backgroundColor: '#f6c23e'
        }, {
            label: 'Revenue',
            data: [
                @foreach($comparisonData as $data)
                    {{ $data['profitability']['total_revenue'] }},
                @endforeach
            ],
            backgroundColor: '#1cc88a'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// ROI Comparison Chart
const roiCtx = document.getElementById('roiChart');
new Chart(roiCtx, {
    type: 'bar',
    data: {
        labels: [
            @foreach($comparisonData as $data)
                '{{ $data["batch"]->batch_number }}',
            @endforeach
        ],
        datasets: [{
            label: 'ROI %',
            data: [
                @foreach($comparisonData as $data)
                    {{ $data['profitability']['roi'] }},
                @endforeach
            ],
            backgroundColor: '#4e73df'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
@endsection
