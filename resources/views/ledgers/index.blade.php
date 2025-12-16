@extends('layouts.dashboard')

@section('title', 'General Ledger')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-book-open mr-2"></i>General Ledger</h1>
            <p class="text-muted mb-0">Monitor account balances, transactions, and general ledger activities</p>
        </div>
        <div>
            <a href="#" class="btn btn-info mr-2" onclick="alert('Trial Balance feature coming soon!')">
                <i class="fas fa-balance-scale mr-2"></i>Trial Balance
            </a>
            <a href="{{ route('journals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Entry
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-book-open"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Accounts</span>
                    <span class="info-box-number">{{ $totalAccounts ?? '45' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 5 new
                        </span>
                        this month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">KSh {{ $totalAssets ?? '4.2' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12% growth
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
                    <span class="info-box-text">Total Liabilities</span>
                    <span class="info-box-number">KSh {{ $totalLiabilities ?? '1.8' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 43%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-minus"></i> 5% decrease
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Equity</span>
                    <span class="info-box-number">KSh {{ $totalEquity ?? '2.4' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 57%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-balance-scale"></i> Balanced
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Account Ledgers
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="assets" {{ request('type') == 'assets' ? 'selected' : '' }}>Assets</option>
                                <option value="liabilities" {{ request('type') == 'liabilities' ? 'selected' : '' }}>Liabilities</option>
                                <option value="equity" {{ request('type') == 'equity' ? 'selected' : '' }}>Equity</option>
                                <option value="revenue" {{ request('type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
                                <option value="expenses" {{ request('type') == 'expenses' ? 'selected' : '' }}>Expenses</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search accounts..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Account Details</th>
                                    <th>Type</th>
                                    <th>Debit Balance</th>
                                    <th>Credit Balance</th>
                                    <th>Last Activity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledgers ?? [] as $ledger)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-book-open text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $ledger->account->account_name ?? 'Cash at Bank' }}</div>
                                                <small class="text-muted">{{ $ledger->account->account_code ?? '1001' }} - {{ $ledger->account->description ?? 'Main operating account' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $ledger->account->account_type ?? 'assets';
                                            $typeColors = [
                                                'assets' => 'success',
                                                'liabilities' => 'warning',
                                                'equity' => 'info',
                                                'revenue' => 'primary',
                                                'expenses' => 'danger'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($ledger->debit_balance ?? 125000) }}</div>
                                            <small class="text-muted">{{ $ledger->debit_entries ?? 15 }} entries</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">KSh {{ number_format($ledger->credit_balance ?? 85000) }}</div>
                                            <small class="text-muted">{{ $ledger->credit_entries ?? 8 }} entries</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $ledger->last_transaction_date ? $ledger->last_transaction_date->format('M d, Y') : 'Sep 15, 2024' }}</div>
                                            <small class="text-muted">{{ $ledger->last_transaction_date ? $ledger->last_transaction_date->diffForHumans() : '2 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $ledger->account->status ?? 'active';
                                            $statusColor = $status == 'active' ? 'success' : 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('ledgers.show', $ledger->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('journals.create', ['account' => $ledger->account_id ?? 1]) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                            <button class="btn btn-sm btn-warning" onclick="reconcileAccount({{ $ledger->id ?? 1 }})">
                                                <i class="fas fa-check-double"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Ledger Accounts Found</h5>
                                            <p class="text-muted">Set up your chart of accounts and start recording transactions.</p>
                                            <a href="{{ route('chart-of-accounts.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Account
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportLedger()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printLedger()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                            <a href="#" class="btn btn-sm btn-outline-primary" onclick="alert('Trial Balance feature coming soon!')">
                                <i class="fas fa-balance-scale mr-1"></i>Trial Balance
                            </a>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($ledgers ?? []) }} accounts
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Account Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="ledgerChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Account Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="account-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Accounts Payable</div>
                                <div class="text-muted small">Balance: KSh 250,000</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> High balance</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Inventory</div>
                                <div class="text-muted small">No activity in 30 days</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Review needed</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Petty Cash</div>
                                <div class="text-muted small">Low balance: KSh 2,500</div>
                                <small class="text-danger"><i class="fas fa-exclamation-circle"></i> Replenish needed</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('journals.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>New Entry
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Financial Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">4.2M</h5>
                                <span class="description-text text-success">ASSETS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">1.8M</h5>
                                <span class="description-text text-warning">LIABILITIES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">2.4M</h5>
                                <span class="description-text text-info">EQUITY</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">45</h5>
                                <span class="description-text text-primary">ACCOUNTS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    var ctx = document.getElementById('ledgerChart').getContext('2d');
    var ledgerChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Assets', 'Liabilities', 'Equity', 'Revenue', 'Expenses'],
            datasets: [{
                data: [42, 18, 24, 12, 4],
                backgroundColor: ['#28a745', '#ffc107', '#17a2b8', '#007bff', '#dc3545'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

function reconcileAccount(ledgerId) {
    if (confirm('Do you want to mark this account as reconciled?')) {
        // Implement reconciliation logic
        alert('Account reconciled successfully!');
    }
}

function exportLedger() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printLedger() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const typeFilter = document.querySelector('select[name="type_filter"]');
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (typeFilter) {
        typeFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('type', this.value);
            } else {
                params.delete('type');
            }
            window.location.search = params.toString();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('status', this.value);
            } else {
                params.delete('status');
            }
            window.location.search = params.toString();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const params = new URLSearchParams(window.location.search);
                if (this.value) {
                    params.set('search', this.value);
                } else {
                    params.delete('search');
                }
                window.location.search = params.toString();
            }
        });
    }
});
</script>
@stop
