@extends('layouts.dashboard')

@section('title', 'Maintenance Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tools mr-2"></i>Maintenance Record Details <small class="text-muted">({{ $maintenanceLog->maintenance_date ? $maintenanceLog->maintenance_date->format('M d, Y') : date('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Comprehensive maintenance tracking and service history for {{ $maintenanceLog->vehicle->make ?? 'Toyota' }} {{ $maintenanceLog->vehicle->model ?? 'Hilux' }}</p>
        </div>
        <div>
            <a href="{{ route('vehicle-maintenance-logs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Maintenance Logs
            </a>
            <a href="{{ route('vehicle-maintenance-logs.edit', $maintenanceLog->id ?? 1) }}" class="btn btn-primary">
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

    <!-- Maintenance Record Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tools"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Service Type</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $maintenanceLog->service_type ?? 'oil_change')) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Maintenance performed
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
                    <span class="info-box-number">${{ number_format($maintenanceLog->total_cost ?? 125, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min(($maintenanceLog->total_cost ?? 125) / 500 * 100, 100) }}%"></div>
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
                    <span class="info-box-number">{{ number_format($maintenanceLog->odometer_reading ?? 15000, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($maintenanceLog->odometer_reading ?? 15000) / 100000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        km reading
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $maintenanceLog->status ?? 'completed';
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
                        Current status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Maintenance Record Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="maintenanceLogTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-tools mr-1"></i> Service Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="cost-tab" data-toggle="tab" href="#cost" role="tab" aria-controls="cost" aria-selected="false">
                                <i class="fas fa-calculator mr-1"></i> Cost Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab" aria-controls="schedule" aria-selected="false">
                                <i class="fas fa-calendar mr-1"></i> Schedule
                            </a>
                        </li>
                        @if($maintenanceLog->notes ?? 'Regular maintenance service completed successfully.')
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="maintenanceLogTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Maintenance Record Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $maintenanceLog->id ?? 1 }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-truck mr-2 text-info"></i>Vehicle</th>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="vehicle-icon me-2">
                                                            <i class="fas fa-truck text-primary mr-2"></i>
                                                        </div>
                                                        <div>
                                                            <strong>{{ $maintenanceLog->vehicle->make ?? 'Toyota' }} {{ $maintenanceLog->vehicle->model ?? 'Hilux' }}</strong>
                                                            <br><small class="text-muted">{{ $maintenanceLog->vehicle->license_plate ?? 'ABC-123' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Service Date</th>
                                                <td><strong>{{ $maintenanceLog->maintenance_date ? $maintenanceLog->maintenance_date->format('F d, Y') : date('F d, Y') }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cogs mr-2 text-warning"></i>Maintenance Type</th>
                                                <td><span class="badge badge-info">{{ ucfirst($maintenanceLog->maintenance_type ?? 'preventive') }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tools mr-2 text-primary"></i>Service Type</th>
                                                <td><span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $maintenanceLog->service_type ?? 'oil_change')) }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tachometer-alt mr-2 text-warning"></i>Odometer Reading</th>
                                                <td>{{ number_format($maintenanceLog->odometer_reading ?? 15000, 1) }} km</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Total Cost</th>
                                                <td class="font-weight-bold text-success">${{ number_format($maintenanceLog->total_cost ?? 125, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-{{ $status == 'completed' ? 'check-circle' : ($status == 'in_progress' ? 'clock' : ($status == 'scheduled' ? 'calendar' : 'times-circle')) }} mr-2 text-{{ $statusColor }}"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $statusColor }}">
                                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Record Created</th>
                                                <td>{{ $maintenanceLog->created_at ? $maintenanceLog->created_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $maintenanceLog->updated_at ? $maintenanceLog->updated_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Service Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-tools mr-2"></i>Service Details</h5>
                                    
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
                                                    <th><i class="fas fa-cogs mr-2 text-primary"></i>Maintenance Type</th>
                                                    <td><span class="badge badge-info">{{ ucfirst($maintenanceLog->maintenance_type ?? 'preventive') }}</span></td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-tools mr-2 text-info"></i>Service Type</th>
                                                    <td><span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $maintenanceLog->service_type ?? 'oil_change')) }}</span></td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-store mr-2 text-warning"></i>Service Provider</th>
                                                    <td>{{ $maintenanceLog->service_provider ?? 'Main Street Auto Service' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-user-tie mr-2 text-primary"></i>Technician</th>
                                                    <td>{{ $maintenanceLog->technician ?? 'John Doe' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-tachometer-alt mr-2 text-primary"></i>Odometer Reading</th>
                                                    <td>{{ number_format($maintenanceLog->odometer_reading ?? 15000, 1) }} km</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-success"></i>Service Date</th>
                                                    <td>{{ $maintenanceLog->maintenance_date ? $maintenanceLog->maintenance_date->format('F d, Y') : date('F d, Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-list mr-2 text-info"></i>Parts Replaced</th>
                                                    <td>{{ $maintenanceLog->parts_replaced ?? 'Oil filter, Air filter' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Service Description</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $maintenanceLog->description ?? 'Regular oil change and filter replacement service performed by certified technicians.' }}</p>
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
                                    
                                    <div class="card border-info mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-dollar-sign mr-2"></i>Cost Breakdown</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3">
                                                    <div class="info-box bg-primary text-white">
                                                        <i class="fas fa-wrench"></i>
                                                        <h6>${{ number_format($maintenanceLog->labor_cost ?? 50, 2) }}</h6>
                                                        <small>Labor Cost</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-info text-white">
                                                        <i class="fas fa-cogs"></i>
                                                        <h6>${{ number_format($maintenanceLog->parts_cost ?? 60, 2) }}</h6>
                                                        <small>Parts Cost</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-warning text-white">
                                                        <i class="fas fa-plus"></i>
                                                        <h6>${{ number_format($maintenanceLog->other_costs ?? 15, 2) }}</h6>
                                                        <small>Other Costs</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="info-box bg-success text-white">
                                                        <i class="fas fa-calculator"></i>
                                                        <h6>${{ number_format($maintenanceLog->total_cost ?? 125, 2) }}</h6>
                                                        <small>Total Cost</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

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
                                                    <td class="font-weight-bold">${{ number_format($maintenanceLog->total_cost ?? 125, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-clock mr-2 text-primary"></i>Labor Hours</th>
                                                    <td>{{ $maintenanceLog->labor_hours ?? '2.0' }} hours</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-money-bill-wave mr-2 text-info"></i>Labor Rate</th>
                                                    <td>${{ number_format($maintenanceLog->labor_rate ?? 25, 2) }}/hour</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-route mr-2 text-primary"></i>Cost per km</th>
                                                    <td>${{ number_format(($maintenanceLog->total_cost ?? 125) / (($maintenanceLog->odometer_reading ?? 15000) / 1000), 3) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-warning"></i>Monthly estimate</th>
                                                    <td>${{ number_format(($maintenanceLog->total_cost ?? 125) * 2, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-alt mr-2 text-danger"></i>Yearly estimate</th>
                                                    <td>${{ number_format(($maintenanceLog->total_cost ?? 125) * 12, 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Tab -->
                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calendar mr-2"></i>Service Schedule</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Schedule Item</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-success"></i>Service Date</th>
                                                    <td>{{ $maintenanceLog->maintenance_date ? $maintenanceLog->maintenance_date->format('F d, Y') : date('F d, Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-plus mr-2 text-primary"></i>Next Service Date</th>
                                                    <td>
                                                        @php 
                                                            $nextDate = $maintenanceLog->next_service_date ?? \Carbon\Carbon::now()->addDays(90);
                                                            $isDue = $nextDate->isPast();
                                                        @endphp
                                                        <span class="{{ $isDue ? 'text-danger fw-bold' : 'text-success' }}">
                                                            {{ $nextDate->format('F d, Y') }}
                                                            @if($isDue)
                                                                <i class="fas fa-exclamation-triangle ml-1"></i>
                                                            @endif
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-tachometer-alt mr-2 text-info"></i>Next Service Odometer</th>
                                                    <td>{{ number_format($maintenanceLog->next_service_odometer ?? 20000, 0) }} km</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-shield-alt mr-2 text-warning"></i>Warranty Expiry</th>
                                                    <td>{{ $maintenanceLog->warranty_expiry ? $maintenanceLog->warranty_expiry->format('F d, Y') : 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-clock mr-2 text-primary"></i>Days Until Next Service</th>
                                                    <td>
                                                        @php $daysUntil = $nextDate->diffInDays(now(), false); @endphp
                                                        <span class="badge badge-{{ $daysUntil <= 7 ? 'danger' : ($daysUntil <= 30 ? 'warning' : 'success') }}">
                                                            {{ $daysUntil > 0 ? $daysUntil . ' days' : 'Overdue by ' . abs($daysUntil) . ' days' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($maintenanceLog->notes ?? 'Regular maintenance service completed successfully.')
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Maintenance Record Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Additional Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $maintenanceLog->notes ?? 'Regular maintenance service completed successfully.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('vehicle-maintenance-logs.destroy', $maintenanceLog->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this maintenance record? This action cannot be undone.')">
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
            <!-- Maintenance Record Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools mr-1"></i>
                        Maintenance Record Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-tools fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $maintenanceLog->maintenance_date ? $maintenanceLog->maintenance_date->format('M d, Y') : date('M d, Y') }}</h4>
                    <p class="text-muted">{{ $maintenanceLog->vehicle->make ?? 'Toyota' }} {{ $maintenanceLog->vehicle->model ?? 'Hilux' }}</p>
                    <p class="text-muted">{{ $maintenanceLog->vehicle->license_plate ?? 'ABC-123' }}</p>
                    <p>
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">${{ number_format($maintenanceLog->total_cost ?? 125, 0) }}</h5>
                                <span class="description-text">TOTAL COST</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($maintenanceLog->odometer_reading ?? 15000, 0) }}</h5>
                                <span class="description-text">ODOMETER (KM)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('vehicle-maintenance-logs.edit', $maintenanceLog->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Record
                    </a>
                </div>
            </div>

            <!-- Maintenance Record Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Record Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Service Type:</span>
                        <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $maintenanceLog->service_type ?? 'oil_change')) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Maintenance Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($maintenanceLog->maintenance_type ?? 'preventive') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Cost:</span>
                        <span class="text-success font-weight-bold">${{ number_format($maintenanceLog->total_cost ?? 125, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Odometer:</span>
                        <span>{{ number_format($maintenanceLog->odometer_reading ?? 15000, 1) }} km</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Service Provider:</span>
                        <span class="text-primary font-weight-bold">{{ $maintenanceLog->service_provider ?? 'Main Street Auto Service' }}</span>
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
                        <a href="{{ route('vehicle-maintenance-logs.create', ['vehicle_id' => $maintenanceLog->vehicle->id ?? 1]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-tools mr-2"></i> Schedule Maintenance
                        </a>
                        <a href="{{ route('vehicle-fuel-logs.create', ['vehicle_id' => $maintenanceLog->vehicle->id ?? 1]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-gas-pump mr-2"></i> Add Fuel Record
                        </a>
                        <a href="{{ route('vehicle-maintenance-logs.edit', $maintenanceLog->id ?? 1) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Record
                        </a>
                        <a href="{{ route('vehicle-maintenance-logs.create') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Record
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printMaintenanceRecord()">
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

function printMaintenanceRecord() {
    window.print();
}
</script>
@stop
