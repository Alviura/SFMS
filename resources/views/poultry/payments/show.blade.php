@extends('layouts.dashboard')

@section('title', 'Payment Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-receipt mr-2"></i>Payment Details</h1>
            <p class="text-muted mb-0">View payment information</p>
        </div>
        <div>
            <a href="{{ route('poultry.payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
            <button onclick="window.print()" class="btn btn-info">
                <i class="fas fa-print mr-2"></i>Print Receipt
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Payment Receipt -->
            <div class="card card-success card-outline elevation-3" id="payment-receipt">
                <div class="card-header bg-white border-bottom">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="mb-0">PAYMENT RECEIPT</h3>
                            <p class="mb-0 text-muted">Transaction ID: #{{ $payment->id }}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <h4 class="mb-0">Kingsmart Farm</h4>
                            <p class="mb-0 text-muted">Poultry Farm Management</p>
                            <p class="mb-0 text-muted">Phone: +254 XXX XXX XXX</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Payment Status Badge -->
                    <div class="text-center mb-4">
                        @if($payment->status == 'confirmed')
                            <span class="badge badge-success badge-lg p-3">
                                <i class="fas fa-check-circle mr-2"></i>PAYMENT CONFIRMED
                            </span>
                        @elseif($payment->status == 'pending')
                            <span class="badge badge-warning badge-lg p-3">
                                <i class="fas fa-clock mr-2"></i>PAYMENT PENDING
                            </span>
                        @else
                            <span class="badge badge-danger badge-lg p-3">
                                <i class="fas fa-times-circle mr-2"></i>PAYMENT FAILED
                            </span>
                        @endif
                    </div>

                    <!-- Payment and Customer Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="mb-2">Received From:</h5>
                            <p class="mb-0"><strong>{{ $payment->invoice->order->customer->name }}</strong></p>
                            <p class="mb-0">{{ $payment->invoice->order->customer->phone }}</p>
                            @if($payment->invoice->order->customer->email)
                            <p class="mb-0">{{ $payment->invoice->order->customer->email }}</p>
                            @endif
                            @if($payment->invoice->order->customer->address)
                            <p class="mb-0">{{ $payment->invoice->order->customer->address }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="45%"><strong>Payment Date:</strong></td>
                                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Invoice Number:</strong></td>
                                    <td>
                                        <a href="{{ route('poultry.invoices.show', $payment->invoice) }}">
                                            {{ $payment->invoice->invoice_number }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Method:</strong></td>
                                    <td>
                                        @if($payment->payment_method == 'cash')
                                            <span class="badge badge-success">
                                                <i class="fas fa-money-bill-alt mr-1"></i>Cash
                                            </span>
                                        @elseif($payment->payment_method == 'mpesa')
                                            <span class="badge badge-primary">
                                                <i class="fas fa-mobile-alt mr-1"></i>M-Pesa
                                            </span>
                                        @elseif($payment->payment_method == 'bank_transfer')
                                            <span class="badge badge-info">
                                                <i class="fas fa-university mr-1"></i>Bank Transfer
                                            </span>
                                        @elseif($payment->payment_method == 'check')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-money-check mr-1"></i>Check
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @if($payment->transaction_reference)
                                <tr>
                                    <td><strong>Reference:</strong></td>
                                    <td><code>{{ $payment->transaction_reference }}</code></td>
                                </tr>
                                @endif
                                @if($payment->recorded_by)
                                <tr>
                                    <td><strong>Recorded By:</strong></td>
                                    <td>{{ $payment->recordedBy->name ?? 'N/A' }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Payment Amount --> 
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h5 class="mb-0">Payment Amount</h5>
                                            <p class="text-muted mb-0">Against Invoice {{ $payment->invoice->invoice_number }}</p>
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <h3 class="mb-0 text-success">KES {{ number_format($payment->amount, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Summary -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th colspan="2">Invoice Summary</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td width="50%"><strong>Invoice Total:</strong></td>
                                    <td class="text-right">KES {{ number_format($payment->invoice->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Paid (Including this payment):</strong></td>
                                    <td class="text-right text-success">KES {{ number_format($payment->invoice->paid_amount, 2) }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <td><strong>Remaining Balance:</strong></td>
                                    <td class="text-right">
                                        <strong class="{{ $payment->invoice->balance > 0 ? 'text-danger' : 'text-success' }}">
                                            KES {{ number_format($payment->invoice->balance, 2) }}
                                        </strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if($payment->notes)
                    <div class="mt-4">
                        <h5>Notes:</h5>
                        <p class="text-muted">{{ $payment->notes }}</p>
                    </div>
                    @endif

                    <div class="mt-4 pt-4 border-top">
                        <p class="text-center text-muted mb-0">
                            <small>This is a computer-generated receipt and does not require a signature.</small><br>
                            <small>Generated on {{ now()->format('d M Y H:i:s') }}</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card elevation-3">
                <div class="card-body">
                    <button onclick="window.print()" class="btn btn-info">
                        <i class="fas fa-print mr-2"></i>Print Receipt
                    </button>
                    <a href="{{ route('poultry.invoices.show', $payment->invoice) }}" class="btn btn-primary">
                        <i class="fas fa-file-invoice mr-2"></i>View Invoice
                    </a>
                    @if($payment->status == 'pending')
                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#confirmModal">
                        <i class="fas fa-check mr-2"></i>Confirm Payment
                    </button>
                    @endif
                    <a href="{{ route('poultry.payments.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Payment Status -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Payment Status</h3>
                </div>
                <div class="card-body">
                    <dl>
                        <dt>Status:</dt>
                        <dd>
                            @if($payment->status == 'confirmed')
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-circle mr-1"></i>Confirmed
                                </span>
                            @elseif($payment->status == 'pending')
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-clock mr-1"></i>Pending
                                </span>
                            @else
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-times-circle mr-1"></i>Failed
                                </span>
                            @endif
                        </dd>
                        
                        <dt class="mt-3">Recorded:</dt>
                        <dd>{{ $payment->created_at->format('d M Y H:i') }}</dd>
                        
                        <dt>Last Updated:</dt>
                        <dd>{{ $payment->updated_at->format('d M Y H:i') }}</dd>

                        @if($payment->recorded_by)
                        <dt>Recorded By:</dt>
                        <dd>{{ $payment->recordedBy->name ?? 'N/A' }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Invoice Status -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-invoice mr-1"></i>Invoice Status</h3>
                </div>
                <div class="card-body">
                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-info"><i class="fas fa-file-invoice-dollar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Invoice Total</span>
                            <span class="info-box-number">KES {{ number_format($payment->invoice->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Paid</span>
                            <span class="info-box-number">KES {{ number_format($payment->invoice->paid_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="info-box mb-0 bg-light">
                        <span class="info-box-icon {{ $payment->invoice->balance > 0 ? 'bg-warning' : 'bg-success' }}">
                            <i class="fas {{ $payment->invoice->balance > 0 ? 'fa-exclamation-triangle' : 'fa-check-double' }}"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Balance</span>
                            <span class="info-box-number">KES {{ number_format($payment->invoice->balance, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('poultry.invoices.show', $payment->invoice) }}" class="btn btn-block btn-primary">
                            <i class="fas fa-eye mr-2"></i>View Full Invoice
                        </a>
                    </div>
                </div>
            </div>

            <!-- Related Payments -->
            @if($payment->invoice->payments->count() > 1)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i>Other Payments</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($payment->invoice->payments->where('id', '!=', $payment->id) as $otherPayment)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>KES {{ number_format($otherPayment->amount, 2) }}</strong><br>
                                    <small class="text-muted">{{ $otherPayment->payment_date->format('d M Y') }}</small><br>
                                    <small class="text-muted">{{ ucfirst($otherPayment->payment_method) }}</small>
                                </div>
                                <div>
                                    <a href="{{ route('poultry.payments.show', $otherPayment) }}" class="btn btn-sm btn-info">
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
        </div>
    </div>

    <!-- Confirm Payment Modal -->
    @if($payment->status == 'pending')
    <div class="modal fade" id="confirmModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-check-circle mr-2"></i>Confirm Payment
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('poultry.payments.update', $payment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="confirmed">
                    <div class="modal-body">
                        <p>Are you sure you want to confirm this payment of <strong>KES {{ number_format($payment->amount, 2) }}</strong>?</p>
                        <p class="text-muted mb-0">This action will update the payment status to confirmed.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check mr-2"></i>Confirm Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@stop

@section('css')
<style>
@media print {
    .content-header,
    .card:not(#payment-receipt),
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
    
    #payment-receipt {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}

.info-box-number {
    font-size: 1.3rem;
    font-weight: bold;
}

.badge-lg {
    padding: 0.5rem 1rem;
    font-size: 1rem;
}
</style>
@stop
