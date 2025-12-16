@extends('layouts.dashboard')

@section('title', 'Edit Feed')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Feed</h1>
            <p class="text-muted mb-0">Update feed information for {{ $feed->name }}</p>
        </div>
        <div>
            <a href="{{ route('feeds.show', $feed) }}" class="btn btn-secondary">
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
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed ID</span>
                    <span class="info-box-number">{{ $feed->id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-check-circle"></i> Existing Feed
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Cost</span>
                    <span class="info-box-number">KES {{ number_format($feed->cost_per_unit ?? 0, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Per unit
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Stock</span>
                    <span class="info-box-number">{{ number_format($feed->current_quantity ?? 0, 1) }}{{ $feed->unit ?? 'KG' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 80%"></div>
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
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Last Updated</span>
                    <span class="info-box-number">{{ $feed->updated_at->format('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ $feed->updated_at->format('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feed Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Feed Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('feeds.update', $feed) }}" method="POST" id="feedForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-tag mr-1"></i>Feed Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $feed->name) }}" placeholder="Enter feed name" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type"><i class="fas fa-list mr-1"></i>Feed Type <span class="text-danger">*</span></label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                        <option value="">Select Feed Type</option>
                                        <option value="Concentrates" {{ old('type', $feed->type) == 'Concentrates' ? 'selected' : '' }}>Concentrates</option>
                                        <option value="Roughage" {{ old('type', $feed->type) == 'Roughage' ? 'selected' : '' }}>Roughage</option>
                                        <option value="Silage" {{ old('type', $feed->type) == 'Silage' ? 'selected' : '' }}>Silage</option>
                                        <option value="Hay" {{ old('type', $feed->type) == 'Hay' ? 'selected' : '' }}>Hay</option>
                                        <option value="Mineral Mix" {{ old('type', $feed->type) == 'Mineral Mix' ? 'selected' : '' }}>Mineral Mix</option>
                                        <option value="Supplements" {{ old('type', $feed->type) == 'Supplements' ? 'selected' : '' }}>Supplements</option>
                                        <option value="Other" {{ old('type', $feed->type) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_quantity"><i class="fas fa-balance-scale mr-1"></i>Current Quantity <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="current_quantity" id="current_quantity" class="form-control @error('current_quantity') is-invalid @enderror" value="{{ old('current_quantity', $feed->current_quantity) }}" required>
                                    @error('current_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit"><i class="fas fa-ruler-vertical mr-1"></i>Unit <span class="text-danger">*</span></label>
                                    <input type="text" name="unit" id="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $feed->unit ?? 'kg') }}" required>
                                    @error('unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cost_per_unit"><i class="fas fa-money-bill-wave mr-1"></i>Cost per Unit (KES) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="cost_per_unit" id="cost_per_unit" class="form-control @error('cost_per_unit') is-invalid @enderror" value="{{ old('cost_per_unit', $feed->cost_per_unit) }}" required>
                                    @error('cost_per_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="minimum_quantity"><i class="fas fa-exclamation-triangle mr-1"></i>Minimum Quantity</label>
                                    <input type="number" step="0.01" min="0" name="minimum_quantity" id="minimum_quantity" class="form-control @error('minimum_quantity') is-invalid @enderror" value="{{ old('minimum_quantity', $feed->minimum_quantity) }}">
                                    @error('minimum_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="total_cost"><i class="fas fa-calculator mr-1"></i>Total Cost (KES)</label>
                                    <div class="input-group">
                                        <input type="text" id="total_cost" class="form-control" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">KES</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier"><i class="fas fa-truck mr-1"></i>Supplier</label>
                                    <input type="text" name="supplier" id="supplier" class="form-control @error('supplier') is-invalid @enderror" value="{{ old('supplier', $feed->supplier) }}" placeholder="Feed supplier name">
                                    @error('supplier')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier_contact"><i class="fas fa-phone mr-1"></i>Supplier Contact</label>
                                    <input type="text" name="supplier_contact" id="supplier_contact" class="form-control @error('supplier_contact') is-invalid @enderror" value="{{ old('supplier_contact', $feed->supplier_contact) }}" placeholder="Phone number or email">
                                    @error('supplier_contact')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="protein_percentage"><i class="fas fa-atom mr-1"></i>Protein (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="protein_percentage" id="protein_percentage" class="form-control @error('protein_percentage') is-invalid @enderror" value="{{ old('protein_percentage', $feed->protein_percentage) }}">
                                    @error('protein_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fat_percentage"><i class="fas fa-oil-can mr-1"></i>Fat (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="fat_percentage" id="fat_percentage" class="form-control @error('fat_percentage') is-invalid @enderror" value="{{ old('fat_percentage', $feed->fat_percentage) }}">
                                    @error('fat_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fiber_percentage"><i class="fas fa-seedling mr-1"></i>Fiber (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="fiber_percentage" id="fiber_percentage" class="form-control @error('fiber_percentage') is-invalid @enderror" value="{{ old('fiber_percentage', $feed->fiber_percentage) }}">
                                    @error('fiber_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="moisture_percentage"><i class="fas fa-tint mr-1"></i>Moisture (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" name="moisture_percentage" id="moisture_percentage" class="form-control @error('moisture_percentage') is-invalid @enderror" value="{{ old('moisture_percentage', $feed->moisture_percentage) }}">
                                    @error('moisture_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expiry_date"><i class="fas fa-clock mr-1"></i>Expiry Date</label>
                                    <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" value="{{ old('expiry_date', $feed->expiry_date ? $feed->expiry_date->format('Y-m-d') : '') }}">
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="storage_location"><i class="fas fa-warehouse mr-1"></i>Storage Location</label>
                                    <input type="text" name="storage_location" id="storage_location" class="form-control @error('storage_location') is-invalid @enderror" value="{{ old('storage_location', $feed->storage_location) }}" placeholder="Feed storage location">
                                    @error('storage_location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Feed description, composition, and usage instructions">{{ old('description', $feed->description) }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-comment mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" placeholder="Additional notes or observations">{{ old('notes', $feed->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Feed
                                        </button>
                                        <a href="{{ route('feeds.show', $feed) }}" class="btn btn-secondary btn-lg">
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
            <!-- Nutrition Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-atom mr-1"></i>
                        Nutrition Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="nutrition-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-atom text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Protein Content</div>
                                <small class="text-muted">Dairy cows: 16-18% minimum</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-bolt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Energy Content</div>
                                <small class="text-muted">High production: 11-12 MJ/KG</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-tint text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Dry Matter</div>
                                <small class="text-muted">Target: 85-90% for concentrates</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-balance-scale text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Quality Control</div>
                                <small class="text-muted">Check for mold, pests, moisture</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feed Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Current Feed Data
                    </h3>
                </div>
                <div class="card-body">
                    <div class="current-feed-data">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Feed ID:</span>
                            <span class="font-weight-bold">{{ $feed->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Type:</span>
                            <span class="badge badge-primary">{{ $feed->type ?? 'Not Set' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Stock:</span>
                            <span class="font-weight-bold">{{ number_format($feed->current_quantity ?? 0, 2) }} {{ $feed->unit ?? 'kg' }}</span>
                        </div>
                        @if($feed->minimum_quantity)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Min Quantity:</span>
                            <span class="font-weight-bold">{{ number_format($feed->minimum_quantity, 2) }} {{ $feed->unit ?? 'kg' }}</span>
                        </div>
                        @endif
                        @if($feed->cost_per_unit)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cost/Unit:</span>
                            <span class="font-weight-bold">KES {{ number_format($feed->cost_per_unit, 2) }}</span>
                        </div>
                        @endif
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <span class="text-muted">{{ $feed->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Updated:</span>
                            <span class="text-muted">{{ $feed->updated_at->format('M d, Y') }}</span>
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
.nutrition-guidelines {
    font-size: 0.9rem;
}

.current-feed-data {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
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

.custom-control-label::before {
    border-radius: 0.25rem;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Calculate total cost
    function calculateTotalCost() {
        var quantity = parseFloat($('#current_quantity').val()) || 0;
        var unitPrice = parseFloat($('#cost_per_unit').val()) || 0;
        
        var totalCost = quantity * unitPrice;
        $('#total_cost').val(totalCost.toFixed(2));
    }
    
    // Recalculate when inputs change
    $('#current_quantity, #cost_per_unit').on('input', calculateTotalCost);
    
    // Initial calculation
    calculateTotalCost();
    
    // Nutrition content validation
    $('#protein_percentage').on('input', function() {
        var protein = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.nutrition-alert').remove();
        
        if (!isNaN(protein)) {
            var alertClass = '';
            var alertText = '';
            
            if (protein < 10) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Low protein content';
            } else if (protein >= 16) {
                alertClass = 'alert-success';
                alertText = '<i class="fas fa-check"></i> Good protein level';
            } else if (protein < 16) {
                alertClass = 'alert-info';
                alertText = '<i class="fas fa-info-circle"></i> Moderate protein level';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 nutrition-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Expiry date validation
    $('#expiry_date').on('change', function() {
        var expiryDate = new Date($(this).val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.expiry-alert').remove();
        
        if (expiryDate < today) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 expiry-alert"><i class="fas fa-exclamation-triangle"></i> Feed has already expired</div>');
        } else {
            var diffTime = Math.abs(expiryDate - today);
            var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays <= 30) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 expiry-alert"><i class="fas fa-clock"></i> Expires in ' + diffDays + ' days</div>');
            }
        }
    });
    
    // Form validation
    $('#feedForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['name', 'type', 'current_quantity', 'unit', 'cost_per_unit'];
        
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
        var quantity = parseFloat($('#current_quantity').val());
        if (isNaN(quantity) || quantity <= 0) {
            errorMessages.push('Please enter a valid quantity');
            $('#current_quantity').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate unit price
        var unitPrice = parseFloat($('#cost_per_unit').val());
        if (isNaN(unitPrice) || unitPrice <= 0) {
            errorMessages.push('Please enter a valid unit price');
            $('#cost_per_unit').addClass('is-invalid');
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
