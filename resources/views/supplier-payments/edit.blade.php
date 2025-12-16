@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Payment</h3>
                    <div class="card-tools">
                        <a href="{{ route('supplier-payments.show', $supplierPayment) }}" class="btn btn-default">
                            <i class="fas fa-arrow-left"></i> Back to Details
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('supplier-payments.update', $supplierPayment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id" required>
                                        <option value="">Select Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $supplierPayment->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }} ({{ $supplier->supplier_id }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="milk_collection_id">Milk Collection (Optional)</label>
                                    <select class="form-control select2 @error('milk_collection_id') is-invalid @enderror" id="milk_collection_id" name="milk_collection_id">
                                        <option value="">General Payment (Not Linked to Collection)</option>
                                        @foreach($collections as $collection)
                                            <option value="{{ $collection->id }}" {{ old('milk_collection_id', $supplierPayment->milk_collection_id) == $collection->id ? 'selected' : '' }}>
                                                {{ $collection->collection_date->format('M d, Y') }} - {{ number_format($collection->quantity, 2) }} L - KES {{ number_format($collection->total_value, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('milk_collection_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Select a specific milk collection to link this payment to, or leave blank for a general payment.
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_date">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $supplierPayment->payment_date->format('Y-m-d')) }}" required>
                                    @error('payment_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount (KES) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $supplierPayment->amount) }}" required>
                                    @error('amount')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="Cash" {{ old('payment_method', $supplierPayment->payment_method) == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Bank Transfer" {{ old('payment_method', $supplierPayment->payment_method) == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="Mobile Money" {{ old('payment_method', $supplierPayment->payment_method) == 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                                        <option value="Cheque" {{ old('payment_method', $supplierPayment->payment_method) == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                        <option value="Credit" {{ old('payment_method', $supplierPayment->payment_method) == 'Credit' ? 'selected' : '' }}>Credit</option>
                                        <option value="Other" {{ old('payment_method', $supplierPayment->payment_method) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reference_number">Reference Number</label>
                                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ old('reference_number', $supplierPayment->reference_number) }}">
                                    @error('reference_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Transaction ID, cheque number, or any reference for this payment.
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="completed" {{ old('status', $supplierPayment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="pending" {{ old('status', $supplierPayment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="failed" {{ old('status', $supplierPayment->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $supplierPayment->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        @if($supplierPayment->milkCollection)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Warning:</strong> Changing the linked milk collection or amount may affect the payment status of both the current and newly selected collections.
                        </div>
                        @endif
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Payment
                        </button>
                        <a href="{{ route('supplier-payments.show', $supplierPayment) }}" class="btn btn-default">
                            <i class="fas fa-times-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();
        
        // When supplier changes, reload page with new supplier ID
        $('#supplier_id').change(function() {
            var supplierId = $(this).val();
            if (supplierId) {
                window.location.href = "{{ route('supplier-payments.edit', $supplierPayment) }}?supplier_id=" + supplierId;
            }
        });
        
        // When collection changes, update amount if empty
        $('#milk_collection_id').change(function() {
            var selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                var text = selectedOption.text();
                var match = text.match(/KES\s+([\d,]+\.\d+)/);
                if (match && match[1]) {
                    var amount = parseFloat(match[1].replace(/,/g, ''));
                    if (!$('#amount').val()) {
                        $('#amount').val(amount);
                    }
                }
            }
        });
    });
</script>
@endsection
