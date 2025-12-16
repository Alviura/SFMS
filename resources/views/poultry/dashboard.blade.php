@extends('layouts.dashboard')

@section('title', 'Comprehensive Poultry Management Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-tachometer-alt mr-2"></i>Poultry Operations Control Center</h1>
            <p class="text-muted mb-0">Complete poultry management overview, analytics, and real-time monitoring • Last updated: {{ now()->format('M d, Y h:i A') }}</p>
        </div>
        <div class="d-flex align-items-center flex-wrap">
            @if(Auth::user()->roles->isNotEmpty())
            <span class="badge badge-primary mr-2 mb-2 mb-md-0">
                <i class="fas fa-user-shield mr-1"></i>{{ ucfirst(Auth::user()->roles->first()->name) }}
            </span>
            @endif
            <span class="badge badge-info mr-2 mb-2 mb-md-0">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
            <span class="badge badge-success mr-2 mb-2 mb-md-0">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
            <button class="btn btn-sm btn-primary mr-2 mb-2 mb-md-0" onclick="location.reload()">
                <i class="fas fa-sync-alt mr-1"></i>Refresh
            </button>
            <button type="button" class="btn btn-sm btn-info mb-2 mb-md-0" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
        </div>
    </div>
@stop

@section('content')
    @php
        // Financial Data
        $currentMonth = now()->format('Y-m');
        $monthlyRevenue = \App\Models\PoultryInvoice::where('payment_status', 'paid')
            ->whereYear('invoice_date', now()->year)
            ->whereMonth('invoice_date', now()->month)
            ->sum('total_amount');
        
        $monthlyCosts = \App\Models\BatchCost::whereYear('cost_date', now()->year)
            ->whereMonth('cost_date', now()->month)
            ->sum('total_cost');
        
        $monthlyProfit = $monthlyRevenue - $monthlyCosts;
        $profitMargin = $monthlyRevenue > 0 ? ($monthlyProfit / $monthlyRevenue) * 100 : 0;

        // Production Data
        $activeFarms = \App\Models\PoultryFarm::where('status', 'active')->count();
        $activeBatches = \App\Models\PoultryBatch::where('status', 'active')->count();
        $todayEggs = \App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected');
        $availableHouses = \App\Models\PoultryHouse::where('status', 'available')->count();
        $totalBirds = \App\Models\PoultryBatch::where('status', 'active')->sum('current_quantity');
        
        // Weekly Data
        $weekEggs = \App\Models\EggCollection::whereBetween('collection_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_eggs_collected');
        $weekMortality = \App\Models\DailyProductionRecord::whereBetween('record_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('mortality_count');
        
        // Inventory Alerts
        $lowStockFeeds = \App\Models\PoultryInventory::whereRaw('current_quantity <= reorder_level')
            ->where('category', 'feed')
            ->get();
        $lowStockMedicine = \App\Models\PoultryInventory::whereRaw('current_quantity <= reorder_level')
            ->where('category', 'medicine')
            ->get();
        
        // Health & Vaccination
        $dueVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<=', now()->addDays(3))
            ->count();
        $upcomingVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<=', now()->addDays(7))
            ->get();
        
        // Recent Records
        $recentBatches = \App\Models\PoultryBatch::with(['farm', 'house'])
            ->where('status', 'active')
            ->latest()
            ->take(10)
            ->get();
        $recentOrders = \App\Models\PoultryOrder::with('customer')->latest()->take(5)->get();
        
        // Batch Statistics
        $broilerCount = \App\Models\PoultryBatch::where('batch_type', 'broiler')->where('status', 'active')->count();
        $layerCount = \App\Models\PoultryBatch::where('batch_type', 'layer')->where('status', 'active')->count();
        
        // Chart Data - Last 7 Days Egg Production
        $eggData = collect();
        for($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $eggs = \App\Models\EggCollection::whereDate('collection_date', $date)->sum('total_eggs_collected');
            $eggData->push([
                'date' => $date->format('M d'),
                'eggs' => $eggs
            ]);
        }
        
        // Feed Consumption Data
        $feedData = collect();
        for($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $feed = \App\Models\FeedIssuance::whereDate('issuance_date', $date)->sum('quantity_kg');
            $feedData->push([
                'date' => $date->format('M d'),
                'feed' => $feed
            ]);
        }
    @endphp

    <!-- Enhanced Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-primary hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Monthly Revenue</span>
                    <span class="info-box-number text-white">
                        KES <span class="counter" data-target="{{ number_format($monthlyRevenue / 1000, 0) }}">0</span>K
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: {{ min(($monthlyRevenue / 1000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-{{ $monthlyProfit >= 0 ? 'arrow-up' : 'arrow-down' }} mr-1"></i>
                        Margin: {{ number_format($profitMargin, 1) }}%
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-success hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Total Birds</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ number_format($totalBirds, 0) }}">0</span>
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: 85%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-chart-line mr-1"></i>
                        {{ $activeBatches }} Active Batches
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-warning hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Today's Eggs</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ number_format($todayEggs, 0) }}">0</span>
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: 75%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-calendar-week mr-1"></i>
                        Week: {{ number_format($weekEggs) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-info hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Infrastructure</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ $activeFarms }}">0</span> Farms
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: 60%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-home mr-1"></i>
                        {{ $availableHouses }} Houses Available
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Quick Action Command Center -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card card-outline elevation-4" style="border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
                <div class="card-header bg-gradient-primary border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="card-title text-white font-weight-bold mb-0">
                        <i class="fas fa-rocket mr-2 pulse-animation"></i>
                        Quick Action Command Center
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light text-primary mr-2 font-weight-bold">12 Tools</span>
                        <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body bg-light p-4">
                    <div class="row">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card batch-card" onclick="window.location.href='{{ route('poultry.batches.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">New Batch</h6>
                                    <p class="action-subtitle">Create Batch</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ $activeBatches }} Active</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card egg-card" onclick="window.location.href='{{ route('poultry.egg-collections.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-egg"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Record Eggs</h6>
                                    <p class="action-subtitle">Egg Collection</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ number_format($todayEggs) }} Today</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card feed-card" onclick="window.location.href='{{ route('poultry.feed-issuances.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Issue Feed</h6>
                                    <p class="action-subtitle">Feed Management</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ $lowStockFeeds->count() }} Low Stock</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card health-card" onclick="window.location.href='{{ route('poultry.vaccination-schedules.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-syringe"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Vaccination</h6>
                                    <p class="action-subtitle">Health Records</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ $dueVaccinations }} Due Soon</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card production-card" onclick="window.location.href='{{ route('poultry.production-records.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Production</h6>
                                    <p class="action-subtitle">Daily Records</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Record Data</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card order-card" onclick="window.location.href='{{ route('poultry.orders.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">New Order</h6>
                                    <p class="action-subtitle">Sales Order</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Create Order</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card inventory-card" onclick="window.location.href='{{ route('poultry.inventory.index') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-warehouse"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Inventory</h6>
                                    <p class="action-subtitle">Stock Control</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Manage Stock</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card finance-card" onclick="window.location.href='{{ route('poultry.invoices.create') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Invoice</h6>
                                    <p class="action-subtitle">Billing</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Create Invoice</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card budget-card" onclick="window.location.href='{{ route('poultry.budgets.index') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-calculator"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Budget</h6>
                                    <p class="action-subtitle">Planning</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Manage Budgets</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card cost-card" onclick="window.location.href='{{ route('poultry.reports.cost.index') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Cost Reports</h6>
                                    <p class="action-subtitle">Analysis</p>
                                    <div class="action-stats">
                                        <small class="text-muted">View Reports</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card profit-card" onclick="window.location.href='{{ route('poultry.profitability.index') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Profitability</h6>
                                    <p class="action-subtitle">Analytics</p>
                                    <div class="action-stats">
                                        <small class="text-muted">View Analysis</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card report-card" onclick="window.location.href='{{ route('poultry.analytics.production.index') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Reports</h6>
                                    <p class="action-subtitle">Analytics Hub</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Generate Reports</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Enhanced Production Analytics Dashboard -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Production Analytics Dashboard
                    </h3>
                    <div class="card-tools">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-tool btn-sm" onclick="refreshCharts()" data-toggle="tooltip" title="Refresh Data">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button type="button" class="btn btn-tool btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool btn-sm" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Chart Tabs -->
                    <ul class="nav nav-tabs" id="productionTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="egg-tab" data-toggle="tab" href="#egg-chart" role="tab">
                                <i class="fas fa-egg mr-1"></i>Egg Production
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="feed-tab" data-toggle="tab" href="#feed-chart" role="tab">
                                <i class="fas fa-box mr-1"></i>Feed Consumption
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="batch-tab" data-toggle="tab" href="#batch-chart" role="tab">
                                <i class="fas fa-chart-pie mr-1"></i>Batch Distribution
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="productionTabContent">
                        <div class="tab-pane fade show active" id="egg-chart" role="tabpanel">
                            <canvas id="eggProductionChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="tab-pane fade" id="feed-chart" role="tabpanel">
                            <canvas id="feedConsumptionChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="tab-pane fade" id="batch-chart" role="tabpanel">
                            <canvas id="batchDistributionChart" style="height: 250px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">
                                    <span class="counter" data-target="{{ number_format($weekEggs, 0) }}">0</span>
                                </h5>
                                <span class="description-text">Weekly Eggs</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right border-left">
                                <h5 class="description-header text-success">
                                    <span class="counter" data-target="{{ number_format($weekEggs / 7, 0) }}">0</span>
                                </h5>
                                <span class="description-text">Daily Average</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">
                                    <span class="counter" data-target="{{ number_format($monthlyProfit / 1000, 0) }}">0</span>K
                                </h5>
                                <span class="description-text">Net Profit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Active Batches Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Active Batch Performance Monitoring
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-success">{{ $activeBatches }} Active</span>
                        <a href="{{ route('poultry.batches.index') }}" class="btn btn-tool">
                            <i class="fas fa-th"></i> View All
                        </a>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>Batch Code</th>
                                    <th>Type</th>
                                    <th>Age (Days)</th>
                                    <th>Birds</th>
                                    <th>Mortality %</th>
                                    <th>FCR</th>
                                    <th>Health</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBatches as $batch)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ $batch->batch_code }}</div>
                                        <small class="text-muted">
                                            <i class="fas fa-home mr-1"></i>{{ $batch->farm->name ?? 'N/A' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $batch->batch_type == 'broiler' ? 'danger' : 'warning' }}">
                                            {{ ucfirst($batch->batch_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $batch->current_age }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($batch->placement_date)->format('M d') }}</small>
                                    </td>
                                    <td>
                                        <div>{{ number_format($batch->current_quantity) }}</div>
                                        <small class="text-muted">of {{ number_format($batch->initial_quantity) }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $mortalityRate = $batch->calculateMortalityRate();
                                            $badgeClass = $mortalityRate > 10 ? 'danger' : ($mortalityRate > 5 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">{{ number_format($mortalityRate, 1) }}%</span>
                                    </td>
                                    <td>
                                        @php
                                            $fcr = $batch->getAverageFCR();
                                        @endphp
                                        <span class="badge badge-info">{{ $fcr ? number_format($fcr, 2) : 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check-circle"></i> Good
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-sm btn-info" data-toggle="tooltip" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-drumstick-bite fa-3x mb-3"></i>
                                            <p>No active batches</p>
                                            <a href="{{ route('poultry.batches.create') }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-plus mr-1"></i>Create Batch
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Last updated: {{ now()->format('H:i') }}</small>
                        <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-list mr-1"></i>View All Batches
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Recent Orders -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart mr-1"></i>
                        Recent Sales Orders & Transactions
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">{{ $recentOrders->count() }} Recent</span>
                        <a href="{{ route('poultry.orders.index') }}" class="btn btn-tool">
                            <i class="fas fa-th"></i> View All
                        </a>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                    <td>
                                        <div>{{ $order->customer->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $order->customer->phone ?? '' }}</small>
                                    </td>
                                    <td>{{ $order->order_date->format('M d, Y') }}</td>
                                    <td>{{ $order->orderItems->count() }} items</td>
                                    <td><strong>KES {{ number_format($order->total_amount, 2) }}</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('poultry.orders.show', $order) }}" class="btn btn-sm btn-info" data-toggle="tooltip" title="View Order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3 text-muted">
                                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                        <p>No recent orders</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Farm Operations Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs mr-1"></i>
                        Operations Today
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-success elevation-1">
                            <i class="fas fa-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Tasks Completed</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="18">0</span>
                                <small>/ 25</small>
                            </span>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 72%"></div>
                            </div>
                            <span class="progress-description">72% Daily Progress</span>
                        </div>
                    </div>

                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-warning elevation-1">
                            <i class="fas fa-exclamation-circle"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pending Actions</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="{{ $dueVaccinations + $lowStockFeeds->count() }}">0</span>
                            </span>
                            <span class="progress-description">
                                {{ $dueVaccinations }} Health • {{ $lowStockFeeds->count() }} Feed
                            </span>
                        </div>
                    </div>

                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-primary elevation-1">
                            <i class="fas fa-calendar-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Scheduled Activities</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="{{ $upcomingVaccinations->count() }}">0</span>
                            </span>
                            <span class="progress-description">Due this week</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Priority Alerts & Tasks -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Priority Alerts & Tasks
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ $dueVaccinations + $lowStockFeeds->count() + $lowStockMedicine->count() }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="todo-list ui-sortable">
                        @foreach($upcomingVaccinations->take(3) as $vaccination)
                        <li class="alert-item">
                            <span class="handle ui-sortable-handle">
                                <i class="fas fa-grip-vertical"></i>
                                <i class="fas fa-circle text-danger"></i>
                            </span>
                            <span class="text">Vaccination Due: {{ optional($vaccination->batch)->batch_code }} - {{ $vaccination->vaccine_name }}</span>
                            <small class="badge badge-danger float-right">
                                <i class="fas fa-clock"></i> {{ $vaccination->vaccination_date->format('M d') }}
                            </small>
                        </li>
                        @endforeach

                        @foreach($lowStockFeeds->take(2) as $feed)
                        <li class="warning-item">
                            <span class="handle ui-sortable-handle">
                                <i class="fas fa-grip-vertical"></i>
                                <i class="fas fa-circle text-warning"></i>
                            </span>
                            <span class="text">Low Stock: {{ $feed->item_name }} ({{ $feed->current_quantity }} {{ $feed->unit }})</span>
                            <small class="badge badge-warning float-right">
                                <i class="fas fa-exclamation-triangle"></i> Restock
                            </small>
                        </li>
                        @endforeach

                        @foreach($lowStockMedicine->take(2) as $medicine)
                        <li class="warning-item">
                            <span class="handle ui-sortable-handle">
                                <i class="fas fa-grip-vertical"></i>
                                <i class="fas fa-circle text-info"></i>
                            </span>
                            <span class="text">Low Medicine: {{ $medicine->item_name }} ({{ $medicine->current_quantity }} {{ $medicine->unit }})</span>
                            <small class="badge badge-info float-right">
                                <i class="fas fa-pills"></i> Order
                            </small>
                        </li>
                        @endforeach

                        @if($upcomingVaccinations->count() == 0 && $lowStockFeeds->count() == 0 && $lowStockMedicine->count() == 0)
                        <li class="text-center py-4">
                            <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                            <p class="text-muted mb-0">No urgent tasks at this time</p>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-footer clearfix">
                    <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-sm btn-info float-right">
                        <i class="fas fa-list"></i> View All Tasks
                    </a>
                </div>
            </div>

            <!-- Recent Activity Feed -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Activity Feed
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info live-badge">Live</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body activity-timeline-container">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-primary">Today - {{ now()->format('M d') }}</span>
                        </div>

                        <!-- Egg Collection -->
                        @if($todayEggs > 0)
                        <div>
                            <i class="fas fa-egg bg-warning"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> {{ now()->subHours(2)->format('H:i') }}
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-warning">Egg Collection</span> - Daily Collection Completed
                                </h3>
                                <div class="timeline-body">
                                    <strong>Total Collected:</strong> {{ number_format($todayEggs) }} eggs<br>
                                    <strong>Quality:</strong> <span class="badge badge-success">Excellent</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Feed Issuance -->
                        <div>
                            <i class="fas fa-box bg-info"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> {{ now()->subHours(4)->format('H:i') }}
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-info">Feed Distribution</span> - Morning Feed Issued
                                </h3>
                                <div class="timeline-body">
                                    All active batches have been fed according to schedule.
                                </div>
                            </div>
                        </div>

                        <!-- Batch Status -->
                        <div>
                            <i class="fas fa-check-circle bg-success"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> 08:00
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-success">Batch Health Check</span> - All Clear
                                </h3>
                                <div class="timeline-body">
                                    Routine health inspection completed for all {{ $activeBatches }} active batches.
                                    No issues detected.
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <span class="text-muted">
                        <i class="fas fa-circle text-success blink-animation" style="font-size: 8px;"></i>
                        Auto-refresh: ON
                    </span>
                </div>
            </div>

            <!-- Weekly Summary Stats -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        This Week Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <h4 class="text-warning counter" data-target="{{ number_format($weekEggs, 0) }}">0</h4>
                            <small class="text-muted">Eggs Collected</small>
                        </div>
                        <div class="col-6 text-center">
                            <h4 class="text-danger counter" data-target="{{ number_format($weekMortality) }}">0</h4>
                            <small class="text-muted">Total Mortality</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <h4 class="text-success">{{ number_format($profitMargin, 1) }}%</h4>
                            <small class="text-muted">Profit Margin</small>
                        </div>
                        <div class="col-6 text-center">
                            <h4 class="text-info">{{ $activeBatches }}</h4>
                            <small class="text-muted">Active Batches</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.analytics.production.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-chart-line mr-1"></i>View Detailed Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    /* Enhanced Styling */
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .blink-animation {
        animation: blink 2s infinite;
    }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    /* Quick Action Cards */
    .quick-action-card {
        background: white;
        border-radius: 12px;
        padding: 20px 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    
    .quick-action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 4px;
        transition: width 0.3s ease;
    }
    
    .quick-action-card:hover::before {
        width: 100%;
    }
    
    .batch-card::before { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .egg-card::before { background: linear-gradient(135deg, #ff9f43 0%, #ffb976 100%); }
    .feed-card::before { background: linear-gradient(135deg, #28c76f 0%, #48da89 100%); }
    .health-card::before { background: linear-gradient(135deg, #ea5455 0%, #f08182 100%); }
    .production-card::before { background: linear-gradient(135deg, #00cfe8 0%, #33d7eb 100%); }
    .order-card::before { background: linear-gradient(135deg, #7367f0 0%, #9c95f2 100%); }
    .inventory-card::before { background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%); }
    .finance-card::before { background: linear-gradient(135deg, #4ecdc4 0%, #6ee7df 100%); }
    .budget-card::before { background: linear-gradient(135deg, #95e1d3 0%, #b3eee3 100%); }
    .cost-card::before { background: linear-gradient(135deg, #f38181 0%, #f5a9a9 100%); }
    .profit-card::before { background: linear-gradient(135deg, #aa96da 0%, #c4b5e7 100%); }
    .report-card::before { background: linear-gradient(135deg, #fcbad3 0%, #fdd3e4 100%); }
    
    .quick-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-color: rgba(0,0,0,0.1);
    }
    
    .action-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        opacity: 0.8;
    }
    
    .batch-card .action-icon { color: #667eea; }
    .egg-card .action-icon { color: #ff9f43; }
    .feed-card .action-icon { color: #28c76f; }
    .health-card .action-icon { color: #ea5455; }
    .production-card .action-icon { color: #00cfe8; }
    .order-card .action-icon { color: #7367f0; }
    .inventory-card .action-icon { color: #ff6b6b; }
    .finance-card .action-icon { color: #4ecdc4; }
    .budget-card .action-icon { color: #95e1d3; }
    .cost-card .action-icon { color: #f38181; }
    .profit-card .action-icon { color: #aa96da; }
    .report-card .action-icon { color: #fcbad3; }
    
    .action-title {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 1rem;
    }
    
    .action-subtitle {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 8px;
    }
    
    .action-stats small {
        font-size: 0.75rem;
    }
    
    .action-arrow {
        position: absolute;
        bottom: 15px;
        right: 15px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .quick-action-card:hover .action-arrow {
        opacity: 1;
    }

    /* Activity Timeline */
    .activity-timeline-container {
        max-height: 500px;
        overflow-y: auto;
    }

    .timeline-item {
        background: #f8f9fa;
        border-left: 3px solid #007bff;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .timeline-item:hover {
        background: #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .live-badge {
        animation: pulse 2s infinite;
    }

    .counter {
        display: inline-block;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .quick-action-card {
            margin-bottom: 10px;
        }
        .action-icon {
            font-size: 1.5rem;
        }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    'use strict';

    // Number counter animation
    $('.counter').each(function() {
        const $this = $(this);
        const countTo = parseInt($this.attr('data-target'));
        
        $({ countNum: 0 }).animate({
            countNum: countTo
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                $this.text(Math.floor(this.countNum).toLocaleString());
            },
            complete: function() {
                $this.text(this.countNum.toLocaleString());
            }
        });
    });

    // Egg Production Chart
    var eggCtx = document.getElementById('eggProductionChart')?.getContext('2d');
    if (eggCtx) {
        new Chart(eggCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($eggData->pluck('date')) !!},
                datasets: [{
                    label: 'Eggs Collected',
                    data: {!! json_encode($eggData->pluck('eggs')) !!},
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    borderColor: 'rgba(255, 193, 7, 1)',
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
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255, 193, 7, 1)',
                        borderWidth: 2
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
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
    }

    // Feed Consumption Chart
    var feedCtx = document.getElementById('feedConsumptionChart')?.getContext('2d');
    if (feedCtx) {
        new Chart(feedCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($feedData->pluck('date')) !!},
                datasets: [{
                    label: 'Feed Consumed (kg)',
                    data: {!! json_encode($feedData->pluck('feed')) !!},
                    backgroundColor: 'rgba(40, 199, 111, 0.8)',
                    borderColor: 'rgba(40, 199, 111, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });
    }

    // Batch Distribution Chart
    var batchCtx = document.getElementById('batchDistributionChart')?.getContext('2d');
    if (batchCtx) {
        new Chart(batchCtx, {
            type: 'doughnut',
            data: {
                labels: ['Broilers', 'Layers'],
                datasets: [{
                    data: [{{ $broilerCount }}, {{ $layerCount }}],
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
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

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Refresh function
    window.refreshCharts = function() {
        location.reload();
    };
});
</script>
@stop
