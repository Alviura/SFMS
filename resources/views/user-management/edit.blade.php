@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user-edit mr-2"></i>Edit User</h1>
            <p class="text-muted mb-0">Update user information and settings for <strong>{{ $user->name }}</strong></p>
        </div>
        <div>
            <a href="{{ route('user-management.show', $user) }}" class="btn btn-info">
                <i class="fas fa-eye mr-2"></i>View User
            </a>
            <a href="{{ route('user-management.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- User Edit Form -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle mr-1"></i>
                        User Information
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-{{ $user->getRoleColor() }}">
                            {{ $user->getRoleDisplayName() }}
                        </span>
                    </div>
                </div>
                <form method="POST" action="{{ route('user-management.update', $user) }}" id="editUserForm">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $user->phone) }}" 
                                           placeholder="+254 712 345 678">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">User Role <span class="text-danger">*</span></label>
                                    <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required {{ $user->isMainAdmin() ? 'disabled' : '' }}>
                                        <option value="">Select Role</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="farm_manager" {{ old('role', $user->role) == 'farm_manager' ? 'selected' : '' }}>Farm Manager</option>
                                        <option value="veterinarian" {{ old('role', $user->role) == 'veterinarian' ? 'selected' : '' }}>Veterinarian</option>
                                        <option value="milker" {{ old('role', $user->role) == 'milker' ? 'selected' : '' }}>Milker</option>
                                        <option value="accountant" {{ old('role', $user->role) == 'accountant' ? 'selected' : '' }}>Accountant</option>
                                    </select>
                                    @if($user->isMainAdmin())
                                        <small class="form-text text-muted">Main admin role cannot be changed.</small>
                                    @endif
                                    @error('role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3" 
                                      placeholder="Enter user's physical address">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Account Settings -->
                        <hr>
                        <h5><i class="fas fa-cogs mr-2"></i>Account Settings</h5>
                        
                        <div class="row">
                            @if(!$user->isMainAdmin())
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="approval_status">Approval Status</label>
                                    <select class="form-control" id="approval_status" name="approval_status">
                                        <option value="pending" {{ old('approval_status', $user->approval_status) == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                        <option value="approved" {{ old('approval_status', $user->approval_status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ old('approval_status', $user->approval_status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <small class="form-text text-muted">Change user's approval status.</small>
                                </div>
                            </div>
                            @endif
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="is_active">Account Status</label>
                                    <select class="form-control" id="is_active" name="is_active" {{ $user->isMainAdmin() ? 'disabled' : '' }}>
                                        <option value="1" {{ old('is_active', $user->is_active) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('is_active', $user->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @if($user->isMainAdmin())
                                        <small class="form-text text-muted">Main admin must remain active.</small>
                                    @else
                                        <small class="form-text text-muted">Set account active status.</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($user->approval_status == 'rejected' || old('approval_status') == 'rejected')
                        <div class="form-group" id="rejection_reason_group">
                            <label for="rejection_reason">Rejection Reason</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" 
                                      placeholder="Provide reason if rejecting user">{{ old('rejection_reason', $user->rejection_reason) }}</textarea>
                            <small class="form-text text-muted">Required when status is set to rejected.</small>
                        </div>
                        @endif

                        <!-- Password Change Section -->
                        <hr>
                        <h5><i class="fas fa-key mr-2"></i>Change Password <small class="text-muted">(Optional)</small></h5>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            Leave password fields empty if you don't want to change the current password.
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" minlength="8">
                                    <small class="form-text text-muted">Password must be at least 8 characters long.</small>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">Confirm New Password</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" minlength="8">
                                    <small class="form-text text-muted">Re-enter the new password to confirm.</small>
                                </div>
                            </div>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="send_notification_email" name="send_notification_email" value="1">
                            <label class="custom-control-label" for="send_notification_email">
                                Send notification email to user about changes
                            </label>
                            <small class="form-text text-muted">User will be notified about the account updates.</small>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save mr-2"></i>Update User
                        </button>
                        <button type="button" class="btn btn-secondary ml-2" onclick="resetForm()">
                            <i class="fas fa-undo mr-2"></i>Reset Changes
                        </button>
                        <a href="{{ route('user-management.show', $user) }}" class="btn btn-default ml-2">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Current User Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-{{ $user->getRoleColor() }} rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; font-size: 2rem;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <h5 class="mt-2">{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>
                    
                    <div class="user-details">
                        <div class="detail-item mb-2">
                            <strong>Role:</strong>
                            <span class="badge badge-{{ $user->getRoleColor() }} ml-2">{{ $user->getRoleDisplayName() }}</span>
                        </div>
                        <div class="detail-item mb-2">
                            <strong>Status:</strong>
                            <span class="badge badge-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }} ml-2">
                                {{ ucfirst($user->approval_status) }}
                            </span>
                        </div>
                        <div class="detail-item mb-2">
                            <strong>Active:</strong>
                            <span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }} ml-2">
                                {{ $user->is_active ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div class="detail-item mb-2">
                            <strong>Joined:</strong>
                            <span class="ml-2">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        @if($user->approved_at)
                        <div class="detail-item mb-2">
                            <strong>{{ ucfirst($user->approval_status) }}:</strong>
                            <span class="ml-2">{{ $user->approved_at->format('M d, Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Role Information Card -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Role Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="role-info">
                        <p class="text-muted">Role details will update when you change the role selection.</p>
                    </div>
                </div>
            </div>

            <!-- Change History -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Account History
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-info">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-user-plus bg-success"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">Account Created</h3>
                                <div class="timeline-body">
                                    User account was created in the system.
                                </div>
                            </div>
                        </div>
                        
                        @if($user->approved_at)
                        <div>
                            <i class="fas fa-{{ $user->approval_status === 'approved' ? 'check' : 'times' }} bg-{{ $user->approval_status === 'approved' ? 'success' : 'danger' }}"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">Account {{ ucfirst($user->approval_status) }}</h3>
                                <div class="timeline-body">
                                    Account was {{ $user->approval_status }} on {{ $user->approved_at->format('M d, Y \a\t g:i A') }}
                                    @if($user->approvedBy)
                                        by {{ $user->approvedBy->name }}.
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
// Role information data (same as create form)
const roleInfo = {
    admin: {
        title: 'Administrator',
        description: 'Full system access with all privileges',
        permissions: ['User Management', 'System Settings', 'All Modules', 'Reports Access']
    },
    farm_manager: {
        title: 'Farm Manager',
        description: 'Oversees daily farm operations and staff',
        permissions: ['Livestock Management', 'Employee Management', 'Production Reports', 'Inventory Control']
    },
    veterinarian: {
        title: 'Veterinarian',
        description: 'Manages animal health and medical records',
        permissions: ['Health Records', 'Vaccinations', 'Medical Reports', 'Treatment Plans']
    },
    milker: {
        title: 'Milker',
        description: 'Handles milk production and quality control',
        permissions: ['Milk Records', 'Production Reports', 'Quality Testing', 'Equipment Monitoring']
    },
    accountant: {
        title: 'Accountant',
        description: 'Manages financial records and accounting',
        permissions: ['Financial Reports', 'Budget Management', 'Expense Tracking', 'Payroll Processing']
    }
};

// Initialize role info on page load
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    if (roleSelect && roleSelect.value) {
        updateRoleInfo(roleSelect.value);
    }
    
    // Initialize rejection reason visibility
    toggleRejectionReason();
});

// Update role information when role is selected
document.getElementById('role').addEventListener('change', function() {
    updateRoleInfo(this.value);
});

function updateRoleInfo(selectedRole) {
    const infoDiv = document.getElementById('role-info');
    
    if (selectedRole && roleInfo[selectedRole]) {
        const role = roleInfo[selectedRole];
        let permissionsList = role.permissions.map(p => `<li><i class="fas fa-check text-success mr-2"></i>${p}</li>`).join('');
        
        infoDiv.innerHTML = `
            <h6 class="text-primary">${role.title}</h6>
            <p class="text-muted">${role.description}</p>
            <h6>Key Permissions:</h6>
            <ul class="list-unstyled">${permissionsList}</ul>
        `;
    } else {
        infoDiv.innerHTML = '<p class="text-muted">Role details will update when you change the role selection.</p>';
    }
}

// Handle approval status change
document.getElementById('approval_status').addEventListener('change', function() {
    toggleRejectionReason();
});

function toggleRejectionReason() {
    const approvalStatus = document.getElementById('approval_status').value;
    const rejectionGroup = document.getElementById('rejection_reason_group');
    
    if (!rejectionGroup) {
        // Create rejection reason group if it doesn't exist
        if (approvalStatus === 'rejected') {
            const container = document.createElement('div');
            container.id = 'rejection_reason_group';
            container.className = 'form-group';
            container.innerHTML = `
                <label for="rejection_reason">Rejection Reason <span class="text-danger">*</span></label>
                <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" 
                          placeholder="Provide reason for rejecting user" required></textarea>
                <small class="form-text text-muted">Required when status is set to rejected.</small>
            `;
            
            // Insert after approval status
            const approvalGroup = document.getElementById('approval_status').closest('.col-md-6').parentNode;
            approvalGroup.parentNode.insertBefore(container, approvalGroup.nextSibling);
        }
    } else {
        // Show/hide existing rejection reason group
        if (approvalStatus === 'rejected') {
            rejectionGroup.style.display = 'block';
            document.getElementById('rejection_reason').required = true;
        } else {
            rejectionGroup.style.display = 'none';
            document.getElementById('rejection_reason').required = false;
        }
    }
}

// Password confirmation validation
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmation = this.value;
    
    if (password && password !== confirmation) {
        this.setCustomValidity('Passwords do not match');
        this.classList.add('is-invalid');
    } else {
        this.setCustomValidity('');
        this.classList.remove('is-invalid');
    }
});

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset all changes? Any unsaved changes will be lost.')) {
        // Reset to original values
        location.reload();
    }
}

// Form validation before submission
document.getElementById('editUserForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    
    if (password && password !== confirmation) {
        e.preventDefault();
        alert('Passwords do not match. Please check your password entries.');
        document.getElementById('password_confirmation').focus();
        return false;
    }
    
    const approvalStatus = document.getElementById('approval_status').value;
    const rejectionReason = document.getElementById('rejection_reason');
    
    if (approvalStatus === 'rejected' && rejectionReason && !rejectionReason.value.trim()) {
        e.preventDefault();
        alert('Rejection reason is required when status is set to rejected.');
        rejectionReason.focus();
        return false;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating User...';
    submitBtn.disabled = true;
});
</script>
@stop
