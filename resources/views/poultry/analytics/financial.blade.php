@extends('adminlte::page')

@section('title', 'Financial KPIs')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1><i class="fas fa-dollar-sign"></i> Financial KPIs & Performance</h1>
        <a href="{{ route('poultry.analytics.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
@stop

@section('content')
<div class="row">
    <!-- Profitability by Batch -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title"><i class="fas fa-chart-bar"></i> Profitability by Batch</h3>
            </div>
            <div class="card-body">
                <canvas id="profitabilityChart" height="70"></canvas>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="card-title"><i class="fas fa-chart-pie"></i> Cost Breakdown</h3>
            </div>
            <div class="card-body">
                <canvas id="costBreakdownChart" height="70"></canvas>
                <div class="mt-3">
                    <table class="table table-sm">
                        <tr>
                            <td><i class="fas fa-circle text-warning"></i> Feed</td>
                            <td class="text-right"><strong>{{ $costBreakdown['feed'] ?? 60 }}%</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-circle text-danger"></i> Health</td>
                            <td class="text-right"><strong>{{ $costBreakdown['health'] ?? 15 }}%</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-circle text-info"></i> Labor</td>
                            <td class="text-right"><strong>{{ $costBreakdown['labor'] ?? 15 }}%</strong></td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-circle text-success"></i> Utilities</td>
                            <td class="text-right"><strong>{{ $costBreakdown['utilities'] ?? 10 }}%</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Revenue vs Expenses -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title"><i class="fas fa-chart-area"></i> Revenue vs Expenses Trend (12 Months)</h3>
            </div>
            <div class="card-body">
                <canvas id="revenueVsExpensesChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- ROI by Batch Type -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title"><i class="fas fa-percentage"></i> ROI by Production Type</h3>
            </div>
            <div class="card-body">
                <canvas id="roiChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Cash Flow Analysis -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title"><i class="fas fa-money-bill-wave"></i> Cash Flow (6 Months)</h3>
            </div>
            <div class="card-body">
                <canvas id="cashFlowChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Financial Metrics Table -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-table"></i> Batch Financial Performance</h3>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Type</th>
                            <th>Total Revenue</th>
                            <th>Total Costs</th>
                            <th>Profit</th>
                            <th>Margin %</th>
                            <th>ROI %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profitabilityByBatch ?? [] as $batch)
                        <tr>
                            <td>{{ $batch['batch_number'] }}</td>
                            <td><span class="badge badge-info">{{ ucfirst($batch['type']) }}</span></td>
                            <td>${{ number_format($batch['revenue'], 2) }}</td>
                            <td>${{ number_format($batch['costs'], 2) }}</td>
                            <td>
                                <span class="text-{{ $batch['profit'] > 0 ? 'success' : 'danger' }}">
                                    ${{ number_format($batch['profit'], 2) }}
                                </span>
                            </td>
                            <td>{{ number_format($batch['margin'], 1) }}%</td>
                            <td>
                                <span class="badge badge-{{ $batch['roi'] > 20 ? 'success' : ($batch['roi'] > 10 ? 'warning' : 'danger') }}">
                                    {{ number_format($batch['roi'], 1) }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center">No batch data available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Key Financial Ratios -->
<div class="row">
    <div class="col-md-3">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Gross Profit Margin</span>
                <span class="info-box-number">35.5%</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Average ROI</span>
                <span class="info-box-number">28.3%</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-coins"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Cost per Bird</span>
                <span class="info-box-number">$12.50</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-danger">
            <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Break-even Point</span>
                <span class="info-box-number">75%</span>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Profitability by Batch
new Chart(document.getElementById('profitabilityChart'), {
    type: 'bar',
    data: {
        labels: ['Batch A', 'Batch B', 'Batch C', 'Batch D', 'Batch E'],
        datasets: [{
            label: 'Revenue',
            data: [15000, 18000, 16500, 19000, 17000],
            backgroundColor: 'rgba(40, 167, 69, 0.7)'
        }, {
            label: 'Costs',
            data: [10000, 12000, 11000, 12500, 11500],
            backgroundColor: 'rgba(220, 53, 69, 0.7)'
        }, {
            label: 'Profit',
            data: [5000, 6000, 5500, 6500, 5500],
            backgroundColor: 'rgba(23, 162, 184, 0.7)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});

// Cost Breakdown
new Chart(document.getElementById('costBreakdownChart'), {
    type: 'doughnut',
    data: {
        labels: ['Feed', 'Health', 'Labor', 'Utilities'],
        datasets: [{
            data: [60, 15, 15, 10],
            backgroundColor: [
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)',
                'rgba(23, 162, 184, 0.8)',
                'rgba(40, 167, 69, 0.8)'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});

// Revenue vs Expenses
new Chart(document.getElementById('revenueVsExpensesChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Revenue',
            data: [25000, 28000, 26500, 30000, 32000, 35000, 33000, 36000, 38000, 40000, 42000, 45000],
            borderColor: 'rgb(40, 167, 69)',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            fill: true,
            tension: 0.4
        }, {
            label: 'Expenses',
            data: [18000, 20000, 19000, 21500, 23000, 25000, 24000, 26000, 27500, 29000, 30500, 32000],
            borderColor: 'rgb(220, 53, 69)',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true } }
    }
});

// ROI by Type
new Chart(document.getElementById('roiChart'), {
    type: 'bar',
    data: {
        labels: ['Broilers', 'Layers (Eggs)', 'Mixed'],
        datasets: [{
            label: 'ROI %',
            data: [25, 32, 28],
            backgroundColor: [
                'rgba(255, 193, 7, 0.7)',
                'rgba(111, 66, 193, 0.7)',
                'rgba(23, 162, 184, 0.7)'
            ]
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});

// Cash Flow
new Chart(document.getElementById('cashFlowChart'), {
    type: 'bar',
    data: {
        labels: ['Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6'],
        datasets: [{
            label: 'Inflow',
            data: [35000, 38000, 40000, 42000, 45000, 48000],
            backgroundColor: 'rgba(40, 167, 69, 0.7)'
        }, {
            label: 'Outflow',
            data: [-25000, -27000, -28000, -30000, -32000, -33000],
            backgroundColor: 'rgba(220, 53, 69, 0.7)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: false } }
    }
});
</script>
@stop
