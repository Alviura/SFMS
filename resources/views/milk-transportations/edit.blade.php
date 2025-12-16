@extends('layouts.dashboard')

@section('title', 'Edit Milk Transportation')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Transportation</h1>
            <p class="text-muted mb-0">Update transportation record for {{ $transportation->route ?? 'Route' }} - {{ $transportation->transport_date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('milk-transportations.transportations.show', $transportation) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-transportations.transportations.update', $transportation) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Transportation Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck mr-2"></i>
                        Transportation Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transport_date">Transport Date <span class="text-danger">*</span></label>
                                <input type="date" name="transport_date" id="transport_date" class="form-control @error('transport_date') is-invalid @enderror" 
                                       value="{{ old('transport_date', $transportation->transport_date->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select a transport date.</div>
                                @error('transport_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transport_time">Transport Time <span class="text-danger">*</span></label>
                                <input type="time" name="transport_time" id="transport_time" class="form-control @error('transport_time') is-invalid @enderror" 
                                       value="{{ old('transport_time', $transportation->transport_time) }}" required>
                                <div class="invalid-feedback">Please select a transport time.</div>
                                @error('transport_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="route">Route <span class="text-danger">*</span></label>
                                <input type="text" name="route" id="route" class="form-control @error('route') is-invalid @enderror" 
                                       value="{{ old('route', $transportation->route) }}" required
                                       placeholder="e.g. Farm A to Processing Plant B">
                                <div class="invalid-feedback">Please enter a route.</div>
                                @error('route')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity_transported">Quantity (Liters) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="quantity_transported" id="quantity_transported" class="form-control @error('quantity_transported') is-invalid @enderror" 
                                       value="{{ old('quantity_transported', $transportation->quantity_transported) }}" required
                                       placeholder="e.g. 500.00">
                                <div class="invalid-feedback">Please enter a valid quantity.</div>
                                @error('quantity_transported')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="origin_location">Origin Location <span class="text-danger">*</span></label>
                                <input type="text" name="origin_location" id="origin_location" class="form-control @error('origin_location') is-invalid @enderror" 
                                       value="{{ old('origin_location', $transportation->origin_location) }}" required
                                       placeholder="e.g. Farm Collection Point A">
                                <div class="invalid-feedback">Please enter origin location.</div>
                                @error('origin_location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="destination_location">Destination Location <span class="text-danger">*</span></label>
                                <input type="text" name="destination_location" id="destination_location" class="form-control @error('destination_location') is-invalid @enderror" 
                                       value="{{ old('destination_location', $transportation->destination_location) }}" required
                                       placeholder="e.g. Dairy Processing Plant">
                                <div class="invalid-feedback">Please enter destination location.</div>
                                @error('destination_location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="distance_km">Distance (KM)</label>
                                <input type="number" step="0.1" min="0" name="distance_km" id="distance_km" class="form-control @error('distance_km') is-invalid @enderror" 
                                       value="{{ old('distance_km', $transportation->distance_km) }}"
                                       placeholder="e.g. 25.5">
                                @error('distance_km')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="scheduled" {{ old('status', $transportation->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="in_transit" {{ old('status', $transportation->status) == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                    <option value="delivered" {{ old('status', $transportation->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ old('status', $transportation->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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

            <!-- Vehicle & Driver Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-car mr-2"></i>
                        Vehicle & Driver Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vehicle_id">Vehicle</label>
                                <select name="vehicle_id" id="vehicle_id" class="form-control @error('vehicle_id') is-invalid @enderror">
                                    <option value="">Select Vehicle</option>
                                    @foreach($vehicles ?? [] as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $transportation->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="driver_name">Driver Name</label>
                                <input type="text" name="driver_name" id="driver_name" class="form-control @error('driver_name') is-invalid @enderror" 
                                       value="{{ old('driver_name', $transportation->driver_name) }}"
                                       placeholder="e.g. John Kamau">
                                @error('driver_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="driver_contact">Driver Contact</label>
                                <input type="text" name="driver_contact" id="driver_contact" class="form-control @error('driver_contact') is-invalid @enderror" 
                                       value="{{ old('driver_contact', $transportation->driver_contact) }}"
                                       placeholder="e.g. +254 700 000 000">
                                @error('driver_contact')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="temperature_maintained">Temperature Maintained (°C)</label>
                                <input type="number" step="0.1" name="temperature_maintained" id="temperature_maintained" class="form-control @error('temperature_maintained') is-invalid @enderror" 
                                       value="{{ old('temperature_maintained', $transportation->temperature_maintained) }}"
                                       placeholder="e.g. 4.0">
                                @error('temperature_maintained')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cost & Additional Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dollar-sign mr-2"></i>
                        Cost & Additional Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fuel_cost">Fuel Cost ($)</label>
                                <input type="number" step="0.01" min="0" name="fuel_cost" id="fuel_cost" class="form-control @error('fuel_cost') is-invalid @enderror" 
                                       value="{{ old('fuel_cost', $transportation->fuel_cost) }}"
                                       placeholder="e.g. 25.50">
                                @error('fuel_cost')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="other_costs">Other Costs ($)</label>
                                <input type="number" step="0.01" min="0" name="other_costs" id="other_costs" class="form-control @error('other_costs') is-invalid @enderror" 
                                       value="{{ old('other_costs', $transportation->other_costs) }}"
                                       placeholder="e.g. 10.00">
                                @error('other_costs')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Transportation Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Enter any notes about this transportation...">{{ old('notes', $transportation->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transportation Summary -->
        <div class="col-lg-4">
            <!-- Transportation Information Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Transportation Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Route:</span>
                            <span class="font-weight-bold">{{ $transportation->route }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Date:</span>
                            <span class="font-weight-bold">{{ $transportation->transport_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Quantity:</span>
                            <span class="font-weight-bold">{{ number_format($transportation->quantity_transported, 2) }}L</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $transportation->status == 'delivered' ? 'success' : ($transportation->status == 'in_transit' ? 'primary' : ($transportation->status == 'scheduled' ? 'info' : 'danger')) }}">
                                {{ ucfirst(str_replace('_', ' ', $transportation->status)) }}
                            </span>
                        </div>
                        @if($transportation->distance_km)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Distance:</span>
                            <span class="font-weight-bold">{{ $transportation->distance_km }} KM</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Cost Summary -->
            @if($transportation->fuel_cost || $transportation->other_costs)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Cost Summary</h3>
                </div>
                <div class="card-body">
                    <div class="cost-summary">
                        @if($transportation->fuel_cost)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Fuel Cost:</span>
                            <span class="font-weight-bold">${{ number_format($transportation->fuel_cost, 2) }}</span>
                        </div>
                        @endif
                        @if($transportation->other_costs)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Other Costs:</span>
                            <span class="font-weight-bold">${{ number_format($transportation->other_costs, 2) }}</span>
                        </div>
                        @endif
                        @if($transportation->fuel_cost || $transportation->other_costs)
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Total Cost:</span>
                            <span class="font-weight-bold text-success">${{ number_format(($transportation->fuel_cost ?? 0) + ($transportation->other_costs ?? 0), 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Vehicle Information -->
            @if($transportation->vehicle || $transportation->driver_name)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Vehicle Details</h3>
                </div>
                <div class="card-body">
                    <div class="vehicle-info">
                        @if($transportation->vehicle)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vehicle:</span>
                            <span class="font-weight-bold">{{ $transportation->vehicle->registration_number }}</span>
                        </div>
                        @endif
                        @if($transportation->driver_name)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Driver:</span>
                            <span class="font-weight-bold">{{ $transportation->driver_name }}</span>
                        </div>
                        @endif
                        @if($transportation->driver_contact)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Contact:</span>
                            <span class="font-weight-bold">{{ $transportation->driver_contact }}</span>
                        </div>
                        @endif
                        @if($transportation->temperature_maintained)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Temperature:</span>
                            <span class="font-weight-bold">{{ $transportation->temperature_maintained }}°C</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('milk-transportations.transportations.show', $transportation) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Transportation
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

.info-summary, .cost-summary, .vehicle-info {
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

// Auto-calculate total cost
function calculateTotalCost() {
    const fuelCost = parseFloat($('#fuel_cost').val()) || 0;
    const otherCosts = parseFloat($('#other_costs').val()) || 0;
    const totalCost = fuelCost + otherCosts;
    
    // Update the display in the cost summary if it exists
    if ($('.cost-summary').length) {
        $('.cost-summary .text-success').text('$' + totalCost.toFixed(2));
    }
}

// Calculate total on cost input changes
$('#fuel_cost, #other_costs').on('input', calculateTotalCost);

// Initialize on page load
$(document).ready(function() {
    calculateTotalCost();
});
</script>
@stop
