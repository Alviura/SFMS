@extends('layouts.dashboard')

@section('title', 'Customer Details')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Customer Details</h1>
        <div>
            <a href="{{ route('poultry.customers.edit', $customer) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('poultry.customers.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Customer Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Customer Name:</th>
                        <td>{{ $customer->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $customer->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $customer->phone }}</td>
                    </tr>
                    <tr>
                        <th>Customer Type:</th>
                        <td>
                            <span class="badge badge-{{ $customer->customer_type == 'wholesale' ? 'primary' : ($customer->customer_type == 'contract' ? 'success' : 'info') }}">
                                {{ ucfirst($customer->customer_type) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td>{{ $customer->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Credit Limit:</th>
                        <td>{{ number_format($customer->credit_limit, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Payment Terms:</th>
                        <td>{{ $customer->payment_terms }} days</td>
                    </tr>
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $customer->notes ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Account Summary</h3>
            </div>
            <div class="card-body">
                @php
                    $totalOrders = $customer->orders()->count();
                    $totalInvoiced = $customer->invoices()->sum('total_amount');
                    $totalPaid = $customer->invoices()->sum('amount_paid');
                    $currentBalance = $totalInvoiced - $totalPaid;
                    $creditAvailable = $customer->credit_limit - $currentBalance;
                @endphp
                <table class="table table-borderless">
                    <tr>
                        <th width="50%">Total Orders:</th>
                        <td class="text-right">{{ $totalOrders }}</td>
                    </tr>
                    <tr>
                        <th>Total Invoiced:</th>
                        <td class="text-right">{{ number_format($totalInvoiced, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Total Paid:</th>
                        <td class="text-right text-success">{{ number_format($totalPaid, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Current Balance:</th>
                        <td class="text-right {{ $currentBalance > 0 ? 'text-danger' : 'text-success' }}">
                            <strong>{{ number_format($currentBalance, 2) }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Credit Available:</th>
                        <td class="text-right {{ $creditAvailable < 0 ? 'text-danger' : 'text-info' }}">
                            <strong>{{ number_format($creditAvailable, 2) }}</strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Activity</h3>
            </div>
            <div class="card-body">
                <p><strong>Created:</strong> {{ $customer->created_at->format('M d, Y') }}</p>
                <p><strong>Last Updated:</strong> {{ $customer->updated_at->diffForHumans() }}</p>
                <p><strong>Last Order:</strong> 
                    @if($customer->orders()->latest()->first())
                        {{ $customer->orders()->latest()->first()->order_date->format('M d, Y') }}
                    @else
                        No orders yet
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Orders</h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders()->latest()->take(10)->get() as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->order_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('poultry.orders.show', $order) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
