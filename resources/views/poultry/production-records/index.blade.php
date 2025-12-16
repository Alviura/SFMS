@extends('layouts.dashboard')

@section('title', 'Production Records Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-clipboard-list mr-2"></i>Production Records Management</h1>
            <p class="text-muted mb-0">Daily production tracking and performance monitoring</p>
        </div>
        <div>
            <a href="{{ route('poultry.production-records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Record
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
                    <i class="fas fa-clipboard-list"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ $records->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Production
                        </span>
                        tracking records
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Birds</span>
                    <span class="info-box-number">{{ number_format($records->sum('birds_count') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Active
                        </span>
                        birds recorded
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
                    <span class="info-box-text">Total Mortality</span>
                    <span class="info-box-number">{{ number_format($records->sum('mortality_count') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $records->sum('birds_count') > 0 ? min(($records->sum('mortality_count') / $records->sum('birds_count')) * 100, 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Mortality
                        </span>
                        cases recorded
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Consumed</span>
                    <span class="info-box-number">{{ number_format($records->sum('feed_consumed_kg') ?? 0, 0) }} kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Total
                        </span>
                        feed issued
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Production Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Production Records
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
                                    <th>Date Details</th>
                                    <th>Batch</th>
                                    <th>Age</th>
                                    <th>Birds</th>
                                    <th>Mortality</th>
                                    <th>Feed (kg)</th>
                                    <th>FCR</th>
                                    <th>Avg Weight</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-calendar text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $record->record_date->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $record->record_date->format('l') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $record->batch->batch_number }}</div>
                                            <small class="text-muted">{{ $record->batch->farm->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-primary">{{ $record->age_in_days }} days</div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ number_format($record->birds_count) }}</div>
                                            <small class="text-muted">birds</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($record->mortality_count > 0)
                                            <span class="badge badge-danger">
                                                {{ $record->mortality_count }}
                                            </span>
                                            <br>
                                            <small class="text-muted">({{ number_format($record->mortality_rate, 2) }}%)</small>
                                        @else
                                            <span class="text-success font-weight-bold">0</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-info">{{ number_format($record->feed_consumed_kg, 1) }}</div>
                                        <small class="text-muted">kg</small>
                                    </td>
                                    <td>
                                        @if($record->fcr)
                                            <span class="badge badge-{{ $record->fcr <= 1.8 ? 'success' : ($record->fcr <= 2.1 ? 'info' : 'warning') }}">
                                                {{ number_format($record->fcr, 2) }}
                                            </span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($record->average_weight_grams)
                                            <div class="font-weight-bold">{{ number_format($record->average_weight_grams) }}g</div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.production-records.show', $record) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.production-records.edit', $record) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Production Records</h5>
                                            <p class="text-muted">Start tracking daily production by adding your first record.</p>
                                            <a href="{{ route('poultry.production-records.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Record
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
                        {{ $records->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $records->firstItem() ?? 0 }} to {{ $records->lastItem() ?? 0 }} of {{ $records->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Performance Metrics -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Performance Metrics
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $avgFCR = $records->where('fcr', '>', 0)->avg('fcr');
                        $avgMortality = $records->where('birds_count', '>', 0)->avg('mortality_rate');
                        $avgWeight = $records->where('average_weight_grams', '>', 0)->avg('average_weight_grams');
                    @endphp
                    <div class="row">
                        <div class="col-12 text-center mb-3">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ $avgFCR ? number_format($avgFCR, 2) : 'N/A' }}</h5>
                                <span class="description-text">AVG FCR</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $avgMortality ? number_format($avgMortality, 2) : '0' }}%</h5>
                                <span class="description-text">AVG MORTALITY</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $avgWeight ? number_format($avgWeight, 0) : 'N/A' }}g</h5>
                                <span class="description-text">AVG WEIGHT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feed Analysis -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Feed Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalFeed = $records->sum('feed_consumed_kg');
                        $totalBirds = $records->sum('birds_count');
                        $avgFeedPerBird = $totalBirds > 0 ? $totalFeed / $totalBirds : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Feed Consumed</div>
                            <div class="text-muted small">{{ number_format($totalFeed, 1) }} kg total</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">Across all records</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Avg Feed per Bird</div>
                            <div class="text-muted small">{{ number_format($avgFeedPerBird, 2) }} kg/bird</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 70%"></div>
                            </div>
                            <small class="text-muted">Feed efficiency</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Records Count</div>
                            <div class="text-muted small">{{ $records->total() }} production records</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 85%"></div>
                            </div>
                            <small class="text-muted">Total tracked days</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-success">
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
                                <h5 class="description-header">{{ number_format($records->sum('birds_count')) }}</h5>
                                <span class="description-text text-success">BIRDS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($records->sum('mortality_count')) }}</h5>
                                <span class="description-text text-danger">MORTALITY</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ number_format($totalFeed, 0) }}</h5>
                                <span class="description-text">FEED (KG)</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $records->total() }}</h5>
                                <span class="description-text">RECORDS</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-dolly mr-1"></i>Feed Issues
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-egg mr-1"></i>Egg Records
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
                    <form action="{{ route('poultry.production-records.index') }}" method="GET" id="search-form">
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
                                    <label for="min_age">Minimum Age (days)</label>
                                    <input type="number" class="form-control" id="min_age" name="min_age" value="{{ request('min_age') }}" placeholder="Min age">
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
                                    <label for="min_mortality">Min Mortality Count</label>
                                    <input type="number" class="form-control" id="min_mortality" name="min_mortality" value="{{ request('min_mortality') }}" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max_fcr">Max FCR</label>
                                    <input type="number" step="0.01" class="form-control" id="max_fcr" name="max_fcr" value="{{ request('max_fcr') }}" placeholder="e.g., 2.5">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-secondary">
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
