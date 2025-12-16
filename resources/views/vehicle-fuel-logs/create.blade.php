@extends('layouts.dashboard')

@section('title', 'Add Fuel Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-gas-pump mr-2"></i>Add Fuel Record</h1>
            <p class="text-muted mb-0">Record fuel consumption and costs for comprehensive fleet management</p>
        </div>
        <div>
            <a href="{{ route('vehicle-fuel-logs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Fuel Logs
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
                    <i class="fas fa-car"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Vehicles</span>
                    <span class="info-box-number">{{ $totalVehicles ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-car"></i> Fleet ready
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tachometer-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Fuel Efficiency</span>
                    <span class="info-box-number">{{ $avgEfficiency ?? '12.5' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> km/L fleet average
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Fuel Cost</span>
                    <span class="info-box-number">{{ $monthlyFuelCost ?? '$2.4K' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-chart-line"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Record Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Fuel Record Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-gas-pump mr-1"></i>
                        Fuel Record Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle-fuel-logs.store') }}" method="POST" id="fuelForm">
                        @csrf
                        
                        <!-- Basic Fuel Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vehicle_id"><i class="fas fa-car mr-1"></i>Vehicle <span class="text-danger">*</span></label>
                                            <select name="vehicle_id" id="vehicle_id" class="form-control @error('vehicle_id') is-invalid @enderror" required onchange="loadVehicleInfo()">
                                                <option value="">Select Vehicle</option>
                                                @foreach($vehicles ?? [] as $vehicle)
                                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                                        {{ $vehicle->make }} {{ $vehicle->model }} - {{ $vehicle->registration_number ?? $vehicle->license_plate }}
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
                                            <label for="fuel_date"><i class="fas fa-calendar mr-1"></i>Fuel Date <span class="text-danger">*</span></label>
                                            <input type="date" name="fuel_date" id="fuel_date" class="form-control @error('fuel_date') is-invalid @enderror" value="{{ old('fuel_date', date('Y-m-d')) }}" required>
                                            @error('fuel_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="fuel_type"><i class="fas fa-tint mr-1"></i>Fuel Type <span class="text-danger">*</span></label>
                                            <select name="fuel_type" id="fuel_type" class="form-control @error('fuel_type') is-invalid @enderror" required>
                                                <option value="">Select Fuel Type</option>
                                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol/Gasoline</option>
                                                <option value="other" {{ old('fuel_type') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('fuel_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="station_name"><i class="fas fa-map-marker-alt mr-1"></i>Fuel Station</label>
                                            <input type="text" name="station_name" id="station_name" class="form-control @error('station_name') is-invalid @enderror" value="{{ old('station_name') }}" placeholder="e.g., Shell, BP, Total, Kenol">
                                            @error('station_name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fuel & Cost Details -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-calculator mr-2 text-success"></i>Fuel & Cost Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fuel_amount"><i class="fas fa-gas-pump mr-1"></i>Fuel Amount (Liters) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" name="fuel_amount" id="fuel_amount" class="form-control @error('fuel_amount') is-invalid @enderror" value="{{ old('fuel_amount') }}" placeholder="45.75" required onchange="calculateTotalCost(); calculateFuelEfficiency();">
                                            @error('fuel_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="cost_per_liter"><i class="fas fa-money-bill mr-1"></i>Cost per Liter (KSh) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" name="cost_per_liter" id="cost_per_liter" class="form-control @error('cost_per_liter') is-invalid @enderror" value="{{ old('cost_per_liter') }}" placeholder="140.50" required onchange="calculateTotalCost()">
                                            @error('cost_per_liter')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="total_cost"><i class="fas fa-receipt mr-1"></i>Total Cost (KSh)</label>
                                            <input type="number" step="0.01" name="total_cost" id="total_cost" class="form-control @error('total_cost') is-invalid @enderror" value="{{ old('total_cost') }}" readonly placeholder="Auto-calculated">
                                            <small class="text-muted">Automatically calculated</small>
                                            @error('total_cost')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Odometer & Efficiency -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-tachometer-alt mr-2 text-warning"></i>Odometer & Efficiency Tracking
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="odometer_reading"><i class="fas fa-tachometer-alt mr-1"></i>Current Odometer Reading (km) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.1" min="0" name="odometer_reading" id="odometer_reading" class="form-control @error('odometer_reading') is-invalid @enderror" value="{{ old('odometer_reading') }}" placeholder="15000.5" required onchange="calculateFuelEfficiency()">
                                            @error('odometer_reading')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="previous_odometer"><i class="fas fa-backward mr-1"></i>Previous Odometer Reading (km)</label>
                                            <input type="number" step="0.1" name="previous_odometer" id="previous_odometer" class="form-control @error('previous_odometer') is-invalid @enderror" value="{{ old('previous_odometer') }}" placeholder="14500.0" onchange="calculateFuelEfficiency()">
                                            <small class="text-muted">For fuel efficiency calculation</small>
                                            @error('previous_odometer')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="fuel_efficiency"><i class="fas fa-chart-line mr-1"></i>Fuel Efficiency (km/L)</label>
                                            <input type="number" step="0.01" name="fuel_efficiency" id="fuel_efficiency" class="form-control @error('fuel_efficiency') is-invalid @enderror" value="{{ old('fuel_efficiency') }}" readonly placeholder="Auto-calculated">
                                            <small class="text-muted">Automatically calculated if previous reading provided</small>
                                            @error('fuel_efficiency')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="distance_traveled"><i class="fas fa-road mr-1"></i>Distance Traveled (km)</label>
                                            <input type="number" step="0.1" name="distance_traveled" id="distance_traveled" class="form-control @error('distance_traveled') is-invalid @enderror" value="{{ old('distance_traveled') }}" readonly placeholder="Auto-calculated">
                                            <small class="text-muted">Automatically calculated</small>
                                            @error('distance_traveled')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment & Driver Information -->
                        <div class="card border-secondary mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-credit-card mr-2 text-secondary"></i>Payment & Driver Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_method"><i class="fas fa-credit-card mr-1"></i>Payment Method</label>
                                            <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror">
                                                <option value="">Select Payment Method</option>
                                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                                                <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                                <option value="fuel_card" {{ old('payment_method') == 'fuel_card' ? 'selected' : '' }}>Fleet/Fuel Card</option>
                                                <option value="account" {{ old('payment_method') == 'account' ? 'selected' : '' }}>Company Account</option>
                                            </select>
                                            @error('payment_method')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="receipt_number"><i class="fas fa-receipt mr-1"></i>Receipt/Invoice Number</label>
                                            <input type="text" name="receipt_number" id="receipt_number" class="form-control @error('receipt_number') is-invalid @enderror" value="{{ old('receipt_number') }}" placeholder="Receipt or invoice number">
                                            @error('receipt_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="driver_name"><i class="fas fa-user mr-1"></i>Driver Name</label>
                                            <input type="text" name="driver_name" id="driver_name" class="form-control @error('driver_name') is-invalid @enderror" value="{{ old('driver_name') }}" placeholder="Driver who fueled the vehicle">
                                            @error('driver_name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="fuel_time"><i class="fas fa-clock mr-1"></i>Fuel Time</label>
                                            <input type="time" name="fuel_time" id="fuel_time" class="form-control @error('fuel_time') is-invalid @enderror" value="{{ old('fuel_time') }}">
                                            @error('fuel_time')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional notes about the fuel purchase, vehicle condition, or trip details">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Fuel Record
                                        </button>
                                        <a href="{{ route('vehicle-fuel-logs.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Fuel Calculator -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Fuel Calculator
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="fuelCalculator" class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-primary">Total Cost</h5>
                                <div id="calculatedCost" class="display-4 text-success">KSh 0.00</div>
                                <small class="text-muted">Fuel amount × Price per liter</small>
                            </div>
                        </div>
                        <div class="progress mt-3">
                            <div id="costProgress" class="progress-bar bg-success" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">vs. Average fill-up cost</small>
                    </div>
                    
                    <div class="alert alert-info alert-sm mt-3">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Fuel Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Keep receipts for expense tracking</li>
                            <li>Monitor fuel efficiency trends</li>
                            <li>Record accurate odometer readings</li>
                            <li>Note any vehicle performance issues</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Efficiency Tracker -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Efficiency Tracker
                    </h3>
                </div>
                <div class="card-body">
                    <div id="efficiencyTracker" class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-info">Fuel Efficiency</h5>
                                <div id="calculatedEfficiency" class="display-4 text-warning">0.0</div>
                                <small class="text-muted">km per liter</small>
                            </div>
                        </div>
                        <div class="progress mt-3">
                            <div id="efficiencyProgress" class="progress-bar bg-warning" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">vs. Vehicle average efficiency</small>
                    </div>
                    
                    <div class="alert alert-warning alert-sm mt-3">
                        <h6><i class="fas fa-exclamation-triangle mr-2"></i>Efficiency Guidelines</h6>
                        <ul class="mb-0 pl-3">
                            <li>Good: >15 km/L (petrol)</li>
                            <li>Average: 10-15 km/L</li>
                            <li>Poor: <10 km/L (check maintenance)</li>
                            <li>Diesel typically 20-30% better</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="fuel-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="estimateFuelCost()">
                            <i class="fas fa-calculator mr-2"></i>Estimate Fuel Cost
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="checkEfficiency()">
                            <i class="fas fa-tachometer-alt mr-2"></i>Check Efficiency
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="viewFuelHistory()">
                            <i class="fas fa-history mr-2"></i>View Fuel History
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewFuelRecord()">
                            <i class="fas fa-eye mr-2"></i>Preview Record
                        </button>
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
.fuel-actions {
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

.card.border-success {
    border: 2px solid #28a745 !important;
}

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.card.border-secondary {
    border: 2px solid #6c757d !important;
}

#fuelCalculator .display-4, #efficiencyTracker .display-4 {
    font-size: 2.5rem;
    font-weight: 600;
}

.progress {
    height: 8px;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-calculate on page load if values exist
    calculateTotalCost();
    calculateFuelEfficiency();
});

function calculateTotalCost() {
    var fuelAmount = parseFloat(document.getElementById('fuel_amount').value) || 0;
    var costPerLiter = parseFloat(document.getElementById('cost_per_liter').value) || 0;
    
    if (fuelAmount > 0 && costPerLiter > 0) {
        var totalCost = fuelAmount * costPerLiter;
        document.getElementById('total_cost').value = totalCost.toFixed(2);
        
        // Update calculator display
        updateFuelCalculator(totalCost);
        
        // Show cost feedback
        var $group = $('#total_cost').closest('.form-group');
        $group.find('.cost-alert').remove();
        $group.append('<div class="alert alert-success alert-sm mt-2 cost-alert"><i class="fas fa-check-circle"></i> Cost: KSh ' + totalCost.toFixed(2) + '</div>');
    } else {
        document.getElementById('total_cost').value = '';
        updateFuelCalculator(0);
    }
}

function calculateFuelEfficiency() {
    var currentOdometer = parseFloat(document.getElementById('odometer_reading').value) || 0;
    var previousOdometer = parseFloat(document.getElementById('previous_odometer').value) || 0;
    var fuelAmount = parseFloat(document.getElementById('fuel_amount').value) || 0;
    
    if (currentOdometer > previousOdometer && fuelAmount > 0) {
        var distance = currentOdometer - previousOdometer;
        var efficiency = distance / fuelAmount;
        
        document.getElementById('fuel_efficiency').value = efficiency.toFixed(2);
        document.getElementById('distance_traveled').value = distance.toFixed(1);
        
        // Update efficiency display
        updateEfficiencyTracker(efficiency);
        
        // Show efficiency feedback
        var $group = $('#fuel_efficiency').closest('.form-group');
        $group.find('.efficiency-alert').remove();
        
        var efficiencyClass = 'success';
        var efficiencyMessage = 'Good efficiency';
        
        if (efficiency < 10) {
            efficiencyClass = 'danger';
            efficiencyMessage = 'Poor efficiency - check maintenance';
        } else if (efficiency < 15) {
            efficiencyClass = 'warning';
            efficiencyMessage = 'Average efficiency';
        }
        
        $group.append('<div class="alert alert-' + efficiencyClass + ' alert-sm mt-2 efficiency-alert"><i class="fas fa-tachometer-alt"></i> ' + efficiencyMessage + ' (' + efficiency.toFixed(2) + ' km/L)</div>');
    } else {
        document.getElementById('fuel_efficiency').value = '';
        document.getElementById('distance_traveled').value = '';
        updateEfficiencyTracker(0);
    }
}

function updateFuelCalculator(totalCost) {
    var calculatedCostDiv = document.getElementById('calculatedCost');
    var progressBar = document.getElementById('costProgress');
    
    calculatedCostDiv.textContent = 'KSh ' + totalCost.toFixed(2);
    
    // Assume average fill-up cost is KSh 5000 for progress calculation
    var averageCost = 5000;
    var percentage = Math.min((totalCost / averageCost) * 100, 100);
    
    progressBar.style.width = percentage + '%';
    
    // Change color based on cost
    progressBar.className = 'progress-bar';
    if (percentage <= 60) {
        progressBar.classList.add('bg-success');
    } else if (percentage <= 80) {
        progressBar.classList.add('bg-warning');
    } else {
        progressBar.classList.add('bg-danger');
    }
}

function updateEfficiencyTracker(efficiency) {
    var calculatedEfficiencyDiv = document.getElementById('calculatedEfficiency');
    var progressBar = document.getElementById('efficiencyProgress');
    
    calculatedEfficiencyDiv.textContent = efficiency.toFixed(1);
    
    // Assume good efficiency is 15 km/L for progress calculation
    var goodEfficiency = 15;
    var percentage = Math.min((efficiency / goodEfficiency) * 100, 100);
    
    progressBar.style.width = percentage + '%';
    
    // Change color based on efficiency
    progressBar.className = 'progress-bar';
    if (percentage >= 80) {
        progressBar.classList.add('bg-success');
    } else if (percentage >= 60) {
        progressBar.classList.add('bg-warning');
    } else {
        progressBar.classList.add('bg-danger');
    }
}

function loadVehicleInfo() {
    var vehicleSelect = document.getElementById('vehicle_id');
    
    if (vehicleSelect.value) {
        // In a real application, you would fetch the last fuel record via AJAX
        // For now, we'll just clear the fields
        document.getElementById('previous_odometer').value = '';
        document.getElementById('fuel_efficiency').value = '';
        document.getElementById('distance_traveled').value = '';
        
        // You could also pre-fill fuel type based on vehicle data
        console.log('Loading vehicle info for:', vehicleSelect.value);
    }
}

function estimateFuelCost() {
    var vehicleSelect = document.getElementById('vehicle_id');
    var fuelAmount = parseFloat(document.getElementById('fuel_amount').value) || 0;
    
    if (!vehicleSelect.value) {
        alert('Please select a vehicle first.');
        return;
    }
    
    if (fuelAmount <= 0) {
        alert('Please enter a fuel amount first.');
        return;
    }
    
    // Simulate cost estimation based on current fuel prices
    var estimatedCostPerLiter = 140; // Base estimate
    var totalEstimatedCost = fuelAmount * estimatedCostPerLiter;
    
    var estimate = `
FUEL COST ESTIMATION:

Vehicle: ${vehicleSelect.options[vehicleSelect.selectedIndex].text}
Fuel Amount: ${fuelAmount} liters
Estimated Cost/Liter: KSh ${estimatedCostPerLiter}
Total Estimated Cost: KSh ${totalEstimatedCost.toFixed(2)}

Note: This is an estimate based on average fuel prices.
Actual cost may vary by station and fuel type.`;
    
    alert(estimate);
    
    // Auto-fill the cost per liter field with estimate
    if (!document.getElementById('cost_per_liter').value) {
        document.getElementById('cost_per_liter').value = estimatedCostPerLiter.toFixed(2);
        calculateTotalCost();
    }
}

function checkEfficiency() {
    var vehicleSelect = document.getElementById('vehicle_id');
    var efficiency = parseFloat(document.getElementById('fuel_efficiency').value) || 0;
    
    if (!vehicleSelect.value) {
        alert('Please select a vehicle first.');
        return;
    }
    
    var efficiencyInfo = `
FUEL EFFICIENCY CHECK:

Vehicle: ${vehicleSelect.options[vehicleSelect.selectedIndex].text}
Current Efficiency: ${efficiency.toFixed(2)} km/L

EFFICIENCY BENCHMARKS:

🟢 EXCELLENT (>20 km/L):
• Very fuel efficient
• Well maintained vehicle
• Economic driving

🟡 GOOD (15-20 km/L):
• Above average efficiency
• Normal performance
• Regular maintenance recommended

🟠 AVERAGE (10-15 km/L):
• Standard efficiency
• Consider maintenance check
• Monitor driving habits

🔴 POOR (<10 km/L):
• Below average efficiency
• Immediate maintenance needed
• Check engine, tires, alignment

TIPS FOR BETTER EFFICIENCY:
• Regular maintenance
• Proper tire pressure
• Smooth driving
• Remove excess weight`;
    
    alert(efficiencyInfo);
}

function viewFuelHistory() {
    var vehicleSelect = document.getElementById('vehicle_id');
    
    if (!vehicleSelect.value) {
        alert('Please select a vehicle to view its fuel history.');
        return;
    }
    
    // In a real application, this would redirect to the fuel history page
    var vehicleName = vehicleSelect.options[vehicleSelect.selectedIndex].text;
    alert('Redirecting to fuel history for: ' + vehicleName + '\n\nThis would show:\n• Previous fuel records\n• Efficiency trends\n• Cost analysis\n• Usage patterns');
}

function previewFuelRecord() {
    var vehicleSelect = document.getElementById('vehicle_id');
    var fuelDate = document.getElementById('fuel_date').value;
    var fuelType = document.getElementById('fuel_type').value;
    var fuelAmount = document.getElementById('fuel_amount').value;
    var costPerLiter = document.getElementById('cost_per_liter').value;
    var totalCost = document.getElementById('total_cost').value;
    var odometerReading = document.getElementById('odometer_reading').value;
    var efficiency = document.getElementById('fuel_efficiency').value;
    var stationName = document.getElementById('station_name').value;
    
    if (!vehicleSelect.value || !fuelDate || !fuelType || !fuelAmount || !costPerLiter || !odometerReading) {
        alert('Please fill in the required fields first.');
        return;
    }
    
    var preview = `
FUEL RECORD PREVIEW:

Vehicle: ${vehicleSelect.options[vehicleSelect.selectedIndex].text}
Date: ${fuelDate}
Fuel Type: ${fuelType.replace('_', ' ').toUpperCase()}

FUEL DETAILS:
Amount: ${fuelAmount} liters
Cost per Liter: KSh ${costPerLiter}
Total Cost: KSh ${totalCost || 'Not calculated'}
Station: ${stationName || 'Not specified'}

ODOMETER & EFFICIENCY:
Current Reading: ${odometerReading} km
Distance Traveled: ${document.getElementById('distance_traveled').value || 'Not calculated'} km
Fuel Efficiency: ${efficiency || 'Not calculated'} km/L

PAYMENT:
Method: ${document.getElementById('payment_method').value || 'Not specified'}
Receipt: ${document.getElementById('receipt_number').value || 'Not provided'}
Driver: ${document.getElementById('driver_name').value || 'Not specified'}

This fuel record will be saved to the database for tracking and analysis.`;
    
    alert(preview);
}

// Event listeners for auto-calculations
document.getElementById('fuel_amount').addEventListener('input', function() {
    calculateTotalCost();
    calculateFuelEfficiency();
});

document.getElementById('cost_per_liter').addEventListener('input', calculateTotalCost);
document.getElementById('odometer_reading').addEventListener('input', calculateFuelEfficiency);
document.getElementById('previous_odometer').addEventListener('input', calculateFuelEfficiency);

// Form validation
document.getElementById('fuelForm').addEventListener('submit', function(e) {
    var requiredFields = ['vehicle_id', 'fuel_date', 'fuel_type', 'fuel_amount', 'cost_per_liter', 'odometer_reading'];
    var isValid = true;
    var errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        var field = document.getElementById(fieldId);
        if (!field.value) {
            var label = field.previousElementSibling ? field.previousElementSibling.textContent.replace('*', '').trim() : fieldId;
            errorMessages.push('Please fill in ' + label);
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Validate fuel amount is positive
    var fuelAmount = parseFloat(document.getElementById('fuel_amount').value || 0);
    if (fuelAmount <= 0) {
        errorMessages.push('Fuel amount must be greater than zero');
        document.getElementById('fuel_amount').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate cost per liter is positive
    var costPerLiter = parseFloat(document.getElementById('cost_per_liter').value || 0);
    if (costPerLiter <= 0) {
        errorMessages.push('Cost per liter must be greater than zero');
        document.getElementById('cost_per_liter').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate odometer reading is positive
    var odometerReading = parseFloat(document.getElementById('odometer_reading').value || 0);
    if (odometerReading <= 0) {
        errorMessages.push('Odometer reading must be greater than zero');
        document.getElementById('odometer_reading').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate date is not in future
    var fuelDate = new Date(document.getElementById('fuel_date').value);
    var today = new Date();
    
    if (fuelDate > today) {
        errorMessages.push('Fuel date cannot be in the future');
        document.getElementById('fuel_date').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate odometer readings
    var previousOdometer = parseFloat(document.getElementById('previous_odometer').value || 0);
    if (previousOdometer > 0 && odometerReading <= previousOdometer) {
        errorMessages.push('Current odometer reading must be greater than previous reading');
        document.getElementById('odometer_reading').classList.add('is-invalid');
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
        
        // Remove existing error alerts
        document.querySelectorAll('.alert-danger').forEach(function(alert) {
            alert.remove();
        });
        
        // Add new alert at top of content
        var content = document.querySelector('.content');
        if (content) {
            content.insertAdjacentHTML('afterbegin', errorHtml);
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        return false;
    }
    
    return true;
});
</script>
@stop
