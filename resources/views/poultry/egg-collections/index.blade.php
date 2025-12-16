@extends('layouts.dashboard')

@section('title', 'Egg Collections Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-egg mr-2"></i>Egg Collections Management</h1>
            <p class="text-muted mb-0">Daily egg production tracking for layer batches</p>
        </div>
        <div>
            <a href="{{ route('poultry.egg-collections.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Collection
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
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Good Eggs</span>
                    <span class="info-box-number">{{ number_format($collections->sum('good_eggs') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $collections->sum('total_eggs') > 0 ? round(($collections->sum('good_eggs') / $collections->sum('total_eggs')) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Quality
                        </span>
                        eggs collected
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Eggs</span>
                    <span class="info-box-number">{{ number_format($collections->sum('total_eggs') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Total
                        </span>
                        eggs collected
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
                    <span class="info-box-text">Broken Eggs</span>
                    <span class="info-box-number">{{ number_format($collections->sum('broken_eggs') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ $collections->sum('total_eggs') > 0 ? min(round(($collections->sum('broken_eggs') / $collections->sum('total_eggs')) * 100), 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-exclamation-triangle"></i> Broken
                        </span>
                        eggs recorded
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dirty Eggs</span>
                    <span class="info-box-number">{{ number_format($collections->sum('dirty_eggs') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $collections->sum('total_eggs') > 0 ? min(round(($collections->sum('dirty_eggs') / $collections->sum('total_eggs')) * 100), 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-info-circle"></i> Dirty
                        </span>
                        eggs recorded
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Egg Collections Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Egg Collections
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 150px;" onchange="filterByBatch(this.value)">
                                <option value="">All Batches</option>
                                @foreach($batches ?? [] as $batchOption)
                                    <option value="{{ $batchOption->id }}" {{ request('batch_id') == $batchOption->id ? 'selected' : '' }}>
                                        {{ $batchOption->batch_number }}
                                    </option>
                                @endforeach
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
                                    <th>Collection Details</th>
                                    <th>Batch</th>
                                    <th>Good Eggs</th>
                                    <th>Broken</th>
                                    <th>Dirty</th>
                                    <th>Total</th>
                                    <th>Production Rate</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($collections as $collection)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-egg text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $collection->collection_date->format('M d, Y') }}</div>
                                                @if($collection->collection_time)
                                                    <small class="text-muted">{{ $collection->collection_time }}</small>
                                                @else
                                                    <small class="text-muted">{{ $collection->collection_date->format('l') }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $collection->batch->batch_number }}</div>
                                            <small class="text-muted">{{ $collection->batch->farm->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-egg"></i> {{ number_format($collection->good_eggs) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($collection->broken_eggs > 0)
                                            <span class="badge badge-danger">
                                                {{ number_format($collection->broken_eggs) }}
                                            </span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($collection->dirty_eggs > 0)
                                            <span class="badge badge-warning">
                                                {{ number_format($collection->dirty_eggs) }}
                                            </span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-primary">{{ number_format($collection->total_eggs) }}</div>
                                    </td>
                                    <td>
                                        @if($collection->production_rate)
                                            <div>
                                                <span class="badge badge-{{ $collection->production_rate >= 80 ? 'success' : ($collection->production_rate >= 60 ? 'info' : 'warning') }}">
                                                    {{ number_format($collection->production_rate, 1) }}%
                                                </span>
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.egg-collections.show', $collection) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.egg-collections.edit', $collection) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-egg fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Egg Collections</h5>
                                            <p class="text-muted">Start tracking egg production by adding your first collection.</p>
                                            <a href="{{ route('poultry.egg-collections.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Collection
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
                        {{ $collections->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $collections->firstItem() ?? 0 }} to {{ $collections->lastItem() ?? 0 }} of {{ $collections->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Egg Quality Distribution -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Egg Quality
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalEggs = $collections->sum('total_eggs');
                        $goodEggs = $collections->sum('good_eggs');
                        $brokenEggs = $collections->sum('broken_eggs');
                        $dirtyEggs = $collections->sum('dirty_eggs');
                    @endphp
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ number_format($goodEggs) }}</h5>
                                <span class="description-text">GOOD</span>
                                <small class="text-muted d-block">{{ $totalEggs > 0 ? number_format(($goodEggs / $totalEggs) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-danger">{{ number_format($brokenEggs) }}</h5>
                                <span class="description-text">BROKEN</span>
                                <small class="text-muted d-block">{{ $totalEggs > 0 ? number_format(($brokenEggs / $totalEggs) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ number_format($dirtyEggs) }}</h5>
                                <span class="description-text">DIRTY</span>
                                <small class="text-muted d-block">{{ $totalEggs > 0 ? number_format(($dirtyEggs / $totalEggs) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Production Analysis -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Production Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $avgProduction = $collections->where('production_rate', '>', 0)->avg('production_rate');
                        $avgPerCollection = $collections->count() > 0 ? $totalEggs / $collections->count() : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Eggs Collected</div>
                            <div class="text-muted small">{{ number_format($totalEggs) }} eggs total</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">Across all collections</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Avg Production Rate</div>
                            <div class="text-muted small">{{ $avgProduction ? number_format($avgProduction, 1) : 'N/A' }}% rate</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ $avgProduction ?? 0 }}%"></div>
                            </div>
                            <small class="text-muted">{{ $avgProduction >= 80 ? 'Excellent performance' : ($avgProduction >= 60 ? 'Good performance' : 'Needs attention') }}</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Avg per Collection</div>
                            <div class="text-muted small">{{ number_format($avgPerCollection, 0) }} eggs/day</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 75%"></div>
                            </div>
                            <small class="text-muted">Daily average output</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-layer-group mr-1"></i>View Batches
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
                                <h5 class="description-header">{{ $collections->total() }}</h5>
                                <span class="description-text text-primary">COLLECTIONS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($totalEggs) }}</h5>
                                <span class="description-text text-success">TOTAL EGGS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ number_format($goodEggs) }}</h5>
                                <span class="description-text text-success">GOOD</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($brokenEggs + $dirtyEggs) }}</h5>
                                <span class="description-text text-danger">REJECTED</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-clipboard-list mr-1"></i>Production
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.analytics.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-chart-bar mr-1"></i>Analytics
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
                    <form action="{{ route('poultry.egg-collections.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id">Batch</label>
                                    <select class="form-control" id="batch_id" name="batch_id">
                                        <option value="">All Batches</option>
                                        @foreach($batches ?? [] as $batchOption)
                                            <option value="{{ $batchOption->id }}" {{ request('batch_id') == $batchOption->id ? 'selected' : '' }}>
                                                {{ $batchOption->batch_number }} - {{ $batchOption->farm->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_production_rate">Min Production Rate (%)</label>
                                    <input type="number" step="0.1" class="form-control" id="min_production_rate" name="min_production_rate" value="{{ request('min_production_rate') }}" placeholder="e.g., 70">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_good_eggs">Min Good Eggs</label>
                                    <input type="number" class="form-control" id="min_good_eggs" name="min_good_eggs" value="{{ request('min_good_eggs') }}" placeholder="e.g., 100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max_broken">Max Broken Eggs</label>
                                    <input type="number" class="form-control" id="max_broken" name="max_broken" value="{{ request('max_broken') }}" placeholder="e.g., 10">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-secondary">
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
.badge-lg {
    padding: 0.5em 0.85em;
    font-size: 0.95em;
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
// Filter function
function filterByBatch(batchId) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (batchId) {
        url.searchParams.set('batch_id', batchId);
    } else {
        url.searchParams.delete('batch_id');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
