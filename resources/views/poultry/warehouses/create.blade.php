@extends('layouts.dashboard')

@section('title', isset($warehouse) ? 'Edit Warehouse' : 'Add Warehouse')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>{{ isset($warehouse) ? 'Edit' : 'Add' }} Warehouse</h1>
            <p class="text-muted mb-0">{{ isset($warehouse) ? 'Update warehouse information' : 'Add new storage facility with complete details' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.warehouses.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Warehouses
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-warehouse"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Warehouses</span>
                    <span class="info-box-number">{{ \App\Models\PoultryWarehouse::count() }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width: 70%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-building"></i> Active facilities</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ \App\Models\PoultryWarehouse::where('status', 'active')->count() }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width: 85%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-power-off"></i> Operational</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-boxes"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Capacity</span>
                    <span class="info-box-number">{{ number_format(\App\Models\PoultryWarehouse::sum('total_capacity') ?? 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width: 60%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-cubes"></i> Storage space</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-chart-pie"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Utilization</span>
                    <span class="info-box-number">75%</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width: 75%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-level-up-alt"></i> Capacity used</span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ isset($warehouse) ? route('poultry.warehouses.update', $warehouse) : route('poultry.warehouses.store') }}" method="POST">
                @csrf
                @if(isset($warehouse)) @method('PUT') @endif
                
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Basic Information</h3>
                        <div class="card-tools"><button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="code"><i class="fas fa-barcode mr-1"></i>Warehouse Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" 
                                           value="{{ old('code', $warehouse->code ?? 'WH-' . date('Ymd') . '-' . rand(10, 99)) }}" required>
                                    @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-tag mr-1"></i>Warehouse Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                                           value="{{ old('name', $warehouse->name ?? '') }}" required>
                                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="farm_id"><i class="fas fa-farm mr-1"></i>Farm <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('farm_id') is-invalid @enderror" id="farm_id" name="farm_id" required>
                                        <option value="">Select Farm</option>
                                        @foreach($farms as $farm)
                                            <option value="{{ $farm->id }}" {{ old('farm_id', $warehouse->farm_id ?? '') == $farm->id ? 'selected' : '' }}>{{ $farm->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('farm_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="warehouse_type"><i class="fas fa-layer-group mr-1"></i>Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('warehouse_type') is-invalid @enderror" id="warehouse_type" name="warehouse_type" required>
                                        <option value="">Select Type</option>
                                        <option value="feed" {{ old('warehouse_type', $warehouse->warehouse_type ?? '') == 'feed' ? 'selected' : '' }}>Feed Storage</option>
                                        <option value="medication" {{ old('warehouse_type', $warehouse->warehouse_type ?? '') == 'medication' ? 'selected' : '' }}>Medication Storage</option>
                                        <option value="equipment" {{ old('warehouse_type', $warehouse->warehouse_type ?? '') == 'equipment' ? 'selected' : '' }}>Equipment Storage</option>
                                        <option value="eggs" {{ old('warehouse_type', $warehouse->warehouse_type ?? '') == 'eggs' ? 'selected' : '' }}>Egg Storage</option>
                                        <option value="general" {{ old('warehouse_type', $warehouse->warehouse_type ?? '') == 'general' ? 'selected' : '' }}>General Storage</option>
                                    </select>
                                    @error('warehouse_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Location</label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" 
                                           value="{{ old('location', $warehouse->location ?? '') }}">
                                    @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-cubes mr-1"></i>Capacity & Details</h3>
                        <div class="card-tools"><button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="total_capacity"><i class="fas fa-box mr-1"></i>Total Capacity (cubic meters) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('total_capacity') is-invalid @enderror" id="total_capacity" name="total_capacity" 
                                           value="{{ old('total_capacity', $warehouse->total_capacity ?? '') }}" step="0.01" required>
                                    @error('total_capacity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    <small class="form-text text-muted">Enter warehouse storage capacity in cubic meters</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="temperature_controlled"><i class="fas fa-thermometer-half mr-1"></i>Temperature Controlled</label>
                                    <select class="form-control @error('temperature_controlled') is-invalid @enderror" id="temperature_controlled" name="temperature_controlled">
                                        <option value="0" {{ old('temperature_controlled', $warehouse->temperature_controlled ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('temperature_controlled', $warehouse->temperature_controlled ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                                    </select>
                                    @error('temperature_controlled')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="manager_name"><i class="fas fa-user-tie mr-1"></i>Manager Name</label>
                                    <input type="text" class="form-control @error('manager_name') is-invalid @enderror" id="manager_name" name="manager_name" 
                                           value="{{ old('manager_name', $warehouse->manager_name ?? '') }}">
                                    @error('manager_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', $warehouse->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $warehouse->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="maintenance" {{ old('status', $warehouse->status ?? '') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                    </select>
                                    @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $warehouse->description ?? '') }}</textarea>
                            @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>{{ isset($warehouse) ? 'Update Warehouse' : 'Add Warehouse' }}
                            </button>
                            <a href="{{ route('poultry.warehouses.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-book mr-1"></i>Management Guidelines</h3></div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3"><i class="fas fa-shield-alt text-white"></i></div>
                        <div><div class="font-weight-bold">Security</div><small class="text-muted">Implement access controls</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3"><i class="fas fa-thermometer text-white"></i></div>
                        <div><div class="font-weight-bold">Climate Control</div><small class="text-muted">Monitor temperature & humidity</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3"><i class="fas fa-broom text-white"></i></div>
                        <div><div class="font-weight-bold">Cleanliness</div><small class="text-muted">Regular cleaning schedule</small></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3"><i class="fas fa-bug text-white"></i></div>
                        <div><div class="font-weight-bold">Pest Control</div><small class="text-muted">Regular pest management</small></div>
                    </div>
                </div>
            </div>

            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i>Best Practices</h3></div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Proper ventilation system</li>
                        <li>Organized storage layout</li>
                        <li>FIFO rotation method</li>
                        <li>Regular inventory audits</li>
                        <li>Maintain documentation</li>
                        <li>Fire safety equipment</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.info-box-number { font-weight: bold; }
.form-control:focus { border-color: #007bff; box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }
.btn-lg { padding: 0.75rem 1.5rem; font-size: 1.1rem; }
.select2-container { width: 100% !important; }
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('.select2').select2({ theme: 'bootstrap4', width: '100%' });
});
</script>
@stop
