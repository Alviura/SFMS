@extends('layouts.dashboard')

@section('title', 'Inventory Item Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-box mr-2"></i>{{ $inventory->item_name }}</h1>
            <p class="text-muted mb-0">Code: {{ $inventory->item_code }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.inventory.edit', $inventory) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.inventory.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Stock Overview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Stock Overview</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-boxes"></i></span>
                                <div class="info-box

-content">
                                    <span class="info-box-text">Current Stock</span>
                                    <span class="info-box-number">{{ number_format($stats['quantity'], 2) }} {{ $inventory->unit_of_measure }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Value</span>
                                    <span class="info-box-number">KES {{ number_format($stats['total_value'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-bell"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Reorder Level</span>
                                    <span class="info-box-number">{{ number_format($stats['reorder_level'] ?? 0, 2) }} {{ $inventory->unit_of_measure }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($stats['needs_reorder'])
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Low Stock Alert!</strong> Current stock is at or below reorder level.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-exchange-alt mr-1"></i>Recent Transactions</h3>
                    <div class="card-tools">
                        <span class="badge badge-success">{{ $inventory->transactions->count() }} Transactions</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($inventory->transactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Balance</th>
                                    <th>Reference</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inventory->transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($transaction->transaction_type == 'in')
                                            <span class="badge badge-success">Stock In</span>
                                        @elseif($transaction->transaction_type == 'out')
                                            <span class="badge badge-danger">Stock Out</span>
                                        @else
                                            <span class="badge badge-info">Adjustment</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->transaction_type == 'in' || $transaction->transaction_type == 'adjustment')
                                            <span class="text-success">+{{ number_format($transaction->quantity, 2) }}</span>
                                        @else
                                            <span class="text-danger">-{{ number_format($transaction->quantity, 2) }}</span>
                                        @endif
                                        {{ $inventory->unit_of_measure }}
                                    </td>
                                    <td>{{ number_format($transaction->balance_after, 2) }} {{ $inventory->unit_of_measure }}</td>
                                    <td>{{ $transaction->reference_number ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <p class="text-muted">No transactions recorded yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Item Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Item Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Code:</strong><br>{{ $inventory->item_code }}</p>
                    <p><strong>Name:</strong><br>{{ $inventory->item_name }}</p>
                    <p><strong>Type:</strong><br>
                        <span class="badge badge-info">{{ ucfirst($inventory->item_type) }}</span>
                    </p>
                    <p><strong>Warehouse:</strong><br>{{ $inventory->warehouse->name }}</p>
                    <p><strong>Unit:</strong><br>{{ $inventory->unit_of_measure }}</p>
                    <p><strong>Unit Cost:</strong><br>KES {{ number_format($stats['unit_cost'], 2) }}</p>
                    @if($inventory->supplier)
                    <p><strong>Supplier:</strong><br>{{ $inventory->supplier }}</p>
                    @endif
                    @if($inventory->expiry_date)
                    <p><strong>Expiry Date:</strong><br>
                        {{ $inventory->expiry_date->format('M d, Y') }}
                        @if($inventory->expiry_date <= now()->addDays(30))
                            <br><span class="badge badge-danger">Expiring Soon</span>
                        @endif
                    </p>
                    @endif
                </div>
            </div>

            <!-- Description -->
            @if($inventory->description)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-align-left mr-1"></i>Description</h3>
                </div>
                <div class="card-body">
                    <p>{{ $inventory->description }}</p>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bolt mr-1"></i>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('poultry.inventory-transactions.create', ['inventory_id' => $inventory->id]) }}" class="btn btn-success btn-block">
                        <i class="fas fa-plus mr-2"></i>Record Transaction
                    </a>
                    <a href="{{ route('poultry.inventory.edit', $inventory) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit mr-2"></i>Edit Item
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
