@extends('layouts.dashboard')

@section('title', 'Production Cycle Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-sync-alt mr-2"></i>Production Cycle Management</h1>
            <p class="text-muted mb-0">Monitor and manage production cycles across all farms</p>
        </div>
        <div>
            <a href="{{ route('poultry.cycles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Cycle
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-sync-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cycles</span>
                    <span class="info-box-number">{{ $cycles->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> All
                        </span>
                        production cycles
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-play-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Cycles</span>
                    <span class="info-box-number">{{ $cycles->where('status', 'active')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $cycles->total() > 0 ? round(($cycles->where('status', 'active')->count() / $cycles->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Running
                        </span>
                        cycles now
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Planned Cycles</span>
                    <span class="info-box-number">{{ $cycles->where('status', 'planned')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $cycles->total() > 0 ? round(($cycles->where('status', 'planned')->count() / $cycles->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> Upcoming
                        </span>
                        cycles scheduled
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-secondary elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Completed Cycles</span>
                    <span class="info-box-number">{{ $cycles->where('status', 'completed')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-secondary" style="width: {{ $cycles->total() > 0 ? round(($cycles->where('status', 'completed')->count() / $cycles->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Finished
                        </span>
                        cycles archived
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Cycle Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Cycle Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="broiler" {{ request('cycle_type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                <option value="layer" {{ request('cycle_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                <option value="mixed" {{ request('cycle_type') == 'mixed' ? 'selected' : '' }}>Mixed</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Planned</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Cycle Details</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th>Period</th>
                                    <th>Duration</th>
                                    <th>Batches</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cycles as $cycle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-sync-alt text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $cycle->cycle_name }}</div>
                                                <small class="text-muted">{{ $cycle->cycle_number }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $cycle->farm->name }}</div>
                                            <small class="text-muted">{{ $cycle->farm->code ?? $cycle->farm->farm_code ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $cycleType = $cycle->cycle_type ?? $cycle->production_type ?? 'mixed';
                                        @endphp
                                        @if($cycleType == 'broiler')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-drumstick-bite"></i> Broiler
                                            </span>
                                        @elseif($cycleType == 'layer')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-egg"></i> Layer
                                            </span>
                                        @else
                                            <span class="badge badge-info">
                                                <i class="fas fa-layer-group"></i> Mixed
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-alt"></i> 
                                                {{ \Carbon\Carbon::parse($cycle->start_date)->format('M d, Y') }}
                                            </small>
                                        </div>
                                        @if($cycle->expected_end_date)
                                            <div>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-check"></i> 
                                                    {{ \Carbon\Carbon::parse($cycle->expected_end_date)->format('M d, Y') }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $startDate = \Carbon\Carbon::parse($cycle->start_date);
                                            $endDate = $cycle->actual_end_date ? \Carbon\Carbon::parse($cycle->actual_end_date) : ($cycle->expected_end_date ? \Carbon\Carbon::parse($cycle->expected_end_date) : now());
                                            $duration = $startDate->diffInDays($endDate);
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ $duration }}</div>
                                            <small class="text-muted">days</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $batchCount = $cycle->batches->count() ?? 0;
                                        @endphp
                                        <span class="badge badge-{{ $batchCount > 0 ? 'info' : 'secondary' }}">
                                            <i class="fas fa-layer-group"></i> {{ $batchCount }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($cycle->status == 'active')
                                            <span class="badge badge-success">
                                                <i class="fas fa-play-circle"></i> Active
                                            </span>
                                        @elseif ($cycle->status == 'planned')
                                            <span class="badge badge-info">
                                                <i class="fas fa-clock"></i> Planned
                                            </span>
                                        @elseif ($cycle->status == 'completed')
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-check-circle"></i> Completed
                                            </span>
                                        @elseif ($cycle->status == 'cancelled')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i> Cancelled
                                            </span>
                                        @else
                                            <span class="badge badge-dark">{{ ucfirst($cycle->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.cycles.show', $cycle) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($cycle->status != 'completed' && $cycle->status != 'cancelled')
                                            <a href="{{ route('poultry.cycles.edit', $cycle) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                            @if($cycle->batches->count() == 0)
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $cycle->id }})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-sync-alt fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Production Cycles Found</h5>
                                            <p class="text-muted">Start by creating your first production cycle.</p>
                                            <a href="{{ route('poultry.cycles.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add New Cycle
                                            </a>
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
                        {{ $cycles->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $cycles->firstItem() ?? 0 }} to {{ $cycles->lastItem() ?? 0 }} of {{ $cycles->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Cycle Types Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Cycle Types
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                @php
                                    $broilerCount = $cycles->filter(function($c) {
                                        return ($c->cycle_type ?? $c->production_type ?? '') == 'broiler';
                                    })->count();
                                @endphp
                                <h5 class="description-header text-danger">{{ $broilerCount }}</h5>
                                <span class="description-text">BROILER</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                @php
                                    $layerCount = $cycles->filter(function($c) {
                                        return ($c->cycle_type ?? $c->production_type ?? '') == 'layer';
                                    })->count();
                                @endphp
                                <h5 class="description-header text-warning">{{ $layerCount }}</h5>
                                <span class="description-text">LAYER</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                @php
                                    $mixedCount = $cycles->filter(function($c) {
                                        return ($c->cycle_type ?? $c->production_type ?? '') == 'mixed';
                                    })->count();
                                @endphp
                                <h5 class="description-header text-info">{{ $mixedCount }}</h5>
                                <span class="description-text">MIXED</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Status Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Status Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalActive = $cycles->where('status', 'active')->count();
                        $totalPlanned = $cycles->where('status', 'planned')->count();
                        $totalCompleted = $cycles->where('status', 'completed')->count();
                        $totalCancelled = $cycles->where('status', 'cancelled')->count();
                        $grandTotal = $cycles->count() > 0 ? $cycles->count() : 1;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Active Cycles</div>
                            <div class="text-muted small">{{ $totalActive }} cycles running</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ round(($totalActive / $grandTotal) * 100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ round(($totalActive / $grandTotal) * 100, 1) }}% of total</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Planned Cycles</div>
                            <div class="text-muted small">{{ $totalPlanned }} cycles scheduled</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ round(($totalPlanned / $grandTotal) * 100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ round(($totalPlanned / $grandTotal) * 100, 1) }}% of total</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-secondary">Completed Cycles</div>
                            <div class="text-muted small">{{ $totalCompleted }} cycles finished</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-secondary" style="width: {{ round(($totalCompleted / $grandTotal) * 100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ round(($totalCompleted / $grandTotal) * 100, 1) }}% of total</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-layer-group mr-1"></i>View All Batches
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Stats -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $cycles->where('status', 'active')->count() }}</h5>
                                <span class="description-text text-success">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $cycles->where('status', 'planned')->count() }}</h5>
                                <span class="description-text text-info">PLANNED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $cycles->where('status', 'completed')->count() }}</h5>
                                <span class="description-text text-secondary">COMPLETED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $cycles->where('status', 'cancelled')->count() }}</h5>
                                <span class="description-text text-danger">CANCELLED</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.farms.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-industry mr-1"></i>View Farms
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.houses.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-home mr-1"></i>View Houses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->

    <!-- Advanced Search Modal -->
    <div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-search mr-2"></i>Advanced Search
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('poultry.cycles.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_name">Cycle Name</label>
                                    <input type="text" class="form-control" id="cycle_name" name="cycle_name" value="{{ request('cycle_name') }}" placeholder="Enter cycle name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_number">Cycle Number</label>
                                    <input type="text" class="form-control" id="cycle_number" name="cycle_number" value="{{ request('cycle_number') }}" placeholder="Enter cycle number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_id">Farm</label>
                                    <select class="form-control" id="farm_id" name="farm_id">
                                        <option value="">All Farms</option>
                                        @foreach($farms as $farm)
                                            <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_type">Cycle Type</label>
                                    <select class="form-control" id="cycle_type" name="cycle_type">
                                        <option value="">All Types</option>
                                        <option value="broiler" {{ request('cycle_type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                        <option value="layer" {{ request('cycle_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                        <option value="mixed" {{ request('cycle_type') == 'mixed' ? 'selected' : '' }}>Mixed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="planned" {{ request('status') == 'planned' ? 'selected' : '' }}>Planned</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.cycles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo mr-1"></i>Reset
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
.table td {
    vertical-align: middle;
}
.info-box-number {
    font-size: 1.8rem;
    font-weight: 700;
}
.progress {
    background-color: #f4f4f4;
}
.description-header {
    margin: 0;
    padding: 0;
    font-weight: bold;
    font-size: 1.5rem;
}
.description-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
}
</style>
@stop

@section('js')
<script>
// Filter functions
function filterByType(type) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (type) {
        url.searchParams.set('cycle_type', type);
    } else {
        url.searchParams.delete('cycle_type');
    }
    
    window.location.href = url.toString();
}

function filterByStatus(status) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    
    window.location.href = url.toString();
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! All associated data will be deleted.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '/poultry/cycles/' + id;
            
            var methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            var tokenField = document.createElement('input');
            tokenField.type = 'hidden';
            tokenField.name = '_token';
            tokenField.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(tokenField);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
