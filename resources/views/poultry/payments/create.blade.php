@extends('layouts.dashboard')

@section('title', 'Record Payment')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Record New Payment</h1>
            <p class="text-muted mb-0">Record a payment received against an outstanding invoice</p>
        </div>
        <div>
            <a href="{{ route('poultry.payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Payments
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
                    <i class="fas fa-receipt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Payments</span>
                    <span class="info-box-number">{{ \App\Models\PoultryPayment::count() }}</span>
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
                    <span class="info-box-text">Confirmed</span>
                    <span class="info-box-number">{{ \App\Models\PoultryPayment::where('payment_status', 'cleared')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-thumbs-up"></i> Verified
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
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ \App\Models\PoultryPayment::where('payment_status', 'pending')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> To verify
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
                    <span class="info-box-text">Total Received</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryPayment::where('payment_status', 'cleared')->sum('payment_amount') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Collected
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            @if($invoices->isEmpty())
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            <h5><i class="fas fa-info-circle mr-2"></i>No Unpaid Invoices</h5>
                            <p class="mb-0">There are no unpaid or partially paid invoices requiring payment. All invoices have been fully paid.</p>
                            <hr>
                            <a href="{{ route('poultry.invoices.index') }}" class="btn btn-info">
                                <i class="fas fa-file-invoice mr-2"></i>View All Invoices
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <!-- Payment Form -->
                <form action="{{ route('poultry.payments.store') }}" method="POST" id="paymentForm">
                    @csrf

                    <!-- Invoice Selection -->
                    <div class="card card-primary card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-invoice mr-1"></i>
                                Select Invoice
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="invoice_id"><i class="fas fa-receipt mr-1"></i>Invoice <span class="text-danger">*</span></label>
                                <select name="invoice_id" id="invoice_id" 
                                        class="form-control select2 @error('invoice_id') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Invoice to Apply Payment</option>
                                    @foreach($invoices as $invoice)
                                        <option value="{{ $invoice->id }}" 
                                                data-invoice-number="{{ $invoice->invoice_number }}"
                                                data-customer="{{ $invoice->order->customer->name }}"
                                                data-customer-phone="{{ $invoice->order->customer->phone }}"
                                                data-customer-email="{{ $invoice->order->customer->email }}"
                                                data-invoice-date="{{ $invoice->invoice_date->format('M d, Y') }}"
                                                data-due-date="{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}"
                                                data-is-overdue="{{ $invoice->due_date && $invoice->due_date->isPast() ? '1' : '0' }}"
                                                data-total="{{ $invoice->total_amount }}"
                                                data-paid="{{ $invoice->paid_amount }}"
                                                data-balance="{{ $invoice->balance }}"
                                                data-payment-status="{{ $invoice->payment_status }}"
                                                {{ old('invoice_id', request('invoice')) == $invoice->id ? 'selected' : '' }}>
                                            {{ $invoice->invoice_number }} - {{ $invoice->order->customer->name }} 
                                            (Balance: KES {{ number_format($invoice->balance, 2) }})
                                            @if($invoice->due_date && $invoice->due_date->isPast())
                                                - OVERDUE
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('invoice_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Select the invoice to apply this payment to</small>
                            </div>

                            <!-- Invoice Preview -->
                            <div id="invoicePreview" class="card bg-light" style="display: none;">
                                <div class="card-body">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-file-invoice-dollar mr-2"></i>Invoice Details</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <dl class="mb-0">
                                                <dt><i class="fas fa-hashtag mr-1"></i>Invoice Number:</dt>
                                                <dd id="preview_invoice_number" class="font-weight-bold mb-2"></dd>
                                                
                                                <dt><i class="fas fa-user mr-1"></i>Customer:</dt>
                                                <dd id="preview_customer" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-phone mr-1"></i>Phone:</dt>
                                                <dd id="preview_customer_phone" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-calendar mr-1"></i>Invoice Date:</dt>
                                                <dd id="preview_invoice_date" class="mb-2"></dd>
                                                
                                                <dt><i class="fas fa-calendar-check mr-1"></i>Due Date:</dt>
                                                <dd id="preview_due_date" class="mb-0"></dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6">
                                            <dl class="mb-0">
                                                <dt><i class="fas fa-file-invoice mr-1"></i>Invoice Total:</dt>
                                                <dd id="preview_total" class="text-info font-weight-bold mb-2"></dd>
                                                
                                                <dt><i class="fas fa-check-circle mr-1"></i>Amount Paid:</dt>
                                                <dd id="preview_paid" class="text-success mb-2"></dd>
                                                
                                                <dt><i class="fas fa-money-bill-wave mr-1"></i><strong>Balance Due:</strong></dt>
                                                <dd id="preview_balance" class="text-danger font-weight-bold h5 mb-2"></dd>
                                                
                                                <dt><i class="fas fa-flag mr-1"></i>Status:</dt>
                                                <dd id="preview_status" class="mb-0"></dd>
                                            </dl>
                                            
                                            <div class="alert alert-danger mt-3" id="overdue-alert" style="display: none;">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                <strong>Overdue!</strong> This invoice is past its due date.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="card card-success card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-money-check-alt mr-1"></i>
                                Payment Details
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
                                        <label for="payment_date"><i class="fas fa-calendar-alt mr-1"></i>Payment Date <span class="text-danger">*</span></label>
                                        <input type="date" name="payment_date" id="payment_date" 
                                               class="form-control @error('payment_date') is-invalid @enderror" 
                                               value="{{ old('payment_date', date('Y-m-d')) }}" 
                                               required>
                                        @error('payment_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Date payment was received</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="amount"><i class="fas fa-dollar-sign mr-1"></i>Amount Received <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">KES</span>
                                            </div>
                                            <input type="number" name="amount" id="amount" 
                                                   class="form-control @error('amount') is-invalid @enderror" 
                                                   value="{{ old('amount') }}" 
                                                   step="0.01" 
                                                   min="0.01" 
                                                   required>
                                            @error('amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">Amount of payment received</small>
                                        <small class="form-text text-muted" id="balance-info"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="payment_method"><i class="fas fa-credit-card mr-1"></i>Payment Method <span class="text-danger">*</span></label>
                                        <select name="payment_method" id="payment_method" 
                                                class="form-control @error('payment_method') is-invalid @enderror" 
                                                required>
                                            <option value="">Select Payment Method</option>
                                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                                Cash
                                            </option>
                                            <option value="mpesa" {{ old('payment_method') == 'mpesa' ? 'selected' : '' }}>
                                                M-Pesa
                                            </option>
                                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                                Bank Transfer
                                            </option>
                                            <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>
                                                Check/Cheque
                                            </option>
                                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                                                Credit/Debit Card
                                            </option>
                                        </select>
                                        @error('payment_method')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="transaction_reference"><i class="fas fa-barcode mr-1"></i>Transaction Reference</label>
                                        <input type="text" name="transaction_reference" id="transaction_reference" 
                                               class="form-control @error('transaction_reference') is-invalid @enderror" 
                                               value="{{ old('transaction_reference') }}" 
                                               placeholder="e.g., M-Pesa code, Check number">
                                        @error('transaction_reference')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Transaction ID, M-Pesa code, or check number</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status"><i class="fas fa-flag mr-1"></i>Payment Status <span class="text-danger">*</span></label>
                                        <select name="status" id="status" 
                                                class="form-control @error('status') is-invalid @enderror" 
                                                required>
                                            <option value="confirmed" {{ old('status', 'confirmed') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending Verification</option>
                                        </select>
                                        @error('status')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Mark as "Confirmed" if payment is verified</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="received_by"><i class="fas fa-user-check mr-1"></i>Received By</label>
                                        <input type="text" name="received_by" id="received_by" 
                                               class="form-control @error('received_by') is-invalid @enderror" 
                                               value="{{ old('received_by', Auth::user()->name) }}" 
                                               placeholder="Name of person receiving payment">
                                        @error('received_by')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                        <small class="form-text text-muted">Staff member who received the payment</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                <textarea name="notes" id="notes" rows="3" 
                                          class="form-control @error('notes') is-invalid @enderror" 
                                          placeholder="Any additional notes about this payment...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Additional information or remarks about the payment</small>
                            </div>

                            <!-- Warnings -->
                            <div class="alert alert-warning mt-3" id="overpayment-warning" style="display: none;">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Warning:</strong> Payment amount exceeds the outstanding invoice balance! This will create a credit balance.
                            </div>

                            <div class="alert alert-info mt-3" id="partial-payment-info" style="display: none;">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Partial Payment:</strong> This payment will not fully settle the invoice. Remaining balance will be <span id="remaining-balance" class="font-weight-bold"></span>.
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="card elevation-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check mr-2"></i>Record Payment
                                </button>
                                <a href="{{ route('poultry.payments.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Unpaid Invoices List -->
            @if($invoices->count() > 0)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Unpaid Invoices
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2" style="max-height: 400px; overflow-y: auto;">
                    @foreach($invoices as $inv)
                    <div class="invoice-item p-2 mb-2 border rounded" 
                         data-invoice-id="{{ $inv->id }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $inv->invoice_number }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-user mr-1"></i>{{ $inv->order->customer->name }}
                                </small><br>
                                <small class="text-danger">
                                    <i class="fas fa-dollar-sign mr-1"></i>Balance: KES {{ number_format($inv->balance, 2) }}
                                </small>
                            </div>
                            <div class="text-right">
                                @if($inv->due_date && $inv->due_date->isPast())
                                    <span class="badge badge-danger mb-1">Overdue</span><br>
                                @else
                                    <span class="badge badge-warning mb-1">Unpaid</span><br>
                                @endif
                                @if($inv->payment_status == 'partial')
                                    <span class="badge badge-info">Partial</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            <!-- /.card -->

            <!-- Payment Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Payment Recording Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="payment-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Verify Payment</div>
                                <small class="text-muted">Always confirm payment before recording</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-barcode text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Transaction Reference</div>
                                <small class="text-muted">Record M-Pesa code or check number</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-coins text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Partial Payments</div>
                                <small class="text-muted">Multiple payments allowed per invoice</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-receipt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Issue Receipt</div>
                                <small class="text-muted">Generate receipt after confirmation</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payment Methods Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-credit-card mr-1"></i>
                        Payment Methods
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt><i class="fas fa-money-bill mr-1"></i>Cash</dt>
                        <dd class="mb-2">Physical currency payment</dd>
                        
                        <dt><i class="fas fa-mobile-alt mr-1"></i>M-Pesa</dt>
                        <dd class="mb-2">Mobile money transfer - Record code</dd>
                        
                        <dt><i class="fas fa-university mr-1"></i>Bank Transfer</dt>
                        <dd class="mb-2">Direct bank-to-bank transfer</dd>
                        
                        <dt><i class="fas fa-money-check mr-1"></i>Check</dt>
                        <dd class="mb-2">Cheque payment - Note check number</dd>
                        
                        <dt><i class="fas fa-credit-card mr-1"></i>Card</dt>
                        <dd class="mb-0">Credit or debit card payment</dd>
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
                        <li>Verify all payments before recording</li>
                        <li>Always record transaction references</li>
                        <li>Issue receipts immediately</li>
                        <li>Update customers on payment status</li>
                        <li>Reconcile daily payments</li>
                        <li>Keep copies of all transaction records</li>
                        <li>Mark pending for unverified payments</li>
                        <li>Follow up on overdue invoices</li>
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
.payment-guidelines {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.invoice-item {
    cursor: pointer;
    transition: all 0.2s;
}

.invoice-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.invoice-item.selected {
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
    
    // Invoice selection change
    $('#invoice_id').on('change', function() {
        loadInvoiceDetails();
    });

    // Amount input change
    $('#amount').on('input', function() {
        checkPaymentAmount();
    });

    // Invoice item click
    $('.invoice-item').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        $('#invoice_id').val(invoiceId).trigger('change');
        
        // Visual feedback
        $('.invoice-item').removeClass('selected');
        $(this).addClass('selected');
    });

    // Form validation
    $('#paymentForm').on('submit', function(e) {
        const amount = parseFloat($('#amount').val()) || 0;
        
        if (amount <= 0) {
            e.preventDefault();
            alert('Please enter a valid payment amount.');
            return false;
        }
        
        return true;
    });

    // Load invoice details if pre-selected
    if ($('#invoice_id').val()) {
        loadInvoiceDetails();
    }
});

function loadInvoiceDetails() {
    const $selected = $('#invoice_id option:selected');
    
    if (!$selected.val()) {
        $('#invoicePreview').slideUp();
        $('#balance-info').text('');
        return;
    }
    
    const invoiceNumber = $selected.data('invoice-number');
    const customer = $selected.data('customer');
    const customerPhone = $selected.data('customer-phone');
    const invoiceDate = $selected.data('invoice-date');
    const dueDate = $selected.data('due-date');
    const isOverdue = $selected.data('is-overdue');
    const paymentStatus = $selected.data('payment-status');
    
    const total = parseFloat($selected.data('total')) || 0;
    const paid = parseFloat($selected.data('paid')) || 0;
    const balance = parseFloat($selected.data('balance')) || 0;
    
    // Populate preview
    $('#preview_invoice_number').text(invoiceNumber);
    $('#preview_customer').text(customer);
    $('#preview_customer_phone').text(customerPhone);
    $('#preview_invoice_date').text(invoiceDate);
    $('#preview_due_date').text(dueDate);
    
    $('#preview_total').text('KES ' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#preview_paid').text('KES ' + paid.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#preview_balance').text('KES ' + balance.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    
    // Status badge
    let statusBadge = '';
    if (paymentStatus === 'paid') {
        statusBadge = '<span class="badge badge-success">Paid</span>';
    } else if (paymentStatus === 'partial') {
        statusBadge = '<span class="badge badge-info">Partially Paid</span>';
    } else {
        statusBadge = '<span class="badge badge-warning">Unpaid</span>';
    }
    $('#preview_status').html(statusBadge);
    
    // Show overdue alert
    if (isOverdue == '1') {
        $('#overdue-alert').slideDown();
    } else {
        $('#overdue-alert').slideUp();
    }
    
    // Set amount to balance if empty
    if (!$('#amount').val()) {
        $('#amount').val(balance.toFixed(2));
    }
    
    // Update balance info
    $('#balance-info').html('<i class="fas fa-info-circle mr-1"></i>Outstanding balance: KES ' + balance.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    
    $('#invoicePreview').slideDown();
    checkPaymentAmount();
}

function checkPaymentAmount() {
    const $selected = $('#invoice_id option:selected');
    const balance = parseFloat($selected.data('balance')) || 0;
    const amount = parseFloat($('#amount').val()) || 0;
    
    if (balance === 0) {
        return;
    }
    
    // Check for overpayment
    if (amount > balance) {
        $('#overpayment-warning').slideDown();
        $('#partial-payment-info').slideUp();
    } 
    // Check for partial payment
    else if (amount < balance && amount > 0) {
        const remaining = balance - amount;
        $('#remaining-balance').text('KES ' + remaining.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#partial-payment-info').slideDown();
        $('#overpayment-warning').slideUp();
    } 
    // Full payment
    else {
        $('#overpayment-warning').slideUp();
        $('#partial-payment-info').slideUp();
    }
}
</script>
@stop
