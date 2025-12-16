@extends('layouts.dashboard')

@section('title', 'Add Employee')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user-plus mr-2"></i>Add Employee</h1>
            <p class="text-muted mb-0">Register new employee with comprehensive profile and employment details</p>
        </div>
        <div>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Employees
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
                    <span class="info-box-number">{{ $totalEmployees ?? 25 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-user-check"></i> Active workforce
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-briefcase"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Departments</span>
                    <span class="info-box-number">8</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-building"></i> Active departments
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Salary</span>
                    <span class="info-box-number">KES 35K</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Per month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Join Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Employee Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus mr-1"></i>
                        Employee Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employees.store') }}" method="POST" id="employeeForm">
                        @csrf
                        
                        <!-- Personal Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-user mr-2"></i>Personal Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name"><i class="fas fa-user mr-1"></i>First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" placeholder="Enter first name" required>
                                    @error('first_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name"><i class="fas fa-user mr-1"></i>Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" placeholder="Enter last name" required>
                                    @error('last_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope mr-1"></i>Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="employee@example.com" required>
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone mr-1"></i>Phone Number</label>
                                    <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+254 712 345 678">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="national_id"><i class="fas fa-id-card mr-1"></i>National ID</label>
                                    <input type="text" name="national_id" id="national_id" class="form-control @error('national_id') is-invalid @enderror" value="{{ old('national_id') }}" placeholder="12345678">
                                    @error('national_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="gender"><i class="fas fa-venus-mars mr-1"></i>Gender</label>
                                    <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_of_birth"><i class="fas fa-birthday-cake mr-1"></i>Date of Birth</label>
                                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}">
                                    @error('date_of_birth')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address"><i class="fas fa-map-marker-alt mr-1"></i>Address</label>
                                    <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Physical address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Employment Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-briefcase mr-2"></i>Employment Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="employee_id"><i class="fas fa-id-badge mr-1"></i>Employee ID <span class="text-danger">*</span></label>
                                    <input type="text" name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" value="{{ old('employee_id') }}" placeholder="EMP001" required>
                                    @error('employee_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="department"><i class="fas fa-building mr-1"></i>Department <span class="text-danger">*</span></label>
                                    <select name="department" id="department" class="form-control select2 @error('department') is-invalid @enderror" required>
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="position"><i class="fas fa-user-tie mr-1"></i>Position <span class="text-danger">*</span></label>
                                    <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position') }}" placeholder="Job title" required>
                                    @error('position')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hire_date"><i class="fas fa-calendar-plus mr-1"></i>Hire Date <span class="text-danger">*</span></label>
                                    <input type="date" name="hire_date" id="hire_date" class="form-control @error('hire_date') is-invalid @enderror" value="{{ old('hire_date', date('Y-m-d')) }}" required>
                                    @error('hire_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="employment_type"><i class="fas fa-clock mr-1"></i>Employment Type</label>
                                    <select name="employment_type" id="employment_type" class="form-control @error('employment_type') is-invalid @enderror">
                                        <option value="">Select Type</option>
                                        <option value="full_time" {{ old('employment_type') == 'full_time' ? 'selected' : '' }}>Full-time</option>
                                        <option value="part_time" {{ old('employment_type') == 'part_time' ? 'selected' : '' }}>Part-time</option>
                                        <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                        <option value="casual" {{ old('employment_type') == 'casual' ? 'selected' : '' }}>Casual</option>
                                    </select>
                                    @error('employment_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="salary"><i class="fas fa-money-bill-wave mr-1"></i>Salary (KES/Month)</label>
                                    <input type="number" step="0.01" min="0" name="salary" id="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary') }}" placeholder="30000.00">
                                    @error('salary')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Banking Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-university mr-2"></i>Banking Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_name"><i class="fas fa-university mr-1"></i>Bank Name</label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name') }}" placeholder="Bank name">
                                    @error('bank_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_branch"><i class="fas fa-code-branch mr-1"></i>Bank Branch</label>
                                    <input type="text" name="bank_branch" id="bank_branch" class="form-control @error('bank_branch') is-invalid @enderror" value="{{ old('bank_branch') }}" placeholder="Branch name">
                                    @error('bank_branch')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_number"><i class="fas fa-credit-card mr-1"></i>Account Number</label>
                                    <input type="text" name="account_number" id="account_number" class="form-control @error('account_number') is-invalid @enderror" value="{{ old('account_number') }}" placeholder="Account number">
                                    @error('account_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_name"><i class="fas fa-user-check mr-1"></i>Account Name</label>
                                    <input type="text" name="account_name" id="account_name" class="form-control @error('account_name') is-invalid @enderror" value="{{ old('account_name') }}" placeholder="Account holder name">
                                    @error('account_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-phone-alt mr-2"></i>Emergency Contact</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_name"><i class="fas fa-user mr-1"></i>Contact Name</label>
                                    <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control @error('emergency_contact_name') is-invalid @enderror" value="{{ old('emergency_contact_name') }}" placeholder="Emergency contact person">
                                    @error('emergency_contact_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emergency_contact_phone"><i class="fas fa-phone mr-1"></i>Contact Phone</label>
                                    <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control @error('emergency_contact_phone') is-invalid @enderror" value="{{ old('emergency_contact_phone') }}" placeholder="+254 712 345 678">
                                    @error('emergency_contact_phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes about the employee">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Employee
                                        </button>
                                        <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- HR Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-shield mr-1"></i>
                        HR Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="hr-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-id-card text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Documentation</div>
                                <small class="text-muted">Ensure all required documents are collected</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-handshake text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Onboarding</div>
                                <small class="text-muted">Schedule orientation and training sessions</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Compliance</div>
                                <small class="text-muted">Verify legal work authorization</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">System Access</div>
                                <small class="text-muted">Create user accounts and permissions</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Employment Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Employment Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="employment-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-user-plus mr-2"></i>Best Practices</h6>
                            <ul class="mb-0 pl-3">
                                <li>Conduct thorough background checks</li>
                                <li>Provide clear job descriptions</li>
                                <li>Set realistic performance expectations</li>
                                <li>Establish regular review schedules</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify all personal information</li>
                                <li>Keep employee records confidential</li>
                                <li>Follow labor law requirements</li>
                                <li>Document all employment decisions</li>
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
.hr-guidelines, .employment-tips {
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

h5 {
    color: #495057;
    font-weight: 600;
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
    
    // Auto-generate employee ID suggestion
    $('#department').on('change', function() {
        var department = $(this).val();
        var deptCode = '';
        
        switch(department) {
            case 'Farm Operations': deptCode = 'FO'; break;
            case 'Dairy Management': deptCode = 'DM'; break;
            case 'Veterinary Services': deptCode = 'VT'; break;
            case 'Feed Management': deptCode = 'FM'; break;
            case 'Administration': deptCode = 'AD'; break;
            case 'Finance & Accounting': deptCode = 'FA'; break;
            case 'Human Resources': deptCode = 'HR'; break;
            case 'Maintenance': deptCode = 'MT'; break;
            default: deptCode = 'EMP';
        }
        
        if (deptCode && !$('#employee_id').val()) {
            var timestamp = Date.now().toString().slice(-4);
            $('#employee_id').val(deptCode + timestamp);
        }
    });
    
    // Auto-populate account name from employee name
    $('#first_name, #last_name').on('input', function() {
        var firstName = $('#first_name').val();
        var lastName = $('#last_name').val();
        
        if (firstName && lastName && !$('#account_name').val()) {
            $('#account_name').val(firstName + ' ' + lastName);
        }
    });
    
    // Date validation
    $('#date_of_birth').on('change', function() {
        var birthDate = new Date($(this).val());
        var today = new Date();
        var age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));
        var $group = $(this).closest('.form-group');
        
        $group.find('.age-alert').remove();
        
        if (age < 18) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 age-alert"><i class="fas fa-exclamation-triangle"></i> Employee is under 18 years old</div>');
        } else if (age > 65) {
            $group.append('<div class="alert alert-info alert-sm mt-2 age-alert"><i class="fas fa-info-circle"></i> Employee is above retirement age</div>');
        }
    });
    
    // Email validation
    $('#email').on('blur', function() {
        var email = $(this).val();
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var $group = $(this).closest('.form-group');
        
        $group.find('.email-alert').remove();
        
        if (email && !emailPattern.test(email)) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 email-alert"><i class="fas fa-exclamation-triangle"></i> Please enter a valid email address</div>');
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    // Phone validation (Kenyan format)
    $('#phone, #emergency_contact_phone').on('input', function() {
        var phone = $(this).val();
        var phonePattern = /^(\+254|0)[17]\d{8}$/;
        var $group = $(this).closest('.form-group');
        
        $group.find('.phone-alert').remove();
        
        if (phone && !phonePattern.test(phone)) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 phone-alert"><i class="fas fa-info-circle"></i> Use format: +254 712 345 678 or 0712 345 678</div>');
        }
    });
    
    // National ID validation (Kenyan format)
    $('#national_id').on('input', function() {
        var nationalId = $(this).val();
        var idPattern = /^\d{7,8}$/;
        var $group = $(this).closest('.form-group');
        
        $group.find('.id-alert').remove();
        
        if (nationalId && !idPattern.test(nationalId)) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 id-alert"><i class="fas fa-info-circle"></i> National ID should be 7-8 digits</div>');
        }
    });
    
    // Salary validation
    $('#salary').on('input', function() {
        var salary = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.salary-alert').remove();
        
        if (!isNaN(salary)) {
            if (salary < 10000) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 salary-alert"><i class="fas fa-exclamation-triangle"></i> Salary is below minimum wage</div>');
            } else if (salary > 500000) {
                $group.append('<div class="alert alert-info alert-sm mt-2 salary-alert"><i class="fas fa-info-circle"></i> High salary amount - verify if correct</div>');
            }
        }
    });
    
    // Form validation
    $('#employeeForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['first_name', 'last_name', 'email', 'employee_id', 'department', 'position', 'hire_date'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate email format
        var email = $('#email').val();
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailPattern.test(email)) {
            errorMessages.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate employee ID uniqueness (basic check for format)
        var employeeId = $('#employee_id').val();
        if (employeeId && employeeId.length < 3) {
            errorMessages.push('Employee ID should be at least 3 characters');
            $('#employee_id').addClass('is-invalid');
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
