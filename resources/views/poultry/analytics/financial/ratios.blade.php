@extends('layouts.dashboard')

@section('title', 'Financial Ratios & Metrics')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-calculator mr-2"></i>Financial Ratios & Metrics</h1>
            <p class="text-muted mb-0">Key performance indicators and financial health metrics</p>
        </div>
        <a href="{{ route('poultry.analytics.financial.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Financial Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Period Selector -->
    <div class="card card-primary card-outline collapsed-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-calendar mr-1"></i>Analysis Period
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.analytics.financial.ratios') }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Select Period</label>
                            <select name="period" class="form-control" onchange="this.form.submit()">
                                <option value="current_month" {{ $period == 'current_month' ? 'selected' : '' }}>Current Month</option>
                                <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="quarter" {{ $period == 'quarter' ? 'selected' : '' }}>Current Quarter</option>
                                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Current Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Period:</strong> {{ date('M d, Y', strtotime($startDate)) }} - {{ date('M d, Y', strtotime($endDate)) }}
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Key Financial Metrics -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($ratios['gross_margin'], 1) }}%</h3>
                    <p>Gross Profit Margin</p>
                </div>
                <div class="icon">
                    <i class="fas fa-percentage"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $ratios['return_on_sales'] > 15 ? 'primary' : 'warning' }}">
                <div class="inner">
                    <h3>{{ number_format($ratios['return_on_sales'], 1) }}%</h3>
                    <p>Return on Sales</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($ratios['feed_cost_percentage'], 1) }}%</h3>
                    <p>Feed Cost % of Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($ratios['avg_days_to_pay'], 0) }}</h3>
                    <p>Avg Days to Pay</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Income Statement Summary -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice-dollar mr-1"></i>Income Statement Summary
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Revenue</strong></td>
                            <td class="text-right text-success">
                                <strong>${{ number_format($ratios['revenue'], 2) }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Cost of Sales</strong></td>
                            <td class="text-right text-danger">
                                ${{ number_format($ratios['costs'], 2) }}
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Gross Profit</strong></td>
                            <td class="text-right">
                                <strong class="{{ $ratios['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    ${{ number_format($ratios['gross_profit'], 2) }}
                                </strong>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center text-muted pt-2">
                                <small>Gross Margin: {{ number_format($ratios['gross_margin'], 1) }}%</small>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>Balance Sheet Summary
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Cash & Bank</strong></td>
                            <td class="text-right">
                                ${{ number_format($ratios['cash'], 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Accounts Receivable</strong></td>
                            <td class="text-right">
                                ${{ number_format($ratios['accounts_receivable'], 2) }}
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Current Assets</strong></td>
                            <td class="text-right">
                                <strong>${{ number_format($ratios['current_assets'], 2) }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-center text-muted pt-2">
                                <small>{{ number_format(($ratios['cash'] / $ratios['current_assets']) * 100, 0) }}% is liquid cash</small>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Cost Breakdown -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Cost Breakdown by Category
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <canvas id="costBreakdownChart" height="250"></canvas>
                        </div>
                        <div class="col-md-4">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th class="text-right">Amount</th>
                                        <th class="text-right">% of Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($costBreakdown as $cost)
                                        <tr>
                                            <td>{{ ucfirst($cost->cost_type) }}</td>
                                            <td class="text-right">${{ number_format($cost->total, 0) }}</td>
                                            <td class="text-right">
                                                {{ $ratios['revenue'] > 0 ? number_format(($cost->total / $ratios['revenue']) * 100, 1) : 0 }}%
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No cost data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Ratios Grid -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-percentage mr-1"></i>Profitability Ratios
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-7">Gross Profit Margin</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-{{ $ratios['gross_margin'] > 30 ? 'success' : ($ratios['gross_margin'] > 20 ? 'warning' : 'danger') }}">
                                {{ number_format($ratios['gross_margin'], 1) }}%
                            </span>
                        </dd>

                        <dt class="col-sm-7">Return on Sales (ROS)</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-{{ $ratios['return_on_sales'] > 15 ? 'success' : ($ratios['return_on_sales'] > 10 ? 'warning' : 'danger') }}">
                                {{ number_format($ratios['return_on_sales'], 1) }}%
                            </span>
                        </dd>

                        <dt class="col-sm-7">Feed Cost Ratio</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-{{ $ratios['feed_cost_percentage'] < 50 ? 'success' : ($ratios['feed_cost_percentage'] < 60 ? 'warning' : 'danger') }}">
                                {{ number_format($ratios['feed_cost_percentage'], 1) }}%
                            </span>
                        </dd>
                    </dl>

                    <hr>

                    <h6 class="text-muted">Profitability Analysis</h6>
                    <ul class="list-unstyled">
                        @if($ratios['gross_margin'] > 30)
                            <li class="text-success"><i class="fas fa-check-circle mr-2"></i>Excellent profit margins</li>
                        @elseif($ratios['gross_margin'] > 20)
                            <li class="text-warning"><i class="fas fa-exclamation-circle mr-2"></i>Moderate profit margins</li>
                        @else
                            <li class="text-danger"><i class="fas fa-times-circle mr-2"></i>Low profit margins - review pricing & costs</li>
                        @endif

                        @if($ratios['feed_cost_percentage'] < 50)
                            <li class="text-success"><i class="fas fa-check-circle mr-2"></i>Feed costs well controlled</li>
                        @else
                            <li class="text-warning"><i class="fas fa-exclamation-circle mr-2"></i>Feed costs consuming significant revenue</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Liquidity & Efficiency Ratios
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-7">Cash Position</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-{{ $ratios['cash'] > $ratios['costs'] ? 'success' : 'warning' }}">
                                ${{ number_format($ratios['cash'], 0) }}
                            </span>
                        </dd>

                        <dt class="col-sm-7">Average Collection Period</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-{{ $ratios['avg_days_to_pay'] < 30 ? 'success' : ($ratios['avg_days_to_pay'] < 60 ? 'warning' : 'danger') }}">
                                {{ number_format($ratios['avg_days_to_pay'], 0) }} days
                            </span>
                        </dd>

                        <dt class="col-sm-7">Accounts Receivable</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-info">
                                ${{ number_format($ratios['accounts_receivable'], 0) }}
                            </span>
                        </dd>
                    </dl>

                    <hr>

                    <h6 class="text-muted">Liquidity Analysis</h6>
                    <ul class="list-unstyled">
                        @if($ratios['cash'] > $ratios['costs'])
                            <li class="text-success"><i class="fas fa-check-circle mr-2"></i>Strong cash position</li>
                        @else
                            <li class="text-warning"><i class="fas fa-exclamation-circle mr-2"></i>Monitor cash flow closely</li>
                        @endif

                        @if($ratios['avg_days_to_pay'] < 30)
                            <li class="text-success"><i class="fas fa-check-circle mr-2"></i>Excellent collection efficiency</li>
                        @elseif($ratios['avg_days_to_pay'] < 60)
                            <li class="text-info"><i class="fas fa-info-circle mr-2"></i>Moderate collection period</li>
                        @else
                            <li class="text-danger"><i class="fas fa-times-circle mr-2"></i>Slow collections - improve credit policies</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Benchmarking Guide -->
    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-bar mr-1"></i>Industry Benchmarking Guide
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h6 class="text-success"><i class="fas fa-star mr-2"></i>Excellent Performance</h6>
                    <ul>
                        <li>Gross Margin: >30%</li>
                        <li>Return on Sales: >15%</li>
                        <li>Feed Cost Ratio: <50%</li>
                        <li>Collection Period: <30 days</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-warning"><i class="fas fa-check mr-2"></i>Good Performance</h6>
                    <ul>
                        <li>Gross Margin: 20-30%</li>
                        <li>Return on Sales: 10-15%</li>
                        <li>Feed Cost Ratio: 50-60%</li>
                        <li>Collection Period: 30-60 days</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-danger"><i class="fas fa-exclamation-triangle mr-2"></i>Needs Improvement</h6>
                    <ul>
                        <li>Gross Margin: <20%</li>
                        <li>Return on Sales: <10%</li>
                        <li>Feed Cost Ratio: >60%</li>
                        <li>Collection Period: >60 days</li>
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
dl.row {
    margin-bottom: 0.5rem;
}
dl dt {
    font-weight: 500;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Cost Breakdown Chart
    var costData = @json($costBreakdown);
    
    if (costData.length > 0) {
        var ctx = document.getElementById('costBreakdownChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: costData.map(item => item.cost_type.charAt(0).toUpperCase() + item.cost_type.slice(1)),
                datasets: [{
                    data: costData.map(item => parseFloat(item.total)),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)',
                        'rgba(199, 199, 199, 0.8)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.parsed || 0;
                                var total = context.dataset.data.reduce((a, b) => a + b, 0);
                                var percentage = ((value / total) * 100).toFixed(1);
                                return label + ': $' + value.toLocaleString() + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@stop
