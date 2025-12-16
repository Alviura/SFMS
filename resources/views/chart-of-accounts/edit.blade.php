@extends('layouts.dashboard')

@section('title', 'Edit Chart of Account')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Chart of Account #{{ $account->account_code }}</h1>
            <p class="text-muted mb-0">Update account information for comprehensive financial tracking and reporting</p>
        </div>
        <div>
            <a href="{{ route('chart-of-accounts.show', $account) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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

    <!-- Account Summary Stats -->
    @php
        $totalAccounts = 45; // This could come from controller
        $currentBalance = $account->current_balance ?? 0;
        $childrenCount = $account->children ? $account->children->count() : 0;
        $transactionCount = 0; // This could come from controller - number of transactions for this account
    @endphp
    
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }} elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Account Type</span>
                    <span class="info-box-number">{{ ucfirst($account->type ?? 'Asset') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}">
                            <i class="fas fa-sitemap"></i> {{ ucfirst($account->normal_balance ?? 'Debit') }} balance
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $account->is_active ? 'success' : 'secondary' }} elevation-1">
                    <i class="fas fa-{{ $account->is_active ? 'check-circle' : 'pause-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $account->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $account->is_active ? 'success' : 'secondary' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $account->is_active ? 'success' : 'secondary' }}">
                            <i class="fas fa-toggle-{{ $account->is_active ? 'on' : 'off' }}"></i> Current state
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-sitemap"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Sub-accounts</span>
                    <span class="info-box-number">{{ $childrenCount }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min($childrenCount * 25, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-level-down-alt"></i> Child accounts
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calculator"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Balance</span>
                    <span class="info-box-number">{{ number_format(abs($currentBalance), 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ $currentBalance > 0 ? '100' : '50' }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-coins"></i> KSh {{ number_format($currentBalance, 2) }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Account Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Update Account Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('chart-of-accounts.update', $account) }}" method="POST" id="accountForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Account Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Account Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="account_code"><i class="fas fa-hashtag mr-1"></i>Account Code <span class="text-danger">*</span></label>
                                            <input type="text" name="account_code" id="account_code" class="form-control @error('account_code') is-invalid @enderror" 
                                                   value="{{ old('account_code', $account->account_code) }}" required placeholder="e.g., 1000, 2000, 3000">
                                            @error('account_code')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Unique code for this account (numbers only recommended)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="name"><i class="fas fa-tag mr-1"></i>Account Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                                   value="{{ old('name', $account->name) }}" required placeholder="e.g., Cash in Hand, Equipment, Sales Revenue">
                                            @error('name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Classification -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-list mr-2 text-success"></i>Account Classification
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="type"><i class="fas fa-sitemap mr-1"></i>Account Type <span class="text-danger">*</span></label>
                                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required onchange="setNormalBalance()">
                                                <option value="">Select Account Type</option>
                                                <option value="asset" {{ old('type', $account->type) == 'asset' ? 'selected' : '' }}>Asset</option>
                                                <option value="liability" {{ old('type', $account->type) == 'liability' ? 'selected' : '' }}>Liability</option>
                                                <option value="equity" {{ old('type', $account->type) == 'equity' ? 'selected' : '' }}>Equity</option>
                                                <option value="income" {{ old('type', $account->type) == 'income' ? 'selected' : '' }}>Income</option>
                                                <option value="expense" {{ old('type', $account->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                                            </select>
                                            @error('type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="parent_id"><i class="fas fa-level-up-alt mr-1"></i>Parent Account</label>
                                            <select name="parent_id" id="parent_id" class="form-control @error('parent_id') is-invalid @enderror">
                                                <option value="">None (Main Account)</option>
                                                @if(isset($parentAccounts))
                                                    @foreach($parentAccounts->where('id', '!=', $account->id) as $parent)
                                                        <option value="{{ $parent->id }}" data-type="{{ $parent->type }}" {{ old('parent_id', $account->parent_id) == $parent->id ? 'selected' : '' }}>
                                                            {{ $parent->account_code }} - {{ $parent->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('parent_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Optional: Select a parent account to create a sub-account</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Properties -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-cog mr-2 text-warning"></i>Account Properties
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="normal_balance"><i class="fas fa-balance-scale mr-1"></i>Normal Balance</label>
                                            <select name="normal_balance" id="normal_balance" class="form-control @error('normal_balance') is-invalid @enderror">
                                                <option value="debit" {{ old('normal_balance', $account->normal_balance) == 'debit' ? 'selected' : '' }}>Debit</option>
                                                <option value="credit" {{ old('normal_balance', $account->normal_balance) == 'credit' ? 'selected' : '' }}>Credit</option>
                                            </select>
                                            @error('normal_balance')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Auto-set based on account type</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="opening_balance"><i class="fas fa-calculator mr-1"></i>Opening Balance (KSh)</label>
                                            <input type="number" step="0.01" name="opening_balance" id="opening_balance" class="form-control @error('opening_balance') is-invalid @enderror" 
                                                   value="{{ old('opening_balance', $account->opening_balance ?? '0.00') }}" placeholder="0.00">
                                            @error('opening_balance')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="is_active"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                            <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                                <option value="1" {{ old('is_active', $account->is_active) == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('is_active', $account->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('is_active')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            <strong>Current Balance:</strong> KSh {{ number_format($account->current_balance ?? 0, 2) }} 
                                            <small class="d-block mt-1">This is automatically calculated from journal entries and cannot be manually edited.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                              rows="4" placeholder="Optional description of this account's purpose and usage">{{ old('description', $account->description) }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-save mr-2"></i>Update Account
                                            </button>
                                        </div>
                                        <div>
                                            <a href="{{ route('chart-of-accounts.show', $account) }}" class="btn btn-secondary btn-lg mr-2">
                                                <i class="fas fa-times mr-2"></i>Cancel
                                            </a>
                                            @if($account->children->count() == 0)
                                            <button type="button" class="btn btn-danger btn-lg" onclick="confirmDelete()">
                                                <i class="fas fa-trash mr-2"></i>Delete
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Current Account Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Current Account
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px; border: 3px solid #{{ $account->type == 'asset' ? '28a745' : ($account->type == 'liability' ? 'ffc107' : ($account->type == 'equity' ? '17a2b8' : ($account->type == 'income' ? '007bff' : 'dc3545'))) }};">
                            <i class="fas fa-chart-line fa-2x text-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}"></i>
                        </div>
                        <h5 class="mt-2">{{ $account->account_code }}</h5>
                        <p class="text-muted">{{ $account->name }}</p>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Type:</span>
                        <span class="badge badge-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}">
                            {{ ucfirst($account->type ?? 'Asset') }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span class="badge badge-{{ $account->is_active ? 'success' : 'secondary' }}">
                            {{ $account->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Normal Balance:</span>
                        <span class="font-weight-bold">{{ ucfirst($account->normal_balance ?? 'Debit') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Opening Balance:</span>
                        <span class="font-weight-bold">KSh {{ number_format($account->opening_balance ?? 0, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Current Balance:</span>
                        <span class="font-weight-bold text-{{ $account->current_balance >= 0 ? 'success' : 'danger' }}">
                            KSh {{ number_format($account->current_balance ?? 0, 2) }}
                        </span>
                    </div>
                    @if($account->parent)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Parent Account:</span>
                        <span class="font-weight-bold">{{ $account->parent->account_code }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sub-accounts:</span>
                        <span class="font-weight-bold">{{ $childrenCount }}</span>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Account Type Guide -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Account Types Guide
                    </h3>
                </div>
                <div class="card-body">
                    <div class="account-types-guide">
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-success mr-2">ASSETS</span>
                                <small class="text-muted">Normal Balance: Debit</small>
                            </div>
                            <p class="text-sm mb-1">Resources owned by the farm</p>
                            <small class="text-muted">Examples: Cash, Equipment, Livestock, Inventory, Land</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning mr-2">LIABILITIES</span>
                                <small class="text-muted">Normal Balance: Credit</small>
                            </div>
                            <p class="text-sm mb-1">What the farm owes</p>
                            <small class="text-muted">Examples: Loans, Accounts Payable, Mortgages</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info mr-2">EQUITY</span>
                                <small class="text-muted">Normal Balance: Credit</small>
                            </div>
                            <p class="text-sm mb-1">Owner's investment and retained earnings</p>
                            <small class="text-muted">Examples: Owner's Capital, Retained Earnings</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary mr-2">INCOME</span>
                                <small class="text-muted">Normal Balance: Credit</small>
                            </div>
                            <p class="text-sm mb-1">Income from farm operations</p>
                            <small class="text-muted">Examples: Milk Sales, Crop Sales, Service Income</small>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-danger mr-2">EXPENSES</span>
                                <small class="text-muted">Normal Balance: Debit</small>
                            </div>
                            <p class="text-sm mb-1">Costs of running the farm</p>
                            <small class="text-muted">Examples: Feed Costs, Labor, Utilities, Maintenance</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="account-actions">
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="setNormalBalance()">
                            <i class="fas fa-magic mr-2"></i>Auto-set Balance
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="toggleStatus()">
                            <i class="fas fa-toggle-on mr-2"></i>Toggle Status
                        </button>
                        <a href="{{ route('journals.create') }}?account_id={{ $account->id }}" class="btn btn-outline-primary btn-block mb-2">
                            <i class="fas fa-plus mr-2"></i>Add Transaction
                        </a>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="previewChanges()">
                            <i class="fas fa-eye mr-2"></i>Preview Changes
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block" onclick="resetForm()">
                            <i class="fas fa-undo mr-2"></i>Reset Form
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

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
                    <p class="text-center">Are you sure you want to delete this account?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $account->account_code }} - {{ $account->name }}</strong>
                    </p>
                    @if($childrenCount > 0)
                    <div class="alert alert-warning">
                        <strong>Warning:</strong> This account has {{ $childrenCount }} sub-account(s). 
                        You must delete or reassign all sub-accounts first.
                    </div>
                    @endif
                    <p class="text-center text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    @if($childrenCount == 0)
                    <form action="{{ route('chart-of-accounts.destroy', $account) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Account</button>
                    </form>
                    @else
                    <button type="button" class="btn btn-outline-secondary" disabled>Cannot Delete</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.account-types-guide {
    font-size: 0.9rem;
}

.account-actions {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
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

.card.border-success {
    border: 2px solid #28a745 !important;
}

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.badge {
    font-size: 0.7rem;
    min-width: 70px;
}

.text-sm {
    font-size: 0.875rem;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-set normal balance when account type changes
    $('#type').on('change', setNormalBalance);
    
    // Show initial account type info
    showAccountTypeInfo($('#type').val());
});

function setNormalBalance() {
    var accountType = $('#type').val();
    var normalBalanceSelect = $('#normal_balance');
    
    // Set normal balance based on account type
    if (accountType === 'asset' || accountType === 'expense') {
        normalBalanceSelect.val('debit');
    } else if (accountType === 'liability' || accountType === 'equity' || accountType === 'income') {
        normalBalanceSelect.val('credit');
    }
    
    // Show account type info
    showAccountTypeInfo(accountType);
    
    // Filter parent accounts
    filterParentAccounts(accountType);
}

function showAccountTypeInfo(type) {
    var $group = $('#type').closest('.form-group');
    $group.find('.type-alert').remove();
    
    var typeInfo = {
        'asset': { message: 'Resources owned by the farm', class: 'alert-success', balance: 'Debit' },
        'liability': { message: 'What the farm owes to others', class: 'alert-warning', balance: 'Credit' },
        'equity': { message: 'Owner investment and retained earnings', class: 'alert-info', balance: 'Credit' },
        'income': { message: 'Income from farm operations', class: 'alert-primary', balance: 'Credit' },
        'expense': { message: 'Costs of running the farm', class: 'alert-danger', balance: 'Debit' }
    };
    
    if (type && typeInfo[type]) {
        var info = typeInfo[type];
        $group.append('<div class="alert ' + info.class + ' alert-sm mt-2 type-alert"><i class="fas fa-info-circle"></i> ' + info.message + ' (Normal Balance: ' + info.balance + ')</div>');
    }
}

function filterParentAccounts(selectedType) {
    var parentSelect = $('#parent_id');
    var options = parentSelect.find('option[data-type]');
    
    options.each(function() {
        var option = $(this);
        if (option.data('type') === selectedType || selectedType === '') {
            option.show();
        } else {
            option.hide();
        }
    });
    
    // Reset selection if hidden
    if (parentSelect.find('option:selected').is(':hidden')) {
        parentSelect.val('');
    }
}

function toggleStatus() {
    var status = $('#is_active');
    status.val(status.val() == '1' ? '0' : '1');
    
    // Update button text and form display
    var newStatus = status.val() == '1' ? 'Active' : 'Inactive';
    alert('Status will be changed to: ' + newStatus + '\nClick "Update Account" to save changes.');
}

function previewChanges() {
    var accountCode = $('#account_code').val();
    var accountName = $('#name').val();
    var accountType = $('#type').val();
    var normalBalance = $('#normal_balance').val();
    var openingBalance = $('#opening_balance').val();
    var status = $('#is_active option:selected').text();
    var description = $('#description').val();
    var parentAccount = $('#parent_id option:selected').text();
    
    if (!accountCode || !accountName || !accountType) {
        alert('Please fill in the required fields first.');
        return;
    }
    
    var preview = `
ACCOUNT UPDATE PREVIEW:

Code: ${accountCode}
Name: ${accountName}
Type: ${accountType.toUpperCase()}
Normal Balance: ${normalBalance.toUpperCase()}
Opening Balance: KSh ${openingBalance || '0.00'}
Status: ${status}
Parent Account: ${parentAccount === 'None (Main Account)' ? 'None (Main Account)' : parentAccount}

Description:
${description || 'No description provided'}

These changes will update your existing account. Current balance will remain unchanged as it is calculated from journal entries.`;
    
    alert(preview);
}

function resetForm() {
    if (confirm('This will reset all form fields to their original values. Are you sure?')) {
        // Reset form to original values
        $('#account_code').val('{{ $account->account_code }}');
        $('#name').val('{{ $account->name }}');
        $('#type').val('{{ $account->type }}').trigger('change');
        $('#parent_id').val('{{ $account->parent_id }}');
        $('#normal_balance').val('{{ $account->normal_balance }}');
        $('#opening_balance').val('{{ $account->opening_balance ?? 0 }}');
        $('#is_active').val('{{ $account->is_active }}');
        $('#description').val('{{ $account->description }}');
        
        alert('Form has been reset to original values.');
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Form validation
$('#accountForm').on('submit', function(e) {
    var accountCode = $('#account_code').val();
    var accountName = $('#name').val();
    var accountType = $('#type').val();
    
    if (!accountCode || !accountName || !accountType) {
        e.preventDefault();
        alert('Please fill in all required fields');
        return false;
    }
    
    // Validate account code format (numbers only recommended)
    if (!/^\d+$/.test(accountCode)) {
        var confirmProceed = confirm('Account code contains non-numeric characters. It is recommended to use only numbers. Do you want to proceed?');
        if (!confirmProceed) {
            e.preventDefault();
            $('#account_code').focus();
            return false;
        }
    }
    
    return true;
});
</script>
@stop
