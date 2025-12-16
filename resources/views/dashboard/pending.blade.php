@extends('layouts.dashboard')

@section('title', 'Account Pending Approval')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user-clock mr-2"></i>Account Pending Approval</h1>
            <p class="text-muted mb-0">Your account is under review - limited access while waiting for administrator approval</p>
        </div>
        <div>
            <span class="badge badge-{{ auth()->user()->approval_status === 'pending' ? 'warning' : 'danger' }} mr-2">
                <i class="fas fa-{{ auth()->user()->approval_status === 'pending' ? 'clock' : 'times-circle' }} mr-1"></i>{{ ucfirst(auth()->user()->approval_status) }}
            </span>
            <span class="badge badge-info">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
            <span class="badge badge-success">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    @if(auth()->user()->approval_status === 'pending')
        <!-- Enhanced Status Cards -->
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box elevation-3 bg-gradient-warning">
                    <span class="info-box-icon elevation-1">
                        <i class="fas fa-user-clock"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">Account Status</span>
                        <span class="info-box-number text-white">Pending</span>
                        <div class="progress bg-white bg-opacity-20">
                            <div class="progress-bar bg-white" style="width: 50%"></div>
                        </div>
                        <span class="progress-description text-white-50">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            Awaiting Review
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box elevation-3 bg-gradient-info">
                    <span class="info-box-icon elevation-1">
                        <i class="fas fa-calendar-plus"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">Days Registered</span>
                        <span class="info-box-number text-white">{{ auth()->user()->created_at->diffInDays() }}</span>
                        <div class="progress bg-white bg-opacity-20">
                            <div class="progress-bar bg-white" style="width: {{ min((auth()->user()->created_at->diffInDays() / 7) * 100, 100) }}%"></div>
                        </div>
                        <span class="progress-description text-white-50">
                            <i class="fas fa-chart-line mr-1"></i>
                            Since Registration
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box elevation-3 bg-gradient-primary">
                    <span class="info-box-icon elevation-1">
                        <i class="fas fa-shield-alt"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">Assigned Role</span>
                        <span class="info-box-number text-white" style="font-size: 16px;">{{ auth()->user()->getRoleDisplayName() }}</span>
                        <div class="progress bg-white bg-opacity-20">
                            <div class="progress-bar bg-white" style="width: 100%"></div>
                        </div>
                        <span class="progress-description text-white-50">
                            <i class="fas fa-user-tag mr-1"></i>
                            System Role
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box elevation-3 bg-gradient-success">
                    <span class="info-box-icon elevation-1">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text text-white">Profile Status</span>
                        <span class="info-box-number text-white" style="font-size: 16px;">{{ auth()->user()->email_verified_at ? 'Verified' : 'Unverified' }}</span>
                        <div class="progress bg-white bg-opacity-20">
                            <div class="progress-bar bg-white" style="width: {{ auth()->user()->email_verified_at ? '100' : '60' }}%"></div>
                        </div>
                        <span class="progress-description text-white-50">
                            <i class="fas fa-envelope-check mr-1"></i>
                            Email Status
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Welcome Center -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card card-outline elevation-4" style="border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
                    <div class="card-header bg-gradient-warning border-0" style="background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);">
                        <h3 class="card-title text-white font-weight-bold mb-0">
                            <i class="fas fa-star mr-2" style="animation: pulse 2s infinite;"></i>
                            Welcome to KingSmart Farm Management System
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-light text-warning mr-2 font-weight-bold">Pending Review</span>
                            <button type="button" class="btn btn-tool text-white" data-toggle="tooltip" title="Minimize Panel">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body bg-light p-4">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7">
                                <h4 class="text-warning mb-3">
                                    <i class="fas fa-hand-paper mr-2"></i>
                                    Hello, {{ auth()->user()->name }}!
                                </h4>
                                <p class="text-dark mb-4" style="font-size: 16px; line-height: 1.6;">
                                    Your account has been successfully created and is currently under administrative review. 
                                    Our team will carefully evaluate your registration to ensure security and compliance with our farm management standards.
                                </p>
                                
                                <div class="alert alert-info border-0" style="background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(111, 66, 193, 0.1) 100%);">
                                    <div class="d-flex align-items-start">
                                        <div class="bg-info rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                                            <i class="fas fa-info-circle text-white"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-info mb-2"><strong>What happens during the approval process?</strong></h6>
                                            <ul class="mb-0 text-dark">
                                                <li class="mb-1">Administrator reviews your account details and assigned role</li>
                                                <li class="mb-1">System permissions are validated for security compliance</li>
                                                <li class="mb-1">You'll receive instant email notification once approved</li>
                                                <li class="mb-1">Full system access will be activated based on your role permissions</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5 text-center">
                                <div class="approval-progress-circle mb-3">
                                    <div class="progress-ring">
                                        <svg class="progress-ring-svg" width="120" height="120">
                                            <circle class="progress-ring-circle-bg" cx="60" cy="60" r="50" fill="transparent" stroke="#e9ecef" stroke-width="8"/>
                                            <circle class="progress-ring-circle" cx="60" cy="60" r="50" fill="transparent" stroke="#ffc107" stroke-width="8" stroke-dasharray="314" stroke-dashoffset="157"/>
                                        </svg>
                                        <div class="progress-text">
                                            <i class="fas fa-hourglass-half fa-2x text-warning mb-2"></i>
                                            <div class="h5 text-warning mb-0">50%</div>
                                            <small class="text-muted">In Review</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="badge badge-warning p-2 mb-2">
                                        <i class="fas fa-clock mr-1"></i>
                                        Processing...
                                    </div>
                                    <p class="small text-muted mb-0">
                                        Estimated review time:<br>
                                        <strong>24-48 hours</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Account Details Card -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-circle mr-1"></i>
                            Your Account Information
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-primary">Profile Details</span>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="profile-section">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-id-card mr-2"></i>
                                        Personal Details
                                    </h6>
                                    <table class="table table-hover">
                                        <tr>
                                            <td class="font-weight-bold" style="width: 40%;"><i class="fas fa-user mr-2 text-info"></i>Full Name:</td>
                                            <td>{{ auth()->user()->name }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold"><i class="fas fa-envelope mr-2 text-primary"></i>Email:</td>
                                            <td>
                                                {{ auth()->user()->email }}
                                                @if(auth()->user()->email_verified_at)
                                                    <span class="badge badge-success badge-sm ml-2">Verified</span>
                                                @else
                                                    <span class="badge badge-warning badge-sm ml-2">Unverified</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold"><i class="fas fa-phone mr-2 text-success"></i>Phone:</td>
                                            <td>{{ auth()->user()->phone ?? 'Not provided' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold"><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Address:</td>
                                            <td>{{ auth()->user()->address ?? 'Not provided' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="role-section">
                                    <h6 class="text-success mb-3">
                                        <i class="fas fa-shield-alt mr-2"></i>
                                        System Access
                                    </h6>
                                    <div class="alert alert-light border-left-success">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-{{ auth()->user()->getRoleColor() }} rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-tag text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ auth()->user()->getRoleDisplayName() }}</h6>
                                                <small class="text-muted">Assigned Role</small>
                                            </div>
                                        </div>
                                        <hr>
                                        <p class="text-muted small mb-0">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Your role permissions will be activated upon approval.
                                        </p>
                                    </div>
                                    
                                    <div class="timeline-registration">
                                        <h6 class="text-info mb-3">
                                            <i class="fas fa-history mr-2"></i>
                                            Registration Timeline
                                        </h6>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-success rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                                <i class="fas fa-check text-white" style="font-size: 12px;"></i>
                                            </div>
                                            <div>
                                                <small class="text-success font-weight-bold">Account Created</small><br>
                                                <small class="text-muted">{{ auth()->user()->created_at->format('M d, Y \a\t H:i') }}</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-warning rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                                <i class="fas fa-clock text-white" style="font-size: 12px;"></i>
                                            </div>
                                            <div>
                                                <small class="text-warning font-weight-bold">Under Review</small><br>
                                                <small class="text-muted">{{ auth()->user()->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                                <i class="fas fa-hourglass text-white" style="font-size: 12px;"></i>
                                            </div>
                                            <div>
                                                <small class="text-secondary font-weight-bold">Approval Pending</small><br>
                                                <small class="text-muted">Expected within 24-48 hours</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Secure account verification in progress
                            </small>
                            @if(Route::has('profile.index'))
                                <a href="{{ route('profile.index') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit mr-1"></i>Update Profile
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Limited Access Features -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-unlock mr-1"></i>
                            Available Features (Limited Access)
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-info">3 Features</span>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="limited-feature-card" onclick="window.location.href='#'">
                                    <div class="feature-icon bg-info">
                                        <i class="fas fa-tachometer-alt"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h6 class="feature-title">Dashboard Access</h6>
                                        <p class="feature-subtitle">View pending status</p>
                                        <span class="badge badge-success badge-sm">Available</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="limited-feature-card" onclick="window.location.href='{{ route('profile.index') }}'">
                                    <div class="feature-icon bg-primary">
                                        <i class="fas fa-user-edit"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h6 class="feature-title">Profile Management</h6>
                                        <p class="feature-subtitle">Update your details</p>
                                        <span class="badge badge-success badge-sm">Available</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="limited-feature-card" onclick="window.location.href='{{ route('help-center.index') }}'">
                                    <div class="feature-icon bg-warning">
                                        <i class="fas fa-question-circle"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h6 class="feature-title">Help Center</h6>
                                        <p class="feature-subtitle">Browse documentation</p>
                                        <span class="badge badge-success badge-sm">Available</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-lock mr-2"></i>
                                    Locked Features (Available after approval)
                                </h6>
                                <div class="locked-features">
                                    <div class="row text-center">
                                        <div class="col-6 col-md-3 mb-3">
                                            <div class="locked-feature-item">
                                                <i class="fas fa-cow fa-2x text-muted mb-2"></i>
                                                <p class="small text-muted mb-0">Livestock<br>Management</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3 mb-3">
                                            <div class="locked-feature-item">
                                                <i class="fas fa-tint fa-2x text-muted mb-2"></i>
                                                <p class="small text-muted mb-0">Milk<br>Production</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3 mb-3">
                                            <div class="locked-feature-item">
                                                <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                                <p class="small text-muted mb-0">Staff<br>Management</p>
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-3 mb-3">
                                            <div class="locked-feature-item">
                                                <i class="fas fa-chart-bar fa-2x text-muted mb-2"></i>
                                                <p class="small text-muted mb-0">Reports &<br>Analytics</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Approval Status Widget -->
                <div class="card card-widget widget-user-2 elevation-3">
                    <div class="widget-user-header bg-gradient-warning">
                        <div class="widget-user-image">
                            <i class="fas fa-user-clock fa-3x"></i>
                        </div>
                        <h3 class="widget-user-username">Approval Status</h3>
                        <h5 class="widget-user-desc">{{ now()->format('l, F d') }}</h5>
                    </div>
                    <div class="card-footer p-0">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <div class="nav-link">
                                    Current Status <span class="float-right badge bg-warning">{{ ucfirst(auth()->user()->approval_status) }}</span>
                                </div>
                            </li>
                            <li class="nav-item">
                                <div class="nav-link">
                                    Days Waiting <span class="float-right badge bg-info">{{ auth()->user()->created_at->diffInDays() }} days</span>
                                </div>
                            </li>
                            <li class="nav-item">
                                <div class="nav-link">
                                    Email Verified <span class="float-right badge bg-{{ auth()->user()->email_verified_at ? 'success' : 'warning' }}">{{ auth()->user()->email_verified_at ? 'Yes' : 'No' }}</span>
                                </div>
                            </li>
                            <li class="nav-item">
                                <div class="nav-link">
                                    Profile Complete <span class="float-right badge bg-{{ (auth()->user()->phone && auth()->user()->address) ? 'success' : 'warning' }}">{{ (auth()->user()->phone && auth()->user()->address) ? 'Yes' : 'Incomplete' }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-bolt mr-1"></i>
                            Quick Actions
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(Route::has('profile.index'))
                            <a href="{{ route('profile.index') }}" class="btn btn-primary btn-block mb-3">
                                <i class="fas fa-user-edit mr-2"></i>
                                Update Profile Information
                            </a>
                        @endif
                        
                        <a href="{{ route('help-center.index') }}" class="btn btn-info btn-block mb-3">
                            <i class="fas fa-question-circle mr-2"></i>
                            Browse Help Center
                        </a>
                        
                        <button type="button" class="btn btn-warning btn-block" onclick="refreshStatus()">
                            <i class="fas fa-sync-alt mr-2"></i>
                            Check Approval Status
                        </button>
                    </div>
                    <div class="card-footer">
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Complete your profile to speed up approval
                        </small>
                    </div>
                </div>

                <!-- Help & Support -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-life-ring mr-1"></i>
                            Help & Support
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="help-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-primary rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-book text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">System Documentation</h6>
                                    <p class="small text-muted mb-2">Learn about KingSmart Farm features</p>
                                    <a href="{{ route('help-center.index') }}" class="btn btn-sm btn-outline-primary">Read Docs</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="help-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-info rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Contact Administrator</h6>
                                    <p class="small text-muted mb-2">Need help with your account?</p>
                                    <button class="btn btn-sm btn-outline-info" onclick="showContactModal()">Get Help</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="help-item">
                            <div class="d-flex align-items-start">
                                <div class="bg-success rounded-circle mr-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-comments text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">FAQ Section</h6>
                                    <p class="small text-muted mb-2">Common questions answered</p>
                                    <a href="{{ route('help-center.index') }}#faq" class="btn btn-sm btn-outline-success">View FAQ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-server mr-1"></i>
                            System Status
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-success">Online</span>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="info-box mb-2 bg-gradient-success">
                            <span class="info-box-icon elevation-1">
                                <i class="fas fa-check-circle"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text text-white">System Status</span>
                                <span class="info-box-number text-white">Online</span>
                                <div class="progress bg-white bg-opacity-20">
                                    <div class="progress-bar bg-white" style="width: 100%"></div>
                                </div>
                                <span class="progress-description text-white-50">All systems operational</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center text-muted small">
                            <span><i class="fas fa-server mr-1"></i>Server: Active</span>
                            <span><i class="fas fa-database mr-1"></i>Database: OK</span>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">Last checked: {{ now()->format('H:i') }}</small>
                    </div>
                </div>
            </div>
        </div>

    @elseif(auth()->user()->approval_status === 'rejected')
        <!-- Rejected Status -->
        <div class="row">
            <div class="col-12">
                <div class="card card-danger card-outline elevation-4">
                    <div class="card-header bg-gradient-danger border-0">
                        <h3 class="card-title text-white font-weight-bold mb-0">
                            <i class="fas fa-times-circle mr-2"></i>
                            Account Rejected
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="alert alert-danger">
                                    <h5><i class="fas fa-exclamation-triangle mr-2"></i>Account Access Denied</h5>
                                    <p class="mb-0">Unfortunately, your account has been rejected by an administrator.</p>
                                </div>

                                @if(auth()->user()->rejection_reason)
                                    <div class="card border-danger">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0">
                                                <i class="fas fa-comment mr-2"></i>
                                                Reason for Rejection
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ auth()->user()->rejection_reason }}</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4">
                                    <h6>Next Steps:</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-phone text-info mr-2"></i>Contact the system administrator for more information</li>
                                        <li class="mb-2"><i class="fas fa-edit text-warning mr-2"></i>Address the concerns mentioned in the rejection reason</li>
                                        <li class="mb-2"><i class="fas fa-redo text-success mr-2"></i>Request account reactivation if appropriate</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="bg-danger rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                                    <i class="fas fa-user-times fa-4x text-white"></i>
                                </div>
                                <h5 class="text-danger">Access Denied</h5>
                                <p class="text-muted">Please contact administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@stop

@section('css')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(45deg, #007bff, #0056b3) !important;
        }
        .bg-gradient-success {
            background: linear-gradient(45deg, #28a745, #1e7e34) !important;
        }
        .bg-gradient-warning {
            background: linear-gradient(45deg, #ffc107, #e0a800) !important;
        }
        .bg-gradient-info {
            background: linear-gradient(45deg, #17a2b8, #117a8b) !important;
        }
        .bg-gradient-danger {
            background: linear-gradient(45deg, #dc3545, #bd2130) !important;
        }
        
        .bg-opacity-20 {
            background-color: rgba(255, 255, 255, 0.2) !important;
        }
        .text-white-50 {
            color: rgba(255, 255, 255, 0.5) !important;
        }
        
        /* Progress Ring Animation */
        .progress-ring {
            position: relative;
            display: inline-block;
        }
        
        .progress-ring-svg {
            transform: rotate(-90deg);
        }
        
        .progress-ring-circle {
            transition: stroke-dashoffset 0.3s ease;
        }
        
        .progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        
        /* Limited Feature Cards */
        .limited-feature-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        
        .limited-feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6;
        }
        
        .limited-feature-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .limited-feature-card:hover:before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        
        .feature-icon i {
            font-size: 20px;
            color: white;
        }
        
        .feature-title {
            font-weight: 600;
            font-size: 15px;
            margin: 0 0 4px 0;
            color: #1f2937;
        }
        
        .feature-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 12px 0;
        }
        
        /* Locked Feature Items */
        .locked-feature-item {
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }
        
        .locked-feature-item:hover {
            opacity: 0.8;
        }
        
        /* Border left styles */
        .border-left-success {
            border-left: 4px solid #28a745;
        }
        
        /* Help items */
        .help-item {
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px;
        }
        
        .help-item:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }
        
        /* Animation for pulse effect */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        /* Widget styles */
        .card-widget.widget-user-2 .widget-user-username {
            margin-left: 75px;
            margin-top: 0;
            font-weight: 600;
            font-size: 25px;
        }
        .card-widget.widget-user-2 .widget-user-desc {
            margin-left: 75px;
        }
        .card-widget.widget-user-2 .widget-user-image {
            position: absolute;
            left: 20px;
            top: 15px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .limited-feature-card {
                height: 120px;
                padding: 15px;
            }
            
            .feature-icon {
                width: 40px;
                height: 40px;
            }
            
            .feature-icon i {
                font-size: 18px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        // Initialize tooltips
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        // Refresh status function
        function refreshStatus() {
            const btn = event.target.closest('button');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Checking...';
            
            setTimeout(function() {
                window.location.reload();
            }, 2000);
        }

        // Show contact modal
        function showContactModal() {
            // Create a simple modal for contact information
            const modal = `
                <div class="modal fade" id="contactModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-envelope mr-2"></i>Contact Administrator
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle mr-2"></i>Administrator Contact</h6>
                                    <p class="mb-2">For account-related inquiries, please contact the system administrator:</p>
                                    <ul class="mb-0">
                                        <li>Check your email for approval notifications</li>
                                        <li>Ensure your profile information is complete</li>
                                        <li>Contact your organization's IT department</li>
                                    </ul>
                                </div>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-clock mr-1"></i>
                                    Response time: Within 24-48 hours
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            $('#contactModal').remove();
            
            // Add modal to body and show
            $('body').append(modal);
            $('#contactModal').modal('show');
        }

        // Auto-refresh page every 5 minutes to check for approval status changes
        setTimeout(function() {
            window.location.reload();
        }, 300000); // 5 minutes
    </script>
@stop
