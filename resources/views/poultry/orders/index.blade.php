@extends('layouts.dashboard')

@section('title', 'Orders Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shopping-cart mr-2"></i>Orders Management</h1>
            <p class="text-muted mb-0">Track and manage customer orders and deliveries</p>
        </div>
        <div>
            <a href="{{ route('poultry.orders.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>New Order
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Orders</span>
                    <span class="info-box-number">{{ $orders->where('status', 'pending')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width:{{ $orders->total() > 0 ? round(($orders->where('status', 'pending')->count() / $orders->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-hourglass-half"></i> Awaiting</span> confirmation</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Delivered</span>
                    <span class="info-box-number">{{ $orders->where('status', 'delivered')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width:{{ $orders->total() > 0 ? round(($orders->where('status', 'delivered')->count() / $orders->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-truck"></i> Successfully</span> completed</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Processing</span>
                    <span class="info-box-number">{{ $orders->where('status', 'processing')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width:70%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-spinner"></i> In</span> progress</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KES {{ number_format($orders->sum('total_amount') ?? 0, 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width:95%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-chart-line"></i> Order</span> revenue</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Orders</h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width:110px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr><th>Order Details</th><th>Customer</th><th>Items</th><th>Amount</th><th>Payment</th><th>Delivery</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                                <i class="fas fa-shopping-cart text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $order->order_number }}</div>
                                                <small class="text-muted">{{ $order->order_date->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><a href="{{ route('poultry.customers.show', $order->customer) }}">{{ $order->customer->name }}</a></td>
                                    <td><span class="badge badge-secondary">{{ $order->items->count() }} items</span></td>
                                    <td><div class="font-weight-bold text-success">KES {{ number_format($order->total_amount, 2) }}</div></td>
                                    <td><span class="badge badge-{{ $order->payment_method == 'cash' ? 'success' : 'info' }}">{{ ucfirst($order->payment_method) }}</span></td>
                                    <td>@if($order->delivery_date){{ $order->delivery_date->format('M d') }}@else<span class="text-muted">Not set</span>@endif</td>
                                    <td>
                                        <span class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'pending' ? 'warning' : ($order->status == 'processing' ? 'info' : ($order->status == 'cancelled' ? 'danger' : 'primary'))) }}">
                                            <i class="fas fa-{{ $order->status == 'delivered' ? 'check' : ($order->status == 'pending' ? 'clock' : ($order->status == 'processing' ? 'cog' : 'times')) }}"></i> {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.orders.show', $order) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                            @if($order->status == 'pending')<a href="{{ route('poultry.orders.edit', $order) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>@endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Orders</h5>
                                        <p class="text-muted">Create your first customer order.</p>
                                        <a href="{{ route('poultry.orders.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Create Order</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">{{ $orders->appends(request()->query())->links() }}</div>
                    <div class="float-right"><small class="text-muted">Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries</small></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Order Status</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-warning">{{ $orders->where('status', 'pending')->count() }}</h5><span class="description-text">PENDING</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-info">{{ $orders->where('status', 'processing')->count() }}</h5><span class="description-text">PROCESSING</span></div></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-success">{{ $orders->where('status', 'delivered')->count() }}</h5><span class="description-text">DELIVERED</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-danger">{{ $orders->where('status', 'cancelled')->count() }}</h5><span class="description-text">CANCELLED</span></div></div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Revenue Analysis</h3></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Revenue</div>
                            <div class="text-muted small">KES {{ number_format($orders->sum('total_amount') ?? 0) }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                            <small class="text-muted">All orders</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Average Order</div>
                            <div class="text-muted small">KES {{ $orders->count() > 0 ? number_format($orders->sum('total_amount') / $orders->count()) : 0 }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-info" style="width:75%"></div></div>
                            <small class="text-muted">Per transaction</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center"><a href="{{ route('poultry.invoices.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-file-invoice mr-1"></i>Invoices</a></div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Statistics</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header">{{ $orders->total() }}</h5><span class="description-text text-primary">TOTAL ORDERS</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header">{{ $orders->pluck('customer_id')->unique()->count() }}</h5><span class="description-text">CUSTOMERS</span></div></div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6"><a href="{{ route('poultry.customers.index') }}" class="btn btn-sm btn-outline-primary btn-block"><i class="fas fa-users mr-1"></i>Customers</a></div>
                        <div class="col-6"><a href="{{ route('poultry.invoices.index') }}" class="btn btn-sm btn-outline-info btn-block"><i class="fas fa-file-invoice mr-1"></i>Invoices</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="advancedSearchModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary"><h5 class="modal-title text-white"><i class="fas fa-search mr-2"></i>Advanced Search</h5><button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button></div>
                <div class="modal-body">
                    <form action="{{ route('poultry.orders.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Order Number</label><input type="text" class="form-control" name="order_number" value="{{ request('order_number') }}" placeholder="Enter order number"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Customer</label><select class="form-control" name="customer_id"><option value="">All Customers</option>@foreach($customers ?? [] as $customer)<option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>@endforeach</select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="">All Status</option><option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option><option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option><option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option><option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option><option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Payment Method</label><select class="form-control" name="payment_method"><option value="">All Methods</option><option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option><option value="mpesa" {{ request('payment_method') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option><option value="bank" {{ request('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option><option value="credit" {{ request('payment_method') == 'credit' ? 'selected' : '' }}>Credit</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Start Date</label><input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>End Date</label><input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}"></div></div>
                        </div>
                        <div class="modal-footer"><a href="{{ route('poultry.orders.index') }}" class="btn btn-secondary"><i class="fas fa-redo mr-1"></i>Reset</a><button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i>Search</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge{padding:0.35em 0.65em;font-size:0.85em}.table td{vertical-align:middle}.info-box-number{font-size:1.8rem;font-weight:700}.progress{background-color:#f4f4f4}.description-header{margin:0;padding:0;font-weight:bold;font-size:1.5rem}.description-text{font-size:0.75rem;font-weight:600;color:#6c757d;text-transform:uppercase}
</style>
@stop

@section('js')
<script>
function filterByStatus(status){var url=new URL(window.location.href);if(status){url.searchParams.set('status',status)}else{url.searchParams.delete('status')}window.location.href=url.toString()}
$(function(){$('[data-toggle="tooltip"]').tooltip()});
</script>
@stop
