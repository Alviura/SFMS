@extends('layouts.dashboard')

@section('title', 'Add Chart of Account')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar mr-2"></i>Add Chart of Account</h1>
            <p class="text-muted mb-0">Create new account entries for comprehensive financial tracking and reporting</p>
        </div>
        <div>
            <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Chart of Accounts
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
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Accounts</span>
                    <span class="info-box-number">{{ $totalAccounts ?? 45 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-bar"></i> Chart complete
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Assets</span>
                    <span class="info-box-number">{{ $assetAccounts ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-arrow-up"></i> Active accounts
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Liabilities</span>
                    <span class="info-box-number">{{ $liabilityAccounts ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 40%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-balance-scale"></i> Debt tracking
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
                    <span class="info-box-text">Revenue</span>
                    <span class="info-box-number">{{ $revenueAccounts ?? 6 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 30%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Income streams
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
                        <i class="fas fa-chart-bar mr-1"></i>
                        Account Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('chart-of-accounts.store') }}" method="POST" id="accountForm">
                        @csrf
                        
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
                                            <input type="text" name="account_code" id="account_code" class="form-control @error('account_code') is-invalid @enderror" value="{{ old('account_code') }}" required placeholder="e.g., 1000, 2000, 3000">
                                            @error('account_code')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Unique code for this account (numbers only recommended)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="name"><i class="fas fa-tag mr-1"></i>Account Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g., Cash in Hand, Equipment, Sales Revenue">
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
                                                <option value="asset" {{ old('type') == 'asset' ? 'selected' : '' }}>Asset</option>
                                                <option value="liability" {{ old('type') == 'liability' ? 'selected' : '' }}>Liability</option>
                                                <option value="equity" {{ old('type') == 'equity' ? 'selected' : '' }}>Equity</option>
                                                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Income</option>
                                                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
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
                                                    @foreach($parentAccounts as $parent)
                                                        <option value="{{ $parent->id }}" data-type="{{ $parent->account_type }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                            {{ $parent->account_code }} - {{ $parent->account_name }}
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
                                                <option value="debit" {{ old('normal_balance') == 'debit' ? 'selected' : '' }}>Debit</option>
                                                <option value="credit" {{ old('normal_balance') == 'credit' ? 'selected' : '' }}>Credit</option>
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
                                            <input type="number" step="0.01" name="opening_balance" id="opening_balance" class="form-control @error('opening_balance') is-invalid @enderror" value="{{ old('opening_balance', '0.00') }}" placeholder="0.00">
                                            @error('opening_balance')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="is_active"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                            <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('is_active')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Optional description of this account's purpose and usage">{{ old('description') }}</textarea>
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
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Create Account
                                        </button>
                                        <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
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
            <!-- Account Type Guide -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Account Types Guide
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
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
                                <span class="badge badge-primary mr-2">REVENUE</span>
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

            <!-- Code Suggestions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Code Suggestions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="code-suggestions">
                        <div class="mb-3">
                            <strong class="text-success">Assets: 1000-1999</strong>
                            <br><small class="text-muted">1000: Cash, 1100: Bank, 1200: Equipment, 1300: Livestock</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Liabilities: 2000-2999</strong>
                            <br><small class="text-muted">2000: Accounts Payable, 2100: Loans, 2200: Mortgages</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Equity: 3000-3999</strong>
                            <br><small class="text-muted">3000: Owner's Equity, 3100: Retained Earnings</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Revenue: 4000-4999</strong>
                            <br><small class="text-muted">4000: Milk Sales, 4100: Crop Sales, 4200: Services</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">Expenses: 5000-5999</strong>
                            <br><small class="text-muted">5000: Feed Costs, 5100: Labor, 5200: Utilities</small>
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
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="generateAccountCode()">
                            <i class="fas fa-magic mr-2"></i>Suggest Code
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="setCommonAccount('cash')">
                            <i class="fas fa-money-bill mr-2"></i>Create Cash Account
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="setCommonAccount('bank')">
                            <i class="fas fa-university mr-2"></i>Create Bank Account
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="setCommonAccount('equipment')">
                            <i class="fas fa-tools mr-2"></i>Create Equipment Account
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block" onclick="previewAccount()">
                            <i class="fas fa-eye mr-2"></i>Preview Account
                        </button>
                    </div>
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
.account-types-guide {
    font-size: 0.9rem;
}

.code-suggestions {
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

function generateAccountCode() {
    var accountType = $('#type').val();
    if (!accountType) {
        alert('Please select an account type first');
        return;
    }
    
    var codeRanges = {
        'asset': Math.floor(Math.random() * 1000) + 1000,
        'liability': Math.floor(Math.random() * 1000) + 2000,
        'equity': Math.floor(Math.random() * 1000) + 3000,
        'income': Math.floor(Math.random() * 1000) + 4000,
        'expense': Math.floor(Math.random() * 1000) + 5000
    };
    
    $('#account_code').val(codeRanges[accountType]);
}

function setCommonAccount(type) {
    if (type === 'cash') {
        $('#account_code').val('1000');
        $('#name').val('Cash in Hand');
        $('#type').val('asset').trigger('change');
        $('#description').val('Physical cash available for immediate use in farm operations');
    } else if (type === 'bank') {
        $('#account_code').val('1100');
        $('#name').val('Bank Account');
        $('#type').val('asset').trigger('change');
        $('#description').val('Money deposited in bank accounts for farm operations');
    } else if (type === 'equipment') {
        $('#account_code').val('1200');
        $('#name').val('Farm Equipment');
        $('#type').val('asset').trigger('change');
        $('#description').val('Machinery and equipment used in farm operations');
    }
}

function previewAccount() {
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
ACCOUNT PREVIEW:

Code: ${accountCode}
Name: ${accountName}
Type: ${accountType.toUpperCase()}
Normal Balance: ${normalBalance.toUpperCase()}
Opening Balance: KSh ${openingBalance || '0.00'}
Status: ${status}
Parent Account: ${parentAccount === 'None (Main Account)' ? 'None (Main Account)' : parentAccount}

Description:
${description || 'No description provided'}

This account will be added to your chart of accounts for financial tracking and reporting.`;
    
    alert(preview);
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
