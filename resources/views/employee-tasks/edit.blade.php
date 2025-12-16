@extends('layouts.dashboard')

@section('title', 'Edit Employee Task')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Employee Task</h1>
            <p class="text-muted mb-0">Update task information for {{ $task->employee->first_name ?? 'N/A' }} {{ $task->employee->last_name ?? '' }} - {{ $task->title ?? 'Task' }}</p>
        </div>
        <div>
            <a href="{{ route('employee-tasks.show', $task) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('employee-tasks.update', $task) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Task Details -->
        <div class="col-lg-8">
            <!-- Basic Task Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-2"></i>
                        Task Information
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
                                            <option value="{{ $employee->id }}" {{ old('employee_id', $task->employee_id) == $employee->id ? 'selected' : '' }}>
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
                                <label for="priority">Priority <span class="text-danger">*</span></label>
                                <select name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" required>
                                    <option value="">Select Priority</option>
                                    <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="urgent" {{ old('priority', $task->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                <div class="invalid-feedback">Please select priority.</div>
                                @error('priority')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="title">Task Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title', $task->title) }}" required
                                       placeholder="Enter task title">
                                <div class="invalid-feedback">Please enter task title.</div>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="description">Task Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4"
                                          placeholder="Enter detailed task description and requirements...">{{ old('description', $task->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                                    <option value="">Select Category</option>
                                    <option value="maintenance" {{ old('category', $task->category) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="cleaning" {{ old('category', $task->category) == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                                    <option value="feeding" {{ old('category', $task->category) == 'feeding' ? 'selected' : '' }}>Feeding</option>
                                    <option value="milking" {{ old('category', $task->category) == 'milking' ? 'selected' : '' }}>Milking</option>
                                    <option value="fieldwork" {{ old('category', $task->category) == 'fieldwork' ? 'selected' : '' }}>Field Work</option>
                                    <option value="veterinary" {{ old('category', $task->category) == 'veterinary' ? 'selected' : '' }}>Veterinary</option>
                                    <option value="administrative" {{ old('category', $task->category) == 'administrative' ? 'selected' : '' }}>Administrative</option>
                                    <option value="other" {{ old('category', $task->category) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('category')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                       value="{{ old('location', $task->location) }}"
                                       placeholder="e.g. Milking parlor, Field A, Barn">
                                @error('location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task Scheduling -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar mr-2"></i>
                        Task Scheduling
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="assigned_date">Assigned Date <span class="text-danger">*</span></label>
                                <input type="date" name="assigned_date" id="assigned_date" class="form-control @error('assigned_date') is-invalid @enderror" 
                                       value="{{ old('assigned_date', $task->assigned_date ? $task->assigned_date->format('Y-m-d') : date('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select assigned date.</div>
                                @error('assigned_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                       value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select due date.</div>
                                @error('due_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="estimated_hours">Estimated Hours</label>
                                <input type="number" step="0.5" min="0" name="estimated_hours" id="estimated_hours" class="form-control @error('estimated_hours') is-invalid @enderror" 
                                       value="{{ old('estimated_hours', $task->estimated_hours) }}"
                                       placeholder="e.g. 4.5">
                                @error('estimated_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="actual_hours">Actual Hours Worked</label>
                                <input type="number" step="0.5" min="0" name="actual_hours" id="actual_hours" class="form-control @error('actual_hours') is-invalid @enderror" 
                                       value="{{ old('actual_hours', $task->actual_hours) }}"
                                       placeholder="e.g. 5.0">
                                @error('actual_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task Status & Progress -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-2"></i>
                        Task Status & Progress
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $task->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <div class="invalid-feedback">Please select status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="progress">Progress (%)</label>
                                <input type="number" min="0" max="100" name="progress" id="progress" class="form-control @error('progress') is-invalid @enderror" 
                                       value="{{ old('progress', $task->progress ?? 0) }}"
                                       placeholder="0-100">
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" id="progressBar" style="width: {{ old('progress', $task->progress ?? 0) }}%"></div>
                                </div>
                                @error('progress')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="completed_date">Completion Date</label>
                                <input type="date" name="completed_date" id="completed_date" class="form-control @error('completed_date') is-invalid @enderror" 
                                       value="{{ old('completed_date', $task->completed_date ? $task->completed_date->format('Y-m-d') : '') }}">
                                <small class="form-text text-muted">Automatically set when status is completed</small>
                                @error('completed_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Any additional instructions, updates, or comments about this task...">{{ old('notes', $task->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Summary -->
        <div class="col-lg-4">
            <!-- Current Task Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Task</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Title:</span>
                            <span class="font-weight-bold">{{ $task->title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee:</span>
                            <span class="font-weight-bold">{{ $task->employee->first_name ?? 'N/A' }} {{ $task->employee->last_name ?? '' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Priority:</span>
                            <span class="badge badge-{{ $task->priority == 'urgent' ? 'danger' : ($task->priority == 'high' ? 'warning' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}">
                                {{ ucfirst($task->priority ?? 'N/A') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'primary' : ($task->status == 'cancelled' ? 'danger' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status ?? 'N/A')) }}
                            </span>
                        </div>
                        @if($task->progress !== null)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress:</span>
                            <span class="font-weight-bold">{{ $task->progress }}%</span>
                        </div>
                        @endif
                        @if($task->category)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Category:</span>
                            <span class="font-weight-bold">{{ ucfirst($task->category) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Employee Information -->
            @if($task->employee)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employee Information</h3>
                </div>
                <div class="card-body">
                    <div class="employee-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee ID:</span>
                            <span class="font-weight-bold">{{ $task->employee->employee_id ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Position:</span>
                            <span class="font-weight-bold">{{ $task->employee->job_title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $task->employee->employment_type ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $task->employee->is_active ? 'success' : 'secondary' }}">
                                {{ $task->employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Task Timeline -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Task Timeline</h3>
                </div>
                <div class="card-body">
                    <div class="timeline-info">
                        @if($task->assigned_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Assigned:</span>
                            <span class="font-weight-bold">{{ $task->assigned_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($task->due_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Due Date:</span>
                            <span class="font-weight-bold {{ $task->due_date->isPast() && $task->status != 'completed' ? 'text-danger' : '' }}">
                                {{ $task->due_date->format('M d, Y') }}
                            </span>
                        </div>
                        @endif
                        @if($task->completed_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Completed:</span>
                            <span class="font-weight-bold text-success">{{ $task->completed_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($task->assigned_date && $task->due_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Duration:</span>
                            <span class="font-weight-bold">{{ $task->assigned_date->diffInDays($task->due_date) }} days</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Time Tracking -->
            @if($task->estimated_hours || $task->actual_hours)
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Time Tracking</h3>
                </div>
                <div class="card-body">
                    <div class="time-info">
                        @if($task->estimated_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Estimated:</span>
                            <span class="font-weight-bold">{{ $task->estimated_hours }}h</span>
                        </div>
                        @endif
                        @if($task->actual_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Actual:</span>
                            <span class="font-weight-bold">{{ $task->actual_hours }}h</span>
                        </div>
                        @endif
                        @if($task->estimated_hours && $task->actual_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Variance:</span>
                            <span class="font-weight-bold {{ $task->actual_hours > $task->estimated_hours ? 'text-danger' : 'text-success' }}">
                                {{ $task->actual_hours > $task->estimated_hours ? '+' : '' }}{{ number_format($task->actual_hours - $task->estimated_hours, 1) }}h
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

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
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="setToday('due_date')">
                            <i class="fas fa-calendar-day mr-2"></i>Due Today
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
                            <i class="fas fa-trash mr-2"></i>Delete Task
                        </button>
                        <div>
                            <a href="{{ route('employee-tasks.show', $task) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Task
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
                <p class="text-center">Are you sure you want to delete this task?</p>
                <p class="text-center text-muted">
                    <strong>{{ $task->title ?? 'Task' }}</strong><br>
                    Assigned to: {{ $task->employee->first_name ?? 'N/A' }} {{ $task->employee->last_name ?? '' }}
                </p>
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('employee-tasks.destroy', $task) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Task</button>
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

.info-summary, .employee-info, .timeline-info, .time-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 > .btn + .btn {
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
$('#progress').on('input', function() {
    const progress = $(this).val();
    $('#progressBar').css('width', progress + '%');
    
    // Auto-update status based on progress
    if (progress == 0) {
        $('#status').val('pending');
    } else if (progress > 0 && progress < 100) {
        $('#status').val('in_progress');
    } else if (progress == 100) {
        $('#status').val('completed');
        // Auto-set completion date if not set
        const completedDate = $('#completed_date');
        if (!completedDate.val()) {
            completedDate.val(new Date().toISOString().split('T')[0]);
        }
    }
});

// Status change handler
$('#status').on('change', function() {
    const status = $(this).val();
    const progress = $('#progress');
    const completedDate = $('#completed_date');
    
    if (status === 'completed') {
        progress.val(100);
        $('#progressBar').css('width', '100%');
        if (!completedDate.val()) {
            completedDate.val(new Date().toISOString().split('T')[0]);
        }
    } else if (status === 'pending') {
        progress.val(0);
        $('#progressBar').css('width', '0%');
        completedDate.val('');
    } else if (status === 'in_progress' && progress.val() == 0) {
        progress.val(25);
        $('#progressBar').css('width', '25%');
    }
});

// Quick actions
function quickComplete() {
    $('#status').val('completed');
    $('#progress').val(100);
    $('#progressBar').css('width', '100%');
    const completedDate = $('#completed_date');
    if (!completedDate.val()) {
        completedDate.val(new Date().toISOString().split('T')[0]);
    }
}

function quickInProgress() {
    $('#status').val('in_progress');
    if ($('#progress').val() == 0) {
        $('#progress').val(25);
        $('#progressBar').css('width', '25%');
    }
}

function setToday(fieldId) {
    const today = new Date().toISOString().split('T')[0];
    $('#' + fieldId).val(today);
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Auto-calculate due date based on priority
$('#priority').on('change', function() {
    const assignedDate = $('#assigned_date').val();
    const dueDateField = $('#due_date');
    
    if (assignedDate && this.value && !dueDateField.val()) {
        const assigned = new Date(assignedDate);
        let daysToAdd = 7; // Default
        
        switch(this.value) {
            case 'urgent': daysToAdd = 1; break;
            case 'high': daysToAdd = 3; break;
            case 'medium': daysToAdd = 7; break;
            case 'low': daysToAdd = 14; break;
        }
        
        assigned.setDate(assigned.getDate() + daysToAdd);
        dueDateField.val(assigned.toISOString().split('T')[0]);
    }
});
</script>
@stop
