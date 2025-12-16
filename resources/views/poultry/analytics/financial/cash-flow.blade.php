@extends('layouts.dashboard')

@section('title', 'Cash Flow Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-area mr-2"></i>Cash Flow Analysis</h1>
            <p class="text-muted mb-0">Track cash inflows, outflows, and net cash position</p>
        </div>
        <a href="{{ route('poultry.analytics.financial.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Financial Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Date Range Filter -->
    <div class="card card-primary card-outline collapsed-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-calendar mr-1"></i>Date Range
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.analytics.financial.cash-flow') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>Apply Date Range
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($cashInflows->sum('total'), 2) }}</h3>
                    <p>Total Cash Inflows</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>${{ number_format($cashOutflows->sum('total'), 2) }}</h3>
                    <p>Total Cash Outflows</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            @php
                $netCash = $cashInflows->sum('total') - $cashOutflows->sum('total');
            @endphp
            <div class="small-box bg-{{ $netCash >= 0 ? 'primary' : 'warning' }}">
                <div class="inner">
                    <h3>${{ number_format(abs($netCash), 2) }}</h3>
                    <p>Net Cash Flow {{ $netCash >= 0 ? '(Positive)' : '(Negative)' }}</p>
                </div>
                <div class="icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Cash Flow Trends -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Monthly Cash Flow Trends
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="cashFlowChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Inflow and Outflow Breakdown -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Cash Inflows by Source
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="inflowsChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Cash Outflows by Category
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="outflowsChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Monthly Breakdown -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Monthly Cash Flow Detail
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th>Month</th>
                            <th class="text-right">Cash Inflows</th>
                            <th class="text-right">Cash Outflows</th>
                            <th class="text-right">Net Cash Flow</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($netCashFlow as $flow)
                            <tr>
                                <td>
                                    <strong>{{ date('M Y', strtotime($flow['month'] . '-01')) }}</strong>
                                </td>
                                <td class="text-right text-success">
                                    ${{ number_format($flow['inflow'], 2) }}
                                </td>
                                <td class="text-right text-danger">
                                    ${{ number_format($flow['outflow'], 2) }}
                                </td>
                                <td class="text-right">
                                    <strong class="{{ $flow['net'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($flow['net'], 2) }}
                                    </strong>
                                </td>
                                <td class="text-center">
                                    @if($flow['net'] >= 0)
                                        <span class="badge badge-success">Positive</span>
                                    @else
                                        <span class="badge badge-danger">Negative</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-2"></i>No cash flow data available for the selected period
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($netCashFlow->isNotEmpty())
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td>TOTALS</td>
                                <td class="text-right text-success">
                                    ${{ number_format($cashInflows->sum('total'), 2) }}
                                </td>
                                <td class="text-right text-danger">
                                    ${{ number_format($cashOutflows->sum('total'), 2) }}
                                </td>
                                <td class="text-right">
                                    <strong class="{{ $netCash >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($netCash, 2) }}
                                    </strong>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Cash Flow Insights -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Cash Flow Insights
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success mr-2"></i>Positive Indicators</h5>
                    <ul>
                        @php
                            $positiveMonths = $netCashFlow->filter(function($flow) { return $flow['net'] > 0; })->count();
                            $avgInflow = $cashInflows->avg('total');
                        @endphp
                        @if($netCash > 0)
                            <li class="text-success">
                                <strong>Overall Positive:</strong> Net cash flow of ${{ number_format($netCash, 2) }}
                            </li>
                        @endif
                        @if($positiveMonths > 0)
                            <li class="text-success">
                                <strong>{{ $positiveMonths }} Positive Month(s):</strong> Consistent cash generation
                            </li>
                        @endif
                        @if($avgInflow > 0)
                            <li class="text-info">
                                <strong>Average Monthly Inflow:</strong> ${{ number_format($avgInflow, 2) }}
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Areas to Monitor</h5>
                    <ul>
                        @php
                            $negativeMonths = $netCashFlow->filter(function($flow) { return $flow['net'] < 0; })->count();
                        @endphp
                        @if($netCash < 0)
                            <li class="text-danger">
                                <strong>Negative Net Flow:</strong> Review expense management
                            </li>
                        @endif
                        @if($negativeMonths > 0)
                            <li class="text-warning">
                                <strong>{{ $negativeMonths }} Negative Month(s):</strong> Monitor cash reserves
                            </li>
                        @endif
                        <li class="text-info">
                            <strong>Collection Acceleration:</strong> Focus on timely payment collection
                        </li>
                        <li class="text-info">
                            <strong>Expense Optimization:</strong> Review recurring costs for savings opportunities
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.small-box .icon {
    font-size: 70px;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Prepare data
    var netCashFlowData = @json($netCashFlow);
    var months = netCashFlowData.map(item => {
        var date = new Date(item.month + '-01');
        return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
    });
    var inflows = netCashFlowData.map(item => parseFloat(item.inflow));
    var outflows = netCashFlowData.map(item => parseFloat(item.outflow));
    var netFlow = netCashFlowData.map(item => parseFloat(item.net));
    
    // Monthly Cash Flow Chart
    if (months.length > 0) {
        var cashFlowCtx = document.getElementById('cashFlowChart').getContext('2d');
        new Chart(cashFlowCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Cash Inflows',
                        data: inflows,
                        borderColor: 'rgba(40, 167, 69, 1)',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Cash Outflows',
                        data: outflows,
                        borderColor: 'rgba(220, 53, 69, 1)',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Net Cash Flow',
                        data: netFlow,
                        borderColor: 'rgba(0, 123, 255, 1)',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount ($)'
                        }
                    }
                }
            }
        });
    }
    
    // Inflows by Source
    var inflowData = @json($inflowBySource);
    if (inflowData.length > 0) {
        var inflowCtx = document.getElementById('inflowsChart').getContext('2d');
        new Chart(inflowCtx, {
            type: 'pie',
            data: {
                labels: inflowData.map(item => item.order_type ? item.order_type.toUpperCase() : 'Other'),
                datasets: [{
                    data: inflowData.map(item => parseFloat(item.total)),
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
                    ]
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
    
    // Outflows by Category
    var outflowData = @json($outflowByCategory);
    if (outflowData.length > 0) {
        var outflowCtx = document.getElementById('outflowsChart').getContext('2d');
        new Chart(outflowCtx, {
            type: 'pie',
            data: {
                labels: outflowData.map(item => item.cost_type ? item.cost_type.toUpperCase() : 'Other'),
                datasets: [{
                    data: outflowData.map(item => parseFloat(item.total)),
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(108, 117, 125, 0.8)',
                        'rgba(40, 167, 69, 0.8)'
                    ]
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
});
</script>
@stop
