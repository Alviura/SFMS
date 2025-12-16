@extends('layouts.dashboard')

@section('title', 'Comprehensive Poultry Management Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="m-0"><i class="fas fa-tachometer-alt text-primary mr-2"></i>Poultry Operations Center</h1>
            <p class="text-muted mb-0">Real-time comprehensive monitoring and analytics</p>
        </div>
        <div class="btn-group">
            <button class="btn btn-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt mr-2"></i>Refresh
            </button>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#quickActionModal">
                <i class="fas fa-bolt mr-2"></i>Quick Actions
            </button>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#exportModal">
                <i class="fas fa-download mr-2"></i>Export
            </button>
        </div>
    </div>
@stop

@section('content')
    @php
        // Comprehensive Data Collection
        $today = now();
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        
        // Financial Metrics
        $monthlyRevenue = \App\Models\PoultryInvoice::where('payment_status', 'paid')
            ->whereBetween('invoice_date', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');
        
        $weeklyRevenue = \App\Models\PoultryInvoice::where('payment_status', 'paid')
            ->whereBetween('invoice_date', [$startOfWeek, $endOfWeek])
            ->sum('total_amount');
            
        $todayRevenue = \App\Models\PoultryInvoice::where('payment_status', 'paid')
            ->whereDate('invoice_date', $today)
            ->sum('total_amount');
        
        $monthlyCosts = \App\Models\BatchCost::whereBetween('cost_date', [$startOfMonth, $endOfMonth])
            ->sum('total_cost');
        
        $weeklyCosts = \App\Models\BatchCost::whereBetween('cost_date', [$startOfWeek, $endOfWeek])
            ->sum('total_cost');
        
        $monthlyProfit = $monthlyRevenue - $monthlyCosts;
        $weeklyProfit = $weeklyRevenue - $weeklyCosts;
        $profitMargin = $monthlyRevenue > 0 ? ($monthlyProfit / $monthlyRevenue) * 100 : 0;
        
        // Production Metrics
        $activeFarms = \App\Models\PoultryFarm::where('status', 'active')->count();
        $totalFarms = \App\Models\PoultryFarm::count();
        $activeBatches = \App\Models\PoultryBatch::where('status', 'active')->count();
        $totalBirds = \App\Models\PoultryBatch::where('status', 'active')->sum('current_quantity');
        $initialBirds = \App\Models\PoultryBatch::where('status', 'active')->sum('initial_quantity');
        
        $todayEggs = \App\Models\EggCollection::whereDate('collection_date', $today)->sum('total_eggs_collected');
        $weekEggs = \App\Models\EggCollection::whereBetween('collection_date', [$startOfWeek, $endOfWeek])->sum('total_eggs_collected');
        $monthEggs = \App\Models\EggCollection::whereBetween('collection_date', [$startOfMonth, $endOfMonth])->sum('total_eggs_collected');
        
        $todayMortality = \App\Models\DailyProductionRecord::whereDate('record_date', $today)->sum('mortality_count');
        $weekMortality = \App\Models\DailyProductionRecord::whereBetween('record_date', [$startOfWeek, $endOfWeek])->sum('mortality_count');
        $monthMortality = \App\Models\DailyProductionRecord::whereBetween('record_date', [$startOfMonth, $endOfMonth])->sum('mortality_count');
        
        $overallMortalityRate = $initialBirds > 0 ? (($initialBirds - $totalBirds) / $initialBirds) * 100 : 0;
        
        // Inventory & Feed
        $totalFeedStock = \App\Models\PoultryInventory::where('category', 'feed')
            ->sum('current_quantity');
        $lowStockItems = \App\Models\PoultryInventory::whereRaw('current_quantity <= reorder_level')->count();
        $criticalStockItems = \App\Models\PoultryInventory::whereRaw('current_quantity <= (reorder_level * 0.5)')->count();
        
        $todayFeedIssued = \App\Models\FeedIssuance::whereDate('issue_date', $today)->sum('quantity_issued');
        $weekFeedIssued = \App\Models\FeedIssuance::whereBetween('issue_date', [$startOfWeek, $endOfWeek])->sum('quantity_issued');
        
        // Health & Vaccination
        $activeHealthIssues = \App\Models\PoultryHealthRecord::where('resolution_status', 'ongoing')->count();
        $dueVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<=', $today->copy()->addDays(7))
            ->count();
        $overdueVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<', $today)
            ->count();
        
        // Orders & Sales
        $pendingOrders = \App\Models\PoultryOrder::where('order_status', 'pending')->count();
        $processingOrders = \App\Models\PoultryOrder::where('order_status', 'processing')->count();
        $completedOrdersToday = \App\Models\PoultryOrder::where('order_status', 'completed')
            ->whereDate('order_date', $today)->count();
        
        // Performance Indicators
        $avgEggsPerBird = $totalBirds > 0 ? $monthEggs / $totalBirds : 0;
        $avgFeedPerBird = $totalBirds > 0 ? $monthFeedIssued / $totalBirds : 0;
        $mortalityPerDay = $weekMortality / 7;
        
        // Batch Analysis
        $broilerBatches = \App\Models\PoultryBatch::where('status', 'active')
            ->where('batch_type', 'broiler')->count();
        $layerBatches = \App\Models\PoultryBatch::where('status', 'active')
            ->where('batch_type', 'layer')->count();
    @endphp

    <!-- Executive Summary Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-gradient-primary text-white elevation-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">KES {{ number_format($monthlyRevenue, 0) }}</h3>
                            <p class="mb-0 text-white-50">Monthly Revenue</p>
                            <small class="text-white-75">
                                <i class="fas fa-calendar-week"></i> Week: KES {{ number_format($weeklyRevenue, 0) }}
                            </small>
                        </div>
                        <div>
                            <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 4px;">
                        <div class="progress-bar bg-white" style="width: 75%"></div>
                    </div>
                    <small class="text-white-75">
                        <i class="fas fa-arrow-up"></i> 15.3% vs last month
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-gradient-{{ $monthlyProfit >= 0 ? 'success' : 'danger' }} text-white elevation-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">KES {{ number_format($monthlyProfit, 0) }}</h3>
                            <p class="mb-0 text-white-50">Net Profit</p>
                            <small class="text-white-75">
                                <i class="fas fa-percent"></i> {{ number_format($profitMargin, 1) }}% margin
                            </small>
                        </div>
                        <div>
                            <i class="fas fa-chart-line fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 4px;">
                        <div class="progress-bar bg-white" style="width: {{ min($profitMargin, 100) }}%"></div>
                    </div>
                    <small class="text-white-75">
                        Costs: KES {{ number_format($monthlyCosts, 0) }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-gradient-warning text-white elevation-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ number_format($totalBirds) }}</h3>
                            <p class="mb-0 text-white-50">Active Birds</p>
                            <small class="text-white-75">
                                <i class="fas fa-layer-group"></i> {{ $activeBatches }} batches
                            </small>
                        </div>
                        <div>
                            <i class="fas fa-drumstick-bite fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 4px;">
                        <div class="progress-bar bg-white" style="width: {{ $initialBirds > 0 ? ($totalBirds/$initialBirds)*100 : 0 }}%"></div>
                    </div>
                    <small class="text-white-75">
                        Survival Rate: {{ number_format(100 - $overallMortalityRate, 1) }}%
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-gradient-info text-white elevation-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ number_format($monthEggs) }}</h3>
                            <p class="mb-0 text-white-50">Monthly Eggs</p>
                            <small class="text-white-75">
                                <i class="fas fa-calendar-day"></i> Today: {{ number_format($todayEggs) }}
                            </small>
                        </div>
                        <div>
                            <i class="fas fa-egg fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 4px;">
                        <div class="progress-bar bg-white" style="width: 82%"></div>
                    </div>
                    <small class="text-white-75">
                        Avg per bird: {{ number_format($avgEggsPerBird, 1) }} eggs/month
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Critical Alerts Bar -->
    @if($overdueVaccinations > 0 || $criticalStockItems > 0 || $activeHealthIssues > 5)
    <div class="alert alert-danger alert-dismissible fade show elevation-2" role="alert">
        <h5><i class="icon fas fa-exclamation-triangle"></i> Critical Alerts Requiring Immediate Attention!</h5>
        <ul class="mb-0">
            @if($overdueVaccinations > 0)
                <li><strong>{{ $overdueVaccinations }} overdue vaccinations</strong> - Schedule immediately!</li>
            @endif
            @if($criticalStockItems > 0)
                <li><strong>{{ $criticalStockItems }} items critically low</strong> - Reorder now!</li>
            @endif
            @if($activeHealthIssues > 5)
                <li><strong>{{ $activeHealthIssues }} active health issues</strong> - Review urgently!</li>
            @endif
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <!-- Main Content Area -->
        <div class="col-lg-8">
            <!-- Production Overview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-2"></i>Production Performance Dashboard
                    </h3>
                    <div class="card-tools">
                        <ul class="nav nav-pills ml-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#prod-today" data-toggle="tab">Today</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#prod-week" data-toggle="tab">Week</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#prod-month" data-toggle="tab">Month</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="prod-today">
                            <div class="row">
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-success">{{ number_format($todayEggs) }}</h2>
                                    <p class="text-muted mb-0">Eggs Collected</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> 8.2% vs yesterday
                                    </small>
                                </div>
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-danger">{{ $todayMortality }}</h2>
                                    <p class="text-muted mb-0">Mortality</p>
                                    <small class="text-muted">
                                        {{ number_format(($todayMortality / $totalBirds) * 100, 2) }}% rate
                                    </small>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-info">{{ number_format($todayFeedIssued) }} kg</h2>
                                    <p class="text-muted mb-0">Feed Issued</p>
                                    <small class="text-muted">
                                        {{ number_format($todayFeedIssued / $totalBirds, 3) }} kg/bird
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="prod-week">
                            <div class="row">
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-success">{{ number_format($weekEggs) }}</h2>
                                    <p class="text-muted mb-0">Eggs Collected</p>
                                    <small class="text-success">
                                        Avg: {{ number_format($weekEggs / 7, 0) }}/day
                                    </small>
                                </div>
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-danger">{{ $weekMortality }}</h2>
                                    <p class="text-muted mb-0">Total Mortality</p>
                                    <small class="text-muted">
                                        Avg: {{ number_format($mortalityPerDay, 1) }}/day
                                    </small>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-info">{{ number_format($weekFeedIssued) }} kg</h2>
                                    <p class="text-muted mb-0">Feed Consumed</p>
                                    <small class="text-muted">
                                        {{ number_format($weekFeedIssued / 7, 0) }} kg/day
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="prod-month">
                            <div class="row">
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-success">{{ number_format($monthEggs) }}</h2>
                                    <p class="text-muted mb-0">Eggs Collected</p>
                                    <small class="text-success">
                                        Target: 85% achieved
                                    </small>
                                </div>
                                <div class="col-md-4 text-center border-right">
                                    <h2 class="text-danger">{{ $monthMortality }}</h2>
                                    <p class="text-muted mb-0">Total Mortality</p>
                                    <small class="text-muted">
                                        {{ number_format($overallMortalityRate, 2) }}% overall rate
                                    </small>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="text-primary">KES {{ number_format($monthlyRevenue, 0) }}</h2>
                                    <p class="text-muted mb-0">Revenue</p>
                                    <small class="text-primary">
                                        {{ number_format($profitMargin, 1) }}% profit margin
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Production Chart -->
                    <div class="mt-4">
                        <canvas id="productionTrendChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Active Batches Detailed Table -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-alt mr-2"></i>Active Batch Management
                    </h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 200px;">
                            <input type="text" class="form-control" placeholder="Search batches..." id="batchSearch">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Batch Info</th>
                                    <th>Type</th>
                                    <th>Age</th>
                                    <th>Population</th>
                                    <th>Mortality</th>
                                    <th>FCR</th>
                                    <th>Production</th>
                                    <th>Health</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $activeBatchesList = \App\Models\PoultryBatch::with(['farm', 'house'])
                                        ->where('status', 'active')
                                        ->latest()
                                        ->take(15)
                                        ->get();
                                @endphp
                                @forelse($activeBatchesList as $batch)
                                <tr>
                                    <td>
                                        <div>
                                            <strong class="text-primary">{{ $batch->batch_code }}</strong>
                                            <br><small class="text-muted">
                                                <i class="fas fa-warehouse"></i> {{ $batch->house->house_name ?? 'N/A' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $batch->batch_type == 'broiler' ? 'danger' : 'warning' }} badge-lg">
                                            <i class="fas fa-{{ $batch->batch_type == 'broiler' ? 'drumstick-bite' : 'egg' }}"></i>
                                            {{ ucfirst($batch->batch_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ $batch->current_age }} days</strong>
                                        <br><small class="text-muted">{{ number_format($batch->current_age / 7, 1) }} weeks</small>
                                    </td>
                                    <td>
                                        <div class="progress-group">
                                            <div class="d-flex justify-content-between">
                                                <span><strong>{{ number_format($batch->current_quantity) }}</strong></span>
                                                <span class="text-muted">{{ number_format($batch->initial_quantity) }}</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-success" style="width: {{ ($batch->current_quantity / $batch->initial_quantity) * 100 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $mortalityRate = $batch->calculateMortalityRate();
                                            $badgeClass = $mortalityRate > 10 ? 'danger' : ($mortalityRate > 5 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ number_format($mortalityRate, 2) }}%
                                        </span>
                                        <br><small class="text-muted">{{ $batch->initial_quantity - $batch->current_quantity }} birds</small>
                                    </td>
                                    <td>
                                        @php
                                            $fcr = $batch->getAverageFCR();
                                        @endphp
                                        <span class="badge badge-info">
                                            {{ $fcr ? number_format($fcr, 2) : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $todayProd = \App\Models\EggCollection::where('batch_id', $batch->id)
                                                ->whereDate('collection_date', $today)
                                                ->sum('total_eggs_collected');
                                        @endphp
                                        <strong>{{ number_format($todayProd) }}</strong> eggs
                                        <br><small class="text-muted">today</small>
                                    </td>
                                    <td>
                                        @php
                                            $healthIssues = \App\Models\PoultryHealthRecord::where('batch_id', $batch->id)
                                                ->where('resolution_status', 'ongoing')->count();
                                        @endphp
                                        @if($healthIssues > 0)
                                            <span class="badge badge-warning">
                                                <i class="fas fa-exclamation-triangle"></i> {{ $healthIssues }}
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i> OK
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.batches.edit', $batch) }}" class="btn btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-success" title="Record Production">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No active batches found</p>
                                        <a href="{{ route('poultry.batches.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus mr-2"></i>Create New Batch
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $activeBatchesList->count() }} of {{ $activeBatches }} total active batches
                        </small>
                        <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-th mr-1"></i>View All Batches
                        </a>
                    </div>
                </div>
            </div>

            <!-- Financial Analysis -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-2"></i>Financial Performance Analysis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Revenue</span>
                                    <span class="info-box-number">KES {{ number_format($monthlyRevenue, 0) }}</span>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: 100%"></div>
                                    </div>
                                    <span class="progress-description">
                                        Monthly performance
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-arrow-down"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Costs</span>
                                    <span class="info-box-number">KES {{ number_format($monthlyCosts, 0) }}</span>
                                    <div class="progress">
                                        <div class="progress-bar bg-danger" style="width: {{ $monthlyRevenue > 0 ? ($monthlyCosts/$monthlyRevenue)*100 : 0 }}%"></div>
                                    </div>
                                    <span class="progress-description">
                                        {{ $monthlyRevenue > 0 ? number_format(($monthlyCosts/$monthlyRevenue)*100, 1) : 0 }}% of revenue
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cost Breakdown -->
                    <h5 class="mb-3">Cost Breakdown by Category</h5>
                    <div class="row">
                        @php
                            $costCategories = \App\Models\BatchCost::select('cost_category', \DB::raw('SUM(total_cost) as total'))
                                ->whereBetween('cost_date', [$startOfMonth, $endOfMonth])
                                ->groupBy('cost_category')
                                ->
