@extends('layouts.responsive-dashboard')

@section('title', 'Account Ledger Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">
                Account Ledger: {{ $account->account_code ?? '' }} - {{ $account->account_name ?? '' }}
            </h2>
            <p class="text-muted mb-0">
                Detailed transaction history with running balances
                @if(request('period'))
                    • {{ ucfirst(request('period')) }} Period
                @endif
            </p>
        </div>
        <div class="btn-group">
            <a href="{{ route('chart-of-accounts.show', $account) }}" class="btn btn-outline-info">
                <i class="fas fa-info-circle me-2"></i>Account Details
            </a>
            <a href="{{ route('journals.create', ['account_id' => $account->id]) }}" class="btn btn-outline-success">
                <i class="fas fa-plus me-2"></i>New Transaction
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportLedger('pdf')">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF Report
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportLedger('excel')">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel Spreadsheet
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="printLedger()">
                        <i class="fas fa-print text-info me-2"></i>Print Ledger
                    </a></li>
                </ul>
            </div>
            <a href="{{ route('ledgers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Ledger
            </a>
        </div>
    </div>

    <!-- Account Summary Card -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                                <h4 class="mb-1">{{ $account->account_code }}</h4>
                                <p class="text-muted mb-0">Account Code</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-2">{{ $account->account_name }}</h5>
                            <div class="mb-2">
                                <span class="badge bg-light text-dark me-2">{{ ucfirst($account->account_type) }}</span>
                                <span class="badge bg-{{ $account->is_active ? 'success' : 'secondary' }}">
                                    {{ $account->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            @if($account->description)
                                <p class="text-muted mb-2">{{ $account->description }}</p>
                            @endif
                            @if($account->parent)
                                <p class="text-muted mb-0">
                                    <i class="fas fa-level-up-alt me-1"></i>
                                    Parent: <a href="{{ route('ledgers.show', $account->parent) }}">{{ $account->parent->account_name }}</a>
                                </p>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                @php $currentBalance = $account->current_balance ?? 0; @endphp
                                <h4 class="mb-1 {{ $currentBalance >= 0 ? 'text-success' : 'text-danger' }}">
                                    KSh {{ number_format(abs($currentBalance), 2) }}
                                </h4>
                                <p class="text-muted mb-0">
                                    {{ $currentBalance >= 0 ? 'Debit' : 'Credit' }} Balance
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Quick Stats</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-sm-7">Opening Balance:</dt>
                        <dd class="col-sm-5">KSh {{ number_format($account->opening_balance ?? 0, 2) }}</dd>

                        <dt class="col-sm-7">Total Debits:</dt>
                        <dd class="col-sm-5 text-success">KSh {{ number_format($totalDebits ?? 0, 2) }}</dd>

                        <dt class="col-sm-7">Total Credits:</dt>
                        <dd class="col-sm-5 text-primary">KSh {{ number_format($totalCredits ?? 0, 2) }}</dd>

                        <dt class="col-sm-7">Transactions:</dt>
                        <dd class="col-sm-5">{{ $transactionCount ?? 0 }}</dd>

                        <dt class="col-sm-7">Last Activity:</dt>
                        <dd class="col-sm-5">
                            @if(isset($lastTransactionDate))
                                {{ $lastTransactionDate->format('M j, Y') }}
                            @else
                                None
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('ledgers.show', $account) }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Period</label>
                    <select name="period" class="form-select">
                        <option value="all" {{ request('period', 'all') == 'all' ? 'selected' : '' }}>All Time</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="this_week" {{ request('period') == 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ request('period') == 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="this_quarter" {{ request('period') == 'this_quarter' ? 'selected' : '' }}>This Quarter</option>
                        <option value="this_year" {{ request('period') == 'this_year' ? 'selected' : '' }}>This Year</option>
                        <option value="custom" {{ request('period') == 'custom' ? 'selected' : '' }}>Custom Range</option>
                    </select>
                </div>
                <div class="col-md-2" id="start-date-field" style="{{ request('period') == 'custom' ? '' : 'display: none;' }}">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" 
                           value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2" id="end-date-field" style="{{ request('period') == 'custom' ? '' : 'display: none;' }}">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" 
                           value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Entries</option>
                        <option value="posted" {{ request('status') == 'posted' ? 'selected' : '' }}>Posted Only</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Including Drafts</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Amount Filter</label>
                    <select name="amount_filter" class="form-select">
                        <option value="">All Amounts</option>
                        <option value="debits" {{ request('amount_filter') == 'debits' ? 'selected' : '' }}>Debits Only</option>
                        <option value="credits" {{ request('amount_filter') == 'credits' ? 'selected' : '' }}>Credits Only</option>
                        <option value="large" {{ request('amount_filter') == 'large' ? 'selected' : '' }}>Large Amounts (&gt; 10K)</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Ledger Entries -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list text-primary me-2"></i>Transaction History
                </h5>
                <div class="btn-group">
                    <button class="btn btn-outline-info btn-sm" onclick="toggleAmountColumns()">
                        <i class="fas fa-columns me-2"></i><span id="column-toggle-text">Combined View</span>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="showBalanceAnalysis()">
                        <i class="fas fa-chart-line me-2"></i>Balance Analysis
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if(isset($ledgerEntries) && $ledgerEntries->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="ledger-table">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Description</th>
                                <th class="debit-column">Debit</th>
                                <th class="credit-column">Credit</th>
                                <th class="amount-column" style="display: none;">Amount</th>
                                <th>Running Balance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $runningBalance = $account->opening_balance ?? 0;
                                $normalBalanceType = in_array($account->account_type, ['assets', 'expenses']) ? 'debit' : 'credit';
                            @endphp
                            
                            <!-- Opening Balance Row -->
                            @if(($account->opening_balance ?? 0) != 0)
                            <tr class="table-secondary">
                                <td><em>Opening</em></td>
                                <td><span class="badge bg-secondary">Opening Balance</span></td>
                                <td><strong>Beginning balance</strong></td>
                                <td class="debit-column">
                                    @if($account->opening_balance > 0 && $normalBalanceType == 'debit')
                                        <span class="text-success fw-medium">KSh {{ number_format($account->opening_balance, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="credit-column">
                                    @if($account->opening_balance > 0 && $normalBalanceType == 'credit')
                                        <span class="text-primary fw-medium">KSh {{ number_format($account->opening_balance, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="amount-column" style="display: none;">
                                    <span class="text-info fw-medium">KSh {{ number_format($account->opening_balance, 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-info">KSh {{ number_format($runningBalance, 2) }}</span>
                                </td>
                                <td>—</td>
                            </tr>
                            @endif

                            @foreach($ledgerEntries as $entry)
                                @php
                                    $isDebit = $entry->debit_amount > 0;
                                    $amount = $isDebit ? $entry->debit_amount : $entry->credit_amount;
                                    
                                    // Calculate running balance
                                    if ($normalBalanceType == 'debit') {
                                        $runningBalance += $entry->debit_amount - $entry->credit_amount;
                                    } else {
                                        $runningBalance += $entry->credit_amount - $entry->debit_amount;
                                    }
                                    
                                    $balanceColor = $runningBalance >= 0 ? 'text-success' : 'text-danger';
                                @endphp
                                <tr class="{{ $entry->journal->status == 'draft' ? 'table-warning' : '' }}">
                                    <td>
                                        <div>
                                            {{ $entry->journal->transaction_date->format('M j, Y') }}
                                            <br><small class="text-muted">{{ $entry->journal->transaction_date->format('g:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('journals.show', $entry->journal) }}" class="text-decoration-none">
                                            {{ $entry->journal->reference_number ?? 'JE-' . $entry->journal->id }}
                                        </a>
                                        @if($entry->journal->status == 'draft')
                                            <br><small class="badge bg-warning">Draft</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            {{ $entry->description ?? $entry->journal->description }}
                                            @if($entry->reference)
                                                <br><small class="text-muted">Ref: {{ $entry->reference }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="debit-column">
                                        @if($entry->debit_amount > 0)
                                            <span class="text-success fw-medium">KSh {{ number_format($entry->debit_amount, 2) }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="credit-column">
                                        @if($entry->credit_amount > 0)
                                            <span class="text-primary fw-medium">KSh {{ number_format($entry->credit_amount, 2) }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="amount-column" style="display: none;">
                                        <span class="{{ $isDebit ? 'text-success' : 'text-primary' }} fw-medium">
                                            {{ $isDebit ? '+' : '-' }}KSh {{ number_format($amount, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold {{ $balanceColor }}">
                                            KSh {{ number_format(abs($runningBalance), 2) }}
                                            <small class="text-muted">{{ $runningBalance >= 0 ? 'Dr' : 'Cr' }}</small>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('journals.show', $entry->journal) }}" 
                                               class="btn btn-outline-primary btn-sm" title="View Journal Entry">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($entry->journal->status == 'draft')
                                            <a href="{{ route('journals.edit', $entry->journal) }}" 
                                               class="btn btn-outline-secondary btn-sm" title="Edit Entry">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                            <button class="btn btn-outline-info btn-sm" 
                                                    onclick="showTransactionDetails({{ $entry->id }})" title="Quick Details">
                                                <i class="fas fa-info"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Closing Balance Row -->
                            <tr class="table-primary border-top-2">
                                <td><strong>Closing</strong></td>
                                <td><span class="badge bg-primary">Closing Balance</span></td>
                                <td><strong>Period ending balance</strong></td>
                                <td class="debit-column">
                                    @if($runningBalance >= 0 && $normalBalanceType == 'debit')
                                        <span class="text-success fw-bold">KSh {{ number_format($runningBalance, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="credit-column">
                                    @if($runningBalance < 0 && $normalBalanceType == 'credit')
                                        <span class="text-primary fw-bold">KSh {{ number_format(abs($runningBalance), 2) }}</span>
                                    @elseif($runningBalance >= 0 && $normalBalanceType == 'credit')
                                        <span class="text-primary fw-bold">KSh {{ number_format($runningBalance, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="amount-column" style="display: none;">
                                    <span class="text-dark fw-bold">KSh {{ number_format(abs($runningBalance), 2) }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold {{ $balanceColor }}">
                                        KSh {{ number_format(abs($runningBalance), 2) }}
                                        <small>{{ $runningBalance >= 0 ? 'Dr' : 'Cr' }}</small>
                                    </span>
                                </td>
                                <td>—</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($ledgerEntries, 'links'))
                    <div class="card-footer bg-white">
                        {{ $ledgerEntries->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Transactions Found</h5>
                    <p class="text-muted mb-4">
                        This account has no transactions for the selected period.
                    </p>
                    <a href="{{ route('journals.create', ['account_id' => $account->id]) }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Record First Transaction
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="transaction-details">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Balance Analysis Modal -->
<div class="modal fade" id="balanceAnalysisModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Balance Analysis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Balance Trend</h6>
                        <canvas id="balanceChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success">Transaction Volume</h6>
                        <dl class="row">
                            <dt class="col-sm-6">Total Debits:</dt>
                            <dd class="col-sm-6">KSh {{ number_format($totalDebits ?? 0, 2) }}</dd>
                            
                            <dt class="col-sm-6">Total Credits:</dt>
                            <dd class="col-sm-6">KSh {{ number_format($totalCredits ?? 0, 2) }}</dd>
                            
                            <dt class="col-sm-6">Net Change:</dt>
                            <dd class="col-sm-6">KSh {{ number_format(($totalDebits ?? 0) - ($totalCredits ?? 0), 2) }}</dd>
                            
                            <dt class="col-sm-6">Average Transaction:</dt>
                            <dd class="col-sm-6">KSh {{ isset($transactionCount) && $transactionCount > 0 ? number_format((($totalDebits ?? 0) + ($totalCredits ?? 0)) / $transactionCount, 2) : '0.00' }}</dd>
                            
                            <dt class="col-sm-6">Largest Debit:</dt>
                            <dd class="col-sm-6">KSh {{ number_format($largestDebit ?? 0, 2) }}</dd>
                            
                            <dt class="col-sm-6">Largest Credit:</dt>
                            <dd class="col-sm-6">KSh {{ number_format($largestCredit ?? 0, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let combinedView = false;

function exportLedger(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    window.location.href = '{{ route("ledgers.show", $account) }}?' + params.toString();
}

function printLedger() {
    window.print();
}

function toggleAmountColumns() {
    combinedView = !combinedView;
    const debitColumns = document.querySelectorAll('.debit-column');
    const creditColumns = document.querySelectorAll('.credit-column');
    const amountColumns = document.querySelectorAll('.amount-column');
    const toggleText = document.getElementById('column-toggle-text');
    
    debitColumns.forEach(col => col.style.display = combinedView ? 'none' : '');
    creditColumns.forEach(col => col.style.display = combinedView ? 'none' : '');
    amountColumns.forEach(col => col.style.display = combinedView ? '' : 'none');
    
    toggleText.textContent = combinedView ? 'Split View' : 'Combined View';
}

function showTransactionDetails(entryId) {
    // This would fetch and display transaction details
    document.getElementById('transaction-details').innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
    
    // Simulate loading transaction details
    setTimeout(() => {
        document.getElementById('transaction-details').innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Transaction details would be loaded here via AJAX call.
            </div>
        `;
    }, 1000);
}

function showBalanceAnalysis() {
    new bootstrap.Modal(document.getElementById('balanceAnalysisModal')).show();
    // Initialize chart here if Chart.js is available
}

document.addEventListener('DOMContentLoaded', function() {
    // Show/hide custom date fields
    const periodSelect = document.querySelector('select[name="period"]');
    const startDateField = document.getElementById('start-date-field');
    const endDateField = document.getElementById('end-date-field');
    
    if (periodSelect) {
        periodSelect.addEventListener('change', function() {
            if (this.value === 'custom') {
                startDateField.style.display = 'block';
                endDateField.style.display = 'block';
            } else {
                startDateField.style.display = 'none';
                endDateField.style.display = 'none';
            }
        });
    }
});
</script>
@endpush

@push('styles')
<style>
@media print {
    .btn, .card-header .btn-group, .pagination {
        display: none !important;
    }
    .table-responsive {
        overflow: visible !important;
    }
}
.border-top-2 {
    border-top: 2px solid !important;
}
</style>
@endpush
@endsection
