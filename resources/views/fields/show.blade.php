@extends('layouts.dashboard')

@section('title', 'Field Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-map-marked-alt mr-2"></i>Field #{{ $field->field_id }} <small class="text-muted">({{ $field->field_name }})</small></h1>
            <p class="text-muted mb-0">Field management, crop tracking and agricultural operations monitoring</p>
        </div>
        <div>
            <a href="{{ route('fields.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Fields
            </a>
            <a href="{{ route('fields.edit', $field) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Field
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

    <!-- Field Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-expand-arrows-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Field Size</span>
                    <span class="info-box-number">{{ number_format($field->size, 1) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($field->size / 50) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ ucfirst($field->size_unit ?? 'acres') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $field->status == 'active' ? 'success' : ($field->status == 'fallow' ? 'warning' : 'secondary') }} elevation-1">
                    <i class="fas fa-{{ $field->status == 'active' ? 'leaf' : ($field->status == 'fallow' ? 'pause-circle' : 'ban') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Field Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $field->status)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $field->status == 'active' ? 'success' : ($field->status == 'fallow' ? 'warning' : 'secondary') }}" style="width: 100%"></div>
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
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Plantings</span>
                    <span class="info-box-number">{{ $currentPlantings->count() ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($currentPlantings->count() ?? 0) / 5) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current crops
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-mountain"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Soil Type</span>
                    <span class="info-box-number">{{ $field->soil_type ? ucfirst($field->soil_type) : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $field->soil_type ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($field->ph_level)
                            pH {{ $field->ph_level }}
                        @else
                            Soil composition
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Field Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="fieldTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="plantings-tab" data-toggle="tab" href="#plantings" role="tab" aria-controls="plantings" aria-selected="false">
                                <i class="fas fa-leaf mr-1"></i> Current Plantings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="activities-tab" data-toggle="tab" href="#activities" role="tab" aria-controls="activities" aria-selected="false">
                                <i class="fas fa-tasks mr-1"></i> Activities
                            </a>
                        </li>
                        @if($field->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="fieldTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Field Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Field ID</th>
                                                <td><span class="badge badge-primary">{{ $field->field_id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map mr-2 text-info"></i>Field Name</th>
                                                <td><strong>{{ $field->field_name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-expand-arrows-alt mr-2 text-success"></i>Size</th>
                                                <td>
                                                    {{ number_format($field->size, 2) }} {{ $field->size_unit ?? 'acres' }}
                                                    @if($field->area_hectares && $field->size_unit != 'hectare')
                                                        ({{ number_format($field->area_hectares, 2) }} hectares)
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($field->status == 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @elseif ($field->status == 'fallow')
                                                        <span class="badge badge-warning">Fallow</span>
                                                    @elseif ($field->status == 'under_preparation')
                                                        <span class="badge badge-info">Under Preparation</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $field->status)) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($field->location)
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Location</th>
                                                <td>{{ $field->location }}</td>
                                            </tr>
                                            @endif
                                            @if($field->soil_type)
                                            <tr>
                                                <th><i class="fas fa-mountain mr-2 text-secondary"></i>Soil Type</th>
                                                <td>
                                                    <span class="badge badge-light">{{ ucfirst($field->soil_type) }}</span>
                                                    @if($field->ph_level)
                                                        <small class="text-muted ml-2">pH: {{ $field->ph_level }}</small>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            @if($field->irrigation_type && $field->irrigation_type != 'none')
                                            <tr>
                                                <th><i class="fas fa-tint mr-2 text-info"></i>Irrigation</th>
                                                <td>{{ ucfirst(str_replace('_', ' ', $field->irrigation_type)) }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $field->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $field->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Current Plantings Tab -->
                        <div class="tab-pane fade" id="plantings" role="tabpanel" aria-labelledby="plantings-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-leaf mr-2"></i>Current Active Plantings</h5>
                                    
                                    @if($currentPlantings && $currentPlantings->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Crop</th>
                                                        <th>Planting Date</th>
                                                        <th>Area</th>
                                                        <th>Expected Harvest</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($currentPlantings as $planting)
                                                    <tr>
                                                        <td>
                                                            <strong>{{ $planting->crop->name ?? 'Unknown Crop' }}</strong>
                                                            @if(isset($planting->crop->variety))
                                                                <br><small class="text-muted">{{ $planting->crop->variety }}</small>
                                                            @endif
                                                        </td>
                                                        <td>{{ $planting->planting_date ? $planting->planting_date->format('M d, Y') : 'N/A' }}</td>
                                                        <td>{{ $planting->area_planted ?? 'N/A' }}</td>
                                                        <td>
                                                            @if(isset($planting->expected_harvest_date))
                                                                {{ $planting->expected_harvest_date->format('M d, Y') }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-{{ $planting->status == 'active' ? 'success' : 'secondary' }}">
                                                                {{ ucfirst($planting->status) }}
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
                                            No active plantings found for this field.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Activities Tab -->
                        <div class="tab-pane fade" id="activities" role="tabpanel" aria-labelledby="activities-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-tasks mr-2"></i>Recent Field Activities</h5>
                                    
                                    @if($activities && $activities->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Activity</th>
                                                        <th>Description</th>
                                                        <th>Status</th>
                                                        <th>Cost</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($activities as $activity)
                                                    <tr>
                                                        <td>{{ $activity->activity_date ? $activity->activity_date->format('M d, Y') : 'N/A' }}</td>
                                                        <td><strong>{{ $activity->activity_type ?? 'Unknown' }}</strong></td>
                                                        <td>{{ Str::limit($activity->description ?? '', 50) }}</td>
                                                        <td>
                                                            <span class="badge badge-{{ $activity->status == 'completed' ? 'success' : 'warning' }}">
                                                                {{ ucfirst($activity->status ?? 'pending') }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if(isset($activity->cost))
                                                                KSH {{ number_format($activity->cost, 2) }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            No activities recorded for this field yet.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($field->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Field Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $field->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('fields.destroy', $field) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this field? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Field
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Field Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map-marked-alt mr-1"></i>
                        Field Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-map-marked-alt fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $field->field_name }}</h4>
                    <p class="text-muted">{{ number_format($field->size, 1) }} {{ $field->size_unit ?? 'acres' }}</p>
                    <p>
                        @if($field->status == 'active')
                            <span class="badge badge-success">Active Field</span>
                        @elseif($field->status == 'fallow')
                            <span class="badge badge-warning">Fallow</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $field->status)) }}</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $field->field_id }}</h5>
                                <span class="description-text">FIELD ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $currentPlantings->count() ?? 0 }}</h5>
                                <span class="description-text">PLANTINGS</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('fields.edit', $field) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Field
                    </a>
                </div>
            </div>

            <!-- Field Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Field Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Size:</span>
                        <span class="font-weight-bold">{{ number_format($field->size, 1) }} {{ $field->size_unit ?? 'acres' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($field->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($field->status == 'fallow')
                                <span class="badge badge-warning">Fallow</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $field->status)) }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Soil Type:</span>
                        <span>{{ $field->soil_type ? ucfirst($field->soil_type) : 'N/A' }}</span>
                    </div>
                    @if($field->ph_level)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Soil pH:</span>
                        <span class="text-success font-weight-bold">{{ $field->ph_level }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Irrigation:</span>
                        <span>{{ $field->irrigation_type && $field->irrigation_type != 'none' ? ucfirst(str_replace('_', ' ', $field->irrigation_type)) : 'None' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Active Plantings:</span>
                        <span class="text-info font-weight-bold">{{ $currentPlantings->count() ?? 0 }}</span>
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
                        @if($field->status == 'active')
                        <a href="#" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> New Planting
                        </a>
                        <a href="#" class="btn btn-warning btn-block">
                            <i class="fas fa-tasks mr-2"></i> Record Activity
                        </a>
                        @endif
                        <a href="{{ route('fields.edit', $field) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Field
                        </a>
                        @if($field->gps_coordinates)
                        <button class="btn btn-success btn-block" onclick="openInMaps()">
                            <i class="fas fa-map-marker-alt mr-2"></i> View on Map
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="printFieldInfo()">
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

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function openInMaps() {
    @if($field->gps_coordinates)
        const coords = '{{ $field->gps_coordinates }}';
        const url = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(coords);
        window.open(url, '_blank');
    @else
        alert('GPS coordinates not available for this field');
    @endif
}

function printFieldInfo() {
    window.print();
}
</script>
@stop
