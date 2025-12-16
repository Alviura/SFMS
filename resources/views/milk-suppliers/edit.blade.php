@extends('layouts.dashboard')

@section('title', 'Edit Milk Supplier')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Supplier</h1>
            <p class="text-muted mb-0">Update supplier information and partnership agreements for {{ $supplier->name }}</p>
        </div>
        <div>
            <a href="{{ route('milk-suppliers.suppliers.show', $supplier) }}" class="btn btn-secondary">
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
                    <i class="fas fa-user-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Supplier Update</span>
                    <span class="info-box-number">{{ $supplier->supplier_id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-edit"></i> Updating profile
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $supplier->is_active ? 'success' : 'secondary' }} elevation-1">
                    <i class="fas fa-{{ $supplier->is_active ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $supplier->is_active ? 'success' : 'secondary' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $supplier->is_active ? 'success' : 'secondary' }}">
                            <i class="fas fa-{{ $supplier->is_active ? 'check' : 'times' }}"></i> {{ $supplier->is_active ? 'Currently active' : 'Currently inactive' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Supply</span>
                    <span class="info-box-number">{{ number_format($supplier->milkCollections->sum('quantity'), 0) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min(($supplier->milkCollections->sum('quantity') / 10000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Total supplied
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Rate/Liter</span>
                    <span class="info-box-number">KES {{ number_format($supplier->rate_per_liter, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ min(($supplier->rate_per_liter / 100) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-coins"></i> Current rate
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Supplier Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-edit mr-1"></i>
                        Supplier Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('milk-suppliers.suppliers.update', $supplier) }}" method="POST" id="supplierForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier_id"><i class="fas fa-barcode mr-1"></i>Supplier ID <span class="text-danger">*</span></label>
                                    <input type="text" name="supplier_id" id="supplier_id" class="form-control @error('supplier_id') is-invalid @enderror" value="{{ old('supplier_id', $supplier->supplier_id) }}" required>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Unique identifier for this supplier</small>
                                    @error('supplier_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-user mr-1"></i>Supplier Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $supplier->name) }}" placeholder="Enter full name" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_person"><i class="fas fa-user-tie mr-1"></i>Contact Person</label>
                                    <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person', $supplier->contact_person) }}" placeholder="Primary contact person">
                                    @error('contact_person')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone mr-1"></i>Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $supplier->phone) }}" placeholder="+254 7XX XXX XXX" required>
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope mr-1"></i>Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $supplier->email) }}" placeholder="supplier@example.com">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Location</label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $supplier->location) }}" placeholder="County/Region">
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address"><i class="fas fa-map mr-1"></i>Physical Address</label>
                                    <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Complete physical address">{{ old('address', $supplier->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Supply Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="daily_capacity"><i class="fas fa-tint mr-1"></i>Daily Capacity (Liters)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="daily_capacity" id="daily_capacity" class="form-control @error('daily_capacity') is-invalid @enderror" value="{{ old('daily_capacity', $supplier->daily_capacity) }}" placeholder="0.00">
                                        <div class="input-group-append">
                                            <span class="input-group-text">L/day</span>
                                        </div>
                                    </div>
                                    <small class="text-muted">Maximum daily milk supply capacity</small>
                                    @error('daily_capacity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rate_per_liter"><i class="fas fa-money-bill-wave mr-1"></i>Rate per Liter (KES) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">KES</span>
                                        </div>
                                        <input type="number" step="0.01" min="0" name="rate_per_liter" id="rate_per_liter" class="form-control @error('rate_per_liter') is-invalid @enderror" value="{{ old('rate_per_liter', $supplier->rate_per_liter) }}" placeholder="0.00" required>
                                    </div>
                                    @error('rate_per_liter')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="payment_method"><i class="fas fa-credit-card mr-1"></i>Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror">
                                        <option value="">Select Payment Method</option>
                                        <option value="Bank Transfer" {{ old('payment_method', $supplier->payment_method) == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="Mobile Money" {{ old('payment_method', $supplier->payment_method) == 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                                        <option value="Cash" {{ old('payment_method', $supplier->payment_method) == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Cheque" {{ old('payment_method', $supplier->payment_method) == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 bank-details" style="display: none;">
                                <div class="form-group">
                                    <label for="bank_name"><i class="fas fa-university mr-1"></i>Bank Name</label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $supplier->bank_name) }}" placeholder="Bank name">
                                    @error('bank_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 bank-details" style="display: none;">
                                <div class="form-group">
                                    <label for="bank_account_number"><i class="fas fa-hashtag mr-1"></i>Account Number</label>
                                    <input type="text" name="bank_account_number" id="bank_account_number" class="form-control @error('bank_account_number') is-invalid @enderror" value="{{ old('bank_account_number', $supplier->bank_account_number) }}" placeholder="Account number">
                                    @error('bank_account_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes & Comments</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes, special agreements, or comments">{{ old('notes', $supplier->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            <i class="fas fa-toggle-on mr-1"></i>Active Supplier
                                        </label>
                                    </div>
                                    <small class="text-muted">Enable this to make the supplier active</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Update Supplier
                                        </button>
                                        <a href="{{ route('milk-suppliers.suppliers.show', $supplier) }}" class="btn btn-secondary btn-lg">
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
            <!-- Current Supplier Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        Current Supplier Info
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="supplier-summary">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-barcode text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Supplier ID</div>
                                <small class="text-muted">{{ $supplier->supplier_id }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-{{ $supplier->is_active ? 'check-circle' : 'times-circle' }} text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Status</div>
                                <small class="text-muted">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Member Since</div>
                                <small class="text-muted">{{ $supplier->created_at->format('F Y') }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Last Updated</div>
                                <small class="text-muted">{{ $supplier->updated_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Supply Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Supply Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="statistics">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Collections:</span>
                            <span class="font-weight-bold">{{ $supplier->milkCollections->count() }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Volume:</span>
                            <span class="font-weight-bold">{{ number_format($supplier->milkCollections->sum('quantity'), 2) }}L</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Daily Capacity:</span>
                            <span class="font-weight-bold">{{ $supplier->daily_capacity ? number_format($supplier->daily_capacity, 0) . 'L' : 'Not set' }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Rate:</span>
                            <span class="font-weight-bold">KES {{ number_format($supplier->rate_per_liter, 2) }}</span>
                        </div>
                        
                        @if($supplier->milkCollections->count() > 0)
                        <div class="d-flex justify-content-between">
                            <span>Last Collection:</span>
                            <span class="font-weight-bold">{{ $supplier->milkCollections->sortByDesc('collection_date')->first()->collection_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Historical performance data
                    </small>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payment Information -->
            @if($supplier->payment_method || $supplier->bank_name)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-credit-card mr-1"></i>
                        Payment Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="payment-info">
                        @if($supplier->payment_method)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Method:</span>
                            <span class="font-weight-bold">{{ $supplier->payment_method }}</span>
                        </div>
                        @endif
                        
                        @if($supplier->bank_name)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Bank:</span>
                            <span class="font-weight-bold">{{ $supplier->bank_name }}</span>
                        </div>
                        @endif
                        
                        @if($supplier->bank_account_number)
                        <div class="d-flex justify-content-between">
                            <span>Account:</span>
                            <span class="font-weight-bold">{{ $supplier->bank_account_number }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.supplier-summary {
    font-size: 0.9rem;
}

.statistics {
    font-size: 0.9rem;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.payment-info {
    font-size: 0.9rem;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.info-box-number {
    font-weight: bold;
}

.bank-details {
    transition: all 0.3s ease;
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
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Show/hide bank details based on payment method
    $('#payment_method').change(function() {
        var method = $(this).val();
        if (method === 'Bank Transfer' || method === 'Cheque') {
            $('.bank-details').show();
            $('#bank_name').prop('required', false);
            $('#bank_account_number').prop('required', false);
        } else {
            $('.bank-details').hide();
            $('#bank_name').prop('required', false);
            $('#bank_account_number').prop('required', false);
        }
    }).trigger('change');
    
    // Phone number formatting
    $('#phone').on('input', function() {
        var value = $(this).val().replace(/\D/g, '');
        var formattedValue = '';
        
        if (value.length > 0) {
            if (value.startsWith('254')) {
                formattedValue = '+254 ' + value.substring(3, 6) + ' ' + value.substring(6, 9) + ' ' + value.substring(9, 12);
            } else if (value.startsWith('0')) {
                formattedValue = '+254 ' + value.substring(1, 4) + ' ' + value.substring(4, 7) + ' ' + value.substring(7, 10);
            } else if (value.length <= 9) {
                formattedValue = '+254 ' + value.substring(0, 3) + ' ' + value.substring(3, 6) + ' ' + value.substring(6, 9);
            }
        }
        
        $(this).val(formattedValue.trim());
    });
    
    // Rate per liter validation
    $('#rate_per_liter').on('input', function() {
        var rate = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        // Remove existing alerts
        $group.find('.rate-alert').remove();
        
        if (!isNaN(rate)) {
            var alertClass = '';
            var alertText = '';
            
            if (rate < 30) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Rate seems low for current market';
            } else if (rate > 100) {
                alertClass = 'alert-info';
                alertText = '<i class="fas fa-info-circle"></i> Premium rate - verify quality standards';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 rate-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Daily capacity calculation helper
    $('#daily_capacity').on('input', function() {
        var capacity = parseFloat($(this).val());
        var rate = parseFloat($('#rate_per_liter').val());
        
        if (!isNaN(capacity) && !isNaN(rate)) {
            var monthlyEarnings = capacity * rate * 30;
            var $info = $(this).siblings('small');
            $info.html('Maximum daily supply capacity • Est. monthly: KES ' + monthlyEarnings.toLocaleString());
        }
    });
    
    // Form validation
    $('#supplierForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['supplier_id', 'name', 'phone', 'rate_per_liter'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate email if provided
        var email = $('#email').val();
        if (email && !isValidEmail(email)) {
            errorMessages.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate phone format
        var phone = $('#phone').val();
        if (phone && !phone.startsWith('+254')) {
            errorMessages.push('Please enter a valid phone number');
            $('#phone').addClass('is-invalid');
            isValid = false;
        }
        
        // Check bank details if bank payment method is selected
        var paymentMethod = $('#payment_method').val();
        if ((paymentMethod === 'Bank Transfer' || paymentMethod === 'Cheque') && (!$('#bank_name').val() || !$('#bank_account_number').val())) {
            errorMessages.push('Bank details are required for selected payment method');
            $('#bank_name, #bank_account_number').addClass('is-invalid');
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
    
    // Helper function to validate email
    function isValidEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});
</script>
@stop
