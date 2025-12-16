@extends('layouts.dashboard')

@section('title', 'Crop Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>{{ $crop->name }} <small class="text-muted">({{ $crop->crop_id }})</small></h1>
            <p class="text-muted mb-0">Crop variety management, planting tracking and agricultural production monitoring</p>
        </div>
        <div>
            <a href="{{ route('crops.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Crops
            </a>
            <a href="{{ route('crops.edit', $crop) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Crop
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

    <!-- Crop Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Category</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Crop classification
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $crop->type == 'annual' ? 'success' : ($crop->type == 'perennial' ? 'warning' : 'info') }} elevation-1">
                    <i class="fas fa-{{ $crop->type == 'annual' ? 'calendar' : ($crop->type == 'perennial' ? 'infinity' : 'calendar-alt') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Crop Type</span>
                    <span class="info-box-number">{{ ucfirst($crop->type ?? 'Annual') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $crop->type == 'annual' ? 'success' : ($crop->type == 'perennial' ? 'warning' : 'info') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Growing cycle
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Growing Period</span>
                    <span class="info-box-number">{{ $crop->growing_days_min ?? $crop->growing_days_max ?? 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($crop->growing_days_min ?? 90) / 365) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($crop->growing_days_min && $crop->growing_days_max && $crop->growing_days_min != $crop->growing_days_max)
                            {{ $crop->growing_days_min }}-{{ $crop->growing_days_max }} days
                        @elseif($crop->growing_days_min || $crop->growing_days_max)
                            {{ $crop->growing_days_min ?? $crop->growing_days_max }} days
                        @else
                            Not specified
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Plantings</span>
                    <span class="info-box-number">{{ $crop->totalPlantings ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($crop->totalPlantings ?? 0) / 10) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        All time plantings
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Crop Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="cropTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="growing-tab" data-toggle="tab" href="#growing" role="tab" aria-controls="growing" aria-selected="false">
                                <i class="fas fa-leaf mr-1"></i> Growing Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="plantings-tab" data-toggle="tab" href="#plantings" role="tab" aria-controls="plantings" aria-selected="false">
                                <i class="fas fa-seedling mr-1"></i> Plantings
                            </a>
                        </li>
                        @if($crop->description || $crop->planting_instructions || $crop->harvesting_instructions)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes & Instructions
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="cropTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Crop Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Crop ID</th>
                                                <td><span class="badge badge-primary">{{ $crop->crop_id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-seedling mr-2 text-info"></i>Crop Name</th>
                                                <td><strong>{{ $crop->name }}</strong></td>
                                            </tr>
                                            @if($crop->scientific_name)
                                            <tr>
                                                <th><i class="fas fa-dna mr-2 text-success"></i>Scientific Name</th>
                                                <td><em>{{ $crop->scientific_name }}</em></td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-warning"></i>Category</th>
                                                <td>
                                                    <span class="badge badge-light">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-info"></i>Type</th>
                                                <td>
                                                    @if ($crop->type == 'annual')
                                                        <span class="badge badge-success">Annual</span>
                                                    @elseif ($crop->type == 'perennial')
                                                        <span class="badge badge-warning">Perennial</span>
                                                    @elseif ($crop->type == 'biennial')
                                                        <span class="badge badge-info">Biennial</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($crop->type ?? 'Annual') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($crop->growing_days_min || $crop->growing_days_max)
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-primary"></i>Growing Period</th>
                                                <td>
                                                    @if($crop->growing_days_min && $crop->growing_days_max && $crop->growing_days_min != $crop->growing_days_max)
                                                        {{ $crop->growing_days_min }}-{{ $crop->growing_days_max }} days
                                                    @else
                                                        {{ $crop->growing_days_min ?? $crop->growing_days_max }} days
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $crop->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $crop->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Growing Information Tab -->
                        <div class="tab-pane fade" id="growing" role="tabpanel" aria-labelledby="growing-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-leaf mr-2"></i>Growing Requirements & Information</h5>
                                    
                                    @if($crop->growing_days_min || $crop->growing_days_max)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Growing Timeline</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="timeline">
                                                <div class="row text-center">
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon bg-success">
                                                                <i class="fas fa-seed text-white"></i>
                                                            </div>
                                                            <h6>Planting</h6>
                                                            <small class="text-muted">Day 0</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon bg-info">
                                                                <i class="fas fa-sprout text-white"></i>
                                                            </div>
                                                            <h6>Germination</h6>
                                                            <small class="text-muted">Day 7-14</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon bg-warning">
                                                                <i class="fas fa-leaf text-white"></i>
                                                            </div>
                                                            <h6>Growth Phase</h6>
                                                            <small class="text-muted">Day 15-{{ intval(($crop->growing_days_min ?? $crop->growing_days_max ?? 90) * 0.8) }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon bg-success">
                                                                <i class="fas fa-cut text-white"></i>
                                                            </div>
                                                            <h6>Harvest</h6>
                                                            <small class="text-muted">Day {{ $crop->growing_days_min ?? $crop->growing_days_max ?? 90 }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($crop->expected_yield_min || $crop->expected_yield_max || $crop->water_requirement || $crop->optimal_temperature_min)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Requirement</th>
                                                    <th>Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($crop->expected_yield_min || $crop->expected_yield_max)
                                                <tr>
                                                    <th><i class="fas fa-chart-line mr-2 text-success"></i>Expected Yield</th>
                                                    <td>
                                                        @if($crop->expected_yield_min && $crop->expected_yield_max && $crop->expected_yield_min != $crop->expected_yield_max)
                                                            {{ number_format($crop->expected_yield_min, 2) }} - {{ number_format($crop->expected_yield_max, 2) }} {{ $crop->yield_unit ?? 'kg/ha' }}
                                                        @else
                                                            {{ number_format($crop->expected_yield_min ?? $crop->expected_yield_max, 2) }} {{ $crop->yield_unit ?? 'kg/ha' }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @if($crop->water_requirement)
                                                <tr>
                                                    <th><i class="fas fa-tint mr-2 text-info"></i>Water Requirement</th>
                                                    <td>{{ $crop->water_requirement }} mm</td>
                                                </tr>
                                                @endif
                                                @if($crop->optimal_temperature_min || $crop->optimal_temperature_max)
                                                <tr>
                                                    <th><i class="fas fa-thermometer-half mr-2 text-warning"></i>Optimal Temperature</th>
                                                    <td>
                                                        @if($crop->optimal_temperature_min && $crop->optimal_temperature_max && $crop->optimal_temperature_min != $crop->optimal_temperature_max)
                                                            {{ $crop->optimal_temperature_min }}°C - {{ $crop->optimal_temperature_max }}°C
                                                        @else
                                                            {{ $crop->optimal_temperature_min ?? $crop->optimal_temperature_max }}°C
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                                @if($crop->optimal_ph_min || $crop->optimal_ph_max)
                                                <tr>
                                                    <th><i class="fas fa-vial mr-2 text-primary"></i>Optimal pH</th>
                                                    <td>
                                                        @if($crop->optimal_ph_min && $crop->optimal_ph_max && $crop->optimal_ph_min != $crop->optimal_ph_max)
                                                            {{ $crop->optimal_ph_min }} - {{ $crop->optimal_ph_max }}
                                                        @else
                                                            {{ $crop->optimal_ph_min ?? $crop->optimal_ph_max }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            No specific growing requirements recorded for this crop yet.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Plantings Tab -->
                        <div class="tab-pane fade" id="plantings" role="tabpanel" aria-labelledby="plantings-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-seedling mr-2"></i>Crop Plantings History</h5>
                                    
                                    @if($crop->cropPlantings && $crop->cropPlantings->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Field</th>
                                                        <th>Planting Date</th>
                                                        <th>Area</th>
                                                        <th>Expected Harvest</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($crop->cropPlantings->take(10) as $planting)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $planting->field->field_name ?? 'Field #' . $planting->field_id }}</strong>
                                                        </td>
                                                        <td>{{ $planting->planting_date ? $planting->planting_date->format('M d, Y') : 'N/A' }}</td>
                                                        <td>{{ $planting->area_planted ? number_format($planting->area_planted, 2) : 'N/A' }}</td>
                                                        <td>
                                                            @if(isset($planting->expected_harvest_date))
                                                                {{ $planting->expected_harvest_date->format('M d, Y') }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-{{ $planting->status == 'active' ? 'success' : ($planting->status == 'harvested' ? 'info' : 'secondary') }}">
                                                                {{ ucfirst($planting->status ?? 'Unknown') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            No plantings found for this crop yet.
                                            <a href="#" class="btn btn-sm btn-primary ml-2">Create First Planting</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($crop->description || $crop->planting_instructions || $crop->harvesting_instructions)
                        <!-- Notes & Instructions Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Notes & Instructions</h5>
                                    
                                    @if($crop->description)
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Description</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $crop->description }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($crop->planting_instructions)
                                    <div class="card border-success mb-3">
                                        <div class="card-header bg-success">
                                            <h6 class="mb-0 text-white"><i class="fas fa-seedling mr-2"></i>Planting Instructions</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $crop->planting_instructions }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($crop->harvesting_instructions)
                                    <div class="card border-warning mb-3">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0 text-white"><i class="fas fa-cut mr-2"></i>Harvesting Instructions</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $crop->harvesting_instructions }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('crops.destroy', $crop) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this crop? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Crop
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Crop Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Crop Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-seedling fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $crop->name }}</h4>
                    @if($crop->scientific_name)
                    <p class="text-muted"><em>{{ $crop->scientific_name }}</em></p>
                    @endif
                    <p class="text-muted">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</p>
                    <p>
                        @if($crop->type == 'annual')
                            <span class="badge badge-success">Annual Crop</span>
                        @elseif($crop->type == 'perennial')
                            <span class="badge badge-warning">Perennial Crop</span>
                        @elseif($crop->type == 'biennial')
                            <span class="badge badge-info">Biennial Crop</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($crop->type ?? 'Annual') }}</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $crop->crop_id }}</h5>
                                <span class="description-text">CROP ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $crop->totalPlantings ?? 0 }}</h5>
                                <span class="description-text">PLANTINGS</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('crops.edit', $crop) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Crop
                    </a>
                </div>
            </div>

            <!-- Crop Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Crop Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Category:</span>
                        <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Type:</span>
                        <span>
                            @if($crop->type == 'annual')
                                <span class="badge badge-success">Annual</span>
                            @elseif($crop->type == 'perennial')
                                <span class="badge badge-warning">Perennial</span>
                            @elseif($crop->type == 'biennial')
                                <span class="badge badge-info">Biennial</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($crop->type ?? 'Annual') }}</span>
                            @endif
                        </span>
                    </div>
                    @if($crop->growing_days_min || $crop->growing_days_max)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Growing Period:</span>
                        <span>
                            @if($crop->growing_days_min && $crop->growing_days_max && $crop->growing_days_min != $crop->growing_days_max)
                                {{ $crop->growing_days_min }}-{{ $crop->growing_days_max }} days
                            @else
                                {{ $crop->growing_days_min ?? $crop->growing_days_max }} days
                            @endif
                        </span>
                    </div>
                    @endif
                    @if($crop->expected_yield_min || $crop->expected_yield_max)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Expected Yield:</span>
                        <span class="text-success font-weight-bold">
                            @if($crop->expected_yield_min && $crop->expected_yield_max && $crop->expected_yield_min != $crop->expected_yield_max)
                                {{ number_format($crop->expected_yield_min, 1) }}-{{ number_format($crop->expected_yield_max, 1) }} {{ $crop->yield_unit ?? 'kg/ha' }}
                            @else
                                {{ number_format($crop->expected_yield_min ?? $crop->expected_yield_max, 1) }} {{ $crop->yield_unit ?? 'kg/ha' }}
                            @endif
                        </span>
                    </div>
                    @endif
                    @if($crop->water_requirement)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Water Requirement:</span>
                        <span>{{ $crop->water_requirement }} mm</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Plantings:</span>
                        <span class="text-info font-weight-bold">{{ $crop->totalPlantings ?? 0 }}</span>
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
                        <a href="#" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> New Planting
                        </a>
                        <a href="{{ route('crops.edit', $crop) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Crop
                        </a>
                        @if($crop->image_path)
                        <button class="btn btn-success btn-block" onclick="viewImage()">
                            <i class="fas fa-image mr-2"></i> View Image
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="printCropInfo()">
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
.timeline {
    position: relative;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 12.5%;
    right: 12.5%;
    height: 2px;
    background: #dee2e6;
    z-index: 0;
}

.timeline-icon {
    position: relative;
    z-index: 1;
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
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function viewImage() {
    @if($crop->image_path)
    const imageUrl = '{{ asset($crop->image_path) }}';
    window.open(imageUrl, '_blank');
    @else
    alert('No image available for this crop');
    @endif
}

function printCropInfo() {
    window.print();
}
</script>
@stop
