@extends('layouts.dashboard')

@section('title', 'Crop Planting Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>{{ $cropPlanting->crop->name ?? 'Crop' }} Planting <small class="text-muted">({{ $cropPlanting->planting_id ?? 'PLT-001' }})</small></h1>
            <p class="text-muted mb-0">Detailed planting information, growth tracking and agricultural production monitoring</p>
        </div>
        <div>
            <a href="{{ route('crop-plantings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Plantings
            </a>
            <a href="{{ route('crop-plantings.edit', $cropPlanting) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Planting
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

    <!-- Planting Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Planting Date</span>
                    <span class="info-box-number">{{ $cropPlanting->planting_date ? $cropPlanting->planting_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $cropPlanting->planting_date ? $cropPlanting->planting_date->format('Y') : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $cropPlanting->status == 'active' ? 'success' : ($cropPlanting->status == 'planned' ? 'warning' : ($cropPlanting->status == 'harvested' ? 'info' : 'secondary')) }} elevation-1">
                    <i class="fas fa-{{ $cropPlanting->status == 'active' ? 'seedling' : ($cropPlanting->status == 'planned' ? 'clock' : ($cropPlanting->status == 'harvested' ? 'check-circle' : 'question')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($cropPlanting->status ?? 'Active') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $cropPlanting->status == 'active' ? 'success' : ($cropPlanting->status == 'planned' ? 'warning' : ($cropPlanting->status == 'harvested' ? 'info' : 'secondary')) }}" style="width: {{ $cropPlanting->status == 'harvested' ? 100 : ($cropPlanting->status == 'active' ? 75 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current stage
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-expand-arrows-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Planted Area</span>
                    <span class="info-box-number">{{ number_format($cropPlanting->planted_area ?? 0, 1) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($cropPlanting->planted_area ?? 0) / 10) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $cropPlanting->area_unit ?? 'acres' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Expected Harvest</span>
                    <span class="info-box-number">{{ $cropPlanting->expected_harvest_date ? $cropPlanting->expected_harvest_date->format('M d') : 'TBD' }}</span>
                    <div class="progress">
                        @php
                            $daysLeft = $cropPlanting->expected_harvest_date ? now()->diffInDays($cropPlanting->expected_harvest_date, false) : 0;
                            $progressPercent = $daysLeft <= 0 ? 100 : max(0, min(100, 100 - (($daysLeft / 120) * 100)));
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $cropPlanting->expected_harvest_date ? ($daysLeft > 0 ? $daysLeft . ' days left' : 'Ready') : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Planting Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="plantingTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-leaf mr-1"></i> Planting Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="timeline-tab" data-toggle="tab" href="#timeline" role="tab" aria-controls="timeline" aria-selected="false">
                                <i class="fas fa-history mr-1"></i> Timeline
                            </a>
                        </li>
                        @if($cropPlanting->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="plantingTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Planting Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Planting ID</th>
                                                <td><span class="badge badge-primary">{{ $cropPlanting->planting_id ?? 'PLT-001' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-info"></i>Field</th>
                                                <td><strong>{{ $cropPlanting->field->field_name ?? $cropPlanting->field->name ?? 'Field #' . $cropPlanting->field_id }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-seedling mr-2 text-success"></i>Crop</th>
                                                <td><strong>{{ $cropPlanting->crop->name ?? 'Unknown Crop' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($cropPlanting->status == 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @elseif ($cropPlanting->status == 'planned')
                                                        <span class="badge badge-warning">Planned</span>
                                                    @elseif ($cropPlanting->status == 'harvested')
                                                        <span class="badge badge-info">Harvested</span>
                                                    @elseif ($cropPlanting->status == 'failed')
                                                        <span class="badge badge-danger">Failed</span>
                                                    @elseif ($cropPlanting->status == 'abandoned')
                                                        <span class="badge badge-secondary">Abandoned</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($cropPlanting->status ?? 'Unknown') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Planting Date</th>
                                                <td>{{ $cropPlanting->planting_date ? $cropPlanting->planting_date->format('F d, Y') : 'Not set' }}</td>
                                            </tr>
                                            @if($cropPlanting->expected_harvest_date)
                                            <tr>
                                                <th><i class="fas fa-calendar-check mr-2 text-success"></i>Expected Harvest</th>
                                                <td>{{ $cropPlanting->expected_harvest_date->format('F d, Y') }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-expand-arrows-alt mr-2 text-info"></i>Planted Area</th>
                                                <td>{{ number_format($cropPlanting->planted_area ?? 0, 2) }} {{ $cropPlanting->area_unit ?? 'acres' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Recorded By</th>
                                                <td>{{ $cropPlanting->user->name ?? 'Unknown User' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $cropPlanting->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $cropPlanting->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Planting Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-leaf mr-2"></i>Planting Details & Specifications</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Detail</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($cropPlanting->seed_quantity)
                                                <tr>
                                                    <th><i class="fas fa-weight mr-2 text-success"></i>Seed Quantity</th>
                                                    <td>{{ $cropPlanting->seed_quantity }} {{ $cropPlanting->seed_unit ?? '' }}</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->seed_source)
                                                <tr>
                                                    <th><i class="fas fa-store mr-2 text-info"></i>Seed Source</th>
                                                    <td>{{ $cropPlanting->seed_source }}</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->seed_variety)
                                                <tr>
                                                    <th><i class="fas fa-dna mr-2 text-warning"></i>Seed Variety</th>
                                                    <td>{{ $cropPlanting->seed_variety }}</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->planting_method)
                                                <tr>
                                                    <th><i class="fas fa-tractor mr-2 text-primary"></i>Planting Method</th>
                                                    <td>{{ ucwords(str_replace('_', ' ', $cropPlanting->planting_method)) }}</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->row_spacing)
                                                <tr>
                                                    <th><i class="fas fa-arrows-alt-h mr-2 text-info"></i>Row Spacing</th>
                                                    <td>{{ $cropPlanting->row_spacing }} cm</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->plant_spacing)
                                                <tr>
                                                    <th><i class="fas fa-arrows-alt-v mr-2 text-success"></i>Plant Spacing</th>
                                                    <td>{{ $cropPlanting->plant_spacing }} cm</td>
                                                </tr>
                                                @endif
                                                @if($cropPlanting->seed_cost)
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-warning"></i>Seed Cost</th>
                                                    <td>${{ number_format($cropPlanting->seed_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($cropPlanting->row_spacing && $cropPlanting->plant_spacing)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Plant Population Estimate</h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $plantsPerSqM = 10000 / ($cropPlanting->row_spacing * $cropPlanting->plant_spacing);
                                                $plantsPerAcre = $plantsPerSqM * 4046.86;
                                                $totalPlants = ($cropPlanting->planted_area ?? 0) * $plantsPerAcre;
                                            @endphp
                                            <div class="row">
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-success">{{ number_format($plantsPerAcre) }}</h4>
                                                    <small class="text-muted">Plants per Acre</small>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-info">{{ number_format($plantsPerSqM * 10000) }}</h4>
                                                    <small class="text-muted">Plants per Hectare</small>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-primary">{{ number_format($totalPlants) }}</h4>
                                                    <small class="text-muted">Total Plants</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Tab -->
                        <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-history mr-2"></i>Growth Timeline</h5>
                                    
                                    @if($cropPlanting->planting_date)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Growth Timeline</h6>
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
                                                            <small class="text-muted">{{ $cropPlanting->planting_date->format('M d, Y') }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon {{ $cropPlanting->planting_date->addDays(14) <= now() ? 'bg-success' : 'bg-secondary' }}">
                                                                <i class="fas fa-sprout text-white"></i>
                                                            </div>
                                                            <h6>Germination</h6>
                                                            <small class="text-muted">{{ $cropPlanting->planting_date->addDays(7)->format('M d') }} - {{ $cropPlanting->planting_date->addDays(14)->format('M d') }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            @php
                                                                $midGrowth = $cropPlanting->expected_harvest_date ? $cropPlanting->planting_date->diffInDays($cropPlanting->expected_harvest_date) * 0.6 : 45;
                                                            @endphp
                                                            <div class="timeline-icon {{ $cropPlanting->planting_date->addDays($midGrowth) <= now() ? 'bg-warning' : 'bg-secondary' }}">
                                                                <i class="fas fa-leaf text-white"></i>
                                                            </div>
                                                            <h6>Growth Phase</h6>
                                                            <small class="text-muted">{{ $cropPlanting->planting_date->addDays($midGrowth)->format('M d') }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon {{ $cropPlanting->expected_harvest_date && $cropPlanting->expected_harvest_date <= now() ? 'bg-success' : 'bg-secondary' }}">
                                                                <i class="fas fa-cut text-white"></i>
                                                            </div>
                                                            <h6>Harvest</h6>
                                                            <small class="text-muted">{{ $cropPlanting->expected_harvest_date ? $cropPlanting->expected_harvest_date->format('M d, Y') : 'TBD' }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Planting date not set. Timeline cannot be displayed.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($cropPlanting->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Planting Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $cropPlanting->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('crop-plantings.destroy', $cropPlanting) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this planting? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Planting
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Planting Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Planting Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-seedling fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $cropPlanting->crop->name ?? 'Unknown Crop' }}</h4>
                    <p class="text-muted">{{ $cropPlanting->field->field_name ?? $cropPlanting->field->name ?? 'Field #' . $cropPlanting->field_id }}</p>
                    <p class="text-muted">{{ ucfirst(str_replace('_', ' ', $cropPlanting->planting_method ?? 'direct seeding')) }}</p>
                    <p>
                        @if($cropPlanting->status == 'active')
                            <span class="badge badge-success">Active Growing</span>
                        @elseif($cropPlanting->status == 'planned')
                            <span class="badge badge-warning">Planned</span>
                        @elseif($cropPlanting->status == 'harvested')
                            <span class="badge badge-info">Harvested</span>
                        @elseif($cropPlanting->status == 'failed')
                            <span class="badge badge-danger">Failed</span>
                        @elseif($cropPlanting->status == 'abandoned')
                            <span class="badge badge-secondary">Abandoned</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($cropPlanting->status ?? 'Unknown') }}</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $cropPlanting->planting_id ?? 'PLT-001' }}</h5>
                                <span class="description-text">PLANTING ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($cropPlanting->planted_area ?? 0, 1) }}</h5>
                                <span class="description-text">{{ strtoupper($cropPlanting->area_unit ?? 'ACRES') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('crop-plantings.edit', $cropPlanting) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Planting
                    </a>
                </div>
            </div>

            <!-- Planting Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Planting Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Field:</span>
                        <span class="font-weight-bold">{{ $cropPlanting->field->field_name ?? $cropPlanting->field->name ?? 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Crop:</span>
                        <span class="font-weight-bold">{{ $cropPlanting->crop->name ?? 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($cropPlanting->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($cropPlanting->status == 'planned')
                                <span class="badge badge-warning">Planned</span>
                            @elseif($cropPlanting->status == 'harvested')
                                <span class="badge badge-info">Harvested</span>
                            @elseif($cropPlanting->status == 'failed')
                                <span class="badge badge-danger">Failed</span>
                            @elseif($cropPlanting->status == 'abandoned')
                                <span class="badge badge-secondary">Abandoned</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($cropPlanting->status ?? 'Unknown') }}</span>
                            @endif
                        </span>
                    </div>
                    @if($cropPlanting->planting_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Planted:</span>
                        <span>{{ $cropPlanting->planting_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                    @if($cropPlanting->expected_harvest_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Expected Harvest:</span>
                        <span class="text-success font-weight-bold">{{ $cropPlanting->expected_harvest_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Area:</span>
                        <span>{{ number_format($cropPlanting->planted_area ?? 0, 2) }} {{ $cropPlanting->area_unit ?? 'acres' }}</span>
                    </div>
                    @if($cropPlanting->seed_quantity)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Seeds Used:</span>
                        <span class="text-info font-weight-bold">{{ $cropPlanting->seed_quantity }} {{ $cropPlanting->seed_unit ?? '' }}</span>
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
                        <a href="#" class="btn btn-info btn-block" onclick="addActivity()">
                            <i class="fas fa-plus mr-2"></i> Add Activity
                        </a>
                        <a href="{{ route('crop-plantings.edit', $cropPlanting) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Planting
                        </a>
                        @if($cropPlanting->image_path)
                        <button class="btn btn-success btn-block" onclick="viewImage()">
                            <i class="fas fa-image mr-2"></i> View Images
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="printPlantingInfo()">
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
    @if($cropPlanting->image_path)
    const imageUrl = '{{ asset($cropPlanting->image_path) }}';
    window.open(imageUrl, '_blank');
    @else
    alert('No image available for this planting');
    @endif
}

function printPlantingInfo() {
    window.print();
}

function addActivity() {
    alert('Activity logging feature coming soon!');
}
</script>
@stop
