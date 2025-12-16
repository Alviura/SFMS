@extends('layouts.dashboard')

@section('title', 'Production Cycle Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-sync-alt mr-2"></i>{{ $cycle->cycle_name }}</h1>
            <p class="text-muted mb-0">{{ $cycle->farm->name }} - {{ $cycle->cycle_number }}</p>
        </div>
        <div>
            @if($cycle->status != 'completed')
            <a href="{{ route('poultry.cycles.edit', $cycle) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit Cycle
            </a>
            @endif
            <a href="{{ route('poultry.cycles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Cycles
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-bullseye"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Target Quantity</span>
                    <span class="info-box-number">{{ number_format($stats['target_quantity']) }}</span>
                    <small>Birds</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Total</span>
                    <span class="info-box-number">{{ number_format($stats['total_birds']) }}</span>
                    <small>Birds</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Batches</span>
                    <span class="info-box-number">{{ $stats['total_batches'] }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Batches</span>
                    <span class="info-box-number">{{ $stats['active_batches'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Cycle Information -->
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Cycle Information
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-{{ $cycle->status == 'active' ? 'success' : ($cycle->status == 'planned' ? 'info' : ($cycle->status == 'completed' ? 'secondary' : 'danger')) }}">
                            {{ ucfirst($cycle->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" style="width: 40%;">Farm:</td>
                                    <td>
                                        <a href="{{ route('poultry.farms.show', $cycle->farm) }}">
                                            {{ $cycle->farm->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Cycle Number:</td>
                                    <td>{{ $cycle->cycle_number }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Cycle Type:</td>
                                    <td>
                                        <span class="badge badge-{{ $cycle->cycle_type == 'broiler' ? 'danger' : ($cycle->cycle_type == 'layer' ? 'warning' : 'info') }}">
                                            {{ ucfirst($cycle->cycle_type) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Target Quantity:</td>
                                    <td>{{ number_format($cycle->target_quantity) }} birds</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold" style="width: 40%;">Start Date:</td>
                                    <td>{{ $cycle->start_date->format('M d, Y') }}</td>
                                </tr>
                                @if($cycle->expected_end_date)
                                <tr>
                                    <td class="font-weight-bold">Expected End:</td>
                                    <td>{{ $cycle->expected_end_date->format('M d, Y') }}</td>
                                </tr>
                                @endif
                                @if($cycle->actual_end_date)
                                <tr>
                                    <td class="font-weight-bold">Actual End:</td>
                                    <td>{{ $cycle->actual_end_date->format('M d, Y') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td class="font-weight-bold">Created:</td>
                                    <td>{{ $cycle->created_at->format('M d, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($cycle->notes)
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="font-weight-bold">Notes:</h5>
                            <p>{{ $cycle->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Batches in This Cycle -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-layer-group mr-1"></i>
                        Batches in This Cycle
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('poultry.batches.create', ['cycle_id' => $cycle->id]) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i>Add Batch
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($cycle->batches->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Batch Number</th>
                                    <th>House</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Age</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cycle->batches as $batch)
                                <tr>
                                    <td>
                                        <strong>{{ $batch->batch_number }}</strong>
                                    </td>
                                    <td>{{ $batch->house->name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $batch->batch_type == 'broiler' ? 'danger' : 'warning' }}">
                                            {{ ucfirst($batch->batch_type) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($batch->current_quantity) }}</td>
                                    <td>{{ $batch->age_in_days }} days</td>
                                    <td>
                                        <span class="badge badge-{{ $batch->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($batch->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-layer-group fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No batches created for this cycle yet</p>
                        <a href="{{ route('poultry.batches.create', ['cycle_id' => $cycle->id]) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i>Add First Batch
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Progress Card -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Progress
                    </h3>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-{{ $stats['completion_percentage'] >= 100 ? 'success' : ($stats['completion_percentage'] >= 50 ? 'info' : 'warning') }}" 
                             style="width: {{ min($stats['completion_percentage'], 100) }}%">
                            {{ number_format($stats['completion_percentage'], 1) }}%
                        </div>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td>Target:</td>
                            <td class="text-right"><strong>{{ number_format($stats['target_quantity']) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Current:</td>
                            <td class="text-right"><strong>{{ number_format($stats['total_birds']) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Remaining:</td>
                            <td class="text-right">
                                <strong>{{ number_format(max(0, $stats['target_quantity'] - $stats['total_birds'])) }}</strong>
                            </td>
                        </tr>
                    </table>

                    @if($stats['completion_percentage'] >= 100)
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle"></i>
                        Target quantity reached!
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('poultry.batches.create', ['cycle_id' => $cycle->id]) }}" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-plus mr-2"></i>Add New Batch
                        </a>
                        @if($cycle->status != 'completed')
                        <a href="{{ route('poultry.cycles.edit', $cycle) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Cycle
                        </a>
                        @endif
                        @if($cycle->status == 'active' && $stats['total_batches'] > 0)
                        <button class="btn btn-secondary btn-block mb-2" onclick="completeCycle()">
                            <i class="fas fa-check-circle mr-2"></i>Mark as Completed
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="card card-outline elevation-3 {{ $cycle->status == 'active' ? 'card-success' : ($cycle->status == 'planned' ? 'card-info' : 'card-secondary') }}">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Status History
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-primary">{{ $cycle->created_at->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-plus bg-info"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">Cycle Created</h3>
                                <div class="timeline-body">
                                    Production cycle was created and planned
                                </div>
                            </div>
                        </div>

                        @if($cycle->status == 'active' || $cycle->status == 'completed')
                        <div class="time-label">
                            <span class="bg-success">{{ $cycle->start_date->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-play-circle bg-success"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">Cycle Started</h3>
                                <div class="timeline-body">
                                    Production cycle became active
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($cycle->status == 'completed' && $cycle->actual_end_date)
                        <div class="time-label">
                            <span class="bg-secondary">{{ $cycle->actual_end_date->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-check-circle bg-secondary"></i>
                            <div class="timeline-item">
                                <h3 class="timeline-header">Cycle Completed</h3>
                                <div class="timeline-body">
                                    Production cycle successfully completed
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
function completeCycle() {
    if (confirm('Mark this production cycle as completed? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/poultry/cycles/{{ $cycle->id }}/complete';
        
        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(tokenField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@stop
