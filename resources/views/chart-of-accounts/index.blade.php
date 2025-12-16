@extends('layouts.dashboard')

@section('title', 'Chart of Accounts')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-tree mr-2"></i>Chart of Accounts</h1>
            <p class="text-muted mb-0">Manage your farm's accounting structure and financial categories</p>
        </div>
        <div>
            <a href="{{ route('chart-of-accounts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Account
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
                    <i class="fas fa-chart-tree"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Accounts</span>
                    <span class="info-box-number">{{ $totalAccounts ?? '48' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last month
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
                    <span class="info-box-text">Asset Accounts</span>
                    <span class="info-box-number">{{ $assetAccounts ?? '18' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 5%
                        </span>
                        vs last month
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
                    <span class="info-box-text">Liability Accounts</span>
                    <span class="info-box-number">{{ $liabilityAccounts ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 35%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> 2
                        </span>
                        from last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Revenue Accounts</span>
                    <span class="info-box-number">{{ $revenueAccounts ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Active
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Chart of Accounts Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Account Structure
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="account_type_filter">
                                <option value="">All Types</option>
                                <option value="assets" {{ request('account_type') == 'assets' ? 'selected' : '' }}>Assets</option>
                                <option value="liabilities" {{ request('account_type') == 'liabilities' ? 'selected' : '' }}>Liabilities</option>
                                <option value="equity" {{ request('account_type') == 'equity' ? 'selected' : '' }}>Equity</option>
                                <option value="revenue" {{ request('account_type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
                                <option value="expenses" {{ request('account_type') == 'expenses' ? 'selected' : '' }}>Expenses</option>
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
                                    <th>Parent Account</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accounts ?? [] as $account)
                                <tr class="{{ $account->parent_id ?? false ? 'table-light' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-{{ $account->parent_id ?? false ? 'level-up-alt' : 'chart-tree' }} text-white" {{ $account->parent_id ?? false ? 'style=transform:rotate(90deg)' : '' }}></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">
                                                    @if($account->parent_id ?? false)
                                                        <span class="text-muted mr-1">└─</span>
                                                    @endif
                                                    {{ $account->account_name ?? 'Cash Account' }}
                                                </div>
                                                <small class="text-muted">
                                                    <code class="bg-light px-1 py-0 rounded">{{ $account->account_code ?? '1001' }}</code>
                                                    @if($account->description ?? false)
                                                        - {{ Str::limit($account->description ?? 'Primary cash account for daily operations', 30) }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $account->account_type ?? 'assets';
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
                                        @if($account->parent ?? null)
                                            <div>
                                                <div class="font-weight-bold">{{ $account->parent->account_name ?? 'Current Assets' }}</div>
                                                <small class="text-muted">{{ $account->parent->account_code ?? '1000' }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">Root Account</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php $balance = $account->current_balance ?? rand(-50000, 150000); @endphp
                                        <div>
                                            <div class="font-weight-bold text-{{ $balance >= 0 ? 'success' : 'danger' }}">
                                                KSh {{ number_format(abs($balance), 0) }}
                                            </div>
                                            <small class="text-muted">{{ $balance >= 0 ? 'Debit' : 'Credit' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php $status = $account->is_active ?? true; @endphp
                                        <span class="badge badge-{{ $status ? 'success' : 'secondary' }}">
                                            {{ $status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $account->updated_at ? $account->updated_at->format('M d, Y') : date('M d, Y') }}</div>
                                            <small class="text-muted">{{ $account->updated_at ? $account->updated_at->format('H:i A') : date('H:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('chart-of-accounts.show', $account->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('chart-of-accounts.edit', $account->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('journals.create', ['account_id' => $account->id ?? 1]) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                            @if(($account->children ?? collect())->count() == 0)
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $account->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-chart-tree fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Accounts Found</h5>
                                            <p class="text-muted">Start by creating your chart of accounts structure for financial management.</p>
                                            <a href="{{ route('chart-of-accounts.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Create First Account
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportAccounts()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printChart()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($accounts ?? []) }} accounts
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Account Structure Tree -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-sitemap mr-1"></i>
                        Account Hierarchy
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="account-tree bg-light rounded p-4 text-center" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                        <div>
                            <i class="fas fa-sitemap fa-3x text-muted mb-3"></i>
                            <h6>Account Hierarchy</h6>
                            <p class="text-muted mb-3">Visual representation of account structure</p>
                            <div class="d-flex justify-content-center">
                                <div class="mr-3">
                                    <span class="badge badge-success">{{ $assetAccounts ?? '18' }}</span>
                                    <small class="text-muted ml-1">Assets</small>
                                </div>
                                <div>
                                    <span class="badge badge-warning">{{ $liabilityAccounts ?? '8' }}</span>
                                    <small class="text-muted ml-1">Liabilities</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Account Balance Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>
                        Balance Summary
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="balance-summary">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Total Assets</div>
                                <div class="text-muted small">Current & Fixed Assets</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <small class="text-muted">KSh 2.5M</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Total Liabilities</div>
                                <div class="text-muted small">Short & Long Term</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 40%"></div>
                                </div>
                                <small class="text-muted">KSh 800K</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Net Equity</div>
                                <div class="text-muted small">Owner's Equity</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 70%"></div>
                                </div>
                                <small class="text-muted">KSh 1.7M</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-eye mr-1"></i>View Full Report
                    </button>
                </div>
            </div>
            <!-- /.card -->

            <!-- Financial Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Account Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $assetAccounts ?? '18' }}</h5>
                                <span class="description-text text-success">ASSETS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $liabilityAccounts ?? '8' }}</h5>
                                <span class="description-text text-warning">LIABILITIES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $revenueAccounts ?? '12' }}</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $totalAccounts ?? '48' }}</h5>
                                <span class="description-text">TOTAL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.account-tree {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Quick actions
function confirmDelete(accountId) {
    if (confirm('Are you sure you want to delete this account? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/chart-of-accounts/' + accountId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportAccounts() {
    const baseUrl = '{{ route("chart-of-accounts.index") }}';
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.href = baseUrl + '?' + params.toString();
}

function printChart() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="account_type_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('account_type', this.value);
    } else {
        params.delete('account_type');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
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
</script>
@stop
