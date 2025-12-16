@extends('layouts.dashboard')

@section('title', 'Transaction Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-exchange-alt mr-2"></i>Transaction Details</h1>
            <p class="text-muted mb-0">{{ $inventoryTransaction->transaction_date->format('F d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.inventory-transactions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Transaction Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Transaction Information</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Transaction Date:</strong><br>{{ $inventoryTransaction->transaction_date->format('F d, Y') }}</p>
                            <p><strong>Transaction Time:</strong><br>{{ $inventoryTransaction->transaction_date->format('h:i A') }}</p>
                            <p><strong>Transaction Type:</strong><br>
                                @if($inventoryTransaction->transaction_type == 'in')
                                    <span class="badge badge-success badge-lg">Stock In</span>
                                @elseif($inventoryTransaction->transaction_type == 'out')
                                    <span class="badge badge-danger badge-lg">Stock Out</span>
                                @else
                                    <span class="badge badge-info badge-lg">Adjustment</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Reference Number:</strong><br>{{ $inventoryTransaction->reference_number ?? 'N/A' }}</p>
                            <p><strong>Recorded By:</strong><br>{{ $inventoryTransaction->creator->name ?? 'System' }}</p>
                            <p><strong>Record Date:</strong><br>{{ $inventoryTransaction->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>

                    @if($inventoryTransaction->notes)
                    <div class="mt-3">
                        <p><strong>Notes / Reason:</strong></p>
                        <div class="alert alert-secondary">
                            {{ $inventoryTransaction->notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quantity & Cost Details -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calculator mr-1"></i>Quantity & Cost Details</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-{{ $inventoryTransaction->transaction_type == 'in' ? 'success' : ($inventoryTransaction->transaction_type == 'out' ? 'danger' : 'info') }}">
                                <span class="info-box-icon"><i class="fas fa-{{ $inventoryTransaction->transaction_type == 'in' ? 'plus' : ($inventoryTransaction->transaction_type == 'out' ? 'minus' : 'exchange-alt') }}"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Quantity</span>
                                    <span class="info-box-number">
                                        @if($inventoryTransaction->transaction_type == 'in' || $inventoryTransaction->transaction_type == 'adjustment')
                                            +{{ number_format($inventoryTransaction->quantity, 2) }}
                                        @else
                                            -{{ number_format($inventoryTransaction->quantity, 2) }}
                                        @endif
                                        {{ $inventoryTransaction->inventory->unit_of_measure }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-balance-scale"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Balance After</span>
                                    <span class="info-box-number">{{ number_format($inventoryTransaction->balance_after, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <td width="40%" class="bg-light"><strong>Unit Cost:</strong></td>
                            <td>KES {{ number_format($inventoryTransaction->unit_cost, 2) }} per {{ $inventoryTransaction->inventory->unit_of_measure }}</td>
                        </tr>
                        <tr>
                            <td class="bg-light"><strong>Quantity:</strong></td>
                            <td>{{ number_format($inventoryTransaction->quantity, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}</td>
                        </tr>
                        <tr class="table-success">
                            <td class="bg-light"><strong>Total Cost:</strong></td>
                            <td><strong>KES {{ number_format($inventoryTransaction->total_cost, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Inventory Item Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-box mr-1"></i>Inventory Item</h3>
                </div>
                <div class="card-body">
                    <p><strong>Item Name:</strong><br>{{ $inventoryTransaction->inventory->item_name }}</p>
                    <p><strong>Item Code:</strong><br>{{ $inventoryTransaction->inventory->item_code }}</p>
                    <p><strong>Item Type:</strong><br>
                        <span class="badge badge-info">{{ ucfirst($inventoryTransaction->inventory->item_type) }}</span>
                    </p>
                    <p><strong>Current Stock:</strong><br>
                        {{ number_format($inventoryTransaction->inventory->quantity, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}
                    </p>
                    <a href="{{ route('poultry.inventory.show', $inventoryTransaction->inventory) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i>View Item Details
                    </a>
                </div>
            </div>

            <!-- Warehouse Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-warehouse mr-1"></i>Warehouse</h3>
                </div>
                <div class="card-body">
                    <p><strong>Warehouse:</strong><br>{{ $inventoryTransaction->inventory->warehouse->name }}</p>
                    <p><strong>Location:</strong><br>{{ $inventoryTransaction->inventory->warehouse->location }}</p>
                    <p><strong>Warehouse Type:</strong><br>
                        <span class="badge badge-secondary">{{ ucfirst(str_replace('_', ' ', $inventoryTransaction->inventory->warehouse->warehouse_type)) }}</span>
                    </p>
                    <a href="{{ route('poultry.warehouses.show', $inventoryTransaction->inventory->warehouse) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-eye mr-2"></i>View Warehouse
                    </a>
                </div>
            </div>

            <!-- Transaction Impact -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i>Transaction Impact</h3>
                </div>
                <div class="card-body">
                    <p><strong>Transaction Effect:</strong></p>
                    @if($inventoryTransaction->transaction_type == 'in')
                        <div class="alert alert-success">
                            <i class="fas fa-arrow-up mr-2"></i>
                            Stock increased by {{ number_format($inventoryTransaction->quantity, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}
                        </div>
                    @elseif($inventoryTransaction->transaction_type == 'out')
                        <div class="alert alert-danger">
                            <i class="fas fa-arrow-down mr-2"></i>
                            Stock decreased by {{ number_format($inventoryTransaction->quantity, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-sync mr-2"></i>
                            Stock adjusted by {{ number_format($inventoryTransaction->quantity, 2) }} {{ $inventoryTransaction->inventory->unit_of_measure }}
                        </div>
                    @endif

                    <p><strong>Financial Impact:</strong></p>
                    <p class="text-center">
                        <span class="h4">KES {{ number_format($inventoryTransaction->total_cost, 2) }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@stop
