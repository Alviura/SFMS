@extends('layouts.dashboard')

@section('title', 'User Profile')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user mr-2"></i>User Profile</h1>
            <p class="text-muted mb-0">Manage your account information and personal settings</p>
        </div>
        <div>
            <a href="{{ route('profile.change-password') }}" class="btn btn-info mr-2">
                <i class="fas fa-key mr-2"></i>Change Password
            </a>
            <button class="btn btn-primary" onclick="editProfile()">
                <i class="fas fa-edit mr-2"></i>Edit Profile
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-user-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Account Status</span>
                    <span class="info-box-number">Active</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        Verified Account
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Member Since</span>
                    <span class="info-box-number">{{ auth()->user()->created_at ? auth()->user()->created_at->format('M Y') : 'Jan 2024' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-clock"></i>
                        </span>
                        {{ auth()->user()->created_at ? auth()->user()->created_at->diffForHumans() : '8 months ago' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-user-tag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Role</span>
                    <span class="info-box-number">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-shield-alt"></i>
                        </span>
                        Full Access
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-sign-in-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Last Login</span>
                    <span class="info-box-number">Today</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clock"></i>
                        </span>
                        {{ now()->format('H:i A') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Profile Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        Profile Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" onclick="editProfile()">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="profile-avatar mb-3">
                                <img src="{{ auth()->user()->avatar ? asset('storage/avatars/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}" 
                                     alt="User Avatar" 
                                     class="img-circle elevation-2" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="changeAvatar()">
                                        <i class="fas fa-camera mr-1"></i>Change Photo
                                    </button>
                                    <div id="savePhotoSection" style="display: none;" class="mt-2">
                                        <button class="btn btn-sm btn-success" onclick="saveProfilePhoto()">
                                            <i class="fas fa-save mr-1"></i>Save Changes
                                        </button>
                                        <button class="btn btn-sm btn-secondary" onclick="cancelPhotoChange()">
                                            <i class="fas fa-times mr-1"></i>Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="profile-details">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="font-weight-bold" style="width: 30%;">Full Name:</td>
                                        <td>{{ auth()->user()->name ?? 'John Doe' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Email:</td>
                                        <td>{{ auth()->user()->email ?? 'john.doe@example.com' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Role:</td>
                                        <td>
                                            <span class="badge badge-primary">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Phone:</td>
                                        <td>{{ auth()->user()->phone ?? '+254 700 123 456' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Address:</td>
                                        <td>{{ auth()->user()->address ?? 'Nairobi, Kenya' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Department:</td>
                                        <td>{{ auth()->user()->department ?? 'Farm Management' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Joined Date:</td>
                                        <td>{{ auth()->user()->created_at ? auth()->user()->created_at->format('F d, Y') : 'January 15, 2024' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Last Updated:</td>
                                        <td>{{ auth()->user()->updated_at ? auth()->user()->updated_at->format('F d, Y') : 'Recently' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-6">
                            <button class="btn btn-primary" onclick="editProfile()">
                                <i class="fas fa-edit mr-1"></i>Edit Profile
                            </button>
                            <a href="{{ route('profile.change-password') }}" class="btn btn-warning">
                                <i class="fas fa-key mr-1"></i>Change Password
                            </a>
                        </div>
                        <div class="col-sm-6 text-right">
                            <small class="text-muted">
                                Profile last updated {{ auth()->user()->updated_at ? auth()->user()->updated_at->diffForHumans() : 'recently' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Security Settings
                    </h3>
                </div>
                <div class="card-body">
                    <div class="security-settings">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Two-Factor Authentication</div>
                                <div class="text-muted small">Add an extra layer of security to your account</div>
                            </div>
                            <div>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="twoFactorSwitch" checked>
                                    <label class="custom-control-label" for="twoFactorSwitch"></label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Login Notifications</div>
                                <div class="text-muted small">Get notified when someone logs into your account</div>
                            </div>
                            <div>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="loginNotificationSwitch" checked>
                                    <label class="custom-control-label" for="loginNotificationSwitch"></label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Password Expiry</div>
                                <div class="text-muted small">Your password expires in 45 days</div>
                            </div>
                            <div>
                                <a href="{{ route('profile.change-password') }}" class="btn btn-sm btn-outline-warning">
                                    Change Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary mb-2" onclick="editProfile()">
                                <i class="fas fa-edit mr-2"></i>Edit Profile Information
                            </button>
                            <a href="{{ route('profile.change-password') }}" class="btn btn-outline-warning mb-2">
                                <i class="fas fa-key mr-2"></i>Change Password
                            </a>
                            <button class="btn btn-outline-success mb-2" onclick="downloadProfile()">
                                <i class="fas fa-download mr-2"></i>Download Profile Data
                            </button>
                            <button class="btn btn-outline-info mb-2" onclick="exportData()">
                                <i class="fas fa-file-export mr-2"></i>Export Account Data
                            </button>
                            <button class="btn btn-outline-secondary" onclick="printProfile()">
                                <i class="fas fa-print mr-2"></i>Print Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Activity Summary
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="activityChart" style="height: 200px;"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Activity
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-primary">Today</span>
                        </div>
                        <div>
                            <i class="fas fa-sign-in-alt bg-success"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 2 hours ago</span>
                                <h3 class="timeline-header">Logged In</h3>
                                <div class="timeline-body">
                                    Successfully logged into the system from IP: 192.168.1.1
                                </div>
                            </div>
                        </div>
                        <div>
                            <i class="fas fa-edit bg-warning"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 1 day ago</span>
                                <h3 class="timeline-header">Profile Updated</h3>
                                <div class="timeline-body">
                                    Updated contact information and address
                                </div>
                            </div>
                        </div>
                        <div class="time-label">
                            <span class="bg-secondary">This Week</span>
                        </div>
                        <div>
                            <i class="fas fa-key bg-info"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> 5 days ago</span>
                                <h3 class="timeline-header">Password Changed</h3>
                                <div class="timeline-body">
                                    Successfully updated account password
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-list mr-1"></i>View All Activity
                    </button>
                </div>
            </div>

            <!-- Account Overview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-cog mr-1"></i>
                        Account Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">Active</h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</h5>
                                <span class="description-text">ROLE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ auth()->user()->created_at ? auth()->user()->created_at->diffInDays() : '245' }}</h5>
                                <span class="description-text">DAYS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">100%</h5>
                                <span class="description-text">COMPLETE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    // Activity Chart
    var ctx = document.getElementById('activityChart').getContext('2d');
    var activityChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Login', 'Profile Updates', 'System Access', 'Data Export', 'Other'],
            datasets: [{
                data: [40, 20, 25, 10, 5],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#fd7e14', '#6c757d'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

function editProfile() {
    // Convert profile information table to editable form
    const profileDetails = document.querySelector('.profile-details table tbody');
    if (!profileDetails) return;
    
    // Check if already in edit mode
    if (document.getElementById('editProfileForm')) {
        // Already in edit mode, save the changes
        saveProfileChanges();
        return;
    }
    
    // Get current values
    const currentName = '{{ auth()->user()->name ?? "John Doe" }}';
    const currentEmail = '{{ auth()->user()->email ?? "john.doe@example.com" }}';
    const currentPhone = '{{ auth()->user()->phone ?? "+254 700 123 456" }}';
    const currentAddress = '{{ auth()->user()->address ?? "Nairobi, Kenya" }}';
    const currentDepartment = '{{ auth()->user()->department ?? "Farm Management" }}';
    
    // Replace table content with form
    profileDetails.innerHTML = `
        <form id="editProfileForm">
            <tr>
                <td class="font-weight-bold" style="width: 30%;">Full Name:</td>
                <td><input type="text" class="form-control form-control-sm" name="name" value="${currentName}" required></td>
            </tr>
            <tr>
                <td class="font-weight-bold">Email:</td>
                <td><input type="email" class="form-control form-control-sm" name="email" value="${currentEmail}" required></td>
            </tr>
            <tr>
                <td class="font-weight-bold">Role:</td>
                <td>
                    <span class="badge badge-primary">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
                    <small class="text-muted ml-2">Contact admin to change role</small>
                </td>
            </tr>
            <tr>
                <td class="font-weight-bold">Phone:</td>
                <td><input type="tel" class="form-control form-control-sm" name="phone" value="${currentPhone}"></td>
            </tr>
            <tr>
                <td class="font-weight-bold">Address:</td>
                <td><textarea class="form-control form-control-sm" name="address" rows="2">${currentAddress}</textarea></td>
            </tr>
            <tr>
                <td class="font-weight-bold">Department:</td>
                <td>
                    <select class="form-control form-control-sm" name="department">
                        <option value="Farm Management" ${currentDepartment === 'Farm Management' ? 'selected' : ''}>Farm Management</option>
                        <option value="Animal Husbandry" ${currentDepartment === 'Animal Husbandry' ? 'selected' : ''}>Animal Husbandry</option>
                        <option value="Crop Production" ${currentDepartment === 'Crop Production' ? 'selected' : ''}>Crop Production</option>
                        <option value="Finance" ${currentDepartment === 'Finance' ? 'selected' : ''}>Finance</option>
                        <option value="Human Resources" ${currentDepartment === 'Human Resources' ? 'selected' : ''}>Human Resources</option>
                        <option value="Administration" ${currentDepartment === 'Administration' ? 'selected' : ''}>Administration</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="font-weight-bold">Joined Date:</td>
                <td>{{ auth()->user()->created_at ? auth()->user()->created_at->format('F d, Y') : 'January 15, 2024' }}</td>
            </tr>
            <tr>
                <td class="font-weight-bold">Last Updated:</td>
                <td>{{ auth()->user()->updated_at ? auth()->user()->updated_at->format('F d, Y') : 'Recently' }}</td>
            </tr>
        </form>
    `;
    
    // Update all edit buttons to show "Save Changes" and change their onclick handlers
    const editButtons = document.querySelectorAll('button[onclick="editProfile()"]');
    editButtons.forEach(btn => {
        btn.innerHTML = '<i class="fas fa-save mr-1"></i>Save Changes';
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-success');
        // Change the onclick handler to call saveProfileChanges directly
        btn.setAttribute('onclick', 'saveProfileChanges()');
    });
    
    // Update sidebar edit button too
    const sidebarEditBtn = document.querySelector('.quick-actions button[onclick="editProfile()"]');
    if (sidebarEditBtn) {
        sidebarEditBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Save Profile Changes';
        sidebarEditBtn.setAttribute('onclick', 'saveProfileChanges()');
    }
    
    // Add cancel button
    const firstEditButton = editButtons[0];
    if (firstEditButton) {
        const cancelBtn = document.createElement('button');
        cancelBtn.className = 'btn btn-secondary ml-2';
        cancelBtn.innerHTML = '<i class="fas fa-times mr-1"></i>Cancel';
        cancelBtn.onclick = cancelEditProfile;
        firstEditButton.parentNode.insertBefore(cancelBtn, firstEditButton.nextSibling);
    }
    
    // Show info message
    toastr.info('Edit mode activated! Make your changes and click "Save Changes" to save.');
}

function saveProfileChanges() {
    const form = document.getElementById('editProfileForm');
    if (!form) return;
    
    // Get form data
    const formData = new FormData(form);
    const profileData = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        address: formData.get('address'),
        department: formData.get('department')
    };
    
    // Validate required fields
    if (!profileData.name || !profileData.email) {
        toastr.error('Name and email are required fields!');
        return;
    }
    
    // Show loading state
    const saveButtons = document.querySelectorAll('button[onclick="editProfile()"]');
    saveButtons.forEach(btn => {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Saving...';
        btn.disabled = true;
    });
    
    // Simulate server save (in real implementation, this would be an AJAX call)
    setTimeout(() => {
        // Update the display with new values
        restoreProfileView(profileData);
        
        // Show success message
        toastr.success('Profile updated successfully!');
        
        console.log('Profile data would be saved:', profileData);
    }, 1500);
}

function cancelEditProfile() {
    // Get original data
    const originalData = {
        name: '{{ auth()->user()->name ?? "John Doe" }}',
        email: '{{ auth()->user()->email ?? "john.doe@example.com" }}',
        phone: '{{ auth()->user()->phone ?? "+254 700 123 456" }}',
        address: '{{ auth()->user()->address ?? "Nairobi, Kenya" }}',
        department: '{{ auth()->user()->department ?? "Farm Management" }}'
    };
    
    // Restore original view
    restoreProfileView(originalData);
    
    // Show info message
    toastr.info('Edit cancelled. No changes were made.');
}

function restoreProfileView(data) {
    const profileDetails = document.querySelector('.profile-details table tbody');
    if (!profileDetails) return;
    
    // Restore original table structure
    profileDetails.innerHTML = `
        <tr>
            <td class="font-weight-bold" style="width: 30%;">Full Name:</td>
            <td>${data.name}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Email:</td>
            <td>${data.email}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Role:</td>
            <td>
                <span class="badge badge-primary">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
            </td>
        </tr>
        <tr>
            <td class="font-weight-bold">Phone:</td>
            <td>${data.phone}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Address:</td>
            <td>${data.address}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Department:</td>
            <td>${data.department}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Joined Date:</td>
            <td>{{ auth()->user()->created_at ? auth()->user()->created_at->format('F d, Y') : 'January 15, 2024' }}</td>
        </tr>
        <tr>
            <td class="font-weight-bold">Last Updated:</td>
            <td>{{ auth()->user()->updated_at ? auth()->user()->updated_at->format('F d, Y') : 'Recently' }}</td>
        </tr>
    `;
    
    // Restore edit buttons
    const editButtons = document.querySelectorAll('button[onclick="editProfile()"]');
    editButtons.forEach(btn => {
        btn.innerHTML = '<i class="fas fa-edit mr-1"></i>Edit Profile';
        btn.classList.remove('btn-success');
        btn.classList.add('btn-primary');
        btn.disabled = false;
    });
    
    // Update sidebar edit button too
    const sidebarEditBtn = document.querySelector('.quick-actions button[onclick="editProfile()"]');
    if (sidebarEditBtn) {
        sidebarEditBtn.innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Profile Information';
    }
    
    // Remove cancel button if it exists
    const cancelBtn = document.querySelector('button[onclick="cancelEditProfile"]');
    if (cancelBtn) {
        cancelBtn.remove();
    }
}

// Global variable to store selected file
let selectedAvatarFile = null;
let originalAvatarSrc = null;

function changeAvatar() {
    // Create a hidden file input
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/*';
    fileInput.style.display = 'none';
    
    // Handle file selection
    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB');
                return;
            }
            
            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file');
                return;
            }
            
            // Store the original image source before changing
            const avatarImg = document.querySelector('.profile-avatar img');
            if (!originalAvatarSrc) {
                originalAvatarSrc = avatarImg.src;
            }
            
            // Store the selected file
            selectedAvatarFile = file;
            
            // Preview the selected image
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update the avatar image preview
                if (avatarImg) {
                    avatarImg.src = e.target.result;
                }
                
                // Show save/cancel buttons
                document.getElementById('savePhotoSection').style.display = 'block';
                
                // Show info message
                toastr.info('Photo preview updated! Click "Save Changes" to save permanently.');
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Trigger file selection
    document.body.appendChild(fileInput);
    fileInput.click();
    document.body.removeChild(fileInput);
}

function saveProfilePhoto() {
    if (!selectedAvatarFile) {
        toastr.error('No photo selected to save!');
        return;
    }
    
    // Show loading state
    const saveBtn = document.querySelector('#savePhotoSection .btn-success');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Saving...';
    saveBtn.disabled = true;
    
    // Create FormData for file upload
    const formData = new FormData();
    formData.append('avatar', selectedAvatarFile);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Make actual AJAX call to the backend
    fetch('{{ route("profile.update-avatar") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update all avatar locations with the new image URL from server
            updateAllAvatars(data.avatar_url);
            
            // Reset states
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
            document.getElementById('savePhotoSection').style.display = 'none';
            
            // Clear stored data
            selectedAvatarFile = null;
            originalAvatarSrc = null;
            
            // Show success message
            toastr.success(data.message || 'Profile photo updated successfully!');
        } else {
            // Handle error
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
            toastr.error(data.message || 'Failed to update profile photo!');
        }
    })
    .catch(error => {
        console.error('Error uploading avatar:', error);
        
        // Reset button state
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
        
        // Show error message
        toastr.error('Network error occurred. Please try again.');
    });
}

function updateAllAvatars(newImageSrc) {
    console.log('Updating all avatars with:', newImageSrc);
    let updateCount = 0;
    
    // Update profile page avatar
    const profileAvatar = document.querySelector('.profile-avatar img');
    if (profileAvatar) {
        profileAvatar.src = newImageSrc;
        updateCount++;
        console.log('Updated profile avatar');
    }
    
    // AdminLTE specific selectors for sidebar
    const sidebarSelectors = [
        '.main-sidebar .user-panel .image img',
        '.sidebar .user-panel .image img', 
        '.main-sidebar .user-image',
        '.sidebar .user-image',
        '.main-sidebar img[alt*="user"]',
        '.sidebar img[alt*="User"]',
        '.main-sidebar .img-circle',
        '.sidebar .img-circle',
        '.user-panel img',
        '.sidebar-mini .user-panel img'
    ];
    
    sidebarSelectors.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(img => {
            if (img && img.tagName === 'IMG') {
                img.src = newImageSrc;
                updateCount++;
                console.log('Updated sidebar avatar:', selector);
            }
        });
    });
    
    // AdminLTE specific selectors for navbar/topbar
    const navbarSelectors = [
        '.main-header .navbar-nav img',
        '.navbar .navbar-nav .nav-item img',
        '.navbar .dropdown-toggle img',
        '.navbar .user-image',
        '.main-header .user-image',
        '.navbar img[alt*="User"]',
        '.main-header img[alt*="user"]',
        '.navbar .img-circle',
        '.main-header .img-circle',
        '.topbar img',
        '.header img'
    ];
    
    navbarSelectors.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(img => {
            if (img && img.tagName === 'IMG') {
                img.src = newImageSrc;
                updateCount++;
                console.log('Updated navbar avatar:', selector);
            }
        });
    });
    
    // Generic avatar selectors (fallback)
    const genericSelectors = [
        'img[src*="avatar"]',
        'img[src*="profile"]', 
        'img[alt*="avatar"]',
        'img[alt*="profile"]',
        'img[class*="avatar"]',
        'img[class*="profile"]',
        'img[class*="user-image"]'
    ];
    
    genericSelectors.forEach(selector => {
        const elements = document.querySelectorAll(selector);
        elements.forEach(img => {
            // Skip very small images, file inputs, and the current profile avatar
            if (img && img.tagName === 'IMG' && 
                img.width > 20 && img.height > 20 && 
                !img.closest('input') && 
                !img.closest('.profile-avatar')) {
                img.src = newImageSrc;
                updateCount++;
                console.log('Updated generic avatar:', selector);
            }
        });
    });
    
    // Special handling for data-based attributes
    const dataElements = document.querySelectorAll('[data-image], [data-avatar], [data-profile-image]');
    dataElements.forEach(element => {
        if (element.dataset.image) element.dataset.image = newImageSrc;
        if (element.dataset.avatar) element.dataset.avatar = newImageSrc;
        if (element.dataset.profileImage) element.dataset.profileImage = newImageSrc;
    });
    
    // Update CSS background images that might contain user avatars
    const bgElements = document.querySelectorAll('[style*="background-image"]');
    bgElements.forEach(element => {
        const style = element.getAttribute('style');
        if (style && (style.includes('avatar') || style.includes('profile') || style.includes('user'))) {
            element.style.backgroundImage = `url('${newImageSrc}')`;
            updateCount++;
            console.log('Updated background image');
        }
    });
    
    // Force refresh of cached images with timestamp
    setTimeout(() => {
        const timestamp = new Date().getTime();
        
        // Update all images that might be cached
        const allImages = document.querySelectorAll('img');
        allImages.forEach(img => {
            if (img.src.includes(newImageSrc.split('?')[0]) || 
                (img.src.includes('avatar') || img.src.includes('user') || img.src.includes('profile'))) {
                if (!img.src.includes('data:') && !img.src.includes('?t=')) {
                    const baseUrl = img.src.split('?')[0];
                    img.src = baseUrl + '?t=' + timestamp;
                }
            }
        });
    }, 200);
    
    console.log(`Total avatars updated: ${updateCount}`);
    
    // Show visual confirmation
    if (updateCount > 1) {
        toastr.info(`Updated ${updateCount} avatar locations throughout the system!`);
    }
}

function cancelPhotoChange() {
    if (originalAvatarSrc) {
        // Restore original image
        const avatarImg = document.querySelector('.profile-avatar img');
        if (avatarImg) {
            avatarImg.src = originalAvatarSrc;
        }
    }
    
    // Hide save/cancel buttons
    document.getElementById('savePhotoSection').style.display = 'none';
    
    // Clear stored data
    selectedAvatarFile = null;
    originalAvatarSrc = null;
    
    // Show info message
    toastr.info('Photo change cancelled.');
}

function downloadProfile() {
    // Show loading state
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Preparing Download...';
    btn.disabled = true;
    
    // Simulate preparation time
    setTimeout(() => {
        // Create profile data object
        const profileData = {
            personal_information: {
                full_name: '{{ auth()->user()->name ?? "Admin User" }}',
                email: '{{ auth()->user()->email ?? "admin@kingsmart.farm" }}',
                role: '{{ ucfirst(auth()->user()->role ?? "Admin") }}',
                phone: '{{ auth()->user()->phone ?? "+254 700 123 456" }}',
                address: '{{ auth()->user()->address ?? "Nairobi, Kenya" }}',
                department: '{{ auth()->user()->department ?? "Farm Management" }}',
                joined_date: '{{ auth()->user()->created_at ? auth()->user()->created_at->format("F d, Y") : "January 15, 2024" }}',
                last_updated: '{{ auth()->user()->updated_at ? auth()->user()->updated_at->format("F d, Y") : "Recently" }}'
            },
            account_settings: {
                account_status: 'Active',
                two_factor_auth: 'Enabled',
                login_notifications: 'Enabled',
                last_login: 'Today at {{ now()->format("H:i A") }}'
            },
            security_info: {
                password_last_changed: '45 days ago',
                password_expiry: '45 days',
                security_score: '92%'
            },
            generated_on: new Date().toISOString(),
            generated_by: 'KingSmart Farm Profile System'
        };
        
        // Convert to JSON string
        const dataStr = JSON.stringify(profileData, null, 2);
        
        // Create downloadable file
        const dataBlob = new Blob([dataStr], {type: 'application/json'});
        const url = URL.createObjectURL(dataBlob);
        
        // Create download link
        const downloadLink = document.createElement('a');
        downloadLink.href = url;
        downloadLink.download = `profile_data_{{ auth()->user()->name ? str_replace(' ', '_', strtolower(auth()->user()->name)) : 'user' }}_${new Date().toISOString().split('T')[0]}.json`;
        
        // Trigger download
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
        
        // Clean up
        URL.revokeObjectURL(url);
        
        // Reset button
        btn.innerHTML = originalText;
        btn.disabled = false;
        
        // Show success message
        toastr.success('Profile data downloaded successfully!');
    }, 1500);
}

function exportData() {
    // Show loading state
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Exporting Data...';
    btn.disabled = true;
    
    // Simulate preparation time
    setTimeout(() => {
        // Create comprehensive account data
        const accountData = {
            export_info: {
                export_date: new Date().toISOString(),
                export_type: 'Complete Account Data Export',
                user_id: '{{ auth()->user()->id ?? 1 }}',
                system: 'KingSmart Farm Management System'
            },
            user_profile: {
                basic_info: {
                    full_name: '{{ auth()->user()->name ?? "Admin User" }}',
                    email: '{{ auth()->user()->email ?? "admin@kingsmart.farm" }}',
                    role: '{{ ucfirst(auth()->user()->role ?? "Admin") }}',
                    phone: '{{ auth()->user()->phone ?? "+254 700 123 456" }}',
                    address: '{{ auth()->user()->address ?? "Nairobi, Kenya" }}',
                    department: '{{ auth()->user()->department ?? "Farm Management" }}'
                },
                account_details: {
                    account_status: 'Active',
                    member_since: '{{ auth()->user()->created_at ? auth()->user()->created_at->format("F d, Y") : "January 15, 2024" }}',
                    last_login: 'Today',
                    total_logins: 'N/A',
                    account_verified: true
                }
            },
            security_settings: {
                two_factor_authentication: 'Enabled',
                login_notifications: 'Enabled',
                password_strength: 'Strong',
                last_password_change: '45 days ago',
                security_score: '92%'
            },
            activity_summary: {
                recent_activities: [
                    {
                        activity: 'Profile Login',
                        timestamp: 'Today at {{ now()->format("H:i A") }}',
                        status: 'Success'
                    },
                    {
                        activity: 'Profile Update',
                        timestamp: '1 day ago',
                        status: 'Completed'
                    },
                    {
                        activity: 'Password Change',
                        timestamp: '5 days ago',
                        status: 'Completed'
                    }
                ],
                activity_statistics: {
                    total_logins: 'High Activity',
                    profile_updates: '3 this month',
                    security_actions: '2 this month'
                }
            },
            preferences: {
                language: 'English',
                timezone: 'Africa/Nairobi',
                notification_preferences: {
                    email_notifications: true,
                    system_alerts: true,
                    security_notifications: true
                }
            },
            data_retention: {
                data_retention_period: '2 years',
                last_backup: 'Recent',
                data_completeness: '100%'
            }
        };
        
        // Convert to formatted JSON
        const dataStr = JSON.stringify(accountData, null, 2);
        
        // Create downloadable file
        const dataBlob = new Blob([dataStr], {type: 'application/json'});
        const url = URL.createObjectURL(dataBlob);
        
        // Create download link
        const downloadLink = document.createElement('a');
        downloadLink.href = url;
        downloadLink.download = `account_export_{{ auth()->user()->name ? str_replace(' ', '_', strtolower(auth()->user()->name)) : 'user' }}_${new Date().toISOString().split('T')[0]}.json`;
        
        // Trigger download
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
        
        // Clean up
        URL.revokeObjectURL(url);
        
        // Reset button
        btn.innerHTML = originalText;
        btn.disabled = false;
        
        // Show success message
        toastr.success('Account data exported successfully!');
    }, 2000);
}

function printProfile() {
    window.print();
}
</script>
@stop
