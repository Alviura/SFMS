@extends('layouts.dashboard')

@section('title', 'Edit Field Activity')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Field Activity <small class="text-muted">({{ $fieldActivity->activity_date ? $fieldActivity->activity_date->format('M d, Y') : 'N/A' }})</small></h1>
            <p class="text-muted mb-0">Update and track field operations and agricultural activities</p>
        </div>
        <div>
            <a href="{{ route('field-activities.show', $fieldActivity) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#activityGuideModal">
                <i class="fas fa-info-circle mr-2"></i>Activity Guide
            </button>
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
                    <i class="fas fa-calendar-day"></i>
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
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-map-marked-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Available Fields</span>
                    <span class="info-box-number">{{ isset($fields) ? $fields->count() : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Fields ready for activities
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Available Workers</span>
                    <span class="info-box-number">{{ isset($employees) ? $employees->count() : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        Workers on duty
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-{{ $fieldActivity->status == 'completed' ? 'check-circle' : ($fieldActivity->status == 'planned' ? 'clock' : ($fieldActivity->status == 'in_progress' ? 'play-circle' : 'question')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $fieldActivity->status ?? 'Planned')) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $fieldActivity->status == 'completed' ? 100 : ($fieldActivity->status == 'in_progress' ? 75 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current stage
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Activity Recording Form with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="activityTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab" aria-controls="basic" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Basic Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="false">
                                <i class="fas fa-cogs mr-1"></i> Activity Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="resources-tab" data-toggle="tab" href="#resources" role="tab" aria-controls="resources" aria-selected="false">
                                <i class="fas fa-tools mr-1"></i> Resources & Cost
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes & Observations
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('field-activities.update', $fieldActivity) }}" method="POST" id="activityForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="tab-content" id="activityTabsContent">
                            <!-- Basic Information Tab -->
                            <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Essential Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-map-marker-alt mr-2 text-primary"></i>Field *</th>
                                                    <td>
                                                        <select class="form-control @error('field_id') is-invalid @enderror" id="field_id" name="field_id" required>
                                                            <option value="">Select Field</option>
                                                            @if(isset($fields))
                                                                @foreach($fields as $field)
                                                                    <option value="{{ $field->id }}" {{ old('field_id', $fieldActivity->field_id) == $field->id ? 'selected' : '' }}>
                                                                        {{ $field->field_name }} 
                                                                        @if($field->field_code)
                                                                            ({{ $field->field_code }})
                                                                        @endif
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('field_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-success"></i>Activity Date *</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('activity_date') is-invalid @enderror" 
                                                               id="activity_date" name="activity_date" value="{{ old('activity_date', $fieldActivity->activity_date ? $fieldActivity->activity_date->format('Y-m-d') : '') }}" required>
                                                        @error('activity_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-tasks mr-2 text-warning"></i>Activity Type *</th>
                                                    <td>
                                                        <select class="form-control @error('activity_type') is-invalid @enderror" id="activity_type" name="activity_type" required>
                                                            <option value="">Select Activity Type</option>
                                                            <option value="land_preparation" {{ old('activity_type', $fieldActivity->activity_type) == 'land_preparation' ? 'selected' : '' }}>Land Preparation</option>
                                                            <option value="planting" {{ old('activity_type', $fieldActivity->activity_type) == 'planting' ? 'selected' : '' }}>Planting</option>
                                                            <option value="fertilizer_application" {{ old('activity_type', $fieldActivity->activity_type) == 'fertilizer_application' ? 'selected' : '' }}>Fertilizer Application</option>
                                                            <option value="pesticide_application" {{ old('activity_type', $fieldActivity->activity_type) == 'pesticide_application' ? 'selected' : '' }}>Pesticide Application</option>
                                                            <option value="weeding" {{ old('activity_type', $fieldActivity->activity_type) == 'weeding' ? 'selected' : '' }}>Weeding</option>
                                                            <option value="irrigation" {{ old('activity_type', $fieldActivity->activity_type) == 'irrigation' ? 'selected' : '' }}>Irrigation</option>
                                                            <option value="pruning" {{ old('activity_type', $fieldActivity->activity_type) == 'pruning' ? 'selected' : '' }}>Pruning</option>
                                                            <option value="harvesting" {{ old('activity_type', $fieldActivity->activity_type) == 'harvesting' ? 'selected' : '' }}>Harvesting</option>
                                                            <option value="monitoring" {{ old('activity_type', $fieldActivity->activity_type) == 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                                                            <option value="other" {{ old('activity_type', $fieldActivity->activity_type) == 'other' ? 'selected' : '' }}>Other</option>
                                                        </select>
                                                        @error('activity_type')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-flag mr-2 text-info"></i>Status</th>
                                                    <td>
                                                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                                            <option value="planned" {{ old('status', $fieldActivity->status) == 'planned' ? 'selected' : '' }}>Planned</option>
                                                            <option value="in_progress" {{ old('status', $fieldActivity->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                            <option value="completed" {{ old('status', $fieldActivity->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                                            <option value="cancelled" {{ old('status', $fieldActivity->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                        </select>
                                                        @error('status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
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
                                        <h5 class="mb-3"><i class="fas fa-cogs mr-2"></i>Activity Specifications</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-success">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-clock mr-2 text-success"></i>Time & Duration</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="duration_hours">Duration (Hours)</label>
                                                            <input type="number" step="0.5" class="form-control @error('duration_hours') is-invalid @enderror" 
                                                                   id="duration_hours" name="duration_hours" value="{{ old('duration_hours', $fieldActivity->labor_hours) }}" min="0" placeholder="0.0">
                                                            @error('duration_hours')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card border-info">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-cloud mr-2 text-info"></i>Environmental Conditions</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="weather_conditions">Weather Conditions</label>
                                                            <select class="form-control @error('weather_conditions') is-invalid @enderror" id="weather_conditions" name="weather_conditions">
                                                                <option value="">Select Weather (Optional)</option>
                                                                <option value="sunny" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'sunny' ? 'selected' : '' }}>Sunny</option>
                                                                <option value="partly_cloudy" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'partly_cloudy' ? 'selected' : '' }}>Partly Cloudy</option>
                                                                <option value="cloudy" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'cloudy' ? 'selected' : '' }}>Cloudy</option>
                                                                <option value="light_rain" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'light_rain' ? 'selected' : '' }}>Light Rain</option>
                                                                <option value="heavy_rain" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'heavy_rain' ? 'selected' : '' }}>Heavy Rain</option>
                                                                <option value="windy" {{ old('weather_conditions', $fieldActivity->weather_conditions) == 'windy' ? 'selected' : '' }}>Windy</option>
                                                            </select>
                                                            @error('weather_conditions')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Resources & Cost Tab -->
                            <div class="tab-pane fade" id="resources" role="tabpanel" aria-labelledby="resources-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-tools mr-2"></i>Resources and Financial Details</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-warning">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-dollar-sign mr-2 text-warning"></i>Cost Information</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="cost">Total Cost (KSh)</label>
                                                            <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" 
                                                                   id="cost" name="cost" value="{{ old('cost', $fieldActivity->total_cost) }}" min="0" placeholder="0.00">
                                                            @error('cost')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                            <small class="text-muted">Include labor, materials, and equipment costs</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card border-primary">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-user-hard-hat mr-2 text-primary"></i>Human Resources</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="employee_id">Assigned Worker</label>
                                                            <select class="form-control @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id">
                                                                <option value="">Select Worker (Optional)</option>
                                                                @if(isset($employees))
                                                                    @foreach($employees as $employee)
                                                                        <option value="{{ $employee->id }}" {{ old('employee_id', $fieldActivity->employee_id) == $employee->id ? 'selected' : '' }}>
                                                                            {{ $employee->first_name }} {{ $employee->last_name }}
                                                                            @if($employee->employee_id)
                                                                                ({{ $employee->employee_id }})
                                                                            @endif
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                            @error('employee_id')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Notes & Observations Tab -->
                            <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Information</h5>
                                        
                                        <div class="card border-secondary">
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Activity Documentation</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                                              id="description" name="description" rows="4" 
                                                              placeholder="Describe the activity, materials used, observations, etc.">{{ old('description', $fieldActivity->description) }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="notes">Additional Notes</label>
                                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                              id="notes" name="notes" rows="3" 
                                                              placeholder="Any additional observations or notes">{{ old('notes', $fieldActivity->notes) }}</textarea>
                                                    @error('notes')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash mr-2"></i>Delete Activity
                        </button>
                        <div class="d-flex gap-2">
                            <a href="{{ route('field-activities.show', $fieldActivity) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" form="activityForm" class="btn btn-success">
                                <i class="fas fa-save mr-2"></i>Update Activity
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Current Activity Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Activity
                    </h3>
                </div>
                <div class="card-body">
                    <div class="activity-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Field:</span>
                            <span class="font-weight-bold">{{ $fieldActivity->field->field_name ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Activity:</span>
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
                            <span>Date:</span>
                            <span class="font-weight-bold">{{ $fieldActivity->activity_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($fieldActivity->employee)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Worker:</span>
                            <span class="font-weight-bold">{{ $fieldActivity->employee->first_name }} {{ $fieldActivity->employee->last_name }}</span>
                        </div>
                        @endif
                        @if($fieldActivity->labor_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Duration:</span>
                            <span class="font-weight-bold">{{ $fieldActivity->labor_hours }} hrs</span>
                        </div>
                        @endif
                        @if($fieldActivity->total_cost)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cost:</span>
                            <span class="font-weight-bold">KSh {{ number_format($fieldActivity->total_cost, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Activity Guide -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Quick Stats
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $fieldActivity->created_at ? $fieldActivity->created_at->diffInDays(now()) : '0' }}</h5>
                                <span class="description-text">DAYS OLD</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $fieldActivity->updated_at ? $fieldActivity->updated_at->diffInDays(now()) : '0' }}</h5>
                                <span class="description-text">LAST UPDATED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">
                                    <i class="fas fa-{{ $fieldActivity->status == 'completed' ? 'check' : ($fieldActivity->status == 'in_progress' ? 'play' : 'clock') }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-warning">
                                    <i class="fas fa-tasks"></i>
                                </h5>
                                <span class="description-text">ACTIVITY</span>
                            </div>
                        </div>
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
                        @if($fieldActivity->status != 'completed')
                        <button class="btn btn-success btn-block" onclick="setCompleted()">
                            <i class="fas fa-check mr-2"></i> Mark Completed
                        </button>
                        @endif
                        @if($fieldActivity->status == 'planned')
                        <button class="btn btn-info btn-block" onclick="setInProgress()">
                            <i class="fas fa-play mr-2"></i> Start Activity
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="setTodayDate()">
                            <i class="fas fa-calendar mr-2"></i>Set Today's Date
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cost Tracking:</span>
                        <span class="font-weight-bold">Include all expenses</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Weather:</span>
                        <span>Record conditions for analysis</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Duration:</span>
                        <span>Track time for efficiency</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Notes:</span>
                        <span>Document observations</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                        <h5>Are you sure you want to delete this activity?</h5>
                        <p class="text-muted">
                            <strong>{{ ucfirst(str_replace('_', ' ', $fieldActivity->activity_type)) }}</strong>
                            {{ $fieldActivity->activity_date ? ' on ' . $fieldActivity->activity_date->format('M j, Y') : '' }}
                        </p>
                        <p class="text-danger">This action cannot be undone.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('field-activities.destroy', $fieldActivity) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Activity</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Guide Modal -->
    <div class="modal fade" id="activityGuideModal" tabindex="-1" role="dialog" aria-labelledby="activityGuideModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="activityGuideModalLabel">Field Activity Guide</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Activity Types</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2"><strong>Land Preparation:</strong> Plowing, harrowing, land clearing</li>
                                <li class="mb-2"><strong>Planting:</strong> Seed sowing, transplanting</li>
                                <li class="mb-2"><strong>Weeding:</strong> Manual or chemical weed control</li>
                                <li class="mb-2"><strong>Fertilizing:</strong> Application of nutrients</li>
                                <li class="mb-2"><strong>Pest Control:</strong> Spraying, biological control</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success">Best Practices</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">Record all costs including labor and materials</li>
                                <li class="mb-2">Note weather conditions for activity analysis</li>
                                <li class="mb-2">Track duration for efficiency improvement</li>
                                <li class="mb-2">Document observations and results</li>
                                <li class="mb-2">Update status as activities progress</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Quick actions
function setCompleted() {
    $('#status').val('completed');
    alert('Status set to Completed. Remember to save the form.');
}

function setInProgress() {
    $('#status').val('in_progress');
    alert('Status set to In Progress. Remember to save the form.');
}

function setTodayDate() {
    const today = new Date().toISOString().substr(0, 10);
    $('#activity_date').val(today);
    alert('Date set to today. Remember to save the form.');
}

document.addEventListener('DOMContentLoaded', function() {
    // Form validation
    const form = document.getElementById('activityForm');
    form.addEventListener('submit', function(e) {
        const fieldId = document.getElementById('field_id').value;
        const activityType = document.getElementById('activity_type').value;
        const activityDate = document.getElementById('activity_date').value;

        if (!fieldId || !activityType || !activityDate) {
            e.preventDefault();
            alert('Please fill in all required fields');
            return false;
        }

        // Check if activity date is not in the future for more than reasonable planning period
        const selectedDate = new Date(activityDate);
        const today = new Date();
        const futureLimit = new Date();
        futureLimit.setDate(today.getDate() + 30); // 30 days future limit

        if (selectedDate > futureLimit) {
            if (!confirm('The activity date is more than 30 days in the future. Are you sure this is correct?')) {
                e.preventDefault();
                return false;
            }
        }
    });

    // Tab navigation enhancement
    const tabs = document.querySelectorAll('#activityTabs .nav-link');
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            // Add visual feedback
            const targetId = this.getAttribute('href').substring(1);
            console.log('Switching to tab: ' + targetId);
        });
    });
});
</script>
@stop
