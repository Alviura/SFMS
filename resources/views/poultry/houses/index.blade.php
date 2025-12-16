@extends('layouts.dashboard')

@section('title', 'Poultry House Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-home mr-2"></i>Poultry House Management</h1>
            <p class="text-muted mb-0">Monitor and manage your poultry house facilities</p>
        </div>
        <div>
            <a href="{{ route('poultry.houses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New House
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
                    <i class="fas fa-home"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Houses</span>
                    <span class="info-box-number">{{ $houses->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Active
                        </span>
                        house structures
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
                    <span class="info-box-text">Available Houses</span>
                    <span class="info-box-number">{{ $availableHouses ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $houses->total() > 0 ? round(($availableHouses / $houses->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Ready
                        </span>
                        for new batches
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Occupied Houses</span>
                    <span class="info-box-number">{{ $occupiedHouses ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $houses->total() > 0 ? round(($occupiedHouses / $houses->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> Housing
                        </span>
                        active batches
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-percentage"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Occupancy</span>
                    <span class="info-box-number">{{ number_format($averageOccupancy ?? 0, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $averageOccupancy ?? 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ ($averageOccupancy ?? 0) > 70 ? 'success' : 'warning' }}">
                            <i class="fas fa-caret-{{ ($averageOccupancy ?? 0) > 70 ? 'up' : 'down' }}"></i> Utilization
                        </span>
                        rate across houses
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- House Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        House Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="broiler" {{ request('type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                <option value="layer" {{ request('type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                <option value="breeder" {{ request('type') == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                <option value="chick" {{ request('type') == 'chick' ? 'selected' : '' }}>Chick</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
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
                                    <th>House Details</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th>Capacity</th>
                                    <th>Occupancy</th>
                                    <th>Current Batch</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($houses as $house)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-home text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $house->name }}</div>
                                                <small class="text-muted">{{ $house->house_number }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $house->farm->name }}</div>
                                            <small class="text-muted">{{ $house->farm->location ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($house->house_type == 'broiler')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-drumstick-bite"></i> Broiler
                                            </span>
                                        @elseif($house->house_type == 'layer')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-egg"></i> Layer
                                            </span>
                                        @elseif($house->house_type == 'breeder')
                                            <span class="badge badge-success">
                                                <i class="fas fa-dove"></i> Breeder
                                            </span>
                                        @else
                                            <span class="badge badge-info">
                                                <i class="fas fa-kiwi-bird"></i> {{ ucfirst($house->house_type) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($house->capacity) }}</div>
                                            <small class="text-muted">birds capacity</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $occupancy = $house->current_occupancy ?? 0;
                                            $occupancyPercent = $house->capacity > 0 ? ($occupancy / $house->capacity) * 100 : 0;
                                            $badgeClass = $occupancyPercent > 90 ? 'danger' : ($occupancyPercent > 70 ? 'warning' : 'success');
                                        @endphp
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $badgeClass }}" 
                                                 style="width: {{ min($occupancyPercent, 100) }}%"
                                                 role="progressbar"
                                                 aria-valuenow="{{ $occupancyPercent }}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100">
                                                {{ number_format($occupancyPercent, 0) }}%
                                            </div>
                                        </div>
                                        <small class="text-muted text-center d-block">
                                            {{ number_format($occupancy) }} / {{ number_format($house->capacity) }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($house->currentBatch)
                                            <div>
                                                <div class="font-weight-bold">{{ $house->currentBatch->batch_number }}</div>
                                                <small class="text-muted">Age: {{ $house->currentBatch->age_in_days ?? 0 }} days</small>
                                            </div>
                                        @else
                                            <span class="badge badge-secondary">No batch</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($house->status == 'active')
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Active
                                            </span>
                                        @elseif ($house->status == 'inactive')
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-times-circle"></i> Inactive
                                            </span>
                                        @elseif ($house->status == 'maintenance')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-tools"></i> Maintenance
                                            </span>
                                        @else
                                            <span class="badge badge-dark">{{ ucfirst($house->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.houses.show', $house) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.houses.edit', $house) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $house->id }})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-home fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No House Records</h5>
                                            <p class="text-muted">Start by adding your first poultry house.</p>
                                            <a href="{{ route('poultry.houses.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add New House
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
                        {{ $houses->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $houses->firstItem() ?? 0 }} to {{ $houses->lastItem() ?? 0 }} of {{ $houses->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- House Types Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        House Types
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-danger">{{ $houses->where('house_type', 'broiler')->count() }}</h5>
                                <span class="description-text">BROILER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ $houses->where('house_type', 'layer')->count() }}</h5>
                                <span class="description-text">LAYER</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $houses->where('house_type', 'breeder')->count() }}</h5>
                                <span class="description-text">BREEDER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $houses->where('house_type', 'chick')->count() }}</h5>
                                <span class="description-text">CHICK</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Capacity Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Capacity Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalCapacity = $houses->sum('capacity');
                        $totalOccupied = $houses->sum('current_occupancy');
                        $totalAvailable = $totalCapacity - $totalOccupied;
                        $overallUtilization = $totalCapacity > 0 ? round(($totalOccupied / $totalCapacity) * 100, 1) : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Capacity</div>
                            <div class="text-muted small">{{ number_format($totalCapacity) }} birds capacity</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">Across all houses</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Current Occupancy</div>
                            <div class="text-muted small">{{ number_format($totalOccupied) }} birds housed</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ $overallUtilization }}%"></div>
                            </div>
                            <small class="text-muted">{{ $overallUtilization }}% utilization</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Available Space</div>
                            <div class="text-muted small">{{ number_format($totalAvailable) }} birds capacity</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: {{ 100 - $overallUtilization }}%"></div>
                            </div>
                            <small class="text-muted">Ready for placement</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.farms.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-industry mr-1"></i>View All Farms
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
                                <h5 class="description-header">{{ $houses->where('status', 'active')->count() }}</h5>
                                <span class="description-text text-success">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $houses->where('status', 'inactive')->count() }}</h5>
                                <span class="description-text text-secondary">INACTIVE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $houses->where('status', 'maintenance')->count() }}</h5>
                                <span class="description-text text-warning">MAINTENANCE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $houses->where('status', 'under_construction')->count() }}</h5>
                                <span class="description-text text-info">CONSTRUCTION</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-layer-group mr-1"></i>View Batches
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.cycles.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-sync mr-1"></i>View Cycles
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
                    <form action="{{ route('poultry.houses.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">House Name/Number</label>
                                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Enter house name or number">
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
                                    <label for="type">House Type</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="">All Types</option>
                                        <option value="broiler" {{ request('type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                        <option value="layer" {{ request('type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                        <option value="breeder" {{ request('type') == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                        <option value="chick" {{ request('type') == 'chick' ? 'selected' : '' }}>Chick</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="under_construction" {{ request('status') == 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.houses.index') }}" class="btn btn-secondary">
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
        url.searchParams.set('type', type);
    } else {
        url.searchParams.delete('type');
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
            form.action = '/poultry/houses/' + id;
            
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
