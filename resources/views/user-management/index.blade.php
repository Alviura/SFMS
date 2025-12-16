@extends('layouts.dashboard')

@section('title', 'User Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users-cog mr-2"></i>User Management</h1>
            <p class="text-muted mb-0">Manage user accounts, approvals, and access permissions</p>
        </div>
        <div>
            <a href="{{ route('user-management.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Create New User
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Users</span>
                    <span class="info-box-number">{{ $pendingUsers->count() + $approvedUsers->count() + $rejectedUsers->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-users"></i> All system users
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
                    <span class="info-box-text">Pending Approval</span>
                    <span class="info-box-number">{{ $pendingUsers->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $pendingUsers->count() > 0 ? ($pendingUsers->count() / ($pendingUsers->count() + $approvedUsers->count() + $rejectedUsers->count())) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Approved Users</span>
                    <span class="info-box-number">{{ $approvedUsers->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $approvedUsers->count() > 0 ? ($approvedUsers->count() / ($pendingUsers->count() + $approvedUsers->count() + $rejectedUsers->count())) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-thumbs-up"></i> Active access
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-times-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Rejected Users</span>
                    <span class="info-box-number">{{ $rejectedUsers->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ $rejectedUsers->count() > 0 ? ($rejectedUsers->count() / ($pendingUsers->count() + $approvedUsers->count() + $rejectedUsers->count())) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-ban"></i> Access denied
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Pending Users -->
            @if($pendingUsers->count() > 0)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Pending Approvals ({{ $pendingUsers->count() }})
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <button type="button" class="btn btn-sm btn-success mr-2" onclick="showBulkApproveModal()">
                                <i class="fas fa-check mr-1"></i>Bulk Approve
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="showBulkRejectModal()">
                                <i class="fas fa-times mr-1"></i>Bulk Reject
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="selectAllPending" onchange="toggleAllPending()">
                                            <label for="selectAllPending" class="custom-control-label"></label>
                                        </div>
                                    </th>
                                    <th>User Info</th>
                                    <th>Role</th>
                                    <th>Contact</th>
                                    <th>Registration Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingUsers as $user)
                                <tr>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input pending-user" type="checkbox" id="pending_{{ $user->id }}" value="{{ $user->id }}">
                                            <label for="pending_{{ $user->id }}" class="custom-control-label"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $user->getRoleColor() }}">
                                            {{ $user->getRoleDisplayName() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->phone ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $user->address ?? 'Address not provided' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('user-management.show', $user) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-success" onclick="approveUser({{ $user->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="showRejectModal({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Approved Users -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check mr-1"></i>
                        Approved Users ({{ $approvedUsers->count() }})
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="role_filter">
                                <option value="">All Roles</option>
                                <option value="admin">Admin</option>
                                <option value="farm_manager">Farm Manager</option>
                                <option value="veterinarian">Veterinarian</option>
                                <option value="milker">Milker</option>
                                <option value="accountant">Accountant</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search users..." style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>User Info</th>
                                    <th>Role</th>
                                    <th>Contact</th>
                                    <th>Approved Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($approvedUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $user->getRoleColor() }}">
                                            {{ $user->getRoleDisplayName() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->phone ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $user->address ?? 'Address not provided' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->approved_at ? $user->approved_at->format('M d, Y') : 'N/A' }}</div>
                                            <small class="text-muted">{{ $user->approved_at ? $user->approved_at->diffForHumans() : 'Not available' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }}">
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('user-management.show', $user) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-{{ $user->is_active ? 'warning' : 'success' }}" 
                                                onclick="toggleActive({{ $user->id }})">
                                                <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Approved Users Found</h5>
                                            <p class="text-muted">Users will appear here once they have been approved.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportUsers()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printUsers()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $approvedUsers->count() }} approved users
                        </small>
                    </div>
                </div>
            </div>

            <!-- Rejected Users -->
            @if($rejectedUsers->count() > 0)
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-times mr-1"></i>
                        Rejected Users ({{ $rejectedUsers->count() }})
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>User Info</th>
                                    <th>Role</th>
                                    <th>Contact</th>
                                    <th>Rejected Date</th>
                                    <th>Reason</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rejectedUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $user->getRoleColor() }}">
                                            {{ $user->getRoleDisplayName() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->phone ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $user->address ?? 'Address not provided' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $user->approved_at ? $user->approved_at->format('M d, Y') : 'N/A' }}</div>
                                            <small class="text-muted">{{ $user->approved_at ? $user->approved_at->diffForHumans() : 'Not available' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($user->rejection_reason)
                                            <button type="button" class="btn btn-sm btn-outline-info" data-toggle="tooltip" 
                                                title="{{ $user->rejection_reason }}">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        @else
                                            <span class="text-muted">No reason</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('user-management.show', $user) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-success" onclick="approveUser({{ $user->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- User Distribution Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        User Status Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-chart" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                        <canvas id="userChart" style="width: 100%; height: 100%;"></canvas>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Activities -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Recent Activities
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="recent-activities">
                        @php
                            $recentUsers = collect($pendingUsers->concat($approvedUsers)->concat($rejectedUsers))
                                ->sortByDesc('created_at')
                                ->take(3);
                        @endphp
                        @forelse($recentUsers as $user)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ $user->name }}
                                </div>
                                <div class="text-muted small">
                                    {{ $user->approval_status === 'approved' ? 'Account approved' : ($user->approval_status === 'rejected' ? 'Account rejected' : 'Awaiting approval') }}
                                </div>
                                <small class="text-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                    <i class="fas fa-{{ $user->approval_status === 'approved' ? 'check' : ($user->approval_status === 'rejected' ? 'times' : 'clock') }}"></i> 
                                    {{ $user->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                        @empty
                        <div class="text-center">
                            <p class="text-muted">No recent activities</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('user-management.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add User
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- User Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        User Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $pendingUsers->count() + $approvedUsers->count() + $rejectedUsers->count() }}</h5>
                                <span class="description-text text-info">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $approvedUsers->count() }}</h5>
                                <span class="description-text text-success">APPROVED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $pendingUsers->count() }}</h5>
                                <span class="description-text text-warning">PENDING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $rejectedUsers->count() }}</h5>
                                <span class="description-text text-danger">REJECTED</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>

    <!-- Modals -->
    <!-- Individual Approve User Modal -->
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
                            <strong>Account Approval:</strong> This action will grant <strong id="approveUserName"></strong> full access to the system.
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

    <!-- Individual Reject User Modal -->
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
                            <strong>Account Rejection:</strong> This will deny access to <strong id="rejectUserName"></strong>.
                        </div>

                        <div class="form-group">
                            <label for="rejection_reason">
                                <i class="fas fa-comment mr-2"></i>Reason for rejection <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" 
                                placeholder="Please provide a reason for rejecting this user..." required></textarea>
                            <small class="form-text text-muted">This reason will be recorded for reference.</small>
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

    <!-- Toggle Active Status Modal -->
    <div class="modal fade" id="toggleActiveModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" id="toggleModalContent">
                <div class="modal-header" id="toggleModalHeader">
                    <h4 class="modal-title" id="toggleModalTitle">
                        <i class="fas fa-user-cog mr-2"></i>
                        Change User Status
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="toggleActiveForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" id="toggleIcon" style="width: 80px; height: 80px;">
                                <i class="fa-2x text-white" id="toggleIconElement"></i>
                            </div>
                            <h5 id="toggleModalText">Change User Status</h5>
                        </div>
                        
                        <div class="alert" id="toggleAlert">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong id="toggleAlertText">Status Change:</strong> <span id="toggleAlertDesc"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn" id="toggleSubmitBtn">
                            <i class="fas fa-user-cog mr-2"></i><span id="toggleSubmitText">Change Status</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Delete User Account
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-danger rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-user-times fa-2x text-white"></i>
                            </div>
                            <h5>Delete User Account</h5>
                        </div>
                        
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Warning:</strong> You are about to permanently delete <strong id="deleteUserName"></strong>'s account. This action cannot be undone.
                        </div>

                        <div class="card border-danger">
                            <div class="card-body">
                                <h6><i class="fas fa-info-circle mr-2"></i>What will happen:</h6>
                                <ul class="mb-0">
                                    <li>User account will be permanently removed</li>
                                    <li>All user data will be deleted</li>
                                    <li>User will lose access to the system immediately</li>
                                    <li>This action cannot be reversed</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i>Delete User Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Approve Modal -->
    <div class="modal fade" id="bulkApproveModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-success">
                <div class="modal-header bg-success text-white">
                    <h4 class="modal-title">
                        <i class="fas fa-check-double mr-2"></i>
                        Bulk Approve Users
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="bulkApproveForm" method="POST" action="{{ route('user-management.bulk-approve') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-success rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-users-cog fa-2x text-white"></i>
                            </div>
                            <h5>Bulk Approve Selected Users</h5>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Bulk Approval:</strong> This will approve all selected users and grant them system access.
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-list mr-2"></i>Selected Users for Approval</h6>
                            </div>
                            <div class="card-body">
                                <div id="selectedUsersForApproval"></div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="send_bulk_approval_email" name="send_approval_email" value="1" checked>
                                <label class="custom-control-label" for="send_bulk_approval_email">
                                    Send approval notification emails to all users
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-double mr-2"></i>Approve Selected Users
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Reject Modal -->
    <div class="modal fade" id="bulkRejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h4 class="modal-title">
                        <i class="fas fa-times-circle mr-2"></i>
                        Bulk Reject Users
                    </h4>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="bulkRejectForm" method="POST" action="{{ route('user-management.bulk-reject') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-danger rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-users-slash fa-2x text-white"></i>
                            </div>
                            <h5>Bulk Reject Selected Users</h5>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Bulk Rejection:</strong> This will reject all selected users and deny them system access.
                        </div>

                        <div class="form-group">
                            <label for="bulk_rejection_reason">
                                <i class="fas fa-comment mr-2"></i>Reason for rejection <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="bulk_rejection_reason" name="rejection_reason" rows="4" 
                                placeholder="Please provide a reason for rejecting these users..." required></textarea>
                            <small class="form-text text-muted">This reason will be applied to all selected users.</small>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-list mr-2"></i>Selected Users for Rejection</h6>
                            </div>
                            <div class="card-body">
                                <div id="selectedUsersForRejection"></div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="send_bulk_rejection_email" name="send_rejection_email" value="1" checked>
                                <label class="custom-control-label" for="send_bulk_rejection_email">
                                    Send rejection notification emails to all users
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-ban mr-2"></i>Reject Selected Users
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.user-chart {
    border: 2px dashed #dee2e6;
    border-radius: 0.25rem;
}
</style>
@stop

@section('js')
<script>
// User Status Distribution Chart
$(function() {
    var ctx = document.getElementById('userChart').getContext('2d');
    var userChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                data: [{{ $pendingUsers->count() }}, {{ $approvedUsers->count() }}, {{ $rejectedUsers->count() }}],
                backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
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

// JavaScript Functions
function toggleAllPending() {
    const selectAll = document.getElementById('selectAllPending');
    const checkboxes = document.querySelectorAll('.pending-user');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function approveUser(userId) {
    // Set form action and show modal
    document.getElementById('approveForm').action = `/user-management/${userId}/approve`;
    $('#approveModal').modal('show');
}

function showRejectModal(userId, userName) {
    document.getElementById('rejectUserName').textContent = userName;
    document.getElementById('rejectForm').action = `/user-management/${userId}/reject`;
    document.getElementById('rejection_reason').value = '';
    $('#rejectModal').modal('show');
}

function toggleActive(userId) {
    // Set form action
    document.getElementById('toggleActiveForm').action = `/user-management/${userId}/toggle-active`;
    
    // Configure modal based on current status - you'd need to pass current status or determine it
    // For now, show a generic modal
    document.getElementById('toggleModalText').textContent = 'Change User Status';
    document.getElementById('toggleAlertDesc').textContent = 'This will change the user\'s active status.';
    document.getElementById('toggleIcon').className = 'bg-warning rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3';
    document.getElementById('toggleIconElement').className = 'fas fa-user-cog fa-2x text-white';
    document.getElementById('toggleAlert').className = 'alert alert-info';
    document.getElementById('toggleSubmitBtn').className = 'btn btn-warning';
    document.getElementById('toggleSubmitText').textContent = 'Change Status';
    
    $('#toggleActiveModal').modal('show');
}

function deleteUser(userId, userName) {
    document.getElementById('deleteUserName').textContent = userName;
    document.getElementById('deleteForm').action = `/user-management/${userId}`;
    $('#deleteModal').modal('show');
}

function showBulkApproveModal() {
    const selectedUsers = document.querySelectorAll('.pending-user:checked');
    if (selectedUsers.length === 0) {
        alert('Please select at least one user to approve.');
        return;
    }

    const container = document.getElementById('selectedUsersForApproval');
    container.innerHTML = '';
    
    selectedUsers.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'user_ids[]';
        input.value = checkbox.value;
        container.appendChild(input);
    });

    $('#bulkApproveModal').modal('show');
}

function showBulkRejectModal() {
    const selectedUsers = document.querySelectorAll('.pending-user:checked');
    if (selectedUsers.length === 0) {
        alert('Please select at least one user to reject.');
        return;
    }

    const container = document.getElementById('selectedUsersForRejection');
    container.innerHTML = '';
    
    selectedUsers.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'user_ids[]';
        input.value = checkbox.value;
        container.appendChild(input);
    });

    document.getElementById('bulk_rejection_reason').value = '';
    $('#bulkRejectModal').modal('show');
}

// Export and Print functions
function exportUsers() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printUsers() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="role_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('role', this.value);
    } else {
        params.delete('role');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('search', this.value);
        } else {
            params.delete('search');
        }
        window.location.search = params.toString();
    }
});

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
