@extends('layouts.dashboard')

@section('title', 'Vehicle Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-car mr-2"></i>{{ $vehicle->make }} {{ $vehicle->model }} <small class="text-muted">({{ $vehicle->registration_number }})</small></h1>
            <p class="text-muted mb-0">Comprehensive vehicle information, maintenance tracking and operational monitoring</p>
        </div>
        <div>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Fleet
            </a>
            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Vehicle
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Vehicle Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-car"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vehicle Age</span>
                    <span class="info-box-number">{{ $vehicle->year ? date('Y') - $vehicle->year : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(((date('Y') - ($vehicle->year ?? date('Y'))) / 20) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $vehicle->year ? 'years old' : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $vehicle->is_active ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $vehicle->is_active ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $vehicle->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $vehicle->is_active ? 'success' : 'danger' }}" style="width: {{ $vehicle->is_active ? 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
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
                    <span class="info-box-text">Purchase Cost</span>
                    <span class="info-box-number">{{ $vehicle->purchase_cost ? number_format($vehicle->purchase_cost, 0) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($vehicle->purchase_cost ?? 0) / 1000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        KSh
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Load Capacity</span>
                    <span class="info-box-number">{{ $vehicle->capacity ? number_format($vehicle->capacity, 1) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($vehicle->capacity ?? 0) / 5000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $vehicle->capacity ? 'kg' : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Vehicle Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="vehicleTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-car mr-1"></i> Vehicle Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="documentation-tab" data-toggle="tab" href="#documentation" role="tab" aria-controls="documentation" aria-selected="false">
                                <i class="fas fa-file-alt mr-1"></i> Documentation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="maintenance-tab" data-toggle="tab" href="#maintenance" role="tab" aria-controls="maintenance" aria-selected="false">
                                <i class="fas fa-wrench mr-1"></i> Maintenance
                            </a>
                        </li>
                        @if($vehicle->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="vehicleTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Vehicle Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Vehicle ID</th>
                                                <td><span class="badge badge-primary">{{ $vehicle->vehicle_id ?? $vehicle->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-id-card mr-2 text-info"></i>Registration Number</th>
                                                <td><strong>{{ $vehicle->registration_number }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-car mr-2 text-success"></i>Vehicle Type</th>
                                                <td><strong>{{ ucfirst($vehicle->type) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($vehicle->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-industry mr-2 text-primary"></i>Make & Model</th>
                                                <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                                            </tr>
                                            @if($vehicle->year)
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Year of Manufacture</th>
                                                <td>{{ $vehicle->year }}</td>
                                            </tr>
                                            @endif
                                            @if($vehicle->capacity)
                                            <tr>
                                                <th><i class="fas fa-weight mr-2 text-success"></i>Load Capacity</th>
                                                <td>{{ $vehicle->capacity }} kg</td>
                                            </tr>
                                            @endif
                                            @if($vehicle->purchase_cost)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-info"></i>Purchase Cost</th>
                                                <td>KSh {{ number_format($vehicle->purchase_cost, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($vehicle->employee)
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Assigned Driver</th>
                                                <td>{{ $vehicle->employee->first_name }} {{ $vehicle->employee->last_name }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Registered</th>
                                                <td>{{ $vehicle->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $vehicle->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-car mr-2"></i>Vehicle Specifications & Details</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Specification</th>
                                                    <th>Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-car mr-2 text-primary"></i>Vehicle Type</th>
                                                    <td>{{ ucfirst($vehicle->type) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-industry mr-2 text-info"></i>Make</th>
                                                    <td>{{ $vehicle->make }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-car-side mr-2 text-success"></i>Model</th>
                                                    <td>{{ $vehicle->model }}</td>
                                                </tr>
                                                @if($vehicle->year)
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-primary"></i>Year of Manufacture</th>
                                                    <td>{{ $vehicle->year }}</td>
                                                </tr>
                                                @endif
                                                @if($vehicle->capacity)
                                                <tr>
                                                    <th><i class="fas fa-weight mr-2 text-warning"></i>Load Capacity</th>
                                                    <td>{{ $vehicle->capacity }} kg</td>
                                                </tr>
                                                @endif
                                                @if($vehicle->purchase_cost)
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-info"></i>Purchase Cost</th>
                                                    <td>KSh {{ number_format($vehicle->purchase_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($vehicle->purchase_date)
                                                <tr>
                                                    <th><i class="fas fa-shopping-cart mr-2 text-success"></i>Purchase Date</th>
                                                    <td>{{ $vehicle->purchase_date->format('F d, Y') }}</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($vehicle->purchase_cost && $vehicle->purchase_date)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Financial Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <h4 class="text-success">{{ number_format($vehicle->purchase_cost, 0) }}</h4>
                                                    <small class="text-muted">Purchase Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-info">{{ $vehicle->purchase_date->format('Y') }}</h4>
                                                    <small class="text-muted">Purchase Year</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-primary">{{ $vehicle->year ? date('Y') - $vehicle->year : 0 }}</h4>
                                                    <small class="text-muted">Vehicle Age (Years)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Documentation Tab -->
                        <div class="tab-pane fade" id="documentation" role="tabpanel" aria-labelledby="documentation-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-file-alt mr-2"></i>Vehicle Documentation</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Document Type</th>
                                                    <th>Details</th>
                                                    <th>Expiry Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($vehicle->insurance_expiry)
                                                <tr>
                                                    <th><i class="fas fa-shield-alt mr-2 text-primary"></i>Insurance</th>
                                                    <td>Vehicle Insurance Policy</td>
                                                    <td>{{ $vehicle->insurance_expiry->format('F d, Y') }}</td>
                                                    <td>
                                                        @if($vehicle->insurance_expiry->isPast())
                                                            <span class="badge badge-danger">Expired</span>
                                                        @elseif($vehicle->insurance_expiry->diffInDays(now()) <= 30)
                                                            <span class="badge badge-warning">Expires Soon</span>
                                                        @else
                                                            <span class="badge badge-success">Valid</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @if($vehicle->inspection_expiry)
                                                <tr>
                                                    <th><i class="fas fa-clipboard-check mr-2 text-info"></i>Inspection</th>
                                                    <td>Vehicle Inspection Certificate</td>
                                                    <td>{{ $vehicle->inspection_expiry->format('F d, Y') }}</td>
                                                    <td>
                                                        @if($vehicle->inspection_expiry->isPast())
                                                            <span class="badge badge-danger">Expired</span>
                                                        @elseif($vehicle->inspection_expiry->diffInDays(now()) <= 30)
                                                            <span class="badge badge-warning">Expires Soon</span>
                                                        @else
                                                            <span class="badge badge-success">Valid</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th><i class="fas fa-id-card mr-2 text-success"></i>Registration</th>
                                                    <td>Vehicle Registration</td>
                                                    <td>{{ $vehicle->registration_number }}</td>
                                                    <td><span class="badge badge-success">Valid</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($vehicle->insurance_expiry && $vehicle->insurance_expiry->isPast() || $vehicle->inspection_expiry && $vehicle->inspection_expiry->isPast())
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <strong>Documentation Alert:</strong> Some vehicle documents have expired and need renewal.
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Tab -->
                        <div class="tab-pane fade" id="maintenance" role="tabpanel" aria-labelledby="maintenance-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-wrench mr-2"></i>Maintenance History</h5>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        No maintenance records available yet. Maintenance tracking will appear here once recorded.
                                    </div>

                                    <div class="card border-warning mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Maintenance Schedule</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <div class="info-box bg-primary text-white">
                                                        <i class="fas fa-oil-can"></i>
                                                        <h6>Oil Change</h6>
                                                        <small>Every 5,000 km</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="info-box bg-warning text-white">
                                                        <i class="fas fa-tools"></i>
                                                        <h6>Service</h6>
                                                        <small>Every 10,000 km</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="info-box bg-danger text-white">
                                                        <i class="fas fa-clipboard-check"></i>
                                                        <h6>Inspection</h6>
                                                        <small>Yearly</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($vehicle->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Vehicle Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Additional Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $vehicle->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this vehicle? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Vehicle
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Vehicle Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-car mr-1"></i>
                        Vehicle Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            @php
                                $iconMap = [
                                    'truck' => 'fas fa-truck',
                                    'car' => 'fas fa-car',
                                    'van' => 'fas fa-shuttle-van',
                                    'motorbike' => 'fas fa-motorcycle',
                                    'other' => 'fas fa-car-side'
                                ];
                                $icon = $iconMap[$vehicle->type] ?? 'fas fa-car';
                            @endphp
                            <i class="{{ $icon }} fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $vehicle->make }} {{ $vehicle->model }}</h4>
                    <p class="text-muted">{{ $vehicle->registration_number }}</p>
                    <p class="text-muted">{{ $vehicle->year ? $vehicle->year : 'Year not specified' }}</p>
                    <p>
                        @if($vehicle->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $vehicle->vehicle_id ?? $vehicle->id }}</h5>
                                <span class="description-text">VEHICLE ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $vehicle->purchase_cost ? number_format($vehicle->purchase_cost, 0) : '0' }}</h5>
                                <span class="description-text">COST (KSH)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Vehicle
                    </a>
                </div>
            </div>

            <!-- Vehicle Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Vehicle Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Make & Model:</span>
                        <span class="font-weight-bold">{{ $vehicle->make }} {{ $vehicle->model }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Vehicle Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($vehicle->type) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($vehicle->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </span>
                    </div>
                    @if($vehicle->year)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Year:</span>
                        <span>{{ $vehicle->year }}</span>
                    </div>
                    @endif
                    @if($vehicle->capacity)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Load Capacity:</span>
                        <span class="text-info font-weight-bold">{{ $vehicle->capacity }} kg</span>
                    </div>
                    @endif
                    @if($vehicle->purchase_cost)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Cost:</span>
                        <span>KSh {{ number_format($vehicle->purchase_cost, 2) }}</span>
                    </div>
                    @endif
                    @if($vehicle->employee)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Driver:</span>
                        <span class="text-primary font-weight-bold">{{ $vehicle->employee->first_name }} {{ $vehicle->employee->last_name }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('vehicle-fuel-logs.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-gas-pump mr-2"></i> Add Fuel Record
                        </a>
                        <a href="{{ route('vehicle-maintenance-logs.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tools mr-2"></i> Schedule Service
                        </a>
                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Vehicle
                        </a>
                        <a href="{{ route('vehicles.create') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Vehicle
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printVehicleInfo()">
                            <i class="fas fa-print mr-2"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.info-box-number {
    font-weight: bold;
}

.description-block {
    text-align: center;
}

.description-header {
    font-size: 1.1rem;
    font-weight: bold;
}

.description-text {
    font-size: 0.8rem;
    color: #6c757d;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}

.btn-block {
    display: block;
    width: 100%;
    margin-bottom: 0.5rem;
}

.info-box {
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
}

.info-box i {
    font-size: 1.5rem;
    margin-bottom: 5px;
}

.info-box h6 {
    margin-bottom: 2px;
    font-weight: bold;
}

.info-box small {
    font-size: 0.8rem;
}
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function printVehicleInfo() {
    window.print();
}
</script>
@stop
