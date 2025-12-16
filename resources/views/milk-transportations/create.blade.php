@extends('layouts.dashboard')

@section('title', 'Schedule Milk Transportation')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-plus mr-2"></i>Schedule Milk Transportation</h1>
            <p class="text-muted mb-0">Plan and organize milk collection and delivery routes</p>
        </div>
        <div>
            <a href="{{ route('milk-transportations.transportations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Transportation
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-transportations.transportations.store') }}" method="POST" class="needs-validation" novalidate>
    @csrf
    <div class="row">
        <!-- Transportation Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck mr-2"></i>
                        Transportation Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vehicle_id">Vehicle <span class="text-danger">*</span></label>
                                <select class="form-control" id="vehicle_id" name="vehicle_id" required>
                                    <option value="">Select Vehicle</option>
                                    @foreach($vehicles ?? [] as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->make }} {{ $vehicle->model }} - {{ $vehicle->license_plate }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a vehicle.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="driver_id">Driver <span class="text-danger">*</span></label>
                                <select class="form-control" id="driver_id" name="driver_id" required>
                                    <option value="">Select Driver</option>
                                    @foreach($drivers ?? [] as $driver)
                                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->first_name }} {{ $driver->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a driver.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="transportation_date">Transportation Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="transportation_date" name="transportation_date" 
                                       value="{{ old('transportation_date', date('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select transportation date.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="departure_time">Departure Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="departure_time" name="departure_time" 
                                       value="{{ old('departure_time', '05:00') }}" required>
                                <div class="invalid-feedback">Please select departure time.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="expected_return_time">Expected Return</label>
                                <input type="time" class="form-control" id="expected_return_time" name="expected_return_time" 
                                       value="{{ old('expected_return_time', '14:00') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="route_name">Route Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="route_name" name="route_name" 
                                       value="{{ old('route_name') }}" required
                                       placeholder="e.g. North District Route">
                                <div class="invalid-feedback">Please enter route name.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_distance">Total Distance (km)</label>
                                <input type="number" class="form-control" id="total_distance" name="total_distance" 
                                       value="{{ old('total_distance') }}" step="0.1"
                                       placeholder="e.g. 45.5">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="route_description">Route Description</label>
                                <textarea class="form-control" id="route_description" name="route_description" rows="3" 
                                          placeholder="Describe the collection route, stops, and any special instructions...">{{ old('route_description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Collection Points -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            Collection Points
                        </h3>
                        <button type="button" class="btn btn-success btn-sm" onclick="addCollectionPoint()">
                            <i class="fas fa-plus mr-1"></i>Add Point
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="collectionPoints">
                        <div class="collection-point" data-index="0">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Location <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="collection_points[0][location]" 
                                               placeholder="e.g. Farm A - Collection Center" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Expected Quantity (L)</label>
                                        <input type="number" class="form-control quantity-input" name="collection_points[0][expected_quantity]" 
                                               placeholder="e.g. 150" step="0.1" onchange="updateCapacity()">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Arrival Time</label>
                                        <input type="time" class="form-control" name="collection_points[0][arrival_time]" 
                                               value="06:00">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-block" onclick="removeCollectionPoint(0)" style="display: none;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="col-lg-4">
            <!-- Capacity Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Capacity Planning</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="vehicle_capacity">Vehicle Capacity (L)</label>
                        <input type="number" class="form-control" id="vehicle_capacity" name="vehicle_capacity" 
                               value="{{ old('vehicle_capacity', '500') }}" readonly>
                        <small class="text-muted">Auto-filled from vehicle data</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="expected_load">Expected Load (L)</label>
                        <input type="number" class="form-control" id="expected_load" name="expected_load" 
                               value="{{ old('expected_load') }}" step="0.1" readonly>
                        <small class="text-muted">Calculated from collection points</small>
                    </div>

                    <div class="capacity-indicator">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Capacity Usage</span>
                            <span class="font-weight-bold" id="capacityPercentage">0%</span>
                        </div>
                        <div class="progress mb-2" style="height: 10px;">
                            <div class="progress-bar" id="capacityBar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted" id="capacityStatus">Capacity available</small>
                    </div>
                </div>
            </div>

            <!-- Cost Estimation -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Cost Estimation</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="fuel_cost_per_km">Fuel Cost per KM ($)</label>
                        <input type="number" class="form-control" id="fuel_cost_per_km" name="fuel_cost_per_km" 
                               value="{{ old('fuel_cost_per_km', '0.15') }}" step="0.01" onchange="updateCostEstimation()">
                    </div>

                    <div class="cost-breakdown">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Estimated Fuel Cost:</span>
                            <span class="font-weight-bold" id="estimatedFuelCost">$0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Driver Cost:</span>
                            <span class="font-weight-bold" id="estimatedDriverCost">$50.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Total Estimated Cost:</span>
                            <span class="font-weight-bold text-primary" id="totalEstimatedCost">$50.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status & Priority -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Status & Priority</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="priority">Priority Level</label>
                        <select class="form-control" id="priority" name="priority">
                            <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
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
                        <a href="{{ route('milk-transportations.transportations.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Schedule Transportation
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
.collection-point:not(:first-child) {
    border-top: 1px solid #dee2e6;
    padding-top: 1rem;
    margin-top: 1rem;
}

.capacity-indicator .progress-bar {
    transition: width 0.3s ease;
}

.cost-breakdown {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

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
</style>
@stop

@section('js')
<script>
let collectionPointIndex = 1;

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

// Add collection point
function addCollectionPoint() {
    const container = document.getElementById('collectionPoints');
    const newPoint = document.createElement('div');
    newPoint.className = 'collection-point';
    newPoint.setAttribute('data-index', collectionPointIndex);
    
    newPoint.innerHTML = '<div class="row">' +
        '<div class="col-md-4">' +
            '<div class="form-group">' +
                '<label>Location <span class="text-danger">*</span></label>' +
                '<input type="text" class="form-control" name="collection_points[' + collectionPointIndex + '][location]" ' +
                       'placeholder="e.g. Farm B - Collection Center" required>' +
            '</div>' +
        '</div>' +
        '<div class="col-md-3">' +
            '<div class="form-group">' +
                '<label>Expected Quantity (L)</label>' +
                '<input type="number" class="form-control quantity-input" name="collection_points[' + collectionPointIndex + '][expected_quantity]" ' +
                       'placeholder="e.g. 200" step="0.1" onchange="updateCapacity()">' +
            '</div>' +
        '</div>' +
        '<div class="col-md-3">' +
            '<div class="form-group">' +
                '<label>Arrival Time</label>' +
                '<input type="time" class="form-control" name="collection_points[' + collectionPointIndex + '][arrival_time]" ' +
                       'value="' + getNextArrivalTime() + '">' +
            '</div>' +
        '</div>' +
        '<div class="col-md-2">' +
            '<div class="form-group">' +
                '<label>&nbsp;</label>' +
                '<button type="button" class="btn btn-outline-danger btn-sm btn-block" onclick="removeCollectionPoint(' + collectionPointIndex + ')">' +
                    '<i class="fas fa-trash"></i>' +
                '</button>' +
            '</div>' +
        '</div>' +
    '</div>';
    
    container.appendChild(newPoint);
    collectionPointIndex++;
    
    // Show remove button for first point if more than one exists
    const firstRemoveBtn = container.querySelector('[data-index="0"] button');
    if (firstRemoveBtn) {
        firstRemoveBtn.style.display = 'block';
    }
    
    updateCapacity();
}

// Remove collection point
function removeCollectionPoint(index) {
    const point = document.querySelector('[data-index="' + index + '"]');
    if (point) {
        point.remove();
        updateCapacity();
        
        // Hide remove button for first point if only one exists
        const remainingPoints = document.querySelectorAll('.collection-point');
        if (remainingPoints.length === 1) {
            const firstRemoveBtn = remainingPoints[0].querySelector('button');
            if (firstRemoveBtn) {
                firstRemoveBtn.style.display = 'none';
            }
        }
    }
}

// Get next arrival time (30 minutes after the last one)
function getNextArrivalTime() {
    const timeInputs = document.querySelectorAll('input[name*="[arrival_time]"]');
    if (timeInputs.length === 0) return '06:30';
    
    const lastTime = timeInputs[timeInputs.length - 1].value;
    if (!lastTime) return '06:30';
    
    const timeParts = lastTime.split(':').map(Number);
    const hours = timeParts[0];
    const minutes = timeParts[1];
    
    const nextMinutes = minutes + 30;
    const nextHours = hours + Math.floor(nextMinutes / 60);
    const finalMinutes = nextMinutes % 60;
    
    return String(nextHours).padStart(2, '0') + ':' + String(finalMinutes).padStart(2, '0');
}

// Update capacity calculations
function updateCapacity() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const vehicleCapacity = parseFloat(document.getElementById('vehicle_capacity').value) || 500;
    
    let totalExpected = 0;
    quantityInputs.forEach(function(input) {
        totalExpected += parseFloat(input.value) || 0;
    });
    
    document.getElementById('expected_load').value = totalExpected.toFixed(1);
    
    const percentage = (totalExpected / vehicleCapacity) * 100;
    const capacityBar = document.getElementById('capacityBar');
    const capacityPercentage = document.getElementById('capacityPercentage');
    const capacityStatus = document.getElementById('capacityStatus');
    
    capacityBar.style.width = Math.min(percentage, 100) + '%';
    capacityPercentage.textContent = percentage.toFixed(1) + '%';
    
    if (percentage > 100) {
        capacityBar.className = 'progress-bar bg-danger';
        capacityStatus.textContent = 'Over capacity!';
        capacityStatus.className = 'text-danger';
    } else if (percentage > 80) {
        capacityBar.className = 'progress-bar bg-warning';
        capacityStatus.textContent = 'Near capacity';
        capacityStatus.className = 'text-warning';
    } else {
        capacityBar.className = 'progress-bar bg-success';
        capacityStatus.textContent = 'Capacity available';
        capacityStatus.className = 'text-muted';
    }
    
    updateCostEstimation();
}

// Update cost estimation
function updateCostEstimation() {
    const distance = parseFloat(document.getElementById('total_distance').value) || 0;
    const fuelCostPerKm = parseFloat(document.getElementById('fuel_cost_per_km').value) || 0.15;
    const driverCost = 50; // Fixed driver cost
    
    const fuelCost = distance * fuelCostPerKm;
    const totalCost = fuelCost + driverCost;
    
    document.getElementById('estimatedFuelCost').textContent = '$' + fuelCost.toFixed(2);
    document.getElementById('estimatedDriverCost').textContent = '$' + driverCost.toFixed(2);
    document.getElementById('totalEstimatedCost').textContent = '$' + totalCost.toFixed(2);
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('total_distance').addEventListener('input', updateCostEstimation);
    document.getElementById('fuel_cost_per_km').addEventListener('input', updateCostEstimation);
    
    // Initialize calculations
    updateCapacity();
    updateCostEstimation();
});
</script>
@stop
