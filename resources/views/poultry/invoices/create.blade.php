@extends('layouts.dashboard')

@section('title', 'Create Invoice')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-invoice mr-2"></i>Create New Invoice</h1>
            <p class="text-muted mb-0">Generate invoice from delivered order with payment terms</p>
        </div>
        <div>
            <a href="{{ route('poultry.invoices.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Invoices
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
                    <i class="fas fa-file-invoice"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Invoices</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInvoice::count() }}</span>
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
                    <span class="info-box-text">Paid Invoices</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInvoice::where('payment_status', 'paid')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-dollar-sign"></i> Collected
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
                    <span class="info-box-text">Unpaid Invoices</span>
                    <span class="info-box-number">{{ \App\Models\PoultryInvoice::whereIn('payment_status', ['unpaid', 'partial'])->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Pending
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Outstanding</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryInvoice::whereIn('payment_status', ['unpaid', 'partial'])->sum('balance_due') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> To collect
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            @if($orders->isEmpty())
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            <h5><i class="fas fa-info-circle mr-2"></i>No Orders Available</h5>
                            <p class="mb-0">There are no delivered orders without invoices. Orders must be marked as "delivered" before invoices can be generated.</p>
                            <hr>
                            <a href="{{ route('poultry.orders.index') }}" class="btn btn-info">
                                <i class="fas fa-shopping-cart mr-2"></i>View All Orders
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Invoice Form -->
                <form action="{{ route('poultry.invoices.store') }}" method="POST" id="invoiceForm">
                    @csrf

                    <!-- Order Selection -->
                    <div class="card card-primary card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-shopping-cart mr-1"></i>
                                Select Order
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="order_id"><i class="fas fa-list-alt mr-1"></i>Order <span class="text-danger">*</span></label>
                                <select name="order_id" id="order_id" 
                                        class="form-control select2 @error('order_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Delivered Order to Invoice</option>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->id }}" 
                                                data-customer="{{ $order->customer->name }}"
                                                data-customer-id="{{ $order->customer->id }}"
                                                data-customer-phone="{{ $order->customer->phone }}"
                                                data-customer-email="{{ $order->customer->email }}"
                                                data-order-number="{{ $order->order_number }}"
                                                data-order-date="{{ $order->order_date->format('M d, Y') }}"
                                                data-delivery-date="{{ $order->delivery_date ? $order->delivery_date->format('M d, Y') : 'N/A' }}"
                                                data-delivery-address="{{ $order->delivery_address }}"
                                                data-subtotal="{{ $order->subtotal }}"
                                                data-tax="{{ $order->tax_amount }}"
                                                data-total="{{ $order->total_amount }}"
                                                data-items-count="{{ $order->items->count() }}"
                                                {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                            {{ $order->order_number }} - {{ $order->customer->name }} 
                                            ({{ $order->order_date->format('M d, Y') }}) - 
                                            KES {{ number_format($order->total_amount, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('order_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Select a delivered order that needs an invoice</small>
                            </div>

                            <!-- Order Preview -->
                            <div id="orderPreview" class="card bg-light" style="display: none;">
                                <div class="card-body">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-receipt mr-2"></i>Order Details</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <dl class="mb-0">
                                                <dt><i class="fas fa-user mr-1"></i>Customer:</dt>
                                                <dd id="preview_customer" class="font-weight-bold mb-2"></dd>
                                                
                                                <dt><i class="fas fa-phone mr-1"></i>Phone:</dt>
                                                <dd id="preview_customer_phone" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-hashtag mr-1"></i>Order Number:</dt>
                                                <dd id="preview_order_number" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-calendar mr-1"></i>Order Date:</dt>
                                                <dd id="preview_order_date" class="mb-2"></dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6">
                                            <dl class="mb-0">
                                                <dt><i class="fas fa-truck mr-1"></i>Delivery Date:</dt>
                                                <dd id="preview_delivery_date" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-box mr-1"></i>Items:</dt>
                                                <dd id="preview_items_count" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-calculator mr-1"></i>Subtotal:</dt>
                                                <dd id="preview_subtotal" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-percent mr-1"></i>Tax:</dt>
                                                <dd id="preview_tax" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-dollar-sign mr-1"></i><strong>Total Amount:</strong></dt>
                                                <dd id="preview_total" class="font-weight-bold text-primary h5 mb-0"></dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Details -->
                    <div class="card card-success card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-invoice-dollar mr-1"></i>
                                Invoice Details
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
                                        <label for="invoice_number"><i class="fas fa-hashtag mr-1"></i>Invoice Number <span class="text-danger">*</span></label>
                                        <input type="text" name="invoice_number" id="invoice_number" 
                                               class="form-control @error('invoice_number') is-invalid @enderror" 
                                               value="{{ old('invoice_number', 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" 
                                               placeholder="e.g., INV-20251208-001" required readonly>
                                        @error('invoice_number')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Auto-generated unique invoice number</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_date"><i class="fas fa-calendar-alt mr-1"></i>Invoice Date <span class="text-danger">*</span></label>
                                        <input type="date" name="invoice_date" id="invoice_date" 
                                               class="form-control @error('invoice_date') is-invalid @enderror" 
                                               value="{{ old('invoice_date', date('Y-m-d')) }}" 
                                               required>
                                        @error('invoice_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="payment_terms"><i class="fas fa-handshake mr-1"></i>Payment Terms <span class="text-danger">*</span></label>
                                        <select name="payment_terms" id="payment_terms" 
                                                class="form-control @error('payment_terms') is-invalid @enderror"
                                                required>
                                            <option value="cash" {{ old('payment_terms') == 'cash' ? 'selected' : '' }}>Cash - Due on Receipt</option>
                                            <option value="credit_7" {{ old('payment_terms') == 'credit_7' ? 'selected' : '' }}>Net 7 Days</option>
                                            <option value="credit_14" {{ old('payment_terms') == 'credit_14' ? 'selected' : '' }}>Net 14 Days</option>
                                            <option value="credit_30" {{ old('payment_terms', 'credit_30') == 'credit_30' ? 'selected' : '' }}>Net 30 Days</option>
                                            <option value="credit_60" {{ old('payment_terms') == 'credit_60' ? 'selected' : '' }}>Net 60 Days</option>
                                            <option value="credit_90" {{ old('payment_terms') == 'credit_90' ? 'selected' : '' }}>Net 90 Days</option>
                                        </select>
                                        @error('payment_terms')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Payment deadline terms</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="due_date"><i class="fas fa-calendar-check mr-1"></i>Due Date <span class="text-danger">*</span></label>
                                        <input type="date" name="due_date" id="due_date" 
                                               class="form-control @error('due_date') is-invalid @enderror" 
                                               value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}" 
                                               required>
                                        @error('due_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Payment deadline date</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes / Payment Instructions</label>
                                <textarea name="notes" id="notes" rows="3" 
                                          class="form-control @error('notes') is-invalid @enderror" 
                                          placeholder="Payment instructions, terms and conditions, or any special notes...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Additional information or payment instructions for the customer</small>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="card elevation-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save mr-2"></i>Create Invoice
                                </button>
                                <a href="{{ route('poultry.invoices.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Available Orders -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck mr-1"></i>
                        Delivered Orders
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2" style="max-height: 400px; overflow-y: auto;">
                    @forelse($orders as $order)
                    <div class="order-item p-2 mb-2 border rounded" 
                         data-order-id="{{ $order->id }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $order->order_number }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-user mr-1"></i>{{ $order->customer->name }}
                                </small><br>
                                <small class="text-muted">
                                    <i class="fas fa-calendar mr-1"></i>{{ $order->order_date->format('M d, Y') }}
                                </small>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-success">Delivered</span><br>
                                <strong class="text-primary">KES {{ number_format($order->total_amount, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        No delivered orders available
                    </div>
                    @endforelse
                </div>
            </div>
            <!-- /.card -->

            <!-- Invoice Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Invoice Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="invoice-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Verify Order</div>
                                <small class="text-muted">Confirm order was delivered successfully</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-dollar-sign text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Set Payment Terms</div>
                                <small class="text-muted">Choose appropriate payment deadline</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-file-invoice text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Clear Instructions</div>
                                <small class="text-muted">Include payment details and methods</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timely Issuance</div>
                                <small class="text-muted">Generate invoices promptly after delivery</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payment Terms Info -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Payment Terms Guide
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt><i class="fas fa-money-bill mr-1"></i>Cash</dt>
                        <dd class="mb-2">Payment due immediately upon receipt</dd>
                        
                        <dt><i class="fas fa-calendar-week mr-1"></i>Net 7/14 Days</dt>
                        <dd class="mb-2">Short-term credit for regular customers</dd>
                        
                        <dt><i class="fas fa-calendar-alt mr-1"></i>Net 30 Days</dt>
                        <dd class="mb-2">Standard business credit terms</dd>
                        
                        <dt><i class="fas fa-calendar mr-1"></i>Net 60/90 Days</dt>
                        <dd class="mb-0">Extended credit for large/trusted customers</dd>
                    </dl>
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
                        <li>Issue invoices immediately after delivery</li>
                        <li>Include clear payment instructions</li>
                        <li>Set realistic payment deadlines</li>
                        <li>Specify accepted payment methods</li>
                        <li>Include contact information</li>
                        <li>Follow up on overdue invoices</li>
                        <li>Maintain accurate records</li>
                        <li>Provide receipts upon payment</li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.invoice-guidelines {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.order-item {
    cursor: pointer;
    transition: all 0.2s;
}

.order-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.order-item.selected {
    background-color: #e3f2fd;
    border-color: #2196F3 !important;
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

h5 {
    color: #495057;
    font-weight: 600;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Order selection change
    $('#order_id').on('change', function() {
        loadOrderDetails();
    });

    // Payment terms change
    $('#payment_terms, #invoice_date').on('change', function() {
        calculateDueDate();
    });

    // Order item click
    $('.order-item').on('click', function() {
        const orderId = $(this).data('order-id');
        $('#order_id').val(orderId).trigger('change');
        
        // Visual feedback
        $('.order-item').removeClass('selected');
        $(this).addClass('selected');
    });

    // Form validation
    $('#invoiceForm').on('submit', function(e) {
        const invoiceDate = new Date($('#invoice_date').val());
        const dueDate = new Date($('#due_date').val());
        
        if (dueDate < invoiceDate) {
            e.preventDefault();
            alert('Due date cannot be before invoice date.');
            return false;
        }
    });

    // Load order details if pre-selected
    if ($('#order_id').val()) {
        loadOrderDetails();
    }

    // Calculate due date on load
    calculateDueDate();
});

function loadOrderDetails() {
    const $selected = $('#order_id option:selected');
    
    if (!$selected.val()) {
        $('#orderPreview').slideUp();
        return;
    }
    
    // Populate preview
    $('#preview_customer').text($selected.data('customer'));
    $('#preview_customer_phone').text($selected.data('customer-phone'));
    $('#preview_order_number').text($selected.data('order-number'));
    $('#preview_order_date').text($selected.data('order-date'));
    $('#preview_delivery_date').text($selected.data('delivery-date'));
    $('#preview_items_count').text($selected.data('items-count') + ' items');
    
    const subtotal = parseFloat($selected.data('subtotal')) || 0;
    const tax = parseFloat($selected.data('tax')) || 0;
    const total = parseFloat($selected.data('total')) || 0;
    
    $('#preview_subtotal').text('KES ' + subtotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#preview_tax').text('KES ' + tax.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#preview_total').text('KES ' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    
    $('#orderPreview').slideDown();
}

function calculateDueDate() {
    const invoiceDate = $('#invoice_date').val();
    const paymentTerms = $('#payment_terms').val();
    
    if (!invoiceDate) return;
    
    const date = new Date(invoiceDate);
    let daysToAdd = 0;
    
    switch(paymentTerms) {
        case 'cash':
            daysToAdd = 0;
            break;
        case 'credit_7':
            daysToAdd = 7;
            break;
        case 'credit_14':
            daysToAdd = 14;
            break;
        case 'credit_30':
            daysToAdd = 30;
            break;
        case 'credit_60':
            daysToAdd = 60;
            break;
        case 'credit_90':
            daysToAdd = 90;
            break;
        default:
            daysToAdd = 30;
    }
    
    date.setDate(date.getDate() + daysToAdd);
    $('#due_date').val(date.toISOString().split('T')[0]);
}
</script>
@stop
