@extends('layouts.admin')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.farms.index') }}">Poultry</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.inventory.index') }}">Inventory</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.inventory.show', $inventory) }}">{{ $inventory->item_name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0">Edit Inventory Item</h1>
            <p class="text-muted">Update item information for {{ $inventory->item_code }}</p>
        </div>
    </div>

    <!-- Alert -->
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <strong>Note:</strong> To adjust stock quantity, use the stock adjustment feature on the item details page. 
        This form updates item information only (pricing, reorder levels, etc.).
    </div>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Item Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('poultry.inventory.update', $inventory) }}" method="POST" id="inventoryForm">
                @csrf
                @method('PUT')

                <!-- Current Stock Info (Read-Only) -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="mb-0 text-primary">{{ number_format($inventory->current_quantity, 2) }}</h5>
                                            <small class="text-muted">Current Stock</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="mb-0 text-success">KES {{ number_format($inventory->total_value, 2) }}</h5>
                                            <small class="text-muted">Total Value</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="mb-0">{{ $inventory->warehouse->warehouse_name }}</h5>
                                            <small class="text-muted">Warehouse</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <span class="badge badge-{{ $inventory->current_quantity <= ($inventory->reorder_level ?? 0) ? 'danger' : 'success' }} p-2">
                                                {{ $inventory->current_quantity <= ($inventory->reorder_level ?? 0) ? 'Low Stock' : 'In Stock' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Basic Information -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-info-circle"></i> Basic Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_code">Item Code <span class="text-danger">*</span></label>
                                <input type="text" name="item_code" id="item_code" 
                                       class="form-control @error('item_code') is-invalid @enderror" 
                                       value="{{ old('item_code', $inventory->item_code) }}" 
                                       placeholder="e.g., EGG-A-001" required>
                                @error('item_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_name">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" id="item_name" 
                                       class="form-control @error('item_name') is-invalid @enderror" 
                                       value="{{ old('item_name', $inventory->item_name) }}" 
                                       placeholder="e.g., Grade A Eggs" required>
                                @error('item_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="item_type">Item Type <span class="text-danger">*</span></label>
                                <select name="item_type" id="item_type" 
                                        class="form-control @error('item_type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    <option value="eggs" {{ old('item_type', $inventory->item_type) == 'eggs' ? 'selected' : '' }}>Eggs</option>
                                    <option value="meat" {{ old('item_type', $inventory->item_type) == 'meat' ? 'selected' : '' }}>Meat/Live Birds</option>
                                    <option value="processed" {{ old('item_type', $inventory->item_type) == 'processed' ? 'selected' : '' }}>Processed Products</option>
                                    <option value="packaging" {{ old('item_type', $inventory->item_type) == 'packaging' ? 'selected' : '' }}>Packaging Materials</option>
                                    <option value="medication" {{ old('item_type', $inventory->item_type) == 'medication' ? 'selected' : '' }}>Medication/Supplements</option>
                                    <option value="equipment" {{ old('item_type', $inventory->item_type) == 'equipment' ? 'selected' : '' }}>Equipment/Tools</option>
                                    <option value="other" {{ old('item_type', $inventory->item_type) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('item_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unit_of_measure">Unit of Measure <span class="text-danger">*</span></label>
                                <input type="text" name="unit_of_measure" id="unit_of_measure" 
                                       class="form-control @error('unit_of_measure') is-invalid @enderror" 
                                       value="{{ old('unit_of_measure', $inventory->unit_of_measure) }}" 
                                       placeholder="e.g., dozen, kg, pieces" required>
                                @error('unit_of_measure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Pricing & Reorder -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-dollar-sign"></i> Pricing & Reorder Levels
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unit_cost">Unit Cost (KES) <span class="text-danger">*</span></label>
                                <input type="number" name="unit_cost" id="unit_cost" 
                                       class="form-control @error('unit_cost') is-invalid @enderror" 
                                       value="{{ old('unit_cost', $inventory->unit_cost) }}" 
                                       min="0" step="0.01" required onchange="calculateTotalValue()">
                                @error('unit_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Cost per unit</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="estimated_value">Estimated Total Value (KES)</label>
                                <input type="text" id="estimated_value" 
                                       class="form-control bg-light" 
                                       value="KES {{ number_format($inventory->total_value, 2) }}" 
                                       readonly>
                                <small class="form-text text-muted">Calculated: Current Stock × Unit Cost</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reorder_level">Reorder Level</label>
                                <input type="number" name="reorder_level" id="reorder_level" 
                                       class="form-control @error('reorder_level') is-invalid @enderror" 
                                       value="{{ old('reorder_level', $inventory->reorder_level) }}" 
                                       min="0" step="0.01">
                                @error('reorder_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Alert when stock falls below this level</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="date" name="expiry_date" id="expiry_date" 
                                       class="form-control @error('expiry_date') is-invalid @enderror" 
                                       value="{{ old('expiry_date', $inventory->expiry_date ? $inventory->expiry_date->format('Y-m-d') : '') }}">
                                @error('expiry_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Supplier & Additional Info -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-truck"></i> Supplier & Additional Information
                    </h5>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="supplier">Supplier</label>
                                <input type="text" name="supplier" id="supplier" 
                                       class="form-control @error('supplier') is-invalid @enderror" 
                                       value="{{ old('supplier', $inventory->supplier) }}" 
                                       placeholder="Supplier name">
                                @error('supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="description">Description / Notes</label>
                                <textarea name="description" id="description" rows="3" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Additional information about this item...">{{ old('description', $inventory->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Item
                        </button>
                        <a href="{{ route('poultry.inventory.show', $inventory) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="{{ route('poultry.inventory.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calculateTotalValue() {
    const unitCost = parseFloat(document.getElementById('unit_cost').value) || 0;
    const currentStock = {{ $inventory->current_quantity }};
    const totalValue = unitCost * currentStock;

    document.getElementById('estimated_value').value = 'KES ' + totalValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

$(document).ready(function() {
    // Calculate on page load
    calculateTotalValue();
});
</script>
@endpush

@push('styles')
<style>
.form-section {
    background-color: #f8f9fc;
    padding: 20px;
    border-radius: 5px;
}

.form-section h5 {
    border-bottom: 2px solid #4e73df;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #5a5c69;
}

.text-danger {
    color: #e74a3b !important;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

hr {
    border-top: 2px solid #e3e6f0;
    margin: 2rem 0;
}

.bg-light {
    background-color: #f8f9fc !important;
}
</style>
@endpush
@endsection
