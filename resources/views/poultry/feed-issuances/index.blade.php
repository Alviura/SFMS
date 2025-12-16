@extends('layouts.dashboard')

@section('title', 'Feed Issuances Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-dolly mr-2"></i>Feed Issuances Management</h1>
            <p class="text-muted mb-0">Track feed distribution to batches and monitor consumption</p>
        </div>
        <div>
            <a href="{{ route('poultry.feed-issuances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Issue New Feed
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
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Issuances</span>
                    <span class="info-box-number">{{ $issuances->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Total
                        </span>
                        feed records
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Quantity</span>
                    <span class="info-box-number">{{ number_format($issuances->sum('quantity_issued') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Total
                        </span>
                        feed issued
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost</span>
                    <span class="info-box-number">KES {{ number_format($issuances->sum('total_cost') ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calculator"></i> Feed
                        </span>
                        expenditure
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
                    <span class="info-box-text">Avg Cost per Unit</span>
                    <span class="info-box-number">KES {{ $issuances->sum('quantity_issued') > 0 ? number_format($issuances->sum('total_cost') / $issuances->sum('quantity_issued'), 2) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-balance-scale"></i> Per
                        </span>
                        unit average
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Feed Issuances Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Feed Issuances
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
                            <select class="form-control form-control-sm mr-2" style="width: 130px;" onchange="filterByFeed(this.value)">
                                <option value="">All Feeds</option>
                                @foreach($feeds ?? [] as $feedOption)
                                    <option value="{{ $feedOption->id }}" {{ request('feed_id') == $feedOption->id ? 'selected' : '' }}>
                                        {{ $feedOption->name }}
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
                                    <th>Issuance Details</th>
                                    <th>Batch</th>
                                    <th>Feed</th>
                                    <th>Quantity</th>
                                    <th>Unit Cost</th>
                                    <th>Total Cost</th>
                                    <th>Issued By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($issuances as $issuance)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-dolly text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $issuance->issuance_date->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $issuance->issuance_date->format('l') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $issuance->batch->batch_number }}</div>
                                            <small class="text-muted">{{ $issuance->batch->farm->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $issuance->feed->name }}</div>
                                            <small class="text-muted">
                                                <span class="badge badge-{{ $issuance->feed->feed_type == 'starter' ? 'info' : ($issuance->feed->feed_type == 'grower' ? 'primary' : ($issuance->feed->feed_type == 'finisher' ? 'success' : 'warning')) }}">
                                                    {{ ucfirst($issuance->feed->feed_type) }}
                                                </span>
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($issuance->quantity_issued) }}</div>
                                            <small class="text-muted">{{ $issuance->feed->unit_of_measure }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">KES {{ number_format($issuance->unit_cost, 2) }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-success">KES {{ number_format($issuance->total_cost, 2) }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $issuance->issued_by ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.feed-issuances.show', $issuance) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-dolly fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Feed Issuances</h5>
                                            <p class="text-muted">Start issuing feed to batches by adding your first record.</p>
                                            <a href="{{ route('poultry.feed-issuances.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Issue First Feed
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($issuances->count() > 0)
                            <tfoot class="bg-light">
                                <tr>
                                    <th colspan="3" class="text-right">Totals:</th>
                                    <th>{{ number_format($issuances->sum('quantity_issued')) }}</th>
                                    <th></th>
                                    <th>KES {{ number_format($issuances->sum('total_cost'), 2) }}</th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        {{ $issuances->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $issuances->firstItem() ?? 0 }} to {{ $issuances->lastItem() ?? 0 }} of {{ $issuances->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Feed Type Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Feed Types
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $feedTypes = $issuances->groupBy(function($item) { 
                            return $item->feed->feed_type ?? 'unknown'; 
                        });
                    @endphp
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-info">{{ $feedTypes->get('starter', collect())->count() }}</h5>
                                <span class="description-text">STARTER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ $feedTypes->get('grower', collect())->count() }}</h5>
                                <span class="description-text">GROWER</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $feedTypes->get('finisher', collect())->count() }}</h5>
                                <span class="description-text">FINISHER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ $feedTypes->get('layer', collect())->count() }}</h5>
                                <span class="description-text">LAYER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Analysis -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Cost Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalCost = $issuances->sum('total_cost');
                        $totalQuantity = $issuances->sum('quantity_issued');
                        $avgCostPerUnit = $totalQuantity > 0 ? $totalCost / $totalQuantity : 0;
                        $avgPerIssuance = $issuances->count() > 0 ? $totalCost / $issuances->count() : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-danger">Total Feed Cost</div>
                            <div class="text-muted small">KES {{ number_format($totalCost, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">All feed issuances</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Avg Cost per Unit</div>
                            <div class="text-muted small">KES {{ number_format($avgCostPerUnit, 2) }}/unit</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 75%"></div>
                            </div>
                            <small class="text-muted">Average unit price</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Avg per Issuance</div>
                            <div class="text-muted small">KES {{ number_format($avgPerIssuance, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 70%"></div>
                            </div>
                            <small class="text-muted">Per transaction average</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.feeds.index') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-wheat-awn mr-1"></i>View Feed Catalog
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Stats -->
            <div class="card card-success card-outline elevation-3">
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
                                <h5 class="description-header">{{ $issuances->total() }}</h5>
                                <span class="description-text text-primary">ISSUANCES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($totalQuantity) }}</h5>
                                <span class="description-text text-success">TOTAL QTY</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ number_format($totalCost, 0) }}</h5>
                                <span class="description-text text-warning">TOTAL COST</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $issuances->pluck('feed_id')->unique()->count() }}</h5>
                                <span class="description-text text-info">FEED TYPES</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-layer-group mr-1"></i>Batches
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-clipboard-list mr-1"></i>Production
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
                    <form action="{{ route('poultry.feed-issuances.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id">Batch</label>
                                    <select class="form-control" id="batch_id" name="batch_id">
                                        <option value="">All Batches</option>
                                        @foreach($batches ?? [] as $batchOption)
                                            <option value="{{ $batchOption->id }}" {{ request('batch_id') == $batchOption->id ? 'selected' : '' }}>
                                                {{ $batchOption->batch_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_id">Feed</label>
                                    <select class="form-control" id="feed_id" name="feed_id">
                                        <option value="">All Feeds</option>
                                        @foreach($feeds ?? [] as $feedOption)
                                            <option value="{{ $feedOption->id }}" {{ request('feed_id') == $feedOption->id ? 'selected' : '' }}>
                                                {{ $feedOption->name }}
                                            </option>
                                        @endforeach
                                    </select>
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
                                    <label for="min_quantity">Min Quantity</label>
                                    <input type="number" class="form-control" id="min_quantity" name="min_quantity" value="{{ request('min_quantity') }}" placeholder="e.g., 50">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="issued_by">Issued By</label>
                                    <input type="text" class="form-control" id="issued_by" name="issued_by" value="{{ request('issued_by') }}" placeholder="Enter name">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-secondary">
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

function filterByFeed(feedId) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (feedId) {
        url.searchParams.set('feed_id', feedId);
    } else {
        url.searchParams.delete('feed_id');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
