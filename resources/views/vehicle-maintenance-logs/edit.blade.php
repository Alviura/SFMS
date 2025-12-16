@extends('layouts.dashboard')

@section('title', 'Edit Maintenance Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Maintenance Record</h1>
            <p class="text-muted mb-0">Update comprehensive vehicle maintenance activities for fleet management</p>
        </div>
        <div>
            <a href="{{ route('vehicle-maintenance-logs.show', $vehicleMaintenanceLog) }}" class="btn btn-secondary">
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
                    <i class="fas fa-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Editing Record</span>
                    <span class="info-box-number">#{{ $vehicleMaintenanceLog->id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-edit"></i> Update mode
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Cost</span>
                    <span class="info-box-number">{{ number_format($vehicleMaintenanceLog->total_cost ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min(($vehicleMaintenanceLog->total_cost ?? 0) / 10000 * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-money-bill-wave"></i> KSh
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Service Date</span>
                    <span class="info-box-number">{{ $vehicleMaintenanceLog->maintenance_date ? $vehicleMaintenanceLog->maintenance_date->format('d') : date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ $vehicleMaintenanceLog->maintenance_date ? $vehicleMaintenanceLog->maintenance_date->format('M Y') : date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $vehicleMaintenanceLog->status ?? 'completed';
                    $statusColor = $status == 'completed' ? 'success' : ($status == 'in_progress' ? 'info' : ($status == 'scheduled' ? 'warning' : 'secondary'));
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'completed' ? 'check-circle' : ($status == 'in_progress' ? 'clock' : ($status == 'scheduled' ? 'calendar' : 'times-circle')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'completed' ? '100' : ($status == 'in_progress' ? '75' : ($status == 'scheduled' ? '25' : '0')) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $statusColor }}">
                            <i class="fas fa-flag"></i> Current
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Maintenance Record Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools mr-1"></i>
                        Maintenance Record Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle-maintenance-logs.update', $vehicleMaintenanceLog) }}" method="POST" id="maintenanceForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Maintenance Information -->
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
                                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $vehicleMaintenanceLog->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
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
                                            <label for="service_date"><i class="fas fa-calendar mr-1"></i>Service Date <span class="text-danger">*</span></label>
                                            <input type="date" name="service_date" id="service_date" class="form-control @error('service_date') is-invalid @enderror" value="{{ old('service_date', $vehicleMaintenanceLog->maintenance_date ? $vehicleMaintenanceLog->maintenance_date->format('Y-m-d') : date('Y-m-d')) }}" required>
                                            @error('service_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="maintenance_type"><i class="fas fa-cogs mr-1"></i>Maintenance Type <span class="text-danger">*</span></label>
                                            <select name="maintenance_type" id="maintenance_type" class="form-control @error('maintenance_type') is-invalid @enderror" required onchange="updateMaintenanceInfo()">
                                                <option value="">Select Type</option>
                                                <option value="preventive" {{ old('maintenance_type', $vehicleMaintenanceLog->maintenance_type) == 'preventive' ? 'selected' : '' }}>Preventive</option>
                                                <option value="corrective" {{ old('maintenance_type', $vehicleMaintenanceLog->maintenance_type) == 'corrective' ? 'selected' : '' }}>Corrective</option>
                                                <option value="emergency" {{ old('maintenance_type', $vehicleMaintenanceLog->maintenance_type) == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                                <option value="inspection" {{ old('maintenance_type', $vehicleMaintenanceLog->maintenance_type) == 'inspection' ? 'selected' : '' }}>Inspection</option>
                                            </select>
                                            @error('maintenance_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required onchange="showStatusInfo()">
                                                <option value="scheduled" {{ old('status', $vehicleMaintenanceLog->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                                <option value="in_progress" {{ old('status', $vehicleMaintenanceLog->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="completed" {{ old('status', $vehicleMaintenanceLog->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ old('status', $vehicleMaintenanceLog->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Service Details -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-wrench mr-2 text-success"></i>Service Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="service_type"><i class="fas fa-list mr-1"></i>Service Type <span class="text-danger">*</span></label>
                                            <select name="service_type" id="service_type" class="form-control @error('service_type') is-invalid @enderror" required onchange="calculateNextService()">
                                                <option value="">Select Service</option>
                                                <option value="oil_change" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'oil_change' ? 'selected' : '' }}>Oil Change</option>
                                                <option value="tire_rotation" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'tire_rotation' ? 'selected' : '' }}>Tire Rotation</option>
                                                <option value="tire_replacement" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'tire_replacement' ? 'selected' : '' }}>Tire Replacement</option>
                                                <option value="brake_service" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'brake_service' ? 'selected' : '' }}>Brake Service</option>
                                                <option value="transmission" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'transmission' ? 'selected' : '' }}>Transmission Service</option>
                                                <option value="engine_repair" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'engine_repair' ? 'selected' : '' }}>Engine Repair</option>
                                                <option value="cooling_system" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'cooling_system' ? 'selected' : '' }}>Cooling System</option>
                                                <option value="electrical" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'electrical' ? 'selected' : '' }}>Electrical System</option>
                                                <option value="suspension" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'suspension' ? 'selected' : '' }}>Suspension</option>
                                                <option value="air_filter" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'air_filter' ? 'selected' : '' }}>Air Filter</option>
                                                <option value="fuel_filter" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'fuel_filter' ? 'selected' : '' }}>Fuel Filter</option>
                                                <option value="battery" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'battery' ? 'selected' : '' }}>Battery Service</option>
                                                <option value="other" {{ old('service_type', $vehicleMaintenanceLog->service_type) == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('service_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="service_provider"><i class="fas fa-building mr-1"></i>Service Provider</label>
                                            <input type="text" name="service_provider" id="service_provider" class="form-control @error('service_provider') is-invalid @enderror" value="{{ old('service_provider', $vehicleMaintenanceLog->service_provider) }}" placeholder="Garage, workshop, or mechanic name">
                                            @error('service_provider')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description"><i class="fas fa-clipboard-list mr-1"></i>Description <span class="text-danger">*</span></label>
                                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Detailed description of maintenance work performed or required" required>{{ old('description', $vehicleMaintenanceLog->description) }}</textarea>
                                            @error('description')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle & Cost Information -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-tachometer-alt mr-2 text-warning"></i>Vehicle & Cost Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="odometer_reading"><i class="fas fa-tachometer-alt mr-1"></i>Current Odometer (km)</label>
                                            <input type="number" step="0.1" min="0" name="odometer_reading" id="odometer_reading" class="form-control @error('odometer_reading') is-invalid @enderror" value="{{ old('odometer_reading', $vehicleMaintenanceLog->odometer_reading) }}" placeholder="Current mileage" onchange="calculateNextService()">
                                            @error('odometer_reading')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="labor_hours"><i class="fas fa-clock mr-1"></i>Labor Hours</label>
                                            <input type="number" step="0.5" min="0" name="labor_hours" id="labor_hours" class="form-control @error('labor_hours') is-invalid @enderror" value="{{ old('labor_hours', $vehicleMaintenanceLog->labor_hours) }}" placeholder="2.5" onchange="calculateTotalCost()">
                                            @error('labor_hours')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="labor_rate"><i class="fas fa-dollar-sign mr-1"></i>Labor Rate (KSh/hour)</label>
                                            <input type="number" step="0.01" min="0" name="labor_rate" id="labor_rate" class="form-control @error('labor_rate') is-invalid @enderror" value="{{ old('labor_rate', $vehicleMaintenanceLog->labor_rate ?? 500) }}" placeholder="500.00" onchange="calculateTotalCost()">
                                            @error('labor_rate')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="parts_cost"><i class="fas fa-cog mr-1"></i>Parts Cost (KSh)</label>
                                            <input type="number" step="0.01" min="0" name="parts_cost" id="parts_cost" class="form-control @error('parts_cost') is-invalid @enderror" value="{{ old('parts_cost', $vehicleMaintenanceLog->parts_cost) }}" placeholder="0.00" onchange="calculateTotalCost()">
                                            @error('parts_cost')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="other_costs"><i class="fas fa-receipt mr-1"></i>Other Costs (KSh)</label>
                                            <input type="number" step="0.01" min="0" name="other_costs" id="other_costs" class="form-control @error('other_costs') is-invalid @enderror" value="{{ old('other_costs', $vehicleMaintenanceLog->other_costs) }}" placeholder="0.00" onchange="calculateTotalCost()">
                                            @error('other_costs')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="total_cost"><i class="fas fa-calculator mr-1"></i>Total Cost (KSh)</label>
                                            <input type="number" step="0.01" name="total_cost" id="total_cost" class="form-control @error('total_cost') is-invalid @enderror" value="{{ old('total_cost', $vehicleMaintenanceLog->total_cost) }}" readonly placeholder="Auto-calculated">
                                            <small class="text-muted">Automatically calculated</small>
                                            @error('total_cost')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Parts & Next Service -->
                        <div class="card border-secondary mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-cogs mr-2 text-secondary"></i>Parts & Next Service Schedule
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="parts_replaced"><i class="fas fa-tools mr-1"></i>Parts Replaced</label>
                                            <textarea name="parts_replaced" id="parts_replaced" class="form-control @error('parts_replaced') is-invalid @enderror" rows="2" placeholder="List of parts that were replaced during this maintenance">{{ old('parts_replaced', $vehicleMaintenanceLog->parts_replaced) }}</textarea>
                                            @error('parts_replaced')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="next_service_date"><i class="fas fa-calendar-plus mr-1"></i>Next Service Date</label>
                                            <input type="date" name="next_service_date" id="next_service_date" class="form-control @error('next_service_date') is-invalid @enderror" value="{{ old('next_service_date', $vehicleMaintenanceLog->next_service_date ? $vehicleMaintenanceLog->next_service_date->format('Y-m-d') : '') }}">
                                            <small class="text-muted">Auto-calculated based on service type</small>
                                            @error('next_service_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="next_service_odometer"><i class="fas fa-tachometer-alt mr-1"></i>Next Service Odometer (km)</label>
                                            <input type="number" step="0.1" name="next_service_odometer" id="next_service_odometer" class="form-control @error('next_service_odometer') is-invalid @enderror" value="{{ old('next_service_odometer', $vehicleMaintenanceLog->next_service_odometer) }}" placeholder="Auto-calculated">
                                            <small class="text-muted">Auto-calculated based on service intervals</small>
                                            @error('next_service_odometer')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="warranty_expiry"><i class="fas fa-shield-alt mr-1"></i>Warranty Expiry Date</label>
                                            <input type="date" name="warranty_expiry" id="warranty_expiry" class="form-control @error('warranty_expiry') is-invalid @enderror" value="{{ old('warranty_expiry', $vehicleMaintenanceLog->warranty_expiry ? $vehicleMaintenanceLog->warranty_expiry->format('Y-m-d') : '') }}">
                                            @error('warranty_expiry')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="technician"><i class="fas fa-user-cog mr-1"></i>Technician/Mechanic</label>
                                            <input type="text" name="technician" id="technician" class="form-control @error('technician') is-invalid @enderror" value="{{ old('technician', $vehicleMaintenanceLog->technician) }}" placeholder="Name of technician who performed the work">
                                            @error('technician')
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
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional notes, recommendations, or observations about the maintenance work">{{ old('notes', $vehicleMaintenanceLog->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Maintenance Record
                                        </button>
                                        <a href="{{ route('vehicle-maintenance-logs.show', $vehicleMaintenanceLog) }}" class="btn btn-secondary btn-lg">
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
            <!-- Current Record Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Record
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #28a745;">
                            <i class="fas fa-tools fa-4x text-success"></i>
                        </div>
                    </div>
                    
                    <h4 class="text-center">Record #{{ $vehicleMaintenanceLog->id }}</h4>
                    <p class="text-center text-muted">{{ $vehicleMaintenanceLog->vehicle->make ?? 'Toyota' }} {{ $vehicleMaintenanceLog->vehicle->model ?? 'Hilux' }}</p>
                    <p class="text-center text-muted">{{ $vehicleMaintenanceLog->vehicle->license_plate ?? 'ABC-123' }}</p>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Service Date:</span>
                        <span class="font-weight-bold">{{ $vehicleMaintenanceLog->maintenance_date ? $vehicleMaintenanceLog->maintenance_date->format('M d, Y') : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Type:</span>
                        <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $vehicleMaintenanceLog->maintenance_type ?? 'N/A')) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cost:</span>
                        <span class="text-success font-weight-bold">KSh {{ number_format($vehicleMaintenanceLog->total_cost ?? 0, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Odometer:</span>
                        <span>{{ number_format($vehicleMaintenanceLog->odometer_reading ?? 0, 1) }} km</span>
                    </div>
                    
                    <a href="{{ route('vehicle-maintenance-logs.show', $vehicleMaintenanceLog) }}" class="btn btn-info btn-block mt-3">
                        <i class="fas fa-eye mr-2"></i> View Details
                    </a>
                </div>
            </div>

            <!-- Cost Calculator -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Cost Calculator
                    </h3>
                </div>
                <div class="card-body">
                    <div id="costCalculator" class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-warning">Total Cost</h5>
                                <div id="calculatedCost" class="display-4 text-danger">KSh {{ number_format($vehicleMaintenanceLog->total_cost ?? 0, 2) }}</div>
                                <small class="text-muted">Labor + Parts + Other costs</small>
                            </div>
                        </div>
                        <div class="progress mt-3">
                            <div id="costProgress" class="progress-bar bg-warning" style="width: {{ min(($vehicleMaintenanceLog->total_cost ?? 0) / 10000 * 100, 100) }}%"></div>
                        </div>
                        <small class="text-muted">vs. Average maintenance cost</small>
                    </div>
                    
                    <div class="alert alert-warning alert-sm mt-3">
                        <h6><i class="fas fa-exclamation-triangle mr-2"></i>Cost Guidelines</h6>
                        <ul class="mb-0 pl-3">
                            <li>Oil change: KSh 2,000-4,000</li>
                            <li>Brake service: KSh 5,000-15,000</li>
                            <li>Tire replacement: KSh 8,000-25,000</li>
                            <li>Engine repair: KSh 20,000+</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="maintenance-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="calculateMaintenanceCost()">
                            <i class="fas fa-calculator mr-2"></i>Estimate Cost
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="checkServiceSchedule()">
                            <i class="fas fa-calendar-check mr-2"></i>Check Schedule
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="viewMaintenanceHistory()">
                            <i class="fas fa-history mr-2"></i>View History
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewMaintenanceRecord()">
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
.maintenance-actions {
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

#costCalculator .display-4, #maintenanceSchedule .display-4 {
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
    calculateNextService();
});

function calculateTotalCost() {
    var laborHours = parseFloat(document.getElementById('labor_hours').value) || 0;
    var laborRate = parseFloat(document.getElementById('labor_rate').value) || 0;
    var partsCost = parseFloat(document.getElementById('parts_cost').value) || 0;
    var otherCosts = parseFloat(document.getElementById('other_costs').value) || 0;
    
    var laborCost = laborHours * laborRate;
    var totalCost = laborCost + partsCost + otherCosts;
    
    document.getElementById('total_cost').value = totalCost.toFixed(2);
    
    // Update cost calculator display
    updateCostCalculator(totalCost);
    
    // Show cost breakdown
    if (totalCost > 0) {
        var $group = $('#total_cost').closest('.form-group');
        $group.find('.cost-alert').remove();
        $group.append('<div class="alert alert-success alert-sm mt-2 cost-alert"><i class="fas fa-check-circle"></i> Total: KSh ' + totalCost.toFixed(2) + ' (Labor: KSh ' + laborCost.toFixed(2) + ', Parts: KSh ' + partsCost.toFixed(2) + ', Other: KSh ' + otherCosts.toFixed(2) + ')</div>');
    }
}

function calculateNextService() {
    var serviceType = document.getElementById('service_type').value;
    var currentOdometer = parseFloat(document.getElementById('odometer_reading').value) || 0;
    var serviceDate = new Date(document.getElementById('service_date').value || Date.now());
    
    if (!serviceType) return;
    
    // Service intervals (km and days)
    var intervals = {
        'oil_change': { km: 5000, days: 90 },
        'tire_rotation': { km: 10000, days: 180 },
        'tire_replacement': { km: 50000, days: 730 },
        'brake_service': { km: 20000, days: 365 },
        'transmission': { km: 50000, days: 1095 },
        'engine_repair': { km: 100000, days: 1825 },
        'cooling_system': { km: 30000, days: 365 },
        'electrical': { km: 0, days: 365 },
        'suspension': { km: 80000, days: 1095 },
        'air_filter': { km: 15000, days: 180 },
        'fuel_filter': { km: 25000, days: 365 },
        'battery': { km: 0, days: 1095 },
        'other': { km: 10000, days: 365 }
    };
    
    var interval = intervals[serviceType] || intervals['other'];
    
    // Calculate next service odometer
    if (currentOdometer > 0 && interval.km > 0) {
        var nextOdometer = currentOdometer + interval.km;
        document.getElementById('next_service_odometer').value = nextOdometer.toFixed(1);
    }
    
    // Calculate next service date
    var nextServiceDate = new Date(serviceDate);
    nextServiceDate.setDate(nextServiceDate.getDate() + interval.days);
    document.getElementById('next_service_date').value = nextServiceDate.toISOString().split('T')[0];
}

function updateCostCalculator(totalCost) {
    var calculatedCostDiv = document.getElementById('calculatedCost');
    var progressBar = document.getElementById('costProgress');
    
    calculatedCostDiv.textContent = 'KSh ' + totalCost.toFixed(2);
    
    // Assume average maintenance cost is KSh 10,000 for progress calculation
    var averageCost = 10000;
    var percentage = Math.min((totalCost / averageCost) * 100, 100);
    
    progressBar.style.width = percentage + '%';
    
    // Change color based on cost
    progressBar.className = 'progress-bar';
    if (percentage <= 50) {
        progressBar.classList.add('bg-success');
    } else if (percentage <= 80) {
        progressBar.classList.add('bg-warning');
    } else {
        progressBar.classList.add('bg-danger');
    }
}

function updateMaintenanceInfo() {
    var maintenanceType = document.getElementById('maintenance_type').value;
    var $group = $('#maintenance_type').closest('.form-group');
    
    $group.find('.type-alert').remove();
    
    var typeInfo = {
        'preventive': { message: 'Scheduled routine maintenance', class: 'alert-success', icon: 'fa-calendar-check' },
        'corrective': { message: 'Fix identified issues', class: 'alert-warning', icon: 'fa-wrench' },
        'emergency': { message: 'Urgent breakdown repair', class: 'alert-danger', icon: 'fa-exclamation-triangle' },
        'inspection': { message: 'Safety and condition check', class: 'alert-info', icon: 'fa-search' }
    };
    
    if (maintenanceType && typeInfo[maintenanceType]) {
        var info = typeInfo[maintenanceType];
        $group.append('<div class="alert ' + info.class + ' alert-sm mt-2 type-alert"><i class="fas ' + info.icon + '"></i> ' + info.message + '</div>');
    }
}

function showStatusInfo() {
    var status = document.getElementById('status').value;
    var $group = $('#status').closest('.form-group');
    
    $group.find('.status-alert').remove();
    
    var statusInfo = {
        'scheduled': { message: 'Maintenance is planned', class: 'alert-info' },
        'in_progress': { message: 'Work is currently being done', class: 'alert-warning' },
        'completed': { message: 'Maintenance work finished', class: 'alert-success' },
        'cancelled': { message: 'Maintenance was cancelled', class: 'alert-secondary' }
    };
    
    if (status && statusInfo[status]) {
        var info = statusInfo[status];
        $group.append('<div class="alert ' + info.class + ' alert-sm mt-2 status-alert"><i class="fas fa-info-circle"></i> ' + info.message + '</div>');
    }
}

function loadVehicleInfo() {
    var vehicleSelect = document.getElementById('vehicle_id');
    
    if (vehicleSelect.value) {
        console.log('Loading vehicle info for:', vehicleSelect.value);
    }
}

function calculateMaintenanceCost() {
    var serviceType = document.getElementById('service_type').value;
    var maintenanceType = document.getElementById('maintenance_type').value;
    
    if (!serviceType) {
        alert('Please select a service type first.');
        return;
    }
    
    // Estimate costs based on service type
    var costEstimates = {
        'oil_change': { labor: 1, parts: 2500, description: 'Oil and filter change' },
        'tire_rotation': { labor: 1, parts: 0, description: 'Tire rotation service' },
        'tire_replacement': { labor: 2, parts: 15000, description: 'New tire installation' },
        'brake_service': { labor: 3, parts: 8000, description: 'Brake pad replacement' },
        'transmission': { labor: 4, parts: 12000, description: 'Transmission service' },
        'engine_repair': { labor: 8, parts: 25000, description: 'Engine repair work' },
        'cooling_system': { labor: 2, parts: 3000, description: 'Cooling system service' },
        'electrical': { labor: 3, parts: 5000, description: 'Electrical system repair' },
        'suspension': { labor: 4, parts: 15000, description: 'Suspension repair' },
        'air_filter': { labor: 0.5, parts: 800, description: 'Air filter replacement' },
        'fuel_filter': { labor: 1, parts: 1200, description: 'Fuel filter replacement' },
        'battery': { labor: 0.5, parts: 8000, description: 'Battery replacement' },
        'other': { labor: 2, parts: 5000, description: 'General maintenance' }
    };
    
    var estimate = costEstimates[serviceType] || costEstimates['other'];
    var laborRate = 500; // KSh per hour
    var laborCost = estimate.labor * laborRate;
    var totalCost = laborCost + estimate.parts;
    
    var costBreakdown = `
MAINTENANCE COST ESTIMATION:

Service Type: ${serviceType.replace('_', ' ').toUpperCase()}
Description: ${estimate.description}
Maintenance Type: ${maintenanceType.replace('_', ' ').toUpperCase()}

COST BREAKDOWN:
Labor: ${estimate.labor} hours × KSh ${laborRate}/hour = KSh ${laborCost.toFixed(2)}
Parts: KSh ${estimate.parts.toFixed(2)}
Total Estimated Cost: KSh ${totalCost.toFixed(2)}

Note: This is an estimate. Actual costs may vary based on:
• Vehicle condition and age
• Parts availability and quality
• Service provider rates
• Additional repairs discovered during service`;
    
    alert(costBreakdown);
}

function checkServiceSchedule() {
    var vehicleSelect = document.getElementById('vehicle_id');
    var serviceType = document.getElementById('service_type').value;
    
    if (!vehicleSelect.value) {
        alert('Please select a vehicle first.');
        return;
    }
    
    var vehicleName = vehicleSelect.options[vehicleSelect.selectedIndex].text;
    var serviceTypeDisplay = serviceType ? serviceType.replace('_', ' ').toUpperCase() : 'Selected service';
    
    var scheduleInfo = `
SERVICE SCHEDULE CHECK:

Vehicle: ${vehicleName}
Service Type: ${serviceTypeDisplay}

RECOMMENDED MAINTENANCE SCHEDULES:

🔧 ENGINE & DRIVETRAIN:
• Oil Change: Every 5,000 km or 3 months
• Transmission: Every 50,000 km or 3 years
• Engine Repair: As needed based on diagnostics

🚗 TIRES & BRAKES:
• Tire Rotation: Every 10,000 km or 6 months
• Tire Replacement: Every 50,000-80,000 km
• Brake Service: Every 20,000 km or annually

🔋 ELECTRICAL & FILTERS:
• Battery: Every 3-4 years
• Air Filter: Every 15,000 km
• Fuel Filter: Every 25,000 km

⚙️ SUSPENSION & COOLING:
• Suspension: Every 80,000 km or as needed
• Cooling System: Every 30,000 km or 2 years
• Electrical System: Annual inspection

MAINTENANCE TIPS:
• Follow manufacturer recommendations
• Consider driving conditions (city vs highway)
• Increase frequency for commercial vehicles
• Keep detailed service records`;
    
    alert(scheduleInfo);
}

function viewMaintenanceHistory() {
    var vehicleSelect = document.getElementById('vehicle_id');
    
    if (!vehicleSelect.value) {
        alert('Please select a vehicle to view its maintenance history.');
        return;
    }
    
    // In a real application, this would redirect to the maintenance history page
    var vehicleName = vehicleSelect.options[vehicleSelect.selectedIndex].text;
    alert('Redirecting to maintenance history for: ' + vehicleName + '\n\nThis would show:\n• Previous maintenance records\n• Cost tracking and trends\n• Upcoming scheduled services\n• Parts replacement history\n• Service provider ratings');
}

function previewMaintenanceRecord() {
    var vehicleSelect = document.getElementById('vehicle_id');
    var serviceDate = document.getElementById('service_date').value;
    var maintenanceType = document.getElementById('maintenance_type').value;
    var serviceType = document.getElementById('service_type').value;
    var status = document.getElementById('status').value;
    var description = document.getElementById('description').value;
    var odometerReading = document.getElementById('odometer_reading').value;
    var totalCost = document.getElementById('total_cost').value;
    var serviceProvider = document.getElementById('service_provider').value;
    
    if (!vehicleSelect.value || !serviceDate || !maintenanceType || !serviceType || !status || !description) {
        alert('Please fill in the required fields first.');
        return;
    }
    
    var preview = `
MAINTENANCE RECORD PREVIEW:

Vehicle: ${vehicleSelect.options[vehicleSelect.selectedIndex].text}
Service Date: ${serviceDate}
Type: ${maintenanceType.replace('_', ' ').toUpperCase()}
Service: ${serviceType.replace('_', ' ').toUpperCase()}
Status: ${status.replace('_', ' ').toUpperCase()}

DESCRIPTION:
${description}

VEHICLE DETAILS:
Odometer Reading: ${odometerReading || 'Not specified'} km
Service Provider: ${serviceProvider || 'Not specified'}

COST BREAKDOWN:
Labor Hours: ${document.getElementById('labor_hours').value || 'Not specified'}
Labor Rate: KSh ${document.getElementById('labor_rate').value || 'Not specified'}/hour
Parts Cost: KSh ${document.getElementById('parts_cost').value || '0.00'}
Other Costs: KSh ${document.getElementById('other_costs').value || '0.00'}
Total Cost: KSh ${totalCost || 'Not calculated'}

NEXT SERVICE:
Date: ${document.getElementById('next_service_date').value || 'Not calculated'}
Odometer: ${document.getElementById('next_service_odometer').value || 'Not calculated'} km

PARTS & WARRANTY:
Parts Replaced: ${document.getElementById('parts_replaced').value || 'Not specified'}
Warranty Expiry: ${document.getElementById('warranty_expiry').value || 'Not specified'}
Technician: ${document.getElementById('technician').value || 'Not specified'}

This maintenance record will be updated in the database for fleet management tracking and analysis.`;
    
    alert(preview);
}

// Event listeners for auto-calculations
document.getElementById('labor_hours').addEventListener('input', calculateTotalCost);
document.getElementById('labor_rate').addEventListener('input', calculateTotalCost);
document.getElementById('parts_cost').addEventListener('input', calculateTotalCost);
document.getElementById('other_costs').addEventListener('input', calculateTotalCost);
document.getElementById('service_type').addEventListener('change', calculateNextService);
document.getElementById('odometer_reading').addEventListener('input', calculateNextService);
</script>
@stop
