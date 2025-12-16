@extends('layouts.dashboard')

@section('title', 'Record Transaction')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-exchange-alt mr-2"></i>Record Stock Transaction</h1>
            <p class="text-muted mb-0">Adjust inventory stock levels</p>
        </div>
        <div>
            <a href="{{ route('poultry.inventory-transactions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.inventory.adjust-stock', $inventory ?? request('inventory_id')) }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Transaction Details</h3>
                    </div>
                    <div class="card-body">
                        @if(isset($inventory))
                        <div class="alert alert-info">
                            <strong>Item:</strong> {{ $inventory->item_name }} ({{ $inventory->item_code }})<br>
                            <strong>Current Stock:</strong> {{ number_format($inventory->quantity, 2) }} {{ $inventory->unit_of_measure }}<br>
                            <strong>Warehouse:</strong> {{ $inventory->warehouse->name }}
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="transaction_type">Transaction Type <span class="text-danger">*</span></label>
                                    <select name="transaction_type" id="transaction_type" class="form-control @error('transaction_type') is-invalid @enderror" required>
                                        <option value="">Select Type</option>
                                        <option value="in" {{ old('transaction_type') == 'in' ? 'selected' : '' }}>Stock In (Receive)</option>
                                        <option value="out" {{ old('transaction_type') == 'out' ? 'selected' : '' }}>Stock Out (Issue/Sale)</option>
                                        <option value="adjustment" {{ old('transaction_type') == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                    </select>
                                    @error('transaction_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <strong>Stock In:</strong> Receiving new inventory<br>
                                        <strong>Stock Out:</strong> Issuing or selling inventory<br>
                                        <strong>Adjustment:</strong> Corrections or discrepancies
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                           value="{{ old('quantity') }}" min="0" required>
                                    @error('quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    @if(isset($inventory))
                                    <small class="form-text text-muted">Unit: {{ $inventory->unit_of_measure }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="reason">Reason / Notes <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" rows="3" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Provide a clear explanation for this transaction</small>
                        </div>

                        <div class="form-group">
                            <label for="reference_number">Reference Number</label>
                            <input type="text" name="reference_number" id="reference_number" class="form-control @error('reference_number') is-invalid @enderror" 
                                   value="{{ old('reference_number') }}" placeholder="e.g., PO-001, INV-123">
                            @error('reference_number')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Optional reference to related documents</small>
                        </div>

                        @if(isset($inventory))
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Current Stock Information</h5>
                                <table class="table table-sm mb-0">
                                    <tr>
                                        <td width="40%"><strong>Current Stock:</strong></td>
                                        <td>{{ number_format($inventory->quantity, 2) }} {{ $inventory->unit_of_measure }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Unit Cost:</strong></td>
                                        <td>KES {{ number_format($inventory->unit_cost, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Value:</strong></td>
                                        <td>KES {{ number_format($inventory->total_value, 2) }}</td>
                                    </tr>
                                    @if($inventory->reorder_level)
                                    <tr>
                                        <td><strong>Reorder Level:</strong></td>
                                        <td>{{ number_format($inventory->reorder_level, 2) }} {{ $inventory->unit_of_measure }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Record Transaction
                        </button>
                        <a href="{{ isset($inventory) ? route('poultry.inventory.show', $inventory) : route('poultry.inventory-transactions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('#transaction_type').on('change', function() {
        var type = $(this).val();
        var label = $('#quantity').closest('.form-group').find('label');
        
        if (type === 'in') {
            label.html('Quantity <span class="text-danger">*</span> <small class="text-success">(Adding to stock)</small>');
        } else if (type === 'out') {
            label.html('Quantity <span class="text-danger">*</span> <small class="text-danger">(Removing from stock)</small>');
        } else {
            label.html('Quantity <span class="text-danger">*</span>');
        }
    });
});
</script>
@stop
