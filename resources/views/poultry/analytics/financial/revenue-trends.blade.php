@extends('layouts.dashboard')

@section('title', 'Revenue Trends Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Revenue Trends Analysis</h1>
            <p class="text-muted mb-0">Track revenue growth, patterns, and sources</p>
        </div>
        <a href="{{ route('poultry.analytics.financial.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Financial Analytics
        </a>
    </div>
@stop

@section('content')
    <!-- Time Period Selector -->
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
            <form method="GET" action="{{ route('poultry.analytics.financial.revenue-trends') }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Number of Months</label>
                            <select name="months" class="form-control" onchange="this.form.submit()">
                                <option value="6" {{ $months == 6 ? 'selected' : '' }}>Last 6 Months</option>
                                <option value="12" {{ $months == 12 ? 'selected' : '' }}>Last 12 Months</option>
                                <option value="24" {{ $months == 24 ? 'selected' : '' }}>Last 24 Months</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Growth Rate:</strong> 
                            <span class="{{ $growthRate >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $growthRate >= 0 ? '+' : '' }}{{ number_format($growthRate, 1) }}%
                            </span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($monthlyRevenue->sum('total'), 0) }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>${{ number_format($monthlyRevenue->avg('total'), 0) }}</h3>
                    <p>Average Monthly Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $growthRate >= 0 ? 'info' : 'warning' }}">
                <div class="inner">
                    <h3>{{ $growthRate >= 0 ? '+' : '' }}{{ number_format($growthRate, 1) }}%</h3>
                    <p>Revenue Growth Rate</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $revenueByCustomer->count() }}</h3>
                    <p>Active Customers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Revenue Trend -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>Monthly Revenue Trend
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="monthlyRevenueChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Breakdown -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Revenue by Product Type
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="revenueByTypeChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>Revenue by Farm
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="revenueByFarmChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Customers -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-trophy mr-1"></i>Top 10 Customers by Revenue
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Customer</th>
                            <th width="15%" class="text-right">Total Revenue</th>
                            <th width="15%" class="text-right">Invoices</th>
                            <th width="15%" class="text-right">Avg Order Value</th>
                            <th width="20%" class="text-right">% of Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalRevenue = $monthlyRevenue->sum('total');
                        @endphp
                        @forelse($revenueByCustomer as $index => $customerRevenue)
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
                                    <strong>{{ $customerRevenue->customer->name ?? 'N/A' }}</strong>
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-success">
                                        ${{ number_format($customerRevenue->total, 2) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    {{ number_format($customerRevenue->invoice_count) }}
                                </td>
                                <td class="text-right">
                                    ${{ number_format($customerRevenue->total / $customerRevenue->invoice_count, 2) }}
                                </td>
                                <td class="text-right">
                                    @php
                                        $percentage = $totalRevenue > 0 ? ($customerRevenue->total / $totalRevenue) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $percentage }}%"
                                             aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                            {{ number_format($percentage, 1) }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-2"></i>No customer revenue data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detailed Monthly Breakdown -->
    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-table mr-1"></i>Monthly Revenue Detail
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th>Month</th>
                            <th class="text-right">Revenue</th>
                            <th class="text-right">vs Previous Month</th>
                            <th class="text-center">Trend</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $previousRevenue = 0;
                        @endphp
                        @forelse($monthlyRevenue as $index => $revenue)
                            @php
                                $change = $previousRevenue > 0 ? (($revenue->total - $previousRevenue) / $previousRevenue) * 100 : 0;
                                $previousRevenue = $revenue->total;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ date('M Y', strtotime($revenue->month . '-01')) }}</strong>
                                </td>
                                <td class="text-right">
                                    <strong>${{ number_format($revenue->total, 2) }}</strong>
                                </td>
                                <td class="text-right">
                                    @if($index > 0)
                                        <span class="badge badge-{{ $change >= 0 ? 'success' : 'danger' }}">
                                            {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($index > 0)
                                        @if($change > 10)
                                            <i class="fas fa-arrow-up text-success fa-2x"></i>
                                        @elseif($change > 0)
                                            <i class="fas fa-arrow-up text-info"></i>
                                        @elseif($change < -10)
                                            <i class="fas fa-arrow-down text-danger fa-2x"></i>
                                        @elseif($change < 0)
                                            <i class="fas fa-arrow-down text-warning"></i>
                                        @else
                                            <i class="fas fa-minus text-muted"></i>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-2"></i>No revenue data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($monthlyRevenue->isNotEmpty())
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td>TOTAL</td>
                                <td class="text-right">
                                    <strong>${{ number_format($monthlyRevenue->sum('total'), 2) }}</strong>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Revenue Insights -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Revenue Insights & Recommendations
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success mr-2"></i>Positive Indicators</h5>
                    <ul>
                        @if($growthRate > 10)
                            <li class="text-success">
                                <strong>Strong Growth:</strong> Revenue growing at {{ number_format($growthRate, 1) }}%
                            </li>
                        @elseif($growthRate > 0)
                            <li class="text-info">
                                <strong>Positive Growth:</strong> Revenue up {{ number_format($growthRate, 1) }}%
                            </li>
                        @endif
                        
                        @if($revenueByCustomer->count() > 5)
                            <li class="text-success">
                                <strong>Diversified Customer Base:</strong> {{ $revenueByCustomer->count() }} active customers
                            </li>
                        @endif
                        
                        @if($monthlyRevenue->avg('total') > 0)
                            <li class="text-info">
                                <strong>Average Monthly Revenue:</strong> ${{ number_format($monthlyRevenue->avg('total'), 2) }}
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-warning mr-2"></i>Areas for Focus</h5>
                    <ul>
                        @if($growthRate < 0)
                            <li class="text-danger">
                                <strong>Revenue Decline:</strong> Review pricing and market conditions
                            </li>
                        @endif
                        
                        @php
                            $topCustomerPercent = $revenueByCustomer->isNotEmpty() && $totalRevenue > 0 
                                ? ($revenueByCustomer->first()->total / $totalRevenue) * 100 
                                : 0;
                        @endphp
                        @if($topCustomerPercent > 40)
                            <li class="text-warning">
                                <strong>Customer Concentration:</strong> Top customer represents {{ number_format($topCustomerPercent, 0) }}% of revenue
                            </li>
                        @endif
                        
                        <li class="text-info">
                            <strong>Customer Retention:</strong> Focus on repeat business from top customers
                        </li>
                        
                        <li class="text-info">
                            <strong>New Markets:</strong> Explore opportunities to attract new customers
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
.text-bronze {
    color: #cd7f32;
}
.progress {
    background-color: #f4f4f4;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Monthly Revenue Chart
    var monthlyData = @json($monthlyRevenue);
    var months = monthlyData.map(item => {
        var date = new Date(item.month + '-01');
        return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
    });
    var revenues = monthlyData.map(item => parseFloat(item.total));
    
    if (months.length > 0) {
        var monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Monthly Revenue',
                    data: revenues,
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
                                return 'Revenue: $' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Revenue ($)'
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
    
    // Revenue by Type Chart
    var typeData = @json($revenueByType);
    if (typeData.length > 0) {
        var typeCtx = document.getElementById('revenueByTypeChart').getContext('2d');
        new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: typeData.map(item => item.order_type ? item.order_type.toUpperCase() : 'Other'),
                datasets: [{
                    data: typeData.map(item => parseFloat(item.total)),
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)',
                        'rgba(23, 162, 184, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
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
    
    // Revenue by Farm Chart
    var farmData = @json($revenueByFarm);
    if (farmData.length > 0) {
        var farmCtx = document.getElementById('revenueByFarmChart').getContext('2d');
        new Chart(farmCtx, {
            type: 'pie',
            data: {
                labels: farmData.map(item => item.farm ? item.farm.name : 'Unknown'),
                datasets: [{
                    data: farmData.map(item => parseFloat(item.total)),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)'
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
});
</script>
@stop
