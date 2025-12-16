@extends('layouts.dashboard')

@section('title', 'Edit Milk Dispatch')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Dispatch</h1>
            <p class="text-muted mb-0">Update dispatch information for {{ $dispatch->destination }}</p>
        </div>
        <div>
            <a href="{{ route('milk-dispatches.dispatches.show', $dispatch) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-dispatches.dispatches.update', $dispatch) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Dispatch Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck mr-2"></i>
                        Dispatch Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="tank_id">Storage Tank <span class="text-danger">*</span></label>
                                <select name="tank_id" id="tank_id" class="form-control @error('tank_id') is-invalid @enderror" required>
                                    <option value="">Select Storage Tank</option>
                                    @foreach($milkStorages as $storage)
                                    <option value="{{ $storage->id }}" data-volume="{{ $storage->current_volume }}" {{ (old('tank_id', $dispatch->tank_id) == $storage->id) ? 'selected' : '' }}>
                                        {{ $storage->batch_number }} - {{ $storage->storage_location }} ({{ number_format($storage->current_volume, 2) }}L available)
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a storage tank.</div>
                                @error('tank_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dispatch_date">Dispatch Date <span class="text-danger">*</span></label>
                                <input type="date" name="dispatch_date" id="dispatch_date" class="form-control @error('dispatch_date') is-invalid @enderror" 
                                       value="{{ old('dispatch_date', $dispatch->dispatch_date->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select a dispatch date.</div>
                                @error('dispatch_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dispatch_time">Dispatch Time <span class="text-danger">*</span></label>
                                <input type="time" name="dispatch_time" id="dispatch_time" class="form-control @error('dispatch_time') is-invalid @enderror" 
                                       value="{{ old('dispatch_time', $dispatch->dispatch_time->format('H:i')) }}" required>
                                <div class="invalid-feedback">Please select a dispatch time.</div>
                                @error('dispatch_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity">Quantity (Liters) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       value="{{ old('quantity', $dispatch->quantity) }}" required
                                       placeholder="e.g. 250.00">
                                <small id="available-volume" class="form-text text-muted">
                                    Available: <span id="available-volume-value">0</span>L (plus current: {{ number_format($dispatch->quantity, 2) }}L)
                                </small>
                                <div class="invalid-feedback">Please enter a valid quantity.</div>
                                @error('quantity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="destination">Destination <span class="text-danger">*</span></label>
                                <input type="text" name="destination" id="destination" class="form-control @error('destination') is-invalid @enderror" 
                                       value="{{ old('destination', $dispatch->destination) }}" required
                                       placeholder="e.g. ABC Dairy Processing Plant">
                                <div class="invalid-feedback">Please enter a destination.</div>
                                @error('destination')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="dispatched" {{ old('status', $dispatch->status) == 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                    <option value="delivered" {{ old('status', $dispatch->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ old('status', $dispatch->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <div class="invalid-feedback">Please select a status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recipient Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-2"></i>
                        Recipient Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient_name">Recipient Name <span class="text-danger">*</span></label>
                                <input type="text" name="recipient_name" id="recipient_name" class="form-control @error('recipient_name') is-invalid @enderror" 
                                       value="{{ old('recipient_name', $dispatch->recipient_name) }}" required
                                       placeholder="e.g. John Smith">
                                <div class="invalid-feedback">Please enter recipient name.</div>
                                @error('recipient_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="recipient_contact">Recipient Contact</label>
                                <input type="text" name="recipient_contact" id="recipient_contact" class="form-control @error('recipient_contact') is-invalid @enderror" 
                                       value="{{ old('recipient_contact', $dispatch->recipient_contact) }}"
                                       placeholder="e.g. +254 700 000 000">
                                @error('recipient_contact')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transport Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shipping-fast mr-2"></i>
                        Transport Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="vehicle_info">Vehicle Information</label>
                                <input type="text" name="vehicle_info" id="vehicle_info" class="form-control @error('vehicle_info') is-invalid @enderror" 
                                       value="{{ old('vehicle_info', $dispatch->vehicle_info) }}"
                                       placeholder="e.g. KBA 123C - Truck">
                                @error('vehicle_info')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="driver_name">Driver Name</label>
                                <input type="text" name="driver_name" id="driver_name" class="form-control @error('driver_name') is-invalid @enderror" 
                                       value="{{ old('driver_name', $dispatch->driver_name) }}"
                                       placeholder="e.g. Michael Ochieng">
                                @error('driver_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="driver_contact">Driver Contact</label>
                                <input type="text" name="driver_contact" id="driver_contact" class="form-control @error('driver_contact') is-invalid @enderror" 
                                       value="{{ old('driver_contact', $dispatch->driver_contact) }}"
                                       placeholder="e.g. +254 712 345 678">
                                @error('driver_contact')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-2"></i>
                        Quality & Notes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="quality_check">Quality Check Results</label>
                                <textarea name="quality_check" id="quality_check" class="form-control @error('quality_check') is-invalid @enderror" rows="3"
                                          placeholder="Enter quality check results, temperature readings, visual inspection notes, etc...">{{ old('quality_check', $dispatch->quality_check) }}</textarea>
                                @error('quality_check')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Enter any additional notes about this dispatch...">{{ old('notes', $dispatch->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dispatch Summary -->
        <div class="col-lg-4">
            <!-- Dispatch Information Summary -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Dispatch Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Destination:</span>
                            <span class="font-weight-bold">{{ $dispatch->destination }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Quantity:</span>
                            <span class="font-weight-bold">{{ number_format($dispatch->quantity, 2) }}L</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Dispatch Date:</span>
                            <span class="font-weight-bold">{{ $dispatch->dispatch_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $dispatch->status == 'delivered' ? 'success' : ($dispatch->status == 'dispatched' ? 'primary' : 'danger') }}">
                                {{ ucfirst($dispatch->status) }}
                            </span>
                        </div>
                        @if($dispatch->recipient_name)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Recipient:</span>
                            <span class="font-weight-bold">{{ $dispatch->recipient_name }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Transport Details -->
            @if($dispatch->vehicle_info || $dispatch->driver_name)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Transport Details</h3>
                </div>
                <div class="card-body">
                    <div class="transport-summary">
                        @if($dispatch->vehicle_info)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vehicle:</span>
                            <span class="font-weight-bold">{{ $dispatch->vehicle_info }}</span>
                        </div>
                        @endif
                        @if($dispatch->driver_name)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Driver:</span>
                            <span class="font-weight-bold">{{ $dispatch->driver_name }}</span>
                        </div>
                        @endif
                        @if($dispatch->driver_contact)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Contact:</span>
                            <span class="font-weight-bold">{{ $dispatch->driver_contact }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Storage Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Source Storage</h3>
                </div>
                <div class="card-body">
                    <div class="storage-summary">
                        @if($dispatch->milkStorage)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Batch:</span>
                            <span class="font-weight-bold">{{ $dispatch->milkStorage->batch_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Location:</span>
                            <span class="font-weight-bold">{{ $dispatch->milkStorage->storage_location }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Available:</span>
                            <span class="font-weight-bold">{{ number_format($dispatch->milkStorage->current_volume, 2) }}L</span>
                        </div>
                        @else
                        <p class="text-muted">Storage information not available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('milk-dispatches.dispatches.show', $dispatch) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Dispatch
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .transport-summary, .storage-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}
</style>
@stop

@section('js')
<script>
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Original values
var originalTankId = "{{ $dispatch->tank_id }}";
var originalQuantity = parseFloat("{{ $dispatch->quantity }}");

// Update available volume when storage tank is selected
$('#tank_id').change(function() {
    var selectedOption = $(this).find('option:selected');
    var selectedTankId = $(this).val();
    var availableVolume = selectedOption.data('volume');
    
    if (availableVolume) {
        // If selecting the original tank, add back the original quantity
        if (selectedTankId == originalTankId) {
            availableVolume += originalQuantity;
        }
        
        $('#available-volume-value').text(availableVolume.toFixed(2));
        $('#quantity').attr('max', availableVolume);
    } else {
        $('#available-volume-value').text('0');
        $('#quantity').attr('max', '');
    }
});

// Trigger change event on page load
$(document).ready(function() {
    $('#tank_id').trigger('change');
});

// Validate quantity doesn't exceed available volume
$('#quantity').on('input', function() {
    var quantity = parseFloat($(this).val());
    var availableVolume = parseFloat($('#available-volume-value').text());
    
    if (quantity > availableVolume) {
        $(this).addClass('is-invalid');
        $(this).siblings('.invalid-feedback').text('Quantity cannot exceed available volume.');
    } else {
        $(this).removeClass('is-invalid');
    }
});
</script>
@stop
