@extends('layouts.dashboard')

@section('title', 'Edit Employee Training')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Employee Training</h1>
            <p class="text-muted mb-0">Update training program for {{ $training->employee->first_name ?? 'Unknown' }} {{ $training->employee->last_name ?? 'Employee' }} - {{ $training->training_name ?? 'Training' }}</p>
        </div>
        <div>
            <a href="{{ route('employee-trainings.show', $training) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('employee-trainings.update', $training) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Training Details -->
        <div class="col-lg-8">
            <!-- Basic Training Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Training Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                                    <option value="">Select Employee</option>
                                    @if(isset($employees))
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ old('employee_id', $training->employee_id) == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->first_name }} {{ $employee->last_name }}
                                                @if($employee->employee_id)
                                                    ({{ $employee->employee_id }})
                                                @endif
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select an employee.</div>
                                @error('employee_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="training_type">Training Type <span class="text-danger">*</span></label>
                                <select name="training_type" id="training_type" class="form-control @error('training_type') is-invalid @enderror" required>
                                    <option value="">Select Training Type</option>
                                    <option value="orientation" {{ old('training_type', $training->training_type) == 'orientation' ? 'selected' : '' }}>Orientation</option>
                                    <option value="safety" {{ old('training_type', $training->training_type) == 'safety' ? 'selected' : '' }}>Safety Training</option>
                                    <option value="technical" {{ old('training_type', $training->training_type) == 'technical' ? 'selected' : '' }}>Technical Skills</option>
                                    <option value="compliance" {{ old('training_type', $training->training_type) == 'compliance' ? 'selected' : '' }}>Compliance</option>
                                    <option value="leadership" {{ old('training_type', $training->training_type) == 'leadership' ? 'selected' : '' }}>Leadership</option>
                                    <option value="equipment" {{ old('training_type', $training->training_type) == 'equipment' ? 'selected' : '' }}>Equipment Training</option>
                                    <option value="soft_skills" {{ old('training_type', $training->training_type) == 'soft_skills' ? 'selected' : '' }}>Soft Skills</option>
                                    <option value="other" {{ old('training_type', $training->training_type) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <div class="invalid-feedback">Please select training type.</div>
                                @error('training_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="training_name">Training Program Name <span class="text-danger">*</span></label>
                                <input type="text" name="training_name" id="training_name" class="form-control @error('training_name') is-invalid @enderror" 
                                       value="{{ old('training_name', $training->training_name) }}" required
                                       placeholder="e.g. Farm Safety and Equipment Operation">
                                <div class="invalid-feedback">Please enter training name.</div>
                                @error('training_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="description">Training Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4"
                                          placeholder="Enter detailed training description, objectives, and expected outcomes...">{{ old('description', $training->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="trainer">Trainer/Instructor</label>
                                <input type="text" name="trainer" id="trainer" class="form-control @error('trainer') is-invalid @enderror" 
                                       value="{{ old('trainer', $training->trainer) }}"
                                       placeholder="e.g. John Smith or External Training Provider">
                                @error('trainer')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location">Training Location</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                       value="{{ old('location', $training->location) }}"
                                       placeholder="e.g. Conference Room, Field Station">
                                @error('location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Training Schedule & Progress -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Schedule & Progress
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                       value="{{ old('start_date', $training->start_date ? $training->start_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select start date.</div>
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                       value="{{ old('end_date', $training->end_date ? $training->end_date->format('Y-m-d') : '') }}">
                                <small class="form-text text-muted">Leave empty for single-day training</small>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Training Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="scheduled" {{ old('status', $training->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="in_progress" {{ old('status', $training->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status', $training->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $training->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <div class="invalid-feedback">Please select status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="completion_percentage">Progress (%)</label>
                                <input type="number" min="0" max="100" name="completion_percentage" id="completion_percentage" class="form-control @error('completion_percentage') is-invalid @enderror" 
                                       value="{{ old('completion_percentage', $training->completion_percentage ?? 0) }}"
                                       placeholder="0-100">
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" id="progressBar" style="width: {{ old('completion_percentage', $training->completion_percentage ?? 0) }}%"></div>
                                </div>
                                @error('completion_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="duration_hours">Duration (Hours)</label>
                                <input type="number" step="0.5" min="0" name="duration_hours" id="duration_hours" class="form-control @error('duration_hours') is-invalid @enderror" 
                                       value="{{ old('duration_hours', $training->duration_hours) }}"
                                       placeholder="e.g. 8.5">
                                @error('duration_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cost">Training Cost</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" 
                                           value="{{ old('cost', $training->cost) }}"
                                           placeholder="0.00">
                                </div>
                                @error('cost')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-sticky-note mr-2"></i>
                        Additional Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="notes">Training Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4"
                                  placeholder="Additional notes, feedback, certificates earned, or follow-up requirements...">{{ old('notes', $training->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Training Summary -->
        <div class="col-lg-4">
            <!-- Current Training Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Training</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Program:</span>
                            <span class="font-weight-bold">{{ $training->training_name ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee:</span>
                            <span class="font-weight-bold">{{ $training->employee->first_name ?? 'N/A' }} {{ $training->employee->last_name ?? '' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Type:</span>
                            <span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $training->training_type ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $training->status == 'completed' ? 'success' : ($training->status == 'in_progress' ? 'primary' : ($training->status == 'cancelled' ? 'danger' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $training->status ?? 'N/A')) }}
                            </span>
                        </div>
                        @if($training->completion_percentage !== null)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress:</span>
                            <span class="font-weight-bold">{{ $training->completion_percentage }}%</span>
                        </div>
                        @endif
                        @if($training->cost)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cost:</span>
                            <span class="font-weight-bold">KSH {{ number_format($training->cost, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Employee Information -->
            @if($training->employee)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employee Information</h3>
                </div>
                <div class="card-body">
                    <div class="employee-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee ID:</span>
                            <span class="font-weight-bold">{{ $training->employee->employee_id ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Position:</span>
                            <span class="font-weight-bold">{{ $training->employee->job_title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $training->employee->employment_type ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $training->employee->is_active ? 'success' : 'secondary' }}">
                                {{ $training->employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Training Schedule -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Training Schedule</h3>
                </div>
                <div class="card-body">
                    <div class="schedule-info">
                        @if($training->start_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Start Date:</span>
                            <span class="font-weight-bold">{{ $training->start_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($training->end_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>End Date:</span>
                            <span class="font-weight-bold">{{ $training->end_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($training->start_date && $training->end_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Duration:</span>
                            <span class="font-weight-bold">{{ $training->start_date->diffInDays($training->end_date) + 1 }} days</span>
                        </div>
                        @endif
                        @if($training->duration_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Hours:</span>
                            <span class="font-weight-bold">{{ $training->duration_hours }}h</span>
                        </div>
                        @endif
                        @if($training->trainer)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Trainer:</span>
                            <span class="font-weight-bold">{{ $training->trainer }}</span>
                        </div>
                        @endif
                        @if($training->location)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Location:</span>
                            <span class="font-weight-bold">{{ $training->location }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="quickComplete()">
                            <i class="fas fa-check mr-2"></i>Mark Complete
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="quickInProgress()">
                            <i class="fas fa-play mr-2"></i>Set In Progress
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="setProgress(50)">
                            <i class="fas fa-chart-line mr-2"></i>Set 50% Progress
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Training
                        </button>
                        <div>
                            <a href="{{ route('employee-trainings.show', $training) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Training
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this training program?</p>
                <p class="text-center text-muted">
                    <strong>{{ $training->training_name ?? 'Training Program' }}</strong><br>
                    for {{ $training->employee->first_name ?? 'Unknown' }} {{ $training->employee->last_name ?? 'Employee' }}
                </p>
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('employee-trainings.destroy', $training) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Training</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .employee-info, .schedule-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 .btn + .btn {
    margin-top: 0.5rem;
}
</style>
@stop

@section('js')
<script>
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Progress bar update
$('#completion_percentage').on('input', function() {
    const progress = $(this).val();
    $('#progressBar').css('width', progress + '%');
    
    // Auto-update status based on progress
    const status = $('#status');
    if (progress == 100) {
        status.val('completed');
    } else if (progress > 0 && progress < 100) {
        status.val('in_progress');
    } else if (progress == 0) {
        status.val('scheduled');
    }
});

// Status change handler
$('#status').on('change', function() {
    const status = $(this).val();
    const progress = $('#completion_percentage');
    
    if (status === 'completed') {
        progress.val(100);
        $('#progressBar').css('width', '100%');
    } else if (status === 'scheduled') {
        progress.val(0);
        $('#progressBar').css('width', '0%');
    } else if (status === 'in_progress' && progress.val() == 0) {
        progress.val(25);
        $('#progressBar').css('width', '25%');
    }
});

// Date validation
$('#start_date, #end_date').on('change', function() {
    const startDate = $('#start_date').val();
    const endDate = $('#end_date').val();
    
    if (startDate && endDate && new Date(endDate) < new Date(startDate)) {
        toastr.warning('End date should be after start date.');
        $('#end_date').val('');
    }
});

// Quick actions
function quickComplete() {
    $('#status').val('completed');
    $('#completion_percentage').val(100);
    $('#progressBar').css('width', '100%');
}

function quickInProgress() {
    $('#status').val('in_progress');
    if ($('#completion_percentage').val() == 0) {
        $('#completion_percentage').val(25);
        $('#progressBar').css('width', '25%');
    }
}

function setProgress(percentage) {
    $('#completion_percentage').val(percentage);
    $('#progressBar').css('width', percentage + '%');
    if (percentage > 0 && percentage < 100) {
        $('#status').val('in_progress');
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}
</script>
@stop
