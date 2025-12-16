@extends('layouts.dashboard')

@section('title', 'Add Employee Training')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-graduation-cap mr-2"></i>Add Employee Training</h1>
            <p class="text-muted mb-0">Schedule comprehensive training programs for employee development</p>
        </div>
        <div>
            <a href="{{ route('employee-trainings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Trainings
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-chalkboard-teacher"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Programs</span>
                    <span class="info-box-number">{{ $activePrograms ?? 15 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-play-circle"></i> In progress
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-certificate"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Certified Staff</span>
                    <span class="info-box-number">{{ $certifiedStaff ?? 28 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Completed
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-hourglass-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Training Hours</span>
                    <span class="info-box-number">{{ $trainingHours ?? 120 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> This quarter
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Training Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Training Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        Training Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee-trainings.store') }}" method="POST" id="trainingForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employee_id"><i class="fas fa-user mr-1"></i>Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" id="employee_id" class="form-control select2 @error('employee_id') is-invalid @enderror" required>
                                        <option value="">Select Employee</option>
                                        @if(isset($employees))
                                            @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}" {{ old('employee_id', request('employee_id')) == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                                    @if($employee->employee_id)
                                                        ({{ $employee->employee_id }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="training_name"><i class="fas fa-book mr-1"></i>Training Program Name <span class="text-danger">*</span></label>
                                    <input type="text" name="training_name" id="training_name" class="form-control @error('training_name') is-invalid @enderror" value="{{ old('training_name') }}" placeholder="e.g., Safety Protocol Training" required>
                                    @error('training_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="training_type"><i class="fas fa-tags mr-1"></i>Training Type <span class="text-danger">*</span></label>
                                    <select name="training_type" id="training_type" class="form-control @error('training_type') is-invalid @enderror" required>
                                        <option value="">Select Training Type</option>
                                        <option value="orientation" {{ old('training_type') == 'orientation' ? 'selected' : '' }}>Orientation</option>
                                        <option value="safety" {{ old('training_type') == 'safety' ? 'selected' : '' }}>Safety Training</option>
                                        <option value="technical" {{ old('training_type') == 'technical' ? 'selected' : '' }}>Technical Skills</option>
                                        <option value="compliance" {{ old('training_type') == 'compliance' ? 'selected' : '' }}>Compliance</option>
                                        <option value="leadership" {{ old('training_type') == 'leadership' ? 'selected' : '' }}>Leadership</option>
                                        <option value="equipment" {{ old('training_type') == 'equipment' ? 'selected' : '' }}>Equipment Training</option>
                                        <option value="soft_skills" {{ old('training_type') == 'soft_skills' ? 'selected' : '' }}>Soft Skills</option>
                                        <option value="other" {{ old('training_type') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('training_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-clipboard-check mr-1"></i>Status</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="scheduled" {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        <option value="postponed" {{ old('status') == 'postponed' ? 'selected' : '' }}>Postponed</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="completion_percentage"><i class="fas fa-percentage mr-1"></i>Completion %</label>
                                    <div class="input-group">
                                        <input type="number" min="0" max="100" name="completion_percentage" id="completion_percentage" class="form-control @error('completion_percentage') is-invalid @enderror" value="{{ old('completion_percentage', 0) }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    @error('completion_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="start_date"><i class="fas fa-calendar-plus mr-1"></i>Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="end_date"><i class="fas fa-calendar-times mr-1"></i>End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">
                                    @error('end_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duration_hours"><i class="fas fa-hourglass-half mr-1"></i>Duration (Hours)</label>
                                    <input type="number" step="0.5" min="0" name="duration_hours" id="duration_hours" class="form-control @error('duration_hours') is-invalid @enderror" value="{{ old('duration_hours') }}" placeholder="8.0">
                                    @error('duration_hours')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="trainer"><i class="fas fa-chalkboard-teacher mr-1"></i>Trainer/Instructor</label>
                                    <input type="text" name="trainer" id="trainer" class="form-control @error('trainer') is-invalid @enderror" value="{{ old('trainer') }}" placeholder="Name of trainer or training company">
                                    @error('trainer')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Training Location</label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="Training venue or location">
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost"><i class="fas fa-dollar-sign mr-1"></i>Training Cost (KES)</label>
                                    <input type="number" step="0.01" min="0" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost') }}" placeholder="0.00">
                                    @error('cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="priority"><i class="fas fa-flag mr-1"></i>Priority</label>
                                    <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror">
                                        <option value="">Select Priority</option>
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    </select>
                                    @error('priority')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-align-left mr-1"></i>Training Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Describe the training objectives, content, and expected outcomes">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any additional notes, prerequisites, or special instructions">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Save Training
                                        </button>
                                        <a href="{{ route('employee-trainings.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Training Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Training Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="training-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Safety Training</div>
                                <small class="text-muted">Essential for all employees working with equipment</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Technical Skills</div>
                                <small class="text-muted">Job-specific competencies and certifications</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Compliance</div>
                                <small class="text-muted">Regulatory and industry standards training</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-user-tie text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Leadership</div>
                                <small class="text-muted">Management and supervisory skills development</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Training Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Training Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="training-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-graduation-cap mr-2"></i>Best Practices</h6>
                            <ul class="mb-0 pl-3">
                                <li>Set clear learning objectives and outcomes</li>
                                <li>Provide hands-on practical experience</li>
                                <li>Schedule regular progress evaluations</li>
                                <li>Document all training completions</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Ensure trainer qualifications are verified</li>
                                <li>Consider employee work schedules</li>
                                <li>Keep training records for compliance</li>
                                <li>Follow up on training effectiveness</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.training-guidelines, .training-tips {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.select2-container {
    width: 100% !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Status and completion sync
    $('#status').on('change', function() {
        var status = $(this).val();
        var percentage = parseInt($('#completion_percentage').val()) || 0;
        
        switch(status) {
            case 'scheduled':
                $('#completion_percentage').val(0);
                break;
            case 'in_progress':
                if (percentage === 0) $('#completion_percentage').val(25);
                break;
            case 'completed':
                $('#completion_percentage').val(100);
                break;
            case 'cancelled':
            case 'postponed':
                // Don't automatically change completion for these statuses
                break;
        }
    });
    
    // Completion percentage validation
    $('#completion_percentage').on('input', function() {
        var percentage = parseInt($(this).val()) || 0;
        var status = $('#status').val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.completion-alert').remove();
        
        if (percentage === 100 && status !== 'completed') {
            $group.append('<div class="alert alert-info alert-sm mt-2 completion-alert"><i class="fas fa-check-circle"></i> Training is 100% complete - consider updating status</div>');
        } else if (percentage > 0 && status === 'scheduled') {
            $group.append('<div class="alert alert-warning alert-sm mt-2 completion-alert"><i class="fas fa-exclamation-triangle"></i> Training shows progress but status is still Scheduled</div>');
        }
    });
    
    // Training type suggestions
    $('#training_type').on('change', function() {
        var trainingType = $(this).val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.type-alert').remove();
        
        switch(trainingType) {
            case 'safety':
                $group.append('<div class="alert alert-warning alert-sm mt-2 type-alert"><i class="fas fa-hard-hat"></i> Safety training - ensure all safety protocols are covered</div>');
                break;
            case 'compliance':
                $group.append('<div class="alert alert-info alert-sm mt-2 type-alert"><i class="fas fa-balance-scale"></i> Compliance training - documentation required for auditing</div>');
                break;
            case 'leadership':
                $group.append('<div class="alert alert-success alert-sm mt-2 type-alert"><i class="fas fa-users"></i> Leadership training - consider follow-up mentoring programs</div>');
                break;
            case 'equipment':
                $group.append('<div class="alert alert-primary alert-sm mt-2 type-alert"><i class="fas fa-cogs"></i> Equipment training - hands-on practice recommended</div>');
                break;
        }
    });
    
    // Date validation
    $('#start_date, #end_date').on('change', function() {
        var startDate = new Date($('#start_date').val());
        var endDate = new Date($('#end_date').val());
        var today = new Date();
        
        var $startGroup = $('#start_date').closest('.form-group');
        var $endGroup = $('#end_date').closest('.form-group');
        
        // Remove existing alerts
        $startGroup.find('.date-alert').remove();
        $endGroup.find('.date-alert').remove();
        
        if ($('#start_date').val() && $('#end_date').val()) {
            if (endDate <= startDate) {
                $endGroup.append('<div class="alert alert-danger alert-sm mt-2 date-alert"><i class="fas fa-exclamation-triangle"></i> End date must be after start date</div>');
            } else {
                // Calculate duration
                var diffTime = Math.abs(endDate - startDate);
                var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays > 30) {
                    $endGroup.append('<div class="alert alert-info alert-sm mt-2 date-alert"><i class="fas fa-calendar"></i> Extended training program (' + diffDays + ' days) - consider breaking into modules</div>');
                }
            }
        }
    });
    
    // Duration hours validation
    $('#duration_hours').on('input', function() {
        var hours = parseFloat($(this).val()) || 0;
        var $group = $(this).closest('.form-group');
        
        $group.find('.hours-alert').remove();
        
        if (hours > 0) {
            if (hours < 1) {
                $group.append('<div class="alert alert-info alert-sm mt-2 hours-alert"><i class="fas fa-info-circle"></i> Short training session - consider combining with other topics</div>');
            } else if (hours > 40) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 hours-alert"><i class="fas fa-exclamation-triangle"></i> Extended training - consider breaking into multiple sessions</div>');
            } else if (hours > 8) {
                $group.append('<div class="alert alert-info alert-sm mt-2 hours-alert"><i class="fas fa-clock"></i> Multi-day training - ensure proper scheduling</div>');
            }
        }
    });
    
    // Cost validation
    $('#cost').on('input', function() {
        var cost = parseFloat($(this).val()) || 0;
        var $group = $(this).closest('.form-group');
        
        $group.find('.cost-alert').remove();
        
        if (cost > 50000) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 cost-alert"><i class="fas fa-dollar-sign"></i> High cost training - ensure budget approval</div>');
        } else if (cost > 0 && cost < 1000) {
            $group.append('<div class="alert alert-info alert-sm mt-2 cost-alert"><i class="fas fa-info-circle"></i> Low cost training - verify if external resources needed</div>');
        }
    });
    
    // Quick action functions
    window.fillTodayDate = function() {
        var today = new Date().toISOString().split('T')[0];
        $('#start_date').val(today);
    };
    
    window.markCompleted = function() {
        $('#status').val('completed').trigger('change');
        $('#completion_percentage').val(100);
    };
    
    // Form validation
    $('#trainingForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['employee_id', 'training_name', 'training_type', 'start_date'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Date validation
        if ($('#start_date').val() && $('#end_date').val()) {
            var startDate = new Date($('#start_date').val());
            var endDate = new Date($('#end_date').val());
            
            if (endDate <= startDate) {
                errorMessages.push('End date must be after start date');
                $('#end_date').addClass('is-invalid');
                isValid = false;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
                '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
                '<ul class="mb-0">';
            
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            
            errorHtml += '</ul>' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
});
</script>
@stop
