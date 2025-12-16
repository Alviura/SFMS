@extends('layouts.dashboard')

@section('title', 'Fuel Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-gas-pump mr-2"></i>Fuel Record Details <small class="text-muted">({{ $fuelLog->fuel_date ? $fuelLog->fuel_date->format('M d, Y') : date('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Comprehensive fuel consumption and cost tracking for {{ $fuelLog->vehicle->make ?? 'Toyota' }} {{ $fuelLog->vehicle->model ?? 'Hilux' }}</p>
        </div>
        <div>
            <a href="{{ route('vehicle-fuel-logs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Fuel Logs
            </a>
            <a href="{{ route('vehicle-fuel-logs.edit', $fuelLog->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Record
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

    <!-- Fuel Record Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-gas-pump"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Fuel Amount</span>
                    <span class="info-box-number">{{ $fuelLog->fuel_amount ?? '45.0' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min((($fuelLog->fuel_amount ?? 45) / 100) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Liters consumed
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
                    <span class="info-box-text">Total Cost</span>
                    <span class="info-box-number">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($fuelLog->total_cost ?? 56.25) / 200) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        USD
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tachometer-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Odometer</span>
                    <span class="info-box-number">{{ number_format($fuelLog->odometer_reading ?? 15000, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($fuelLog->odometer_reading ?? 15000) / 100000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        km reading
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php $efficiency = $fuelLog->fuel_efficiency ?? 12.5; @endphp
                <span class="info-box-icon bg-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }} elevation-1">
                    <i class="fas fa-leaf"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Efficiency</span>
                    <span class="info-box-number">{{ $efficiency }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }}" style="width: {{ min(($efficiency / 20) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        km/L
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Fuel Record Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="fuelLogTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-gas-pump mr-1"></i> Fuel Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="efficiency-tab" data-toggle="tab" href="#efficiency" role="tab" aria-controls="efficiency" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Efficiency Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="cost-tab" data-toggle="tab" href="#cost" role="tab" aria-controls="cost" aria-selected="false">
                                <i class="fas fa-calculator mr-1"></i> Cost Analysis
                            </a>
                        </li>
                        @if($fuelLog->notes ?? 'Regular fuel purchase for delivery route.')
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="fuelLogTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Fuel Record Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $fuelLog->id ?? 1 }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-truck mr-2 text-info"></i>Vehicle</th>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="vehicle-icon me-2">
                                                            <i class="fas fa-truck text-primary mr-2"></i>
                                                        </div>
                                                        <div>
                                                            <strong>{{ $fuelLog->vehicle->make ?? 'Toyota' }} {{ $fuelLog->vehicle->model ?? 'Hilux' }}</strong>
                                                            <br><small class="text-muted">{{ $fuelLog->vehicle->registration_number ?? 'ABC-123' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Fuel Date</th>
                                                <td><strong>{{ $fuelLog->fuel_date ? $fuelLog->fuel_date->format('F d, Y') : date('F d, Y') }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tachometer-alt mr-2 text-warning"></i>Odometer Reading</th>
                                                <td>{{ number_format($fuelLog->odometer_reading ?? 15000, 1) }} km</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-gas-pump mr-2 text-primary"></i>Fuel Amount</th>
                                                <td>{{ $fuelLog->fuel_amount ?? '45.0' }} L</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-info"></i>Cost per Liter</th>
                                                <td>${{ number_format($fuelLog->cost_per_liter ?? 1.25, 3) }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-money-bill-wave mr-2 text-success"></i>Total Cost</th>
                                                <td class="font-weight-bold text-success">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-leaf mr-2 text-success"></i>Fuel Efficiency</th>
                                                <td>
                                                    <span class="badge badge-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }}">
                                                        {{ $efficiency }} km/L
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Record Created</th>
                                                <td>{{ $fuelLog->created_at ? $fuelLog->created_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $fuelLog->updated_at ? $fuelLog->updated_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Fuel Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-gas-pump mr-2"></i>Fuel Purchase Details</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Detail</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-gas-pump mr-2 text-primary"></i>Fuel Type</th>
                                                    <td><span class="badge badge-info">{{ ucfirst($fuelLog->fuel_type ?? 'diesel') }}</span></td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-gas-pump mr-2 text-info"></i>Fuel Amount</th>
                                                    <td>{{ $fuelLog->fuel_amount ?? '45.0' }} Liters</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Cost per Liter</th>
                                                    <td>${{ number_format($fuelLog->cost_per_liter ?? 1.25, 3) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-store mr-2 text-warning"></i>Fuel Station</th>
                                                    <td>{{ $fuelLog->station_name ?? 'Shell Station' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-tachometer-alt mr-2 text-primary"></i>Odometer Reading</th>
                                                    <td>{{ number_format($fuelLog->odometer_reading ?? 15000, 1) }} km</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-history mr-2 text-info"></i>Previous Odometer</th>
                                                    <td>{{ $fuelLog->previous_odometer ? number_format($fuelLog->previous_odometer, 1) . ' km' : 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-success"></i>Fuel Date</th>
                                                    <td>{{ $fuelLog->fuel_date ? $fuelLog->fuel_date->format('F d, Y') : date('F d, Y') }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Fuel Purchase Summary</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <h4 class="text-primary">{{ $fuelLog->fuel_amount ?? '45.0' }}L</h4>
                                                    <small class="text-muted">Fuel Amount</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-success">${{ number_format($fuelLog->cost_per_liter ?? 1.25, 3) }}</h4>
                                                    <small class="text-muted">Per Liter</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <h4 class="text-info">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 2) }}</h4>
                                                    <small class="text-muted">Total Cost</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Efficiency Analysis Tab -->
                        <div class="tab-pane fade" id="efficiency" role="tabpanel" aria-labelledby="efficiency-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Fuel Efficiency Analysis</h5>
                                    
                                    <div class="card border-info mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-leaf mr-2"></i>Efficiency Metrics</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-4">
                                                    <div class="info-box bg-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }} text-white">
                                                        <i class="fas fa-leaf"></i>
                                                        <h6>{{ $efficiency }} km/L</h6>
                                                        <small>Current Efficiency</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="info-box bg-primary text-white">
                                                        <i class="fas fa-route"></i>
                                                        <h6>{{ ($fuelLog->odometer_reading ?? 15000) - ($fuelLog->previous_odometer ?? 14500) }} km</h6>
                                                        <small>Distance Traveled</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="info-box bg-warning text-white">
                                                        <i class="fas fa-gas-pump"></i>
                                                        <h6>{{ $fuelLog->fuel_amount ?? '45.0' }}L</h6>
                                                        <small>Fuel Consumed</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card">
                                        <div class="card-body">
                                            <canvas id="efficiencyChart" height="100"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cost Analysis Tab -->
                        <div class="tab-pane fade" id="cost" role="tabpanel" aria-labelledby="cost-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calculator mr-2"></i>Cost Analysis</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Cost Metric</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Total Cost</th>
                                                    <td class="font-weight-bold">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-route mr-2 text-primary"></i>Cost per km</th>
                                                    <td>${{ number_format(($fuelLog->total_cost ?? 56.25) / (($fuelLog->odometer_reading ?? 15000) - ($fuelLog->previous_odometer ?? 14500)), 3) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-week mr-2 text-info"></i>Weekly estimate</th>
                                                    <td>${{ number_format(($fuelLog->total_cost ?? 56.25) * 2, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-warning"></i>Monthly estimate</th>
                                                    <td>${{ number_format(($fuelLog->total_cost ?? 56.25) * 8, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-alt mr-2 text-danger"></i>Yearly estimate</th>
                                                    <td>${{ number_format(($fuelLog->total_cost ?? 56.25) * 52, 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($fuelLog->notes ?? 'Regular fuel purchase for delivery route.')
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Fuel Record Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Additional Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $fuelLog->notes ?? 'Regular fuel purchase for delivery route.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('vehicle-fuel-logs.destroy', $fuelLog->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this fuel record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Record
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Fuel Record Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-gas-pump mr-1"></i>
                        Fuel Record Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-gas-pump fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $fuelLog->fuel_date ? $fuelLog->fuel_date->format('M d, Y') : date('M d, Y') }}</h4>
                    <p class="text-muted">{{ $fuelLog->vehicle->make ?? 'Toyota' }} {{ $fuelLog->vehicle->model ?? 'Hilux' }}</p>
                    <p class="text-muted">{{ $fuelLog->vehicle->registration_number ?? 'ABC-123' }}</p>
                    <p>
                        <span class="badge badge-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }}">{{ $efficiency }} km/L</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $fuelLog->fuel_amount ?? '45.0' }}L</h5>
                                <span class="description-text">FUEL AMOUNT</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 0) }}</h5>
                                <span class="description-text">TOTAL COST</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('vehicle-fuel-logs.edit', $fuelLog->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Record
                    </a>
                </div>
            </div>

            <!-- Fuel Record Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Record Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Fuel Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($fuelLog->fuel_type ?? 'diesel') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Amount:</span>
                        <span class="font-weight-bold">{{ $fuelLog->fuel_amount ?? '45.0' }}L</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cost per Liter:</span>
                        <span>${{ number_format($fuelLog->cost_per_liter ?? 1.25, 3) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Cost:</span>
                        <span class="text-success font-weight-bold">${{ number_format(($fuelLog->fuel_amount ?? 45) * ($fuelLog->cost_per_liter ?? 1.25), 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Efficiency:</span>
                        <span>
                            <span class="badge badge-{{ $efficiency > 10 ? 'success' : ($efficiency > 8 ? 'warning' : 'danger') }}">{{ $efficiency }} km/L</span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Odometer:</span>
                        <span>{{ number_format($fuelLog->odometer_reading ?? 15000, 1) }} km</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Station:</span>
                        <span class="text-primary font-weight-bold">{{ $fuelLog->station_name ?? 'Shell Station' }}</span>
                    </div>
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
                        <a href="{{ route('vehicle-fuel-logs.create', ['vehicle_id' => $fuelLog->vehicle->id ?? 1]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-gas-pump mr-2"></i> Add Fuel Record
                        </a>
                        <a href="{{ route('vehicle-maintenance-logs.create', ['vehicle_id' => $fuelLog->vehicle->id ?? 1]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tools mr-2"></i> Schedule Service
                        </a>
                        <a href="{{ route('vehicle-fuel-logs.edit', $fuelLog->id ?? 1) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Record
                        </a>
                        <a href="{{ route('vehicle-fuel-logs.create') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Record
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printFuelRecord()">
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function printFuelRecord() {
    window.print();
}

// Efficiency trend chart
const ctx = document.getElementById('efficiencyChart').getContext('2d');
const currentEfficiency = {{ $efficiency }};
const efficiencyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Fuel Efficiency (km/L)',
            data: [12.2, 11.8, 12.5, 12.1, 12.8, currentEfficiency],
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                display: false
            },
            y: {
                beginAtZero: false,
                ticks: {
                    callback: function(value) {
                        return value + ' km/L';
                    }
                }
            }
        },
        elements: {
            point: {
                radius: 4,
                hoverRadius: 6
            }
        }
    }
});
</script>
@stop
