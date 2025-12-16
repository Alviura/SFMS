@extends('layouts.dashboard')

@section('title', 'Feed Catalog Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-wheat-awn mr-2"></i>Feed Catalog Management</h1>
            <p class="text-muted mb-0">Manage feed inventory and nutritional information</p>
        </div>
        <div>
            <a href="{{ route('poultry.feeds.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Feed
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
                    <i class="fas fa-wheat-awn"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Feed Types</span>
                    <span class="info-box-number">{{ $feeds->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Active
                        </span>
                        feed catalog
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-box"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">In Stock</span>
                    <span class="info-box-number">{{ $feeds->where('quantity_in_stock', '>', 0)->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $feeds->total() > 0 ? round(($feeds->where('quantity_in_stock', '>', 0)->count() / $feeds->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-check-circle"></i> Available
                        </span>
                        feed types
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
                    <span class="info-box-text">Need Reorder</span>
                    <span class="info-box-number">{{ $feeds->filter(function($feed) { return $feed->quantity_in_stock <= ($feed->reorder_level ?? 0); })->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $feeds->total() > 0 ? min(round(($feeds->filter(function($feed) { return $feed->quantity_in_stock <= ($feed->reorder_level ?? 0); })->count() / $feeds->total()) * 100), 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Low
                        </span>
                        stock alert
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-calendar-times"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Expiring Soon</span>
                    <span class="info-box-number">{{ $feeds->filter(function($feed) { return $feed->expiry_date && $feed->expiry_date <= now()->addDays(30); })->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ $feeds->total() > 0 ? min(round(($feeds->filter(function($feed) { return $feed->expiry_date && $feed->expiry_date <= now()->addDays(30); })->count() / $feeds->total()) * 100), 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-clock"></i> Expiry
                        </span>
                        within 30 days
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Feed Catalog Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Feed Catalog
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="starter" {{ request('feed_type') == 'starter' ? 'selected' : '' }}>Starter</option>
                                <option value="grower" {{ request('feed_type') == 'grower' ? 'selected' : '' }}>Grower</option>
                                <option value="finisher" {{ request('feed_type') == 'finisher' ? 'selected' : '' }}>Finisher</option>
                                <option value="layer" {{ request('feed_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                <option value="breeder" {{ request('feed_type') == 'breeder' ? 'selected' : '' }}>Breeder</option>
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
                                    <th>Feed Details</th>
                                    <th>Type</th>
                                    <th>Protein%</th>
                                    <th>Stock</th>
                                    <th>Unit Cost</th>
                                    <th>Stock Value</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feeds as $feed)
                                <tr class="{{ $feed->quantity_in_stock <= ($feed->reorder_level ?? 0) ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-wheat-awn text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $feed->name }}</div>
                                                <small class="text-muted">Code: {{ $feed->code }}</small>
                                                @if($feed->supplier)
                                                    <br><small class="text-muted">{{ $feed->supplier }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $feed->feed_type == 'starter' ? 'info' : ($feed->feed_type == 'grower' ? 'primary' : ($feed->feed_type == 'finisher' ? 'success' : ($feed->feed_type == 'layer' ? 'warning' : 'secondary'))) }}">
                                            <i class="fas fa-tag"></i> {{ ucfirst($feed->feed_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $feed->protein_percentage ? number_format($feed->protein_percentage, 1) . '%' : 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($feed->quantity_in_stock) }}</div>
                                            <small class="text-muted">{{ $feed->unit_of_measure }}</small>
                                        </div>
                                        @if($feed->quantity_in_stock <= ($feed->reorder_level ?? 0))
                                            <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Low Stock</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">KES {{ number_format($feed->cost_per_unit, 2) }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-success">KES {{ number_format($feed->quantity_in_stock * $feed->cost_per_unit, 2) }}</div>
                                    </td>
                                    <td>
                                        @if($feed->expiry_date && $feed->expiry_date <= now()->addDays(30))
                                            <span class="badge badge-danger">
                                                <i class="fas fa-clock"></i> Expiring
                                            </span>
                                        @elseif($feed->quantity_in_stock > 0)
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Available
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-times-circle"></i> Out of Stock
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.feeds.show', $feed) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.feeds.edit', $feed) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-wheat-awn fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Feed Items</h5>
                                            <p class="text-muted">Start building your feed catalog by adding your first feed type.</p>
                                            <a href="{{ route('poultry.feeds.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Feed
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
                        {{ $feeds->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $feeds->firstItem() ?? 0 }} to {{ $feeds->lastItem() ?? 0 }} of {{ $feeds->total() }} entries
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
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-info">{{ $feeds->where('feed_type', 'starter')->count() }}</h5>
                                <span class="description-text">STARTER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ $feeds->where('feed_type', 'grower')->count() }}</h5>
                                <span class="description-text">GROWER</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $feeds->where('feed_type', 'finisher')->count() }}</h5>
                                <span class="description-text">FINISHER</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $feeds->where('feed_type', 'layer')->count() }}</h5>
                                <span class="description-text">LAYER</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-secondary">{{ $feeds->where('feed_type', 'breeder')->count() }}</h5>
                                <span class="description-text">BREEDER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Stock Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Stock Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalStock = $feeds->sum('quantity_in_stock');
                        $totalValue = $feeds->sum(function($feed) { return $feed->quantity_in_stock * $feed->cost_per_unit; });
                        $avgCostPerUnit = $feeds->avg('cost_per_unit');
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Stock Quantity</div>
                            <div class="text-muted small">{{ number_format($totalStock) }} units</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">Across all feed types</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Total Stock Value</div>
                            <div class="text-muted small">KES {{ number_format($totalValue, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 85%"></div>
                            </div>
                            <small class="text-muted">Inventory valuation</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Avg Cost per Unit</div>
                            <div class="text-muted small">KES {{ number_format($avgCostPerUnit, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 70%"></div>
                            </div>
                            <small class="text-muted">Average unit price</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-dolly mr-1"></i>View Issuances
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
                                <h5 class="description-header">{{ $feeds->where('quantity_in_stock', '>', 0)->count() }}</h5>
                                <span class="description-text text-success">IN STOCK</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $feeds->where('quantity_in_stock', '<=', 0)->count() }}</h5>
                                <span class="description-text text-secondary">OUT OF STOCK</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $feeds->filter(function($feed) { return $feed->quantity_in_stock <= ($feed->reorder_level ?? 0); })->count() }}</h5>
                                <span class="description-text text-warning">LOW STOCK</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $feeds->filter(function($feed) { return $feed->expiry_date && $feed->expiry_date <= now()->addDays(30); })->count() }}</h5>
                                <span class="description-text text-danger">EXPIRING</span>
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
                    <form action="{{ route('poultry.feeds.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Name or code...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_type">Feed Type</label>
                                    <select class="form-control" id="feed_type" name="feed_type">
                                        <option value="">All Types</option>
                                        <option value="starter" {{ request('feed_type') == 'starter' ? 'selected' : '' }}>Starter</option>
                                        <option value="grower" {{ request('feed_type') == 'grower' ? 'selected' : '' }}>Grower</option>
                                        <option value="finisher" {{ request('feed_type') == 'finisher' ? 'selected' : '' }}>Finisher</option>
                                        <option value="layer" {{ request('feed_type') == 'layer' ? 'selected' : '' }}>Layer</option>
                                        <option value="breeder" {{ request('feed_type') == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier">Supplier</label>
                                    <input type="text" class="form-control" id="supplier" name="supplier" value="{{ request('supplier') }}" placeholder="Supplier name...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_stock">Min Stock Quantity</label>
                                    <input type="number" class="form-control" id="min_stock" name="min_stock" value="{{ request('min_stock') }}" placeholder="e.g., 100">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stock_status">Stock Status</label>
                                    <select class="form-control" id="stock_status" name="stock_status">
                                        <option value="">All Status</option>
                                        <option value="in_stock" {{ request('stock_status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                        <option value="expiring" {{ request('stock_status') == 'expiring' ? 'selected' : '' }}>Expiring Soon</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_protein">Min Protein %</label>
                                    <input type="number" step="0.1" class="form-control" id="min_protein" name="min_protein" value="{{ request('min_protein') }}" placeholder="e.g., 18">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.feeds.index') }}" class="btn btn-secondary">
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
.table-warning {
    background-color: #fff3cd !important;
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
function filterByType(type) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (type) {
        url.searchParams.set('feed_type', type);
    } else {
        url.searchParams.delete('feed_type');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
