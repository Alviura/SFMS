@extends('layouts.dashboard')

@section('title', 'Profitability Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-balance-scale mr-2"></i>Profitability Analysis</h1>
            <p class="text-muted mb-0">Compare profitability by farm and batch type</p>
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
            <form method="GET" action="{{ route('poultry.analytics.financial.profitability') }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Select Period</label>
                            <select name="period" class="form-control" onchange="this.form.submit()">
                                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Current Month</option>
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

    <!-- Farm Profitability -->
    <div class="card card-success">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-bar mr-1"></i>Profitability by Farm
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <canvas id="farmProfitChart" height="200"></canvas>
                </div>
                <div class="col-md-4">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Farm</th>
                                <th class="text-right">Margin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($farmProfitability as $farmProfit)
                                <tr>
                                    <td>{{ $farmProfit['farm']->name }}</td>
                                    <td class="text-right">
                                        <span class="badge badge-{{ $farmProfit['margin'] > 20 ? 'success' : ($farmProfit['margin'] > 10 ? 'warning' : 'danger') }}">
                                            {{ number_format($farmProfit['margin'], 1) }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Farm Profitability Table -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Detailed Farm Performance
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Farm</th>
                            <th class="text-right">Revenue</th>
                            <th class="text-right">Costs</th>
                            <th class="text-right">Profit</th>
                            <th class="text-right">Profit Margin</th>
                            <th class="text-center">Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($farmProfitability as $farmProfit)
                            <tr>
                                <td>
                                    <strong>{{ $farmProfit['farm']->name }}</strong>
                                </td>
                                <td class="text-right">${{ number_format($farmProfit['revenue'], 2) }}</td>
                                <td class="text-right">${{ number_format($farmProfit['costs'], 2) }}</td>
                                <td class="text-right">
                                    <strong class="{{ $farmProfit['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($farmProfit['profit'], 2) }}
                                    </strong>
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $farmProfit['margin'] > 20 ? 'success' : ($farmProfit['margin'] > 10 ? 'warning' : 'danger') }}">
                                        {{ number_format($farmProfit['margin'], 1) }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($farmProfit['margin'] > 20)
                                        <i class="fas fa-star text-success"></i>
                                        <i class="fas fa-star text-success"></i>
                                        <i class="fas fa-star text-success"></i>
                                    @elseif($farmProfit['margin'] > 10)
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="far fa-star text-warning"></i>
                                    @else
                                        <i class="fas fa-star text-danger"></i>
                                        <i class="far fa-star text-danger"></i>
                                        <i class="far fa-star text-danger"></i>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-2"></i>No farm profitability data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Batch Type Profitability -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Profitability by Batch Type
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($typeProfitability as $typeProfit)
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-{{ $typeProfit['type'] == 'broiler' ? 'drumstick-bite' : 'egg' }} mr-2"></i>
                                            {{ ucfirst($typeProfit['type']) }}
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm mb-0">
                                            <tr>
                                                <td>Revenue:</td>
                                                <td class="text-right">
                                                    <strong class="text-success">${{ number_format($typeProfit['revenue'], 2) }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Costs:</td>
                                                <td class="text-right">
                                                    <strong class="text-danger">${{ number_format($typeProfit['costs'], 2) }}</strong>
                                                </td>
                                            </tr>
                                            <tr class="border-top">
                                                <td><strong>Profit:</strong></td>
                                                <td class="text-right">
                                                    <strong class="{{ $typeProfit['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                        ${{ number_format($typeProfit['profit'], 2) }}
                                                    </strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Margin:</strong></td>
                                                <td class="text-right">
                                                    <span class="badge badge-{{ $typeProfit['margin'] > 20 ? 'success' : ($typeProfit['margin'] > 10 ? 'warning' : 'danger') }}">
                                                        {{ number_format($typeProfit['margin'], 1) }}%
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top and Bottom Performing Batches -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>Top 5 Most Profitable Batches
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="30%">Batch</th>
                                <th width="25%">Farm</th>
                                <th width="35%" class="text-right">Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topBatches as $index => $batch)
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
                                        <a href="{{ route('poultry.batches.show', $batch['batch']->id) }}">
                                            {{ $batch['batch']->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $batch['batch']->farm->name }}</td>
                                    <td class="text-right">
                                        <span class="badge badge-success">
                                            ${{ number_format($batch['profit'], 2) }}
                                        </span>
                                    </td>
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
                        <i class="fas fa-exclamation-triangle mr-1"></i>Bottom 5 Performing Batches
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="30%">Batch</th>
                                <th width="25%">Farm</th>
                                <th width="35%" class="text-right">Profit/Loss</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bottomBatches as $index => $batch)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $batch['batch']->id) }}">
                                            {{ $batch['batch']->batch_code }}
                                        </a>
                                    </td>
                                    <td>{{ $batch['batch']->farm->name }}</td>
                                    <td class="text-right">
                                        <span class="badge badge-{{ $batch['profit'] >= 0 ? 'warning' : 'danger' }}">
                                            ${{ number_format($batch['profit'], 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Profitability Insights -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Profitability Insights & Recommendations
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success mr-2"></i>Strengths</h5>
                    <ul>
                        @php
                            $profitableFarms = $farmProfitability->filter(function($f) { return $f['profit'] > 0; })->count();
                            $highMarginFarms = $farmProfitability->filter(function($f) { return $f['margin'] > 20; })->count();
                        @endphp
                        
                        @if($profitableFarms > 0)
                            <li class="text-success">
                                <strong>{{ $profitableFarms }} farm(s)</strong> are profitable
                            </li>
                        @endif
                        
                        @if($highMarginFarms > 0)
                            <li class="text-success">
                                <strong>{{ $highMarginFarms }} farm(s)</strong> achieving excellent margins (>20%)
                            </li>
                        @endif
                        
                        @if($topBatches->isNotEmpty())
                            <li class="text-success">
                                Top performing batch generated <strong>${{ number_format($topBatches->first()['profit'], 2) }}</strong> profit
                            </li>
                        @endif
                        
                        @foreach($typeProfitability as $typeProfit)
                            @if($typeProfit['profit'] > 0)
                                <li class="text-info">
                                    <strong>{{ ucfirst($typeProfit['type']) }}</strong> operations are profitable
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Areas for Improvement</h5>
                    <ul>
                        @php
                            $unprofitableFarms = $farmProfitability->filter(function($f) { return $f['profit'] < 0; })->count();
                            $lowMarginFarms = $farmProfitability->filter(function($f) { return $f['margin'] > 0 && $f['margin'] < 10; })->count();
                        @endphp
                        
                        @if($unprofitableFarms > 0)
                            <li class="text-danger">
                                <strong>{{ $unprofitableFarms }} farm(s)</strong> operating at a loss - immediate review needed
                            </li>
                        @endif
                        
                        @if($lowMarginFarms > 0)
                            <li class="text-warning">
                                <strong>{{ $lowMarginFarms }} farm(s)</strong> with thin margins (<10%) - optimize operations
                            </li>
                        @endif
                        
                        @foreach($typeProfitability as $typeProfit)
                            @if($typeProfit['profit'] < 0)
                                <li class="text-danger">
                                    <strong>{{ ucfirst($typeProfit['type']) }}</strong> operations need attention - review pricing & costs
                                </li>
                            @endif
                        @endforeach
                        
                        <li class="text-info">
                            <strong>Best Practice Sharing:</strong> Analyze top performers to identify successful strategies
                        </li>
                        
                        <li class="text-info">
                            <strong>Cost Control:</strong> Focus on reducing costs while maintaining quality
                        </li>
                    </ul>
                </div>
            </div>

            <hr>

            <h5><i class="fas fa-chart-line text-primary mr-2"></i>Action Plan</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="callout callout-success">
                        <h6><i class="fas fa-search mr-1"></i>Analyze Top Performers</h6>
                        <p class="mb-0">Study successful farms to replicate best practices</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-warning">
                        <h6><i class="fas fa-tools mr-1"></i>Improve Underperformers</h6>
                        <p class="mb-0">Provide support and resources to struggling operations</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="callout callout-info">
                        <h6><i class="fas fa-dollar-sign mr-1"></i>Optimize Pricing</h6>
                        <p class="mb-0">Review pricing strategy to improve margins</p>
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
.callout-warning {
    border-color: #ffc107;
    background-color: #fff3cd;
}
.callout-info {
    border-color: #17a2b8;
    background-color: #d1ecf1;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Farm Profitability Chart
    var farmData = @json($farmProfitability);
    
    if (farmData.length > 0) {
        var farmNames = farmData.map(item => item.farm.name);
        var revenues = farmData.map(item => parseFloat(item.revenue));
        var costs = farmData.map(item => parseFloat(item.costs));
        var profits = farmData.map(item => parseFloat(item.profit));
        
        var ctx = document.getElementById('farmProfitChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: farmNames,
                datasets: [
                    {
                        label: 'Revenue',
                        data: revenues,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'Costs',
                        data: costs,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'Profit',
                        data: profits,
                        backgroundColor: 'rgba(0, 123, 255, 0.7)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': $' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount ($)'
                        },
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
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
