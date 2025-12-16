@extends('layouts.dashboard')

@section('title', isset($inventory) ? 'Edit Inventory Item' : 'Add Inventory Item')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-boxes mr-2"></i>{{ isset($inventory) ? 'Edit' : 'Add' }} Inventory Item</h1>
            <p class="text-muted mb-0">{{ isset($inventory) ? 'Update inventory item information' : 'Add new item to inventory with complete tracking details' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.inventory.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Inventory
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
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-cubes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Items</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInventory::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> In catalog
                        </span>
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
                    <span class="info-box-text">In Stock</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInventory::where('current_quantity', '>', 0)->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-warehouse"></i> Available
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Low Stock</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInventory::whereRaw('current_quantity <= reorder_level')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-bell"></i> Need restock
                        </span>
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
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryInventory::sum(\DB::raw('current_quantity * unit_cost')) ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Total inventory
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ isset($inventory) ? route('poultry.inventory.update', $inventory) : route('poultry.inventory.store') }}" 
                  method="POST" id="inventoryForm">
                @csrf
                @if(isset($inventory))
                    @method('PUT')
                @endif
                
                <!-- Item Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Item Information</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="item_code"><i class="fas fa-barcode mr-1"></i>Item Code <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('item_code') is-invalid @enderror" 
                                           id="item_code" 
                                           name="item_code" 
                                           value="{{ old('item_code', $inventory->item_code ?? 'INV-' . date('Ymd') . '-' . rand(100, 999)) }}" 
                                           required 
                                           placeholder="e.g., INV-001">
                                    @error('item_code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="item_name"><i class="fas fa-tag mr-1"></i>Item Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('item_name') is-invalid @enderror" 
                                           id="item_name" 
                                           name="item_name" 
                                           value="{{ old('item_name', $inventory->item_name ?? '') }}" 
                                           required 
                                           placeholder="Item name">
                                    @error('item_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="item_type"><i class="fas fa-layer-group mr-1"></i>Item Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('item_type') is-invalid @enderror" 
                                            id="item_type" 
                                            name="item_type" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="eggs" {{ old('item_type', $inventory->item_type ?? '') == 'eggs' ? 'selected' : '' }}>Eggs</option>
                                        <option value="meat" {{ old('item_type', $inventory->item_type ?? '') == 'meat' ? 'selected' : '' }}>Meat</option>
                                        <option value="processed" {{ old('item_type', $inventory->item_type ?? '') == 'processed' ? 'selected' : '' }}>Processed Products</option>
                                        <option value="packaging" {{ old('item_type', $inventory->item_type ?? '') == 'packaging' ? 'selected' : '' }}>Packaging Materials</option>
                                        <option value="medication" {{ old('item_type', $inventory->item_type ?? '') == 'medication' ? 'selected' : '' }}>Medication</option>
                                        <option value="equipment" {{ old('item_type', $inventory->item_type ?? '') == 'equipment' ? 'selected' : '' }}>Equipment</option>
                                        <option value="other" {{ old('item_type', $inventory->item_type ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('item_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="warehouse_id"><i class="fas fa-warehouse mr-1"></i>Warehouse <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('warehouse_id') is-invalid @enderror" 
                                            id="warehouse_id" 
                                            name="warehouse_id" 
                                            required>
                                        <option value="">Select Warehouse</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}"
                                                    {{ old('warehouse_id', $inventory->warehouse_id ?? '') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->warehouse_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_of_measure"><i class="fas fa-balance-scale mr-1"></i>Unit of Measure <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('unit_of_measure') is-invalid @enderror" 
                                           id="unit_of_measure" 
                                           name="unit_of_measure" 
                                           value="{{ old('unit_of_measure', $inventory->unit_of_measure ?? '') }}" 
                                           required 
                                           placeholder="e.g., kg, pieces, trays">
                                    @error('unit_of_measure')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock & Pricing -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-coins mr-1"></i>Stock & Pricing</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity"><i class="fas fa-cubes mr-1"></i>Opening Quantity <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('quantity') is-invalid @enderror" 
                                           id="quantity" 
                                           name="quantity" 
                                           value="{{ old('quantity', $inventory->quantity ?? 0) }}" 
                                           step="0.01" 
                                           min="0" 
                                           required>
                                    @error('quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_cost"><i class="fas fa-dollar-sign mr-1"></i>Unit Cost (KES) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('unit_cost') is-invalid @enderror" 
                                           id="unit_cost" 
                                           name="unit_cost" 
                                           value="{{ old('unit_cost', $inventory->unit_cost ?? '') }}" 
                                           step="0.01" 
                                           min="0" 
                                           required>
                                    @error('unit_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="total-value-info"></small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="reorder_level"><i class="fas fa-bell mr-1"></i>Reorder Level</label>
                                    <input type="number" 
                                           class="form-control @error('reorder_level') is-invalid @enderror" 
                                           id="reorder_level" 
                                           name="reorder_level" 
                                           value="{{ old('reorder_level', $inventory->reorder_level ?? '') }}" 
                                           step="0.01" 
                                           min="0">
                                    @error('reorder_level')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i>Additional Details</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier"><i class="fas fa-truck mr-1"></i>Supplier</label>
                                    <input type="text" 
                                           class="form-control @error('supplier') is-invalid @enderror" 
                                           id="supplier" 
                                           name="supplier" 
                                           value="{{ old('supplier', $inventory->supplier ?? '') }}">
                                    @error('supplier')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expiry_date"><i class="fas fa-calendar-times mr-1"></i>Expiry Date</label>
                                    <input type="date" 
                                           class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" 
                                           name="expiry_date" 
                                           value="{{ old('expiry_date', isset($inventory) && $inventory->expiry_date ? $inventory->expiry_date->format('Y-m-d') : '') }}">
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description', $inventory->description ?? '') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>{{ isset($inventory) ? 'Update Item' : 'Add Item' }}
                            </button>
                            <a href="{{ route('poultry.inventory.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <!-- Inventory Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-book mr-1"></i>Management Guidelines</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                            <i class="fas fa-check text-white"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold">Regular Counts</div>
                            <small class="text-muted">Conduct regular stock counts</small>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                            <i class="fas fa-rotate text-white"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold">FIFO Method</div>
                            <small class="text-muted">First In, First Out for perishables</small>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                            <i class="fas fa-bell text-white"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold">Reorder Alerts</div>
                            <small class="text-muted">Set appropriate reorder levels</small>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                            <i class="fas fa-calendar-times text-white"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold">Expiry Tracking</div>
                            <small class="text-muted">Monitor and rotate expiring items</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Practices -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i>Best Practices</h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Label all items clearly</li>
                        <li>Organize by category</li>
                        <li>Maintain clean storage areas</li>
                        <li>Track all movements</li>
                        <li>Regular quality checks</li>
                        <li>Secure valuable items</li>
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
.select2-container--bootstrap4 .select2-results__option { padding: 6px 12px; }
.select2-dropdown { z-index: 9999; }
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize Select2 with proper theme and settings
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%',
        placeholder: 'Select an option',
        allowClear: true,
        dropdownParent: $('#warehouse_id').parent()
    });

    function calculateTotalValue() {
        var qty = parseFloat($('#quantity').val()) || 0;
        var cost = parseFloat($('#unit_cost').val()) || 0;
        var total = qty * cost;
        if (qty && cost) {
            $('#total-value-info').html('<i class="fas fa-calculator"></i> Total value: KES ' + total.toLocaleString('en-KE', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#total-value-info').html('');
        }
    }

    $('#quantity, #unit_cost').on('input', calculateTotalValue);
    calculateTotalValue();
});
</script>
@stop
