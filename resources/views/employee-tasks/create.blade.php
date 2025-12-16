@extends('layouts.dashboard')

@section('title', 'Add Employee Task')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tasks mr-2"></i>Add Employee Task</h1>
            <p class="text-muted mb-0">Assign new task with priority, deadline, and detailed requirements</p>
        </div>
        <div>
            <a href="{{ route('employee-tasks.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Tasks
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
                    <i class="fas fa-tasks"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Tasks</span>
                    <span class="info-box-number">{{ $activeTasks ?? 45 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clipboard-check"></i> In progress
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">High Priority</span>
                    <span class="info-box-number">{{ $highPriorityTasks ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-fire"></i> Urgent tasks
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Completion Rate</span>
                    <span class="info-box-number">78%</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> This month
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
                    <span class="info-box-text">Task Date</span>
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
            <!-- Task Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Task Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee-tasks.store') }}" method="POST" id="taskForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employee_id"><i class="fas fa-user mr-1"></i>Assigned To <span class="text-danger">*</span></label>
                                    <select name="employee_id" id="employee_id" class="form-control select2 @error('employee_id') is-invalid @enderror" required>
                                        <option value="">Select Employee</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->employee_id }} - {{ $employee->first_name }} {{ $employee->last_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assigned_by"><i class="fas fa-user-tie mr-1"></i>Assigned By</label>
                                    <input type="text" name="assigned_by" id="assigned_by" class="form-control @error('assigned_by') is-invalid @enderror" value="{{ old('assigned_by', auth()->user()->name) }}" placeholder="Task assigner">
                                    @error('assigned_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="title"><i class="fas fa-heading mr-1"></i>Task Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter task title" required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-align-left mr-1"></i>Task Description <span class="text-danger">*</span></label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Detailed description of the task, requirements, and expectations" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="priority"><i class="fas fa-flag mr-1"></i>Priority <span class="text-danger">*</span></label>
                                    <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" required>
                                        <option value="">Select Priority</option>
                                        <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                                        <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                                        <option value="Urgent" {{ old('priority') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                                        <option value="Critical" {{ old('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                    @error('priority')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-clipboard-check mr-1"></i>Status</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="Pending" {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="On Hold" {{ old('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                                        <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category"><i class="fas fa-tags mr-1"></i>Category</label>
                                    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                                        <option value="">Select Category</option>
                                        <option value="Administrative" {{ old('category') == 'Administrative' ? 'selected' : '' }}>Administrative</option>
                                        <option value="Farm Operations" {{ old('category') == 'Farm Operations' ? 'selected' : '' }}>Farm Operations</option>
                                        <option value="Animal Care" {{ old('category') == 'Animal Care' ? 'selected' : '' }}>Animal Care</option>
                                        <option value="Equipment Maintenance" {{ old('category') == 'Equipment Maintenance' ? 'selected' : '' }}>Equipment Maintenance</option>
                                        <option value="Quality Control" {{ old('category') == 'Quality Control' ? 'selected' : '' }}>Quality Control</option>
                                        <option value="Training" {{ old('category') == 'Training' ? 'selected' : '' }}>Training</option>
                                        <option value="Safety & Compliance" {{ old('category') == 'Safety & Compliance' ? 'selected' : '' }}>Safety & Compliance</option>
                                        <option value="Cleaning & Sanitation" {{ old('category') == 'Cleaning & Sanitation' ? 'selected' : '' }}>Cleaning & Sanitation</option>
                                        <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="start_date"><i class="fas fa-calendar-plus mr-1"></i>Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                                    @error('start_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="due_date"><i class="fas fa-calendar-times mr-1"></i>Due Date <span class="text-danger">*</span></label>
                                    <input type="date" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}" required>
                                    @error('due_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estimated_hours"><i class="fas fa-hourglass-half mr-1"></i>Estimated Hours</label>
                                    <input type="number" step="0.5" min="0" max="200" name="estimated_hours" id="estimated_hours" class="form-control @error('estimated_hours') is-invalid @enderror" value="{{ old('estimated_hours') }}">
                                    @error('estimated_hours')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="department"><i class="fas fa-building mr-1"></i>Department</label>
                                    <select name="department" id="department" class="form-control @error('department') is-invalid @enderror">
                                        <option value="">Select Department</option>
                                        <option value="Farm Operations" {{ old('department') == 'Farm Operations' ? 'selected' : '' }}>Farm Operations</option>
                                        <option value="Dairy Management" {{ old('department') == 'Dairy Management' ? 'selected' : '' }}>Dairy Management</option>
                                        <option value="Veterinary Services" {{ old('department') == 'Veterinary Services' ? 'selected' : '' }}>Veterinary Services</option>
                                        <option value="Feed Management" {{ old('department') == 'Feed Management' ? 'selected' : '' }}>Feed Management</option>
                                        <option value="Administration" {{ old('department') == 'Administration' ? 'selected' : '' }}>Administration</option>
                                        <option value="Finance & Accounting" {{ old('department') == 'Finance & Accounting' ? 'selected' : '' }}>Finance & Accounting</option>
                                        <option value="Human Resources" {{ old('department') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                                        <option value="Maintenance" {{ old('department') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                    @error('department')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Task Location</label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="Where the task should be performed">
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="budget"><i class="fas fa-dollar-sign mr-1"></i>Budget (KES)</label>
                                    <input type="number" step="0.01" min="0" name="budget" id="budget" class="form-control @error('budget') is-invalid @enderror" value="{{ old('budget') }}" placeholder="Task budget if applicable">
                                    @error('budget')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="requirements"><i class="fas fa-list-ul mr-1"></i>Requirements & Instructions</label>
                                    <textarea name="requirements" id="requirements" class="form-control @error('requirements') is-invalid @enderror" rows="3" placeholder="Specific requirements, tools needed, safety instructions, etc.">{{ old('requirements') }}</textarea>
                                    @error('requirements')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" placeholder="Additional notes, comments, or special instructions">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Task
                                        </button>
                                        <a href="{{ route('employee-tasks.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Task Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Task Management
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="task-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-bullseye text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Clear Objectives</div>
                                <small class="text-muted">Define specific, measurable goals</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Realistic Deadlines</div>
                                <small class="text-muted">Set achievable timeframes</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-flag text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Priority Levels</div>
                                <small class="text-muted">Classify tasks by urgency</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-comments text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Communication</div>
                                <small class="text-muted">Regular progress updates</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Priority Guidelines -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Priority Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="priority-tips">
                        <div class="alert alert-danger alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Critical/Urgent</h6>
                            <small>Immediate attention required. Safety issues, emergencies, or system failures.</small>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-flag mr-2"></i>High Priority</h6>
                            <small>Important tasks with tight deadlines. Customer issues or time-sensitive operations.</small>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-minus mr-2"></i>Medium Priority</h6>
                            <small>Standard tasks with flexible deadlines. Routine operations and maintenance.</small>
                        </div>
                        
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-circle mr-2"></i>Low Priority</h6>
                            <small>Nice-to-have tasks. Process improvements and non-urgent activities.</small>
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
.task-guidelines, .priority-tips {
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
    
    // Priority color coding
    $('#priority').on('change', function() {
        var priority = $(this).val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.priority-alert').remove();
        
        switch(priority) {
            case 'Critical':
                $group.append('<div class="alert alert-danger alert-sm mt-2 priority-alert"><i class="fas fa-exclamation-triangle"></i> Critical priority requires immediate action and supervisor approval</div>');
                break;
            case 'Urgent':
                $group.append('<div class="alert alert-warning alert-sm mt-2 priority-alert"><i class="fas fa-fire"></i> Urgent priority - ensure all resources are available</div>');
                break;
            case 'High':
                $group.append('<div class="alert alert-info alert-sm mt-2 priority-alert"><i class="fas fa-flag"></i> High priority task - monitor closely</div>');
                break;
            case 'Low':
                $group.append('<div class="alert alert-success alert-sm mt-2 priority-alert"><i class="fas fa-check"></i> Low priority - can be scheduled flexibly</div>');
                break;
        }
    });
    
    // Date validation
    $('#start_date, #due_date').on('change', function() {
        var startDate = new Date($('#start_date').val());
        var dueDate = new Date($('#due_date').val());
        var today = new Date();
        
        var $startGroup = $('#start_date').closest('.form-group');
        var $dueGroup = $('#due_date').closest('.form-group');
        
        // Remove existing alerts
        $startGroup.find('.date-alert').remove();
        $dueGroup.find('.date-alert').remove();
        
        if ($('#start_date').val() && $('#due_date').val()) {
            if (dueDate <= startDate) {
                $dueGroup.append('<div class="alert alert-danger alert-sm mt-2 date-alert"><i class="fas fa-exclamation-triangle"></i> Due date must be after start date</div>');
            } else {
                // Calculate duration
                var diffTime = Math.abs(dueDate - startDate);
                var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays === 1) {
                    $dueGroup.append('<div class="alert alert-warning alert-sm mt-2 date-alert"><i class="fas fa-clock"></i> Same-day task - ensure feasibility</div>');
                } else if (diffDays > 30) {
                    $dueGroup.append('<div class="alert alert-info alert-sm mt-2 date-alert"><i class="fas fa-calendar"></i> Long-term task (' + diffDays + ' days) - consider milestones</div>');
                }
            }
        }
        
        // Check if dates are in the past
        if ($('#start_date').val() && startDate < today.setHours(0,0,0,0)) {
            $startGroup.append('<div class="alert alert-warning alert-sm mt-2 date-alert"><i class="fas fa-history"></i> Start date is in the past</div>');
        }
    });
    
    // Estimated hours validation
    $('#estimated_hours').on('input', function() {
        var hours = parseFloat($(this).val()) || 0;
        var $group = $(this).closest('.form-group');
        
        $group.find('.hours-alert').remove();
        
        if (hours > 0) {
            if (hours < 1) {
                $group.append('<div class="alert alert-info alert-sm mt-2 hours-alert"><i class="fas fa-info-circle"></i> Quick task - less than 1 hour</div>');
            } else if (hours > 40) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 hours-alert"><i class="fas fa-exclamation-triangle"></i> Long task - consider breaking into smaller tasks</div>');
            } else if (hours > 8) {
                $group.append('<div class="alert alert-info alert-sm mt-2 hours-alert"><i class="fas fa-clock"></i> Multi-day task - plan accordingly</div>');
            }
        }
    });
    
    // Completion percentage validation
    $('#completion_percentage').on('input', function() {
        var percentage = parseInt($(this).val()) || 0;
        var status = $('#status').val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.completion-alert').remove();
        
        if (percentage > 0 && status === 'Pending') {
            $group.append('<div class="alert alert-warning alert-sm mt-2 completion-alert"><i class="fas fa-exclamation-triangle"></i> Task shows progress but status is still Pending</div>');
        } else if (percentage === 100 && status !== 'Completed') {
            $group.append('<div class="alert alert-info alert-sm mt-2 completion-alert"><i class="fas fa-check-circle"></i> Task is 100% complete - consider updating status</div>');
        }
    });
    
    // Status and completion sync
    $('#status').on('change', function() {
        var status = $(this).val();
        var percentage = parseInt($('#completion_percentage').val()) || 0;
        
        if (status === 'Completed' && percentage < 100) {
            $('#completion_percentage').val(100);
        } else if (status === 'Pending' && percentage > 0) {
            $('#completion_percentage').val(0);
        } else if (status === 'In Progress' && percentage === 0) {
            $('#completion_percentage').val(10);
        }
    });
    
    // Form validation
    $('#taskForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['employee_id', 'title', 'description', 'priority', 'start_date', 'due_date'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate date logic
        var startDate = new Date($('#start_date').val());
        var dueDate = new Date($('#due_date').val());
        
        if ($('#start_date').val() && $('#due_date').val() && dueDate <= startDate) {
            errorMessages.push('Due date must be after start date');
            $('#due_date').addClass('is-invalid');
            isValid = false;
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
