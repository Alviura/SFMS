@extends('layouts.dashboard')

@section('title', 'Field Activity Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tasks mr-2"></i>{{ ucfirst(str_replace('_', ' ', $fieldActivity->activity_type)) }} Activity <small class="text-muted">({{ $fieldActivity->activity_name ?? 'ACT-001' }})</small></h1>
            <p class="text-muted mb-0">Detailed activity information, progress tracking and agricultural operation monitoring</p>
        </div>
        <div>
            <a href="{{ route('field-activities.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Activities
            </a>
            <a href="{{ route('field-activities.edit', $fieldActivity) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Activity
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

    <!-- Activity Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Activity Date</span>
                    <span class="info-box-number">{{ $fieldActivity->activity_date ? $fieldActivity->activity_date->format('M d') : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $fieldActivity->activity_date ? $fieldActivity->activity_date->format('Y') : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $fieldActivity->status == 'completed' ? 'success' : ($fieldActivity->status == 'planned' ? 'warning' : ($fieldActivity->status == 'in_progress' ? 'info' : 'secondary')) }} elevation-1">
                    <i class="fas fa-{{ $fieldActivity->status == 'completed' ? 'check-circle' : ($fieldActivity->status == 'planned' ? 'clock' : ($fieldActivity->status == 'in_progress' ? 'play-circle' : 'question')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $fieldActivity->status ?? 'Planned')) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $fieldActivity->status == 'completed' ? 'success' : ($fieldActivity->status == 'planned' ? 'warning' : ($fieldActivity->status == 'in_progress' ? 'info' : 'secondary')) }}" style="width: {{ $fieldActivity->status == 'completed' ? 100 : ($fieldActivity->status == 'in_progress' ? 75 : 50) }}%"></div>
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
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost</span>
                    <span class="info-box-number">{{ $fieldActivity->total_cost ? number_format($fieldActivity->total_cost, 0) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($fieldActivity->total_cost ?? 0) / 1000) * 100, 100) }}%"></div>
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
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Labor Hours</span>
                    <span class="info-box-number">{{ $fieldActivity->labor_hours ? number_format($fieldActivity->labor_hours, 1) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($fieldActivity->labor_hours ?? 0) / 8) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $fieldActivity->labor_hours ? ($fieldActivity->labor_hours > 1 ? 'hours' : 'hour') : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Activity Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="activityTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-tasks mr-1"></i> Activity Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="timeline-tab" data-toggle="tab" href="#timeline" role="tab" aria-controls="timeline" aria-selected="false">
                                <i class="fas fa-history mr-1"></i> Timeline
                            </a>
                        </li>
                        @if($fieldActivity->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="activityTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Activity Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Activity ID</th>
                                                <td><span class="badge badge-primary">{{ $fieldActivity->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-info"></i>Field</th>
                                                <td><strong>{{ $fieldActivity->field->field_name ?? 'Unknown Field' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tasks mr-2 text-success"></i>Activity Type</th>
                                                <td><strong>{{ ucfirst(str_replace('_', ' ', $fieldActivity->activity_type)) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($fieldActivity->status == 'completed')
                                                        <span class="badge badge-success">Completed</span>
                                                    @elseif ($fieldActivity->status == 'planned')
                                                        <span class="badge badge-warning">Planned</span>
                                                    @elseif ($fieldActivity->status == 'in_progress')
                                                        <span class="badge badge-info">In Progress</span>
                                                    @elseif ($fieldActivity->status == 'cancelled')
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $fieldActivity->status ?? 'Unknown')) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Activity Date</th>
                                                <td>{{ $fieldActivity->activity_date ? $fieldActivity->activity_date->format('F d, Y') : 'Not set' }}</td>
                                            </tr>
                                            @if($fieldActivity->labor_hours)
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-success"></i>Labor Hours</th>
                                                <td>{{ $fieldActivity->labor_hours }} hours</td>
                                            </tr>
                                            @endif
                                            @if($fieldActivity->total_cost)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-info"></i>Total Cost</th>
                                                <td>KSh {{ number_format($fieldActivity->total_cost, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($fieldActivity->employee)
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Assigned Worker</th>
                                                <td>{{ $fieldActivity->employee->first_name }} {{ $fieldActivity->employee->last_name }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-primary"></i>Recorded By</th>
                                                <td>{{ $fieldActivity->user->name ?? 'Unknown User' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $fieldActivity->created_at->format('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $fieldActivity->updated_at->format('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Activity Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-tasks mr-2"></i>Activity Details & Specifications</h5>
                                    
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
                                                    <th><i class="fas fa-file-alt mr-2 text-primary"></i>Description</th>
                                                    <td>{{ $fieldActivity->description ?? 'No description provided' }}</td>
                                                </tr>
                                                @if($fieldActivity->labor_hours)
                                                <tr>
                                                    <th><i class="fas fa-clock mr-2 text-success"></i>Labor Hours</th>
                                                    <td>{{ $fieldActivity->labor_hours }} hours</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->labor_cost)
                                                <tr>
                                                    <th><i class="fas fa-user-hard-hat mr-2 text-info"></i>Labor Cost</th>
                                                    <td>KSh {{ number_format($fieldActivity->labor_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->equipment_cost)
                                                <tr>
                                                    <th><i class="fas fa-tractor mr-2 text-warning"></i>Equipment Cost</th>
                                                    <td>KSh {{ number_format($fieldActivity->equipment_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->material_cost)
                                                <tr>
                                                    <th><i class="fas fa-boxes mr-2 text-primary"></i>Material Cost</th>
                                                    <td>KSh {{ number_format($fieldActivity->material_cost, 2) }}</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->area_covered)
                                                <tr>
                                                    <th><i class="fas fa-expand-arrows-alt mr-2 text-info"></i>Area Covered</th>
                                                    <td>{{ $fieldActivity->area_covered }} {{ $fieldActivity->area_unit ?? 'acres' }}</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->start_time)
                                                <tr>
                                                    <th><i class="fas fa-play mr-2 text-success"></i>Start Time</th>
                                                    <td>{{ $fieldActivity->start_time->format('H:i') }}</td>
                                                </tr>
                                                @endif
                                                @if($fieldActivity->end_time)
                                                <tr>
                                                    <th><i class="fas fa-stop mr-2 text-danger"></i>End Time</th>
                                                    <td>{{ $fieldActivity->end_time->format('H:i') }}</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($fieldActivity->labor_cost && $fieldActivity->equipment_cost && $fieldActivity->material_cost)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Cost Breakdown</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-success">{{ number_format($fieldActivity->labor_cost, 0) }}</h4>
                                                    <small class="text-muted">Labor Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-info">{{ number_format($fieldActivity->equipment_cost, 0) }}</h4>
                                                    <small class="text-muted">Equipment Cost (KSh)</small>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <h4 class="text-primary">{{ number_format($fieldActivity->material_cost, 0) }}</h4>
                                                    <small class="text-muted">Material Cost (KSh)</small>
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
                                    <h5 class="mb-3"><i class="fas fa-history mr-2"></i>Activity Timeline</h5>
                                    
                                    @if($fieldActivity->activity_date)
                                    <div class="card border-success mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Activity Progress Timeline</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="timeline">
                                                <div class="row text-center">
                                                    <div class="col-4">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon bg-success">
                                                                <i class="fas fa-calendar-plus text-white"></i>
                                                            </div>
                                                            <h6>Planned</h6>
                                                            <small class="text-muted">{{ $fieldActivity->created_at->format('M d, Y') }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon {{ $fieldActivity->status == 'in_progress' || $fieldActivity->status == 'completed' ? 'bg-info' : 'bg-secondary' }}">
                                                                <i class="fas fa-play text-white"></i>
                                                            </div>
                                                            <h6>Started</h6>
                                                            <small class="text-muted">{{ $fieldActivity->status == 'in_progress' || $fieldActivity->status == 'completed' ? $fieldActivity->updated_at->format('M d, Y') : 'Not started' }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="timeline-item">
                                                            <div class="timeline-icon {{ $fieldActivity->status == 'completed' ? 'bg-success' : 'bg-secondary' }}">
                                                                <i class="fas fa-check text-white"></i>
                                                            </div>
                                                            <h6>Completed</h6>
                                                            <small class="text-muted">{{ $fieldActivity->status == 'completed' ? $fieldActivity->updated_at->format('M d, Y') : 'Not completed' }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Activity date not set. Timeline cannot be displayed.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($fieldActivity->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Notes</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Activity Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $fieldActivity->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('field-activities.destroy', $fieldActivity) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this activity? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Activity
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Activity Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Activity Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-tasks fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ ucfirst(str_replace('_', ' ', $fieldActivity->activity_type)) }}</h4>
                    <p class="text-muted">{{ $fieldActivity->field->field_name ?? 'Unknown Field' }}</p>
                    <p class="text-muted">{{ $fieldActivity->activity_date ? $fieldActivity->activity_date->format('M d, Y') : 'Date not set' }}</p>
                    <p>
                        @if($fieldActivity->status == 'completed')
                            <span class="badge badge-success">Completed</span>
                        @elseif($fieldActivity->status == 'planned')
                            <span class="badge badge-warning">Planned</span>
                        @elseif($fieldActivity->status == 'in_progress')
                            <span class="badge badge-info">In Progress</span>
                        @elseif($fieldActivity->status == 'cancelled')
                            <span class="badge badge-danger">Cancelled</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $fieldActivity->status ?? 'Unknown')) }}</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $fieldActivity->id }}</h5>
                                <span class="description-text">ACTIVITY ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $fieldActivity->total_cost ? number_format($fieldActivity->total_cost, 0) : '0' }}</h5>
                                <span class="description-text">COST (KSH)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('field-activities.edit', $fieldActivity) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Activity
                    </a>
                </div>
            </div>

            <!-- Activity Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Activity Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Field:</span>
                        <span class="font-weight-bold">{{ $fieldActivity->field->field_name ?? 'Unknown' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Activity Type:</span>
                        <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $fieldActivity->activity_type)) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($fieldActivity->status == 'completed')
                                <span class="badge badge-success">Completed</span>
                            @elseif($fieldActivity->status == 'planned')
                                <span class="badge badge-warning">Planned</span>
                            @elseif($fieldActivity->status == 'in_progress')
                                <span class="badge badge-info">In Progress</span>
                            @elseif($fieldActivity->status == 'cancelled')
                                <span class="badge badge-danger">Cancelled</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $fieldActivity->status ?? 'Unknown')) }}</span>
                            @endif
                        </span>
                    </div>
                    @if($fieldActivity->activity_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Activity Date:</span>
                        <span>{{ $fieldActivity->activity_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                    @if($fieldActivity->labor_hours)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Labor Hours:</span>
                        <span class="text-info font-weight-bold">{{ $fieldActivity->labor_hours }} hours</span>
                    </div>
                    @endif
                    @if($fieldActivity->total_cost)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Cost:</span>
                        <span>KSh {{ number_format($fieldActivity->total_cost, 2) }}</span>
                    </div>
                    @endif
                    @if($fieldActivity->employee)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Worker:</span>
                        <span class="text-primary font-weight-bold">{{ $fieldActivity->employee->first_name }} {{ $fieldActivity->employee->last_name }}</span>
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
                        @if($fieldActivity->status != 'completed')
                        <button class="btn btn-success btn-block" onclick="updateStatus('completed')">
                            <i class="fas fa-check mr-2"></i> Mark Completed
                        </button>
                        @endif
                        @if($fieldActivity->status == 'planned')
                        <button class="btn btn-info btn-block" onclick="updateStatus('in_progress')">
                            <i class="fas fa-play mr-2"></i> Start Activity
                        </button>
                        @endif
                        <a href="{{ route('field-activities.edit', $fieldActivity) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Activity
                        </a>
                        <a href="{{ route('field-activities.create', ['field_id' => $fieldActivity->field_id]) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus mr-2"></i> New Activity
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printActivityInfo()">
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

function updateStatus(newStatus) {
    if (confirm('Are you sure you want to update the status to ' + newStatus.replace('_', ' ') + '?')) {
        // Create form to update status
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("field-activities.update", $fieldActivity) }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = newStatus;
        
        // Include current values to avoid validation errors
        const fieldInput = document.createElement('input');
        fieldInput.type = 'hidden';
        fieldInput.name = 'field_id';
        fieldInput.value = '{{ $fieldActivity->field_id }}';
        
        const typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'activity_type';
        typeInput.value = '{{ $fieldActivity->activity_type }}';
        
        const dateInput = document.createElement('input');
        dateInput.type = 'hidden';
        dateInput.name = 'activity_date';
        dateInput.value = '{{ $fieldActivity->activity_date->format("Y-m-d") }}';
        
        const descriptionInput = document.createElement('input');
        descriptionInput.type = 'hidden';
        descriptionInput.name = 'description';
        descriptionInput.value = '{{ $fieldActivity->description }}';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        form.appendChild(fieldInput);
        form.appendChild(typeInput);
        form.appendChild(dateInput);
        form.appendChild(descriptionInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function printActivityInfo() {
    window.print();
}
</script>
@stop
