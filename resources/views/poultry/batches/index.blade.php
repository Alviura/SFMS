@extends('layouts.dashboard')

@section('title', 'Poultry Batches Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-layer-group mr-2"></i>Poultry Batches Management</h1>
            <p class="text-muted mb-0">Monitor and manage your poultry batches and track performance</p>
        </div>
        <div>
            <a href="{{ route('poultry.batches.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Batch
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Batches</span>
                    <span class="info-box-number">{{ $batches->where('status', 'active')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $batches->total() > 0 ? round(($batches->where('status', 'active')->count() / $batches->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Operational
                        </span>
                        batches running
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Birds</span>
                    <span class="info-box-number">{{ number_format($batches->where('status', 'active')->sum('current_quantity') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ $batches->where('status', 'active')->sum('initial_quantity') > 0 ? round(($batches->where('status', 'active')->sum('current_quantity') / $batches->where('status', 'active')->sum('initial_quantity')) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Active
                        </span>
                        birds in batches
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Mortality</span>
                    <span class="info-box-number">
                        {{ $batches->where('status', 'active')->count() > 0 ? number_format($batches->where('status', 'active')->avg(function($batch) { return $batch->calculateMortalityRate(); }), 1) : 0 }}%
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $batches->where('status', 'active')->count() > 0 ? min($batches->where('status', 'active')->avg(function($batch) { return $batch->calculateMortalityRate(); }) * 10, 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Mortality
                        </span>
                        rate tracking
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg FCR</span>
                    <span class="info-box-number">
                        {{ $batches->where('status', 'active')->filter(function($batch) { return $batch->getAverageFCR(); })->count() > 0 ? number_format($batches->where('status', 'active')->map(function($batch) { return $batch->getAverageFCR(); })->filter()->avg(), 2) : 'N/A' }}
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Feed
                        </span>
                        conversion ratio
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Batch Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Batch Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="harvested" {{ request('status') == 'harvested' ? 'selected' : '' }}>Harvested</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="broiler" {{ request('batch_type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                <option value="layer" {{ request('batch_type') == 'layer' ? 'selected' : '' }}>Layer</option>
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
                                    <th>Batch Details</th>
                                    <th>Farm / House</th>
                                    <th>Type</th>
                                    <th>Age</th>
                                    <th>Birds</th>
                                    <th>Mortality</th>
                                    <th>FCR</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batches as $batch)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-layer-group text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $batch->batch_code }}</div>
                                                <small class="text-muted">{{ $batch->breed }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $batch->farm->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $batch->house->house_name ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($batch->batch_type == 'broiler')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-drumstick-bite"></i> Broiler
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                <i class="fas fa-egg"></i> Layer
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $batch->current_age }} days</div>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($batch->placement_date)->format('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($batch->current_quantity) }}</div>
                                            <small class="text-muted">of {{ number_format($batch->initial_quantity) }}</small>
                                        </div>
                                        @php
                                            $survivalRate = $batch->survival_rate;
                                        @endphp
                                        <div class="progress mt-1" style="height: 5px;">
                                            <div class="progress-bar bg-{{ $survivalRate > 95 ? 'success' : ($survivalRate > 90 ? 'info' : 'warning') }}" 
                                                 style="width: {{ $survivalRate }}%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $mortalityRate = $batch->calculateMortalityRate();
                                            $badgeClass = $mortalityRate > 10 ? 'danger' : ($mortalityRate > 5 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ number_format($mortalityRate, 1) }}%
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $fcr = $batch->getAverageFCR();
                                        @endphp
                                        @if($fcr)
                                            <span class="badge badge-{{ $fcr < 1.8 ? 'success' : ($fcr < 2.2 ? 'info' : 'warning') }}">
                                                {{ number_format($fcr, 2) }}
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($batch->status == 'active')
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Active
                                            </span>
                                        @elseif($batch->status == 'completed')
                                            <span class="badge badge-primary">
                                                <i class="fas fa-flag-checkered"></i> Completed
                                            </span>
                                        @elseif($batch->status == 'harvested')
                                            <span class="badge badge-info">
                                                <i class="fas fa-scissors"></i> Harvested
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($batch->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.batches.show', $batch) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.batches.dashboard', $batch) }}" class="btn btn-sm btn-primary" title="Dashboard">
                                                <i class="fas fa-tachometer-alt"></i>
                                            </a>
                                            @if($batch->status == 'active')
                                            <a href="{{ route('poultry.batches.edit', $batch) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Batch Records</h5>
                                            <p class="text-muted">Start by creating your first poultry batch.</p>
                                            <a href="{{ route('poultry.batches.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Create Batch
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
                        {{ $batches->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $batches->firstItem() ?? 0 }} to {{ $batches->lastItem() ?? 0 }} of {{ $batches->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Batch Types Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Batch Types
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
                                <h5 class="description-header text-danger">{{ $batches->where('batch_type', 'broiler')->count() }}</h5>
                                <span class="description-text">BROILER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ $batches->where('batch_type', 'layer')->count() }}</h5>
                                <span class="description-text">LAYER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Performance Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Performance Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $activeBatches = $batches->where('status', 'active');
                        $totalBirds = $activeBatches->sum('current_quantity');
                        $initialBirds = $activeBatches->sum('initial_quantity');
                        $avgSurvival = $initialBirds > 0 ? round(($totalBirds / $initialBirds) * 100, 1) : 0;
                        $avgMortality = $activeBatches->count() > 0 ? round($activeBatches->avg(function($b) { return $b->calculateMortalityRate(); }), 1) : 0;
                        $avgFCR = $activeBatches->filter(function($b) { return $b->getAverageFCR(); })->count() > 0 ? round($activeBatches->map(function($b) { return $b->getAverageFCR(); })->filter()->avg(), 2) : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Average Survival Rate</div>
                            <div class="text-muted small">{{ number_format($avgSurvival, 1) }}% birds alive</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $avgSurvival }}%"></div>
                            </div>
                            <small class="text-muted">Across active batches</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Average Mortality</div>
                            <div class="text-muted small">{{ number_format($avgMortality, 1) }}% mortality rate</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: {{ min($avgMortality * 10, 100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ $avgMortality < 5 ? 'Excellent performance' : ($avgMortality < 10 ? 'Good performance' : 'Needs attention') }}</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Average FCR</div>
                            <div class="text-muted small">{{ $avgFCR > 0 ? number_format($avgFCR, 2) : 'N/A' }} feed conversion</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ $avgFCR > 0 ? min((3 - $avgFCR) * 50, 100) : 0 }}%"></div>
                            </div>
                            <small class="text-muted">{{ $avgFCR < 1.8 ? 'Excellent FCR' : ($avgFCR < 2.2 ? 'Good FCR' : ($avgFCR > 0 ? 'Needs improvement' : 'No data')) }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.production-records.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-clipboard-list mr-1"></i>View Production Records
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
                                <h5 class="description-header">{{ $batches->where('status', 'active')->count() }}</h5>
                                <span class="description-text text-success">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $batches->where('status', 'completed')->count() }}</h5>
                                <span class="description-text text-primary">COMPLETED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $batches->where('status', 'harvested')->count() }}</h5>
                                <span class="description-text text-info">HARVESTED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($totalBirds) }}</h5>
                                <span class="description-text">TOTAL BIRDS</span>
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
                    <form action="{{ route('poultry.batches.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_code">Batch Code</label>
                                    <input type="text" class="form-control" id="batch_code" name="batch_code" value="{{ request('batch_code') }}" placeholder="Enter batch code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="breed">Breed</label>
                                    <input type="text" class="form-control" id="breed" name="breed" value="{{ request('breed') }}" placeholder="Enter breed">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_id">Farm</label>
                                    <select class="form-control" id="farm_id" name="farm_id">
                                        <option value="">All Farms</option>
                                        @foreach($batches->pluck('farm')->filter()->unique('id') as $farm)
                                        <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                            {{ $farm->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_type">Batch Type</label>
                                    <select class="form-control" id="batch_type" name="batch_type">
                                        <option value="">All Types</option>
                                        <option value="broiler" {{ request('batch_type') == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                        <option value="layer" {{ request('batch_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="harvested" {{ request('status') == 'harvested' ? 'selected' : '' }}>Harvested</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_age">Minimum Age (days)</label>
                                    <input type="number" class="form-control" id="min_age" name="min_age" value="{{ request('min_age') }}" placeholder="Min age">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.batches.index') }}" class="btn btn-secondary">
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
        url.searchParams.set('batch_type', type);
    } else {
        url.searchParams.delete('batch_type');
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

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Auto-refresh every 5 minutes for active batches
@if(!request('status') || request('status') == 'active')
setTimeout(function() {
    location.reload();
}, 300000);
@endif
</script>
@stop
