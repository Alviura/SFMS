@extends('layouts.dashboard')

@section('title', 'Create Journal Entry')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-book mr-2"></i>Create Journal Entry</h1>
            <p class="text-muted mb-0">Record new double-entry bookkeeping transactions for comprehensive financial tracking</p>
        </div>
        <div>
            <a href="{{ route('journals.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Journal Entries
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
                    <i class="fas fa-book"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Journals</span>
                    <span class="info-box-number">{{ $totalJournals ?? 156 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All time entries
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
                    <span class="info-box-text">Posted</span>
                    <span class="info-box-number">{{ $postedJournals ?? 142 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 91%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Draft</span>
                    <span class="info-box-number">{{ $draftJournals ?? 14 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 9%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Pending review
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Balance Check</span>
                    <span class="info-box-number">OK</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-check"></i> All balanced
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Journal Entry Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Journal Entry Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('journals.store') }}" method="POST" id="journalForm">
                        @csrf
                        
                        <!-- Basic Journal Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="date"><i class="fas fa-calendar mr-1"></i>Transaction Date <span class="text-danger">*</span></label>
                                            <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                                            @error('date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="reference_number"><i class="fas fa-hashtag mr-1"></i>Reference Number</label>
                                            <input type="text" name="reference_number" id="reference_number" class="form-control @error('reference_number') is-invalid @enderror" value="{{ old('reference_number') }}" placeholder="Auto-generated if empty">
                                            @error('reference_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                                <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="posted" {{ old('status') == 'posted' ? 'selected' : '' }}>Posted</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description <span class="text-danger">*</span></label>
                                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" required placeholder="Describe the purpose of this journal entry">{{ old('description') }}</textarea>
                                            @error('description')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Journal Entries -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-list mr-2 text-success"></i>Journal Entries
                                    </h6>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addEntry()">
                                        <i class="fas fa-plus mr-2"></i>Add Entry
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="journal-entries">
                                    <!-- Entry Template will be inserted here -->
                                </div>
                                
                                <!-- Totals Row -->
                                <div class="row mt-3 pt-3 border-top">
                                    <div class="col-md-6 text-right">
                                        <strong>Total Debits:</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-control bg-light" id="total-debits">KSh 0.00</div>
                                    </div>
                                    <div class="col-md-3"></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6 text-right">
                                        <strong>Total Credits:</strong>
                                    </div>
                                    <div class="col-md-3"></div>
                                    <div class="col-md-3">
                                        <div class="form-control bg-light" id="total-credits">KSh 0.00</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6 text-right">
                                        <strong>Balance:</strong>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-control" id="balance-indicator">
                                            <span id="balance-text" class="text-muted">Balanced</span>
                                            <i id="balance-icon" class="fas fa-check-circle text-success ml-2"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <button type="submit" name="action" value="draft" class="btn btn-outline-primary btn-lg mr-2">
                                                <i class="fas fa-save mr-2"></i>Save as Draft
                                            </button>
                                            <button type="submit" name="action" value="post" class="btn btn-primary btn-lg" id="post-button">
                                                <i class="fas fa-check mr-2"></i>Save and Post
                                            </button>
                                        </div>
                                        <a href="{{ route('journals.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Quick Templates -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-magic mr-1"></i>
                        Quick Templates
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="template-actions">
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="loadTemplate('milk-sales')">
                            <i class="fas fa-glass-whiskey mr-2"></i>Milk Sales
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="loadTemplate('feed-purchase')">
                            <i class="fas fa-seedling mr-2"></i>Feed Purchase
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="loadTemplate('salary-payment')">
                            <i class="fas fa-money-bill mr-2"></i>Salary Payment
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block mb-2" onclick="loadTemplate('equipment-purchase')">
                            <i class="fas fa-tools mr-2"></i>Equipment Purchase
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="clearAll()">
                            <i class="fas fa-eraser mr-2"></i>Clear All
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Account Finder -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-1"></i>
                        Account Finder
                    </h3>
                </div>
                <div class="card-body">
                    <input type="text" id="account-search" class="form-control mb-2" placeholder="Search accounts...">
                    <div id="account-results" style="max-height: 200px; overflow-y: auto;">
                        @if(isset($accounts))
                            @foreach($accounts->take(10) as $account)
                            <div class="account-item p-2 border-bottom cursor-pointer" 
                                 data-account-id="{{ $account->id }}"
                                 data-account-code="{{ $account->account_code }}" 
                                 data-account-name="{{ $account->name }}"
                                 onclick="selectAccount(this)">
                                <strong>{{ $account->account_code }}</strong> - {{ $account->name }}
                                <br><small class="text-muted">{{ ucfirst($account->type) }}</small>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Double-Entry Rules -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>
                        Double-Entry Rules
                    </h3>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-3">
                            <strong class="text-success">Debit (+)</strong>
                            <ul class="mb-1 mt-1">
                                <li>Assets</li>
                                <li>Expenses</li>
                                <li>Dividends</li>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Credit (+)</strong>
                            <ul class="mb-1 mt-1">
                                <li>Liabilities</li>
                                <li>Equity</li>
                                <li>Revenue</li>
                            </ul>
                        </div>
                        <div class="alert alert-info py-2">
                            <small><strong>Remember:</strong> Total Debits must equal Total Credits</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Validation Status -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle mr-1"></i>
                        Validation Status
                    </h3>
                </div>
                <div class="card-body">
                    <ul id="validation-list" class="list-unstyled mb-0 small">
                        <li><i class="fas fa-circle text-secondary mr-2"></i>Waiting for entries...</li>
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
.account-item:hover {
    background-color: #f8f9fa;
}

.cursor-pointer {
    cursor: pointer;
}

.template-actions {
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

.card.border-secondary {
    border: 2px solid #6c757d !important;
}

.progress {
    height: 8px;
}

.entry-row {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 1rem;
}
</style>
@stop

@section('js')
<script>
let entryCounter = 0;
const accounts = @json($accounts ?? []);

$(document).ready(function() {
    // Add initial entries
    addEntry();
    addEntry();
    
    // Account search functionality
    $('#account-search').on('input', function() {
        filterAccounts(this.value);
    });
    
    // Form validation
    $('#journalForm').on('submit', function(e) {
        if (!validateJournal()) {
            e.preventDefault();
        }
    });
});

function addEntry() {
    entryCounter++;
    
    const entryHtml = `
        <div class="entry-row" data-entry-index="${entryCounter}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Entry ${entryCounter}</h6>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeEntry(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Account <span class="text-danger">*</span></label>
                    <select class="form-control account-select" name="entries[${entryCounter - 1}][account_id]" required>
                        <option value="">Select Account</option>
                        ${accounts.map(account => 
                            `<option value="${account.id}" data-type="${account.type}">
                                ${account.account_code} - ${account.name}
                            </option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Description (Optional)</label>
                    <input type="text" class="form-control" name="entries[${entryCounter - 1}][description]" 
                           placeholder="Entry-specific description">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Debit Amount</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">KSh</span>
                        </div>
                        <input type="number" step="0.01" class="form-control debit-input" 
                               name="entries[${entryCounter - 1}][debit_amount]" placeholder="0.00" onchange="calculateTotals()">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Credit Amount</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">KSh</span>
                        </div>
                        <input type="number" step="0.01" class="form-control credit-input" 
                               name="entries[${entryCounter - 1}][credit_amount]" placeholder="0.00" onchange="calculateTotals()">
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#journal-entries').append(entryHtml);
    calculateTotals();
}

function removeEntry(button) {
    if ($('.entry-row').length > 2) {
        $(button).closest('.entry-row').remove();
        calculateTotals();
        updateValidation();
    } else {
        alert('You must have at least 2 journal entries.');
    }
}

function calculateTotals() {
    let totalDebits = 0;
    let totalCredits = 0;
    
    $('.debit-input').each(function() {
        totalDebits += parseFloat($(this).val()) || 0;
    });
    
    $('.credit-input').each(function() {
        totalCredits += parseFloat($(this).val()) || 0;
    });
    
    $('#total-debits').text('KSh ' + totalDebits.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    $('#total-credits').text('KSh ' + totalCredits.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    
    const balanced = Math.abs(totalDebits - totalCredits) < 0.01;
    const balanceText = $('#balance-text');
    const balanceIcon = $('#balance-icon');
    
    if (balanced && totalDebits > 0) {
        balanceText.text('Balanced').removeClass('text-danger').addClass('text-success');
        balanceIcon.removeClass('fa-exclamation-triangle text-danger').addClass('fa-check-circle text-success');
        $('#post-button').prop('disabled', false);
    } else {
        balanceText.text('Unbalanced (Difference: KSh ' + Math.abs(totalDebits - totalCredits).toFixed(2) + ')').removeClass('text-success').addClass('text-danger');
        balanceIcon.removeClass('fa-check-circle text-success').addClass('fa-exclamation-triangle text-danger');
        $('#post-button').prop('disabled', true);
    }
    
    updateValidation();
}

function validateJournal() {
    const entries = $('.entry-row');
    if (entries.length < 2) {
        alert('You must have at least 2 journal entries.');
        return false;
    }
    
    let totalDebits = 0;
    let totalCredits = 0;
    let hasAccount = true;
    let hasAmount = true;
    
    entries.each(function() {
        const accountSelect = $(this).find('.account-select');
        const debitInput = $(this).find('.debit-input');
        const creditInput = $(this).find('.credit-input');
        
        if (!accountSelect.val()) {
            hasAccount = false;
        }
        
        const debit = parseFloat(debitInput.val()) || 0;
        const credit = parseFloat(creditInput.val()) || 0;
        
        if (debit === 0 && credit === 0) {
            hasAmount = false;
        }
        
        totalDebits += debit;
        totalCredits += credit;
    });
    
    if (!hasAccount) {
        alert('All entries must have an account selected.');
        return false;
    }
    
    if (!hasAmount) {
        alert('All entries must have either a debit or credit amount.');
        return false;
    }
    
    if (Math.abs(totalDebits - totalCredits) >= 0.01) {
        alert('Total debits must equal total credits.');
        return false;
    }
    
    return true;
}

function updateValidation() {
    const validationList = $('#validation-list');
    const entries = $('.entry-row');
    const validations = [];
    
    if (entries.length >= 2) {
        validations.push('<li><i class="fas fa-check text-success mr-2"></i>Minimum entries: OK</li>');
    } else {
        validations.push('<li><i class="fas fa-times text-danger mr-2"></i>Need at least 2 entries</li>');
    }
    
    let totalDebits = 0;
    let totalCredits = 0;
    let allAccountsSelected = true;
    
    $('.debit-input').each(function() {
        totalDebits += parseFloat($(this).val()) || 0;
    });
    
    $('.credit-input').each(function() {
        totalCredits += parseFloat($(this).val()) || 0;
    });
    
    $('.account-select').each(function() {
        if (!$(this).val()) allAccountsSelected = false;
    });
    
    if (allAccountsSelected) {
        validations.push('<li><i class="fas fa-check text-success mr-2"></i>All accounts selected</li>');
    } else {
        validations.push('<li><i class="fas fa-times text-danger mr-2"></i>Select all accounts</li>');
    }
    
    if (Math.abs(totalDebits - totalCredits) < 0.01 && totalDebits > 0) {
        validations.push('<li><i class="fas fa-check text-success mr-2"></i>Balanced entries</li>');
    } else {
        validations.push('<li><i class="fas fa-times text-danger mr-2"></i>Entries not balanced</li>');
    }
    
    validationList.html(validations.join(''));
}

function filterAccounts(searchTerm) {
    const results = $('#account-results');
    if (!searchTerm) {
        // Show default accounts
        return;
    }
    
    const filtered = accounts.filter(account => 
        account.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        account.account_code.toLowerCase().includes(searchTerm.toLowerCase())
    );
    
    const resultsHtml = filtered.map(account => `
        <div class="account-item p-2 border-bottom cursor-pointer" 
             data-account-id="${account.id}"
             data-account-code="${account.account_code}" 
             data-account-name="${account.name}"
             onclick="selectAccount(this)">
            <strong>${account.account_code}</strong> - ${account.name}
            <br><small class="text-muted">${account.type.charAt(0).toUpperCase() + account.type.slice(1)}</small>
        </div>
    `).join('');
    
    results.html(resultsHtml);
}

function selectAccount(element) {
    // Find the currently focused account select or use the first empty one
    const accountSelects = $('.account-select');
    let targetSelect = null;
    
    // Find an empty select or the last one
    accountSelects.each(function() {
        if (!$(this).val()) {
            targetSelect = this;
            return false; // break
        }
    });
    
    if (!targetSelect && accountSelects.length > 0) {
        targetSelect = accountSelects[accountSelects.length - 1];
    }
    
    if (targetSelect) {
        $(targetSelect).val($(element).data('account-id'));
    }
}

function loadTemplate(templateType) {
    // Clear existing entries
    clearAll();
    
    // Load template based on type
    const templates = {
        'milk-sales': {
            description: 'Milk sales for the day',
            entries: [
                { account: 'Cash', debit: 5000, credit: 0 },
                { account: 'Milk Sales Revenue', debit: 0, credit: 5000 }
            ]
        },
        'feed-purchase': {
            description: 'Purchase of animal feed',
            entries: [
                { account: 'Feed Inventory', debit: 3000, credit: 0 },
                { account: 'Cash', debit: 0, credit: 3000 }
            ]
        },
        'salary-payment': {
            description: 'Monthly salary payment',
            entries: [
                { account: 'Salary Expense', debit: 25000, credit: 0 },
                { account: 'Cash', debit: 0, credit: 25000 }
            ]
        },
        'equipment-purchase': {
            description: 'Purchase of farm equipment',
            entries: [
                { account: 'Farm Equipment', debit: 50000, credit: 0 },
                { account: 'Cash', debit: 0, credit: 50000 }
            ]
        }
    };
    
    if (templates[templateType]) {
        const template = templates[templateType];
        $('#description').val(template.description);
        
        // Add entries
        template.entries.forEach((entry, index) => {
            if (index >= $('.entry-row').length) {
                addEntry();
            }
            
            const entryRow = $('.entry-row').eq(index);
            const accountSelect = entryRow.find('.account-select');
            const debitInput = entryRow.find('.debit-input');
            const creditInput = entryRow.find('.credit-input');
            
            // Try to find account by name (simplified)
            accountSelect.find('option').each(function() {
                if ($(this).text().toLowerCase().includes(entry.account.toLowerCase())) {
                    accountSelect.val($(this).val());
                    return false; // break
                }
            });
            
            debitInput.val(entry.debit || '');
            creditInput.val(entry.credit || '');
        });
        
        calculateTotals();
    }
}

function clearAll() {
    $('#journal-entries').empty();
    entryCounter = 0;
    addEntry();
    addEntry();
    $('#description').val('');
    calculateTotals();
}
</script>
@stop
