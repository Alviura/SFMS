@extends('layouts.responsive-dashboard')

@section('title', 'Trial Balance')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Trial Balance</h2>
            <p class="text-muted mb-0">
                Verify that total debits equal total credits across all accounts
                @if(request('as_of_date'))
                    • As of {{ \Carbon\Carbon::parse(request('as_of_date'))->format('F j, Y') }}
                @endif
            </p>
        </div>
        <div class="btn-group">
            <a href="{{ route('ledgers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Ledger
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportTrialBalance('pdf')">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF Report
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportTrialBalance('excel')">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel Spreadsheet
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="printTrialBalance()">
                        <i class="fas fa-print text-info me-2"></i>Print Report
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('ledgers.trial-balance') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">As of Date</label>
                    <input type="date" name="as_of_date" class="form-control" 
                           value="{{ request('as_of_date', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Account Type</label>
                    <select name="account_type" class="form-select">
                        <option value="">All Account Types</option>
                        <option value="assets" {{ request('account_type') == 'assets' ? 'selected' : '' }}>Assets</option>
                        <option value="liabilities" {{ request('account_type') == 'liabilities' ? 'selected' : '' }}>Liabilities</option>
                        <option value="equity" {{ request('account_type') == 'equity' ? 'selected' : '' }}>Equity</option>
                        <option value="revenue" {{ request('account_type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
                        <option value="expenses" {{ request('account_type') == 'expenses' ? 'selected' : '' }}>Expenses</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Entries</option>
                        <option value="posted" {{ request('status') == 'posted' ? 'selected' : '' }}>Posted Only</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Including Drafts</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Include Zero Balances</label>
                    <select name="include_zeros" class="form-select">
                        <option value="0" {{ request('include_zeros', '0') == '0' ? 'selected' : '' }}>Hide Zero Balances</option>
                        <option value="1" {{ request('include_zeros') == '1' ? 'selected' : '' }}>Show All Accounts</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-balance-scale me-2"></i>Generate Trial Balance
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Balance Status Card -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-plus-circle fa-2x text-success mb-2"></i>
                    <h3 class="mb-1">KSh {{ number_format($totalDebits ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0">Total Debits</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-minus-circle fa-2x text-primary mb-2"></i>
                    <h3 class="mb-1">KSh {{ number_format($totalCredits ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0">Total Credits</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    @php $difference = abs(($totalDebits ?? 0) - ($totalCredits ?? 0)); @endphp
                    <i class="fas fa-balance-scale fa-2x {{ $difference < 0.01 ? 'text-success' : 'text-danger' }} mb-2"></i>
                    <h3 class="mb-1 {{ $difference < 0.01 ? 'text-success' : 'text-danger' }}">
                        KSh {{ number_format($difference, 2) }}
                    </h3>
                    <p class="text-muted mb-0">Difference</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    @php $isBalanced = $difference < 0.01; @endphp
                    <i class="fas {{ $isBalanced ? 'fa-check-circle text-success' : 'fa-exclamation-triangle text-danger' }} fa-2x mb-2"></i>
                    <h3 class="mb-1 {{ $isBalanced ? 'text-success' : 'text-danger' }}">
                        {{ $isBalanced ? 'Balanced' : 'Out of Balance' }}
                    </h3>
                    <p class="text-muted mb-0">Status</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Trial Balance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-balance-scale text-primary me-2"></i>Trial Balance Report
                </h5>
                <div class="btn-group">
                    <button class="btn btn-outline-info btn-sm" onclick="toggleDetails()">
                        <i class="fas fa-eye me-2"></i><span id="toggle-text">Show Details</span>
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="expandAll()">
                        <i class="fas fa-expand-arrows-alt me-2"></i>Expand All
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="collapseAll()">
                        <i class="fas fa-compress-arrows-alt me-2"></i>Collapse All
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if(isset($trialBalanceData) && !empty($trialBalanceData))
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="trial-balance-table">
                        <thead class="table-light">
                            <tr>
                                <th>Account Code</th>
                                <th>Account Name</th>
                                <th>Account Type</th>
                                <th class="text-end">Debit Balance</th>
                                <th class="text-end">Credit Balance</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(['assets', 'liabilities', 'equity', 'revenue', 'expenses'] as $type)
                                @php $typeAccounts = collect($trialBalanceData)->where('account_type', $type)->filter(function($account) {
                                    return request('include_zeros', '0') == '1' || abs($account->debit_balance + $account->credit_balance) > 0.01;
                                }); @endphp
                                
                                @if($typeAccounts->count() > 0)
                                    <!-- Account Type Header -->
                                    <tr class="table-secondary account-type-header" data-type="{{ $type }}">
                                        <td colspan="6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fas fa-chevron-down toggle-icon me-2" style="cursor: pointer;"></i>
                                                    <strong class="text-uppercase">{{ $type }}</strong>
                                                    <small class="text-muted ms-2">({{ $typeAccounts->count() }} accounts)</small>
                                                </div>
                                                <div>
                                                    @php
                                                        $typeDebits = $typeAccounts->sum('debit_balance');
                                                        $typeCredits = $typeAccounts->sum('credit_balance');
                                                    @endphp
                                                    <span class="me-3">Debits: <strong class="text-success">KSh {{ number_format($typeDebits, 2) }}</strong></span>
                                                    <span>Credits: <strong class="text-primary">KSh {{ number_format($typeCredits, 2) }}</strong></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    @foreach($typeAccounts->sortBy('account_code') as $account)
                                        <tr class="account-row" data-type="{{ $type }}" style="display: table-row;">
                                            <td>
                                                <code class="bg-light px-2 py-1">{{ $account->account_code }}</code>
                                            </td>
                                            <td>
                                                <div>
                                                    {{ $account->account_name }}
                                                    @if($account->parent)
                                                        <br><small class="text-muted">Sub-account of: {{ $account->parent->account_name }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ ucfirst($account->account_type) }}</span>
                                                @if(!$account->is_active)
                                                    <br><small class="badge bg-warning">Inactive</small>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($account->debit_balance > 0)
                                                    <span class="text-success fw-medium">KSh {{ number_format($account->debit_balance, 2) }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                @if($account->credit_balance > 0)
                                                    <span class="text-primary fw-medium">KSh {{ number_format($account->credit_balance, 2) }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('ledgers.index', ['account_id' => $account->id]) }}" 
                                                       class="btn btn-outline-primary btn-sm" title="View Ledger">
                                                        <i class="fas fa-book"></i>
                                                    </a>
                                                    <a href="{{ route('chart-of-accounts.show', $account) }}" 
                                                       class="btn btn-outline-secondary btn-sm" title="Account Details">
                                                        <i class="fas fa-info"></i>
                                                    </a>
                                                    <button class="btn btn-outline-info btn-sm account-details-btn" 
                                                            title="Quick Details" data-account-id="{{ $account->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <!-- Hidden details row -->
                                        <tr class="account-details-row" id="details-{{ $account->id }}" style="display: none;">
                                            <td colspan="6">
                                                <div class="p-3 bg-light">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <h6 class="text-primary">Account Information</h6>
                                                            <dl class="row small">
                                                                <dt class="col-sm-5">Opening Balance:</dt>
                                                                <dd class="col-sm-7">KSh {{ number_format($account->opening_balance ?? 0, 2) }}</dd>
                                                                
                                                                <dt class="col-sm-5">Normal Balance:</dt>
                                                                <dd class="col-sm-7">{{ ucfirst($account->normal_balance) }}</dd>
                                                                
                                                                <dt class="col-sm-5">Created:</dt>
                                                                <dd class="col-sm-7">{{ $account->created_at->format('M j, Y') }}</dd>
                                                            </dl>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="text-success">Transaction Summary</h6>
                                                            <dl class="row small">
                                                                <dt class="col-sm-6">Total Debits:</dt>
                                                                <dd class="col-sm-6">KSh {{ number_format($account->total_debits ?? 0, 2) }}</dd>
                                                                
                                                                <dt class="col-sm-6">Total Credits:</dt>
                                                                <dd class="col-sm-6">KSh {{ number_format($account->total_credits ?? 0, 2) }}</dd>
                                                                
                                                                <dt class="col-sm-6">Transactions:</dt>
                                                                <dd class="col-sm-6">{{ $account->transaction_count ?? 0 }}</dd>
                                                            </dl>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="text-info">Quick Actions</h6>
                                                            <div class="d-grid gap-1">
                                                                <a href="{{ route('journals.create', ['account_id' => $account->id]) }}" 
                                                                   class="btn btn-outline-success btn-sm">
                                                                    <i class="fas fa-plus me-2"></i>New Transaction
                                                                </a>
                                                                <a href="{{ route('ledgers.index', ['account_id' => $account->id]) }}" 
                                                                   class="btn btn-outline-primary btn-sm">
                                                                    <i class="fas fa-list me-2"></i>View All Transactions
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <th colspan="3" class="text-end">TOTALS:</th>
                                <th class="text-end">
                                    <span class="text-success fw-bold">KSh {{ number_format($totalDebits ?? 0, 2) }}</span>
                                </th>
                                <th class="text-end">
                                    <span class="text-primary fw-bold">KSh {{ number_format($totalCredits ?? 0, 2) }}</span>
                                </th>
                                <th class="text-center">
                                    @if($difference < 0.01)
                                        <i class="fas fa-check-circle text-success" title="Balanced"></i>
                                    @else
                                        <i class="fas fa-exclamation-triangle text-danger" title="Out of Balance"></i>
                                    @endif
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-balance-scale fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Trial Balance Data</h5>
                    <p class="text-muted mb-4">
                        No accounts with balances found for the selected criteria.
                    </p>
                    <div class="btn-group">
                        <a href="{{ route('chart-of-accounts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Accounts
                        </a>
                        <a href="{{ route('journals.create') }}" class="btn btn-outline-success">
                            <i class="fas fa-edit me-2"></i>Record Transactions
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Balance Analysis -->
    @if(isset($trialBalanceData) && !empty($trialBalanceData))
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>Account Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @foreach(['assets', 'liabilities', 'equity', 'revenue', 'expenses'] as $type)
                        @php 
                            $typeAccounts = collect($trialBalanceData)->where('account_type', $type);
                            $typeCount = $typeAccounts->count();
                            $typeBalance = $typeAccounts->sum(function($account) {
                                return max($account->debit_balance, $account->credit_balance);
                            });
                        @endphp
                        @if($typeCount > 0)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="badge bg-light text-dark me-2">{{ ucfirst($type) }}</span>
                                <small class="text-muted">{{ $typeCount }} accounts</small>
                            </div>
                            <span class="fw-medium">KSh {{ number_format($typeBalance, 0) }}</span>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>Balance Validation
                    </h6>
                </div>
                <div class="card-body">
                    @if($difference < 0.01)
                        <div class="alert alert-success py-2">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Trial Balance is in Balance!</strong><br>
                            <small>Total debits equal total credits. Your books are mathematically correct.</small>
                        </div>
                    @else
                        <div class="alert alert-danger py-2">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Trial Balance is Out of Balance!</strong><br>
                            <small>Difference of KSh {{ number_format($difference, 2) }} detected. Please review your journal entries.</small>
                        </div>
                    @endif
                    
                    <div class="small">
                        <div class="row">
                            <div class="col-6">
                                <strong class="text-success">Assets + Expenses:</strong><br>
                                KSh {{ number_format(collect($trialBalanceData)->whereIn('account_type', ['assets', 'expenses'])->sum('debit_balance'), 2) }}
                            </div>
                            <div class="col-6">
                                <strong class="text-primary">Liabilities + Equity + Revenue:</strong><br>
                                KSh {{ number_format(collect($trialBalanceData)->whereIn('account_type', ['liabilities', 'equity', 'revenue'])->sum('credit_balance'), 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
let detailsVisible = false;

function exportTrialBalance(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    window.location.href = '{{ route("ledgers.trial-balance") }}?' + params.toString();
}

function printTrialBalance() {
    window.print();
}

function toggleDetails() {
    detailsVisible = !detailsVisible;
    document.getElementById('toggle-text').textContent = detailsVisible ? 'Hide Details' : 'Show Details';
    
    const detailRows = document.querySelectorAll('.account-details-row');
    detailRows.forEach(row => {
        row.style.display = detailsVisible ? 'table-row' : 'none';
    });
}

function expandAll() {
    const accountRows = document.querySelectorAll('.account-row');
    const toggleIcons = document.querySelectorAll('.toggle-icon');
    
    accountRows.forEach(row => row.style.display = 'table-row');
    toggleIcons.forEach(icon => {
        icon.classList.remove('fa-chevron-right');
        icon.classList.add('fa-chevron-down');
    });
}

function collapseAll() {
    const accountRows = document.querySelectorAll('.account-row');
    const toggleIcons = document.querySelectorAll('.toggle-icon');
    
    accountRows.forEach(row => row.style.display = 'none');
    toggleIcons.forEach(icon => {
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-right');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Account type toggle functionality
    document.querySelectorAll('.account-type-header').forEach(header => {
        header.addEventListener('click', function() {
            const type = this.dataset.type;
            const icon = this.querySelector('.toggle-icon');
            const accountRows = document.querySelectorAll(`.account-row[data-type="${type}"]`);
            
            const isVisible = accountRows[0].style.display !== 'none';
            
            accountRows.forEach(row => {
                row.style.display = isVisible ? 'none' : 'table-row';
            });
            
            icon.classList.toggle('fa-chevron-down');
            icon.classList.toggle('fa-chevron-right');
        });
    });
    
    // Account details toggle
    document.querySelectorAll('.account-details-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const accountId = this.dataset.accountId;
            const detailsRow = document.getElementById(`details-${accountId}`);
            
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
                this.querySelector('i').classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                detailsRow.style.display = 'none';
                this.querySelector('i').classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
.account-type-header {
    cursor: pointer;
}
.account-type-header:hover {
    background-color: #e2e6ea !important;
}
.toggle-icon {
    transition: transform 0.2s ease;
}
@media print {
    .btn, .card-header .btn-group {
        display: none !important;
    }
    .table-responsive {
        overflow: visible !important;
    }
    .account-details-row {
        display: none !important;
    }
}
</style>
@endpush
@endsection
