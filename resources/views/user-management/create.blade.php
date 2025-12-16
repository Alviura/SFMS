@extends('layouts.dashboard')

@section('title', 'Add User')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user-plus mr-2"></i>Add User</h1>
            <p class="text-muted mb-0">Create new system user account with role-based permissions and access control</p>
        </div>
        <div>
            <a href="{{ route('user-management.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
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
                    <span class="info-box-text">Total Users</span>
                    <span class="info-box-number">{{ $totalUsers ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-user-check"></i> Active accounts
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-user-shield"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Admins</span>
                    <span class="info-box-number">{{ $totalAdmins ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-crown"></i> System admins
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-user-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pendingUsers ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Awaiting approval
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
                    <span class="info-box-text">Join Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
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
            <!-- User Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus mr-1"></i>
                        User Account Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('user-management.store') }}" method="POST" id="userForm">
                        @csrf
                        
                        <!-- Personal Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-user mr-2"></i>Personal Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-user mr-1"></i>Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope mr-1"></i>Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="user@kingsmart.com" required>
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Account Security -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-lock mr-2"></i>Account Security</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password"><i class="fas fa-key mr-1"></i>Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter secure password" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password')">
                                                <i class="fas fa-eye" id="password-toggle"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Password must be at least 8 characters with uppercase, lowercase, number, and special character</small>
                                    @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation"><i class="fas fa-key mr-1"></i>Confirm Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm password" required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation')">
                                                <i class="fas fa-eye" id="password_confirmation-toggle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Role and Permissions -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-user-shield mr-2"></i>Role and Permissions</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role"><i class="fas fa-users-cog mr-1"></i>User Role <span class="text-danger">*</span></label>
                                    <select name="role" id="role" class="form-control select2 @error('role') is-invalid @enderror" required>
                                        <option value="">Select User Role</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="farm_manager" {{ old('role') == 'farm_manager' ? 'selected' : '' }}>Farm Manager</option>
                                        <option value="veterinarian" {{ old('role') == 'veterinarian' ? 'selected' : '' }}>Veterinarian</option>
                                        <option value="milker" {{ old('role') == 'milker' ? 'selected' : '' }}>Milker</option>
                                        <option value="accountant" {{ old('role') == 'accountant' ? 'selected' : '' }}>Accountant</option>
                                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>General User</option>
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-crown mr-1"></i>Admin Privileges</label>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_main_admin" name="is_main_admin" value="1" {{ old('is_main_admin') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_main_admin">Main Administrator</label>
                                    </div>
                                    <small class="text-muted">Main administrators can approve other admin users</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div id="role-description" class="alert alert-info" style="display: none;">
                                    <h6><i class="fas fa-info-circle mr-2"></i>Role Permissions</h6>
                                    <div id="role-permissions"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Settings -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-cogs mr-2"></i>Account Settings</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="approval_status"><i class="fas fa-check-circle mr-1"></i>Approval Status <span class="text-danger">*</span></label>
                                    <select name="approval_status" id="approval_status" class="form-control @error('approval_status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('approval_status', 'pending') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                        <option value="approved" {{ old('approval_status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ old('approval_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    @error('approval_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="is_active"><i class="fas fa-toggle-on mr-1"></i>Account Status <span class="text-danger">*</span></label>
                                    <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('is_active')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><i class="fas fa-envelope-open-text mr-1"></i>Email Notifications</label>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="send_welcome_email" name="send_welcome_email" value="1" {{ old('send_welcome_email', '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="send_welcome_email">Send welcome email</label>
                                    </div>
                                    <small class="text-muted">User will receive login credentials via email</small>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-info-circle mr-2"></i>Additional Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone mr-1"></i>Phone Number</label>
                                    <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+254 712 345 678">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="department"><i class="fas fa-building mr-1"></i>Department</label>
                                    <select name="department" id="department" class="form-control select2 @error('department') is-invalid @enderror">
                                        <option value="">Select Department</option>
                                        <option value="Administration" {{ old('department') == 'Administration' ? 'selected' : '' }}>Administration</option>
                                        <option value="Farm Operations" {{ old('department') == 'Farm Operations' ? 'selected' : '' }}>Farm Operations</option>
                                        <option value="Dairy Management" {{ old('department') == 'Dairy Management' ? 'selected' : '' }}>Dairy Management</option>
                                        <option value="Veterinary Services" {{ old('department') == 'Veterinary Services' ? 'selected' : '' }}>Veterinary Services</option>
                                        <option value="Feed Management" {{ old('department') == 'Feed Management' ? 'selected' : '' }}>Feed Management</option>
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
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes about the user account">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Create User Account
                                        </button>
                                        <a href="{{ route('user-management.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Security Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Security Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="security-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-key text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Strong Passwords</div>
                                <small class="text-muted">Use complex passwords with mixed characters</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-user-shield text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Role-Based Access</div>
                                <small class="text-muted">Assign appropriate roles and permissions</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Account Monitoring</div>
                                <small class="text-muted">Monitor user activity and access logs</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-sync-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Regular Reviews</div>
                                <small class="text-muted">Review and update user permissions regularly</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- User Management Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        User Management Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="management-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-user-plus mr-2"></i>Best Practices</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify user identity before account creation</li>
                                <li>Set appropriate approval workflows</li>
                                <li>Implement least privilege principle</li>
                                <li>Document user access decisions</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Validate user credentials and permissions</li>
                                <li>Follow data protection regulations</li>
                                <li>Maintain audit trails for all changes</li>
                                <li>Regular security assessments</li>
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
.security-guidelines, .management-tips {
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

.custom-control-label::before {
    border-radius: 0.25rem;
}

.password-strength {
    height: 5px;
    margin-top: 5px;
    background-color: #e9ecef;
    border-radius: 3px;
    overflow: hidden;
}

.password-strength-bar {
    height: 100%;
    background-color: #dc3545;
    width: 0%;
    transition: all 0.3s ease;
}

.password-strength-bar.weak { background-color: #dc3545; }
.password-strength-bar.fair { background-color: #ffc107; }
.password-strength-bar.good { background-color: #17a2b8; }
.password-strength-bar.strong { background-color: #28a745; }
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
    
    // Role descriptions
    const roleDescriptions = {
        'admin': {
            title: 'Administrator',
            permissions: [
                'Full system access and configuration',
                'User management and approval rights',
                'System settings and security controls',
                'All module access and data management'
            ]
        },
        'farm_manager': {
            title: 'Farm Manager',
            permissions: [
                'Farm operations oversight',
                'Employee management and scheduling',
                'Production planning and monitoring',
                'Inventory and resource management'
            ]
        },
        'veterinarian': {
            title: 'Veterinarian',
            permissions: [
                'Animal health records management',
                'Treatment and medication tracking',
                'Vaccination scheduling',
                'Health reports and analysis'
            ]
        },
        'milker': {
            title: 'Milker',
            permissions: [
                'Milk production recording',
                'Equipment maintenance logs',
                'Daily production reports',
                'Quality control checks'
            ]
        },
        'accountant': {
            title: 'Accountant',
            permissions: [
                'Financial records management',
                'Expense and income tracking',
                'Payroll processing',
                'Financial reporting and analysis'
            ]
        },
        'user': {
            title: 'General User',
            permissions: [
                'Basic system navigation',
                'Personal data management',
                'Report viewing',
                'Limited module access'
            ]
        }
    };
    
    // Show role permissions
    $('#role').on('change', function() {
        const role = $(this).val();
        const $description = $('#role-description');
        const $permissions = $('#role-permissions');
        
        if (role && roleDescriptions[role]) {
            const roleInfo = roleDescriptions[role];
            let permissionsHtml = '<ul class="mb-0 pl-3">';
            roleInfo.permissions.forEach(function(permission) {
                permissionsHtml += `<li>${permission}</li>`;
            });
            permissionsHtml += '</ul>';
            
            $permissions.html(permissionsHtml);
            $description.show();
        } else {
            $description.hide();
        }
        
        // Handle main admin checkbox visibility
        if (role === 'admin') {
            $('#is_main_admin').closest('.form-group').show();
        } else {
            $('#is_main_admin').prop('checked', false).closest('.form-group').hide();
        }
    });
    
    // Password strength checker
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = checkPasswordStrength(password);
        updatePasswordStrengthIndicator(strength);
    });
    
    // Password confirmation validation
    $('#password_confirmation').on('input', function() {
        const password = $('#password').val();
        const confirmation = $(this).val();
        const $group = $(this).closest('.form-group');
        
        $group.find('.password-match-alert').remove();
        
        if (confirmation && password !== confirmation) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 password-match-alert"><i class="fas fa-exclamation-triangle"></i> Passwords do not match</div>');
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    // Email validation
    $('#email').on('blur', function() {
        const email = $(this).val();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const $group = $(this).closest('.form-group');
        
        $group.find('.email-alert').remove();
        
        if (email && !emailPattern.test(email)) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 email-alert"><i class="fas fa-exclamation-triangle"></i> Please enter a valid email address</div>');
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    // Phone validation (Kenyan format)
    $('#phone').on('input', function() {
        const phone = $(this).val();
        const phonePattern = /^(\+254|0)[17]\d{8}$/;
        const $group = $(this).closest('.form-group');
        
        $group.find('.phone-alert').remove();
        
        if (phone && !phonePattern.test(phone)) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 phone-alert"><i class="fas fa-info-circle"></i> Use format: +254 712 345 678 or 0712 345 678</div>');
        }
    });
    
    // Form validation
    $('#userForm').on('submit', function(e) {
        let isValid = true;
        let errorMessages = [];
        
        // Check required fields
        const requiredFields = ['name', 'email', 'password', 'password_confirmation', 'role'];
        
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
        const email = $('#email').val();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailPattern.test(email)) {
            errorMessages.push('Please enter a valid email address');
            $('#email').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate password match
        const password = $('#password').val();
        const passwordConfirmation = $('#password_confirmation').val();
        if (password !== passwordConfirmation) {
            errorMessages.push('Passwords do not match');
            $('#password_confirmation').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate password strength
        const strength = checkPasswordStrength(password);
        if (strength.score < 3) {
            errorMessages.push('Password is too weak. Please use a stronger password.');
            $('#password').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            let errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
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

// Password strength checker
function checkPasswordStrength(password) {
    let score = 0;
    let feedback = [];
    
    if (password.length >= 8) score++;
    else feedback.push('Use at least 8 characters');
    
    if (password.match(/[a-z]/)) score++;
    else feedback.push('Add lowercase letters');
    
    if (password.match(/[A-Z]/)) score++;
    else feedback.push('Add uppercase letters');
    
    if (password.match(/[0-9]/)) score++;
    else feedback.push('Add numbers');
    
    if (password.match(/[^a-zA-Z0-9]/)) score++;
    else feedback.push('Add special characters');
    
    return {
        score: score,
        feedback: feedback,
        label: score < 2 ? 'Weak' : score < 4 ? 'Fair' : score < 5 ? 'Good' : 'Strong'
    };
}

// Update password strength indicator
function updatePasswordStrengthIndicator(strength) {
    const $passwordGroup = $('#password').closest('.form-group');
    
    // Remove existing strength indicator
    $passwordGroup.find('.password-strength, .strength-feedback').remove();
    
    // Add strength indicator
    const strengthHtml = '<div class="password-strength">' +
        '<div class="password-strength-bar ' + strength.label.toLowerCase() + '" style="width: ' + (strength.score * 20) + '%"></div>' +
        '</div>' +
        '<small class="strength-feedback text-muted">' + strength.label + ' password</small>';
    
    $passwordGroup.find('small').after(strengthHtml);
}

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const toggle = document.getElementById(fieldId + '-toggle');
    
    if (field.type === 'password') {
        field.type = 'text';
        toggle.classList.remove('fa-eye');
        toggle.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        toggle.classList.remove('fa-eye-slash');
        toggle.classList.add('fa-eye');
    }
}
</script>
@stop
