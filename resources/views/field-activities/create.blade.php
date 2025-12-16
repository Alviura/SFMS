@extends('layouts.dashboard')

@section('title', 'Record Field Activity')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Record Field Activity <small class="text-muted">({{ date('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Record and track field operations and agricultural activities</p>
        </div>
        <div>
            <a href="{{ route('field-activities.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Activities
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
                    <span class="info-box-text">Today's Date</span>
                    <span class="info-box-number">{{ date('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ (date('j') / date('t')) * 100 }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ date('l') }}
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
                    <i class="fas fa-cloud-sun"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Weather</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', old('weather_conditions', 'sunny'))) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Current conditions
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
                    <form action="{{ route('field-activities.store') }}" method="POST" id="activityForm">
                        @csrf
                        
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
                                                                    <option value="{{ $field->id }}" {{ old('field_id', request('field_id')) == $field->id ? 'selected' : '' }}>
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
                                                               id="activity_date" name="activity_date" value="{{ old('activity_date', date('Y-m-d')) }}" required>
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
                                                            <option value="land_preparation" {{ old('activity_type') == 'land_preparation' ? 'selected' : '' }}>Land Preparation</option>
                                                            <option value="planting" {{ old('activity_type') == 'planting' ? 'selected' : '' }}>Planting</option>
                                                            <option value="fertilizer_application" {{ old('activity_type') == 'fertilizer_application' ? 'selected' : '' }}>Fertilizer Application</option>
                                                            <option value="pesticide_application" {{ old('activity_type') == 'pesticide_application' ? 'selected' : '' }}>Pesticide Application</option>
                                                            <option value="weeding" {{ old('activity_type') == 'weeding' ? 'selected' : '' }}>Weeding</option>
                                                            <option value="irrigation" {{ old('activity_type') == 'irrigation' ? 'selected' : '' }}>Irrigation</option>
                                                            <option value="pruning" {{ old('activity_type') == 'pruning' ? 'selected' : '' }}>Pruning</option>
                                                            <option value="harvesting" {{ old('activity_type') == 'harvesting' ? 'selected' : '' }}>Harvesting</option>
                                                            <option value="monitoring" {{ old('activity_type') == 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                                                            <option value="other" {{ old('activity_type') == 'other' ? 'selected' : '' }}>Other</option>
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
                                                            <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>Planned</option>
                                                            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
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
                                                                   id="duration_hours" name="duration_hours" value="{{ old('duration_hours') }}" min="0" placeholder="0.0">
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
                                                                <option value="sunny" {{ old('weather_conditions') == 'sunny' ? 'selected' : '' }}>Sunny</option>
                                                                <option value="partly_cloudy" {{ old('weather_conditions') == 'partly_cloudy' ? 'selected' : '' }}>Partly Cloudy</option>
                                                                <option value="cloudy" {{ old('weather_conditions') == 'cloudy' ? 'selected' : '' }}>Cloudy</option>
                                                                <option value="light_rain" {{ old('weather_conditions') == 'light_rain' ? 'selected' : '' }}>Light Rain</option>
                                                                <option value="heavy_rain" {{ old('weather_conditions') == 'heavy_rain' ? 'selected' : '' }}>Heavy Rain</option>
                                                                <option value="windy" {{ old('weather_conditions') == 'windy' ? 'selected' : '' }}>Windy</option>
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
                                                                   id="cost" name="cost" value="{{ old('cost') }}" min="0" placeholder="0.00">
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
                                                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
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
                                                              placeholder="Describe the activity, materials used, observations, etc.">{{ old('description') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="notes">Additional Notes</label>
                                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                              id="notes" name="notes" rows="3" 
                                                              placeholder="Any additional observations or notes">{{ old('notes') }}</textarea>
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
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('field-activities.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" form="activityForm" class="btn btn-success">
                            <i class="fas fa-save mr-2"></i>Record Activity
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Activity Guide -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Activity Guide
                    </h3>
                </div>
                <div class="card-body">
                    <div class="activity-types">
                        <div class="activity-type mb-3">
                            <h6 class="text-primary"><i class="fas fa-tractor mr-2"></i>Land Preparation</h6>
                            <small class="text-muted">Plowing, harrowing, land clearing</small>
                        </div>
                        <div class="activity-type mb-3">
                            <h6 class="text-success"><i class="fas fa-seedling mr-2"></i>Planting</h6>
                            <small class="text-muted">Seed sowing, transplanting</small>
                        </div>
                        <div class="activity-type mb-3">
                            <h6 class="text-warning"><i class="fas fa-leaf mr-2"></i>Weeding</h6>
                            <small class="text-muted">Manual or chemical weed control</small>
                        </div>
                        <div class="activity-type mb-3">
                            <h6 class="text-info"><i class="fas fa-flask mr-2"></i>Fertilizing</h6>
                            <small class="text-muted">Application of nutrients</small>
                        </div>
                        <div class="activity-type mb-3">
                            <h6 class="text-danger"><i class="fas fa-bug mr-2"></i>Pest Control</h6>
                            <small class="text-muted">Spraying, biological control</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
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
                                <h5 class="description-header text-primary">{{ date('d') }}</h5>
                                <span class="description-text">DAY</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ date('W') }}</h5>
                                <span class="description-text">WEEK</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">
                                    <i class="fas fa-thermometer-half"></i>
                                </h5>
                                <span class="description-text">TEMP</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-warning">
                                    <i class="fas fa-cloud"></i>
                                </h5>
                                <span class="description-text">WEATHER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            @if(isset($recentActivities) && $recentActivities->count() > 0)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Recent Activities
                    </h3>
                </div>
                <div class="card-body">
                    @foreach($recentActivities->take(5) as $activity)
                    <div class="d-flex justify-content-between align-items-start mb-2 pb-2 border-bottom">
                        <div>
                            <small class="font-weight-bold">{{ $activity->field->field_name ?? 'N/A' }}</small>
                            <br><small class="text-muted">{{ ucfirst(str_replace('_', ' ', $activity->activity_type)) }}</small>
                        </div>
                        <small class="text-muted">{{ $activity->activity_date->format('M j') }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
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
            @endif
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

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
