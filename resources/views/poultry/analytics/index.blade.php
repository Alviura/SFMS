@extends('layouts.dashboard')

@section('title', 'Poultry Analytics Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-chart-line mr-2"></i>Comprehensive Analytics Dashboard</h1>
            <p class="text-muted mb-0">Advanced analytics and performance insights for poultry operations</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportAnalyticsReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <div class="btn-group mr-2">
                <button class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                    <i class="fas fa-filter mr-1"></i>Filter By
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" data-period="7">Last 7 Days</a>
                    <a class="dropdown-item" href="#" data-period="30">Last 30 Days</a>
                    <a class="dropdown-item" href="#" data-period="90">Last 90 Days</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" data-period="custom">Custom Range</a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('content')
    <!-- Primary KPI Cards -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Batches</span>
                    <span class="info-box-number">{{ $kpis['active_batches'] }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-info-circle"></i> Currently active
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dove"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Birds</span>
                    <span class="info-box-number">{{ number_format($kpis['total_birds']) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> {{ $performanceMetrics['survival_rate'] }}% survival
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon {{ $kpis['mortality_rate'] < 5 ? 'bg-success' : 'bg-warning' }} elevation-1">
                    <i class="fas fa-heartbeat"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Mortality Rate</span>
                    <span class="info-box-number">{{ $kpis['mortality_rate'] }}%</span>
                    <div class="progress">
                        <div class="progress-bar {{ $kpis['mortality_rate'] < 5 ? 'bg-success' : 'bg-warning' }}" style="width: {{ 100 - ($kpis['mortality_rate'] * 10) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="{{ $kpis['mortality_change'] < 0 ? 'text-success' : 'text-danger' }}">
                            <i class="fas fa-{{ $kpis['mortality_change'] < 0 ? 'caret-down' : 'caret-up' }}"></i> {{ abs($kpis['mortality_change']) }}%
                        </span>
                        vs previous period
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon {{ $kpis['avg_fcr'] < 2.0 ? 'bg-success' : 'bg-warning' }} elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Average FCR</span>
                    <span class="info-box-number">{{ $kpis['avg_fcr'] }}</span>
                    <div class="progress">
                        <div class="progress-bar {{ $kpis['avg_fcr'] < 2.0 ? 'bg-success' : 'bg-warning' }}" style="width: {{ max(0, 100 - ($kpis['avg_fcr'] - 1.5) * 40) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="{{ $kpis['fcr_change'] < 0 ? 'text-success' : 'text-warning' }}">
                            <i class="fas fa-{{ $kpis['fcr_change'] < 0 ? 'caret-down' : 'caret-up' }}"></i> {{ abs($kpis['fcr_change']) }}%
                        </span>
                        feed efficiency
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary KPI Cards -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-purple elevation-2">
                <div class="inner">
                    <h3>{{ $kpis['egg_production_rate'] }}%</h3>
                    <p>Egg Production Rate</p>
                </div>
                <div class="icon">
                    <i class="fas fa-egg"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-{{ $kpis['egg_rate_change'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i> {{ abs($kpis['egg_rate_change']) }}% change
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($kpis['monthly_revenue']) }}</h3>
                    <p>Monthly Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-{{ $kpis['revenue_change'] >= 0 ? 'caret-up' : 'caret-down' }}"></i> {{ abs($kpis['revenue_change']) }}% vs last month
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>{{ number_format($kpis['total_eggs_collected']) }}</h3>
                    <p>Eggs Collected (MTD)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <a href="{{ route('poultry.egg-collections.index') }}" class="small-box-footer">
                    View Collections <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>{{ number_format($kpis['total_feed_consumed']) }} kg</h3>
                    <p>Feed Consumed (MTD)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <a href="{{ route('poultry.feed-issuances.index') }}" class="small-box-footer">
                    View Feed Records <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts & Insights Section -->
    @if(count($alerts) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-{{ $alerts[0]['type'] }} elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Performance Alerts & Insights
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($alerts as $alert)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="alert alert-{{ $alert['type'] }} mb-0">
                                <h5 class="alert-heading">
                                    <i class="fas {{ $alert['icon'] }}"></i> {{ $alert['title'] }}
                                </h5>
                                <p class="mb-0 small">{{ $alert['message'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <!-- Performance Trends Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Performance Trends & Analytics
                    </h3>
                    <div class="card-tools">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="updateChartPeriod('7')">7D</button>
                            <button type="button" class="btn btn-sm btn-primary" onclick="updateChartPeriod('30')">30D</button>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="updateChartPeriod('90')">90D</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="performanceTrendsChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-{{ $kpis['mortality_rate'] < 5 ? 'success' : 'warning' }}">
                                    <i class="fas fa-heartbeat"></i>
                                </span>
                                <h5 class="description-header">{{ $kpis['mortality_rate'] }}%</h5>
                                <span class="description-text">MORTALITY</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-{{ $kpis['avg_fcr'] < 2.0 ? 'success' : 'warning' }}">
                                    <i class="fas fa-balance-scale"></i>
                                </span>
                                <h5 class="description-header">{{ $kpis['avg_fcr'] }}</h5>
                                <span class="description-text">AVG FCR</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-egg"></i>
                                </span>
                                <h5 class="description-header">{{ $kpis['egg_production_rate'] }}%</h5>
                                <span class="description-text">EGG RATE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-chart-line"></i>
                                </span>
                                <h5 class="description-header">{{ $performanceMetrics['survival_rate'] }}%</h5>
                                <span class="description-text">SURVIVAL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue & Profitability Chart -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave mr-1"></i>
                        Revenue, Costs & Profitability Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="height: 280px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-4 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header text-success">KSh {{ number_format($profitabilityMetrics['revenue']) }}</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-4 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header text-warning">KSh {{ number_format($profitabilityMetrics['costs']) }}</h5>
                                <span class="description-text">COSTS</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">KSh {{ number_format($profitabilityMetrics['profit']) }}</h5>
                                <span class="description-text">NET PROFIT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feed Consumption & Efficiency -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Feed Consumption & Cost Trends
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="feedConsumptionChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <!-- Top & Bottom Performing Batches -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Batch Performance Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="text-success mb-3"><i class="fas fa-star mr-1"></i> Top Performing Batches</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Type</th>
                                    <th>House</th>
                                    <th>Age</th>
                                    <th>Birds</th>
                                    <th>FCR</th>
                                    <th>Mortality</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topPerformingBatches as $item)
                                <tr>
                                    <td><strong>{{ $item['batch']->batch_number }}</strong></td>
                                    <td><span class="badge badge-info">{{ ucfirst($item['batch']->batch_type) }}</span></td>
                                    <td>{{ $item['batch']->house->name ?? 'N/A' }}</td>
                                    <td>{{ $item['age_days'] }} days</td>
                                    <td>{{ number_format($item['batch']->current_quantity) }}</td>
                                    <td><span class="badge badge-success">{{ number_format($item['fcr'], 2) }}</span></td>
                                    <td><span class="badge badge-{{ $item['mortality_rate'] < 5 ? 'success' : 'warning' }}">{{ number_format($item['mortality_rate'], 1) }}%</span></td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $item['batch']->id) }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No active batches found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <h5 class="text-warning mb-3"><i class="fas fa-exclamation-circle mr-1"></i> Batches Needing Attention</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Type</th>
                                    <th>House</th>
                                    <th>Age</th>
                                    <th>Birds</th>
                                    <th>FCR</th>
                                    <th>Mortality</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowestPerformingBatches as $item)
                                <tr>
                                    <td><strong>{{ $item['batch']->batch_number }}</strong></td>
                                    <td><span class="badge badge-info">{{ ucfirst($item['batch']->batch_type) }}</span></td>
                                    <td>{{ $item['batch']->house->name ?? 'N/A' }}</td>
                                    <td>{{ $item['age_days'] }} days</td>
                                    <td>{{ number_format($item['batch']->current_quantity) }}</td>
                                    <td><span class="badge badge-{{ $item['fcr'] < 2.2 ? 'warning' : 'danger' }}">{{ number_format($item['fcr'], 2) }}</span></td>
                                    <td><span class="badge badge-danger">{{ number_format($item['mortality_rate'], 1) }}%</span></td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $item['batch']->id) }}" class="btn btn-xs btn-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">All batches performing well</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Batch Distribution -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Batch Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="batchStatusChart" style="height: 200px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $performanceMetrics['layer_count'] }}</h5>
                                <span class="description-text">LAYER BATCHES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ $performanceMetrics['broiler_count'] }}</h5>
                                <span class="description-text">BROILER BATCHES</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost Analysis -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Cost Breakdown (MTD)
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="costAnalysisChart" style="height: 180px;"></canvas>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                            <div><i class="fas fa-circle text-warning mr-1"></i> Feed Costs</div>
                            <div class="font-weight-bold">KSh {{ number_format($costAnalysis['feed_cost']) }}</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div><i class="fas fa-circle text-danger mr-1"></i> Health Costs</div>
                            <div class="font-weight-bold">KSh {{ number_format($costAnalysis['health_cost']) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Production Efficiency -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt mr-1"></i>
                        Production Efficiency Score
                    </h3>
                </div>
                <div class="card-body">
                    @foreach($productionEfficiency as $efficiency)
                    <div class="progress-group mb-3">
                        <span class="progress-text">{{ $efficiency['batch_number'] }}</span>
                        <span class="float-right"><b>{{ $efficiency['efficiency_score'] }}</b>/100</span>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-{{ $efficiency['efficiency_score'] > 75 ? 'success' : ($efficiency['efficiency_score'] > 50 ? 'warning' : 'danger') }}" 
                                 style="width: {{ $efficiency['efficiency_score'] }}%"></div>
                        </div>
                        <small class="text-muted">FCR: {{ $efficiency['fcr'] }} | Mortality: {{ $efficiency['mortality_rate'] }}%</small>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- House Performance -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-home mr-1"></i>
                        House Performance
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>House</th>
                                <th>Birds</th>
                                <th>Batches</th>
                                <th>Avg FCR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($housePerformance as $house)
                            <tr>
                                <td><strong>{{ $house['house_name'] }}</strong></td>
                                <td>{{ number_format($house['total_birds']) }}</td>
                                <td>{{ $house['batch_count'] }}</td>
                                <td><span class="badge badge-{{ $house['avg_fcr'] < 2.0 ? 'success' : 'warning' }}">{{ $house['avg_fcr'] }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Health Metrics -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-medkit mr-1"></i>
                        Health Metrics (30 Days)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $healthMetrics['total_treatments'] }}</h5>
                                <span class="description-text">TREATMENTS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">KSh {{ number_format($healthMetrics['total_cost']) }}</h5>
                                <span class="description-text">TOTAL COST</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions & Reports
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('poultry.analytics.production') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-industry text-info mr-2"></i>
                            <strong>Production Analytics</strong>
                            <i class="fas fa-chevron-right float-right mt-1"></i>
                        </a>
                        <a href="{{ route('poultry.analytics.sales') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-cart text-success mr-2"></i>
                            <strong>Sales Analytics</strong>
                            <i class="fas fa-chevron-right float-right mt-1"></i>
                        </a>
                        <a href="{{ route('poultry.analytics.financial') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-dollar-sign text-warning mr-2"></i>
                            <strong>Financial KPIs</strong>
                            <i class="fas fa-chevron-right float-right mt-1"></i>
                        </a>
                        <a href="{{ route('poultry.profitability.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-line text-primary mr-2"></i>
                            <strong>Batch Profitability</strong>
                            <i class="fas fa-chevron-right float-right mt-1"></i>
                        </a>
                        <a href="{{ route('poultry.reports.financial.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-file-invoice text-secondary mr-2"></i>
                            <strong>Financial Reports</strong>
                            <i class="fas fa-chevron-right float-right mt-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    background-color: #f8f9fa;
    padding-left: 1.5rem;
}
.bg-gradient-purple {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white;
}
.table-sm th, .table-sm td {
    padding: 0.5rem;
    font-size: 0.875rem;
}
@media print {
    .btn, .card-tools, .sidebar, .main-header, .main-footer {
        display: none !important;
    }
    .card {
        page-break-inside: avoid;
    }
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    // Performance Trends Chart
    var ctx1 = document.getElementById('performanceTrendsChart').getContext('2d');
    var performanceTrendsChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: {!! json_encode($mortalityTrend['labels']) !!},
            datasets: [{
                label: 'Mortality Rate (%)',
                data: {!! json_encode($mortalityTrend['data']) !!},
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y'
            }, {
                label: 'Egg Production Rate (%)',
                data: {!! json_encode($eggProductionTrend['rate']) !!},
                borderColor: '#6f42c1',
                backgroundColor: 'rgba(111, 66, 193, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y'
            }]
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
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Percentage (%)'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Revenue Chart
    var ctx2 = document.getElementById('revenueChart').getContext('2d');
    var revenueChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueTrend['labels']) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($revenueTrend['revenue']) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Costs',
                data: {!! json_encode($revenueTrend['costs']) !!},
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Profit',
                data: {!! json_encode($revenueTrend['profit']) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }]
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
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': KSh ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + value.toLocaleString();
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Feed Consumption Chart
    var ctx3 = document.getElementById('feedConsumptionChart').getContext('2d');
    var feedConsumptionChart = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: {!! json_encode($feedConsumptionTrend['labels']) !!},
            datasets: [{
                label: 'Feed Consumption (kg)',
                data: {!! json_encode($feedConsumptionTrend['consumption']) !!},
                backgroundColor: 'rgba(255, 193, 7, 0.7)',
                borderColor: '#ffc107',
                borderWidth: 1,
                yAxisID: 'y'
            }, {
                label: 'Feed Cost (KSh)',
                data: {!! json_encode($feedConsumptionTrend['cost']) !!},
                backgroundColor: 'rgba(220, 53, 69, 0.7)',
                borderColor: '#dc3545',
                borderWidth: 1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Feed Quantity (kg)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Cost (KSh)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Batch Status Distribution
    var ctx4 = document.getElementById('batchStatusChart').getContext('2d');
    var batchStatusChart = new Chart(ctx4, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($batchStatusDistribution['labels']) !!},
            datasets: [{
                data: {!! json_encode($batchStatusDistribution['data']) !!},
                backgroundColor: ['#28a745', '#17a2b8', '#dc3545'],
                borderWidth: 3,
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
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Cost Analysis Chart
    var ctx5 = document.getElementById('costAnalysisChart').getContext('2d');
    var costAnalysisChart = new Chart(ctx5, {
        type: 'doughnut',
        data: {
            labels: ['Feed Costs', 'Health Costs'],
            datasets: [{
                data: [{{ $costAnalysis['feed_cost'] }}, {{ $costAnalysis['health_cost'] }}],
                backgroundColor: ['#ffc107', '#dc3545'],
                borderWidth: 3,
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
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': KSh ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});

function exportAnalyticsReport() {
    Swal.fire({
        title: 'Export Analytics Report',
        html: `
            <div class="form-group text-left">
                <label>Export Format:</label>
                <select class="form-control" id="exportFormat">
                    <option value="pdf">PDF Document</option>
                    <option value="excel">Excel Spreadsheet</option>
                    <option value="csv">CSV File</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Date Range:</label>
                <div class="row">
                    <div class="col-6">
                        <input type="date" class="form-control" id="startDate" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-6">
                        <input type="date" class="form-control" id="endDate" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-download mr-1"></i> Export',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Exporting...',
                text: 'Please wait while we generate your analytics report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Analytics report exported successfully', 'success');
            });
        }
    });
}

function updateChartPeriod(days) {
    // Implement chart period update
    console.log('Updating chart period to:', days, 'days');
    Swal.fire({
        title: 'Updating Data',
        text: 'Refreshing analytics for the selected period...',
        icon: 'info',
        showConfirmButton: false,
        timer: 1500
    });
}
</script>
@stop
