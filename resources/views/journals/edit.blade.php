@extends('layouts.dashboard')

@section('title', 'Edit Journal Entry')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Journal Entry #{{ $journal->reference_number ?? 'JE-'.$journal->id }}</h1>
            <p class="text-muted mb-0">Update double-entry bookkeeping transactions for comprehensive financial tracking</p>
        </div>
        <div>
            <a href="{{ route('journals.show', $journal) }}" class="btn btn-secondary">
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

    <!-- Summary Stats -->
    @php
        $totalJournals = 156; // This could come from controller
        $postedJournals = 142;
        $draftJournals = 14;
        $currentEntries = $journal->entries ? $journal->entries->count() : 0;
        $currentAccounts = $journal->entries ? $journal->entries->pluck('account_id')->unique()->count() : 0;
    @endphp
    
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-book"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Entries</span>
                    <span class="info-box-number" id="current-entries">{{ $currentEntries }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min($currentEntries * 25, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-list"></i> This journal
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
                    <span class="info-box-text">Accounts</span>
                    <span class="info-box-number" id="current-accounts">{{ $currentAccounts }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min($currentAccounts * 20, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Affected
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }} elevation-1">
                    <i class="fas fa-{{ $journal->status == 'posted' ? 'check-circle' : ($journal->status == 'draft' ? 'edit' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($journal->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}">
                            <i class="fas fa-flag"></i> Current state
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Balance Check</span>
                    <span class="info-box-number" id="balance-status">OK</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" id="balance-progress" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success" id="balance-description">
                            <i class="fas fa-check"></i> Balanced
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
                        <i class="fas fa-edit mr-1"></i>
                        Update Journal Entry
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('journals.update', $journal) }}" method="POST" id="journalForm">
                        @csrf
                        @method('PUT')
                        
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
                                            <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                                                   value="{{ old('date', $journal->date ? $journal->date->format('Y-m-d') : '') }}" required>
                                            @error('date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="reference_number"><i class="fas fa-hashtag mr-1"></i>Reference Number</label>
                                            <input type="text" name="reference_number" id="reference_number" 
                                                   class="form-control @error('reference_number') is-invalid @enderror" 
                                                   value="{{ old('reference_number', $journal->reference_number) }}" 
                                                   placeholder="Auto-generated if empty">
                                            @error('reference_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                                <option value="draft" {{ old('status', $journal->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="posted" {{ old('status', $journal->status) == 'posted' ? 'selected' : '' }}>Posted</option>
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
                                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                                      rows="3" required placeholder="Describe the purpose of this journal entry">{{ old('description', $journal->description) }}</textarea>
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
                                    <!-- Existing entries will be populated here -->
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
                                                <i class="fas fa-check mr-2"></i>Update and Post
                                            </button>
                                        </div>
                                        <div>
                                            <a href="{{ route('journals.show', $journal) }}" class="btn btn-secondary btn-lg mr-2">
                                                <i class="fas fa-times mr-2"></i>Cancel
                                            </a>
                                            @if($journal->status != 'posted')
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
            <!-- Quick Templates -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-magic mr-1"></i>
                        Quick Actions
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="template-actions">
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="setTodayDate()">
                            <i class="fas fa-calendar mr-2"></i>Set Today's Date
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="balanceEntries()">
                            <i class="fas fa-balance-scale mr-2"></i>Auto Balance
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="duplicateEntry()">
                            <i class="fas fa-copy mr-2"></i>Duplicate Last Entry
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block mb-2" onclick="clearNewEntries()">
                            <i class="fas fa-eraser mr-2"></i>Clear New Entries
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="loadOriginal()">
                            <i class="fas fa-undo mr-2"></i>Restore Original
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Current Journal Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Current Journal
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Reference:</span>
                        <span class="font-weight-bold">{{ $journal->reference_number ?? 'JE-'.$journal->id }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Original Date:</span>
                        <span>{{ $journal->date ? $journal->date->format('M j, Y') : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Created:</span>
                        <span>{{ $journal->created_at->format('M j, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Last Modified:</span>
                        <span>{{ $journal->updated_at->format('M j, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($journal->status) }}
                            </span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Created By:</span>
                        <span>{{ $journal->creator->name ?? 'Unknown' }}</span>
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
                        <li><i class="fas fa-circle text-secondary mr-2"></i>Waiting for changes...</li>
                    </ul>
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
                    <p class="text-center">Are you sure you want to delete this journal entry?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $journal->reference_number ?? 'JE-'.$journal->id }}</strong>
                    </p>
                    <p class="text-center text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('journals.destroy', $journal) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Journal Entry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
const originalEntries = @json($journal->entries ?? []);

$(document).ready(function() {
    // Load existing entries
    loadExistingEntries();
    
    // Form validation
    $('#journalForm').on('submit', function(e) {
        if (!validateJournal()) {
            e.preventDefault();
        }
    });
    
    // Initial calculation
    calculateTotals();
    updateValidation();
});

function loadExistingEntries() {
    const container = document.getElementById('journal-entries');
    container.innerHTML = '';
    
    originalEntries.forEach((entry, index) => {
        entryCounter = index;
        
        // Determine debit and credit amounts based on entry type
        let debitAmount = 0;
        let creditAmount = 0;
        
        if (entry.type === 'debit') {
            debitAmount = entry.amount;
        } else if (entry.type === 'credit') {
            creditAmount = entry.amount;
        }
        
        const entryHtml = `
            <div class="entry-row" data-entry-index="${entryCounter}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Entry ${entryCounter + 1}</h6>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeEntry(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account <span class="text-danger">*</span></label>
                        <select class="form-control account-select" name="entries[${entryCounter}][account_id]" required>
                            <option value="">Select Account</option>
                            ${accounts.map(account => 
                                `<option value="${account.id}" ${entry.account_id == account.id ? 'selected' : ''}>
                                    ${account.account_code} - ${account.name}
                                </option>`
                            ).join('')}
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" name="entries[${entryCounter}][description]" 
                               value="${entry.description || ''}" placeholder="Entry-specific description">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Debit Amount</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">KSh</span>
                            </div>
                            <input type="number" step="0.01" class="form-control debit-input" 
                                   name="entries[${entryCounter}][debit_amount]" value="${debitAmount}" 
                                   placeholder="0.00" onchange="calculateTotals()">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Credit Amount</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">KSh</span>
                            </div>
                            <input type="number" step="0.01" class="form-control credit-input" 
                                   name="entries[${entryCounter}][credit_amount]" value="${creditAmount}" 
                                   placeholder="0.00" onchange="calculateTotals()">
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', entryHtml);
    });
    
    entryCounter = originalEntries.length;
}

function addEntry() {
    entryCounter++;
    
    const entryHtml = `
        <div class="entry-row" data-entry-index="${entryCounter}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Entry ${entryCounter + 1}</h6>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeEntry(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Account <span class="text-danger">*</span></label>
                    <select class="form-control account-select" name="entries[${entryCounter}][account_id]" required>
                        <option value="">Select Account</option>
                        ${accounts.map(account => 
                            `<option value="${account.id}">
                                ${account.account_code} - ${account.name}
                            </option>`
                        ).join('')}
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Description (Optional)</label>
                    <input type="text" class="form-control" name="entries[${entryCounter}][description]" 
                           placeholder="Entry-specific description">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Debit Amount</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">KSh</span>
                        </div>
                        <input type="number" step="0.01" class="form-control debit-input" 
                               name="entries[${entryCounter}][debit_amount]" placeholder="0.00" onchange="calculateTotals()">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Credit Amount</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">KSh</span>
                        </div>
                        <input type="number" step="0.01" class="form-control credit-input" 
                               name="entries[${entryCounter}][credit_amount]" placeholder="0.00" onchange="calculateTotals()">
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#journal-entries').append(entryHtml);
    calculateTotals();
    updateValidation();
}

function removeEntry(button) {
    if ($('.entry-row').length > 1) {
        $(button).closest('.entry-row').remove();
        calculateTotals();
        updateValidation();
        updateEntryCounts();
    } else {
        alert('You must have at least 1 journal entry.');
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
    const balanceStatus = $('#balance-status');
    const balanceProgress = $('#balance-progress');
    const balanceDescription = $('#balance-description');
    
    if (balanced && totalDebits > 0) {
        balanceText.text('Balanced').removeClass('text-danger').addClass('text-success');
        balanceIcon.removeClass('fa-exclamation-triangle text-danger').addClass('fa-check-circle text-success');
        balanceStatus.text('OK');
        balanceProgress.removeClass('bg-danger').addClass('bg-success').css('width', '100%');
        balanceDescription.html('<i class="fas fa-check"></i> Balanced').removeClass('text-danger').addClass('text-success');
        $('#post-button').prop('disabled', false);
    } else {
        const difference = Math.abs(totalDebits - totalCredits).toFixed(2);
        balanceText.text('Unbalanced (Difference: KSh ' + difference + ')').removeClass('text-success').addClass('text-danger');
        balanceIcon.removeClass('fa-check-circle text-success').addClass('fa-exclamation-triangle text-danger');
        balanceStatus.text('Error');
        balanceProgress.removeClass('bg-success').addClass('bg-danger').css('width', '100%');
        balanceDescription.html('<i class="fas fa-exclamation-triangle"></i> Unbalanced').removeClass('text-success').addClass('text-danger');
        $('#post-button').prop('disabled', true);
    }
    
    updateValidation();
}

function updateEntryCounts() {
    const entryCount = $('.entry-row').length;
    const accountCount = new Set($('.account-select').map(function() { 
        return $(this).val(); 
    }).get().filter(val => val !== '')).size;
    
    $('#current-entries').text(entryCount);
    $('#current-accounts').text(accountCount);
}

function validateJournal() {
    const entries = $('.entry-row');
    if (entries.length < 1) {
        alert('You must have at least 1 journal entry.');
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
    
    if (entries.length >= 1) {
        validations.push('<li><i class="fas fa-check text-success mr-2"></i>Has journal entries</li>');
    } else {
        validations.push('<li><i class="fas fa-times text-danger mr-2"></i>No journal entries</li>');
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
    updateEntryCounts();
}

// Quick action functions
function setTodayDate() {
    const today = new Date().toISOString().substr(0, 10);
    document.getElementById('date').value = today;
}

function balanceEntries() {
    const totalDebits = $('.debit-input').toArray().reduce((sum, input) => sum + (parseFloat(input.value) || 0), 0);
    const totalCredits = $('.credit-input').toArray().reduce((sum, input) => sum + (parseFloat(input.value) || 0), 0);
    const difference = totalDebits - totalCredits;
    
    if (Math.abs(difference) > 0.01) {
        if (difference > 0) {
            // More debits, add to credits
            const emptyCreditField = $('.credit-input').filter(function() { return !this.value || this.value == '0'; }).first();
            if (emptyCreditField.length) {
                emptyCreditField.val(difference.toFixed(2));
                calculateTotals();
                return;
            }
        } else if (difference < 0) {
            // More credits, add to debits
            const emptyDebitField = $('.debit-input').filter(function() { return !this.value || this.value == '0'; }).first();
            if (emptyDebitField.length) {
                emptyDebitField.val(Math.abs(difference).toFixed(2));
                calculateTotals();
                return;
            }
        }
        
        alert('Could not auto-balance. Please add a new entry or modify existing ones.');
    }
}

function duplicateEntry() {
    const lastEntry = $('.entry-row').last();
    if (lastEntry.length) {
        addEntry();
        const newEntry = $('.entry-row').last();
        
        // Copy values from last entry
        newEntry.find('.account-select').val(lastEntry.find('.account-select').val());
        newEntry.find('input[name*="[description]"]').val(lastEntry.find('input[name*="[description]"]').val());
        newEntry.find('.debit-input').val(lastEntry.find('.debit-input').val());
        newEntry.find('.credit-input').val(lastEntry.find('.credit-input').val());
        
        calculateTotals();
    }
}

function clearNewEntries() {
    // Keep only original entries
    $('.entry-row').slice(originalEntries.length).remove();
    calculateTotals();
}

function loadOriginal() {
    if (confirm('This will restore the original journal entries. Any changes will be lost. Continue?')) {
        loadExistingEntries();
        calculateTotals();
        updateValidation();
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}
</script>
@stop
