@extends('layouts.dashboard')

@section('title', 'Feed Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-wheat-awn mr-2"></i>{{ $feed->name }}</h1>
            <p class="text-muted mb-0">{{ $feed->code }} - {{ ucfirst($feed->feed_type) }} Feed</p>
        </div>
        <div>
            <a href="{{ route('poultry.feeds.edit', $feed) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.feeds.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Stock Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-box mr-1"></i>Stock Information</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Current Stock</span>
                                    <span class="info-box-number">{{ number_format($stats['quantity_in_stock']) }} {{ $feed->unit_of_measure }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Stock Value</span>
                                    <span class="info-box-number">KES {{ number_format($stats['stock_value'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Warehouse:</strong> {{ $feed->warehouse->name }}</p>
                            <p><strong>Reorder Level:</strong> {{ $feed->reorder_level ? number_format($feed->reorder_level) . ' ' . $feed->unit_of_measure : 'Not set' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Cost Per Unit:</strong> KES {{ number_format($feed->cost_per_unit, 2) }}</p>
                            <p><strong>Total Issued:</strong> {{ number_format($stats['total_issued']) }} {{ $feed->unit_of_measure }}</p>
                        </div>
                    </div>

                    @if($stats['needs_reorder'])
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Low Stock Alert!</strong> Stock level is below reorder level.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Nutritional Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-dna mr-1"></i>Nutritional Composition</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Protein:</strong></td>
                                    <td>{{ $feed->protein_percentage ? number_format($feed->protein_percentage, 1) . '%' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Energy:</strong></td>
                                    <td>{{ $feed->energy_kcal_per_kg ? number_format($feed->energy_kcal_per_kg) . ' kcal/kg' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Fiber:</strong></td>
                                    <td>{{ $feed->fiber_percentage ? number_format($feed->fiber_percentage, 1) . '%' : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Fat:</strong></td>
                                    <td>{{ $feed->fat_percentage ? number_format($feed->fat_percentage, 1) . '%' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Calcium:</strong></td>
                                    <td>{{ $feed->calcium_percentage ? number_format($feed->calcium_percentage, 1) . '%' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phosphorus:</strong></td>
                                    <td>{{ $feed->phosphorus_percentage ? number_format($feed->phosphorus_percentage, 1) . '%' : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Issuances -->
            @if($feed->issuances->count() > 0)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i>Recent Issuances</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Batch</th>
                                <th>Quantity</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feed->issuances as $issuance)
                            <tr>
                                <td>{{ $issuance->issuance_date->format('M d, Y') }}</td>
                                <td>{{ $issuance->batch->batch_number }}</td>
                                <td>{{ number_format($issuance->quantity_issued) }} {{ $feed->unit_of_measure }}</td>
                                <td>KES {{ number_format($issuance->total_cost, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Description -->
            @if($feed->description)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info mr-1"></i>Description</h3>
                </div>
                <div class="card-body">
                    <p>{{ $feed->description }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Basic Info -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tag mr-1"></i>Basic Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Code:</strong> {{ $feed->code }}</p>
                    <p><strong>Name:</strong> {{ $feed->name }}</p>
                    <p><strong>Type:</strong> <span class="badge badge-primary">{{ ucfirst($feed->feed_type) }}</span></p>
                    <p><strong>Unit:</strong> {{ strtoupper($feed->unit_of_measure) }}</p>
                </div>
            </div>

            <!-- Supplier Info -->
            @if($feed->supplier || $feed->manufacturer)
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-truck mr-1"></i>Supplier Details</h3>
                </div>
                <div class="card-body">
                    @if($feed->supplier)
                    <p><strong>Supplier:</strong> {{ $feed->supplier }}</p>
                    @endif
                    @if($feed->manufacturer)
                    <p><strong>Manufacturer:</strong> {{ $feed->manufacturer }}</p>
                    @endif
                    @if($feed->batch_number)
                    <p><strong>Batch #:</strong> {{ $feed->batch_number }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Date Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar mr-1"></i>Date Information</h3>
                </div>
                <div class="card-body">
                    @if($feed->manufacturing_date)
                    <p><strong>Manufacturing:</strong> {{ $feed->manufacturing_date->format('M d, Y') }}</p>
                    @endif
                    @if($feed->expiry_date)
                    <p><strong>Expiry:</strong> {{ $feed->expiry_date->format('M d, Y') }}</p>
                    @if($feed->expiry_date <= now()->addDays(30))
                        <span class="badge badge-danger">Expiring Soon!</span>
                    @endif
                    @endif
                    <p><strong>Added:</strong> {{ $feed->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <!-- Status -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i>Status</h3>
                </div>
                <div class="card-body">
                    @if($stats['needs_reorder'])
                        <div class="alert alert-warning mb-2">
                            <i class="fas fa-exclamation-triangle"></i> Low Stock
                        </div>
                    @elseif($stats['quantity_in_stock'] > 0)
                        <div class="alert alert-success mb-2">
                            <i class="fas fa-check-circle"></i> In Stock
                        </div>
                    @else
                        <div class="alert alert-danger mb-2">
                            <i class="fas fa-times-circle"></i> Out of Stock
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
