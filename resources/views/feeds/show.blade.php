@extends('layouts.dashboard')

@section('title', 'Feed Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>{{ $feed->name }} <small class="text-muted">({{ $feed->type }})</small></h1>
            <p class="text-muted mb-0">Feed inventory management and nutritional analysis information</p>
        </div>
        <div>
            <a href="{{ route('feeds.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Feeds
            </a>
            <a href="{{ route('feeds.edit', $feed) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Feed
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

    <!-- Feed Inventory Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Stock</span>
                    <span class="info-box-number">{{ number_format($feed->current_quantity, 1) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($feed->current_quantity / (($feed->current_quantity + 100) ?: 1)) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $feed->unit }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php
                    $stockStatus = 'success';
                    $statusText = 'Good';
                    if ($feed->current_quantity <= ($feed->minimum_quantity ?? 0)) {
                        $stockStatus = 'danger';
                        $statusText = 'Low';
                    } elseif ($feed->current_quantity <= (($feed->minimum_quantity ?? 0) * 1.5)) {
                        $stockStatus = 'warning';
                        $statusText = 'Medium';
                    }
                @endphp
                <span class="info-box-icon bg-{{ $stockStatus }} elevation-1">
                    <i class="fas fa-{{ $stockStatus == 'danger' ? 'exclamation-triangle' : ($stockStatus == 'warning' ? 'exclamation' : 'check-circle') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Stock Level</span>
                    <span class="info-box-number">{{ $statusText }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $stockStatus }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Min: {{ number_format($feed->minimum_quantity ?? 0) }} {{ $feed->unit }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">Kes {{ number_format($feed->total_value ?? ($feed->current_quantity * $feed->cost_per_unit), 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        @Kes {{ number_format($feed->cost_per_unit, 2) }}/{{ $feed->unit }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php
                    $expiryStatus = 'info';
                    $expiryText = 'N/A';
                    if ($feed->expiry_date) {
                        $daysToExpiry = $feed->expiry_date->diffInDays(now());
                        if ($feed->expiry_date->isPast()) {
                            $expiryStatus = 'danger';
                            $expiryText = 'Expired';
                        } elseif ($daysToExpiry <= 30) {
                            $expiryStatus = 'warning';
                            $expiryText = $daysToExpiry . ' days';
                        } else {
                            $expiryStatus = 'success';
                            $expiryText = $feed->expiry_date->format('M d');
                        }
                    }
                @endphp
                <span class="info-box-icon bg-{{ $expiryStatus }} elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Expiry Status</span>
                    <span class="info-box-number">{{ $expiryText }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $expiryStatus }}" style="width: {{ $expiryStatus == 'info' ? '30' : '100' }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $feed->expiry_date ? ($feed->expiry_date->isPast() ? 'Past due' : 'Until expiry') : 'No expiry date' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feed Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="feedTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="nutrition-tab" data-toggle="tab" href="#nutrition" role="tab" aria-controls="nutrition" aria-selected="false">
                                <i class="fas fa-flask mr-1"></i> Nutritional Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="inventory-tab" data-toggle="tab" href="#inventory" role="tab" aria-controls="inventory" aria-selected="false">
                                <i class="fas fa-warehouse mr-1"></i> Inventory Details
                            </a>
                        </li>
                        @if($feed->description || $feed->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="feedTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Feed Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-tag mr-2 text-primary"></i>Feed Name</th>
                                                <td><strong class="text-primary">{{ $feed->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-layer-group mr-2 text-info"></i>Feed Type</th>
                                                <td><span class="badge badge-info">{{ ucfirst($feed->type) }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-boxes mr-2 text-success"></i>Current Quantity</th>
                                                <td><strong class="text-success">{{ number_format($feed->current_quantity, 2) }} {{ $feed->unit }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-exclamation-triangle mr-2 text-warning"></i>Minimum Quantity</th>
                                                <td>{{ number_format($feed->minimum_quantity ?? 0, 2) }} {{ $feed->unit }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-primary"></i>Cost Per Unit</th>
                                                <td>Kes {{ number_format($feed->cost_per_unit, 2) }} per {{ $feed->unit }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calculator mr-2 text-success"></i>Total Value</th>
                                                <td><strong class="text-success">Kes {{ number_format($feed->total_value ?? ($feed->current_quantity * $feed->cost_per_unit), 2) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-info"></i>Purchase Date</th>
                                                <td>{{ $feed->purchase_date ? $feed->purchase_date->format('F d, Y') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-times mr-2 text-danger"></i>Expiry Date</th>
                                                <td>
                                                    @if($feed->expiry_date)
                                                        {{ $feed->expiry_date->format('F d, Y') }}
                                                        @if($feed->expiry_date->isPast())
                                                            <span class="badge badge-danger ml-2">Expired</span>
                                                        @elseif($feed->expiry_date->diffInDays(now()) <= 30)
                                                            <span class="badge badge-warning ml-2">Expiring Soon</span>
                                                        @else
                                                            <span class="badge badge-success ml-2">Good</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-secondary"></i>Storage Location</th>
                                                <td>{{ $feed->storage_location ?? 'Not specified' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Nutritional Analysis Tab -->
                        <div class="tab-pane fade" id="nutrition" role="tabpanel" aria-labelledby="nutrition-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-flask mr-2"></i>Nutritional Composition</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 bg-success"></i>Primary Nutrients</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Protein Content</span>
                                                            <span class="float-right"><b>{{ number_format($feed->protein_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-primary" style="width: {{ min($feed->protein_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Fat Content</span>
                                                            <span class="float-right"><b>{{ number_format($feed->fat_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-warning" style="width: {{ min($feed->fat_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Fiber Content</span>
                                                            <span class="float-right"><b>{{ number_format($feed->fiber_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-success" style="width: {{ min($feed->fiber_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Moisture Content</span>
                                                            <span class="float-right"><b>{{ number_format($feed->moisture_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-info" style="width: {{ min($feed->moisture_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-bullseye mr-2 bg-info"></i>Quality Assessment</h6>
                                                </div>
                                                <div class="card-body">
                                                    @php
                                                        $qualityScore = 0;
                                                        $factors = 0;
                                                        
                                                        // Protein assessment
                                                        if ($feed->protein_percentage) {
                                                            $qualityScore += $feed->protein_percentage >= 15 ? 3 : ($feed->protein_percentage >= 10 ? 2 : 1);
                                                            $factors++;
                                                        }
                                                        
                                                        // Fat assessment
                                                        if ($feed->fat_percentage) {
                                                            $qualityScore += $feed->fat_percentage >= 3 ? 3 : ($feed->fat_percentage >= 2 ? 2 : 1);
                                                            $factors++;
                                                        }
                                                        
                                                        // Fiber assessment
                                                        if ($feed->fiber_percentage) {
                                                            $qualityScore += $feed->fiber_percentage >= 20 ? 3 : ($feed->fiber_percentage >= 15 ? 2 : 1);
                                                            $factors++;
                                                        }
                                                        
                                                        // Expiry status
                                                        if (!$feed->expiry_date || !$feed->expiry_date->isPast()) {
                                                            $qualityScore += 3;
                                                        }
                                                        $factors++;
                                                        
                                                        $averageScore = $factors > 0 ? $qualityScore / $factors : 0;
                                                    @endphp
                                                    
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Overall Quality:</th>
                                                            <td>
                                                                @if($averageScore >= 2.5)
                                                                    <span class="badge badge-success">High Quality</span>
                                                                @elseif($averageScore >= 2.0)
                                                                    <span class="badge badge-info">Good Quality</span>
                                                                @elseif($averageScore >= 1.5)
                                                                    <span class="badge badge-warning">Fair Quality</span>
                                                                @else
                                                                    <span class="badge badge-danger">Poor Quality</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Freshness:</th>
                                                            <td>
                                                                @if(!$feed->expiry_date)
                                                                    <span class="badge badge-secondary">N/A</span>
                                                                @elseif($feed->expiry_date->isPast())
                                                                    <span class="badge badge-danger">Expired</span>
                                                                @elseif($feed->expiry_date->diffInDays(now()) <= 30)
                                                                    <span class="badge badge-warning">Expiring Soon</span>
                                                                @else
                                                                    <span class="badge badge-success">Fresh</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Feed Type:</th>
                                                            <td><span class="badge badge-primary">{{ ucfirst($feed->type) }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Storage Status:</th>
                                                            <td>
                                                                @if($feed->storage_location)
                                                                    <span class="badge badge-success">Stored</span>
                                                                @else
                                                                    <span class="badge badge-warning">Location Unknown</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    
                                                    @if($feed->nutritional_value && is_array($feed->nutritional_value))
                                                        <div class="mt-3">
                                                            <h6>Additional Nutrients:</h6>
                                                            @foreach($feed->nutritional_value as $nutrient => $value)
                                                                <div class="d-flex justify-content-between">
                                                                    <span>{{ ucfirst(str_replace('_', ' ', $nutrient)) }}:</span>
                                                                    <strong>{{ $value }}</strong>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Inventory Details Tab -->
                        <div class="tab-pane fade" id="inventory" role="tabpanel" aria-labelledby="inventory-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-warehouse mr-2"></i>Inventory Management</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-boxes mr-2 bg-primary"></i>Stock Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Current Stock:</th>
                                                            <td><strong class="text-primary">{{ number_format($feed->current_quantity, 2) }} {{ $feed->unit }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Minimum Level:</th>
                                                            <td>{{ number_format($feed->minimum_quantity ?? 0, 2) }} {{ $feed->unit }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Stock Status:</th>
                                                            <td>
                                                                @if($feed->current_quantity <= ($feed->minimum_quantity ?? 0))
                                                                    <span class="badge badge-danger">Critical Low</span>
                                                                @elseif($feed->current_quantity <= (($feed->minimum_quantity ?? 0) * 1.5))
                                                                    <span class="badge badge-warning">Low Stock</span>
                                                                @else
                                                                    <span class="badge badge-success">Good Stock</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Unit of Measure:</th>
                                                            <td><span class="badge badge-info">{{ $feed->unit }}</span></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-dollar-sign mr-2 bg-success"></i>Financial Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Cost Per Unit:</th>
                                                            <td><strong>Kes {{ number_format($feed->cost_per_unit, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Investment:</th>
                                                            <td><strong class="text-success">Kes {{ number_format($feed->total_value ?? ($feed->current_quantity * $feed->cost_per_unit), 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Value per {{ $feed->unit }}:</th>
                                                            <td>Kes {{ number_format($feed->cost_per_unit, 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Purchase Date:</th>
                                                            <td>{{ $feed->purchase_date ? $feed->purchase_date->format('M d, Y') : 'Not specified' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-truck mr-2"></i>Supplier Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <table class="table table-sm mb-0">
                                                                <tr>
                                                                    <th>Supplier:</th>
                                                                    <td>{{ $feed->supplier ?? 'Not specified' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Contact:</th>
                                                                    <td>{{ $feed->supplier_contact ?? 'Not available' }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <table class="table table-sm mb-0">
                                                                <tr>
                                                                    <th>Storage Location:</th>
                                                                    <td>{{ $feed->storage_location ?? 'Not specified' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Expiry Date:</th>
                                                                    <td>{{ $feed->expiry_date ? $feed->expiry_date->format('M d, Y') : 'Not set' }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($feed->description || $feed->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Information</h5>
                                    
                                    @if($feed->description)
                                    <div class="card border-info mb-3">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2 bg-info"></i>Feed Description</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $feed->description }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($feed->notes)
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-sticky-note mr-2"></i>Feed Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $feed->notes }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('feeds.destroy', $feed) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this feed? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Feed
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Feed Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Feed Summary
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Feed Name:</th>
                                <td><span class="badge badge-primary">{{ $feed->name }}</span></td>
                            </tr>
                            <tr>
                                <th>Type:</th>
                                <td><span class="badge badge-info">{{ ucfirst($feed->type) }}</span></td>
                            </tr>
                            <tr>
                                <th>Current Stock:</th>
                                <td><strong class="text-success">{{ number_format($feed->current_quantity, 2) }} {{ $feed->unit }}</strong></td>
                            </tr>
                            <tr>
                                <th>Min. Required:</th>
                                <td>{{ number_format($feed->minimum_quantity ?? 0, 2) }} {{ $feed->unit }}</td>
                            </tr>
                            <tr>
                                <th>Cost Per Unit:</th>
                                <td>Kes {{ number_format($feed->cost_per_unit, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Stock Status -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Stock Analysis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ number_format($feed->current_quantity, 1) }}</h5>
                                <span class="description-text">{{ strtoupper($feed->unit) }} AVAILABLE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-success">Kes {{ number_format($feed->total_value ?? ($feed->current_quantity * $feed->cost_per_unit), 0) }}</h5>
                                <span class="description-text">TOTAL VALUE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $feed->current_quantity <= ($feed->minimum_quantity ?? 0) ? 'danger' : ($feed->current_quantity <= (($feed->minimum_quantity ?? 0) * 1.5) ? 'warning' : 'success') }}">
                                    <i class="fas fa-{{ $feed->current_quantity <= ($feed->minimum_quantity ?? 0) ? 'exclamation-triangle' : ($feed->current_quantity <= (($feed->minimum_quantity ?? 0) * 1.5) ? 'exclamation' : 'check') }}"></i>
                                </h5>
                                <span class="description-text">STOCK STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($feed->expiry_date)
                                    <h5 class="description-header text-{{ $feed->expiry_date->isPast() ? 'danger' : ($feed->expiry_date->diffInDays(now()) <= 30 ? 'warning' : 'success') }}">
                                        {{ $feed->expiry_date->isPast() ? 'EXP' : $feed->expiry_date->diffInDays(now()) }}
                                    </h5>
                                    <span class="description-text">{{ $feed->expiry_date->isPast() ? 'EXPIRED' : 'DAYS LEFT' }}</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO EXPIRY</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('feeds.edit', $feed) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Feed Details
                        </a>
                        <a href="{{ route('feeding-records.create') }}?feed_id={{ $feed->id }}" class="btn btn-success btn-block">
                            <i class="fas fa-utensils mr-2"></i> Record Feeding
                        </a>
                        <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#updateStockModal">
                            <i class="fas fa-plus-circle mr-2"></i> Update Stock
                        </button>
                        <a href="{{ route('feeds.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-list mr-2"></i> View All Feeds
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Update Stock Modal -->
    <div class="modal fade" id="updateStockModal" tabindex="-1" role="dialog" aria-labelledby="updateStockModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('feeds.update', $feed) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateStockModalLabel">Update Stock Quantity</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="current_quantity">New Stock Quantity</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" class="form-control" id="current_quantity" name="current_quantity" value="{{ $feed->current_quantity }}" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">{{ $feed->unit }}</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Current stock: {{ number_format($feed->current_quantity, 2) }} {{ $feed->unit }}</small>
                        </div>
                        <input type="hidden" name="name" value="{{ $feed->name }}">
                        <input type="hidden" name="type" value="{{ $feed->type }}">
                        <input type="hidden" name="cost_per_unit" value="{{ $feed->cost_per_unit }}">
                        <input type="hidden" name="unit" value="{{ $feed->unit }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
