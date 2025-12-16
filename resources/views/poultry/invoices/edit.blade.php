@extends('layouts.admin')

@section('title', 'Edit Invoice')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.farms.index') }}">Poultry</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.invoices.index') }}">Invoices</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 mb-0">Edit Invoice</h1>
            <p class="text-muted">Update invoice details for {{ $invoice->invoice_number }}</p>
        </div>
    </div>

    <!-- Alert for last updated -->
    @if($invoice->updated_at)
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        <strong>Last Updated:</strong> {{ $invoice->updated_at->format('M d, Y \a\t h:i A') }}
        @if($invoice->updated_by)
            by {{ $invoice->updatedBy->name ?? 'System' }}
        @endif
    </div>
    @endif

    <!-- Warning if payments exist -->
    @if($invoice->paid_amount > 0)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Note:</strong> This invoice has payments totaling KES {{ number_format($invoice->paid_amount, 2) }}. 
        Only dates and notes can be modified.
    </div>
    @endif

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Invoice Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('poultry.invoices.update', $invoice) }}" method="POST" id="invoiceForm">
                @csrf
                @method('PUT')

                <!-- Section: Invoice Details (Read-Only) -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-file-invoice"></i> Invoice Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Invoice Number</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $invoice->invoice_number }}" readonly>
                                <small class="form-text text-muted">Cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Customer</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $invoice->customer->name }}" readonly>
                                <small class="form-text text-muted">Cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Order Number</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $invoice->order ? $invoice->order->order_number : 'N/A' }}" readonly>
                                <small class="form-text text-muted">Linked order</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ ucfirst($invoice->status) }}" readonly>
                                <small class="form-text text-muted">Current status</small>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Amount Details (Read-Only) -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-dollar-sign"></i> Amount Details
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted" width="50%">Subtotal:</td>
                                    <td class="text-right"><strong>KES {{ number_format($invoice->subtotal, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tax:</td>
                                    <td class="text-right"><strong>KES {{ number_format($invoice->tax_amount, 2) }}</strong></td>
                                </tr>
                                <tr class="border-top">
                                    <td class="text-muted"><strong>Total Amount:</strong></td>
                                    <td class="text-right"><strong class="text-primary">KES {{ number_format($invoice->total_amount, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted" width="50%">Paid Amount:</td>
                                    <td class="text-right"><strong class="text-success">KES {{ number_format($invoice->paid_amount, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Outstanding:</td>
                                    <td class="text-right"><strong class="text-danger">KES {{ number_format($invoice->balance, 2) }}</strong></td>
                                </tr>
                                <tr class="border-top">
                                    <td class="text-muted"><strong>Payment Status:</strong></td>
                                    <td class="text-right">
                                        <span class="badge badge-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partial' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($invoice->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="alert alert-secondary mt-2">
                        <i class="fas fa-info-circle"></i>
                        <small>Invoice amounts cannot be edited. To modify amounts, adjust the original order or create a credit note.</small>
                    </div>
                </div>

                <hr>

                <!-- Section: Editable Fields -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-edit"></i> Editable Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="invoice_date">Invoice Date <span class="text-danger">*</span></label>
                                <input type="date" name="invoice_date" id="invoice_date" 
                                       class="form-control @error('invoice_date') is-invalid @enderror" 
                                       value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}" 
                                       required onchange="validateDates()">
                                @error('invoice_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" id="due_date" 
                                       class="form-control @error('due_date') is-invalid @enderror" 
                                       value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" 
                                       required onchange="validateDates()">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($invoice->due_date < now())
                                    <small class="form-text text-danger">
                                        <i class="fas fa-exclamation-triangle"></i> This invoice is overdue!
                                    </small>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_terms">Payment Terms</label>
                                <select name="payment_terms" id="payment_terms" 
                                        class="form-control @error('payment_terms') is-invalid @enderror"
                                        onchange="calculateDueDate()">
                                    <option value="cash" {{ old('payment_terms', $invoice->payment_terms) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="credit_7" {{ old('payment_terms', $invoice->payment_terms) == 'credit_7' ? 'selected' : '' }}>Net 7 Days</option>
                                    <option value="credit_14" {{ old('payment_terms', $invoice->payment_terms) == 'credit_14' ? 'selected' : '' }}>Net 14 Days</option>
                                    <option value="credit_30" {{ old('payment_terms', $invoice->payment_terms) == 'credit_30' ? 'selected' : '' }}>Net 30 Days</option>
                                    <option value="credit_60" {{ old('payment_terms', $invoice->payment_terms) == 'credit_60' ? 'selected' : '' }}>Net 60 Days</option>
                                </select>
                                @error('payment_terms')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes / Instructions</label>
                                <textarea name="notes" id="notes" rows="3" 
                                          class="form-control @error('notes') is-invalid @enderror" 
                                          placeholder="Payment instructions, terms and conditions, or any special notes...">{{ old('notes', $invoice->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Invoice
                        </button>
                        <a href="{{ route('poultry.invoices.show', $invoice) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="{{ route('poultry.invoices.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment History (if any) -->
    @if($invoice->payments && $invoice->payments->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Payment History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td>{{ $payment->reference_number }}</td>
                            <td><span class="badge badge-info">{{ ucfirst($payment->payment_method) }}</span></td>
                            <td class="text-success"><strong>KES {{ number_format($payment->amount, 2) }}</strong></td>
                            <td>{{ $payment->notes ?? 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function validateDates() {
    const invoiceDate = new Date(document.getElementById('invoice_date').value);
    const dueDate = new Date(document.getElementById('due_date').value);
    
    if (dueDate < invoiceDate) {
        alert('Due date cannot be before invoice date.');
        return false;
    }
    return true;
}

function calculateDueDate() {
    const invoiceDate = document.getElementById('invoice_date').value;
    const paymentTerms = document.getElementById('payment_terms').value;
    const dueDate = document.getElementById('due_date');
    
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
    }
    
    date.setDate(date.getDate() + daysToAdd);
    
    // Ask user if they want to update due date
    if (confirm('Update due date to ' + date.toLocaleDateString() + ' based on payment terms?')) {
        dueDate.value = date.toISOString().split('T')[0];
    }
}

// Form validation
$(document).ready(function() {
    $('#invoiceForm').on('submit', function(e) {
        if (!validateDates()) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endpush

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

.text-danger {
    color: #e74a3b !important;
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
