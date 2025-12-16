@extends('layouts.dashboard')

@section('title', 'House Details - ' . $house->name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-home mr-2"></i>{{ $house->name }}</h1>
            <p class="text-muted mb-0">
                <strong>House Number:</strong> {{ $house->house_number }} | 
                <strong>Type:</strong> {{ ucfirst($house->house_type) }} |
                <strong>Farm:</strong> <a href="{{ route('poultry.farms.show', $house->farm) }}">{{ $house->farm->name }}</a>
            </p>
        </div>
        <div>
            <a href="{{ route('poultry.houses.edit', $house) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit House
            </a>
            @if($house->status === 'available' && !$house->currentBatch)
                <a href="{{ route('poultry.batches.create', ['house_id' => $house->id]) }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Assign Batch
                </a>
            @endif
            <a href="{{ route('poultry.houses.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Back to List
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Status Alert -->
    @if($house->isOverCapacity())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Warning:</strong> This house is over capacity! 
            Current: {{ number_format($house->current_occupancy) }} birds / 
            Capacity: {{ number_format($house->capacity) }} birds
        </div>
    @endif

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- House Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">House Details</h6>
                    <span class="badge badge-{{ $house->status === 'active' ? 'success' : ($house->status === 'maintenance' ? 'warning' : 'secondary') }} badge-lg">
                        {{ ucfirst($house->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Basic Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" width="40%">House Name:</td>
                                    <td>{{ $house->name }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">House Number:</td>
                                    <td>{{ $house->house_number }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Type:</td>
                                    <td><span class="badge badge-info">{{ ucfirst($house->house_type) }}</span></td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Farm:</td>
                                    <td>
                                        <a href="{{ route('poultry.farms.show', $house->farm) }}">
                                            {{ $house->farm->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Status:</td>
                                    <td><span class="badge badge-{{ $house->status === 'active' ? 'success' : 'warning' }}">{{ ucfirst($house->status) }}</span></td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary">Dimensions</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" width="40%">Length:</td>
                                    <td>{{ $house->length ? number_format($house->length, 2) . ' m' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Width:</td>
                                    <td>{{ $house->width ? number_format($house->width, 2) . ' m' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Height:</td>
                                    <td>{{ $house->height ? number_format($house->height, 2) . ' m' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Floor Area:</td>
                                    <td><strong>{{ $house->area ? number_format($house->area, 2) . ' m²' : 'N/A' }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Equipment & Systems</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" width="50%">Ventilation:</td>
                                    <td>{{ $house->ventilation_type ? ucfirst($house->ventilation_type) : 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Lighting:</td>
                                    <td>{{ $house->lighting_system ? ucfirst($house->lighting_system) : 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Flooring:</td>
                                    <td>{{ $house->flooring_type ? ucfirst(str_replace('_', ' ', $house->flooring_type)) : 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Water System:</td>
                                    <td>{{ $house->watering_system ? ucfirst($house->watering_system) : 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Feeding System:</td>
                                    <td>{{ $house->feeding_system ? ucfirst(str_replace('_', ' ', $house->feeding_system)) : 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Climate Control:</td>
                                    <td>{{ $house->climate_control ? ucfirst(str_replace('_', ' ', $house->climate_control)) : 'Not specified' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-primary">Maintenance History</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" width="50%">Construction Date:</td>
                                    <td>{{ $house->construction_date ? $house->construction_date->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Last Renovation:</td>
                                    <td>{{ $house->last_renovation_date ? $house->last_renovation_date->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Last Cleaning:</td>
                                    <td>
                                        {{ $house->last_cleaning_date ? $house->last_cleaning_date->format('M d, Y') : 'N/A' }}
                                        @if($house->days_since_cleaning)
                                            <small class="text-muted">({{ $house->days_since_cleaning }} days ago)</small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Last Disinfection:</td>
                                    <td>
                                        {{ $house->last_disinfection_date ? $house->last_disinfection_date->format('M d, Y') : 'N/A' }}
                                        @if($house->days_since_disinfection)
                                            <small class="text-muted">({{ $house->days_since_disinfection }} days ago)</small>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($house->notes)
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-primary">Notes</h6>
                                <p class="text-muted">{{ $house->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Current Status Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Current Status</h6>
                </div>
                <div class="card-body">
                    @if($house->currentBatch)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Current Batch:</strong> 
                            <a href="{{ route('poultry.batches.show', $house->currentBatch) }}" class="alert-link">
                                {{ $house->currentBatch->batch_number }}
                            </a>
                            (Age: {{ $house->currentBatch->age_in_days }} days)
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="card border-left-primary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Current Birds</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ number_format($house->current_occupancy) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Occupancy Rate</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ number_format($house->occupancy_rate, 1) }}%
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card border-left-info shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Available Space</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ number_format($house->available_capacity) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card border-left-warning shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Days Occupied</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ $house->currentBatch->age_in_days }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($house->currentBatch->fcr || $house->currentBatch->mortality_count)
                            <hr>
                            <h6 class="text-primary mb-3">Performance Metrics</h6>
                            <div class="row">
                                @if($house->currentBatch->fcr)
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h4 class="mb-0 {{ $house->currentBatch->fcr < 1.8 ? 'text-success' : ($house->currentBatch->fcr < 2.0 ? 'text-warning' : 'text-danger') }}">
                                                {{ number_format($house->currentBatch->fcr, 2) }}
                                            </h4>
                                            <small class="text-muted">FCR</small>
                                        </div>
                                    </div>
                                @endif

                                @if($house->currentBatch->mortality_count)
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h4 class="mb-0 {{ $house->currentBatch->mortality_rate < 3 ? 'text-success' : ($house->currentBatch->mortality_rate < 5 ? 'text-warning' : 'text-danger') }}">
                                                {{ number_format($house->currentBatch->mortality_rate, 1) }}%
                                            </h4>
                                            <small class="text-muted">Mortality Rate</small>
                                        </div>
                                    </div>
                                @endif

                                @if($house->currentBatch->average_weight)
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h4 class="mb-0 text-info">
                                                {{ number_format($house->currentBatch->average_weight) }}g
                                            </h4>
                                            <small class="text-muted">Average Weight</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> 
                            <strong>Available</strong> - This house is ready for a new batch
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Full Capacity</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ number_format($house->capacity) }} birds
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border-left-info shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Ready for Batch</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            {{ $house->isReadyForNewBatch() ? 'Yes' : 'No' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!$house->isReadyForNewBatch())
                            <div class="alert alert-warning mt-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Note:</strong> House requires cleaning and disinfection before accepting a new batch.
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Batch History Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Batch History (Last 5 Batches)</h6>
                </div>
                <div class="card-body">
                    @if($house->batches->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Batch Number</th>
                                        <th>Type</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Initial Count</th>
                                        <th>FCR</th>
                                        <th>Mortality %</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($house->batches()->latest()->take(5)->get() as $batch)
                                        <tr>
                                            <td>
                                                <a href="{{ route('poultry.batches.show', $batch) }}">
                                                    {{ $batch->batch_number }}
                                                </a>
                                            </td>
                                            <td><span class="badge badge-info">{{ ucfirst($batch->type) }}</span></td>
                                            <td>{{ $batch->placement_date ? $batch->placement_date->format('M d, Y') : 'N/A' }}</td>
                                            <td>{{ $batch->end_date ? $batch->end_date->format('M d, Y') : '-' }}</td>
                                            <td>{{ number_format($batch->initial_quantity) }}</td>
                                            <td>
                                                @if($batch->fcr)
                                                    <span class="{{ $batch->fcr < 1.8 ? 'text-success' : ($batch->fcr < 2.0 ? 'text-warning' : 'text-danger') }}">
                                                        {{ number_format($batch->fcr, 2) }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($batch->mortality_rate)
                                                    <span class="{{ $batch->mortality_rate < 3 ? 'text-success' : ($batch->mortality_rate < 5 ? 'text-warning' : 'text-danger') }}">
                                                        {{ number_format($batch->mortality_rate, 1) }}%
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td><span class="badge badge-{{ $batch->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($batch->status) }}</span></td>
                                            <td>
                                                <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($house->batches->count() > 5)
                            <div class="text-center mt-2">
                                <a href="{{ route('poultry.batches.index', ['house_id' => $house->id]) }}" class="btn btn-sm btn-outline-primary">
                                    View All Batches ({{ $house->batches->count() }})
                                </a>
                            </div>
                        @endif
                    @else
                        <p class="text-muted text-center mb-0">No batch history available for this house.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('poultry.houses.edit', $house) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit"></i> Edit House Details
                        </a>

                        @if($house->status === 'available' && !$house->currentBatch)
                            <a href="{{ route('poultry.batches.create', ['house_id' => $house->id]) }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-plus"></i> Assign New Batch
                            </a>
                        @endif

                        @if(!$house->currentBatch)
                            <button type="button" class="btn btn-info btn-block mb-2" onclick="recordMaintenance()">
                                <i class="fas fa-tools"></i> Schedule Maintenance
                            </button>
                        @endif

                        <a href="{{ route('poultry.houses.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-list"></i> Back to All Houses
                        </a>
                    </div>
                </div>
            </div>

            <!-- Capacity Overview -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Capacity Overview</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Occupancy</span>
                            <span class="font-weight-bold">{{ number_format($house->occupancy_rate, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar {{ $house->occupancy_rate > 100 ? 'bg-danger' : ($house->occupancy_rate > 80 ? 'bg-warning' : 'bg-success') }}" 
                                 role="progressbar" 
                                 style="width: {{ min($house->occupancy_rate, 100) }}%"
                                 aria-valuenow="{{ $house->occupancy_rate }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ number_format($house->occupancy_rate, 1) }}%
                            </div>
                        </div>
                    </div>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Total Capacity:</td>
                            <td class="text-right font-weight-bold">{{ number_format($house->capacity) }} birds</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Current Occupancy:</td>
                            <td class="text-right font-weight-bold">{{ number_format($house->current_occupancy) }} birds</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Available Space:</td>
                            <td class="text-right font-weight-bold text-success">{{ number_format($house->available_capacity) }} birds</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Metadata -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Record Information</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Created:</td>
                            <td class="text-right">{{ $house->created_at->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Last Updated:</td>
                            <td class="text-right">{{ $house->updated_at->format('M d, Y') }}</td>
                        </tr>
                        @if($house->created_by)
                            <tr>
                                <td class="text-muted">Created By:</td>
                                <td class="text-right">{{ $house->createdBy->name ?? 'System' }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}
</style>
@stop

@section('js')
<script>
function recordMaintenance() {
    alert('Maintenance scheduling feature coming soon!');
    // This would open a modal or redirect to maintenance scheduling form
}
</script>
@stop
