@extends('layouts.dashboard')

@section('title', 'Asset Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-box mr-2"></i>Asset #{{ $asset->id }} <small class="text-muted">({{ $asset->name }})</small></h1>
            <p class="text-muted mb-0">Asset details, maintenance history and financial information</p>
        </div>
        <div>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Assets
            </a>
            <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Asset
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

    <!-- Asset Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Asset Age</span>
                    @php
                        $ageInYears = $asset->purchase_date ? now()->diffInDays($asset->purchase_date) / 365.25 : 0;
                    @endphp
                    <span class="info-box-number">{{ number_format($ageInYears, 1) }} yrs</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(100, ($ageInYears / ($asset->useful_life_years ?? 15)) * 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Since purchase
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }} elevation-1">
                    <i class="fas fa-{{ $asset->status == 'active' ? 'check-circle' : ($asset->status == 'maintenance' ? 'wrench' : 'pause-circle') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Asset Status</span>
                    <span class="info-box-number">{{ ucfirst($asset->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Current state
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
                    <span class="info-box-text">Current Value</span>
                    <span class="info-box-number">KSH {{ number_format($asset->current_value ?? $asset->purchase_cost, 0) }}</span>
                    <div class="progress">
                        @php
                            $depreciationPercent = $asset->purchase_cost > 0 ? (($asset->current_value ?? $asset->purchase_cost) / $asset->purchase_cost) * 100 : 100;
                        @endphp
                        <div class="progress-bar bg-info" style="width: {{ $depreciationPercent }}%"></div>
                    </div>
                    <span class="progress-description">
                        Net book value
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
                        $maintenanceStatus = $asset->status == 'maintenance' ? 'Due Now' : 'Up to Date';
                    @endphp
                    <span class="info-box-number">{{ $maintenanceStatus }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $asset->status == 'maintenance' ? '100' : '25' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Asset Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="assetTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-dollar-sign mr-1"></i> Financial Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="maintenance-tab" data-toggle="tab" href="#maintenance" role="tab" aria-controls="maintenance" aria-selected="false">
                                <i class="fas fa-wrench mr-1"></i> Maintenance History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="depreciation-tab" data-toggle="tab" href="#depreciation" role="tab" aria-controls="depreciation" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Depreciation Analysis
                            </a>
                        </li>
                        @if($asset->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="assetTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Asset Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Asset ID</th>
                                                <td><span class="badge badge-primary">{{ $asset->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-info"></i>Asset Name</th>
                                                <td><strong>{{ $asset->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-barcode mr-2 text-success"></i>Asset Code</th>
                                                <td>
                                                    @if($asset->asset_code)
                                                        <span class="badge badge-light text-dark">{{ $asset->asset_code }}</span>
                                                    @else
                                                        <span class="text-muted">Not assigned</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-layer-group mr-2 text-warning"></i>Category</th>
                                                <td>
                                                    @if($asset->category)
                                                        <a href="{{ route('asset-categories.show', $asset->category) }}" class="badge badge-info">
                                                            {{ $asset->category->name }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Uncategorized</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-toggle-on mr-2 text-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($asset->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Location</th>
                                                <td>{{ $asset->location ?? 'Not specified' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-secondary"></i>Purchase Date</th>
                                                <td>{{ $asset->purchase_date ? $asset->purchase_date->format('M d, Y') : 'Not specified' }}</td>
                                            </tr>
                                            @if($asset->description)
                                            <tr>
                                                <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                <td>{{ $asset->description }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>

                                    @if($asset->manufacturer || $asset->model || $asset->serial_number)
                                    <h6 class="mb-2 mt-4"><i class="fas fa-cogs mr-2"></i>Technical Details</h6>
                                    <table class="table table-sm">
                                        <tbody>
                                            @if($asset->manufacturer)
                                            <tr>
                                                <th style="width: 25%">Manufacturer:</th>
                                                <td>{{ $asset->manufacturer }}</td>
                                            </tr>
                                            @endif
                                            @if($asset->model)
                                            <tr>
                                                <th>Model:</th>
                                                <td>{{ $asset->model }}</td>
                                            </tr>
                                            @endif
                                            @if($asset->serial_number)
                                            <tr>
                                                <th>Serial Number:</th>
                                                <td>{{ $asset->serial_number }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Financial Details Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-dollar-sign mr-2"></i>Financial Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 text-success"></i>Asset Valuation</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Purchase Cost:</th>
                                                            <td><strong class="text-primary">KSH {{ number_format($asset->purchase_cost ?? 0, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Current Value:</th>
                                                            <td><strong class="text-success">KSH {{ number_format($asset->current_value ?? $asset->purchase_cost ?? 0, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Salvage Value:</th>
                                                            <td><strong class="text-info">KSH {{ number_format($asset->salvage_value ?? 0, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Depreciation:</th>
                                                            <td><strong class="text-warning">KSH {{ number_format(($asset->purchase_cost ?? 0) - ($asset->current_value ?? $asset->purchase_cost ?? 0), 2) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-cog mr-2 text-info"></i>Depreciation Settings</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Useful Life:</th>
                                                            <td>{{ $asset->useful_life_years ?? 15 }} years</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Depreciation Method:</th>
                                                            <td>{{ ucwords(str_replace('_', ' ', $asset->depreciation_method ?? 'straight_line')) }}</td>
                                                        </tr>
                                                        @if($asset->depreciation_rate)
                                                        <tr>
                                                            <th>Annual Rate:</th>
                                                            <td>{{ $asset->depreciation_rate }}%</td>
                                                        </tr>
                                                        @endif
                                                        @if($asset->vendor)
                                                        <tr>
                                                            <th>Vendor:</th>
                                                            <td>{{ $asset->vendor }}</td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Depreciation Progress</h6>
                                                </div>
                                                <div class="card-body">
                                                    @php
                                                        $totalDepreciation = ($asset->purchase_cost ?? 0) - ($asset->salvage_value ?? 0);
                                                        $currentDepreciation = ($asset->purchase_cost ?? 0) - ($asset->current_value ?? $asset->purchase_cost ?? 0);
                                                        $depreciationPercent = $totalDepreciation > 0 ? ($currentDepreciation / $totalDepreciation) * 100 : 0;
                                                        $remainingLife = max(0, ($asset->useful_life_years ?? 15) - $ageInYears);
                                                    @endphp
                                                    <div class="row mb-3">
                                                        <div class="col-md-3 text-center">
                                                            <h4 class="text-primary">{{ number_format($ageInYears, 1) }}</h4>
                                                            <small>Years Old</small>
                                                        </div>
                                                        <div class="col-md-3 text-center">
                                                            <h4 class="text-success">{{ number_format($remainingLife, 1) }}</h4>
                                                            <small>Years Remaining</small>
                                                        </div>
                                                        <div class="col-md-3 text-center">
                                                            <h4 class="text-warning">{{ number_format($depreciationPercent, 1) }}%</h4>
                                                            <small>Depreciated</small>
                                                        </div>
                                                        <div class="col-md-3 text-center">
                                                            @php
                                                                $annualDepreciation = $asset->useful_life_years > 0 ? ($asset->purchase_cost - ($asset->salvage_value ?? 0)) / $asset->useful_life_years : 0;
                                                            @endphp
                                                            <h4 class="text-info">{{ number_format($annualDepreciation, 0) }}</h4>
                                                            <small>Annual Depreciation</small>
                                                        </div>
                                                    </div>
                                                    <div class="progress mb-2" style="height: 20px;">
                                                        <div class="progress-bar bg-warning" style="width: {{ min(100, $depreciationPercent) }}%">
                                                            {{ number_format($depreciationPercent, 1) }}%
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance History Tab -->
                        <div class="tab-pane fade" id="maintenance" role="tabpanel" aria-labelledby="maintenance-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-wrench mr-2"></i>Maintenance Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0 text-dark"><i class="fas fa-calendar mr-2"></i>Maintenance Schedule</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Last Maintenance:</th>
                                                            <td>
                                                                @if($asset->last_depreciation_date)
                                                                    {{ $asset->last_depreciation_date->format('M j, Y') }}
                                                                @else
                                                                    <span class="text-muted">Not recorded</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Next Maintenance:</th>
                                                            <td>
                                                                @if($asset->next_depreciation_date)
                                                                    {{ $asset->next_depreciation_date->format('M j, Y') }}
                                                                @else
                                                                    <span class="text-muted">Not scheduled</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Current Status:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $asset->status == 'maintenance' ? 'warning' : 'success' }}">
                                                                    {{ $asset->status == 'maintenance' ? 'Maintenance Due' : 'Up to Date' }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-tools mr-2"></i>Maintenance Guidelines</h6>
                                                </div>
                                                <div class="card-body">
                                                    @php
                                                        $categoryType = $asset->category->type ?? 'equipment';
                                                    @endphp
                                                    @switch($categoryType)
                                                        @case('equipment')
                                                            <ul class="mb-0">
                                                                <li>Regular cleaning and lubrication</li>
                                                                <li>Check fluid levels and filters</li>
                                                                <li>Inspect belts and connections</li>
                                                                <li>Professional servicing</li>
                                                            </ul>
                                                            @break
                                                        @case('vehicle')
                                                            <ul class="mb-0">
                                                                <li>Regular oil changes</li>
                                                                <li>Tire inspection</li>
                                                                <li>Brake system checks</li>
                                                                <li>Battery maintenance</li>
                                                            </ul>
                                                            @break
                                                        @case('building')
                                                            <ul class="mb-0">
                                                                <li>Structural inspections</li>
                                                                <li>Roof maintenance</li>
                                                                <li>HVAC servicing</li>
                                                                <li>Pest control</li>
                                                            </ul>
                                                            @break
                                                        @default
                                                            <ul class="mb-0">
                                                                <li>Follow manufacturer guidelines</li>
                                                                <li>Keep maintenance records</li>
                                                                <li>Schedule regular inspections</li>
                                                                <li>Address issues promptly</li>
                                                            </ul>
                                                    @endswitch
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($asset->warranty_expiry_date || $asset->insurance_expiry_date)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-success">
                                                <div class="card-header bg-success">
                                                    <h6 class="mb-0 text-white"><i class="fas fa-shield-alt mr-2"></i>Warranty & Insurance</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        @if($asset->warranty_expiry_date)
                                                        <div class="col-md-6">
                                                            <strong>Warranty Status:</strong>
                                                            <br>
                                                            Expires: {{ $asset->warranty_expiry_date->format('M j, Y') }}
                                                            @if($asset->warranty_expiry_date->isPast())
                                                                <span class="badge badge-danger ml-2">Expired</span>
                                                            @else
                                                                <span class="badge badge-success ml-2">Active</span>
                                                            @endif
                                                        </div>
                                                        @endif
                                                        @if($asset->insurance_expiry_date)
                                                        <div class="col-md-6">
                                                            <strong>Insurance Status:</strong>
                                                            <br>
                                                            Expires: {{ $asset->insurance_expiry_date->format('M j, Y') }}
                                                            @if($asset->insurance_policy_number)
                                                                <br><small class="text-muted">Policy: {{ $asset->insurance_policy_number }}</small>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                                    
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary">
                                            <h6 class="mb-0 text-white"><i class="fas fa-calculator mr-2"></i>Depreciation Calculation</h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $method = $asset->depreciation_method ?? 'straight_line';
                                                $usefulLife = $asset->useful_life_years ?? 15;
                                                $purchaseCost = $asset->purchase_cost ?? 0;
                                                $salvageValue = $asset->salvage_value ?? 0;
                                                $totalDepreciable = $purchaseCost - $salvageValue;
                                                $annualDepreciation = $usefulLife > 0 ? $totalDepreciable / $usefulLife : 0;
                                                $monthlyDepreciation = $annualDepreciation / 12;
                                                $accumulatedDepreciation = $purchaseCost - ($asset->current_value ?? $purchaseCost);
                                            @endphp
                                            
                                            <div class="row text-center mb-4">
                                                <div class="col-md-3">
                                                    <h4 class="text-primary">KSH {{ number_format($annualDepreciation, 0) }}</h4>
                                                    <small>Annual Depreciation</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-info">KSH {{ number_format($monthlyDepreciation, 0) }}</h4>
                                                    <small>Monthly Depreciation</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-warning">KSH {{ number_format($accumulatedDepreciation, 0) }}</h4>
                                                    <small>Accumulated Depreciation</small>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-success">{{ number_format($remainingLife, 1) }} yrs</h4>
                                                    <small>Remaining Life</small>
                                                </div>
                                            </div>

                                            <table class="table table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Year</th>
                                                        <th>Beginning Value</th>
                                                        <th>Depreciation</th>
                                                        <th>Ending Value</th>
                                                        <th>Accumulated</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @for($year = 1; $year <= min(10, $usefulLife); $year++)
                                                        @php
                                                            $beginningValue = $purchaseCost - (($year - 1) * $annualDepreciation);
                                                            $endingValue = max($salvageValue, $beginningValue - $annualDepreciation);
                                                            $yearDepreciation = $beginningValue - $endingValue;
                                                            $cumulativeDepreciation = ($year - 1) * $annualDepreciation + $yearDepreciation;
                                                        @endphp
                                                        <tr class="{{ $year <= $ageInYears ? 'table-warning' : '' }}">
                                                            <td>{{ $year }}</td>
                                                            <td>KSH {{ number_format($beginningValue, 0) }}</td>
                                                            <td>KSH {{ number_format($yearDepreciation, 0) }}</td>
                                                            <td>KSH {{ number_format($endingValue, 0) }}</td>
                                                            <td>KSH {{ number_format($cumulativeDepreciation, 0) }}</td>
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($asset->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Asset Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes & Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $asset->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary mr-2">
                        <i class="fas fa-edit mr-2"></i> Edit Asset
                    </a>
                    <button class="btn btn-warning mr-2" onclick="recordMaintenance()">
                        <i class="fas fa-wrench mr-2"></i> Record Maintenance
                    </button>
                    <button class="btn btn-info mr-2" onclick="updateValue()">
                        <i class="fas fa-calculator mr-2"></i> Update Value
                    </button>
                    <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this asset? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Asset
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Asset Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-box mr-1"></i>
                        Asset Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #{{ $asset->status == 'active' ? '28a745' : ($asset->status == 'maintenance' ? 'ffc107' : '6c757d') }};">
                            @switch($asset->category->type ?? 'equipment')
                                @case('equipment')
                                    <i class="fas fa-cogs fa-4x text-success"></i>
                                    @break
                                @case('vehicle')
                                    <i class="fas fa-truck fa-4x text-primary"></i>
                                    @break
                                @case('building')
                                    <i class="fas fa-building fa-4x text-info"></i>
                                    @break
                                @case('livestock')
                                    <i class="fas fa-paw fa-4x text-warning"></i>
                                    @break
                                @default
                                    <i class="fas fa-box fa-4x text-secondary"></i>
                            @endswitch
                        </div>
                    </div>
                    
                    <h4>{{ $asset->name }}</h4>
                    <p class="text-muted">{{ $asset->category->name ?? 'Uncategorized' }}</p>
                    <p>
                        <span class="badge badge-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($asset->status) }}
                        </span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ number_format($ageInYears, 1) }}</h5>
                                <span class="description-text">YEARS OLD</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $asset->asset_code ?? 'N/A' }}</h5>
                                <span class="description-text">ASSET CODE</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Asset
                    </a>
                </div>
            </div>

            <!-- Asset Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Asset Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Cost:</span>
                        <span class="font-weight-bold">KSH {{ number_format($asset->purchase_cost ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Current Value:</span>
                        <span>KSH {{ number_format($asset->current_value ?? $asset->purchase_cost ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Age:</span>
                        <span>{{ number_format($ageInYears, 1) }} years</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Remaining Life:</span>
                        <span class="text-success">{{ number_format($remainingLife, 1) }} years</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Location:</span>
                        <span>{{ $asset->location ?? 'Not set' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($asset->status) }}
                            </span>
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
                        <button class="btn btn-warning btn-block" onclick="recordMaintenance()">
                            <i class="fas fa-wrench mr-2"></i> Record Maintenance
                        </button>
                        <button class="btn btn-info btn-block" onclick="updateValue()">
                            <i class="fas fa-calculator mr-2"></i> Update Value
                        </button>
                        <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Asset
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="generateReport()">
                            <i class="fas fa-file-pdf mr-2"></i> Generate Report
                        </button>
                    </div>
                </div>
            </div>

            <!-- Asset Guidelines -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Asset Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong class="text-info">Category:</strong>
                        <br>
                        @if($asset->category)
                            <i class="fas fa-{{ $asset->category->type == 'equipment' ? 'cogs' : ($asset->category->type == 'vehicle' ? 'truck' : ($asset->category->type == 'building' ? 'building' : 'paw')) }} mr-2"></i>{{ $asset->category->name }}
                        @else
                            <span class="text-muted">Not categorized</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <strong class="text-primary">Useful Life:</strong>
                        <br>
                        <i class="fas fa-clock mr-2 text-success"></i>{{ $asset->useful_life_years ?? 15 }} years
                    </div>

                    <div>
                        <strong class="text-success">Depreciation Method:</strong>
                        <br>
                        <i class="fas fa-chart-line mr-2 text-warning"></i>{{ ucwords(str_replace('_', ' ', $asset->depreciation_method ?? 'straight_line')) }}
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

// Functions for quick actions
function recordMaintenance() {
    alert('Record Maintenance feature - Asset ID: {{ $asset->id }}');
}

function updateValue() {
    const newValue = prompt('Enter new current value for {{ $asset->name }}:', '{{ $asset->current_value ?? $asset->purchase_cost ?? 0 }}');
    if (newValue !== null && !isNaN(newValue)) {
        alert('Update Value feature - New value: KSH ' + number_format(newValue));
    }
}

function generateReport() {
    window.open('/assets/{{ $asset->id }}/report', '_blank');
}

function number_format(number) {
    return parseFloat(number).toLocaleString('en-US');
}
</script>
@stop
