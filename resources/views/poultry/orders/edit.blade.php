@extends('layouts.dashboard')

@section('title', 'Edit Order')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Order</h1>
            <p class="text-muted mb-0">Modify order details</p>
        </div>
        <div>
            <a href="{{ route('poultry.orders.show', $order) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    @if($order->status !== 'pending')
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Warning:</strong> This order is {{ $order->status }}. Changes may affect existing invoices or deliveries.
        </div>
    @endif

    <form action="{{ route('poultry.orders.update', $order) }}" method="POST" id="orderForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Order Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer <span class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-control @error('customer_id') is-invalid @enderror" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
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
                                    <label for="order_number">Order Number <span class="text-danger">*</span></label>
                                    <input type="text" name="order_number" id="order_number" class="form-control @error('order_number') is-invalid @enderror" 
                                           value="{{ old('order_number', $order->order_number) }}" required>
                                    @error('order_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order_date">Order Date <span class="text-danger">*</span></label>
                                    <input type="date" name="order_date" id="order_date" class="form-control @error('order_date') is-invalid @enderror" 
                                           value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}" required>
                                    @error('order_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="delivery_date">Delivery Date</label>
                                    <input type="date" name="delivery_date" id="delivery_date" class="form-control @error('delivery_date') is-invalid @enderror" 
                                           value="{{ old('delivery_date', $order->delivery_date?->format('Y-m-d')) }}">
                                    @error('delivery_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                        <option value="cash" {{ old('payment_method', $order->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="mpesa" {{ old('payment_method', $order->payment_method) == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                                        <option value="bank_transfer" {{ old('payment_method', $order->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="check" {{ old('payment_method', $order->payment_method) == 'check' ? 'selected' : '' }}>Check</option>
                                        <option value="credit" {{ old('payment_method', $order->payment_method) == 'credit' ? 'selected' : '' }}>Credit</option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ old('status', $order->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="delivery_address">Delivery Address</label>
                            <textarea name="delivery_address" id="delivery_address" rows="2" class="form-control @error('delivery_address') is-invalid @enderror">{{ old('delivery_address', $order->delivery_address) }}</textarea>
                            @error('delivery_address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $order->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list mr-1"></i>Order Items</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-sm btn-success" id="addItem">
                                <i class="fas fa-plus mr-1"></i>Add Item
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="itemsTable">
                                <thead>
                                    <tr>
                                        <th width="40%">Product</th>
                                        <th width="20%">Quantity</th>
                                        <th width="20%">Unit Price</th>
                                        <th width="15%">Total</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    @foreach($order->items as $index => $item)
                                    <tr data-index="{{ $index }}">
                                        <td>
                                            <select name="items[{{ $index }}][inventory_id]" class="form-control item-select" required>
                                                <option value="">Select Product</option>
                                                @foreach($inventory as $inv)
                                                    <option value="{{ $inv->id }}" data-price="{{ $inv->unit_cost }}" data-stock="{{ $inv->quantity }}"
                                                        {{ $item->inventory_id == $inv->id ? 'selected' : '' }}>
                                                        {{ $inv->item_name }} (Stock: {{ $inv->quantity }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-quantity" 
                                                   value="{{ $item->quantity }}" step="0.01" min="0" required>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][unit_price]" class="form-control item-price" 
                                                   value="{{ $item->unit_price }}" step="0.01" min="0" required>
                                        </td>
                                        <td class="item-total">KES {{ number_format($item->total_price, 2) }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger remove-item"><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Subtotal:</th>
                                        <th id="subtotal">KES {{ number_format($order->subtotal, 2) }}</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-right">Tax (16%):</th>
                                        <th id="tax">KES {{ number_format($order->tax, 2) }}</th>
                                        <th></th>
                                    </tr>
                                    <tr class="bg-light">
                                        <th colspan="3" class="text-right">Total:</th>
                                        <th id="total">KES {{ number_format($order->total_amount, 2) }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Order
                        </button>
                        <a href="{{ route('poultry.orders.show', $order) }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-box mr-1"></i>Available Products</h3>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        @foreach($inventory as $inv)
                        <div class="product-item p-2 mb-2 border rounded" data-id="{{ $inv->id }}" data-name="{{ $inv->item_name }}" data-price="{{ $inv->unit_cost }}" data-stock="{{ $inv->quantity }}">
                            <strong>{{ $inv->item_name }}</strong><br>
                            <small class="text-muted">Stock: {{ number_format($inv->quantity) }} {{ $inv->unit_of_measure }}</small><br>
                            <small class="text-success">KES {{ number_format($inv->unit_cost, 2) }}</small>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
let itemIndex = {{ $order->items->count() }};
const inventory = @json($inventory);

$(document).ready(function() {
    // Add item button
    $('#addItem').click(function() {
        addItem();
    });

    // Product item click
    $('.product-item').click(function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');
        
        // Find last empty row and fill it
        const $lastRow = $('#itemsBody tr:last');
        $lastRow.find('select').val(id).trigger('change');
    });

    attachItemEvents();
    calculateTotal();
});

function addItem() {
    const row = `
        <tr data-index="${itemIndex}">
            <td>
                <select name="items[${itemIndex}][inventory_id]" class="form-control item-select" required>
                    <option value="">Select Product</option>
                    ${inventory.map(item => `<option value="${item.id}" data-price="${item.unit_cost}" data-stock="${item.quantity}">
                        ${item.item_name} (Stock: ${item.quantity})
                    </option>`).join('')}
                </select>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control item-quantity" step="0.01" min="0" required>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][unit_price]" class="form-control item-price" step="0.01" min="0" required>
            </td>
            <td class="item-total">KES 0.00</td>
            <td>
                <button type="button" class="btn btn-sm btn-danger remove-item"><i class="fas fa-times"></i></button>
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
        const $row = $(this).closest('tr');
        
        $row.find('.item-price').val(price);
        calculateRowTotal($row);
    });

    // Quantity change
    $('.item-quantity, .item-price').off('input').on('input', function() {
        calculateRowTotal($(this).closest('tr'));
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

<style>
.product-item {
    cursor: pointer;
    transition: all 0.2s;
}
.product-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
}
</style>
@stop
