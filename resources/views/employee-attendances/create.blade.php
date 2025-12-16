@extends('layouts.dashboard')

@section('title', 'Add Employee Attendance')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-clock mr-2"></i>Add Employee Attendance</h1>
            <p class="text-muted mb-0">Record employee attendance with check-in/check-out times and work status</p>
        </div>
        <div>
            <a href="{{ route('employee-attendances.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Attendances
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
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Employees</span>
                    <span class="info-box-number">{{ $employees->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-user-check"></i> Active employees
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-user-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Present Today</span>
                    <span class="info-box-number">{{ $todayPresent ?? 20 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Checked in
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Late Arrivals</span>
                    <span class="info-box-number">{{ $lateArrivals ?? 3 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 30%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> After 8:00 AM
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
                    <span class="info-box-text">Attendance Date</span>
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
            <!-- Attendance Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Attendance Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee-attendances.store') }}" method="POST" id="attendanceForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="employee_id"><i class="fas fa-user mr-1"></i>Employee <span class="text-danger">*</span></label>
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
                                    <label for="attendance_date"><i class="fas fa-calendar mr-1"></i>Attendance Date <span class="text-danger">*</span></label>
                                    <input type="date" name="attendance_date" id="attendance_date" class="form-control @error('attendance_date') is-invalid @enderror" value="{{ old('attendance_date', date('Y-m-d')) }}" required>
                                    @error('attendance_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="check_in_time"><i class="fas fa-sign-in-alt mr-1"></i>Check-in Time <span class="text-danger">*</span></label>
                                    <input type="time" name="check_in_time" id="check_in_time" class="form-control @error('check_in_time') is-invalid @enderror" value="{{ old('check_in_time', date('H:i')) }}" required>
                                    @error('check_in_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="check_out_time"><i class="fas fa-sign-out-alt mr-1"></i>Check-out Time</label>
                                    <input type="time" name="check_out_time" id="check_out_time" class="form-control @error('check_out_time') is-invalid @enderror" value="{{ old('check_out_time') }}">
                                    @error('check_out_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hours_worked"><i class="fas fa-hourglass-half mr-1"></i>Hours Worked</label>
                                    <div class="input-group">
                                        <input type="text" id="hours_worked" class="form-control" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">hrs</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-user-check mr-1"></i>Attendance Status <span class="text-danger">*</span></label>
<select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                                        <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                        <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late</option>
                                        <option value="half_day" {{ old('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                        <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                                        <option value="sick" {{ old('status') == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                                        <option value="holiday" {{ old('status') == 'holiday' ? 'selected' : '' }}>Public Holiday</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="overtime_hours"><i class="fas fa-clock mr-1"></i>Overtime Hours</label>
                                    <input type="number" step="0.5" min="0" max="8" name="overtime_hours" id="overtime_hours" class="form-control @error('overtime_hours') is-invalid @enderror" value="{{ old('overtime_hours', 0) }}">
                                    @error('overtime_hours')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="break_duration"><i class="fas fa-coffee mr-1"></i>Break Duration (minutes)</label>
                                    <input type="number" min="0" max="120" name="break_duration" id="break_duration" class="form-control @error('break_duration') is-invalid @enderror" value="{{ old('break_duration', 60) }}">
                                    @error('break_duration')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Work Location</label>
                                    <select name="location" id="location" class="form-control @error('location') is-invalid @enderror">
                                        <option value="">Select Location</option>
                                        <option value="Main Office" {{ old('location') == 'Main Office' ? 'selected' : '' }}>Main Office</option>
                                        <option value="Farm Field 1" {{ old('location') == 'Farm Field 1' ? 'selected' : '' }}>Farm Field 1</option>
                                        <option value="Farm Field 2" {{ old('location') == 'Farm Field 2' ? 'selected' : '' }}>Farm Field 2</option>
                                        <option value="Dairy Unit" {{ old('location') == 'Dairy Unit' ? 'selected' : '' }}>Dairy Unit</option>
                                        <option value="Feed Store" {{ old('location') == 'Feed Store' ? 'selected' : '' }}>Feed Store</option>
                                        <option value="Veterinary Clinic" {{ old('location') == 'Veterinary Clinic' ? 'selected' : '' }}>Veterinary Clinic</option>
                                        <option value="Remote Work" {{ old('location') == 'Remote Work' ? 'selected' : '' }}>Remote Work</option>
                                        <option value="Other" {{ old('location') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recorded_by"><i class="fas fa-user-tie mr-1"></i>Recorded By</label>
                                    <input type="text" name="recorded_by" id="recorded_by" class="form-control @error('recorded_by') is-invalid @enderror" value="{{ old('recorded_by', auth()->user()->name) }}" placeholder="Person recording attendance">
                                    @error('recorded_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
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
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes about attendance, late arrival reasons, etc.">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Attendance
                                        </button>
                                        <a href="{{ route('employee-attendances.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Attendance Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Attendance Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="attendance-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Work Hours</div>
                                <small class="text-muted">Standard: 8:00 AM - 5:00 PM (8 hours)</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Late Arrival</div>
                                <small class="text-muted">After 8:15 AM is considered late</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-coffee text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Break Time</div>
                                <small class="text-muted">1 hour lunch break included</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-user-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Overtime</div>
                                <small class="text-muted">Work beyond 8 hours requires approval</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- HR Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        HR Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="hr-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-clipboard-check mr-2"></i>Best Practices</h6>
                            <ul class="mb-0 pl-3">
                                <li>Record attendance daily</li>
                                <li>Document reasons for absences</li>
                                <li>Monitor punctuality patterns</li>
                                <li>Track overtime accurately</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify employee information</li>
                                <li>Review attendance policies regularly</li>
                                <li>Handle discrepancies promptly</li>
                                <li>Maintain confidentiality</li>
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
.attendance-guidelines, .hr-tips {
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
    
    // Calculate hours worked
    function calculateHours() {
        var checkIn = $('#check_in_time').val();
        var checkOut = $('#check_out_time').val();
        var breakDuration = parseInt($('#break_duration').val()) || 0;
        
        if (checkIn && checkOut) {
            var checkInTime = new Date('1970-01-01T' + checkIn + ':00');
            var checkOutTime = new Date('1970-01-01T' + checkOut + ':00');
            
            // Handle overnight shifts
            if (checkOutTime < checkInTime) {
                checkOutTime.setDate(checkOutTime.getDate() + 1);
            }
            
            var diffMs = checkOutTime - checkInTime;
            var diffHours = diffMs / (1000 * 60 * 60);
            
            // Subtract break duration
            var workHours = diffHours - (breakDuration / 60);
            workHours = Math.max(0, workHours); // Ensure non-negative
            
            $('#hours_worked').val(workHours.toFixed(2));
            
            // Check for overtime
            if (workHours > 8) {
                var overtime = workHours - 8;
                $('#overtime_hours').val(overtime.toFixed(1));
            }
        } else {
            $('#hours_worked').val('');
        }
    }
    
    // Recalculate when times change
    $('#check_in_time, #check_out_time, #break_duration').on('change', calculateHours);
    
    // Status-based validation
    $('#status').on('change', function() {
        var status = $(this).val();
        var $checkInGroup = $('#check_in_time').closest('.form-group');
        var $checkOutGroup = $('#check_out_time').closest('.form-group');
        
        // Remove existing alerts
        $checkInGroup.find('.status-alert').remove();
        $checkOutGroup.find('.status-alert').remove();
        
if (status === 'absent' || status === 'leave' || status === 'sick' || status === 'holiday') {
            // For absent statuses, times are not required
            $('#check_in_time, #check_out_time').prop('required', false);
            $checkInGroup.append('<div class="alert alert-info alert-sm mt-2 status-alert"><i class="fas fa-info-circle"></i> Check-in/out times not required for this status</div>');
        } else {
            // For present statuses, check-in is required
            $('#check_in_time').prop('required', true);
            $('#check_out_time').prop('required', false);
        }
        
if (status === 'late') {
            $checkInGroup.append('<div class="alert alert-warning alert-sm mt-2 status-alert"><i class="fas fa-exclamation-triangle"></i> Please document reason for late arrival in notes</div>');
        }
    });
    
    // Auto-detect late arrival
    $('#check_in_time').on('change', function() {
        var checkIn = $(this).val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.late-alert').remove();
        
        if (checkIn) {
            var checkInTime = new Date('1970-01-01T' + checkIn + ':00');
            var lateThreshold = new Date('1970-01-01T08:15:00'); // 8:15 AM
            
            if (checkInTime > lateThreshold) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 late-alert"><i class="fas fa-clock"></i> Late arrival detected - consider updating status to "Late"</div>');
                
                // Auto-suggest late status if not already set
if (!$('#status').val() || $('#status').val() === 'present') {
                    $('#status').val('late').trigger('change');
                }
            }
        }
    });
    
    // Auto-populate department from employee selection
    $('#employee_id').on('change', function() {
        var employeeId = $(this).val();
        // In a real application, you would fetch employee details via AJAX
        // For now, we'll just clear the department field
        if (!$('#department').val()) {
            // You could make an AJAX call here to fetch employee department
            console.log('Selected employee ID:', employeeId);
        }
    });
    
    // Overtime validation
    $('#overtime_hours').on('input', function() {
        var overtime = parseFloat($(this).val()) || 0;
        var $group = $(this).closest('.form-group');
        
        $group.find('.overtime-alert').remove();
        
        if (overtime > 0 && overtime > 4) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 overtime-alert"><i class="fas fa-exclamation-triangle"></i> Excessive overtime - requires supervisor approval</div>');
        } else if (overtime > 0) {
            $group.append('<div class="alert alert-info alert-sm mt-2 overtime-alert"><i class="fas fa-info-circle"></i> Overtime recorded - ensure proper authorization</div>');
        }
    });
    
// Date validation
    $('#attendance_date').on('change', function() {
        var selectedDate = new Date($(this).val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.date-alert').remove();
        
        if (selectedDate > today) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 date-alert"><i class="fas fa-exclamation-triangle"></i> Future date selected - please verify</div>');
        }
        
        var diffTime = Math.abs(today - selectedDate);
        var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if (diffDays > 7) {
            $group.append('<div class="alert alert-info alert-sm mt-2 date-alert"><i class="fas fa-calendar"></i> Recording attendance for ' + diffDays + ' days ago</div>');
        }
    });
    
    // Form validation
    $('#attendanceForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
var requiredFields = ['employee_id', 'attendance_date', 'status'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Check if check-in time is required for certain statuses
var status = $('#status').val();
        if (status !== 'absent' && status !== 'leave' && status !== 'sick' && status !== 'holiday') {
            if (!$('#check_in_time').val()) {
                errorMessages.push('Check-in time is required for this attendance status');
                $('#check_in_time').addClass('is-invalid');
                isValid = false;
            }
        }
        
        // Validate time logic
        var checkIn = $('#check_in_time').val();
        var checkOut = $('#check_out_time').val();
        
        if (checkIn && checkOut) {
            var checkInTime = new Date('1970-01-01T' + checkIn + ':00');
            var checkOutTime = new Date('1970-01-01T' + checkOut + ':00');
            
            // Don't check for overnight shifts in this simple validation
            if (checkOutTime <= checkInTime) {
                errorMessages.push('Check-out time must be after check-in time');
                $('#check_out_time').addClass('is-invalid');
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
