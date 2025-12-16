@extends('layouts.dashboard')

@section('title', 'Batch Cost Tracking')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Batch Cost Tracking</h1>
            <p class="text-muted mb-0">Comprehensive batch cost management and financial analysis</p>
        </div>
        <div>
            <a href="{{ route('poultry.batch-costs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record Batch Costs
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Costs</span>
                    <span class="info-box-number">KES {{ number_format($costs->sum('total_cost'), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All recorded costs
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Direct Costs</span>
                    <span class="info-box-number">KES {{ number_format($costs->sum('total_direct_cost'), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $costs->sum('total_cost') > 0 ? ($costs->sum('total_direct_cost') / $costs->sum('total_cost')) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-percentage"></i> {{ $costs->sum('total_cost') > 0 ? number_format(($costs->sum('total_direct_cost') / $costs->sum('total_cost')) * 100, 1) : 0 }}% of total
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-cogs"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Overhead Costs</span>
                    <span class="info-box-number">KES {{ number_format($costs->sum('total_overhead_cost'), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $costs->sum('total_cost') > 0 ? ($costs->sum('total_overhead_cost') / $costs->sum('total_cost')) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-percentage"></i> {{ $costs->sum('total_cost') > 0 ? number_format(($costs->sum('total_overhead_cost') / $costs->sum('total_cost')) * 100, 1) : 0 }}% of total
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ $costs->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-database"></i> Cost entries
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Batch Cost Records -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Batch Cost Records
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('poultry.batch-costs.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-layer-group mr-1"></i>Batch</label>
                                    <select name="batch_id" class="form-control select2">
                                        <option value="">All Batches</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_number }} - {{ $batch->batch_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar mr-1"></i>From Date</label>
                                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar mr-1"></i>To Date</label>
                                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-sort mr-1"></i>Sort By</label>
                                    <select name="sort" class="form-control">
                                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                        <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Highest Cost</option>
                                        <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Lowest Cost</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>&nbsp;</label>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary btn-block mr-2">
                                        <i class="fas fa-filter mr-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('poultry.batch-costs.index') }}" class="btn btn-secondary btn-block">
                                        <i class="fas fa-redo mr-1"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    @if($costs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Batch</th>
                                        <th class="text-right">Direct Costs</th>
                                        <th class="text-right">Overhead</th>
                                        <th class="text-right">Total Cost</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($costs as $cost)
                                    <tr>
                                        <td>
                                            <i class="fas fa-calendar-day text-primary mr-1"></i>
                                            {{ $cost->cost_date->format('d M Y') }}
                                        </td>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $cost->batch) }}">
                                                <strong>{{ $cost->batch->batch_number }}</strong>
                                            </a><br>
                                            <small class="text-muted">
                                                <i class="fas fa-tag mr-1"></i>{{ $cost->batch->batch_type }}
                                            </small>
                                        </td>
                                        <td class="text-right">
                                            <strong class="text-success">KES {{ number_format($cost->total_direct_cost, 2) }}</strong><br>
                                            <small class="text-muted">
                                                @php
                                                    $directPct = $cost->total_cost > 0 ? ($cost->total_direct_cost / $cost->total_cost) * 100 : 0;
                                                @endphp
                                                <i class="fas fa-chart-pie mr-1"></i>{{ number_format($directPct, 0) }}%
                                            </small>
                                        </td>
                                        <td class="text-right">
                                            <strong class="text-warning">KES {{ number_format($cost->total_overhead_cost, 2) }}</strong><br>
                                            <small class="text-muted">
                                                @php
                                                    $overheadPct = $cost->total_cost > 0 ? ($cost->total_overhead_cost / $cost->total_cost) * 100 : 0;
                                                @endphp
                                                <i class="fas fa-chart-pie mr-1"></i>{{ number_format($overheadPct, 0) }}%
                                            </small>
                                        </td>
                                        <td class="text-right">
                                            <strong class="text-primary">KES {{ number_format($cost->total_cost, 2) }}</strong><br>
                                            @if($cost->cost_per_bird)
                                                <small class="text-muted">
                                                    <i class="fas fa-drumstick-bite mr-1"></i>KES {{ number_format($cost->cost_per_bird, 2) }}/bird
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="{{ route('poultry.batch-costs.show', $cost) }}" class="dropdown-item">
                                                        <i class="fas fa-eye mr-2"></i>View Details
                                                    </a>
                                                    <a href="{{ route('poultry.batch-costs.edit', $cost) }}" class="dropdown-item">
                                                        <i class="fas fa-edit mr-2"></i>Edit Record
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('poultry.batch-costs.destroy', $cost) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this cost record?')">
                                                            <i class="fas fa-trash mr-2"></i>Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <th colspan="2" class="text-right">Totals:</th>
                                        <th class="text-right text-success">KES {{ number_format($costs->sum('total_direct_cost'), 2) }}</th>
                                        <th class="text-right text-warning">KES {{ number_format($costs->sum('total_overhead_cost'), 2) }}</th>
                                        <th class="text-right text-primary">KES {{ number_format($costs->sum('total_cost'), 2) }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $costs->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            No batch cost records found. Start by recording your first batch costs.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Cost Breakdown Analysis -->
            @if($costs->count() > 0)
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-success card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-pie mr-1"></i>
                                Direct Cost Breakdown
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-egg text-warning mr-2"></i>Chick Cost</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('chick_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_direct_cost') > 0 ? number_format(($costs->sum('chick_cost') / $costs->sum('total_direct_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-seedling text-success mr-2"></i>Feed Cost</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('feed_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_direct_cost') > 0 ? number_format(($costs->sum('feed_cost') / $costs->sum('total_direct_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-pills text-primary mr-2"></i>Medication Cost</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('medication_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_direct_cost') > 0 ? number_format(($costs->sum('medication_cost') / $costs->sum('total_direct_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-syringe text-info mr-2"></i>Vaccination Cost</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('vaccination_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_direct_cost') > 0 ? number_format(($costs->sum('vaccination_cost') / $costs->sum('total_direct_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-users text-secondary mr-2"></i>Labor Cost</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('labor_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_direct_cost') > 0 ? number_format(($costs->sum('labor_cost') / $costs->sum('total_direct_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>Total Direct Costs</strong></td>
                                        <td class="text-right"><strong>KES {{ number_format($costs->sum('total_direct_cost'), 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card card-warning card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-bar mr-1"></i>
                                Overhead Cost Breakdown
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-bolt text-warning mr-2"></i>Utilities</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('utilities_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_overhead_cost') > 0 ? number_format(($costs->sum('utilities_cost') / $costs->sum('total_overhead_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-tools text-info mr-2"></i>Equipment Depreciation</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('equipment_depreciation'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_overhead_cost') > 0 ? number_format(($costs->sum('equipment_depreciation') / $costs->sum('total_overhead_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-warehouse text-secondary mr-2"></i>Building Depreciation</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('building_depreciation'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_overhead_cost') > 0 ? number_format(($costs->sum('building_depreciation') / $costs->sum('total_overhead_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-wrench text-primary mr-2"></i>Maintenance</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('maintenance_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_overhead_cost') > 0 ? number_format(($costs->sum('maintenance_cost') / $costs->sum('total_overhead_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-truck text-success mr-2"></i>Transport</td>
                                        <td class="text-right">
                                            <strong>KES {{ number_format($costs->sum('transport_cost'), 2) }}</strong><br>
                                            <small class="text-muted">
                                                {{ $costs->sum('total_overhead_cost') > 0 ? number_format(($costs->sum('transport_cost') / $costs->sum('total_overhead_cost')) * 100, 1) : 0 }}%
                                            </small>
                                        </td>
                                    </tr>
                                    <tr class="bg-light">
                                        <td><strong>Total Overhead Costs</strong></td>
                                        <td class="text-right"><strong>KES {{ number_format($costs->sum('total_overhead_cost'), 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Cost Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Cost Management Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="cost-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Accurate Recording</div>
                                <small class="text-muted">Record all costs promptly and accurately</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-calculator text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Cost Allocation</div>
                                <small class="text-muted">Properly allocate direct and overhead costs</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Regular Analysis</div>
                                <small class="text-muted">Analyze cost trends and variances</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-exclamation text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Cost Control</div>
                                <small class="text-muted">Monitor and control excessive costs</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Efficiency Metrics -->
            @if($costs->count() > 0)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Cost Efficiency Metrics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fas fa-percentage text-primary mr-2"></i>Direct Cost Ratio</span>
                        <strong>{{ $costs->sum('total_cost') > 0 ? number_format(($costs->sum('total_direct_cost') / $costs->sum('total_cost')) * 100, 1) : 0 }}%</strong>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fas fa-percentage text-warning mr-2"></i>Overhead Ratio</span>
                        <strong>{{ $costs->sum('total_cost') > 0 ? number_format(($costs->sum('total_overhead_cost') / $costs->sum('total_cost')) * 100, 1) : 0 }}%</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span><i class="fas fa-drumstick-bite text-success mr-2"></i>Avg Cost/Bird</span>
                        <strong>KES {{ $costs->where('cost_per_bird', '>', 0)->count() > 0 ? number_format($costs->where('cost_per_bird', '>', 0)->avg('cost_per_bird'), 2) : '0.00' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span><i class="fas fa-balance-scale text-info mr-2"></i>Avg Cost/Kg</span>
                        <strong>KES {{ $costs->where('cost_per_kg', '>', 0)->count() > 0 ? number_format($costs->where('cost_per_kg', '>', 0)->avg('cost_per_kg'), 2) : '0.00' }}</strong>
                    </div>
                </div>
            </div>
            @endif
            <!-- /.card -->

            <!-- Cost Categories -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-ul mr-1"></i>
                        Cost Categories
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-hand-holding-usd mr-2"></i>Direct Costs</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Chick/Day-old purchase costs</li>
                            <li>Feed and supplements</li>
                            <li>Medication and vaccines</li>
                            <li>Direct labor costs</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning alert-sm">
                        <h6><i class="fas fa-cogs mr-2"></i>Overhead Costs</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Utilities (electricity, water)</li>
                            <li>Equipment depreciation</li>
                            <li>Building depreciation</li>
                            <li>Maintenance and repairs</li>
                            <li>Transport and logistics</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Track all costs by batch</li>
                        <li>Review costs regularly</li>
                        <li>Compare against industry benchmarks</li>
                        <li>Identify cost-saving opportunities</li>
                        <li>Monitor feed conversion ratios</li>
                        <li>Analyze cost per bird/kg</li>
                        <li>Document all expenses with receipts</li>
                        <li>Budget and forecast accurately</li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.info-box-number {
    font-weight: bold;
    font-size: 1.5rem;
}

.cost-guidelines {
    font-size: 0.9rem;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 0.5rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.select2-container {
    width: 100% !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
});
</script>
@stop
