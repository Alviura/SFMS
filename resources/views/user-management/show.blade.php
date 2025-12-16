@extends('layouts.dashboard')

@section('title', 'User Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user mr-2"></i>User #{{ $user->id }} <small class="text-muted">({{ $user->name }})</small></h1>
            <p class="text-muted mb-0">User profile, account details and access management</p>
        </div>
        <div>
            <a href="{{ route('user-management.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
            @if(!$user->isMainAdmin())
            <a href="{{ route('user-management.edit', $user) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit User
            </a>
            @endif
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- User Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Registered</span>
                    <span class="info-box-number">{{ $user->created_at->diffInDays() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($user->created_at->diffInDays() / 365) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Days in system
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $user->getRoleColor() }} elevation-1">
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">User Role</span>
                    <span class="info-box-number">{{ $user->getRoleDisplayName() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $user->getRoleColor() }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        System role
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }} elevation-1">
                    <i class="fas fa-{{ $user->approval_status === 'approved' ? 'check-circle' : ($user->approval_status === 'rejected' ? 'times-circle' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Approval Status</span>
                    <span class="info-box-number">{{ ucfirst($user->approval_status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Account status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $user->is_active ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $user->is_active ? 'user-check' : 'user-times' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Account Status</span>
                    <span class="info-box-number">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $user->is_active ? 'success' : 'danger' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Access status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- User Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="userTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="account-tab" data-toggle="tab" href="#account" role="tab" aria-controls="account" aria-selected="false">
                                <i class="fas fa-user-cog mr-1"></i> Account Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="permissions-tab" data-toggle="tab" href="#permissions" role="tab" aria-controls="permissions" aria-selected="false">
                                <i class="fas fa-key mr-1"></i> Permissions & Role
                            </a>
                        </li>
                        @if($user->rejection_reason)
                        <li class="nav-item">
                            <a class="nav-link" id="rejection-tab" data-toggle="tab" href="#rejection" role="tab" aria-controls="rejection" aria-selected="false">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Rejection Details
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="userTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Personal Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>User ID</th>
                                                <td><span class="badge badge-primary">{{ $user->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Full Name</th>
                                                <td><strong>{{ $user->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-envelope mr-2 text-primary"></i>Email</th>
                                                <td>
                                                    <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                                    <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    @if($user->email_verified_at)
                                                        <span class="badge badge-success badge-sm ml-2">Verified</span>
                                                    @else
                                                        <span class="badge badge-warning badge-sm ml-2">Not Verified</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                <td>
                                                    @if($user->phone)
                                                        <a href="tel:{{ $user->phone }}">{{ $user->phone }}</a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($user->address)
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Address</th>
                                                <td>{{ $user->address }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar-plus mr-2 text-warning"></i>Registration Date</th>
                                                <td>{{ $user->created_at->format('F d, Y \a\t g:i A') }} ({{ $user->created_at->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-sync-alt mr-2 text-secondary"></i>Last Updated</th>
                                                <td>{{ $user->updated_at->format('F d, Y \a\t g:i A') }} ({{ $user->updated_at->diffForHumans() }})</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Account Details Tab -->
                        <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-user-cog mr-2"></i>Account Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-shield-alt mr-2 bg-success"></i>Access & Security</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Main Admin:</th>
                                                            <td>
                                                                @if($user->isMainAdmin())
                                                                    <span class="badge badge-danger">Yes</span>
                                                                @else
                                                                    <span class="badge badge-secondary">No</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Account Active:</th>
                                                            <td>
                                                                @if($user->is_active)
                                                                    <span class="badge badge-success">Yes</span>
                                                                @else
                                                                    <span class="badge badge-danger">No</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Email Verified:</th>
                                                            <td>
                                                                @if($user->email_verified_at)
                                                                    <span class="badge badge-success">Yes</span>
                                                                @else
                                                                    <span class="badge badge-warning">No</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2 bg-info"></i>Account Timeline</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Created:</th>
                                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Days Active:</th>
                                                            <td><strong>{{ $user->created_at->diffInDays() }} days</strong></td>
                                                        </tr>
                                                        @if($user->approved_at)
                                                        <tr>
                                                            <th>{{ ucfirst($user->approval_status) }} Date:</th>
                                                            <td>
                                                                {{ $user->approved_at->format('M d, Y') }}
                                                                @if($user->approval_status === 'approved')
                                                                    <span class="badge badge-success badge-sm ml-2">Approved</span>
                                                                @elseif($user->approval_status === 'rejected')
                                                                    <span class="badge badge-danger badge-sm ml-2">Rejected</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($user->approvedBy)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-user-tie mr-2"></i>Approval Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <table class="table table-sm mb-0">
                                                                <tr>
                                                                    <th>Approved/Rejected By:</th>
                                                                    <td><strong>{{ $user->approvedBy->name }}</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Admin Email:</th>
                                                                    <td>{{ $user->approvedBy->email }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Action Date:</th>
                                                                    <td>{{ $user->approved_at->format('F d, Y \a\t g:i A') }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="alert alert-info mb-0">
                                                                <h6><i class="fas fa-info-circle mr-2"></i>Administrative Action</h6>
                                                                <p class="mb-0">This user was {{ $user->approval_status }} by the main administrator {{ $user->approved_at->diffForHumans() }}.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Permissions & Role Tab -->
                        <div class="tab-pane fade" id="permissions" role="tabpanel" aria-labelledby="permissions-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-key mr-2"></i>Role & Permissions Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-user-tag mr-2 bg-primary"></i>Current Role</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="text-center mb-3">
                                                        <div class="bg-{{ $user->getRoleColor() }} rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                            <i class="fas fa-shield-alt fa-2x text-white"></i>
                                                        </div>
                                                        <h5 class="mt-3">{{ $user->getRoleDisplayName() }}</h5>
                                                        <span class="badge badge-{{ $user->getRoleColor() }} p-2">{{ ucfirst($user->role) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-list-check mr-2 bg-success"></i>Role Permissions</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div id="role-permissions">
                                                        @php
                                                            $rolePermissions = [
                                                                'admin' => ['User Management', 'System Settings', 'All Modules', 'Reports Access'],
                                                                'farm_manager' => ['Livestock Management', 'Employee Management', 'Production Reports', 'Inventory Control'],
                                                                'veterinarian' => ['Health Records', 'Vaccinations', 'Medical Reports', 'Treatment Plans'],
                                                                'milker' => ['Milk Records', 'Production Reports', 'Quality Testing', 'Equipment Monitoring'],
                                                                'accountant' => ['Financial Reports', 'Budget Management', 'Expense Tracking', 'Payroll Processing']
                                                            ];
                                                            $permissions = $rolePermissions[$user->role] ?? ['Basic Access'];
                                                        @endphp
                                                        <ul class="list-unstyled">
                                                            @foreach($permissions as $permission)
                                                            <li class="mb-2">
                                                                <i class="fas fa-check text-success mr-2"></i>
                                                                {{ $permission }}
                                                            </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($user->rejection_reason)
                        <!-- Rejection Details Tab -->
                        <div class="tab-pane fade" id="rejection" role="tabpanel" aria-labelledby="rejection-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-exclamation-triangle mr-2"></i>Rejection Information</h5>
                                    
                                    <div class="card border-danger">
                                        <div class="card-header bg-danger">
                                            <h6 class="mb-0 text-white"><i class="fas fa-times-circle mr-2"></i>Account Rejection Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-danger">
                                                        <h6><i class="fas fa-info-circle mr-2"></i>Rejection Reason</h6>
                                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $user->rejection_reason }}</p>
                                                    </div>
                                                    @if($user->approvedBy && $user->approved_at)
                                                    <table class="table table-sm">
                                                        <tr>
                                                            <th>Rejected By:</th>
                                                            <td>{{ $user->approvedBy->name }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Rejection Date:</th>
                                                            <td>{{ $user->approved_at->format('F d, Y \a\t g:i A') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Days Since Rejection:</th>
                                                            <td>{{ $user->approved_at->diffInDays() }} days</td>
                                                        </tr>
                                                    </table>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @if(!$user->isMainAdmin())
                <div class="card-footer">
                    <form action="{{ route('user-management.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user account? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete User Account
                        </button>
                    </form>
                </div>
                @endif
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- User Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        User Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-{{ $user->getRoleColor() }} rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #007bff;">
                            <i class="fas fa-user fa-4x text-white"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $user->name }}</h4>
                    <p class="text-muted">{{ $user->getRoleDisplayName() }}</p>
                    <p>
                        @if($user->approval_status === 'approved')
                            <span class="badge badge-success">Approved User</span>
                        @elseif($user->approval_status === 'rejected')
                            <span class="badge badge-danger">Rejected</span>
                        @else
                            <span class="badge badge-warning">Pending Approval</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $user->id }}</h5>
                                <span class="description-text">USER ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $user->created_at->diffInDays() }}</h5>
                                <span class="description-text">DAYS</span>
                            </div>
                        </div>
                    </div>
                    
                    @if(!$user->isMainAdmin())
                    <a href="{{ route('user-management.edit', $user) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Profile
                    </a>
                    @endif
                </div>
            </div>

            <!-- Account Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-cog mr-1"></i>
                        Account Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Role:</span>
                        <span class="font-weight-bold">{{ $user->getRoleDisplayName() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span class="badge badge-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($user->approval_status) }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Active:</span>
                        <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                            {{ $user->is_active ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Registered:</span>
                        <span>{{ $user->created_at->format('M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Email Verified:</span>
                        <span class="badge badge-{{ $user->email_verified_at ? 'success' : 'warning' }}">
                            {{ $user->email_verified_at ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Main Admin:</span>
                        <span class="badge badge-{{ $user->isMainAdmin() ? 'danger' : 'secondary' }}">
                            {{ $user->isMainAdmin() ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            @if(!$user->isMainAdmin())
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($user->approval_status === 'pending')
                        <button type="button" class="btn btn-success btn-block" onclick="approveUser({{ $user->id }})">
                            <i class="fas fa-check mr-2"></i> Approve User
                        </button>
                        <button type="button" class="btn btn-danger btn-block" onclick="showRejectModal({{ $user->id }}, '{{ $user->name }}')">
                            <i class="fas fa-times mr-2"></i> Reject User
                        </button>
                        @endif

                        @if($user->approval_status === 'approved')
                        <button type="button" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }} btn-block" 
                            onclick="toggleActive({{ $user->id }})">
                            <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} mr-2"></i>
                            {{ $user->is_active ? 'Deactivate' : 'Activate' }} Account
                        </button>
                        @endif

                        @if($user->approval_status === 'rejected')
                        <button type="button" class="btn btn-success btn-block" onclick="approveUser({{ $user->id }})">
                            <i class="fas fa-check mr-2"></i> Approve User
                        </button>
                        @endif

                        <a href="{{ route('user-management.index') }}" class="btn btn-info btn-block">
                            <i class="fas fa-list mr-2"></i> All Users
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Modals -->
    <!-- Approve User Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-success">
                <div class="modal-header bg-success text-white">
                    <h4 class="modal-title">
                        <i class="fas fa-check-circle mr-2"></i>
                        Approve User Account
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="approveForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-success rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-check fa-2x text-white"></i>
                            </div>
                            <h5>Approve User Account</h5>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Account Approval:</strong> This action will grant <strong id="approveUserName"></strong> full access to the system based on their assigned role.
                        </div>
                        
                        <div class="card border-success">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-user mr-2"></i>User Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4"><strong>Name:</strong></div>
                                    <div class="col-sm-8" id="approveUserFullName"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-4"><strong>Email:</strong></div>
                                    <div class="col-sm-8" id="approveUserEmail"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-4"><strong>Role:</strong></div>
                                    <div class="col-sm-8"><span id="approveUserRole" class="badge badge-primary"></span></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="send_approval_email" name="send_approval_email" value="1" checked>
                                <label class="custom-control-label" for="send_approval_email">
                                    Send approval notification email to user
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check mr-2"></i>Approve User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject User Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title">
                        <i class="fas fa-times-circle mr-2"></i>
                        Reject User Account
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-danger rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-times fa-2x text-white"></i>
                            </div>
                            <h5>Reject User Account</h5>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Account Rejection:</strong> This action will deny access to <strong id="rejectUserName"></strong> and prevent them from using the system.
                        </div>
                        
                        <div class="card border-danger">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-user mr-2"></i>User Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4"><strong>Name:</strong></div>
                                    <div class="col-sm-8" id="rejectUserFullName"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-4"><strong>Email:</strong></div>
                                    <div class="col-sm-8" id="rejectUserEmail"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-4"><strong>Role:</strong></div>
                                    <div class="col-sm-8"><span id="rejectUserRole" class="badge badge-primary"></span></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label for="rejection_reason">
                                <i class="fas fa-comment mr-2"></i>Reason for rejection <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" 
                                placeholder="Please provide a detailed reason for rejecting this user account. This will help the user understand why their request was denied." required></textarea>
                            <small class="form-text text-muted">This reason will be recorded and may be shared with the user.</small>
                        </div>
                        
                        <div class="mt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="send_rejection_email" name="send_rejection_email" value="1" checked>
                                <label class="custom-control-label" for="send_rejection_email">
                                    Send rejection notification email to user
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-ban mr-2"></i>Reject User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function approveUser(userId) {
    // Populate approve modal with user data
    document.getElementById('approveUserName').textContent = '{{ $user->name }}';
    document.getElementById('approveUserFullName').textContent = '{{ $user->name }}';
    document.getElementById('approveUserEmail').textContent = '{{ $user->email }}';
    document.getElementById('approveUserRole').textContent = '{{ $user->getRoleDisplayName() }}';
    document.getElementById('approveUserRole').className = 'badge badge-{{ $user->getRoleColor() }}';
    
    // Set form action
    document.getElementById('approveForm').action = `/user-management/${userId}/approve`;
    
    // Show the modal
    $('#approveModal').modal('show');
}

function showRejectModal(userId, userName) {
    // Populate reject modal with user data
    document.getElementById('rejectUserName').textContent = userName;
    document.getElementById('rejectUserFullName').textContent = '{{ $user->name }}';
    document.getElementById('rejectUserEmail').textContent = '{{ $user->email }}';
    document.getElementById('rejectUserRole').textContent = '{{ $user->getRoleDisplayName() }}';
    document.getElementById('rejectUserRole').className = 'badge badge-{{ $user->getRoleColor() }}';
    
    // Set form action and clear textarea
    document.getElementById('rejectForm').action = `/user-management/${userId}/reject`;
    document.getElementById('rejection_reason').value = '';
    
    // Show the modal
    $('#rejectModal').modal('show');
}

function toggleActive(userId) {
    if (confirm('Are you sure you want to change this user\'s active status?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/user-management/${userId}/toggle-active`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteUser(userId, userName) {
    if (confirm(`Are you sure you want to delete user "${userName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/user-management/${userId}`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@stop
