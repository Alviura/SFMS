@extends('layouts.dashboard')

@section('title', 'Edit Ledger')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Ledger</h1>
            <p class="text-muted mb-0">Update ledger account information and settings</p>
        </div>
        <div>
            <a href="{{ route('ledgers.show', $ledger) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('ledgers.update', $ledger) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Ledger Details -->
        <div class="col-lg-8">
            <!-- Basic Ledger Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book-open mr-2"></i>
                        Ledger Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="account_id">Chart of Account <span class="text-danger">*</span></label>
                                <select name="account_id" id="account_id" class="form-control @error('account_id') is-invalid @enderror" required>
                                    <option value="">Select Account</option>
                                    @if(isset($accounts))
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}" {{ old('account_id', $ledger->account_id) == $account->id ? 'selected' : '' }}>
                                                {{ $account->account_code }} - {{ $account->account_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select an account.</div>
                                @error('account_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ledger_name">Ledger Name <span class="text-danger">*</span></label>
                                <input type="text" name="ledger_name" id="ledger_name" class="form-control @error('ledger_name') is-invalid @enderror" 
                                       value="{{ old('ledger_name', $ledger->ledger_name) }}" required
                                       placeholder="e.g., Cash Ledger, Sales Ledger">
                                <div class="invalid-feedback">Please enter ledger name.</div>
                                @error('ledger_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ledger_code">Ledger Code</label>
                                <input type="text" name="ledger_code" id="ledger_code" class="form-control @error('ledger_code') is-invalid @enderror" 
                                       value="{{ old('ledger_code', $ledger->ledger_code) }}"
                                       placeholder="e.g., L001, CSH-01">
                                @error('ledger_code')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ledger_type">Ledger Type</label>
                                <select name="ledger_type" id="ledger_type" class="form-control @error('ledger_type') is-invalid @enderror">
                                    <option value="general" {{ old('ledger_type', $ledger->ledger_type) == 'general' ? 'selected' : '' }}>General Ledger</option>
                                    <option value="subsidiary" {{ old('ledger_type', $ledger->ledger_type) == 'subsidiary' ? 'selected' : '' }}>Subsidiary Ledger</option>
                                    <option value="control" {{ old('ledger_type', $ledger->ledger_type) == 'control' ? 'selected' : '' }}>Control Account</option>
                                </select>
                                @error('ledger_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="normal_balance">Normal Balance</label>
                                <select name="normal_balance" id="normal_balance" class="form-control @error('normal_balance') is-invalid @enderror">
                                    <option value="debit" {{ old('normal_balance', $ledger->normal_balance) == 'debit' ? 'selected' : '' }}>Debit</option>
                                    <option value="credit" {{ old('normal_balance', $ledger->normal_balance) == 'credit' ? 'selected' : '' }}>Credit</option>
                                </select>
                                @error('normal_balance')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_active">Status</label>
                                <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ old('is_active', $ledger->is_active) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active', $ledger->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3"
                                          placeholder="Detailed description of this ledger's purpose and use...">{{ old('description', $ledger->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Balance Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-2"></i>
                        Balance Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="opening_balance">Opening Balance (KSh)</label>
                                <input type="number" step="0.01" name="opening_balance" id="opening_balance" class="form-control @error('opening_balance') is-invalid @enderror" 
                                       value="{{ old('opening_balance', $ledger->opening_balance) }}"
                                       placeholder="0.00">
                                @error('opening_balance')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="current_balance">Current Balance (KSh)</label>
                                <input type="number" step="0.01" name="current_balance" id="current_balance" class="form-control" readonly
                                       value="{{ $ledger->current_balance ?? 0 }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Automatically calculated from transactions</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="balance_as_of">Balance As Of</label>
                                <input type="date" name="balance_as_of" id="balance_as_of" class="form-control @error('balance_as_of') is-invalid @enderror" 
                                       value="{{ old('balance_as_of', $ledger->balance_as_of ? $ledger->balance_as_of->format('Y-m-d') : date('Y-m-d')) }}">
                                @error('balance_as_of')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_transaction_date">Last Transaction Date</label>
                                <input type="date" name="last_transaction_date" id="last_transaction_date" class="form-control" readonly
                                       value="{{ $ledger->last_transaction_date ? $ledger->last_transaction_date->format('Y-m-d') : '' }}">
                                <small class="form-text text-muted">Auto-updated from transactions</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transaction_count">Transaction Count</label>
                                <input type="number" name="transaction_count" id="transaction_count" class="form-control" readonly
                                       value="{{ $ledger->transaction_count ?? 0 }}">
                                <small class="form-text text-muted">Total number of transactions</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Settings -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs mr-2"></i>
                        Additional Settings
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reconciliation_required">Reconciliation Required</label>
                                <select name="reconciliation_required" id="reconciliation_required" class="form-control @error('reconciliation_required') is-invalid @enderror">
                                    <option value="0" {{ old('reconciliation_required', $ledger->reconciliation_required) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('reconciliation_required', $ledger->reconciliation_required) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('reconciliation_required')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="budget_tracking">Budget Tracking</label>
                                <select name="budget_tracking" id="budget_tracking" class="form-control @error('budget_tracking') is-invalid @enderror">
                                    <option value="0" {{ old('budget_tracking', $ledger->budget_tracking) == '0' ? 'selected' : '' }}>Disabled</option>
                                    <option value="1" {{ old('budget_tracking', $ledger->budget_tracking) == '1' ? 'selected' : '' }}>Enabled</option>
                                </select>
                                @error('budget_tracking')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Additional notes about this ledger account...">{{ old('notes', $ledger->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ledger Summary -->
        <div class="col-lg-4">
            <!-- Current Ledger Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Ledger</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="text-center mb-3">
                            <i class="fas fa-book-open fa-3x text-primary mb-2"></i>
                            <h5>{{ $ledger->ledger_name ?? 'Ledger' }}</h5>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Code:</span>
                            <span class="font-weight-bold">{{ $ledger->ledger_code ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Type:</span>
                            <span class="badge badge-{{ $ledger->ledger_type == 'general' ? 'primary' : 'info' }}">
                                {{ ucfirst($ledger->ledger_type ?? 'General') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $ledger->is_active ? 'success' : 'secondary' }}">
                                {{ $ledger->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Normal Balance:</span>
                            <span class="font-weight-bold">{{ ucfirst($ledger->normal_balance ?? 'Debit') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Balance:</span>
                            <span class="font-weight-bold">KSh {{ number_format($ledger->current_balance ?? 0, 2) }}</span>
                        </div>
                        @if($ledger->account)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Account:</span>
                            <span class="font-weight-bold">{{ $ledger->account->account_code }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Ledger Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Ledger Statistics</h3>
                </div>
                <div class="card-body">
                    <div class="statistics-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <span class="font-weight-bold">{{ $ledger->created_at ? $ledger->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Updated:</span>
                            <span class="font-weight-bold">{{ $ledger->updated_at ? $ledger->updated_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Transactions:</span>
                            <span class="font-weight-bold">{{ $ledger->transaction_count ?? 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Opening Balance:</span>
                            <span class="font-weight-bold">KSh {{ number_format($ledger->opening_balance ?? 0, 2) }}</span>
                        </div>
                        @if($ledger->last_transaction_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Transaction:</span>
                            <span class="font-weight-bold">{{ $ledger->last_transaction_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Management Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Management Tips</h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Ledger Purpose</h6>
                            <small>Ledgers maintain detailed records of all transactions for specific accounts in chronological order</small>
                        </div>
                        
                        <div class="alert alert-success mb-3">
                            <h6><i class="fas fa-sync mr-2"></i>Reconciliation</h6>
                            <small>Enable reconciliation for bank and cash accounts to ensure accuracy and detect discrepancies</small>
                        </div>
                        
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-chart-pie mr-2"></i>Budget Tracking</h6>
                            <small>Enable budget tracking for expense and revenue accounts to monitor performance against targets</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setBalanceDate()">
                            <i class="fas fa-calendar mr-2"></i>Set Balance Date to Today
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleReconciliation()">
                            <i class="fas fa-check-double mr-2"></i>Toggle Reconciliation
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="toggleBudgetTracking()">
                            <i class="fas fa-chart-line mr-2"></i>Toggle Budget Tracking
                        </button>
                        <a href="{{ route('ledgers.show', $ledger) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye mr-2"></i>View Transactions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Ledger
                        </button>
                        <div>
                            <a href="{{ route('ledgers.show', $ledger) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Ledger
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this ledger?</p>
                <p class="text-center text-muted">
                    <strong>{{ $ledger->ledger_name ?? 'Ledger' }}</strong>
                    ({{ $ledger->ledger_code ?? 'No Code' }})
                </p>
                @if(isset($ledger->transaction_count) && $ledger->transaction_count > 0)
                <div class="alert alert-warning">
                    <strong>Warning:</strong> This ledger has {{ $ledger->transaction_count }} transaction(s). 
                    Deleting will remove all associated data.
                </div>
                @endif
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('ledgers.destroy', $ledger) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Ledger</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .statistics-info, .tips-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 .btn + .btn {
    margin-top: 0.5rem;
}
</style>
@stop

@section('js')
<script>
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Quick actions
function setBalanceDate() {
    const today = new Date().toISOString().substr(0, 10);
    document.getElementById('balance_as_of').value = today;
    toastr.info('Balance date set to today');
}

function toggleReconciliation() {
    const reconciliation = document.getElementById('reconciliation_required');
    reconciliation.value = reconciliation.value == '1' ? '0' : '1';
    toastr.info('Reconciliation requirement toggled to ' + (reconciliation.value == '1' ? 'Required' : 'Not Required'));
}

function toggleBudgetTracking() {
    const budgetTracking = document.getElementById('budget_tracking');
    budgetTracking.value = budgetTracking.value == '1' ? '0' : '1';
    toastr.info('Budget tracking toggled to ' + (budgetTracking.value == '1' ? 'Enabled' : 'Disabled'));
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Auto-generate ledger code based on account
$('#account_id').on('change', function() {
    const selectedOption = $(this).find('option:selected');
    if (selectedOption.val() && !$('#ledger_code').val()) {
        const accountCode = selectedOption.text().split(' - ')[0];
        $('#ledger_code').val('L-' + accountCode);
        toastr.info('Ledger code auto-generated');
    }
});
</script>
@stop
