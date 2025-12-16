@extends('layouts.dashboard')

@section('title', 'Edit Asset Category')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Asset Category <small class="text-muted">({{ date('Y') }})</small></h1>
            <p class="text-muted mb-0">Update category information to organize your farm assets efficiently</p>
        </div>
        <div>
            <button type="button" class="btn btn-info mr-2" onclick="showCategoryGuide()">
                <i class="fas fa-question-circle mr-2"></i>Category Guide
            </button>
            <a href="{{ route('asset-categories.show', $assetCategory) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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

    <!-- Asset Category Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Category</span>
                    <span class="info-box-number">{{ $assetCategory->name ?? 'Updating' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Being updated
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">{{ $assetCategory->assets ? $assetCategory->assets->count() : 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        In this category
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $assetCategory->status == 'active' ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $assetCategory->status == 'active' ? '100' : '0' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current state
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Created</span>
                    <span class="info-box-number">{{ $assetCategory->created_at ? $assetCategory->created_at->format('M Y') : 'Unknown' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Original date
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
                            <h6 class="mb-1"><i class="fas fa-magic mr-2 text-primary"></i>Quick Templates</h6>
                            <small class="text-muted">Choose a template to quickly update category settings</small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="loadTemplate('equipment')">
                                    <i class="fas fa-cogs mr-1"></i>Equipment
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="loadTemplate('vehicle')">
                                    <i class="fas fa-truck mr-1"></i>Vehicle
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="loadTemplate('building')">
                                    <i class="fas fa-building mr-1"></i>Building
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
            <!-- Asset Category Form with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="categoryTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-info-tab" data-toggle="tab" href="#basic-info" role="tab" aria-controls="basic-info" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Basic Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings" role="tab" aria-controls="settings" aria-selected="false">
                                <i class="fas fa-cog mr-1"></i> Category Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="defaults-tab" data-toggle="tab" href="#defaults" role="tab" aria-controls="defaults" aria-selected="false">
                                <i class="fas fa-sliders-h mr-1"></i> Default Values
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('asset-categories.update', $assetCategory) }}" method="POST" id="categoryForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="tab-content" id="categoryTabsContent">
                            <!-- Basic Information Tab -->
                            <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-info-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Category Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-tag mr-2 text-primary"></i>Category Name</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" name="name" value="{{ old('name', $assetCategory->name) }}" required
                                                               placeholder="e.g., Agricultural Equipment">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-layer-group mr-2 text-info"></i>Category Type</th>
                                                    <td>
                                                        <select class="form-control @error('type') is-invalid @enderror" 
                                                                id="type" name="type" required onchange="updateTypeInfo()">
                                                            <option value="">Select Type</option>
                                                            <option value="equipment" {{ old('type', $assetCategory->type) == 'equipment' ? 'selected' : '' }}>Equipment</option>
                                                            <option value="vehicle" {{ old('type', $assetCategory->type) == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                                                            <option value="building" {{ old('type', $assetCategory->type) == 'building' ? 'selected' : '' }}>Building</option>
                                                            <option value="livestock" {{ old('type', $assetCategory->type) == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                                        </select>
                                                        @error('type')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-barcode mr-2 text-success"></i>Category Code</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('code') is-invalid @enderror" 
                                                               id="code" name="code" value="{{ old('code', $assetCategory->code) }}"
                                                               placeholder="e.g., EQ001" maxlength="10">
                                                        @error('code')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div class="form-text">Optional short code for quick identification</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-toggle-on mr-2 text-warning"></i>Status</th>
                                                    <td>
                                                        <select class="form-control @error('status') is-invalid @enderror" 
                                                                id="status" name="status">
                                                            <option value="active" {{ old('status', $assetCategory->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="inactive" {{ old('status', $assetCategory->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        </select>
                                                        @error('status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                    <td>
                                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                                  id="description" name="description" rows="3" 
                                                                  placeholder="Describe what types of assets belong to this category">{{ old('description', $assetCategory->description) }}</textarea>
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

                            <!-- Category Settings Tab -->
                            <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-cog mr-2"></i>Category Settings</h5>
                                        
                                        <div class="card border-info">
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-sliders-h mr-2 text-info"></i>Organization Settings</h6>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-sm mb-0">
                                                    <tr>
                                                        <th>Sort Order:</th>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm @error('sort_order') is-invalid @enderror" 
                                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $assetCategory->sort_order ?? 0) }}"
                                                                   min="0" placeholder="0">
                                                            @error('sort_order')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                            <div class="form-text">Lower numbers appear first in listings</div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Default Values Tab -->
                            <div class="tab-pane fade" id="defaults" role="tabpanel" aria-labelledby="defaults-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-sliders-h mr-2"></i>Default Asset Values</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-success">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-chart-line mr-2 text-success"></i>Depreciation Defaults</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm mb-0">
                                                            <tr>
                                                                <th>Useful Life (Years):</th>
                                                                <td>
                                                                    <input type="number" class="form-control form-control-sm @error('default_useful_life') is-invalid @enderror" 
                                                                           id="default_useful_life" name="default_useful_life" value="{{ old('default_useful_life', $assetCategory->default_useful_life) }}"
                                                                           placeholder="10" min="1" max="100">
                                                                    @error('default_useful_life')
                                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Depreciation Method:</th>
                                                                <td>
                                                                    <select class="form-control form-control-sm @error('default_depreciation_method') is-invalid @enderror" 
                                                                            id="default_depreciation_method" name="default_depreciation_method">
                                                                        <option value="">Select Method</option>
                                                                        <option value="straight_line" {{ old('default_depreciation_method', $assetCategory->default_depreciation_method) == 'straight_line' ? 'selected' : '' }}>Straight Line</option>
                                                                        <option value="declining_balance" {{ old('default_depreciation_method', $assetCategory->default_depreciation_method) == 'declining_balance' ? 'selected' : '' }}>Declining Balance</option>
                                                                        <option value="units_of_production" {{ old('default_depreciation_method', $assetCategory->default_depreciation_method) == 'units_of_production' ? 'selected' : '' }}>Units of Production</option>
                                                                    </select>
                                                                    @error('default_depreciation_method')
                                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                                    @enderror
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card border-warning">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-tools mr-2 text-warning"></i>Maintenance Defaults</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm mb-0">
                                                            <tr>
                                                                <th>Maintenance Interval:</th>
                                                                <td>
                                                                    <select class="form-control form-control-sm @error('default_maintenance_interval') is-invalid @enderror" 
                                                                            id="default_maintenance_interval" name="default_maintenance_interval">
                                                                        <option value="">Select Interval</option>
                                                                        <option value="weekly" {{ old('default_maintenance_interval', $assetCategory->default_maintenance_interval) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                                                        <option value="monthly" {{ old('default_maintenance_interval', $assetCategory->default_maintenance_interval) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                                        <option value="quarterly" {{ old('default_maintenance_interval', $assetCategory->default_maintenance_interval) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                                        <option value="semi_annually" {{ old('default_maintenance_interval', $assetCategory->default_maintenance_interval) == 'semi_annually' ? 'selected' : '' }}>Semi-Annually</option>
                                                                        <option value="annually" {{ old('default_maintenance_interval', $assetCategory->default_maintenance_interval) == 'annually' ? 'selected' : '' }}>Annually</option>
                                                                    </select>
                                                                    @error('default_maintenance_interval')
                                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                                    @enderror
                                                                </td>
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
                    </form>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-info" onclick="previewCategory()">
                            <i class="fas fa-eye mr-2"></i>Preview
                        </button>
                        <div class="btn-group">
                            <a href="{{ route('asset-categories.show', $assetCategory) }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" form="categoryForm" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Category
                            </button>
                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                <i class="fas fa-trash mr-2"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Category Preview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-eye mr-1"></i>
                        Category Preview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div id="preview-icon" class="mr-3">
                            <i class="fas fa-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'cogs' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'truck' : (($assetCategory->type ?? 'equipment') == 'building' ? 'building' : 'paw')) }} text-{{ ($assetCategory->type ?? 'equipment') == 'equipment' ? 'success' : (($assetCategory->type ?? 'equipment') == 'vehicle' ? 'primary' : (($assetCategory->type ?? 'equipment') == 'building' ? 'info' : 'warning')) }} fa-2x"></i>
                        </div>
                        <div>
                            <h6 id="preview-name" class="mb-1">{{ $assetCategory->name ?? 'Category Name' }}</h6>
                            <small id="preview-type" class="text-muted">{{ ucfirst($assetCategory->type ?? 'equipment') }} Category</small>
                        </div>
                    </div>
                    
                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 id="preview-useful-life" class="description-header text-info">{{ $assetCategory->default_useful_life ?? '-' }}</h5>
                                <span class="description-text">USEFUL LIFE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 id="preview-maintenance" class="description-header text-warning">{{ ucfirst(str_replace('_', ' ', $assetCategory->default_maintenance_interval ?? '-')) }}</h5>
                                <span class="description-text">MAINTENANCE</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div id="preview-description" class="text-muted small">
                            {{ $assetCategory->description ?? 'Category description will appear here...' }}
                        </div>
                        <div class="mt-3">
                            <span id="preview-status" class="badge badge-{{ $assetCategory->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($assetCategory->status ?? 'active') }}</span>
                            @if($assetCategory->code)
                                <span id="preview-code" class="badge badge-light text-dark ml-1">{{ $assetCategory->code }}</span>
                            @else
                                <span id="preview-code" class="badge badge-light text-dark ml-1" style="display: none;"></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Type Information -->
            <div class="card card-info card-outline elevation-3" id="type-info-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Type Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="type-details">
                        @switch($assetCategory->type ?? 'equipment')
                            @case('equipment')
                                <p><strong>Equipment Category</strong></p>
                                <ul class="small mb-0">
                                    <li>Includes tractors, implements, tools</li>
                                    <li>Regular maintenance required</li>
                                    <li>Typically 10-20 year useful life</li>
                                </ul>
                                @break
                            @case('vehicle')
                                <p><strong>Vehicle Category</strong></p>
                                <ul class="small mb-0">
                                    <li>Includes trucks, cars, ATVs</li>
                                    <li>Frequent maintenance needed</li>
                                    <li>Typically 5-15 year useful life</li>
                                </ul>
                                @break
                            @case('building')
                                <p><strong>Building Category</strong></p>
                                <ul class="small mb-0">
                                    <li>Includes barns, storage, facilities</li>
                                    <li>Less frequent maintenance</li>
                                    <li>Typically 20-50 year useful life</li>
                                </ul>
                                @break
                            @case('livestock')
                                <p><strong>Livestock Category</strong></p>
                                <ul class="small mb-0">
                                    <li>Includes breeding animals</li>
                                    <li>Regular health maintenance</li>
                                    <li>Varies by animal type</li>
                                </ul>
                                @break
                            @default
                                <p><strong>Category Type</strong></p>
                                <ul class="small mb-0">
                                    <li>Select a type to see details</li>
                                </ul>
                        @endswitch
                    </div>
                </div>
            </div>

            <!-- Current Category Stats -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Category Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Assets:</span>
                        <span class="font-weight-bold">{{ $assetCategory->assets ? $assetCategory->assets->count() : 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Active Assets:</span>
                        <span class="font-weight-bold">{{ $assetCategory->assets ? $assetCategory->assets->where('status', 'active')->count() : 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Created Date:</span>
                        <span>{{ $assetCategory->created_at ? $assetCategory->created_at->format('M j, Y') : 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Last Updated:</span>
                        <span>{{ $assetCategory->updated_at ? $assetCategory->updated_at->format('M j, Y') : 'Unknown' }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Update Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Keep Existing Assets:</span>
                        <span class="font-weight-bold">Unaffected</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Default Changes:</span>
                        <span>Apply to new assets</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status Changes:</span>
                        <span>Immediate effect</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Type Changes:</span>
                        <span>Consider carefully</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

<!-- Category Guide Modal -->
<div class="modal fade" id="categoryGuideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asset Category Update Guide</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Category Types</h6>
                        <ul class="small">
                            <li><strong>Equipment:</strong> Tractors, implements, tools</li>
                            <li><strong>Vehicle:</strong> Trucks, cars, ATVs</li>
                            <li><strong>Building:</strong> Barns, storage, facilities</li>
                            <li><strong>Livestock:</strong> Cattle, poultry, breeding stock</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Update Tips</h6>
                        <ul class="small">
                            <li>Existing assets remain unchanged</li>
                            <li>New defaults apply to future assets</li>
                            <li>Status changes take effect immediately</li>
                            <li>Consider impact on existing assets</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this asset category?</p>
                <p class="text-center text-muted">
                    <strong>{{ $assetCategory->name ?? 'Asset Category' }}</strong>
                </p>
                @if($assetCategory->assets && $assetCategory->assets->count() > 0)
                <div class="alert alert-warning">
                    <strong>Warning:</strong> This category has {{ $assetCategory->assets->count() }} asset(s). 
                    Deleting will affect these assets.
                </div>
                @endif
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('asset-categories.destroy', $assetCategory) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
// Category templates
const categoryTemplates = {
    equipment: {
        name: 'Agricultural Equipment',
        type: 'equipment',
        description: 'Tractors, implements, and farming machinery',
        default_useful_life: 15,
        default_depreciation_method: 'straight_line',
        default_maintenance_interval: 'monthly'
    },
    vehicle: {
        name: 'Farm Vehicles',
        type: 'vehicle',
        description: 'Trucks, ATVs, and transportation equipment',
        default_useful_life: 10,
        default_depreciation_method: 'declining_balance',
        default_maintenance_interval: 'quarterly'
    },
    building: {
        name: 'Farm Buildings',
        type: 'building',
        description: 'Barns, storage facilities, and structures',
        default_useful_life: 25,
        default_depreciation_method: 'straight_line',
        default_maintenance_interval: 'annually'
    },
    livestock: {
        name: 'Livestock Assets',
        type: 'livestock',
        description: 'Breeding animals and livestock investments',
        default_useful_life: 8,
        default_depreciation_method: 'straight_line',
        default_maintenance_interval: 'monthly'
    }
};

function loadTemplate(templateName) {
    const template = categoryTemplates[templateName];
    if (template) {
        // Only update if field is empty or user confirms
        Object.keys(template).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                const currentValue = element.value;
                if (!currentValue || confirm('This will overwrite the current ' + key.replace('_', ' ') + '. Continue?')) {
                    element.value = template[key];
                    if (key === 'type') {
                        updateTypeInfo();
                    }
                }
            }
        });
        updatePreview();
        toastr.success('Template applied successfully!');
    }
}

function updateTypeInfo() {
    const type = document.getElementById('type').value;
    const typeInfoCard = document.getElementById('type-info-card');
    const typeDetails = document.getElementById('type-details');
    
    if (type) {
        let info = '';
        
        switch(type) {
            case 'equipment':
                info = '<p><strong>Equipment Category</strong></p><ul class="small mb-0"><li>Includes tractors, implements, tools</li><li>Regular maintenance required</li><li>Typically 10-20 year useful life</li></ul>';
                break;
            case 'vehicle':
                info = '<p><strong>Vehicle Category</strong></p><ul class="small mb-0"><li>Includes trucks, cars, ATVs</li><li>Frequent maintenance needed</li><li>Typically 5-15 year useful life</li></ul>';
                break;
            case 'building':
                info = '<p><strong>Building Category</strong></p><ul class="small mb-0"><li>Includes barns, storage, facilities</li><li>Less frequent maintenance</li><li>Typically 20-50 year useful life</li></ul>';
                break;
            case 'livestock':
                info = '<p><strong>Livestock Category</strong></p><ul class="small mb-0"><li>Includes breeding animals</li><li>Regular health maintenance</li><li>Varies by animal type</li></ul>';
                break;
        }
        
        typeDetails.innerHTML = info;
    }
    
    updatePreview();
}

function updatePreview() {
    const name = document.getElementById('name').value || '{{ $assetCategory->name ?? "Category Name" }}';
    const type = document.getElementById('type').value || '{{ $assetCategory->type ?? "equipment" }}';
    const description = document.getElementById('description').value || '{{ $assetCategory->description ?? "Category description will appear here..." }}';
    const status = document.getElementById('status').value || '{{ $assetCategory->status ?? "active" }}';
    const code = document.getElementById('code').value || '{{ $assetCategory->code ?? "" }}';
    const usefulLife = document.getElementById('default_useful_life').value || '{{ $assetCategory->default_useful_life ?? "" }}';
    const maintenanceInterval = document.getElementById('default_maintenance_interval').value || '{{ $assetCategory->default_maintenance_interval ?? "" }}';
    
    // Update preview content
    document.getElementById('preview-name').textContent = name;
    document.getElementById('preview-type').textContent = type ? ucfirst(type) + ' Category' : 'Category Type';
    document.getElementById('preview-description').textContent = description;
    
    // Update useful life display
    document.getElementById('preview-useful-life').textContent = usefulLife ? usefulLife + (usefulLife == 1 ? ' Year' : ' Years') : '-';
    
    // Update maintenance display
    document.getElementById('preview-maintenance').textContent = maintenanceInterval ? ucfirst(maintenanceInterval.replace('_', ' ')) : '-';
    
    // Update preview icon
    const previewIcon = document.getElementById('preview-icon');
    let iconClass = 'fas fa-tag text-secondary fa-2x';
    
    if (type) {
        switch(type) {
            case 'equipment':
                iconClass = 'fas fa-cogs text-success fa-2x';
                break;
            case 'vehicle':
                iconClass = 'fas fa-truck text-primary fa-2x';
                break;
            case 'building':
                iconClass = 'fas fa-building text-info fa-2x';
                break;
            case 'livestock':
                iconClass = 'fas fa-paw text-warning fa-2x';
                break;
        }
    }
    
    previewIcon.innerHTML = '<i class="' + iconClass + '"></i>';
    
    // Update status badge
    const statusBadge = document.getElementById('preview-status');
    statusBadge.className = status === 'active' ? 'badge badge-success' : 'badge badge-secondary';
    statusBadge.textContent = ucfirst(status);
    
    // Update code badge
    const codeBadge = document.getElementById('preview-code');
    if (code) {
        codeBadge.textContent = code;
        codeBadge.style.display = 'inline';
    } else {
        codeBadge.style.display = 'none';
    }
}

function ucfirst(str) {
    if (!str) return str;
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function previewCategory() {
    updatePreview();
    toastr.success('Preview updated in the sidebar!');
}

function showCategoryGuide() {
    $('#categoryGuideModal').modal('show');
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for real-time preview
    const formInputs = document.querySelectorAll('#categoryForm input, #categoryForm select, #categoryForm textarea');
    formInputs.forEach(input => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
    });
    
    // Initialize preview
    updatePreview();
    updateTypeInfo();
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
@stop
