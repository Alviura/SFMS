@extends('layouts.dashboard')

@section('title', 'Create Order')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shopping-cart mr-2"></i>Create New Order</h1>
            <p class="text-muted mb-0">Create a new customer order with products and delivery details</p>
        </div>
        <div>
            <a href="{{ route('poultry.orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Orders
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-shopping-cart"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Orders</span>
                    <span class="info-box-number">{{ \App\Models\PoultryOrder::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All time
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Delivered</span>
                    <span class="info-box-number">{{ \App\Models\PoultryOrder::where('order_status', 'delivered')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-truck"></i> Completed
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Orders</span>
                    <span class="info-box-number">{{ \App\Models\PoultryOrder::whereIn('order_status', ['pending', 'confirmed', 'processing'])->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Active
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryOrder::sum('total_amount') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Revenue
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Order Form -->
            <form action="{{ route('poultry.orders.store') }}" method="POST" id="orderForm">
                @csrf
                
                <!-- Basic Order Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-1"></i>
                            Basic Order Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id"><i class="fas fa-user mr-1"></i>Customer <span class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-control select2 @error('customer_id') is-invalid @enderror" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" 
                                                    data-phone="{{ $customer->phone }}"
                                                    data-email="{{ $customer->email }}"
                                                    data-address="{{ $customer->address }}"
                                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }} - {{ $customer->phone }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order_number"><i class="fas fa-hashtag mr-1"></i>Order Number <span class="text-danger">*</span></label>
                                    <input type="text" name="order_number" id="order_number" 
                                           class="form-control @error('order_number') is-invalid @enderror" 
                                           value="{{ old('order_number', 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" 
                                           required readonly>
                                    @error('order_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Auto-generated unique order number</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="order_date"><i class="fas fa-calendar-alt mr-1"></i>Order Date <span class="text-danger">*</span></label>
                                    <input type="date" name="order_date" id="order_date" 
                                           class="form-control @error('order_date') is-invalid @enderror" 
                                           value="{{ old('order_date', date('Y-m-d')) }}" 
                                           required>
                                    @error('order_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="delivery_date"><i class="fas fa-truck mr-1"></i>Delivery Date</label>
                                    <input type="date" name="delivery_date" id="delivery_date" 
                                           class="form-control @error('delivery_date') is-invalid @enderror" 
                                           value="{{ old('delivery_date') }}">
                                    @error('delivery_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Expected delivery date</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method"><i class="fas fa-credit-card mr-1"></i>Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="mpesa" {{ old('payment_method') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                                        <option value="credit" {{ old('payment_method') == 'credit' ? 'selected' : '' }}>Credit/On Account</option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="delivery_address"><i class="fas fa-map-marker-alt mr-1"></i>Delivery Address</label>
                                    <input type="text" name="delivery_address" id="delivery_address" 
                                           class="form-control @error('delivery_address') is-invalid @enderror" 
                                           value="{{ old('delivery_address') }}"
                                           placeholder="Delivery location">
                                    @error('delivery_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Order Notes</label>
                            <textarea name="notes" id="notes" rows="2" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      placeholder="Any special instructions or notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list-ul mr-1"></i>
                            Order Items
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#addItemModal">
                                <i class="fas fa-plus mr-1"></i>Add Item
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0" id="itemsTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="40%"><i class="fas fa-box mr-1"></i>Product</th>
                                        <th width="15%"><i class="fas fa-sort-numeric-up mr-1"></i>Quantity</th>
                                        <th width="15%"><i class="fas fa-dollar-sign mr-1"></i>Unit Price</th>
                                        <th width="20%"><i class="fas fa-calculator mr-1"></i>Subtotal</th>
                                        <th width="10%" class="text-center"><i class="fas fa-cog mr-1"></i>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <!-- Items will be added here dynamically -->
                                </tbody>
                                <tbody id="emptyState" style="display: none;">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                            <br>
                                            <strong>No items added yet</strong>
                                            <br>
                                            <small>Click "Add Item" or select a product from the list</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <table class="table table-sm mb-0">
                                    <tr>
                                        <th>Subtotal:</th>
                                        <td class="text-right" id="subtotal">KES 0.00</td>
                                    </tr>
                                    <tr>
                                        <th>Tax (16%):</th>
                                        <td class="text-right" id="tax">KES 0.00</td>
                                    </tr>
                                    <tr class="bg-light">
                                        <th class="h5">Total:</th>
                                        <td class="text-right h5 text-primary" id="total">KES 0.00</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>Create Order
                            </button>
                            <a href="{{ route('poultry.orders.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Available Products -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-box-open mr-1"></i>
                        Available Products
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2" style="max-height: 400px; overflow-y: auto;">
                    @forelse($inventory as $item)
                    <div class="product-item p-2 mb-2 border rounded" 
                         data-id="{{ $item->id }}" 
                         data-name="{{ $item->item_name }}" 
                         data-price="{{ $item->unit_cost }}" 
                         data-stock="{{ $item->quantity }}"
                         data-unit="{{ $item->unit_of_measure }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $item->item_name }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-warehouse mr-1"></i>Stock: {{ number_format($item->quantity) }} {{ $item->unit_of_measure }}
                                </small>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-success">KES {{ number_format($item->unit_cost, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        No products available in inventory
                    </div>
                    @endforelse
                </div>
            </div>
            <!-- /.card -->

            <!-- Customer Information -->
            <div class="card card-warning card-outline elevation-3" id="customer-info" style="display: none;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-1"></i>
                        Customer Information
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt><i class="fas fa-phone mr-1"></i>Phone:</dt>
                        <dd id="customer-phone" class="mb-2">-</dd>
                        
                        <dt><i class="fas fa-envelope mr-1"></i>Email:</dt>
                        <dd id="customer-email" class="mb-2">-</dd>
                        
                        <dt><i class="fas fa-map-marker-alt mr-1"></i>Address:</dt>
                        <dd id="customer-address" class="mb-0">-</dd>
                    </dl>
                </div>
            </div>
            <!-- /.card -->

            <!-- Order Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Order Management Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="order-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Verify Stock</div>
                                <small class="text-muted">Check product availability before confirming</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-user-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Customer Details</div>
                                <small class="text-muted">Confirm delivery address and contact info</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-coins text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Payment Terms</div>
                                <small class="text-muted">Clarify payment method and schedule</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-truck text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Delivery Schedule</div>
                                <small class="text-muted">Set realistic delivery timeframes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Add at least one product item</li>
                        <li>Verify customer contact details</li>
                        <li>Set appropriate delivery dates</li>
                        <li>Include special instructions if needed</li>
                        <li>Double-check quantities and prices</li>
                        <li>Process orders promptly</li>
                        <li>Keep customer informed of status</li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1" role="dialog" aria-labelledby="addItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="addItemModalLabel">
                        <i class="fas fa-plus mr-2"></i>Add Order Item
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="modal-product-search"><i class="fas fa-search mr-1"></i>Search Products</label>
                                <input type="text" id="modal-product-search" class="form-control" placeholder="Type to search products...">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="product-selection" style="max-height: 400px; overflow-y: auto;">
                                @forelse($inventory as $item)
                                <div class="product-selection-item card mb-2 border-left-success" data-id="{{ $item->id }}" data-name="{{ $item->item_name }}" data-price="{{ $item->unit_cost }}" data-stock="{{ $item->quantity }}" data-unit="{{ $item->unit_of_measure }}">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $item->item_name }}</h6>
                                                <div class="d-flex align-items-center">
                                                    <small class="text-muted mr-3">
                                                        <i class="fas fa-warehouse mr-1"></i>Stock: {{ number_format($item->quantity) }} {{ $item->unit_of_measure }}
                                                    </small>
                                                    <span class="badge badge-success">KES {{ number_format($item->unit_cost, 2) }}</span>
                                                </div>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-success select-product-btn" data-product-id="{{ $item->id }}">
                                                    <i class="fas fa-plus mr-1"></i>Select
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="alert alert-warning text-center">
                                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                    <h5>No Products Available</h5>
                                    <p>There are no products in inventory at the moment.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Selected Product Details -->
                    <div class="row mt-3" id="selectedProductDetails" style="display: none;">
                        <div class="col-md-12">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="fas fa-check-circle mr-1"></i>Selected Product</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="selected-product-name">Product</label>
                                                <input type="text" id="selected-product-name" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="selected-quantity">Quantity</label>
                                                <input type="number" id="selected-quantity" class="form-control" min="0.01" step="0.01" placeholder="Enter quantity">
                                                <small class="form-text text-muted">Available: <span id="available-stock">0</span></small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="selected-price">Unit Price</label>
                                                <input type="number" id="selected-price" class="form-control" readonly step="0.01">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" id="addToOrderBtn" disabled>
                        <i class="fas fa-cart-plus mr-1"></i>Add to Order
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.order-guidelines {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.product-item {
    cursor: pointer;
    transition: all 0.2s;
}

.product-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.select2-container {
    width: 100% !important;
}

#itemsTable tbody tr:hover {
    background-color: #f8f9fa;
}

.table-hover tbody tr {
    transition: background-color 0.2s;
}

h5 {
    color: #495057;
    font-weight: 600;
}
</style>
@stop

@section('js')
<script>
let itemIndex = 0;
const inventory = @json($inventory);

$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });

    // Add first item by default
    addItem();

    // Ensure at least one item is always present
    if ($('#itemsBody tr').length === 0) {
        addItem();
    }

    // Add item button
    $('#addItem').click(function() {
        addItem();
    });

    // Product item click - adds to order
    $('.product-item').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');
        const stock = $(this).data('stock');
        
        // Find last empty row and fill it
        let filled = false;
        $('#itemsBody tr').each(function() {
            if (!$(this).find('.item-select').val() && !filled) {
                $(this).find('.item-select').val(id).trigger('change');
                filled = true;
            }
        });
        
        // If all rows filled, add new one
        if (!filled) {
            addItem();
            $('#itemsBody tr:last .item-select').val(id).trigger('change');
        }
    });

    // Customer selection change
    $('#customer_id').on('change', function() {
        const $selected = $(this).find(':selected');
        const phone = $selected.data('phone') || '-';
        const email = $selected.data('email') || '-';
        const address = $selected.data('address') || '-';
        
        if ($(this).val()) {
            $('#customer-phone').text(phone);
            $('#customer-email').text(email);
            $('#customer-address').text(address);
            $('#customer-info').slideDown();
            
            // Auto-fill delivery address if available
            if (address && address !== '-' && !$('#delivery_address').val()) {
                $('#delivery_address').val(address);
            }
        } else {
            $('#customer-info').slideUp();
        }
    });

    // Form validation before submit
    $('#orderForm').on('submit', function(e) {
        const itemCount = $('#itemsBody tr').length;
        
        if (itemCount === 0) {
            e.preventDefault();
            alert('Please add at least one item to the order.');
            return false;
        }
        
        // Check if all rows have products selected
        let allValid = true;
        $('#itemsBody tr').each(function() {
            if (!$(this).find('.item-select').val()) {
                allValid = false;
            }
        });
        
        if (!allValid) {
            e.preventDefault();
            alert('Please select a product for all order items or remove empty rows.');
            return false;
        }
        
        return true;
    });

    // Trigger customer info on page load if customer is selected
    if ($('#customer_id').val()) {
        $('#customer_id').trigger('change');
    }

    // Modal functionality for adding items
    $('#addItemModal').on('show.bs.modal', function() {
        // Reset modal state
        $('#selectedProductDetails').hide();
        $('#addToOrderBtn').prop('disabled', true);
        $('#modal-product-search').val('');
        $('.product-selection-item').show();
    });

    // Product search in modal
    $('#modal-product-search').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.product-selection-item').each(function() {
            const productName = $(this).data('name').toLowerCase();
            if (productName.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Select product button click
    $('.select-product-btn').on('click', function() {
        const $item = $(this).closest('.product-selection-item');
        const productId = $item.data('id');
        const productName = $item.data('name');
        const price = $item.data('price');
        const stock = $item.data('stock');

        // Fill selected product details
        $('#selected-product-name').val(productName);
        $('#selected-price').val(price.toFixed(2));
        $('#available-stock').text(stock);
        $('#selected-quantity').attr('max', stock).val(1);

        // Show selected product details
        $('#selectedProductDetails').slideDown();
        $('#addToOrderBtn').prop('disabled', false);

        // Scroll to selected product details
        $('#selectedProductDetails')[0].scrollIntoView({ behavior: 'smooth' });
    });

    // Add to order button
    $('#addToOrderBtn').on('click', function() {
        const productName = $('#selected-product-name').val();
        const quantity = parseFloat($('#selected-quantity').val());
        const price = parseFloat($('#selected-price').val());

        if (!productName || !quantity || quantity <= 0) {
            alert('Please enter a valid quantity.');
            return;
        }

        // Find the product in inventory to get ID
        const selectedItem = inventory.find(item => item.item_name === productName);
        if (!selectedItem) {
            alert('Product not found in inventory.');
            return;
        }

        // Add item to order table
        addItemToOrder(selectedItem.id, quantity, price);

        // Close modal
        $('#addItemModal').modal('hide');

        // Reset modal
        $('#selectedProductDetails').hide();
        $('#addToOrderBtn').prop('disabled', true);
    });

    // Handle quantity input validation
    $('#selected-quantity').on('input', function() {
        const quantity = parseFloat($(this).val());
        const maxStock = parseFloat($('#available-stock').text());

        if (quantity > maxStock) {
            alert('Quantity cannot exceed available stock (' + maxStock + ')');
            $(this).val(maxStock);
        }
    });
});

function addItem() {
    const row = `
        <tr data-index="${itemIndex}">
            <td>
                <select name="items[${itemIndex}][inventory_id]" class="form-control form-control-sm item-select" required>
                    <option value="">Select Product</option>
                    ${inventory.map(item => `<option value="${item.id}" data-price="${item.unit_cost}" data-stock="${item.quantity}">
                        ${item.item_name} (Stock: ${item.quantity})
                    </option>`).join('')}
                </select>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm item-quantity" step="0.01" min="0.01" required>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][unit_price]" class="form-control form-control-sm item-price" step="0.01" min="0" required readonly>
            </td>
            <td class="item-total font-weight-bold">KES 0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-item">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        </tr>
    `;
    
    $('#itemsBody').append(row);
    itemIndex++;
    attachItemEvents();
}

function attachItemEvents() {
    // Product selection
    $('.item-select').off('change').on('change', function() {
        const $option = $(this).find(':selected');
        const price = $option.data('price');
        const stock = $option.data('stock');
        const $row = $(this).closest('tr');
        
        $row.find('.item-price').val(price);
        
        // Set max quantity to stock
        const $qtyInput = $row.find('.item-quantity');
        $qtyInput.attr('max', stock);
        
        // Auto-set quantity to 1 if empty
        if (!$qtyInput.val()) {
            $qtyInput.val(1);
        }
        
        calculateRowTotal($row);
    });

    // Quantity change
    $('.item-quantity').off('input').on('input', function() {
        const $row = $(this).closest('tr');
        const maxStock = parseFloat($row.find('.item-select option:selected').data('stock')) || 0;
        const qty = parseFloat($(this).val()) || 0;
        
        if (qty > maxStock) {
            alert('Quantity exceeds available stock (' + maxStock + ')');
            $(this).val(maxStock);
        }
        
        calculateRowTotal($row);
    });

    // Remove item
    $('.remove-item').off('click').on('click', function() {
        if ($('#itemsBody tr').length > 1) {
            $(this).closest('tr').remove();
            calculateTotal();
        } else {
            alert('Order must have at least one item');
        }
    });
}

function calculateRowTotal($row) {
    const quantity = parseFloat($row.find('.item-quantity').val()) || 0;
    const price = parseFloat($row.find('.item-price').val()) || 0;
    const total = quantity * price;
    
    $row.find('.item-total').text('KES ' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    calculateTotal();
}

function addItemToOrder(inventoryId, quantity, price) {
    // Find the last empty row and fill it
    let filled = false;
    $('#itemsBody tr').each(function() {
        if (!$(this).find('.item-select').val() && !filled) {
            $(this).find('.item-select').val(inventoryId).trigger('change');
            $(this).find('.item-quantity').val(quantity);
            filled = true;
        }
    });

    // If all rows are filled, add a new row
    if (!filled) {
        addItem();
        $('#itemsBody tr:last .item-select').val(inventoryId).trigger('change');
        $('#itemsBody tr:last .item-quantity').val(quantity);
    }

    // Hide empty state if visible
    $('#emptyState').hide();

    // Show success message
    // You can add a toast notification here if desired
}

function calculateTotal() {
    let subtotal = 0;

    $('#itemsBody tr').each(function() {
        const quantity = parseFloat($(this).find('.item-quantity').val()) || 0;
        const price = parseFloat($(this).find('.item-price').val()) || 0;
        subtotal += quantity * price;
    });

    const tax = subtotal * 0.16;
    const total = subtotal + tax;

    $('#subtotal').text('KES ' + subtotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#tax').text('KES ' + tax.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#total').text('KES ' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
}
</script>
@stop
