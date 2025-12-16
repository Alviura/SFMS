@extends('layouts.dashboard')

@section('title', 'Invoice Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-invoice mr-2"></i>Invoice #{{ $invoice->invoice_number }}</h1>
            <p class="text-muted mb-0">View and manage invoice details</p>
        </div>
        <div>
            <a href="{{ route('poultry.invoices.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
            <a href="{{ route('poultry.invoices.show', $invoice) }}?download=pdf" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf mr-2"></i>Download PDF
            </a>
            @if($invoice->payment_status != 'paid')
            <a href="{{ route('poultry.payments.create', ['invoice' => $invoice->id]) }}" class="btn btn-success">
                <i class="fas fa-money-bill mr-2"></i>Record Payment
            </a>
            @endif
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Invoice Details -->
            <div class="card card-primary card-outline elevation-3" id="invoice-content">
                <div class="card-header bg-white border-bottom">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="mb-0">INVOICE</h3>
                            <p class="mb-0 text-muted">{{ $invoice->invoice_number }}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <h4 class="mb-0">Kingsmart Farm</h4>
                            <p class="mb-0 text-muted">Poultry Farm Management</p>
                            <p class="mb-0 text-muted">Phone: +254 XXX XXX XXX</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Customer & Invoice Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="mb-2">Bill To:</h5>
                            <p class="mb-0"><strong>{{ $invoice->order->customer->name }}</strong></p>
                            <p class="mb-0">{{ $invoice->order->customer->phone }}</p>
                            @if($invoice->order->customer->email)
                            <p class="mb-0">{{ $invoice->order->customer->email }}</p>
                            @endif
                            @if($invoice->order->customer->address)
                            <p class="mb-0">{{ $invoice->order->customer->address }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="40%"><strong>Invoice Date:</strong></td>
                                    <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Due Date:</strong></td>
                                    <td>
                                        @if($invoice->due_date)
                                            {{ $invoice->due_date->format('d M Y') }}
                                            @if($invoice->due_date->isPast() && $invoice->payment_status != 'paid')
                                                <span class="badge badge-danger ml-2">Overdue</span>
                                            @endif
                                        @else
                                            <span class="text-muted">Not Set</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Order Number:</strong></td>
                                    <td>
                                        <a href="{{ route('poultry.orders.show', $invoice->order) }}">
                                            {{ $invoice->order->order_number }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Status:</strong></td>
                                    <td>
                                        @if($invoice->payment_status == 'paid')
                                            <span class="badge badge-success">Paid</span>
                                        @elseif($invoice->payment_status == 'partial')
                                            <span class="badge badge-warning">Partial</span>
                                        @else
                                            <span class="badge badge-danger">Unpaid</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Item Description</th>
                                    <th width="15%" class="text-center">Quantity</th>
                                    <th width="20%" class="text-right">Unit Price</th>
                                    <th width="20%" class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->order->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->inventory->item_name }}</strong><br>
                                        <small class="text-muted">{{ $item->inventory->category }}</small>
                                    </td>
                                    <td class="text-center">{{ number_format($item->quantity, 2) }} {{ $item->inventory->unit_of_measure }}</td>
                                    <td class="text-right">KES {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-right">KES {{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                    <td class="text-right"><strong>KES {{ number_format($invoice->subtotal, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Tax (16%):</strong></td>
                                    <td class="text-right"><strong>KES {{ number_format($invoice->tax, 2) }}</strong></td>
                                </tr>
                                <tr class="bg-light">
                                    <td colspan="4" class="text-right"><h5 class="mb-0"><strong>Total Amount:</strong></h5></td>
                                    <td class="text-right"><h5 class="mb-0"><strong>KES {{ number_format($invoice->total_amount, 2) }}</strong></h5></td>
                                </tr>
                                @if($invoice->paid_amount > 0)
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Amount Paid:</strong></td>
                                    <td class="text-right text-success"><strong>KES {{ number_format($invoice->paid_amount, 2) }}</strong></td>
                                </tr>
                                <tr class="bg-warning">
                                    <td colspan="4" class="text-right"><h5 class="mb-0"><strong>Balance Due:</strong></h5></td>
                                    <td class="text-right"><h5 class="mb-0"><strong>KES {{ number_format($invoice->balance, 2) }}</strong></h5></td>
                                </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>

                    @if($invoice->notes)
                    <div class="mt-4">
                        <h5>Notes:</h5>
                        <p class="text-muted">{{ $invoice->notes }}</p>
                    </div>
                    @endif

                    <div class="mt-4 pt-4 border-top">
                        <p class="text-center text-muted mb-0">
                            <small>Thank you for your business!</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card elevation-3">
                <div class="card-body">
                    <a href="{{ route('poultry.invoices.show', $invoice) }}?download=pdf" class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf mr-2"></i>Download PDF
                    </a>
                    <button onclick="window.print()" class="btn btn-info">
                        <i class="fas fa-print mr-2"></i>Print Invoice
                    </button>
                    @if($invoice->payment_status != 'paid')
                    <a href="{{ route('poultry.payments.create', ['invoice' => $invoice->id]) }}" class="btn btn-success">
                        <i class="fas fa-money-bill mr-2"></i>Record Payment
                    </a>
                    @endif
                    <a href="{{ route('poultry.invoices.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Payment Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-money-bill mr-1"></i>Payment Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-info"><i class="fas fa-file-invoice-dollar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Amount</span>
                            <span class="info-box-number">KES {{ number_format($invoice->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Amount Paid</span>
                            <span class="info-box-number">KES {{ number_format($invoice->paid_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="info-box mb-0 bg-light">
                        <span class="info-box-icon {{ $invoice->balance > 0 ? 'bg-warning' : 'bg-success' }}">
                            <i class="fas {{ $invoice->balance > 0 ? 'fa-exclamation-triangle' : 'fa-check-double' }}"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Balance Due</span>
                            <span class="info-box-number">KES {{ number_format($invoice->balance, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            @if($invoice->payments->count() > 0)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i>Payment History</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($invoice->payments as $payment)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>KES {{ number_format($payment->amount, 2) }}</strong><br>
                                    <small class="text-muted">{{ $payment->payment_date->format('d M Y') }}</small><br>
                                    <small class="text-muted">{{ ucfirst($payment->payment_method) }}</small>
                                    @if($payment->transaction_reference)
                                    <br><small class="text-info">Ref: {{ $payment->transaction_reference }}</small>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('poultry.payments.show', $payment) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- Invoice Status -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Invoice Status</h3>
                </div>
                <div class="card-body">
                    <dl>
                        <dt>Created:</dt>
                        <dd>{{ $invoice->created_at->format('d M Y H:i') }}</dd>
                        
                        <dt>Last Updated:</dt>
                        <dd>{{ $invoice->updated_at->format('d M Y H:i') }}</dd>
                        
                        <dt>Payment Status:</dt>
                        <dd>
                            @if($invoice->payment_status == 'paid')
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-circle mr-1"></i>Fully Paid
                                </span>
                            @elseif($invoice->payment_status == 'partial')
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Partially Paid
                                </span>
                            @else
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-times-circle mr-1"></i>Unpaid
                                </span>
                            @endif
                        </dd>

                        @if($invoice->due_date)
                        <dt>Payment Due:</dt>
                        <dd>
                            {{ $invoice->due_date->format('d M Y') }}
                            @if($invoice->due_date->isPast() && $invoice->payment_status != 'paid')
                                <span class="badge badge-danger ml-2">Overdue</span>
                            @endif
                        </dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
@media print {
    .content-header,
    .card:not(#invoice-content),
    .btn,
    .sidebar,
    .main-sidebar,
    .main-header,
    .content-wrapper > .content > .row > .col-md-4 {
        display: none !important;
    }
    
    .content-wrapper > .content > .row > .col-md-8 {
        width: 100% !important;
        max-width: 100% !important;
    }
    
    #invoice-content {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}

.info-box-number {
    font-size: 1.5rem;
    font-weight: bold;
}

.badge-lg {
    padding: 0.5rem 1rem;
    font-size: 1rem;
}
</style>
@stop
