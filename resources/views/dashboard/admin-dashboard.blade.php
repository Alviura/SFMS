@extends('layouts.dashboard')

@section('title', 'Kingsmart Farm - Administrator Dashboard')

@section('content_header')
    <!-- Modern Header with Gradient Background -->
    <div class="dashboard-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 40px; margin: -20px -20px 20px -20px; color: white; box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-shield-alt fa-3x mr-3" style="opacity: 0.9;"></i>
                    <div>
                        <h1 class="mb-1" style="font-size: 2.2rem; font-weight: 700;">
                            Kingsmart Farm Administrator Control Center
                        </h1>
                        <p class="mb-0" style="font-size: 1.1rem; opacity: 0.95;">
                            Complete Integrated Farm Management System - Real-time Dashboard
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center mt-3" style="font-size: 0.95rem;">
                    <span class="mr-3"><i class="fas fa-circle mr-1" style="font-size: 8px; color: #4ade80;"></i> Last updated: <strong>Just now</strong></span>
                    <span class="mr-3"><i class="far fa-calendar mr-1"></i> {{ now()->format('l, F d, Y') }}</span>
                    <span><i class="far fa-clock mr-1"></i> {{ now()->format('h:i A') }}</span>
                </div>
            </div>
            <div class="col-md-4 text-right">
                <button class="btn btn-light btn-lg mr-2" onclick="location.reload()">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                </button>
                <button class="btn btn-outline-light btn-lg mr-2" data-toggle="modal" data-target="#printModal">
                    <i class="fas fa-print mr-2"></i>Print
                </button>
                <button class="btn btn-outline-light btn-lg" data-toggle="modal" data-target="#exportModal">
                    <i class="fas fa-file-export mr-2"></i>Export Report
                </button>
            </div>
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
        
        // Dairy Metrics (if available)
        $totalCows = \App\Models\Cow::count();
        $activeCows = \App\Models\Cow::where('status', 'active')->count();
        $todayMilk = \App\Models\MilkCollection::whereDate('collection_date', today())->sum('quantity');
        
        // Crop Metrics
        $totalFields = \App\Models\Field::count();
        $activeFields = \App\Models\Field::where('status', 'active')->count();
        $plantedAcres = \App\Models\Field::where('status', 'planted')->sum('size');
        
        // HR Metrics
        $totalEmployees = \App\Models\Employee::where('is_active', true)->count();
        $todayAttendance = \App\Models\EmployeeAttendance::whereDate('attendance_date', today())->where('status', 'present')->count();
        $pendingTasks = \App\Models\EmployeeTask::where('status', 'pending')->count();
        
        // Asset Metrics
        $totalAssets = \App\Models\Asset::where('status', 'active')->count();
        $totalAssetValue = \App\Models\Asset::where('status', 'active')->sum('purchase_cost');
        
        // Inventory Alerts (handle gracefully if table doesn't exist)
        try {
            $lowStockItems = \App\Models\PoultryInventory::whereRaw('quantity_in_stock <= reorder_level')->count();
        } catch (\Exception $e) {
            $lowStockItems = 0;
        }
        $pendingOrders = \App\Models\PoultryOrder::where('order_status', 'pending')->count();
        
        // Health & Vaccination
        $dueVaccinations = \App\Models\VaccinationSchedule::where('status', 'scheduled')
            ->whereDate('vaccination_date', '<=', now()->addDays(3))->count();
        $healthIssues = \App\Models\PoultryHealthRecord::where('resolution_status', 'ongoing')->count();
    @endphp

    <!-- Financial Overview - Top Priority -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card elevation-3" style="border-radius: 12px; border: none; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                <div class="card-body p-4">
                    <h4 class="font-weight-bold mb-4" style="color: #1e293b;">
                        <i class="fas fa-chart-line mr-2" style="color: #667eea;"></i>
                        Financial Performance Overview - {{ now()->format('F Y') }}
                    </h4>
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-box shadow-sm" style="border-radius: 10px; border-left: 5px solid #3b82f6; background: white;">
                                <span class="info-box-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 10px;">
                                    <i class="fas fa-dollar-sign"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text font-weight-bold" style="color: #64748b;">Monthly Revenue</span>
                                    <span class="info-box-number" style="color: #1e293b; font-size: 1.8rem; font-weight: 700;">
                                        KES {{ number_format($monthlyRevenue, 0) }}
                                    </span>
                                    <small style="color: #10b981;">
                                        <i class="fas fa-arrow-up mr-1"></i>+12.5% from last month
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-box shadow-sm" style="border-radius: 10px; border-left: 5px solid #f59e0b; background: white;">
                                <span class="info-box-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border-radius: 10px;">
                                    <i class="fas fa-receipt"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text font-weight-bold" style="color: #64748b;">Monthly Costs</span>
                                    <span class="info-box-number" style="color: #1e293b; font-size: 1.8rem; font-weight: 700;">
                                        KES {{ number_format($monthlyCosts, 0) }}
                                    </span>
                                    <small style="color: #ef4444;">
                                        <i class="fas fa-arrow-down mr-1"></i>-5.2% from last month
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-box shadow-sm" style="border-radius: 10px; border-left: 5px solid {{ $monthlyProfit >= 0 ? '#10b981' : '#ef4444' }}; background: white;">
                                <span class="info-box-icon" style="background: linear-gradient(135deg, {{ $monthlyProfit >= 0 ? '#10b981' : '#ef4444' }} 0%, {{ $monthlyProfit >= 0 ? '#059669' : '#dc2626' }} 100%); color: white; border-radius: 10px;">
                                    <i class="fas fa-chart-area"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text font-weight-bold" style="color: #64748b;">Net Profit</span>
                                    <span class="info-box-number" style="color: #1e293b; font-size: 1.8rem; font-weight: 700;">
                                        KES {{ number_format($monthlyProfit, 0) }}
                                    </span>
                                    <small style="color: {{ $monthlyProfit >= 0 ? '#10b981' : '#ef4444' }};">
                                        <i class="fas fa-{{ $monthlyProfit >= 0 ? 'check-circle' : 'exclamation-circle' }} mr-1"></i>
                                        {{ $monthlyProfit >= 0 ? 'Profitable' : 'Loss' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-box shadow-sm" style="border-radius: 10px; border-left: 5px solid #8b5cf6; background: white;">
                                <span class="info-box-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border-radius: 10px;">
                                    <i class="fas fa-percentage"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text font-weight-bold" style="color: #64748b;">Profit Margin</span>
                                    <span class="info-box-number" style="color: #1e293b; font-size: 1.8rem; font-weight: 700;">
                                        {{ number_format($profitMargin, 1) }}%
                                    </span>
                                    <small style="color: #64748b;">
                                        <i class="fas fa-chart-pie mr-1"></i>Healthy margin
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Modules Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="font-weight-bold mb-3" style="color: #1e293b;">
                <i class="fas fa-th-large mr-2" style="color: #667eea;"></i>
                Farm Management Modules
            </h4>
        </div>
    </div>

    <!-- Poultry Management Module -->
    <div class="row mb-4">
        <!-- Active Batches -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #ec4899; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-drumstick-bite fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $activeBatches }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Active Batches</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 0.65rem;"></i> {{ number_format($totalBirds) }} total birds
                        </span>
                        <span class="badge" style="background: #3b82f6; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-arrow-up" style="font-size: 0.65rem;"></i> 0% growth
                        </span>
                    </div>
                </div>
                <a href="{{ route('poultry.batches.index') }}" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-eye mr-2"></i>View Details
                </a>
            </div>
        </div>

        <!-- Today's Eggs -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #fbbf24; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-egg fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ number_format($todayEggs) }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Today's Eggs</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 0.65rem;"></i> 0kg today
                        </span>
                        <span class="badge" style="background: #06b6d4; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-calendar" style="font-size: 0.65rem;"></i> {{ number_format($weekEggs) }} this week
                        </span>
                    </div>
                </div>
                <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-list mr-2"></i>View Collections
                </a>
            </div>
        </div>

        <!-- Active Farms -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #10b981; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-industry fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $activeFarms }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Active Farms</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 0.65rem;"></i> {{ \App\Models\PoultryHouse::where('status', 'available')->count() }} houses available
                        </span>
                        <span class="badge" style="background: #06b6d4; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-chart-line" style="font-size: 0.65rem;"></i> 0 trips today
                        </span>
                    </div>
                </div>
                <a href="{{ route('poultry.farms.index') }}" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-cog mr-2"></i>Manage Farms
                </a>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #3b82f6; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-shopping-cart fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $pendingOrders }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Pending Orders</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #f59e0b; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-chart-pie" style="font-size: 0.65rem;"></i> 0% utilization
                        </span>
                        <span class="badge" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-users" style="font-size: 0.65rem;"></i> {{ \App\Models\PoultryCustomer::count() }} customers
                        </span>
                    </div>
                </div>
                <a href="{{ route('poultry.orders.index') }}" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-receipt mr-2"></i>View Orders
                </a>
            </div>
        </div>
    </div>

    <!-- Dairy, Crops, HR, Assets Row -->
    <div class="row mb-4">
        <!-- Active Cows -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #06b6d4; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-cow fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $activeCows }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Active Cows</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-tint" style="font-size: 0.65rem;"></i> {{ number_format($todayMilk, 1) }}L today
                        </span>
                        <span class="badge" style="background: #3b82f6; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-info-circle" style="font-size: 0.65rem;"></i> 0 active
                        </span>
                    </div>
                </div>
                <a href="#" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-eye mr-2"></i>Dairy Module
                </a>
            </div>
        </div>

        <!-- Active Fields -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #84cc16; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-seedling fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $activeFields }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Active Fields</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-leaf" style="font-size: 0.65rem;"></i> {{ number_format($plantedAcres, 1) }} acres planted
                        </span>
                        <span class="badge" style="background: #3b82f6; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-info-circle" style="font-size: 0.65rem;"></i> 0 active
                        </span>
                    </div>
                </div>
                <a href="#" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-eye mr-2"></i>Crop Module
                </a>
            </div>
        </div>

        <!-- Staff Members -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #8b5cf6; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-users fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $totalEmployees }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Staff Members</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-user-check" style="font-size: 0.65rem;"></i> {{ $todayAttendance }} present today
                        </span>
                        <span class="badge" style="background: #3b82f6; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-clipboard-list" style="font-size: 0.65rem;"></i> {{ $pendingTasks }} tasks
                        </span>
                    </div>
                </div>
                <a href="#" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-eye mr-2"></i>HR Module
                </a>
            </div>
        </div>

        <!-- Farm Assets -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px; border: none; background: white; overflow: hidden;">
                <div class="card-body text-center py-4 px-3">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: #f43f5e; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-tractor fa-2x text-white"></i>
                        </div>
                    </div>
                    <h1 class="font-weight-bold mb-1" style="font-size: 3rem; color: #1e293b; line-height: 1;">{{ $totalAssets }}</h1>
                    <p class="font-weight-600 mb-3" style="color: #64748b; font-size: 1rem;">Farm Assets</p>
                    <div class="mb-3">
                        <span class="badge mr-1" style="background: #10b981; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-check-circle" style="font-size: 0.65rem;"></i> 0% growth
                        </span>
                        <span class="badge" style="background: #06b6d4; color: white; font-size: 0.7rem; padding: 5px 10px; border-radius: 20px;">
                            <i class="fas fa-money-bill" style="font-size: 0.65rem;"></i> KES {{ number_format($totalAssetValue/1000000, 1) }}M
                        </span>
                    </div>
                </div>
                <a href="#" class="btn btn-block text-white" style="background: #2c3e50; border-radius: 0 0 15px 15px; padding: 14px; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-eye mr-2"></i>Asset Module
                </a>
            </div>
        </div>
    </div>

    <!-- Tabbed Dashboard Interface -->
    <div class="row mb-4">
        <div class="col-12">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs dashboard-tabs" id="dashboardTabs" role="tablist" style="border-bottom: none; background: #f8f9fa; border-radius: 10px 10px 0 0; padding: 15px 15px 0 15px;">
                <li class="nav-item">
                    <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" style="border: none; border-radius: 10px 10px 0 0; padding: 12px 25px; margin-right: 5px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600;">
                        <i class="fas fa-chart-line mr-2"></i>Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="analytics-tab" data-toggle="tab" href="#analytics" role="tab" style="border: none; border-radius: 10px 10px 0 0; padding: 12px 25px; margin-right: 5px; background: white; color: #64748b; font-weight: 600;">
                        <i class="fas fa-chart-bar mr-2"></i>Analytics
                        <span class="badge badge-primary ml-2" style="background: #3b82f6;">{{ $activeBatches }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="performance-tab" data-toggle="tab" href="#performance" role="tab" style="border: none; border-radius: 10px 10px 0 0; padding: 12px 25px; margin-right: 5px; background: white; color: #64748b; font-weight: 600;">
                        <i class="fas fa-trophy mr-2"></i>Performance
                        <span class="badge badge-success ml-2" style="background: #10b981;">Top</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="alerts-tab" data-toggle="tab" href="#alerts" role="tab" style="border: none; border-radius: 10px 10px 0 0; padding: 12px 25px; background: white; color: #64748b; font-weight: 600;">
                        <i class="fas fa-bell mr-2"></i>Alerts
                        <span class="badge badge-warning ml-2" style="background: #f59e0b;">
                            {{ ($lowStockItems ?? 0) + ($dueVaccinations ?? 0) + ($healthIssues ?? 0) }}
                        </span>
                    </a>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="dashboardTabContent" style="background: white; border-radius: 0 0 15px 15px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                <!-- Overview Tab -->
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="p-4">
                        <div class="row mb-4">
                            <!-- Production Trends Chart -->
                            <div class="col-lg-8 mb-4">
                                <div class="card" style="border: none; border-radius: 12px; overflow: hidden;">
                                    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 20px; color: white;">
                                        <h3 class="mb-0" style="font-size: 1.2rem; font-weight: 700;">
                                            <i class="fas fa-chart-area mr-2"></i>Production & Revenue Trends
                                        </h3>
                                        <div class="btn-group">
                                            <button class="btn btn-sm text-white" style="background: rgba(255,255,255,0.2); border: none; padding: 6px 15px;">Week</button>
                                            <button class="btn btn-sm text-white" style="background: rgba(255,255,255,0.3); border: none; padding: 6px 15px;">Month</button>
                                            <button class="btn btn-sm text-white" style="background: rgba(255,255,255,0.2); border: none; padding: 6px 15px;">Year</button>
                                        </div>
                                    </div>
                                    <div class="card-body" style="background: #f8fafb; padding: 30px;">
                                        <canvas id="productionRevenueChart" style="height: 350px;"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Stats Panel -->
                            <div class="col-lg-4 mb-4">
                                <div class="card" style="border: none; border-radius: 12px; overflow: hidden; height: 100%;">
                                    <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); padding: 20px; color: white;">
                                        <h3 class="mb-0" style="font-size: 1.2rem; font-weight: 700;">
                                            <i class="fas fa-chart-pie mr-2"></i>Summary Stats
                                        </h3>
                                    </div>
                                    <div class="card-body" style="background: #f8fafb; padding: 25px;">
                                        <div class="text-center mb-4">
                                            <canvas id="batchDistributionChart" style="height: 200px;"></canvas>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-6 mb-3">
                                                <h2 style="color: #ec4899; font-weight: 700; font-size: 2rem;">{{ $broilerCount ?? 0 }}</h2>
                                                <p style="color: #64748b; font-size: 0.875rem; margin: 0;">Broilers</p>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <h2 style="color: #fbbf24; font-weight: 700; font-size: 2rem;">{{ $layerCount ?? 0 }}</h2>
                                                <p style="color: #64748b; font-size: 0.875rem; margin: 0;">Layers</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row -->
                        <div class="row">
                            <!-- Top Performers -->
                            <div class="col-lg-6 mb-4">
                                <div class="card" style="border: none; border-radius: 12px; overflow: hidden;">
                                    <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 20px; color: white;">
                                        <h3 class="mb-0" style="font-size: 1.2rem; font-weight: 700;">
                                            <i class="fas fa-trophy mr-2"></i>Top Performing Batches
                                        </h3>
                                        <button class="btn btn-sm text-white" style="background: rgba(255,255,255,0.2); border: none;">
                                            <i class="fas fa-eye mr-1"></i>View All
                                        </button>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead style="background: #f8fafc;">
                                                    <tr>
                                                        <th style="border: none; color: #64748b; font-weight: 600; font-size: 0.875rem;">Batch</th>
                                                        <th style="border: none; color: #64748b; font-weight: 600; font-size: 0.875rem;">Birds</th>
                                                        <th style="border: none; color: #64748b; font-weight: 600; font-size: 0.875rem;">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $topBatches = \App\Models\PoultryBatch::where('status', 'active')
                                                            ->orderBy('current_quantity', 'desc')
                                                            ->take(3)
                                                            ->get();
                                                    @endphp
                                                    @forelse($topBatches as $batch)
                                                    <tr>
                                                        <td><strong style="color: #1e293b;">{{ $batch->batch_code }}</strong></td>
                                                        <td><strong>{{ number_format($batch->current_quantity) }}</strong></td>
                                                        <td><span class="badge badge-success">Active</span></td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center py-4 text-muted">No active batches</td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- System Overview -->
                            <div class="col-lg-6 mb-4">
                                <div class="card" style="border: none; border-radius: 12px; overflow: hidden;">
                                    <div class="card-header" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); padding: 20px; color: white;">
                                        <h3 class="mb-0" style="font-size: 1.2rem; font-weight: 700;">
                                            <i class="fas fa-check-circle mr-2"></i>System Overview
                                        </h3>
                                    </div>
                                    <div class="card-body" style="background: #f8fafb; padding: 30px;">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <h2 style="color: #10b981; font-weight: 700; font-size: 2.5rem;">{{ $activeBatches ?? 0 }}</h2>
                                                <p style="color: #64748b; font-size: 0.875rem;">Active</p>
                                            </div>
                                            <div class="col-4">
                                                <h2 style="color: #fbbf24; font-weight: 700; font-size: 2.5rem;">{{ $pendingOrders ?? 0 }}</h2>
                                                <p style="color: #64748b; font-size: 0.875rem;">Pending</p>
                                            </div>
                                            <div class="col-4">
                                                <h2 style="color: #ef4444; font-weight: 700; font-size: 2.5rem;">0</h2>
                                                <p style="color: #64748b; font-size: 0.875rem;">Issues</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div class="tab-pane fade" id="analytics" role="tabpanel">
                    <div class="p-4">
                        <div class="row">
                            <div class="col-lg-4 mb-4">
                                <canvas id="costBreakdownChart" style="height: 300px;"></canvas>
                            </div>
                            <div class="col-lg-4 mb-4">
                                <canvas id="revenueSourceChart" style="height: 300px;"></canvas>
                            </div>
                            <div class="col-lg-4 mb-4">
                                <div class="text-center">
                                    <h4>Analytics Overview</h4>
                                    <p class="text-muted">Detailed analytics coming soon...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Tab -->
                <div class="tab-pane fade" id="performance" role="tabpanel">
                    <div class="p-4">
                        <div class="row">
                            <div class="col-12">
                                <h4>Performance Metrics</h4>
                                <p>Detailed performance data will be displayed here</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alerts Tab -->
                <div class="tab-pane fade" id="alerts" role="tabpanel">
                    <div class="p-4">
                        <ul class="list-group list-group-flush">
                            @if($lowStockItems > 0)
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ml-3">
                                        <strong style="color: #1e293b;">Low Stock Alert</strong>
                                        <p class="mb-0" style="color: #64748b; font-size: 0.875rem;">
                                            {{ $lowStockItems }} items below reorder level
                                        </p>
                                    </div>
                                </div>
                            </li>
                            @endif
                            
                            @if($dueVaccinations > 0)
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-syringe text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ml-3">
                                        <strong style="color: #1e293b;">Vaccinations Due</strong>
                                        <p class="mb-0" style="color: #64748b; font-size: 0.875rem;">
                                            {{ $dueVaccinations }} scheduled in next 3 days
                                        </p>
                                    </div>
                                </div>
                            </li>
                            @endif
                            
                            @if(($lowStockItems ?? 0) == 0 && ($dueVaccinations ?? 0) == 0 && ($healthIssues ?? 0) == 0)
                            <li class="list-group-item text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h5 class="text-muted">All Systems Operational</h5>
                                <p class="text-muted mb-0">No alerts at this time</p>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics & Recent Activity (kept outside tabs) -->
    <div class="row mb-4">
        <!-- Top Performing Batches -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-lg" style="border-radius: 12px; border: none;">
                <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px 12px 0 0; color: white;">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-trophy mr-2"></i>
                        Top Performing Batches
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: #f8fafc;">
                                <tr>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Batch</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Type</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Birds</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">FCR</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Mortality</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $topBatches = \App\Models\PoultryBatch::where('status', 'active')
                                        ->orderBy('current_quantity', 'desc')
                                        ->take(5)
                                        ->get();
                                @endphp
                                @forelse($topBatches as $batch)
                                <tr>
                                    <td>
                                        <strong style="color: #1e293b;">{{ $batch->batch_code }}</strong>
                                        <br><small class="text-muted">{{ $batch->farm->name ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: {{ $batch->batch_type == 'broiler' ? 'linear-gradient(135deg, #ec4899 0%, #be185d 100%)' : 'linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%)' }};">
                                            {{ ucfirst($batch->batch_type) }}
                                        </span>
                                    </td>
                                    <td><strong>{{ number_format($batch->current_quantity) }}</strong></td>
                                    <td>
                                        <span class="badge badge-info">{{ $batch->getAverageFCR() ? number_format($batch->getAverageFCR(), 2) : 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $mortalityRate = $batch->calculateMortalityRate();
                                            $badgeColor = $mortalityRate > 10 ? '#ef4444' : ($mortalityRate > 5 ? '#f59e0b' : '#10b981');
                                        @endphp
                                        <span class="badge" style="background: {{ $badgeColor }};">{{ number_format($mortalityRate, 1) }}%</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">{{ ucfirst($batch->status) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No active batches
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center" style="background: #f8fafc; border-radius: 0 0 12px 12px;">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-eye mr-1"></i>View All Batches
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-lg" style="border-radius: 12px; border: none;">
                <div class="card-header" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 12px 12px 0 0; color: white;">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-history mr-2"></i>
                        Recent Financial Transactions
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: #f8fafc;">
                                <tr>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Date</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Type</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Description</th>
                                    <th style="border: none; color: #64748b; font-weight: 600;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $recentPayments = \App\Models\PoultryPayment::latest()->take(5)->get();
                                @endphp
                                @forelse($recentPayments as $payment)
                                <tr>
                                    <td><small>{{ $payment->payment_date->format('M d, Y') }}</small></td>
                                    <td>
                                        <span class="badge badge-primary">Payment</span>
                                    </td>
                                    <td>
                                        <strong style="color: #1e293b;">{{ $payment->payment_method }}</strong>
                                        <br><small class="text-muted">Ref: {{ $payment->reference_number }}</small>
                                    </td>
                                    <td>
                                        <strong style="color: #10b981;">KES {{ number_format($payment->amount, 2) }}</strong>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No recent transactions
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center" style="background: #f8fafc; border-radius: 0 0 12px 12px;">
                    <a href="{{ route('poultry.payments.index') }}" class="btn btn-outline-purple btn-sm">
                        <i class="fas fa-list mr-1"></i>View All Transactions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- System Health & Quick Actions -->
    <div class="row mb-4">
        <!-- System Health Status -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-lg" style="border-radius: 12px; border: none;">
                <div class="card-header" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border-radius: 12px 12px 0 0; color: white;">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-heartbeat mr-2"></i>
                        System Health Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="progress-container" style="position: relative; display: inline-block;">
                                <svg width="120" height="120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#10b981" stroke-width="10" 
                                            stroke-dasharray="314" stroke-dashoffset="47" 
                                            transform="rotate(-90 60 60)" 
                                            style="transition: stroke-dashoffset 0.5s ease;"/>
                                    <text x="60" y="65" text-anchor="middle" font-size="24" font-weight="bold" fill="#1e293b">85%</text>
                                </svg>
                                <p class="mt-2 font-weight-bold" style="color: #64748b;">Farm Operations</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="progress-container" style="position: relative; display: inline-block;">
                                <svg width="120" height="120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#3b82f6" stroke-width="10" 
                                            stroke-dasharray="314" stroke-dashoffset="31" 
                                            transform="rotate(-90 60 60)"/>
                                    <text x="60" y="65" text-anchor="middle" font-size="24" font-weight="bold" fill="#1e293b">90%</text>
                                </svg>
                                <p class="mt-2 font-weight-bold" style="color: #64748b;">Financial Health</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="progress-container" style="position: relative; display: inline-block;">
                                <svg width="120" height="120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#f59e0b" stroke-width="10" 
                                            stroke-dasharray="314" stroke-dashoffset="94" 
                                            transform="rotate(-90 60 60)"/>
                                    <text x="60" y="65" text-anchor="middle" font-size="24" font-weight="bold" fill="#1e293b">70%</text>
                                </svg>
                                <p class="mt-2 font-weight-bold" style="color: #64748b;">Inventory Status</p>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="progress-container" style="position: relative; display: inline-block;">
                                <svg width="120" height="120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#8b5cf6" stroke-width="10" 
                                            stroke-dasharray="314" stroke-dashoffset="16" 
                                            transform="rotate(-90 60 60)"/>
                                    <text x="60" y="65" text-anchor="middle" font-size="24" font-weight="bold" fill="#1e293b">95%</text>
                                </svg>
                                <p class="mt-2 font-weight-bold" style="color: #64748b;">Staff Performance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-lg" style="border-radius: 12px; border: none;">
                <div class="card-header" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); border-radius: 12px 12px 0 0; color: white;">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-bolt mr-2"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('poultry.batches.create') }}" class="btn btn-lg mb-2" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-plus-circle mr-2"></i>New Batch
                        </a>
                        <a href="{{ route('poultry.production-records.create') }}" class="btn btn-lg mb-2" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-chart-line mr-2"></i>Record Production
                        </a>
                        <a href="{{ route('poultry.egg-collections.create') }}" class="btn btn-lg mb-2" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-egg mr-2"></i>Log Egg Collection
                        </a>
                        <a href="{{ route('poultry.feed-issuances.create') }}" class="btn btn-lg mb-2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-box mr-2"></i>Issue Feed
                        </a>
                        <a href="{{ route('poultry.orders.create') }}" class="btn btn-lg mb-2" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-shopping-cart mr-2"></i>New Order
                        </a>
                        <a href="{{ route('poultry.analytics.index') }}" class="btn btn-lg" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-chart-bar mr-2"></i>View Analytics
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .d-grid { display: grid; }
    .gap-2 { gap: 0.5rem; }
    .flex-shrink-0 { flex-shrink: 0; }
    .flex-grow-1 { flex-grow: 1; }
    
    .btn-outline-purple {
        color: #8b5cf6;
        border-color: #8b5cf6;
    }
    
    .btn-outline-purple:hover {
        color: white;
        background-color: #8b5cf6;
        border-color: #8b5cf6;
    }
    
    .dashboard-header {
        animation: slideDown 0.5s ease-out;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .small-box {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .small-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15) !important;
    }
    
    .info-box {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .info-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Enhanced Dashboard Tabs Styling */
    .dashboard-tabs .nav-link {
        transition: all 0.3s ease;
        position: relative;
    }
    
    .dashboard-tabs .nav-link:not(.active) {
        background: white !important;
        color: #64748b !important;
    }
    
    .dashboard-tabs .nav-link:not(.active):hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%) !important;
        color: #1e293b !important;
        transform: translateY(-2px);
    }
    
    .dashboard-tabs .nav-link.active {
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .dashboard-tabs .nav-link .badge {
        font-size: 0.7rem;
        padding: 3px 8px;
        border-radius: 10px;
        font-weight: 600;
    }
    
    /* Tab Content Animation */
    .tab-pane {
        animation: fadeIn 0.4s ease-in;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Chart.js Global Settings
    Chart.defaults.font.family = "'Inter', 'Segoe UI', 'Roboto', sans-serif";
    Chart.defaults.color = '#64748b';

    // Production & Revenue Trend Chart
    @php
        $last30Days = collect();
        for($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $eggs = \App\Models\EggCollection::whereDate('collection_date', $date)->sum('total_eggs_collected');
            $revenue = \App\Models\PoultryInvoice::whereDate('invoice_date', $date)->where('payment_status', 'paid')->sum('total_amount');
            $last30Days->push([
                'date' => $date->format('M d'),
                'eggs' => $eggs,
                'revenue' => $revenue
            ]);
        }
    @endphp

    const productionRevenueCtx = document.getElementById('productionRevenueChart').getContext('2d');
    new Chart(productionRevenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($last30Days->pluck('date')) !!},
            datasets: [{
                label: 'Egg Production',
                data: {!! json_encode($last30Days->pluck('eggs')) !!},
                borderColor: '#fbbf24',
                backgroundColor: 'rgba(251, 191, 36, 0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y'
            }, {
                label: 'Revenue (KES)',
                data: {!! json_encode($last30Days->pluck('revenue')) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                if (context.datasetIndex === 1) {
                                    label += 'KES ' + context.parsed.y.toLocaleString();
                                } else {
                                    label += context.parsed.y.toLocaleString();
                                }
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Eggs Collected'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Revenue (KES)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });

    // Batch Distribution Chart
    @php
        $broilerCount = \App\Models\PoultryBatch::where('batch_type', 'broiler')->where('status', 'active')->count();
        $layerCount = \App\Models\PoultryBatch::where('batch_type', 'layer')->where('status', 'active')->count();
    @endphp

    const batchDistCtx = document.getElementById('batchDistributionChart').getContext('2d');
    new Chart(batchDistCtx, {
        type: 'doughnut',
        data: {
            labels: ['Broilers', 'Layers'],
            datasets: [{
                data: [{{ $broilerCount }}, {{ $layerCount }}],
               backgroundColor: [
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(251, 191, 36, 0.8)'
                ],
                borderColor: ['#ec4899', '#fbbf24'],
                borderWidth: 2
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
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    // Cost Breakdown Chart
    @php
        $feedCost = \App\Models\FeedIssuance::whereYear('issuance_date', now()->year)
            ->whereMonth('issuance_date', now()->month)->sum('total_cost');
        $medicationCost = \App\Models\PoultryHealthRecord::whereYear('record_date', now()->year)
            ->whereMonth('record_date', now()->month)->sum('treatment_cost');
        $laborCost = \App\Models\EmployeePayroll::whereYear('payment_date', now()->year)
            ->whereMonth('payment_date', now()->month)->sum('net_salary');
        $otherCosts = $monthlyCosts - ($feedCost + $medicationCost + $laborCost);
    @endphp

    const costBreakdownCtx = document.getElementById('costBreakdownChart').getContext('2d');
    new Chart(costBreakdownCtx, {
        type: 'bar',
        data: {
            labels: ['Feed', 'Medication', 'Labor', 'Other'],
            datasets: [{
                label: 'Cost (KES)',
                data: [{{ $feedCost }}, {{ $medicationCost }}, {{ $laborCost }}, {{ $otherCosts }}],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(245, 158, 11, 0.8)'
                ],
                borderColor: ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b'],
                borderWidth: 2,
                borderRadius: 8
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
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            return 'KES ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KES ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Revenue Sources Chart
    @php
        $eggRevenue = \App\Models\PoultryInvoice::where('payment_status', 'paid')
            ->whereYear('invoice_date', now()->year)
            ->whereMonth('invoice_date', now()->month)
            ->whereHas('order.items', function($q) {
                $q->where('product_type', 'like', '%egg%')
                  ->orWhere('product_description', 'like', '%egg%');
            })
            ->sum('total_amount');
        $meatRevenue = $monthlyRevenue - $eggRevenue;
    @endphp

    const revenueSourceCtx = document.getElementById('revenueSourceChart').getContext('2d');
    new Chart(revenueSourceCtx, {
        type: 'pie',
        data: {
            labels: ['Eggs', 'Meat'],
            datasets: [{
                data: [{{ $eggRevenue }}, {{ $meatRevenue }}],
                backgroundColor: [
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderColor: ['#fbbf24', '#ef4444'],
                borderWidth: 2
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
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return label + ': KES ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
@stop
