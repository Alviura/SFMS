@extends('layouts.dashboard')

@section('title', 'Asset Category Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tag mr-2"></i>Asset Category #{{ $assetCategory->id ?? 1 }} <small class="text-muted">({{ $assetCategory->name ?? 'Agricultural Equipment' }})</small></h1>
            <p class="text-muted mb-0">Asset category details, assets and configuration</p>
        </div>
        <div>
            <a href="{{ route('asset-categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Categories
            </a>
            <a href="{{ route('asset-categories.edit', $assetCategory->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Category
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Asset Category Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">{{ $assetCategory->assets ? $assetCategory->assets->count() : 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        All assets
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Assets</span>
                    @php
                        $activeAssets = $assetCategory->assets ? $assetCategory->assets->where('status', 'active')->count() : 8;
                    @endphp
                    <span class="info-box-number">{{ $activeAssets }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        Currently active
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    @php
                        $totalValue = $assetCategory->assets ? $assetCategory->assets->sum(function($asset) {
                            return $asset->current_value ?? $asset->purchase_price ?? 0;
                        }) : 287500;
                    @endphp
                    <span class="info-box-number">KSH {{ number_format($totalValue, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Current value
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-tools"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Maintenance</span>
                    @php
                        $maintenanceAssets = $assetCategory->assets ? $assetCategory->assets->where('status', 'maintenance')->count() : 2;
                    @endphp
                    <span class="info-box-number">{{ $maintenanceAssets }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        Need maintenance
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Category Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="assets-tab" data-toggle="tab" href="#assets" role="tab" aria-controls="assets" aria-selected="false">
                                <i class="fas fa-boxes mr-1"></i> Assets List
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="depreciation-tab" data-toggle="tab" href="#depreciation" role="tab" aria-controls="depreciation" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Depreciation Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="maintenance-tab" data-toggle="tab" href="#maintenance" role="tab" aria-controls="maintenance" aria-selected="false">
                                <i class="fas fa-tools mr-1"></i> Maintenance Schedule
                            </a>
                        </li>
                        @if($assetCategory->description ?? false)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="categoryTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Category Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Category ID</th>
                                                <td><span class="badge badge-primary">{{ $assetCategory->id ?? 1 }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-info"></i>Category Name</th>
                                                <td><strong>{{ $assetCategory->name ?? 'Agricultural Equipment' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-layer-group mr-2 text-success"></i>Category Type</th>
                                                <td>
                                                    <span class="badge badge-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'success' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'primary' : (($assetCategory->type ?? 'equipment') == 'building' ? 'info' : 'warning')) }}">
                                                        {{ ucfirst($assetCategory->type ?? 'Equipment') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-barcode mr-2 text-warning"></i>Category Code</th>
                                                <td>
                                                    @if($assetCategory->code ?? false)
                                                        <span class="badge badge-light text-dark">{{ $assetCategory->code }}</span>
                                                    @else
                                                        <span class="text-muted">Not set</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-toggle-on mr-2 text-{{ ($assetCategory->status ?? 'active') == 'active' ? 'success' : 'secondary' }}"></i>Status</th>
                                                <td>
                                                    @php 
                                                        $status = $assetCategory->status ?? 'active';
                                                        $statusColor = $status == 'active' ? 'success' : 'secondary';
                                                    @endphp
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-sort-numeric-up mr-2 text-info"></i>Sort Order</th>
                                                <td>{{ $assetCategory->sort_order ?? 0 }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-secondary"></i>Created Date</th>
                                                <td>{{ $assetCategory->created_at ? $assetCategory->created_at->format('M d, Y H:i') : 'Sep 15, 2023 10:30' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-secondary"></i>Last Updated</th>
                                                <td>{{ $assetCategory->updated_at ? $assetCategory->updated_at->format('M d, Y H:i') : 'Oct 1, 2023 14:45' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Assets List Tab -->
                        <div class="tab-pane fade" id="assets" role="tabpanel" aria-labelledby="assets-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-boxes mr-2"></i>Assets in Category</h5>
                                    
                                    @if($assetCategory->assets && $assetCategory->assets->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Asset Name</th>
                                                        <th>Tag/Code</th>
                                                        <th>Status</th>
                                                        <th>Purchase Date</th>
                                                        <th>Current Value</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($assetCategory->assets->take(10) as $asset)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $asset->name }}</strong>
                                                            @if($asset->model)
                                                                <br><small class="text-muted">{{ $asset->model }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($asset->asset_tag)
                                                                <span class="badge badge-light">{{ $asset->asset_tag }}</span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @switch($asset->status ?? 'active')
                                                                @case('active')
                                                                    <span class="badge badge-success">Active</span>
                                                                    @break
                                                                @case('inactive')
                                                                    <span class="badge badge-secondary">Inactive</span>
                                                                    @break
                                                                @case('maintenance')
                                                                    <span class="badge badge-warning">Maintenance</span>
                                                                    @break
                                                                @case('disposed')
                                                                    <span class="badge badge-danger">Disposed</span>
                                                                    @break
                                                                @default
                                                                    <span class="badge badge-info">{{ ucfirst($asset->status) }}</span>
                                                            @endswitch
                                                        </td>
                                                        <td>{{ $asset->purchase_date ? $asset->purchase_date->format('M j, Y') : 'Jan 15, 2022' }}</td>
                                                        <td class="font-weight-bold">KSH {{ number_format($asset->current_value ?? $asset->purchase_price ?? rand(50000, 300000), 0) }}</td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <a href="{{ route('assets.show', $asset->id ?? 1) }}" class="btn btn-outline-primary btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                                <a href="{{ route('assets.edit', $asset->id ?? 1) }}" class="btn btn-outline-secondary btn-sm">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">No Assets in This Category</h6>
                                            <p class="text-muted mb-4">Start by adding your first asset to this category.</p>
                                            <a href="{{ route('assets.create', ['category_id' => $assetCategory->id ?? 1]) }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Asset
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Depreciation Analysis Tab -->
                        <div class="tab-pane fade" id="depreciation" role="tabpanel" aria-labelledby="depreciation-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Depreciation Analysis</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 text-success"></i>Depreciation Summary</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Total Original Cost:</th>
                                                            <td><strong class="text-primary">KSH {{ number_format($totalValue * 1.25, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Accumulated Depreciation:</th>
                                                            <td><strong class="text-warning">KSH {{ number_format($totalValue * 0.25, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Net Book Value:</th>
                                                            <td><strong class="text-success">KSH {{ number_format($totalValue, 2) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-cog mr-2 text-info"></i>Default Settings</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Useful Life:</th>
                                                            <td>{{ $assetCategory->default_useful_life ?? 15 }} years</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Depreciation Method:</th>
                                                            <td>{{ ucwords(str_replace('_', ' ', $assetCategory->default_depreciation_method ?? 'straight_line')) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Annual Rate:</th>
                                                            <td>{{ round(100/($assetCategory->default_useful_life ?? 15), 1) }}%</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-chart-pie mr-2"></i>Depreciation Breakdown by Age</h6>
                                                </div>
                                                <div class="card-body">
                                                    @php
                                                        $ageGroups = [
                                                            ['range' => '0-2 years', 'count' => 4, 'value' => 185000, 'percentage' => 65],
                                                            ['range' => '3-5 years', 'count' => 5, 'value' => 75000, 'percentage' => 26],
                                                            ['range' => '6-10 years', 'count' => 2, 'value' => 22500, 'percentage' => 8],
                                                            ['range' => '10+ years', 'count' => 1, 'value' => 5000, 'percentage' => 1]
                                                        ];
                                                    @endphp
                                                    @foreach($ageGroups as $group)
                                                        <div class="row mb-2">
                                                            <div class="col-3"><strong>{{ $group['range'] }}</strong></div>
                                                            <div class="col-2">{{ $group['count'] }} assets</div>
                                                            <div class="col-3">KSH {{ number_format($group['value']) }}</div>
                                                            <div class="col-4">
                                                                <div class="progress" style="height: 20px;">
                                                                    <div class="progress-bar bg-info" style="width: {{ $group['percentage'] }}%">
                                                                        {{ $group['percentage'] }}%
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Schedule Tab -->
                        <div class="tab-pane fade" id="maintenance" role="tabpanel" aria-labelledby="maintenance-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-tools mr-2"></i>Maintenance Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0 text-dark"><i class="fas fa-calendar mr-2"></i>Default Maintenance Settings</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Default Interval:</th>
                                                            <td><strong class="text-warning">{{ ucwords(str_replace('_', ' ', $assetCategory->default_maintenance_interval ?? 'monthly')) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Recommended Schedule:</th>
                                                            <td>
                                                                @switch($assetCategory->type ?? 'equipment')
                                                                    @case('equipment')
                                                                        Every {{ $assetCategory->default_maintenance_interval ? str_replace('_', ' ', $assetCategory->default_maintenance_interval) : 'month' }}
                                                                        @break
                                                                    @case('vehicle') 
                                                                        Every {{ $assetCategory->default_maintenance_interval ? str_replace('_', ' ', $assetCategory->default_maintenance_interval) : '3 months' }}
                                                                        @break
                                                                    @case('building')
                                                                        {{ $assetCategory->default_maintenance_interval ? ucwords(str_replace('_', ' ', $assetCategory->default_maintenance_interval)) : 'Annually' }}
                                                                        @break
                                                                    @default
                                                                        As needed
                                                                @endswitch
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Assets Needing Maintenance:</th>
                                                            <td><strong class="text-danger">{{ $maintenanceAssets }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-wrench mr-2"></i>Maintenance Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Up to Date:</th>
                                                            <td><strong class="text-success">{{ ($assetCategory->assets ? $assetCategory->assets->count() : 12) - $maintenanceAssets }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Due Soon:</th>
                                                            <td><strong class="text-warning">{{ max(0, $maintenanceAssets - 1) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Overdue:</th>
                                                            <td><strong class="text-danger">{{ min(1, $maintenanceAssets) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-3">
                                            <div class="card border-success">
                                                <div class="card-header bg-success">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-list-check mr-2"></i>Maintenance Best Practices</h6>
                                                </div>
                                                <div class="card-body">
                                                    @switch($assetCategory->type ?? 'equipment')
                                                        @case('equipment')
                                                            <ul class="mb-0">
                                                                <li>Regular cleaning and lubrication</li>
                                                                <li>Check fluid levels and filters</li>
                                                                <li>Inspect belts, hoses, and connections</li>
                                                                <li>Schedule professional servicing</li>
                                                            </ul>
                                                            @break
                                                        @case('vehicle')
                                                            <ul class="mb-0">
                                                                <li>Regular oil changes and tune-ups</li>
                                                                <li>Tire pressure and tread inspection</li>
                                                                <li>Brake and light system checks</li>
                                                                <li>Battery and electrical system maintenance</li>
                                                            </ul>
                                                            @break
                                                        @case('building')
                                                            <ul class="mb-0">
                                                                <li>Structural integrity inspections</li>
                                                                <li>Roof and gutter maintenance</li>
                                                                <li>HVAC system servicing</li>
                                                                <li>Pest control and weatherproofing</li>
                                                            </ul>
                                                            @break
                                                        @default
                                                            <ul class="mb-0">
                                                                <li>Follow manufacturer guidelines</li>
                                                                <li>Keep detailed maintenance records</li>
                                                                <li>Schedule regular inspections</li>
                                                                <li>Address issues promptly</li>
                                                            </ul>
                                                    @endswitch
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($assetCategory->description ?? false)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Category Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Description & Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $assetCategory->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('assets.create', ['category_id' => $assetCategory->id ?? 1]) }}" class="btn btn-success mr-2">
                        <i class="fas fa-plus mr-2"></i> Add Asset
                    </a>
                    <a href="{{ route('assets.index', ['category_id' => $assetCategory->id ?? 1]) }}" class="btn btn-info mr-2">
                        <i class="fas fa-list mr-2"></i> View All Assets
                    </a>
                    <form action="{{ route('asset-categories.destroy', $assetCategory->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Category
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Category Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tag mr-1"></i>
                        Category Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? '28a745' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? '007bff' : (($assetCategory->type ?? 'equipment') == 'building' ? '17a2b8' : 'ffc107')) }};">
                            <i class="fas fa-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'cogs' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'truck' : (($assetCategory->type ?? 'equipment') == 'building' ? 'building' : 'paw')) }} fa-4x text-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'success' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'primary' : (($assetCategory->type ?? 'equipment') == 'building' ? 'info' : 'warning')) }}"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $assetCategory->name ?? 'Asset Category' }}</h4>
                    <p class="text-muted">{{ ucfirst($assetCategory->type ?? 'Equipment') }} Category</p>
                    <p>
                        @php 
                            $status = $assetCategory->status ?? 'active';
                            $statusColor = $status == 'active' ? 'success' : 'secondary';
                        @endphp
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $assetCategory->assets ? $assetCategory->assets->count() : 12 }}</h5>
                                <span class="description-text">ASSETS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ strtoupper(substr($assetCategory->type ?? 'equipment', 0, 3)) }}</h5>
                                <span class="description-text">TYPE</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('asset-categories.edit', $assetCategory->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Category
                    </a>
                </div>
            </div>

            <!-- Category Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Category Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Category Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($assetCategory->type ?? 'Equipment') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Assets:</span>
                        <span>{{ $assetCategory->assets ? $assetCategory->assets->count() : 12 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Active Assets:</span>
                        <span>{{ $activeAssets }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Value:</span>
                        <span class="text-success font-weight-bold">
                            KSH {{ number_format($totalValue, 0) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @php 
                                $status = $assetCategory->status ?? 'active';
                                $statusColor = $status == 'active' ? 'success' : 'secondary';
                            @endphp
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('assets.create', ['category_id' => $assetCategory->id ?? 1]) }}" class="btn btn-success btn-block">
                            <i class="fas fa-plus mr-2"></i> Add Asset
                        </a>
                        <a href="{{ route('assets.index', ['category_id' => $assetCategory->id ?? 1]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-list mr-2"></i> View All Assets
                        </a>
                        <a href="{{ route('asset-categories.edit', $assetCategory->id ?? 1) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Category
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="exportCategoryAssets()">
                            <i class="fas fa-download mr-2"></i> Export Assets
                        </button>
                    </div>
                </div>
            </div>

            <!-- Category Type Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Category Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong class="text-info">Category Type:</strong>
                        <br>
                        <i class="fas fa-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'cogs' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'truck' : (($assetCategory->type ?? 'equipment') == 'building' ? 'building' : 'paw')) }} mr-2"></i>{{ ucfirst($assetCategory->type ?? 'Equipment') }}
                    </div>
                    
                    <div class="mb-3">
                        <strong class="text-primary">Default Useful Life:</strong>
                        <br>
                        <i class="fas fa-clock mr-2 text-success"></i>{{ $assetCategory->default_useful_life ?? 15 }} years
                    </div>

                    <div>
                        <strong class="text-success">Maintenance:</strong>
                        <br>
                        <i class="fas fa-tools mr-2 text-warning"></i>{{ ucwords(str_replace('_', ' ', $assetCategory->default_maintenance_interval ?? 'monthly')) }}
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Export category assets function
function exportCategoryAssets() {
    window.location.href = '{{ route("assets.index", ["category_id" => $assetCategory->id ?? 1, "export" => 1]) }}';
}
</script>
@stop
