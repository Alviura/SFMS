@extends('layouts.dashboard')

@section('title', 'Edit Employee Attendance')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Employee Attendance</h1>
            <p class="text-muted mb-0">Update attendance record for {{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }} - {{ $attendance->date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('employee-attendances.show', $attendance) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('employee-attendances.update', $attendance) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Attendance Details -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Attendance Information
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
                                            <option value="{{ $employee->id }}" {{ old('employee_id', $attendance->employee_id) == $employee->id ? 'selected' : '' }}>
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
                                <label for="date">Date <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                                       value="{{ old('date', $attendance->date->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select a date.</div>
                                @error('date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Attendance Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                    <option value="sick_leave" {{ old('status', $attendance->status) == 'sick_leave' ? 'selected' : '' }}>Sick Leave</option>
                                    <option value="vacation" {{ old('status', $attendance->status) == 'vacation' ? 'selected' : '' }}>Vacation</option>
                                    <option value="personal_leave" {{ old('status', $attendance->status) == 'personal_leave' ? 'selected' : '' }}>Personal Leave</option>
                                </select>
                                <div class="invalid-feedback">Please select attendance status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="shift">Work Shift</label>
                                <select name="shift" id="shift" class="form-control @error('shift') is-invalid @enderror">
                                    <option value="">Select Shift (Optional)</option>
                                    <option value="morning" {{ old('shift', $attendance->shift) == 'morning' ? 'selected' : '' }}>Morning Shift</option>
                                    <option value="afternoon" {{ old('shift', $attendance->shift) == 'afternoon' ? 'selected' : '' }}>Afternoon Shift</option>
                                    <option value="night" {{ old('shift', $attendance->shift) == 'night' ? 'selected' : '' }}>Night Shift</option>
                                    <option value="full_day" {{ old('shift', $attendance->shift) == 'full_day' ? 'selected' : '' }}>Full Day</option>
                                </select>
                                @error('shift')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Time Tracking -->
            <div class="card card-success card-outline elevation-3" id="timeTrackingCard" style="{{ in_array($attendance->status, ['present', 'late', 'half_day']) ? 'display: block;' : 'display: none;' }}">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-2"></i>
                        Time Tracking
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="check_in_time">Check In Time</label>
                                <input type="time" name="check_in_time" id="check_in_time" class="form-control @error('check_in_time') is-invalid @enderror" 
                                       value="{{ old('check_in_time', $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '') }}">
                                @error('check_in_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="check_out_time">Check Out Time</label>
                                <input type="time" name="check_out_time" id="check_out_time" class="form-control @error('check_out_time') is-invalid @enderror" 
                                       value="{{ old('check_out_time', $attendance->check_out_time ? $attendance->check_out_time->format('H:i') : '') }}">
                                @error('check_out_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_hours">Total Hours</label>
                                <input type="number" step="0.1" name="total_hours" id="total_hours" class="form-control @error('total_hours') is-invalid @enderror" 
                                       value="{{ old('total_hours', $attendance->total_hours) }}" min="0" readonly>
                                <small class="form-text text-muted">Automatically calculated from check-in and check-out times</small>
                                @error('total_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="overtime_hours">Overtime Hours</label>
                                <input type="number" step="0.1" name="overtime_hours" id="overtime_hours" class="form-control @error('overtime_hours') is-invalid @enderror" 
                                       value="{{ old('overtime_hours', $attendance->overtime_hours) }}" min="0"
                                       placeholder="e.g. 2.5">
                                @error('overtime_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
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
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4"
                                  placeholder="Additional notes about attendance, reason for absence, etc.">{{ old('notes', $attendance->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="col-lg-4">
            <!-- Current Record Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Record</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee:</span>
                            <span class="font-weight-bold">{{ $attendance->employee->first_name }} {{ $attendance->employee->last_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Date:</span>
                            <span class="font-weight-bold">{{ $attendance->date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Day:</span>
                            <span class="font-weight-bold">{{ $attendance->date->format('l') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Status:</span>
                            <span class="badge badge-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'late' ? 'warning' : ($attendance->status == 'absent' ? 'danger' : 'info')) }}">
                                {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                            </span>
                        </div>
                        @if($attendance->shift)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shift:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $attendance->shift)) }}</span>
                        </div>
                        @endif
                        @if($attendance->total_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Hours:</span>
                            <span class="font-weight-bold">{{ $attendance->total_hours }}h</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Employee Information -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employee Information</h3>
                </div>
                <div class="card-body">
                    <div class="employee-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee ID:</span>
                            <span class="font-weight-bold">{{ $attendance->employee->employee_id ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Position:</span>
                            <span class="font-weight-bold">{{ $attendance->employee->job_title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $attendance->employee->employment_type ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $attendance->employee->is_active ? 'success' : 'secondary' }}">
                                {{ $attendance->employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="quickMarkPresent()">
                            <i class="fas fa-check mr-2"></i>Mark Present
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="useCurrentTime('in')">
                            <i class="fas fa-sign-in-alt mr-2"></i>Set Check-In Now
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="useCurrentTime('out')">
                            <i class="fas fa-sign-out-alt mr-2"></i>Set Check-Out Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Time Summary -->
            @if(in_array($attendance->status, ['present', 'late', 'half_day']))
            <div class="card card-primary card-outline elevation-3" id="timeSummary">
                <div class="card-header">
                    <h3 class="card-title">Time Summary</h3>
                </div>
                <div class="card-body">
                    <div class="time-summary">
                        @if($attendance->check_in_time)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Check In:</span>
                            <span class="font-weight-bold">{{ $attendance->check_in_time->format('h:i A') }}</span>
                        </div>
                        @endif
                        @if($attendance->check_out_time)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Check Out:</span>
                            <span class="font-weight-bold">{{ $attendance->check_out_time->format('h:i A') }}</span>
                        </div>
                        @endif
                        @if($attendance->overtime_hours)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Overtime:</span>
                            <span class="font-weight-bold text-info">{{ $attendance->overtime_hours }}h</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Record
                        </button>
                        <div>
                            <a href="{{ route('employee-attendances.show', $attendance) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Attendance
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
                <p class="text-center">Are you sure you want to delete this attendance record?</p>
                <p class="text-center text-muted">
                    <strong>{{ $attendance->employee->first_name ?? 'Unknown' }} {{ $attendance->employee->last_name ?? 'Employee' }}</strong><br>
                    {{ $attendance->date->format('l, M j, Y') }}
                </p>
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('employee-attendances.destroy', $attendance) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Record</button>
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

.info-summary, .employee-info, .time-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.d-grid {
    display: grid !important;
}

.gap-2 > * + * {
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

// Show/hide time tracking based on status
$('#status').change(function() {
    const status = $(this).val();
    const timeTrackingCard = $('#timeTrackingCard');
    const timeSummary = $('#timeSummary');
    
    if (status === 'present' || status === 'late' || status === 'half_day') {
        timeTrackingCard.show();
        timeSummary.show();
    } else {
        timeTrackingCard.hide();
        timeSummary.hide();
        // Clear time fields
        $('#check_in_time, #check_out_time, #total_hours, #overtime_hours').val('');
    }
});

// Calculate total hours
function calculateTotalHours() {
    const checkIn = $('#check_in_time').val();
    const checkOut = $('#check_out_time').val();
    
    if (checkIn && checkOut) {
        const checkInTime = new Date('1970-01-01T' + checkIn);
        const checkOutTime = new Date('1970-01-01T' + checkOut);
        
        if (checkOutTime > checkInTime) {
            const diffMs = checkOutTime - checkInTime;
            const diffHours = diffMs / (1000 * 60 * 60);
            $('#total_hours').val(diffHours.toFixed(1));
        } else {
            $('#total_hours').val('');
        }
    }
}

$('#check_in_time, #check_out_time').on('change', calculateTotalHours);

// Quick actions
function quickMarkPresent() {
    $('#status').val('present');
    $('#timeTrackingCard').show();
    $('#timeSummary').show();
    
    // Set current time as check-in if not already set
    const checkInField = $('#check_in_time');
    if (!checkInField.val()) {
        const now = new Date();
        checkInField.val(now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0'));
    }
}

function useCurrentTime(type) {
    const now = new Date();
    const currentTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    
    if (type === 'in') {
        $('#check_in_time').val(currentTime);
    } else if (type === 'out') {
        $('#check_out_time').val(currentTime);
    }
    
    calculateTotalHours();
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Initialize on page load
$(document).ready(function() {
    calculateTotalHours();
});
</script>
@stop
