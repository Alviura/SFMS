@extends('layouts.dashboard')

@section('title', 'Edit Asset')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Asset <small class="text-muted">({{ $asset->name }})</small></h1>
            <p class="text-muted mb-0">Update asset information and management details</p>
        </div>
        <div>
            <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Asset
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
    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
                    <span class="info-box-text">Current Status</span>
                    <span class="info-box-number">{{ ucfirst($asset->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Asset state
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
                    <span class="info-box-number">KSH {{ number_format($asset->current_value ?? $asset->purchase_cost ?? 0, 0) }}</span>
                    <div class="progress">
                        @php
                            $depreciationPercent = ($asset->purchase_cost ?? 0) > 0 ? (($asset->current_value ?? $asset->purchase_cost ?? 0) / $asset->purchase_cost) * 100 : 100;
                        @endphp
                        <div class="progress-bar bg-info" style="width: {{ $depreciationPercent }}%"></div>
                    </div>
                    <span class="progress-description">
                        Book value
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
                    <span class="info-box-text">Purchase Cost</span>
                    <span class="info-box-number">KSH {{ number_format($asset->purchase_cost ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Original cost
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Asset Form with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="assetTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-info-tab" data-toggle="tab" href="#basic-info" role="tab" aria-controls="basic-info" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Basic Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-dollar-sign mr-1"></i> Financial Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="physical-tab" data-toggle="tab" href="#physical" role="tab" aria-controls="physical" aria-selected="false">
                                <i class="fas fa-cog mr-1"></i> Physical & Maintenance
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data" id="assetForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="tab-content" id="assetTabsContent">
                            <!-- Basic Information Tab -->
                            <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-info-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Asset Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-tag mr-2 text-primary"></i>Asset Name</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" name="name" value="{{ old('name', $asset->name) }}" required
                                                               placeholder="e.g., John Deere Tractor 5055E">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-barcode mr-2 text-info"></i>Asset Code</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('asset_tag') is-invalid @enderror" 
                                                               id="asset_tag" name="asset_tag" value="{{ old('asset_tag', $asset->asset_code) }}"
                                                               placeholder="e.g., AST-001">
                                                        @error('asset_tag')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div class="form-text">Unique identifier for tracking</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-layer-group mr-2 text-success"></i>Category</th>
                                                    <td>
                                                        <select class="form-control @error('category_id') is-invalid @enderror" 
                                                                id="category_id" name="category_id" required onchange="updateCategoryFields()">
                                                            <option value="">Select Category</option>
                                                            @foreach($categories ?? [] as $category)
                                                                <option value="{{ $category->id }}" 
                                                                        data-type="{{ $category->type ?? 'equipment' }}"
                                                                        {{ old('category_id', $asset->category_id) == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('category_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-toggle-on mr-2 text-warning"></i>Status</th>
                                                    <td>
                                                        <select class="form-control @error('status') is-invalid @enderror" 
                                                                id="status" name="status" onchange="updateStatusInfo()">
                                                            <option value="active" {{ old('status', $asset->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="inactive" {{ old('status', $asset->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                            <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                                            <option value="disposed" {{ old('status', $asset->status) == 'disposed' ? 'selected' : '' }}>Disposed</option>
                                                        </select>
                                                        @error('status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="status-help" class="form-text">Current asset status</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                    <td>
                                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                                  id="description" name="description" rows="3" 
                                                                  placeholder="Detailed description, specifications, or notes about the asset">{{ old('description', $asset->description) }}</textarea>
                                                        @error('description')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Financial Details Tab -->
                            <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-dollar-sign mr-2"></i>Financial Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-dollar-sign mr-2 text-primary"></i>Purchase Price (KSh)</th>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control @error('purchase_price') is-invalid @enderror" 
                                                               id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $asset->purchase_cost) }}" required
                                                               placeholder="0.00" onchange="updateFinancialCalculations()">
                                                        @error('purchase_price')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-chart-line mr-2 text-info"></i>Current Value (KSh)</th>
                                                    <td>
                                                        <input type="number" step="0.01" class="form-control @error('current_value') is-invalid @enderror" 
                                                               id="current_value" name="current_value" value="{{ old('current_value', $asset->current_value) }}"
                                                               placeholder="0.00" onchange="updateFinancialCalculations()">
                                                        @error('current_value')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div class="form-text">Leave empty to use purchase price</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-check mr-2 text-success"></i>Purchase Date</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                                               id="purchase_date" name="purchase_date" value="{{ old('purchase_date', $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '') }}" required
                                                               onchange="updateFinancialCalculations()">
                                                        @error('purchase_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-clock mr-2 text-warning"></i>Useful Life (Years)</th>
                                                    <td>
                                                        <input type="number" class="form-control @error('useful_life') is-invalid @enderror" 
                                                               id="useful_life" name="useful_life" value="{{ old('useful_life', $asset->useful_life_years) }}"
                                                               placeholder="10" onchange="updateFinancialCalculations()">
                                                        @error('useful_life')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div class="form-text">Expected lifespan for depreciation</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-chart-area mr-2 text-danger"></i>Depreciation Method</th>
                                                    <td>
                                                        <select class="form-control @error('depreciation_method') is-invalid @enderror" 
                                                                id="depreciation_method" name="depreciation_method" onchange="updateFinancialCalculations()">
                                                            <option value="straight_line" {{ old('depreciation_method', $asset->depreciation_method) == 'straight_line' ? 'selected' : '' }}>Straight Line</option>
                                                            <option value="declining_balance" {{ old('depreciation_method', $asset->depreciation_method) == 'declining_balance' ? 'selected' : '' }}>Declining Balance</option>
                                                            <option value="units_of_production" {{ old('depreciation_method', $asset->depreciation_method) == 'units_of_production' ? 'selected' : '' }}>Units of Production</option>
                                                        </select>
                                                        @error('depreciation_method')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-store mr-2 text-muted"></i>Supplier/Vendor</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('supplier') is-invalid @enderror" 
                                                               id="supplier" name="supplier" value="{{ old('supplier', $asset->vendor) }}"
                                                               placeholder="e.g., ABC Farm Equipment Ltd">
                                                        @error('supplier')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Physical & Maintenance Tab -->
                            <div class="tab-pane fade" id="physical" role="tabpanel" aria-labelledby="physical-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-cog mr-2"></i>Physical Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-tools mr-2 text-primary"></i>Condition</th>
                                                    <td>
                                                        <select class="form-control @error('condition') is-invalid @enderror" 
                                                                id="condition" name="condition">
                                                            <option value="excellent" {{ old('condition', 'good') == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                                            <option value="good" {{ old('condition', 'good') == 'good' ? 'selected' : '' }}>Good</option>
                                                            <option value="fair" {{ old('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                                                            <option value="poor" {{ old('condition') == 'poor' ? 'selected' : '' }}>Poor</option>
                                                        </select>
                                                        @error('condition')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-hashtag mr-2 text-info"></i>Serial Number</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('serial_number') is-invalid @enderror" 
                                                               id="serial_number" name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}"
                                                               placeholder="Manufacturer's serial number">
                                                        @error('serial_number')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-car mr-2 text-success"></i>Model</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                                               id="model" name="model" value="{{ old('model', $asset->model) }}"
                                                               placeholder="Model name or number">
                                                        @error('model')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-industry mr-2 text-warning"></i>Manufacturer</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('manufacturer') is-invalid @enderror" 
                                                               id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $asset->manufacturer) }}"
                                                               placeholder="e.g., John Deere, Toyota">
                                                        @error('manufacturer')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-wrench mr-2 text-danger"></i>Maintenance Interval</th>
                                                    <td>
                                                        <select class="form-control @error('maintenance_interval') is-invalid @enderror" 
                                                                id="maintenance_interval" name="maintenance_interval">
                                                            <option value="">Select Interval</option>
                                                            <option value="weekly" {{ old('maintenance_interval') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                            <option value="monthly" {{ old('maintenance_interval') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                            <option value="quarterly" {{ old('maintenance_interval') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                            <option value="annually" {{ old('maintenance_interval') == 'annually' ? 'selected' : '' }}>Annually</option>
                                                        </select>
                                                        @error('maintenance_interval')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-map-marker-alt mr-2 text-muted"></i>Location</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                                               id="location" name="location" value="{{ old('location', $asset->location) }}"
                                                               placeholder="e.g., Main Barn, Field A">
                                                        @error('location')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        <div class="mt-4">
                                            <h6><i class="fas fa-camera mr-2"></i>Asset Image</h6>
                                            <div class="form-group">
                                                @if($asset->image)
                                                    <div class="mb-2">
                                                        <img src="{{ Storage::url($asset->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                        <p class="small text-muted mt-1">Current image</p>
                                                    </div>
                                                @endif
                                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                                       id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                                @error('image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Upload a new photo to replace current image (max 5MB, jpg/png)</div>
                                            </div>
                                            
                                            <div id="image-preview" class="mt-3" style="display: none;">
                                                <img id="preview-img" src="" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-info" onclick="validateForm()">
                            <i class="fas fa-check mr-2"></i>Validate
                        </button>
                        <div class="btn-group">
                            <a href="{{ route('assets.show', $asset) }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" form="assetForm" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Asset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Financial Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Financial Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success" id="summary-purchase-price">KSh {{ number_format($asset->purchase_cost ?? 0, 0) }}</h5>
                                <span class="description-text">PURCHASE PRICE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info" id="summary-current-value">KSh {{ number_format($asset->current_value ?? $asset->purchase_cost ?? 0, 0) }}</h5>
                                <span class="description-text">CURRENT VALUE</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row text-center mt-3">
                        <div class="col-12">
                            <div class="description-block">
                                <h5 class="description-header text-warning" id="summary-depreciation">KSh {{ number_format(($asset->purchase_cost ?? 0) - ($asset->current_value ?? $asset->purchase_cost ?? 0), 0) }}</h5>
                                <span class="description-text">TOTAL DEPRECIATION</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <small>
                            <strong>Age:</strong> <span id="asset-age">{{ number_format($ageInYears, 1) }} years</span><br>
                            <strong>Remaining Life:</strong> <span id="remaining-life">{{ number_format(max(0, ($asset->useful_life_years ?? 15) - $ageInYears), 1) }} years</span>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Category Information -->
            <div class="card card-info card-outline elevation-3" id="category-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tag mr-1"></i>
                        Category Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="category-details">
                        @if($asset->category)
                            <p class="mb-2"><strong>Category:</strong> {{ $asset->category->name }}</p>
                            <p class="mb-0"><strong>Type:</strong> {{ ucfirst($asset->category->type ?? 'Equipment') }}</p>
                        @else
                            <p class="mb-0 text-muted">No category selected</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="autoGenerateTag()">
                            <i class="fas fa-magic mr-2"></i>Auto Generate Tag
                        </button>
                        <button class="btn btn-outline-info btn-sm" onclick="calculateCurrentValue()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Current Value
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="suggestMaintenance()">
                            <i class="fas fa-wrench mr-2"></i>Suggest Maintenance
                        </button>
                    </div>
                </div>
            </div>

            <!-- Current Asset Status -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span class="font-weight-bold">
                            <span class="badge badge-{{ $asset->status == 'active' ? 'success' : ($asset->status == 'maintenance' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($asset->status) }}
                            </span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Location:</span>
                        <span class="font-weight-bold">{{ $asset->location ?? 'Not set' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Asset Code:</span>
                        <span class="font-weight-bold">{{ $asset->asset_code ?? 'Not assigned' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Date:</span>
                        <span class="font-weight-bold">{{ $asset->purchase_date ? $asset->purchase_date->format('M j, Y') : 'Not set' }}</span>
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
// Initialize page
$(document).ready(function() {
    updateFinancialCalculations();
    updateCategoryFields();
    updateStatusInfo();
});

function updateCategoryFields() {
    const categorySelect = document.getElementById('category_id');
    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
    const categoryDetails = document.getElementById('category-details');
    
    if (selectedOption.value) {
        const categoryType = selectedOption.getAttribute('data-type');
        categoryDetails.innerHTML = `
            <p class="mb-2"><strong>Category:</strong> ${selectedOption.text}</p>
            <p class="mb-0"><strong>Type:</strong> ${categoryType || 'Not specified'}</p>
        `;
    } else {
        categoryDetails.innerHTML = '<p class="mb-0 text-muted">No category selected</p>';
    }
}

function updateStatusInfo() {
    const status = document.getElementById('status').value;
    const helpText = document.getElementById('status-help');
    
    switch(status) {
        case 'active':
            helpText.textContent = 'Asset is active and ready for use';
            helpText.className = 'form-text text-success';
            break;
        case 'inactive':
            helpText.textContent = 'Asset is inactive and not currently in use';
            helpText.className = 'form-text text-warning';
            break;
        case 'maintenance':
            helpText.textContent = 'Asset is under maintenance and temporarily unavailable';
            helpText.className = 'form-text text-info';
            break;
        case 'disposed':
            helpText.textContent = 'Asset has been disposed of';
            helpText.className = 'form-text text-danger';
            break;
    }
}

function updateFinancialCalculations() {
    const purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
    const currentValue = parseFloat(document.getElementById('current_value').value) || purchasePrice;
    const usefulLife = parseFloat(document.getElementById('useful_life').value) || 1;
    const purchaseDate = document.getElementById('purchase_date').value;
    
    // Update summary displays
    document.getElementById('summary-purchase-price').textContent = 'KSh ' + purchasePrice.toLocaleString('en-US', {minimumFractionDigits: 0});
    document.getElementById('summary-current-value').textContent = 'KSh ' + currentValue.toLocaleString('en-US', {minimumFractionDigits: 0});
    
    // Calculate depreciation
    const totalDepreciation = purchasePrice - currentValue;
    document.getElementById('summary-depreciation').textContent = 'KSh ' + totalDepreciation.toLocaleString('en-US', {minimumFractionDigits: 0});
    
    // Calculate age and remaining life
    if (purchaseDate) {
        const purchase = new Date(purchaseDate);
        const today = new Date();
        const ageInYears = (today - purchase) / (365.25 * 24 * 60 * 60 * 1000);
        const remainingLife = Math.max(0, usefulLife - ageInYears);
        
        document.getElementById('asset-age').textContent = ageInYears.toFixed(1) + ' years';
        document.getElementById('remaining-life').textContent = remainingLife.toFixed(1) + ' years';
    }
}

function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

function autoGenerateTag() {
    const categorySelect = document.getElementById('category_id');
    const assetName = document.getElementById('name').value;
    
    if (categorySelect.selectedIndex > 0 && assetName) {
        const categoryCode = categorySelect.options[categorySelect.selectedIndex].text.substring(0, 3).toUpperCase();
        const timestamp = Date.now().toString().slice(-4);
        const nameCode = assetName.substring(0, 3).toUpperCase();
        const tag = `${categoryCode}-${nameCode}-${timestamp}`;
        document.getElementById('asset_tag').value = tag;
        
        // Show success message
        if (typeof toastr !== 'undefined') {
            toastr.success('Asset tag generated: ' + tag);
        }
    } else {
        if (typeof toastr !== 'undefined') {
            toastr.warning('Please select a category and enter asset name first');
        } else {
            alert('Please select a category and enter asset name first');
        }
    }
}

function calculateCurrentValue() {
    const purchasePrice = parseFloat(document.getElementById('purchase_price').value);
    const usefulLife = parseFloat(document.getElementById('useful_life').value);
    const purchaseDate = document.getElementById('purchase_date').value;
    
    if (purchasePrice && usefulLife && purchaseDate) {
        const purchase = new Date(purchaseDate);
        const today = new Date();
        const ageInYears = (today - purchase) / (365.25 * 24 * 60 * 60 * 1000);
        const annualDepreciation = purchasePrice / usefulLife;
        const currentValue = Math.max(0, purchasePrice - (annualDepreciation * ageInYears));
        
        document.getElementById('current_value').value = currentValue.toFixed(2);
        updateFinancialCalculations();
        
        if (typeof toastr !== 'undefined') {
            toastr.success('Current value calculated: KSh ' + currentValue.toFixed(2));
        }
    } else {
        if (typeof toastr !== 'undefined') {
            toastr.error('Please fill in Purchase Price, Useful Life, and Purchase Date first.');
        } else {
            alert('Please fill in Purchase Price, Useful Life, and Purchase Date first.');
        }
    }
}

function suggestMaintenance() {
    const categorySelect = document.getElementById('category_id');
    const maintenanceInterval = document.getElementById('maintenance_interval');
    
    if (categorySelect.selectedIndex > 0) {
        const categoryText = categorySelect.options[categorySelect.selectedIndex].text.toLowerCase();
        
        if (categoryText.includes('tractor') || categoryText.includes('equipment')) {
            maintenanceInterval.value = 'monthly';
        } else if (categoryText.includes('vehicle')) {
            maintenanceInterval.value = 'quarterly';
        } else if (categoryText.includes('building')) {
            maintenanceInterval.value = 'annually';
        } else {
            maintenanceInterval.value = 'quarterly';
        }
        
        if (typeof toastr !== 'undefined') {
            toastr.info('Maintenance interval suggested based on asset category');
        }
    }
}

function validateForm() {
    const requiredFields = ['name', 'category_id', 'purchase_price', 'purchase_date'];
    let isValid = true;
    let errors = [];
    
    requiredFields.forEach(field => {
        const element = document.getElementById(field);
        if (!element.value.trim()) {
            isValid = false;
            errors.push(field.replace('_', ' ').toUpperCase());
            element.classList.add('is-invalid');
        } else {
            element.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        if (typeof toastr !== 'undefined') {
            toastr.error('Please fill in the required fields: ' + errors.join(', '));
        } else {
            alert('Please fill in the required fields: ' + errors.join(', '));
        }
    } else {
        if (typeof toastr !== 'undefined') {
            toastr.success('Form validation passed! All required fields are filled.');
        } else {
            alert('Form validation passed! All required fields are filled.');
        }
    }
    
    return isValid;
}

// Event listeners for form changes
document.addEventListener('DOMContentLoaded', function() {
    const formInputs = document.querySelectorAll('#assetForm input, #assetForm select');
    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.id === 'purchase_price' || this.id === 'current_value' || 
                this.id === 'useful_life' || this.id === 'purchase_date') {
                updateFinancialCalculations();
            }
            if (this.id === 'category_id') {
                updateCategoryFields();
            }
            if (this.id === 'status') {
                updateStatusInfo();
            }
        });
    });
});
</script>
@stop
