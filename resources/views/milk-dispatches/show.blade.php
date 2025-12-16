@extends('layouts.dashboard')

@section('title', 'Milk Dispatch Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Milk Dispatch #{{ $dispatch->id }} <small class="text-muted">({{ $dispatch->destination }})</small></h1>
            <p class="text-muted mb-0">Detailed information about this milk dispatch record</p>
        </div>
        <div>
            <a href="{{ route('milk-dispatches.dispatches.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dispatches
            </a>
            <a href="{{ route('milk-dispatches.dispatches.edit', $dispatch) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Dispatch
            </a>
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

    <!-- Dispatch Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-truck-loading"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dispatch Volume</span>
                    <span class="info-box-number">{{ number_format($dispatch->quantity, 2) }} <small>L</small></span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min($dispatch->quantity / 10, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        From storage batch {{ $dispatch->milkStorage->batch_number ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dispatch Date</span>
                    <span class="info-box-number">{{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> {{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->format('Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Destination</span>
                    <span class="info-box-number">{{ Str::limit($dispatch->destination, 15) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-location-arrow"></i> {{ $dispatch->recipient_name }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon 
                    @if($dispatch->status == 'delivered') bg-success
                    @elseif($dispatch->status == 'dispatched') bg-info
                    @elseif($dispatch->status == 'cancelled') bg-danger
                    @else bg-secondary
                    @endif elevation-1">
                    <i class="fas fa-flag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($dispatch->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar 
                            @if($dispatch->status == 'delivered') bg-success
                            @elseif($dispatch->status == 'dispatched') bg-info
                            @elseif($dispatch->status == 'cancelled') bg-danger
                            @else bg-secondary
                            @endif" 
                            style="width: {{ $dispatch->status == 'delivered' ? '100' : ($dispatch->status == 'dispatched' ? '60' : '30') }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current dispatch status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Dispatch Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="dispatchTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="transport-tab" data-toggle="tab" href="#transport" role="tab" aria-controls="transport" aria-selected="false">
                                <i class="fas fa-truck mr-1"></i> Transport
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="recipient-tab" data-toggle="tab" href="#recipient" role="tab" aria-controls="recipient" aria-selected="false">
                                <i class="fas fa-user mr-1"></i> Recipient
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">
                                <i class="fas fa-check-circle mr-1"></i> Quality & Notes
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="dispatchTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Dispatch ID</th>
                                                <td>{{ $dispatch->id }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-warehouse mr-2 text-success"></i>Storage Batch</th>
                                                <td>
                                                    @if($dispatch->milkStorage)
                                                        <a href="{{ route('milk-storage.storage.show', $dispatch->milkStorage) }}" class="badge badge-info">
                                                            {{ $dispatch->milkStorage->batch_number }}
                                                        </a>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-pin mr-2 text-info"></i>Storage Location</th>
                                                <td>{{ $dispatch->milkStorage->storage_location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-warning"></i>Dispatch Date</th>
                                                <td>{{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flask mr-2 text-primary"></i>Quantity</th>
                                                <td><span class="badge badge-primary">{{ number_format($dispatch->quantity, 2) }} L</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Destination</th>
                                                <td>{{ $dispatch->destination }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if($dispatch->status == 'dispatched')
                                                        <span class="badge badge-warning">Dispatched</span>
                                                    @elseif($dispatch->status == 'delivered')
                                                        <span class="badge badge-success">Delivered</span>
                                                    @elseif($dispatch->status == 'cancelled')
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-secondary"></i>Recorded By</th>
                                                <td>{{ $dispatch->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-success"></i>Created At</th>
                                                <td>{{ is_string($dispatch->created_at) ? $dispatch->created_at : $dispatch->created_at->format('M d, Y H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-history mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ is_string($dispatch->updated_at) ? $dispatch->updated_at : $dispatch->updated_at->format('M d, Y H:i:s') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Transport Tab -->
                        <div class="tab-pane fade" id="transport" role="tabpanel" aria-labelledby="transport-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-truck mr-2"></i>Transport Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-car mr-2 text-primary"></i>Vehicle Information</th>
                                                <td>{{ $dispatch->vehicle_info ?: 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-tie mr-2 text-success"></i>Driver Name</th>
                                                <td>{{ $dispatch->driver_name ?: 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-info"></i>Driver Contact</th>
                                                <td>{{ $dispatch->driver_contact ?: 'N/A' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Recipient Tab -->
                        <div class="tab-pane fade" id="recipient" role="tabpanel" aria-labelledby="recipient-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-user mr-2"></i>Recipient Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-signature mr-2 text-primary"></i>Recipient Name</th>
                                                <td>{{ $dispatch->recipient_name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-success"></i>Recipient Contact</th>
                                                <td>{{ $dispatch->recipient_contact ?: 'N/A' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Quality & Notes Tab -->
                        <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-check-circle mr-2"></i>Quality Check & Notes</h5>
                                    
                                    <div class="form-group">
                                        <label><strong>Quality Check</strong></label>
                                        <div class="p-3 bg-light rounded">
                                            {!! nl2br(e($dispatch->quality_check)) ?: '<em class="text-muted">No quality check information recorded.</em>' !!}
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label><strong>Additional Notes</strong></label>
                                        <div class="p-3 bg-light rounded">
                                            {!! nl2br(e($dispatch->notes)) ?: '<em class="text-muted">No additional notes recorded.</em>' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('milk-dispatches.dispatches.destroy', $dispatch) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this dispatch record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Dispatch
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Dispatch Status Card -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Dispatch Status</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($dispatch->status == 'delivered')
                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                            <h4 class="text-success">Delivered Successfully</h4>
                        @elseif($dispatch->status == 'dispatched')
                            <i class="fas fa-truck fa-4x text-info mb-3"></i>
                            <h4 class="text-info">In Transit</h4>
                        @elseif($dispatch->status == 'cancelled')
                            <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                            <h4 class="text-danger">Cancelled</h4>
                        @else
                            <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                            <h4 class="text-warning">Pending</h4>
                        @endif
                    </div>
                    
                    <div class="text-center">
                        <button type="button" class="btn btn-warning btn-block" data-toggle="modal" data-target="#updateStatusModal">
                            <i class="fas fa-sync-alt mr-2"></i>Update Status
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ number_format($dispatch->quantity, 1) }}L</h5>
                                <span class="description-text">TOTAL VOLUME</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->diffForHumans() }}</h5>
                                <span class="description-text">DATE/TIME</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ Str::limit($dispatch->destination, 10) }}</h5>
                                <span class="description-text">DESTINATION</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ ucfirst($dispatch->status) }}</h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('milk-dispatches.dispatches.edit', $dispatch) }}" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Dispatch
                        </a>
                        <button type="button" class="btn btn-warning btn-block mb-2" data-toggle="modal" data-target="#updateStatusModal">
                            <i class="fas fa-sync-alt mr-2"></i>Update Status
                        </button>
                        <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash mr-2"></i>Delete Record
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.badge-pink {
    background-color: #ff69b4;
    color: white;
}

.text-pink {
    color: #ff69b4 !important;
}

.d-grid {
    display: grid !important;
}

.gap-2 {
    gap: 0.5rem !important;
}
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStatusModalLabel">Update Dispatch Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('milk-dispatches.dispatches.update', $dispatch) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">Select New Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="dispatched" {{ $dispatch->status == 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                            <option value="delivered" {{ $dispatch->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $dispatch->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_notes">Status Update Notes</label>
                        <textarea name="status_notes" id="status_notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this milk dispatch record?</p>
                <p><strong>Date:</strong> {{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->format('M d, Y') }}</p>
                <p><strong>Quantity:</strong> {{ number_format($dispatch->quantity, 2) }} L</p>
                <p><strong>Destination:</strong> {{ $dispatch->destination }}</p>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> Warning: This will return the milk quantity back to storage.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('milk-dispatches.dispatches.destroy', $dispatch) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
