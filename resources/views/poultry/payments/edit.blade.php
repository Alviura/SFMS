@extends('layouts.admin')

@section('title', 'Edit Payment')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.farms.index') }}">Poultry</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.payments.index') }}">Payments</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.payments.show', $payment) }}">Payment #{{ $payment->id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0">Edit Payment Record</h1>
            <p class="text-muted">Update payment documentation</p>
        </div>
    </div>

    <!-- Important Notice -->
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Important:</strong> For audit and compliance purposes, payment amounts and core financial data cannot be modified. 
        To correct a payment error, please <a href="#" class="alert-link" onclick="if(confirm('Are you sure you want to delete this payment? This action cannot be undone.')) { document.getElementById('delete-form').submit(); }">delete this payment</a> and create a new one.
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="delete-form" action="{{ route('poultry.payments.destroy', $payment) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Payment Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('poultry.payments.update', $payment) }}" method="POST" id="paymentForm">
                @csrf
                @method('PUT')

                <!-- Section: Payment Details (Read-Only) -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-receipt"></i> Payment Details (Read-Only)
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Invoice Number</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $payment->invoice->invoice_number }}" readonly>
                                <small class="form-text text-muted">
                                    <a href="{{ route('poultry.invoices.show', $payment->invoice) }}">View Invoice</a>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Customer</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $payment->invoice->customer->name }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Date</label>
                                <input type="date" class="form-control bg-light" 
                                       value="{{ $payment->payment_date->format('Y-m-d') }}" readonly>
                                <small class="form-text text-muted">Cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Amount</label>
                                <input type="text" class="form-control bg-light" 
                                       value="KES {{ number_format($payment->amount, 2) }}" readonly>
                                <small class="form-text text-danger">
                                    <i class="fas fa-lock"></i> Amount cannot be modified for audit purposes
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}" readonly>
                                <small class="form-text text-muted">Cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Recorded By</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $payment->creator->name ?? 'System' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Editable Fields -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-edit"></i> Editable Documentation
                    </h5>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="reference_number">Reference / Transaction Number</label>
                                <input type="text" name="reference_number" id="reference_number" 
                                       class="form-control @error('reference_number') is-invalid @enderror" 
                                       value="{{ old('reference_number', $payment->reference_number) }}" 
                                       maxlength="100"
                                       placeholder="e.g., Check #, M-PESA Code, Bank Ref">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Transaction reference number from bank, M-PESA, or check number
                                </small>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes / Additional Information</label>
                                <textarea name="notes" id="notes" rows="4" 
                                          class="form-control @error('notes') is-invalid @enderror" 
                                          placeholder="Additional payment details, clarifications, or corrections...">{{ old('notes', $payment->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Use this field to add clarifications or corrections to payment documentation
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Audit Trail -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h6 class="font-weight-bold mb-2">Audit Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <strong>Created:</strong> {{ $payment->created_at->format('M d, Y \a\t h:i A') }}
                                    by {{ $payment->creator->name ?? 'System' }}
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <strong>Last Updated:</strong> 
                                    @if($payment->updated_at && $payment->updated_at != $payment->created_at)
                                        {{ $payment->updated_at->format('M d, Y \a\t h:i A') }}
                                    @else
                                        Never
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notice about Corrections -->
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Need to Correct the Amount or Date?</strong>
                    <ul class="mb-0 mt-2">
                        <li>Step 1: Delete this payment record</li>
                        <li>Step 2: Create a new payment with correct details</li>
                        <li>This ensures proper audit trail and financial integrity</li>
                    </ul>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Documentation
                        </button>
                        <a href="{{ route('poultry.payments.show', $payment) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="{{ route('poultry.payments.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                        <button type="button" class="btn btn-danger btn-lg float-right" 
                                onclick="if(confirm('Are you sure you want to delete this payment? This will reverse the payment on the invoice.')) { document.getElementById('delete-form').submit(); }">
                            <i class="fas fa-trash"></i> Delete Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Related Invoice Info -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Related Invoice Information</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="50%">Invoice Number:</td>
                            <td>
                                <a href="{{ route('poultry.invoices.show', $payment->invoice) }}">
                                    {{ $payment->invoice->invoice_number }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Invoice Total:</td>
                            <td><strong>KES {{ number_format($payment->invoice->total_amount, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Paid:</td>
                            <td class="text-success"><strong>KES {{ number_format($payment->invoice->paid_amount, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Balance:</td>
                            <td class="text-danger"><strong>KES {{ number_format($payment->invoice->balance, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="50%">Invoice Status:</td>
                            <td>
                                <span class="badge badge-{{ $payment->invoice->status === 'paid' ? 'success' : ($payment->invoice->status === 'partially_paid' ? 'warning' : 'danger') }}">
                                    {{ ucfirst(str_replace('_', ' ', $payment->invoice->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Invoice Date:</td>
                            <td>{{ $payment->invoice->invoice_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Due Date:</td>
                            <td>{{ $payment->invoice->due_date->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Customer:</td>
                            <td>{{ $payment->invoice->customer->name }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.form-section {
    background-color: #f8f9fc;
    padding: 20px;
    border-radius: 5px;
}

.form-section h5 {
    border-bottom: 2px solid #4e73df;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #5a5c69;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

hr {
    border-top: 2px solid #e3e6f0;
    margin: 2rem 0;
}

.bg-light {
    background-color: #f8f9fc !important;
}

.table-borderless td {
    padding: 0.25rem 0;
}
</style>
@endpush
@endsection
