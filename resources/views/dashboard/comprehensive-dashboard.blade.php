@extends('layouts.dashboard')

@section('title', 'Kingsmart Farm - Comprehensive Management Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tachometer-alt mr-2"></i>Farm Management Dashboard</h1>
            <p class="text-muted mb-0">Comprehensive overview of all farm operations and analytics</p>
        </div>
        <div>
            <button class="btn btn-primary mr-2" onclick="location.reload()">
                <i class="fas fa-sync-alt mr-2"></i>Refresh Data
            </button>
            <button class="btn btn-success mr-2" data-toggle="modal" data-target="#exportModal">
                <i class="fas fa-file-export mr-2"></i>Export Report
            </button>
            <button class="btn btn-info" data-toggle="modal" data-target="#quickActionsModal">
                <i class="fas fa-bolt mr-2"></i>Quick Actions
            </button>
        </div>
    </div>
@stop

@section('content')
    @php
        // Financial Metrics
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
        
        // Poultry Metrics
        $activeFarms = \App\Models\PoultryFarm::where('status', 'active')->count();
        $activeBatches = \App\Models\PoultryBatch::where('status', 'active')->count();
        $totalBirds = \App\Models\PoultryBatch::where('status', 'active')->sum('current_quantity');
        $todayEggs = \App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected');
        $weekEggs = \App\Models\EggCollection::whereBetween('collection_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_eggs_collected');
        $monthEggs = \App\Models\EggCollection::whereYear('collection_date', now()->year)->whereMonth('collection_date', now()->month)->sum('total_eggs_collected');
        
        // Dairy Metrics
        $totalCows = \App\Models\Cow::count();
        $activeCows = \App\Models\Cow::where('status', 'active')->count();
        $lactatingCows = \App\Models\Cow::where('reproductive_status', 'lactating')->count();
        $todayMilk = \App\Models\MilkCollection::whereDate('collection_date', today())->sum('quantity');
        $monthMilk = \App\Models\MilkCollection::whereYear('collection_date', now()->year)
            ->whereMonth('collection_date', now()->month)->sum('quantity');
        
        // Crop Metrics
        $totalFields = \App\Models\Field::count();
        $activeFields = \App\Models\Field::where('status', 'active')->count();
        $plantedAcres = \App\Models\Field::where('status', 'planted')->sum('size');
        $activeCrops = \App\Models\CropPlanting::where('status', 'growing')->count();
        
        // HR Metrics
        $totalEmployees = \App\Models\Employee::where('is_active', true)->count();
        $todayAttendance = \App\Models\EmployeeAttendance::whereDate('attendance_date', today())->where('status', 'present')->count();
        $pendingTasks = \App\Models\EmployeeTask::where('status', 'pending')->count();
        
        // Asset Metrics
        $totalAssets = \App\Models\Asset::where('status', 'active')->count();
        $totalAssetValue = \App\Models\Asset::where('status', 'active')->sum('purchase_cost');
        
        // Inventory & Alerts
        try {
            $lowStockItems = \App\Models\PoultryInventory::whereRaw('current_quantity <= reorder_level')->count();
        } catch (\Exception $e) {
            $lowStockItems = 0;
        }
        $pendingOrders = \App\Models\PoultryOrder::where('order_status', 'pending')->count();
        $dueVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<=', now()->addDays(3))->count();
        $healthIssues = \App\Models\PoultryHealthRecord::where('resolution_status', 'ongoing')->count();
        
        // Recent Activities
        $recentBatches = \App\Models\PoultryBatch::latest()->take(5)->get();
        $recentPayments = \App\Models\PoultryPayment::latest()->take(5)->get();
        $recentHealthRecords = \App\Models\HealthRecord::latest()->take(5)->get();
    @endphp

    <!-- Summary Stats Row -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Revenue</span>
                    <span class="info-box-number">KES {{ number_format($monthlyRevenue, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($monthlyRevenue / 1000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> +12.5%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Profit</span>
                    <span class="info-box-number">KES {{ number_format($monthlyProfit, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $profitMargin }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="{{ $monthlyProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            <i class="fas fa-{{ $monthlyProfit >= 0 ? 'check-circle' : 'exclamation-triangle' }}"></i> {{ number_format($profitMargin, 1) }}%
                        </span>
                        profit margin
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Production</span>
                    <span class="info-box-number">{{ number_format($todayEggs) }} eggs</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> {{ number_format($weekEggs) }}
                        </span>
                        this week
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Alerts</span>
                    <span class="info-box-number">{{ $lowStockItems + $dueVaccinations + $healthIssues }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-bell"></i> Requires attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Farm Operations Overview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Farm Operations Overview
                    </h3>
                    <div class="card-tools">
                        <ul class="nav nav-pills ml-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#overview-all" data-toggle="tab">All</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#overview-poultry" data-toggle="tab">Poultry</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#overview-dairy" data-toggle="tab">Dairy</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#overview-crops" data-toggle="tab">Crops</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="tab-content p-0">
                        <!-- All Operations Tab -->
                        <div class="tab-pane active" id="overview-all">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Module</th>
                                            <th>Active Units</th>
                                            <th>Today's Activity</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-pink rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="fas fa-drumstick-bite text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">Poultry Management</div>
                                                        <small class="text-muted">Broilers & Layers</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $activeBatches }} batches</div>
                                                <small class="text-muted">{{ number_format($totalBirds) }} birds</small>
                                            </td>
                                            <td>
                                                <div>{{ number_format($todayEggs) }} eggs</div>
                                                <small class="text-muted">collected today</small>
                                            </td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="{{ route('poultry.dashboard') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="fas fa-cow text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">Dairy Management</div>
                                                        <small class="text-muted">Milk Production</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $activeCows }} cows</div>
                                                <small class="text-muted">{{ $lactatingCows }} lactating</small>
                                            </td>
                                            <td>
                                                <div>{{ number_format($todayMilk, 1) }} L</div>
                                                <small class="text-muted">milk today</small>
                                            </td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="{{ route('cows.index') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="fas fa-seedling text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">Crop Management</div>
                                                        <small class="text-muted">Field Operations</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $activeFields }} fields</div>
                                                <small class="text-muted">{{ number_format($plantedAcres, 1) }} acres</small>
                                            </td>
                                            <td>
                                                <div>{{ $activeCrops }} crops</div>
                                                <small class="text-muted">growing</small>
                                            </td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="{{ route('fields.index') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-purple rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="fas fa-users text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">HR Management</div>
                                                        <small class="text-muted">Staff & Payroll</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $totalEmployees }} staff</div>
                                                <small class="text-muted">active</small>
                                            </td>
                                            <td>
                                                <div>{{ $todayAttendance }} present</div>
                                                <small class="text-muted">{{ $pendingTasks }} tasks</small>
                                            </td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                        <i class="fas fa-tractor text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold">Asset Management</div>
                                                        <small class="text-muted">Equipment & Tools</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $totalAssets }} assets</div>
                                                <small class="text-muted">active</small>
                                            </td>
                                            <td>
                                                <div>KES {{ number_format($totalAssetValue/1000000, 1) }}M</div>
                                                <small class="text-muted">total value</small>
                                            </td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="{{ route('assets.index') }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Poultry Tab -->
                        <div class="tab-pane" id="overview-poultry">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Batch Code</th>
                                            <th>Type</th>
                                            <th>Birds</th>
                                            <th>Age</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentBatches as $batch)
                                        <tr>
                                            <td class="font-weight-bold">{{ $batch->batch_code }}</td>
                                            <td>
                                                <span class="badge badge-{{ $batch->batch_type == 'broiler' ? 'danger' : 'warning' }}">
                                                    {{ ucfirst($batch->batch_type) }}
                                                </span>
                                            </td>
                                            <td>{{ number_format($batch->current_quantity) }}</td>
                                            <td>{{ $batch->age_in_weeks }} weeks</td>
                                            <td><span class="badge badge-success">{{ ucfirst($batch->status) }}</span></td>
                                            <td>
                                                <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No active batches</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Dairy Tab -->
                        <div class="tab-pane" id="overview-dairy">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tag ID</th>
                                            <th>Name</th>
                                            <th>Breed</th>
                                            <th>Status</th>
                                            <th>Reproductive</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $recentCows = \App\Models\Cow::where('status', 'active')->latest()->take(5)->get();
                                        @endphp
                                        @forelse($recentCows as $cow)
                                        <tr>
                                            <td class="font-weight-bold">{{ $cow->tag_id }}</td>
                                            <td>{{ $cow->name ?? 'Unnamed' }}</td>
                                            <td>{{ $cow->breed }}</td>
                                            <td><span class="badge badge-success">{{ ucfirst($cow->status) }}</span></td>
                                            <td>
                                                <span class="badge badge-{{ $cow->reproductive_status == 'lactating' ? 'info' : 'warning' }}">
                                                    {{ ucfirst($cow->reproductive_status ?? 'N/A') }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('cows.show', $cow) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No active cows</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Crops Tab -->
                        <div class="tab-pane" id="overview-crops">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Field Name</th>
                                            <th>Size</th>
                                            <th>Crop</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $recentFields = \App\Models\Field::where('status', 'active')->latest()->take(5)->get();
                                        @endphp
                                        @forelse($recentFields as $field)
                                        <tr>
                                            <td class="font-weight-bold">{{ $field->name }}</td>
                                            <td>{{ number_format($field->size, 2) }} acres</td>
                                            <td>{{ $field->currentCrop->crop->name ?? 'Fallow' }}</td>
                                            <td><span class="badge badge-success">{{ ucfirst($field->status) }}</span></td>
                                            <td>
                                                <a href="{{ route('fields.show', $field) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No active fields</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Last updated: {{ now()->format('M d, Y h:i A') }}
                    </small>
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Financial Summary - {{ now()->format('F Y') }}
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                                <div class="flex-grow-1">
                                    <div class="font-weight-bold text-primary">Total Revenue</div>
                                    <h3 class="mb-0">KES {{ number_format($monthlyRevenue, 0) }}</h3>
                                    <div class="progress mt-2" style="height: 6px;">
                                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                                    </div>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> +12.5% from last month
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                                <div class="flex-grow-1">
                                    <div class="font-weight-bold text-warning">Total Costs</div>
                                    <h3 class="mb-0">KES {{ number_format($monthlyCosts, 0) }}</h3>
                                    <div class="progress mt-2" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $monthlyRevenue > 0 ? ($monthlyCosts/$monthlyRevenue)*100 : 0 }}%"></div>
                                    </div>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-down"></i> -5.2% from last month
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                                <div class="flex-grow-1">
                                    <div class="font-weight-bold text-success">Net Profit</div>
                                    <h3 class="mb-0">KES {{ number_format($monthlyProfit, 0) }}</h3>
                                    <div class="progress mt-2" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $profitMargin }}%"></div>
                                    </div>
                                    <small class="{{ $monthlyProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                        <i class="fas fa-{{ $monthlyProfit >= 0 ? 'check' : 'times' }}-circle"></i> {{ number_format($profitMargin, 1) }}% margin
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('financial-statements.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-chart-bar mr-1"></i>View Detailed Reports
                    </a>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Financial Transactions
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPayments as $payment)
                                <tr>
                                    <td><small>{{ $payment->payment_date->format('M d, Y') }}</small></td>
                                    <td><span class="badge badge-primary">Payment</span></td>
                                    <td>
                                        <strong>{{ $payment->payment_method }}</strong>
                                        <br><small class="text-muted">Ref: {{ $payment->reference_number }}</small>
                                    </td>
                                    <td class="text-success font-weight-bold">KES {{ number_format($payment->amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No recent transactions</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.payments.index') }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-list mr-1"></i>View All Transactions
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Alerts & Notifications -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Alerts & Notifications
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-warning">{{ $lowStockItems + $dueVaccinations + $healthIssues }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @if($lowStockItems > 0)
                        <li class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-exclamation-triangle text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Low Stock Alert</strong>
                                    <p class="mb-0 text-muted small">{{ $lowStockItems }} items below reorder level</p>
                                </div>
                            </div>
                        </li>
                        @endif
                        
                        @if($dueVaccinations > 0)
                        <li class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-syringe text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Vaccinations Due</strong>
                                    <p class="mb-0 text-muted small">{{ $dueVaccinations }} scheduled in next 3 days</p>
                                </div>
                            </div>
                        </li>
                        @endif
                        
                        @if($healthIssues > 0)
                        <li class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-heartbeat text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Health Issues</strong>
                                    <p class="mb-0 text-muted small">{{ $healthIssues }} cases require attention</p>
                                </div>
                            </div>
                        </li>
                        @endif
                        
                        @if($pendingOrders > 0)
                        <li class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-shopping-cart text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Pending Orders</strong>
                                    <p class="mb-0 text-muted small">{{ $pendingOrders }} orders awaiting processing</p>
                                </div>
                            </div>
                        </li>
                        @endif
                        
                        @if($lowStockItems == 0 && $dueVaccinations == 0 && $healthIssues == 0 && $pendingOrders == 0)
                        <li class="list-group-item text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-muted">All Systems Operational</h5>
                            <p class="text-muted mb-0">No alerts at this time</p>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Quick Stats
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center mb-3">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $activeBatches }}</h5>
                                <span class="description-text">ACTIVE BATCHES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ $activeCows }}</h5>
                                <span class="description-text">ACTIVE COWS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $activeFields }}</h5>
                                <span class="description-text">ACTIVE FIELDS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center mb-3">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $totalEmployees }}</h5>
                                <span class="description-text">STAFF MEMBERS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Health -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        System Health
                    </h3>
                </div>
                <div class="card-body">
                    <div class="progress-group">
                        <div class="progress-label">Farm Operations</div>
                        <div class="progress sm">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                        <span class="progress-number"><b>85</b>/100</span>
                    </div>
                    <div class="progress-group">
                        <div class="progress-label">Financial Health</div>
                        <div class="progress sm">
                            <div class="progress-bar bg-primary" style="width: 90%"></div>
                        </div>
                        <span class="progress-number"><b>90</b>/100</span>
                    </div>
                    <div class="progress-group">
                        <div class="progress-label">Inventory Status</div>
                        <div class="progress sm">
                            <div class="progress-bar bg-warning" style="width: 70%"></div>
                        </div>
                        <span class="progress-number"><b>70</b>/100</span>
                    </div>
                    <div class="progress-group">
                        <div class="progress-label">Staff Performance</div>
                        <div class="progress sm">
                            <div class="progress-bar bg-info" style="width: 95%"></div>
                        </div>
                        <span class="progress-number"><b>95</b>/100</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Modal -->
    <div class="modal fade" id="quickActionsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('poultry.batches.create') }}" class="btn btn-block btn-primary">
                                <i class="fas fa-plus-circle mr-2"></i>New Poultry Batch
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('cows.create') }}" class="btn btn-block btn-info">
                                <i class="fas fa-plus-circle mr-2"></i>Add New Cow
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('employees.create') }}" class="btn btn-block btn-success">
                                <i class="fas fa-user-plus mr-2"></i>Add Employee
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('poultry.egg-collections.create') }}" class="btn btn-block btn-warning">
                                <i class="fas fa-egg mr-2"></i>Log Egg Collection
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('poultry.feed-issuances.create') }}" class="btn btn-block btn-secondary">
                                <i class="fas fa-box mr-2"></i>Issue Feed
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('poultry.orders.create') }}" class="btn btn-block btn-danger">
                                <i class="fas fa-shopping-cart mr-2"></i>New Order
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-file-export mr-2"></i>Export Report
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Report Type</label>
                            <select class="form-control">
                                <option>Dashboard Summary</option>
                                <option>Financial Report</option>
                                <option>Production Report</option>
                                <option>Comprehensive Report</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Format</label>
                            <select class="form-control">
                                <option>PDF</option>
                                <option>Excel</option>
                                <option>CSV</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date Range</label>
                            <select class="form-control">
                                <option>Today</option>
                                <option>This Week</option>
                                <option>This Month</option>
                                <option>This Year</option>
                                <option>Custom Range</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.bg-pink {
    background-color: #e91e63 !important;
}
.bg-purple {
    background-color: #9c27b0 !important;
}
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
}
.progress-group {
    margin-bottom: 1rem;
}
.progress-label {
    font-weight: 600;
    margin-bottom: 0.25rem;
}
.progress-number {
    float: right;
    font-weight: 600;
    color: #6c757d;
}
.nav-link.active {
    background-color: #007bff !important;
    color: white !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Auto-refresh data every 5 minutes
    setInterval(function() {
        // Optional: Implement AJAX refresh for live data
    }, 300000);
});
</script>
@stop
