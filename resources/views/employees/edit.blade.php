@extends('layouts.dashboard')

@section('title', 'Edit Employee')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Employee</h1>
            <p class="text-muted mb-0">Update employee information for {{ $employee->full_name }}</p>
        </div>
        <div>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Employee Details -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-2"></i>
                        Personal Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee ID <span class="text-danger">*</span></label>
                                <input type="text" name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" 
                                       value="{{ old('employee_id', $employee->employee_id) }}" required
                                       placeholder="e.g. EMP001">
                                <div class="invalid-feedback">Please enter employee ID.</div>
                                @error('employee_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="photo">Photo</label>
                                <input type="file" name="photo" id="photo" class="form-control-file @error('photo') is-invalid @enderror" 
                                       accept="image/*">
                                <small class="form-text text-muted">Leave empty to keep current photo</small>
                                @error('photo')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                       value="{{ old('first_name', $employee->first_name) }}" required
                                       placeholder="e.g. John">
                                <div class="invalid-feedback">Please enter first name.</div>
                                @error('first_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                       value="{{ old('last_name', $employee->last_name) }}" required
                                       placeholder="e.g. Doe">
                                <div class="invalid-feedback">Please enter last name.</div>
                                @error('last_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $employee->email) }}" required
                                       placeholder="e.g. john.doe@example.com">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $employee->phone) }}" required
                                       placeholder="e.g. +254 700 000 000">
                                <div class="invalid-feedback">Please enter phone number.</div>
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                          placeholder="Enter employee's address...">{{ old('address', $employee->address) }}</textarea>
                                @error('address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employment Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-briefcase mr-2"></i>
                        Employment Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="position">Position <span class="text-danger">*</span></label>
                                <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" 
                                       value="{{ old('position', $employee->job_title) }}" required
                                       placeholder="e.g. Farm Manager">
                                <div class="invalid-feedback">Please enter position.</div>
                                @error('position')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department">Department <span class="text-danger">*</span></label>
                                <select name="department" id="department" class="form-control @error('department') is-invalid @enderror" required>
                                    <option value="">Select Department</option>
                                    <option value="farm_management" {{ old('department', $employee->employment_type) == 'farm_management' ? 'selected' : '' }}>Farm Management</option>
                                    <option value="livestock" {{ old('department', $employee->employment_type) == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                    <option value="dairy" {{ old('department', $employee->employment_type) == 'dairy' ? 'selected' : '' }}>Dairy</option>
                                    <option value="veterinary" {{ old('department', $employee->employment_type) == 'veterinary' ? 'selected' : '' }}>Veterinary</option>
                                    <option value="maintenance" {{ old('department', $employee->employment_type) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="administration" {{ old('department', $employee->employment_type) == 'administration' ? 'selected' : '' }}>Administration</option>
                                    <option value="security" {{ old('department', $employee->employment_type) == 'security' ? 'selected' : '' }}>Security</option>
                                    <option value="other" {{ old('department', $employee->employment_type) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <div class="invalid-feedback">Please select a department.</div>
                                @error('department')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="hire_date">Hire Date <span class="text-danger">*</span></label>
                                <input type="date" name="hire_date" id="hire_date" class="form-control @error('hire_date') is-invalid @enderror" 
                                       value="{{ old('hire_date', $employee->date_of_joining ? $employee->date_of_joining->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select hire date.</div>
                                @error('hire_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="active" {{ old('status', $employee->is_active ? 'active' : 'inactive') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $employee->is_active ? 'active' : 'inactive') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <div class="invalid-feedback">Please select a status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="salary">Salary <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSH</span>
                                    </div>
                                    <input type="number" name="salary" id="salary" class="form-control @error('salary') is-invalid @enderror" 
                                           value="{{ old('salary', $employee->salary) }}" step="0.01" min="0" required
                                           placeholder="e.g. 50000.00">
                                </div>
                                <div class="invalid-feedback">Please enter a valid salary.</div>
                                @error('salary')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact & Bank Details -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-phone mr-2"></i>
                        Emergency Contact & Bank Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="emergency_contact_name">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control @error('emergency_contact_name') is-invalid @enderror" 
                                       value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}"
                                       placeholder="e.g. Jane Doe">
                                @error('emergency_contact_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="emergency_contact_phone">Emergency Contact Phone</label>
                                <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control @error('emergency_contact_phone') is-invalid @enderror" 
                                       value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}"
                                       placeholder="e.g. +254 700 000 001">
                                @error('emergency_contact_phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_name">Bank Name</label>
                                <input type="text" name="bank_name" id="bank_name" class="form-control @error('bank_name') is-invalid @enderror" 
                                       value="{{ old('bank_name', $employee->bank_name) }}"
                                       placeholder="e.g. Kenya Commercial Bank">
                                @error('bank_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="account_number">Account Number</label>
                                <input type="text" name="account_number" id="account_number" class="form-control @error('account_number') is-invalid @enderror" 
                                       value="{{ old('account_number', $employee->bank_account) }}"
                                       placeholder="e.g. 1234567890">
                                @error('account_number')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Summary -->
        <div class="col-lg-4">
            <!-- Employee Photo -->
            @if($employee->photo)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Photo</h3>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $employee->photo) }}" 
                         alt="{{ $employee->full_name }}" 
                         class="img-fluid current-employee-photo mb-2">
                    <p class="text-muted">Upload a new photo to replace the current one</p>
                </div>
            </div>
            @endif

            <!-- Employee Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employee Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Employee ID:</span>
                            <span class="font-weight-bold">{{ $employee->employee_id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Full Name:</span>
                            <span class="font-weight-bold">{{ $employee->full_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Position:</span>
                            <span class="font-weight-bold">{{ $employee->job_title }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $employee->is_active ? 'success' : 'secondary' }}">
                                {{ $employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        @if($employee->salary)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Salary:</span>
                            <span class="font-weight-bold">KSH {{ number_format($employee->salary, 2) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Employment Details -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Employment Details</h3>
                </div>
                <div class="card-body">
                    <div class="employment-info">
                        @if($employee->date_of_joining)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Hire Date:</span>
                            <span class="font-weight-bold">{{ $employee->date_of_joining->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Years of Service:</span>
                            <span class="font-weight-bold">{{ $employee->date_of_joining->diffInYears(now()) }} years</span>
                        </div>
                        @endif
                        @if($employee->email)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Email:</span>
                            <span class="font-weight-bold">{{ $employee->email }}</span>
                        </div>
                        @endif
                        @if($employee->phone)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Phone:</span>
                            <span class="font-weight-bold">{{ $employee->phone }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Statistics</h3>
                </div>
                <div class="card-body">
                    <div class="stats-info">
                        @if($employee->attendances)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Attendance Records:</span>
                            <span class="font-weight-bold">{{ $employee->attendances->count() }}</span>
                        </div>
                        @endif
                        @if($employee->tasks)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tasks Assigned:</span>
                            <span class="font-weight-bold">{{ $employee->tasks->count() }}</span>
                        </div>
                        @endif
                        @if($employee->trainings)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Training Records:</span>
                            <span class="font-weight-bold">{{ $employee->trainings->count() }}</span>
                        </div>
                        @endif
                        @if($employee->payrolls)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Payroll Records:</span>
                            <span class="font-weight-bold">{{ $employee->payrolls->count() }}</span>
                        </div>
                        @endif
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
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <div>
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-info mr-2">
                                <i class="fas fa-eye mr-2"></i>View Details
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Employee
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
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

.info-summary, .employment-info, .stats-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.current-employee-photo {
    max-width: 200px;
    max-height: 200px;
    border-radius: 10px;
    border: 3px solid #17a2b8;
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

// Photo preview
$('#photo').on('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add photo preview functionality here
            console.log('Photo selected:', file.name);
        };
        reader.readAsDataURL(file);
    }
});
</script>
@stop
