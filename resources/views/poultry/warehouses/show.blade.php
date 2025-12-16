@extends('layouts.dashboard')

@section('title', 'Warehouse Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>{{ $warehouse->name }}</h1>
            <p class="text-muted mb-0">{{ $warehouse->code }} - {{ $warehouse->location }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.warehouses.edit', $warehouse) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.warehouses.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Capacity & Utilization -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Capacity & Utilization</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Capacity</span>
                                    <span class="info-box-number">{{ number_format($stats['capacity']) }} {{ strtoupper($warehouse->unit) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Current Stock</span>
                                    <span class="info-box-number">{{ number_format($stats['current_stock']) }} {{ strtoupper($warehouse->unit) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Available</span>
                                    <span class="info-box-number">{{ number_format($stats['available_capacity']) }} {{ strtoupper($warehouse->unit) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h5>Utilization Rate</h5>
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar {{ $stats['utilization_rate'] > 80 ? 'bg-danger' : ($stats['utilization_rate'] > 60 ? 'bg-warning' : 'bg-success') }}" 
                                     role="progressbar" 
                                     style="width: {{ $stats['utilization_rate'] }}%;" 
                                     aria-valuenow="{{ $stats['utilization_rate'] }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    <strong>{{ number_format($stats['utilization_rate'], 1) }}%</strong>
                                </div>
                            </div>
                            @if($stats['utilization_rate'] > 80)
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i> Warehouse is at high capacity!
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stored Items -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-boxes mr-1"></i>Stored Items</h3>
                    <div class="card-tools">
                        <span class="badge badge-success">{{ $stats['total_items'] }} Items</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($warehouse->feeds->count() > 0)
                    <h5>Feeds</h5>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Feed Name</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Value (KES)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($warehouse->feeds as $feed)
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.feeds.show', $feed) }}">{{ $feed->name }}</a>
                                </td>
                                <td><span class="badge badge-info">{{ ucfirst($feed->feed_type) }}</span></td>
                                <td>{{ number_format($feed->quantity_in_stock) }} {{ $feed->unit_of_measure }}</td>
                                <td>KES {{ number_format($feed->quantity_in_stock * $feed->cost_per_unit, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif

                    @if($warehouse->inventory->count() > 0)
                    <h5 class="mt-3">Other Inventory</h5>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Value (KES)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($warehouse->inventory as $item)
                            <tr>
                                <td>{{ $item->item_name }}</td>
                                <td><span class="badge badge-secondary">{{ ucfirst($item->category) }}</span></td>
                                <td>{{ number_format($item->quantity) }} {{ $item->unit }}</td>
                                <td>KES {{ number_format($item->quantity * $item->unit_cost, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif

                    @if($stats['total_items'] == 0)
                    <div class="text-center py-4">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No items stored in this warehouse yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Basic Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Warehouse Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Code:</strong><br>{{ $warehouse->code }}</p>
                    <p><strong>Name:</strong><br>{{ $warehouse->name }}</p>
                    <p><strong>Type:</strong><br>
                        <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $warehouse->warehouse_type)) }}</span>
                    </p>
                    <p><strong>Farm:</strong><br>{{ $warehouse->farm->name }}</p>
                    <p><strong>Location:</strong><br>{{ $warehouse->location }}</p>
                </div>
            </div>

            <!-- Features -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cogs mr-1"></i>Features</h3>
                </div>
                <div class="card-body">
                    <p>
                        @if($warehouse->temperature_controlled)
                            <i class="fas fa-check-circle text-success"></i> Temperature Controlled
                        @else
                            <i class="fas fa-times-circle text-muted"></i> Temperature Controlled
                        @endif
                    </p>
                    <p>
                        @if($warehouse->humidity_controlled)
                            <i class="fas fa-check-circle text-success"></i> Humidity Controlled
                        @else
                            <i class="fas fa-times-circle text-muted"></i> Humidity Controlled
                        @endif
                    </p>
                    <p><strong>Status:</strong><br>
                        @if($warehouse->status == 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($warehouse->status == 'maintenance')
                            <span class="badge badge-warning">Maintenance</span>
                        @else
                            <span class="badge badge-secondary">Inactive</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Manager Information -->
            @if($warehouse->manager_name || $warehouse->manager_phone)
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user mr-1"></i>Manager Information</h3>
                </div>
                <div class="card-body">
                    @if($warehouse->manager_name)
                    <p><strong>Name:</strong><br>{{ $warehouse->manager_name }}</p>
                    @endif
                    @if($warehouse->manager_phone)
                    <p><strong>Phone:</strong><br>{{ $warehouse->manager_phone }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Description -->
            @if($warehouse->description)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-align-left mr-1"></i>Description</h3>
                </div>
                <div class="card-body">
                    <p>{{ $warehouse->description }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
@stop
