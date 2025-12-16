@extends('layouts.dashboard')

@section('title', 'Inventory Transactions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-exchange-alt mr-2"></i>Inventory Transactions</h1>
            <p class="text-muted mb-0">Track all stock movements</p>
        </div>
    </div>
@stop

@section('content')
    <!-- Filters -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i>Filters</h3>
                </div>
                <div class="card-body">
                    <form method="GET">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Inventory Item</label>
                                    <select name="inventory_id" class="form-control">
                                        <option value="">All Items</option>
                                        @foreach($inventory as $item)
                                            <option value="{{ $item->id }}" {{ request('inventory_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->item_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Transaction Type</label>
                                    <select name="transaction_type" class="form-control">
                                        <option value="">All Types</option>
                                        <option value="in" {{ request('transaction_type') == 'in' ? 'selected' : '' }}>Stock In</option>
                                        <option value="out" {{ request('transaction_type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                                        <option value="adjustment" {{ request('transaction_type') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-search mr-1"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Transaction History</h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $transactions->total() }} Transactions</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Item</th>
                                    <th>Warehouse</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Unit Cost</th>
                                    <th>Total Cost</th>
                                    <th>Balance After</th>
                                    <th>Reference</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('poultry.inventory.show', $transaction->inventory) }}">
                                            {{ $transaction->inventory->item_name }}
                                        </a>
                                    </td>
                                    <td>{{ $transaction->inventory->warehouse->name }}</td>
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
                                        {{ $transaction->inventory->unit_of_measure }}
                                    </td>
                                    <td>KES {{ number_format($transaction->unit_cost, 2) }}</td>
                                    <td>KES {{ number_format($transaction->total_cost, 2) }}</td>
                                    <td><strong>{{ number_format($transaction->balance_after, 2) }}</strong> {{ $transaction->inventory->unit_of_measure }}</td>
                                    <td>{{ $transaction->reference_number ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('poultry.inventory-transactions.show', $transaction) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Transactions Found</h5>
                                        <p class="text-muted">Transactions will appear here as inventory is updated.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($transactions->count() > 0)
                            <tfoot>
                                <tr class="bg-light">
                                    <th colspan="6" class="text-right">Total Transaction Value:</th>
                                    <th colspan="4">KES {{ number_format($transactions->sum('total_cost'), 2) }}</th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
