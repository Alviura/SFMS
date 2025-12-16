@extends('layouts.dashboard')

@section('title', 'Inventory Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-boxes mr-2"></i>Inventory Management</h1>
            <p class="text-muted mb-0">Track and manage all inventory items across warehouses</p>
        </div>
        <div>
            <a href="{{ route('poultry.inventory.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Item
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
                    <i class="fas fa-box"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Items</span>
                    <span class="info-box-number">{{ $inventory->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Inventory
                        </span>
                        items tracked
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KES {{ number_format($inventory->sum('total_value') ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Stock
                        </span>
                        valuation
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
                    <span class="info-box-text">Low Stock</span>
                    <span class="info-box-number">{{ $inventory->filter(function($i) { return $i->current_quantity <= ($i->reorder_level ?? 0); })->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-bell"></i> Need
                        </span>
                        reordering
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Expiring Soon</span>
                    <span class="info-box-number">{{ $inventory->filter(function($i) { return $i->expiry_date && $i->expiry_date <= now()->addDays(30); })->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-calendar-times"></i> Within
                        </span>
                        30 days
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Inventory Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Inventory Items
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="eggs" {{ request('item_type') == 'eggs' ? 'selected' : '' }}>Eggs</option>
                                <option value="meat" {{ request('item_type') == 'meat' ? 'selected' : '' }}>Meat</option>
                                <option value="processed" {{ request('item_type') == 'processed' ? 'selected' : '' }}>Processed</option>
                                <option value="packaging" {{ request('item_type') == 'packaging' ? 'selected' : '' }}>Packaging</option>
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
                                    <th>Item Details</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Unit Cost</th>
                                    <th>Total Value</th>
                                    <th>Warehouse</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventory as $item)
                                <tr class="{{ $item->current_quantity <= ($item->reorder_level ?? 0) ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-box text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $item->item_name }}</div>
                                                <small class="text-muted">Code: {{ $item->item_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $item->item_type)) }}
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($item->current_quantity, 2) }}</div>
                                            <small class="text-muted">{{ $item->unit_of_measure }}</small>
                                        </div>
                                        @if($item->current_quantity <= ($item->reorder_level ?? 0))
                                            <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Low</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">KES {{ number_format($item->unit_cost, 2) }}</div>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-success">KES {{ number_format($item->total_value, 2) }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $item->warehouse->warehouse_name ?? $item->warehouse->name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @if($item->expiry_date && $item->expiry_date <= now()->addDays(30))
                                            <span class="badge badge-danger">
                                                <i class="fas fa-clock"></i> Expiring
                                            </span>
                                        @elseif($item->current_quantity > 0)
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> In Stock
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-times-circle"></i> Out
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.inventory.show', $item) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.inventory.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Inventory Items</h5>
                                            <p class="text-muted">Start tracking your inventory by adding items.</p>
                                            <a href="{{ route('poultry.inventory.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Item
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
                        {{ $inventory->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $inventory->firstItem() ?? 0 }} to {{ $inventory->lastItem() ?? 0 }} of {{ $inventory->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Item Type Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Item Types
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
                                <h5 class="description-header text-warning">{{ $inventory->where('item_type', 'eggs')->count() }}</h5>
                                <span class="description-text">EGGS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-danger">{{ $inventory->where('item_type', 'meat')->count() }}</h5>
                                <span class="description-text">MEAT</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-info">{{ $inventory->where('item_type', 'processed')->count() }}</h5>
                                <span class="description-text">PROCESSED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-secondary">{{ $inventory->where('item_type', 'other')->count() }}</h5>
                                <span class="description-text">OTHER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Value Analysis -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Value Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalValue = $inventory->sum('total_value');
                        $avgValue = $inventory->count() > 0 ? $totalValue / $inventory->count() : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Stock Value</div>
                            <div class="text-muted small">KES {{ number_format($totalValue, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">All inventory</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Average Item Value</div>
                            <div class="text-muted small">KES {{ number_format($avgValue, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 70%"></div>
                            </div>
                            <small class="text-muted">Per item average</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Items Tracked</div>
                            <div class="text-muted small">{{ $inventory->total() }} items</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 85%"></div>
                            </div>
                            <small class="text-muted">Total count</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.warehouses.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-warehouse mr-1"></i>Warehouses
                    </a>
                </div>
            </div>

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
                                <h5 class="description-header">{{ $inventory->where('current_quantity', '>', 0)->count() }}</h5>
                                <span class="description-text text-success">IN STOCK</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $inventory->where('current_quantity', '<=', 0)->count() }}</h5>
                                <span class="description-text text-secondary">OUT</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $inventory->filter(function($i) { return $i->current_quantity <= ($i->reorder_level ?? 0); })->count() }}</h5>
                                <span class="description-text text-warning">LOW STOCK</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $inventory->filter(function($i) { return $i->expiry_date && $i->expiry_date <= now()->addDays(30); })->count() }}</h5>
                                <span class="description-text text-danger">EXPIRING</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.orders.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-shopping-cart mr-1"></i>Orders
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.customers.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-users mr-1"></i>Customers
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                    <form action="{{ route('poultry.inventory.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Name or code...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="warehouse_id">Warehouse</label>
                                    <select class="form-control" id="warehouse_id" name="warehouse_id">
                                        <option value="">All Warehouses</option>
                                        @foreach($warehouses ?? [] as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="item_type">Item Type</label>
                                    <select class="form-control" id="item_type" name="item_type">
                                        <option value="">All Types</option>
                                        <option value="eggs" {{ request('item_type') == 'eggs' ? 'selected' : '' }}>Eggs</option>
                                        <option value="meat" {{ request('item_type') == 'meat' ? 'selected' : '' }}>Meat</option>
                                        <option value="processed" {{ request('item_type') == 'processed' ? 'selected' : '' }}>Processed</option>
                                        <option value="packaging" {{ request('item_type') == 'packaging' ? 'selected' : '' }}>Packaging</option>
                                        <option value="medication" {{ request('item_type') == 'medication' ? 'selected' : '' }}>Medication</option>
                                    </select>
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
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.inventory.index') }}" class="btn btn-secondary">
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
.badge { padding: 0.35em 0.65em; font-size: 0.85em; }
.table td { vertical-align: middle; }
.table-warning { background-color: #fff3cd !important; }
.info-box-number { font-size: 1.8rem; font-weight: 700; }
.progress { background-color: #f4f4f4; }
.description-header { margin: 0; padding: 0; font-weight: bold; font-size: 1.5rem; }
.description-text { font-size: 0.75rem; font-weight: 600; color: #6c757d; text-transform: uppercase; }
</style>
@stop

@section('js')
<script>
function filterByType(type) {
    var url = new URL(window.location.href);
    if (type) { url.searchParams.set('item_type', type); } else { url.searchParams.delete('item_type'); }
    window.location.href = url.toString();
}
$(function () { $('[data-toggle="tooltip"]').tooltip(); });
</script>
@stop
