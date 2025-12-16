@extends('layouts.dashboard')

@section('title', 'Order Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shopping-cart mr-2"></i>Order #{{ $order->order_number }}</h1>
            <p class="text-muted mb-0">{{ $order->order_date->format('F d, Y') }}</p>
        </div>
        <div>
            @if($order->status == 'pending')
            <a href="{{ route('poultry.orders.edit', $order) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            @endif
            <a href="{{ route('poultry.orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Order Status & Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Order Information</h3>
                    <div class="card-tools">
                        @if($order->status == 'pending')
                            <span class="badge badge-warning badge-lg">Pending</span>
                        @elseif($order->status == 'confirmed')
                            <span class="badge badge-info badge-lg">Confirmed</span>
                        @elseif($order->status == 'processing')
                            <span class="badge badge-primary badge-lg">Processing</span>
                        @elseif($order->status == 'delivered')
                            <span class="badge badge-success badge-lg">Delivered</span>
                        @else
                            <span class="badge badge-danger badge-lg">Cancelled</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Number:</strong><br>{{ $order->order_number }}</p>
                            <p><strong>Order Date:</strong><br>{{ $order->order_date->format('F d, Y') }}</p>
                            <p><strong>Customer:</strong><br>
                                <a href="{{ route('poultry.customers.show', $order->customer) }}">
                                    {{ $order->customer->name }}
                                </a>
                            </p>
                            <p><strong>Payment Method:</strong><br>
                                <span class="badge badge-info">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Delivery Date:</strong><br>
                                @if($order->delivery_date)
                                    {{ $order->delivery_date->format('F d, Y') }}
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </p>
                            @if($order->actual_delivery_date)
                            <p><strong>Actual Delivery:</strong><br>{{ $order->actual_delivery_date->format('F d, Y') }}</p>
                            @endif
                            <p><strong>Delivery Address:</strong><br>{{ $order->delivery_address ?? 'Not specified' }}</p>
                            @if($order->notes)
                            <p><strong>Notes:</strong><br>{{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Order Items</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->inventory->item_name }}</strong><br>
                                        <small class="text-muted">{{ $item->inventory->item_code }}</small>
                                    </td>
                                    <td>{{ number_format($item->quantity, 2) }} {{ $item->inventory->unit_of_measure }}</td>
                                    <td>KES {{ number_format($item->unit_price, 2) }}</td>
                                    <td><strong>KES {{ number_format($item->total_price, 2) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Subtotal:</th>
                                    <th>KES {{ number_format($order->subtotal, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right">Tax (16%):</th>
                                    <th>KES {{ number_format($order->tax_amount, 2) }}</th>
                                </tr>
                                <tr class="bg-light">
                                    <th colspan="3" class="text-right">Total:</th>
                                    <th>KES {{ number_format($order->total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-bolt mr-1"></i>Quick Actions</h3>
                </div>
                <div class="card-body">
                    @if($order->status == 'pending')
                        <form action="{{ route('poultry.orders.confirm', $order) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-check mr-2"></i>Confirm Order
                            </button>
                        </form>
                        <a href="{{ route('poultry.orders.edit', $order) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Order
                        </a>
                        <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#cancelModal">
                            <i class="fas fa-times mr-2"></i>Cancel Order
                        </button>
                    @elseif($order->status == 'confirmed' || $order->status == 'processing')
                        <button type="button" class="btn btn-success btn-block" data-toggle="modal" data-target="#deliverModal">
                            <i class="fas fa-truck mr-2"></i>Mark as Delivered
                        </button>
                    @endif

                    @if($order->invoice)
                        <a href="{{ route('poultry.invoices.show', $order->invoice) }}" class="btn btn-primary btn-block mt-2">
                            <i class="fas fa-file-invoice mr-2"></i>View Invoice
                        </a>
                    @elseif($order->status == 'confirmed' || $order->status == 'delivered')
                        <a href="{{ route('poultry.invoices.create', ['order_id' => $order->id]) }}" class="btn btn-info btn-block mt-2">
                            <i class="fas fa-plus mr-2"></i>Create Invoice
                        </a>
                    @endif
                </div>
            </div>

            <!-- Customer Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user mr-1"></i>Customer Details</h3>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong><br>{{ $order->customer->name }}</p>
                    <p><strong>Phone:</strong><br>{{ $order->customer->phone }}</p>
                    <p><strong>Email:</strong><br>{{ $order->customer->email ?? 'N/A' }}</p>
                    @if($order->customer->address)
                    <p><strong>Address:</strong><br>{{ $order->customer->address }}</p>
                    @endif
                    <a href="{{ route('poultry.customers.show', $order->customer) }}" class="btn btn-info btn-sm btn-block">
                        <i class="fas fa-eye mr-1"></i>View Customer
                    </a>
                </div>
            </div>

            <!-- Order Tracking -->
            @if($order->created_by)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i>Order History</h3>
                </div>
                <div class="card-body">
                    <p><strong>Created By:</strong><br>{{ $order->creator->name ?? 'System' }}</p>
                    <p><strong>Created At:</strong><br>{{ $order->created_at->format('M d, Y h:i A') }}</p>
                    @if($order->updated_at != $order->created_at)
                    <p><strong>Last Updated:</strong><br>{{ $order->updated_at->format('M d, Y h:i A') }}</p>
                    @endif
                    @if($order->cancelled_by)
                    <p><strong>Cancelled By:</strong><br>{{ $order->canceller->name }}</p>
                    <p><strong>Reason:</strong><br>{{ $order->cancellation_reason }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Cancel Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('poultry.orders.cancel', $order) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title">Cancel Order</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Cancellation Reason <span class="text-danger">*</span></label>
                            <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Cancel Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Deliver Modal -->
    <div class="modal fade" id="deliverModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('poultry.orders.deliver', $order) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success">
                        <h5 class="modal-title">Mark as Delivered</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Delivery Date <span class="text-danger">*</span></label>
                            <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Delivered By <span class="text-danger">*</span></label>
                            <input type="text" name="delivered_by" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Delivery Notes</label>
                            <textarea name="delivery_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Mark as Delivered</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
