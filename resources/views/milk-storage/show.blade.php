@extends('layouts.dashboard')

@section('title', 'Milk Storage Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>Milk Storage Batch {{ $storage->batch_number }} <small class="text-muted">({{ $storage->storage_location }})</small></h1>
            <p class="text-muted mb-0">Detailed information about this milk storage batch</p>
        </div>
        <div>
            <a href="{{ route('milk-storage.storage.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Storage
            </a>
            <a href="{{ route('milk-storage.storage.edit', $storage) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Storage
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

    <!-- Storage Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Storage Volume</span>
                    <span class="info-box-number">{{ number_format($storage->current_volume, 2) }} <small>L</small></span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min($storage->current_volume / 10, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        From {{ $storage->milkRecords->count() }} milk records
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
                    <span class="info-box-text">Storage Date</span>
                    <span class="info-box-number">{{ is_string($storage->storage_date) ? $storage->storage_date : $storage->storage_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> {{ is_string($storage->storage_date) ? $storage->storage_date : $storage->storage_date->format('Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-thermometer-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Temperature</span>
                    <span class="info-box-number">{{ $storage->temperature ? number_format($storage->temperature, 1) : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-thermometer-half"></i> {{ $storage->temperature ? '°C' : 'Not recorded' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon 
                    @if($storage->status == 'in_storage') bg-success
                    @elseif($storage->status == 'dispatched') bg-info
                    @elseif($storage->status == 'expired') bg-danger
                    @else bg-secondary
                    @endif elevation-1">
                    <i class="fas fa-flag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">
                        @if($storage->status == 'in_storage')
                            In Storage
                        @elseif($storage->status == 'dispatched')
                            Dispatched
                        @elseif($storage->status == 'expired')
                            Expired
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar 
                            @if($storage->status == 'in_storage') bg-success
                            @elseif($storage->status == 'dispatched') bg-info
                            @elseif($storage->status == 'expired') bg-danger
                            @else bg-secondary
                            @endif" 
                            style="width: {{ $storage->status == 'in_storage' ? '100' : ($storage->status == 'dispatched' ? '60' : '30') }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current storage status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Storage Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="storageTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">
                                <i class="fas fa-check-circle mr-1"></i> Quality
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="milk-records-tab" data-toggle="tab" href="#milk-records" role="tab" aria-controls="milk-records" aria-selected="false">
                                <i class="fas fa-tint mr-1"></i> Milk Records
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="dispatches-tab" data-toggle="tab" href="#dispatches" role="tab" aria-controls="dispatches" aria-selected="false">
                                <i class="fas fa-truck mr-1"></i> Dispatches
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="storageTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Batch Number</th>
                                                <td>{{ $storage->batch_number }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-pin mr-2 text-success"></i>Storage Location</th>
                                                <td>{{ $storage->storage_location }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-warning"></i>Storage Date</th>
                                                <td>{{ is_string($storage->storage_date) ? $storage->storage_date : $storage->storage_date->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flask mr-2 text-primary"></i>Current Volume</th>
                                                <td><span class="badge badge-primary">{{ number_format($storage->current_volume, 2) }} L</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-thermometer-half mr-2 text-warning"></i>Temperature</th>
                                                <td>{{ $storage->temperature ? number_format($storage->temperature, 1) . ' °C' : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-info"></i>Status</th>
                                                <td>
                                                    @if($storage->status == 'in_storage')
                                                        <span class="badge badge-success">In Storage</span>
                                                    @elseif($storage->status == 'dispatched')
                                                        <span class="badge badge-info">Dispatched</span>
                                                    @elseif($storage->status == 'expired')
                                                        <span class="badge badge-danger">Expired</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-secondary"></i>Recorded By</th>
                                                <td>{{ $storage->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-success"></i>Created At</th>
                                                <td>{{ is_string($storage->created_at) ? $storage->created_at : $storage->created_at->format('M d, Y H:i:s') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-history mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ is_string($storage->updated_at) ? $storage->updated_at : $storage->updated_at->format('M d, Y H:i:s') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Quality Tab -->
                        <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-check-circle mr-2"></i>Quality Information</h5>
                                    
                                    <div class="form-group">
                                        <label><strong>Quality Test Results</strong></label>
                                        <div class="p-3 bg-light rounded">
                                            {!! nl2br(e($storage->quality_test_results)) ?: '<em class="text-muted">No quality test results recorded.</em>' !!}
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label><strong>Additional Notes</strong></label>
                                        <div class="p-3 bg-light rounded">
                                            {!! nl2br(e($storage->notes)) ?: '<em class="text-muted">No additional notes recorded.</em>' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Milk Records Tab -->
                        <div class="tab-pane fade" id="milk-records" role="tabpanel" aria-labelledby="milk-records-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-tint mr-2"></i>Milk Records ({{ $storage->milkRecords->count() }})</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Cow</th>
                                            <th>Session</th>
                                            <th>Quantity (L)</th>
                                            <th>Milker</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($storage->milkRecords as $record)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ is_string($record->record_date) ? $record->record_date : $record->record_date->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('cows.show', $record->cow) }}" class="text-primary">
                                                        {{ $record->cow->tag_id }} - {{ $record->cow->name ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td><span class="badge badge-info">{{ ucfirst($record->session) }}</span></td>
                                                <td><strong>{{ number_format($record->quantity, 2) }} L</strong></td>
                                                <td>{{ $record->milker_name ?? 'N/A' }}</td>
                                                <td>
                                                    <a href="{{ route('milk-records.records.show', $record) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="fas fa-tint fa-2x mb-2"></i>
                                                    <br>No milk records associated with this storage.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Dispatches Tab -->
                        <div class="tab-pane fade" id="dispatches" role="tabpanel" aria-labelledby="dispatches-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-truck mr-2"></i>Milk Dispatches ({{ $milkDispatches->count() }})</h5>
                                @if($storage->status == 'in_storage')
                                    <a href="{{ route('milk-dispatches.dispatches.create', ['storage_id' => $storage->id]) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus mr-1"></i> Create Dispatch
                                    </a>
                                @endif
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Quantity (L)</th>
                                            <th>Destination</th>
                                            <th>Vehicle</th>
                                            <th>Status</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($milkDispatches as $dispatch)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ is_string($dispatch->dispatch_date) ? $dispatch->dispatch_date : $dispatch->dispatch_date->format('M d, Y') }}</td>
                                                <td><strong>{{ number_format($dispatch->quantity, 2) }} L</strong></td>
                                                <td>{{ $dispatch->destination }}</td>
                                                <td>{{ $dispatch->vehicle_info ?? 'N/A' }}</td>
                                                <td>
                                                    @if($dispatch->status == 'dispatched')
                                                        <span class="badge badge-warning">Dispatched</span>
                                                    @elseif($dispatch->status == 'delivered')
                                                        <span class="badge badge-success">Delivered</span>
                                                    @elseif($dispatch->status == 'cancelled')
                                                        <span class="badge badge-danger">Cancelled</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('milk-dispatches.dispatches.show', $dispatch) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="fas fa-truck fa-2x mb-2"></i>
                                                    <br>No dispatches from this storage.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('milk-storage.storage.destroy', $storage) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this storage record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Storage
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Storage Status Card -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Storage Status</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($storage->status == 'in_storage')
                            <i class="fas fa-warehouse fa-4x text-success mb-3"></i>
                            <h4 class="text-success">In Storage</h4>
                        @elseif($storage->status == 'dispatched')
                            <i class="fas fa-truck fa-4x text-info mb-3"></i>
                            <h4 class="text-info">Dispatched</h4>
                        @elseif($storage->status == 'expired')
                            <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                            <h4 class="text-danger">Expired</h4>
                        @else
                            <i class="fas fa-clock fa-4x text-warning mb-3"></i>
                            <h4 class="text-warning">Unknown</h4>
                        @endif
                    </div>
                    
                    @if($storage->status == 'in_storage')
                        <div class="text-center">
                            <a href="{{ route('milk-dispatches.dispatches.create', ['storage_id' => $storage->id]) }}" class="btn btn-success btn-block">
                                <i class="fas fa-truck mr-2"></i>Create Dispatch
                            </a>
                        </div>
                    @endif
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
                                <h5 class="description-header text-success">{{ number_format($storage->current_volume, 1) }}L</h5>
                                <span class="description-text">TOTAL VOLUME</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $storage->milkRecords->count() }}</h5>
                                <span class="description-text">MILK RECORDS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $storage->temperature ? number_format($storage->temperature, 1) : 'N/A' }}</h5>
                                <span class="description-text">TEMPERATURE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ $milkDispatches->count() }}</h5>
                                <span class="description-text">DISPATCHES</span>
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
                        <a href="{{ route('milk-storage.storage.edit', $storage) }}" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Storage
                        </a>
                        @if($storage->status == 'in_storage')
                            <a href="{{ route('milk-dispatches.dispatches.create', ['storage_id' => $storage->id]) }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-truck mr-2"></i>Create Dispatch
                            </a>
                        @endif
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
                <p>Are you sure you want to delete this milk storage record?</p>
                <p><strong>Batch:</strong> {{ $storage->batch_number }}</p>
                <p><strong>Date:</strong> {{ is_string($storage->storage_date) ? $storage->storage_date : $storage->storage_date->format('M d, Y') }}</p>
                <p><strong>Volume:</strong> {{ number_format($storage->current_volume, 2) }} L</p>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> Warning: This will also update all associated milk records to mark them as not stored.
                </div>
                
                @if($milkDispatches->count() > 0)
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> This storage has {{ $milkDispatches->count() }} associated dispatch(es). Deleting this storage may cause data inconsistencies.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('milk-storage.storage.destroy', $storage) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
