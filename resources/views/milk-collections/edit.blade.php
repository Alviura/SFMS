@extends('layouts.dashboard')

@section('title', 'Edit Milk Collection')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Collection</h1>
            <p class="text-muted mb-0">Update collection from {{ $collection->supplier->name }} - {{ $collection->collection_date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('milk-collections.collections.show', $collection) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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
                    <i class="fas fa-user"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Supplier</span>
                    <span class="info-box-number">{{ $collection->supplier->supplier_code }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-check-circle"></i> {{ $collection->supplier->name }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-fill-drip"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Quantity</span>
                    <span class="info-box-number">{{ number_format($collection->quantity, 1) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Collected
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Rate</span>
                    <span class="info-box-number">${{ number_format($collection->rate_per_liter ?? 0, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-dollar-sign"></i> Per liter
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Collection Date</span>
                    <span class="info-box-number">{{ $collection->collection_date->format('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ $collection->collection_date->format('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Collection Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Collection Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('milk-collections.collections.update', $collection) }}" method="POST" id="collectionForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier_id"><i class="fas fa-user mr-1"></i>Supplier <span class="text-danger">*</span></label>
                                    <select name="supplier_id" id="supplier_id" class="form-control select2 @error('supplier_id') is-invalid @enderror" required>
                                        <option value="">Select Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $collection->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }} - {{ $supplier->supplier_code ?? 'No Code' }}</option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="collection_date"><i class="fas fa-calendar mr-1"></i>Collection Date <span class="text-danger">*</span></label>
                                    <input type="date" name="collection_date" id="collection_date" class="form-control @error('collection_date') is-invalid @enderror" value="{{ old('collection_date', $collection->collection_date->format('Y-m-d')) }}" required>
                                    @error('collection_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="storage_id"><i class="fas fa-warehouse mr-1"></i>Storage Tank</label>
                                    <select name="storage_id" id="storage_id" class="form-control @error('storage_id') is-invalid @enderror">
                                        <option value="">Select Storage Tank (Optional)</option>
                                        @if(isset($storageTanks))
                                            @foreach($storageTanks as $tank)
                                                <option value="{{ $tank->id }}" {{ old('storage_id', $collection->storage_id) == $tank->id ? 'selected' : '' }}>{{ $tank->tank_name ?? 'Tank' }} - {{ number_format($tank->current_volume ?? 0, 2) }}L/{{ number_format($tank->capacity ?? 0, 2) }}L</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('storage_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="collection_id"><i class="fas fa-barcode mr-1"></i>Collection ID</label>
                                    <input type="text" name="collection_id" id="collection_id" class="form-control @error('collection_id') is-invalid @enderror" value="{{ old('collection_id', $collection->collection_id) }}" placeholder="Collection reference number">
                                    @error('collection_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_time"><i class="fas fa-clock mr-1"></i>Collection Time</label>
                                    <input type="time" name="collection_time" id="collection_time" class="form-control @error('collection_time') is-invalid @enderror" value="{{ old('collection_time', $collection->collection_time) }}">
                                    @error('collection_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity"><i class="fas fa-fill-drip mr-1"></i>Quantity (Liters) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $collection->quantity) }}" required>
                                    @error('quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="price_per_liter"><i class="fas fa-money-bill-wave mr-1"></i>Price per Liter (KES) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="price_per_liter" id="price_per_liter" class="form-control @error('price_per_liter') is-invalid @enderror" value="{{ old('price_per_liter', $collection->rate_per_liter) }}" required>
                                    @error('price_per_liter')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_value"><i class="fas fa-calculator mr-1"></i>Total Value (KES)</label>
                                    <div class="input-group">
                                        <input type="text" id="total_value" name="total_value" class="form-control" value="{{ old('total_value', $collection->total_amount) }}" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">KES</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Auto-calculated</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fat_percentage"><i class="fas fa-percent mr-1"></i>Fat Percentage (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="fat_percentage" id="fat_percentage" class="form-control @error('fat_percentage') is-invalid @enderror" value="{{ old('fat_percentage', $collection->fat_content) }}">
                                    @error('fat_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="snf_percentage"><i class="fas fa-flask mr-1"></i>SNF Percentage (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="snf_percentage" id="snf_percentage" class="form-control @error('snf_percentage') is-invalid @enderror" value="{{ old('snf_percentage', $collection->protein_content) }}">
                                    @error('snf_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="density"><i class="fas fa-weight mr-1"></i>Density</label>
                                    <input type="number" step="0.001" min="0" name="density" id="density" class="form-control @error('density') is-invalid @enderror" value="{{ old('density', $collection->density) }}" placeholder="e.g. 1.030">
                                    @error('density')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_center"><i class="fas fa-map-marker-alt mr-1"></i>Collection Center</label>
                                    <input type="text" name="collection_center" id="collection_center" class="form-control @error('collection_center') is-invalid @enderror" value="{{ old('collection_center', $collection->collection_center ?? '') }}" placeholder="Collection point location">
                                    @error('collection_center')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_route"><i class="fas fa-route mr-1"></i>Collection Route</label>
                                    <input type="text" name="collection_route" id="collection_route" class="form-control @error('collection_route') is-invalid @enderror" value="{{ old('collection_route', $collection->collection_route ?? '') }}" placeholder="Collection route">
                                    @error('collection_route')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="collector_name"><i class="fas fa-user-tie mr-1"></i>Collector Name</label>
                                    <input type="text" name="collector_name" id="collector_name" class="form-control @error('collector_name') is-invalid @enderror" value="{{ old('collector_name', $collection->collector_name) }}" placeholder="Person collecting milk">
                                    @error('collector_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejection_reason"><i class="fas fa-exclamation-triangle mr-1"></i>Rejection Reason</label>
                                    <input type="text" name="rejection_reason" id="rejection_reason" class="form-control @error('rejection_reason') is-invalid @enderror" value="{{ old('rejection_reason', $collection->rejection_reason ?? '') }}" placeholder="Reason for rejecting milk">
                                    @error('rejection_reason')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_status"><i class="fas fa-credit-card mr-1"></i>Payment Status <span class="text-danger">*</span></label>
                                    <select name="payment_status" id="payment_status" class="form-control @error('payment_status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('payment_status', $collection->status == 'collected' ? 'pending' : ($collection->status == 'paid' ? 'paid' : 'partial')) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="partial" {{ old('payment_status', $collection->status == 'collected' ? 'pending' : ($collection->status == 'paid' ? 'paid' : 'partial')) == 'partial' ? 'selected' : '' }}>Partial</option>
                                        <option value="paid" {{ old('payment_status', $collection->status == 'collected' ? 'pending' : ($collection->status == 'paid' ? 'paid' : 'partial')) == 'paid' ? 'selected' : '' }}>Paid</option>
                                    </select>
                                    @error('payment_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejected_quantity"><i class="fas fa-times-circle mr-1"></i>Rejected Quantity (Liters)</label>
                                    <input type="number" step="0.01" min="0" name="rejected_quantity" id="rejected_quantity" class="form-control @error('rejected_quantity') is-invalid @enderror" value="{{ old('rejected_quantity', $collection->rejected_quantity ?? 0) }}">
                                    @error('rejected_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes about the collection">{{ old('notes', $collection->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Update Collection
                                        </button>
                                        <a href="{{ route('milk-collections.collections.show', $collection) }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Quality Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Quality Standards
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="quality-standards">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-vial text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Fat Content</div>
                                <small class="text-muted">Minimum 3.5% for premium grade</small>
                                @if($collection->fat_content)
                                    <div class="mt-1">
                                        <span class="badge badge-{{ $collection->fat_content >= 3.5 ? 'success' : ($collection->fat_content >= 3.0 ? 'warning' : 'danger') }}">
                                            Current: {{ $collection->fat_content }}%
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-flask text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Protein Content</div>
                                <small class="text-muted">Minimum 3.0% for quality milk</small>
                                @if($collection->protein_content)
                                    <div class="mt-1">
                                        <span class="badge badge-{{ $collection->protein_content >= 3.0 ? 'success' : 'warning' }}">
                                            Current: {{ $collection->protein_content }}%
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-thermometer-half text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Temperature</div>
                                <small class="text-muted">Should not exceed 40°C at collection</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Contamination</div>
                                <small class="text-muted">Zero tolerance for foreign matter</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Collection Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Collection Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="collection-summary">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-info-circle mr-2"></i>Current Collection</h6>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Supplier:</span>
                                <span class="font-weight-bold">{{ $collection->supplier->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Date:</span>
                                <span class="font-weight-bold">{{ $collection->collection_date->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Quantity:</span>
                                <span class="font-weight-bold">{{ number_format($collection->quantity, 2) }}L</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Status:</span>
                                <span class="badge badge-{{ $collection->status == 'paid' ? 'success' : ($collection->status == 'verified' ? 'info' : ($collection->status == 'collected' ? 'primary' : 'danger')) }}">
                                    {{ ucfirst($collection->status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Changes will update payment calculations</li>
                                <li>Quality tests affect grade classification</li>
                                <li>Status updates trigger notifications</li>
                            </ul>
                        </div>
                    </div>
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
.quality-standards, .collection-summary {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Calculate total value
    function calculateTotal() {
        var quantity = parseFloat($('#quantity').val()) || 0;
        var rejected = parseFloat($('#rejected_quantity').val()) || 0;
        var price = parseFloat($('#price_per_liter').val()) || 0;
        
        var acceptedQuantity = Math.max(0, quantity - rejected);
        var total = acceptedQuantity * price;
        
        $('#total_value').val(total.toFixed(2));
    }
    
    // Recalculate when inputs change
    $('#quantity, #rejected_quantity, #price_per_liter').on('input', calculateTotal);
    
    // Initial calculation
    calculateTotal();
    
    // Quality validation
    $('#fat_content').on('input', function() {
        var fat = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.quality-alert').remove();
        
        if (!isNaN(fat)) {
            var alertClass = '';
            var alertText = '';
            
            if (fat < 3.0) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Below minimum standard';
            } else if (fat >= 3.5) {
                alertClass = 'alert-success';
                alertText = '<i class="fas fa-check"></i> Premium quality';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 quality-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Protein validation
    $('#protein_content').on('input', function() {
        var protein = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.quality-alert').remove();
        
        if (!isNaN(protein)) {
            var alertClass = '';
            var alertText = '';
            
            if (protein < 2.5) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Below standard';
            } else if (protein >= 3.0) {
                alertClass = 'alert-success';
                alertText = '<i class="fas fa-check"></i> Good quality';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 quality-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Form validation
    $('#collectionForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['supplier_id', 'collection_date', 'quantity', 'price_per_liter', 'payment_status'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate quantity
        var quantity = parseFloat($('#quantity').val());
        if (isNaN(quantity) || quantity <= 0) {
            errorMessages.push('Please enter a valid quantity');
            $('#quantity').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate price
        var price = parseFloat($('#price_per_liter').val());
        if (isNaN(price) || price <= 0) {
            errorMessages.push('Please enter a valid price per liter');
            $('#price_per_liter').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
                '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
                '<ul class="mb-0">';
            
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            
            errorHtml += '</ul>' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
});
</script>
@stop
