@extends('layouts.dashboard')

@section('title', 'Farm Details - ' . $farm->name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tractor mr-2"></i>Farm Details</h1>
            <p class="text-muted mb-0">{{ $farm->code }} - {{ $farm->location }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.farms.edit', $farm) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>Edit
            </a>
            <a href="{{ route('poultry.farms.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left mr-1"></i>Back to Farms
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Status Alert -->
    @if($farm->status === 'maintenance')
        <div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-tools mr-2"></i>
            <strong>Maintenance:</strong> This farm is currently under maintenance.
        </div>
    @elseif($farm->status === 'inactive')
        <div class="alert alert-secondary alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-pause-circle mr-2"></i>
            <strong>Inactive:</strong> This farm is currently inactive.
        </div>
    @elseif($farm->status === 'active')
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-check-circle mr-2"></i>
            <strong>Active:</strong> This farm is operational and active.
        </div>
    @endif

    <!-- Key Metrics Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info elevation-2">
                <div class="inner">
                    <h3>{{ number_format($farm->total_capacity) }}</h3>
                    <p>Total Capacity (Birds)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success elevation-2">
                <div class="inner">
                    <h3>{{ number_format($stats['total_birds']) }}</h3>
                    <p>Current Birds</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dove"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $stats['utilization_rate'] > 80 ? 'danger' : ($stats['utilization_rate'] > 60 ? 'warning' : 'success') }} elevation-2">
                <div class="inner">
                    <h3>{{ number_format($stats['utilization_rate'], 1) }}%</h3>
                    <p>Utilization Rate</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary elevation-2">
                <div class="inner">
                    <h3>{{ $stats['active_batches'] }}</h3>
                    <p>Active Batches</p>
                </div>
                <div class="icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Farm Information -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Farm Information</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Farm Name:</dt>
                        <dd class="col-sm-7"><strong>{{ $farm->name }}</strong></dd>

                        <dt class="col-sm-5">Farm Code:</dt>
                        <dd class="col-sm-7">{{ $farm->code }}</dd>

                        <dt class="col-sm-5">Location:</dt>
                        <dd class="col-sm-7">{{ $farm->location }}</dd>

                        @if($farm->latitude && $farm->longitude)
                            <dt class="col-sm-5">Coordinates:</dt>
                            <dd class="col-sm-7">{{ $farm->latitude }}, {{ $farm->longitude }}</dd>
                        @endif

                        <dt class="col-sm-5">Farm Type:</dt>
                        <dd class="col-sm-7">
                            <span class="badge badge-{{ $farm->farm_type === 'broiler' ? 'success' : ($farm->farm_type === 'layer' ? 'info' : 'primary') }}">
                                {{ ucfirst($farm->farm_type) }}
                            </span>
                        </dd>

                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7">
                            <span class="badge badge-{{ $farm->status === 'active' ? 'success' : ($farm->status === 'maintenance' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($farm->status) }}
                            </span>
                        </dd>

                        <dt class="col-sm-5">Manager:</dt>
                        <dd class="col-sm-7">{{ $farm->manager ? $farm->manager->name : 'Not Assigned' }}</dd>

                        @if($farm->established_date)
                            <dt class="col-sm-5">Established:</dt>
                            <dd class="col-sm-7">{{ \Carbon\Carbon::parse($farm->established_date)->format('M d, Y') }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-info elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Capacity & Utilization</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-6">Total Capacity:</dt>
                        <dd class="col-sm-6"><strong>{{ number_format($farm->total_capacity) }} birds</strong></dd>

                        <dt class="col-sm-6">Available Capacity:</dt>
                        <dd class="col-sm-6"><strong>{{ number_format($stats['available_capacity']) }} birds</strong></dd>

                        <dt class="col-sm-6">Current Utilization:</dt>
                        <dd class="col-sm-6"><strong>{{ number_format($stats['utilization_rate'], 1) }}%</strong></dd>

                        <dt class="col-sm-6">Total Houses:</dt>
                        <dd class="col-sm-6">{{ $stats['total_houses'] }}</dd>

                        <dt class="col-sm-6">Occupied Houses:</dt>
                        <dd class="col-sm-6">{{ $stats['occupied_houses'] }}</dd>

                        <dt class="col-sm-6">Active Batches:</dt>
                        <dd class="col-sm-6">{{ $stats['active_batches'] }}</dd>

                        <dt class="col-sm-6">Current Birds:</dt>
                        <dd class="col-sm-6"><strong>{{ number_format($stats['total_birds']) }}</strong></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    @if($farm->contact_person || $farm->phone || $farm->email)
        <div class="row">
            <div class="col-md-12">
                <div class="card card-warning elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-address-book mr-1"></i>Contact Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($farm->contact_person)
                                <div class="col-md-4">
                                    <div class="info-box bg-light elevation-1">
                                        <span class="info-box-icon bg-info"><i class="fas fa-user"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Contact Person</span>
                                            <span class="info-box-number">{{ $farm->contact_person }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($farm->phone)
                                <div class="col-md-4">
                                    <div class="info-box bg-light elevation-1">
                                        <span class="info-box-icon bg-success"><i class="fas fa-phone"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Phone Number</span>
                                            <span class="info-box-number">{{ $farm->phone }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($farm->email)
                                <div class="col-md-4">
                                    <div class="info-box bg-light elevation-1">
                                        <span class="info-box-icon bg-primary"><i class="fas fa-envelope"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Email Address</span>
                                            <span class="info-box-number">{{ $farm->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Houses and Batches -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-home mr-1"></i>Poultry Houses</h3>
                </div>
                <div class="card-body p-0">
                    @if($farm->houses->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>House Name</th>
                                    <th class="text-center">Capacity</th>
                                    <th class="text-center">Occupied</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($farm->houses as $house)
                                    <tr>
                                        <td>{{ $house->house_name }}</td>
                                        <td class="text-center">{{ number_format($house->capacity) }}</td>
                                        <td class="text-center">{{ number_format($house->current_occupancy) }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-{{ $house->status === 'active' ? 'success' : ($house->status === 'maintenance' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($house->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-home fa-2x mb-2"></i>
                            <p>No houses created yet</p>
                        </div>
                    @endif
                </div>
                @if($farm->houses->count() > 0)
                    <div class="card-footer">
                        <a href="{{ route('poultry.houses.index', ['farm_id' => $farm->id]) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-list mr-1"></i>View All Houses
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-primary elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-1"></i>Active Batches</h3>
                </div>
                <div class="card-body p-0">
                    @if($farm->batches()->active()->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Batch Code</th>
                                    <th class="text-center">Birds</th>
                                    <th class="text-center">Age</th>
                                    <th class="text-center">Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($farm->batches()->active()->take(5)->get() as $batch)
                                    <tr>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $batch) }}">{{ $batch->batch_code }}</a>
                                        </td>
                                        <td class="text-center">{{ number_format($batch->current_quantity) }}</td>
                                        <td class="text-center">{{ $batch->current_age }} days</td>
                                        <td class="text-center">
                                            <span class="badge badge-{{ $batch->batch_type === 'broiler' ? 'success' : 'info' }}">
                                                {{ ucfirst($batch->batch_type) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-layer-group fa-2x mb-2"></i>
                            <p>No active batches</p>
                        </div>
                    @endif
                </div>
                @if($farm->batches()->active()->count() > 0)
                    <div class="card-footer">
                        <a href="{{ route('poultry.batches.index', ['farm_id' => $farm->id]) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list mr-1"></i>View All Batches
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Production Cycles -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-secondary elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i>Recent Production Cycles</h3>
                </div>
                <div class="card-body p-0">
                    @if($farm->cycles->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Cycle Name</th>
                                    <th>Type</th>
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Total Birds</th>
                                    <th class="text-center">Batches</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($farm->cycles as $cycle)
                                    <tr>
                                        <td>
                                            <a href="{{ route('poultry.cycles.show', $cycle) }}">{{ $cycle->cycle_name }}</a>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $cycle->production_type === 'broiler' ? 'success' : 'info' }}">
                                                {{ ucfirst($cycle->production_type) }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($cycle->start_date)->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $cycle->status === 'active' ? 'success' : ($cycle->status === 'completed' ? 'secondary' : 'primary') }}">
                                                {{ ucfirst($cycle->status) }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ number_format($cycle->total_birds) }}</td>
                                        <td class="text-center">{{ $cycle->total_batches }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                            <p>No production cycles yet</p>
                        </div>
                    @endif
                </div>
                @if($farm->cycles->count() > 5)
                    <div class="card-footer">
                        <a href="{{ route('poultry.cycles.index', ['farm_id' => $farm->id]) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-list mr-1"></i>View All Cycles
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($farm->description)
        <div class="row">
            <div class="col-md-12">
                <div class="card card-default elevation-2">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-file-alt mr-1"></i>Description</h3>
                    </div>
                    <div class="card-body">
                        {{ $farm->description }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tasks mr-1"></i>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('poultry.houses.create', ['farm_id' => $farm->id]) }}" class="btn btn-success mr-2">
                        <i class="fas fa-plus-circle mr-1"></i>Add House
                    </a>
                    <a href="{{ route('poultry.cycles.create', ['farm_id' => $farm->id]) }}" class="btn btn-info mr-2">
                        <i class="fas fa-calendar-plus mr-1"></i>Create Cycle
                    </a>
                    <a href="{{ route('poultry.batches.create', ['farm_id' => $farm->id]) }}" class="btn btn-primary mr-2">
                        <i class="fas fa-layer-group mr-1"></i>Create Batch
                    </a>
                    <a href="{{ route('poultry.farms.dashboard', $farm) }}" class="btn btn-warning mr-2">
                        <i class="fas fa-tachometer-alt mr-1"></i>View Dashboard
                    </a>
                    <a href="{{ route('poultry.farms.performance', $farm) }}" class="btn btn-secondary">
                        <i class="fas fa-chart-line mr-1"></i>Performance Report
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .info-box-number {
        font-size: 1.2rem;
        font-weight: bold;
    }
    .small-box h3 {
        font-size: 2rem;
    }
    dl dt {
        font-weight: 500;
    }
</style>
@stop
