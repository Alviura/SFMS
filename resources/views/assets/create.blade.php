@extends('layouts.dashboard')

@section('title', 'Add New Asset')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-plus mr-2"></i>Add New Asset <small class="text-muted">({{ date('Y') }})</small></h1>
            <p class="text-muted mb-0">Register a new farm asset to your inventory management system</p>
        </div>
        <div>
            <button type="button" class="btn btn-info mr-2" onclick="showAssetGuide()">
                <i class="fas fa-question-circle mr-2"></i>Asset Guide
            </button>
            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Assets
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
                    <i class="fas fa-box"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">{{ $totalAssets ?? 127 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        All categories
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
                    <span class="info-box-number">{{ $activeAssets ?? 95 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        In operation
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KSh {{ $totalValue ?? '15.2M' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Current worth
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-wrench"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Maintenance Due</span>
                    <span class="info-box-number">{{ $maintenanceDue ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 30%"></div>
                    </div>
                    <span class="progress-description">
                        This month
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <!-- Quick Templates -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card elevation-2">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <h6 class="mb-1"><i class="fas fa-magic mr-2 text-primary"></i>Quick Asset Templates</h6>
                            <small class="text-muted">Choose a template to speed up asset creation</small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="loadTemplate('tractor')">
                                    <i class="fas fa-tractor mr-1"></i>Tractor
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="loadTemplate('building')">
                                    <i class="fas fa-building mr-1"></i>Building
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="loadTemplate('vehicle')">
                                    <i class="fas fa-truck mr-1"></i>Vehicle
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="loadTemplate('livestock')">
                                    <i class="fas fa-paw mr-1"></i>Livestock
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data" id="assetForm">
                        @csrf
                        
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
                                                               id="name" name="name" value="{{ old('name') }}" required
                                                               placeholder="e.g., John Deere Tractor 5055E">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-barcode mr-2 text-info"></i>Asset Tag</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('asset_tag') is-invalid @enderror" 
                                                               id="asset_tag" name="asset_tag" value="{{ old('asset_tag') }}"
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
                                                                        data-type="{{ $category->type }}"
                                                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                                        </select>
                                                        @error('status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="status-help" class="form-text">Active assets are ready for use</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                    <td>
                                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                                  id="description" name="description" rows="3" 
                                                                  placeholder="Detailed description, specifications, or notes about the asset">{{ old('description') }}</textarea>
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
                                                               id="purchase_price" name="purchase_price" value="{{ old('purchase_price') }}" required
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
                                                               id="current_value" name="current_value" value="{{ old('current_value') }}"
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
                                                               id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}" required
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
                                                               id="useful_life" name="useful_life" value="{{ old('useful_life') }}"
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
                                                            <option value="straight_line" {{ old('depreciation_method', 'straight_line') == 'straight_line' ? 'selected' : '' }}>Straight Line</option>
                                                            <option value="declining_balance" {{ old('depreciation_method') == 'declining_balance' ? 'selected' : '' }}>Declining Balance</option>
                                                            <option value="units_of_production" {{ old('depreciation_method') == 'units_of_production' ? 'selected' : '' }}>Units of Production</option>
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
                                                               id="supplier" name="supplier" value="{{ old('supplier') }}"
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
                                                               id="serial_number" name="serial_number" value="{{ old('serial_number') }}"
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
                                                               id="model" name="model" value="{{ old('model') }}"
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
                                                               id="manufacturer" name="manufacturer" value="{{ old('manufacturer') }}"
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
                                                               id="location" name="location" value="{{ old('location') }}"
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
                                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                                       id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                                @error('image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Upload a photo of the asset (max 5MB, jpg/png)</div>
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
                            <a href="{{ route('assets.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" form="assetForm" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Create Asset
                            </button>
                            <button type="button" class="btn btn-success" onclick="saveAndAddAnother()">
                                <i class="fas fa-plus mr-2"></i>Save & Add Another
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
                                <h5 class="description-header text-success" id="summary-purchase-price">KSh 0</h5>
                                <span class="description-text">PURCHASE PRICE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info" id="summary-current-value">KSh 0</h5>
                                <span class="description-text">CURRENT VALUE</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row text-center mt-3">
                        <div class="col-12">
                            <div class="description-block">
                                <h5 class="description-header text-warning" id="summary-depreciation">KSh 0</h5>
                                <span class="description-text">TOTAL DEPRECIATION</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <small>
                            <strong>Age:</strong> <span id="asset-age">Not calculated</span><br>
                            <strong>Remaining Life:</strong> <span id="remaining-life">Not calculated</span>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Category Information -->
            <div class="card card-info card-outline elevation-3" id="category-info" style="display: none;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tag mr-1"></i>
                        Category Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="category-details"></div>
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

            <!-- Quick Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Quick Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Asset Tags:</span>
                        <span class="font-weight-bold">Keep unique</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Regular Maintenance:</span>
                        <span>Prevents breakdowns</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Depreciation:</span>
                        <span>Consider tax benefits</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Photos:</span>
                        <span>Aid identification</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

<!-- Asset Guide Modal -->
<div class="modal fade" id="assetGuideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asset Creation Guide</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Required Information</h6>
                        <ul class="small">
                            <li><strong>Asset Name:</strong> Descriptive and unique</li>
                            <li><strong>Category:</strong> Helps with organization</li>
                            <li><strong>Purchase Price:</strong> Original cost</li>
                            <li><strong>Purchase Date:</strong> When acquired</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Practices</h6>
                        <ul class="small">
                            <li>Use consistent naming conventions</li>
                            <li>Include model and serial numbers</li>
                            <li>Set up maintenance schedules early</li>
                            <li>Keep photos and documentation updated</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
// Asset templates
const assetTemplates = {
    tractor: {
        name: 'Farm Tractor',
        category_id: 1, // Assuming equipment category
        useful_life: 15,
        depreciation_method: 'straight_line',
        maintenance_interval: 'monthly',
        condition: 'good'
    },
    building: {
        name: 'Farm Building',
        category_id: 2, // Assuming building category
        useful_life: 25,
        depreciation_method: 'straight_line',
        maintenance_interval: 'annually',
        condition: 'good'
    },
    vehicle: {
        name: 'Farm Vehicle',
        category_id: 3, // Assuming vehicle category
        useful_life: 10,
        depreciation_method: 'declining_balance',
        maintenance_interval: 'quarterly',
        condition: 'good'
    },
    livestock: {
        name: 'Livestock Asset',
        category_id: 4, // Assuming livestock category
        useful_life: 8,
        depreciation_method: 'straight_line',
        maintenance_interval: 'monthly',
        condition: 'excellent'
    }
};

function loadTemplate(templateName) {
    const template = assetTemplates[templateName];
    if (template) {
        Object.keys(template).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                element.value = template[key];
            }
        });
        updateFinancialCalculations();
        updateCategoryFields();
    }
}

function updateCategoryFields() {
    const categorySelect = document.getElementById('category_id');
    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
    const categoryInfo = document.getElementById('category-info');
    const categoryDetails = document.getElementById('category-details');
    
    if (selectedOption.value) {
        const categoryType = selectedOption.getAttribute('data-type');
        categoryInfo.style.display = 'block';
        categoryDetails.innerHTML = `
            <p class="mb-2"><strong>Category:</strong> ${selectedOption.text}</p>
            <p class="mb-0"><strong>Type:</strong> ${categoryType || 'Not specified'}</p>
        `;
    } else {
        categoryInfo.style.display = 'none';
    }
}

function updateStatusInfo() {
    const status = document.getElementById('status').value;
    const helpText = document.getElementById('status-help');
    
    switch(status) {
        case 'active':
            helpText.textContent = 'Active assets are ready for use';
            helpText.className = 'form-text text-success';
            break;
        case 'inactive':
            helpText.textContent = 'Inactive assets are not currently in use';
            helpText.className = 'form-text text-warning';
            break;
        case 'maintenance':
            helpText.textContent = 'Assets under maintenance are temporarily unavailable';
            helpText.className = 'form-text text-info';
            break;
    }
}

function updateFinancialCalculations() {
    const purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
    const currentValue = parseFloat(document.getElementById('current_value').value) || purchasePrice;
    const usefulLife = parseFloat(document.getElementById('useful_life').value) || 1;
    const purchaseDate = document.getElementById('purchase_date').value;
    
    // Update summary displays
    document.getElementById('summary-purchase-price').textContent = 'KSh ' + purchasePrice.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-current-value').textContent = 'KSh ' + currentValue.toLocaleString('en-US', {minimumFractionDigits: 2});
    
    // Calculate depreciation
    const totalDepreciation = purchasePrice - currentValue;
    document.getElementById('summary-depreciation').textContent = 'KSh ' + totalDepreciation.toLocaleString('en-US', {minimumFractionDigits: 2});
    
    // Calculate age and remaining life
    if (purchaseDate) {
        const purchase = new Date(purchaseDate);
        const today = new Date();
        const ageInYears = (today - purchase) / (365.25 * 24 * 60 * 60 * 1000);
        const remainingLife = Math.max(0, usefulLife - ageInYears);
        
        document.getElementById('asset-age').textContent = ageInYears.toFixed(1) + ' years';
        document.getElementById('remaining-life').textContent = remainingLife.toFixed(1) + ' years';
    }
    
    // Auto-set current value if not manually set
    if (!document.getElementById('current_value').value && purchasePrice > 0 && usefulLife > 0 && purchaseDate) {
        const purchase = new Date(purchaseDate);
        const today = new Date();
        const ageInYears = (today - purchase) / (365.25 * 24 * 60 * 60 * 1000);
        const annualDepreciation = purchasePrice / usefulLife;
        const depreciatedValue = Math.max(0, purchasePrice - (annualDepreciation * ageInYears));
        document.getElementById('current_value').value = depreciatedValue.toFixed(2);
        document.getElementById('summary-current-value').textContent = 'KSh ' + depreciatedValue.toLocaleString('en-US', {minimumFractionDigits: 2});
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
    } else {
        alert('Please fill in Purchase Price, Useful Life, and Purchase Date first.');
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
        alert('Please fill in the required fields: ' + errors.join(', '));
    } else {
        alert('Form validation passed! All required fields are filled.');
    }
    
    return isValid;
}

function saveAndAddAnother() {
    if (validateForm()) {
        const form = document.getElementById('assetForm');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'save_and_add_another';
        input.value = '1';
        form.appendChild(input);
        form.submit();
    }
}

function showAssetGuide() {
    $('#assetGuideModal').modal('show');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for form changes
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
    
    // Initialize calculations
    updateFinancialCalculations();
    updateCategoryFields();
    updateStatusInfo();
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
@stop
