@extends('layouts.dashboard')

@section('title', 'Account Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar mr-2"></i>Account #{{ $account->account_code }} <small class="text-muted">({{ $account->name }})</small></h1>
            <p class="text-muted mb-0">Account details, balance information and transaction history</p>
        </div>
        <div>
            <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Chart of Accounts
            </a>
            <a href="{{ route('chart-of-accounts.edit', $account) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Account
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Account Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }} elevation-1">
                    <i class="fas fa-{{ $account->type == 'asset' ? 'coins' : ($account->type == 'liability' ? 'credit-card' : ($account->type == 'equity' ? 'balance-scale' : ($account->type == 'income' ? 'arrow-up' : 'arrow-down'))) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Account Type</span>
                    <span class="info-box-number">{{ ucfirst($account->type) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Account classification
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $account->is_active ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $account->is_active ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $account->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $account->is_active ? 'success' : 'danger' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Account status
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
                    <span class="info-box-number">{{ $account->children->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min($account->children->count() * 20, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Child accounts
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $account->current_balance >= 0 ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Balance</span>
                    <span class="info-box-number">
                        KSH {{ number_format(abs($account->current_balance ?? 0), 0) }}
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $account->current_balance >= 0 ? 'success' : 'danger' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Account balance
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Account Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="accountTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-calculator mr-1"></i> Financial Details
                            </a>
                        </li>
                        @if($account->children->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link" id="subaccounts-tab" data-toggle="tab" href="#subaccounts" role="tab" aria-controls="subaccounts" aria-selected="false">
                                <i class="fas fa-sitemap mr-1"></i> Sub-accounts ({{ $account->children->count() }})
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" id="transactions-tab" data-toggle="tab" href="#transactions" role="tab" aria-controls="transactions" aria-selected="false">
                                <i class="fas fa-exchange-alt mr-1"></i> Transactions
                            </a>
                        </li>
                        @if($account->description)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="accountTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Account Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Account Code</th>
                                                <td><span class="badge badge-primary">{{ $account->account_code }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-info"></i>Account Name</th>
                                                <td><strong>{{ $account->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-chart-bar mr-2 text-success"></i>Account Type</th>
                                                <td>
                                                    <span class="badge badge-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}">
                                                        {{ ucfirst($account->type) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-balance-scale mr-2 text-warning"></i>Normal Balance</th>
                                                <td>
                                                    <span class="badge badge-{{ $account->normal_balance == 'debit' ? 'primary' : 'success' }}">
                                                        {{ ucfirst($account->normal_balance ?? 'Debit') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-toggle-on mr-2 text-{{ $account->is_active ? 'success' : 'danger' }}"></i>Status</th>
                                                <td>
                                                    @if($account->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($account->parent)
                                            <tr>
                                                <th><i class="fas fa-level-up-alt mr-2 text-info"></i>Parent Account</th>
                                                <td>
                                                    <a href="{{ route('chart-of-accounts.show', $account->parent) }}" class="text-decoration-none">
                                                        {{ $account->parent->account_code }} - {{ $account->parent->name }}
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($account->sub_type)
                                            <tr>
                                                <th><i class="fas fa-tags mr-2 text-secondary"></i>Sub Type</th>
                                                <td>{{ ucfirst($account->sub_type) }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Details Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calculator mr-2"></i>Financial Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-money-bill mr-2 bg-success"></i>Balance Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Opening Balance:</th>
                                                            <td><strong class="text-primary">KSH {{ number_format($account->opening_balance ?? 0, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Current Balance:</th>
                                                            <td>
                                                                <strong class="text-{{ $account->current_balance >= 0 ? 'success' : 'danger' }}">
                                                                    KSH {{ number_format(abs($account->current_balance ?? 0), 2) }}
                                                                    @if($account->current_balance < 0) (CR) @endif
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Normal Balance:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $account->normal_balance == 'debit' ? 'primary' : 'success' }}">
                                                                    {{ ucfirst($account->normal_balance ?? 'Debit') }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2 bg-info"></i>Account Statistics</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Total Transactions:</th>
                                                            <td><strong>0</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Sub-accounts:</th>
                                                            <td><strong>{{ $account->children->count() }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Account Age:</th>
                                                            <td>{{ $account->created_at->diffForHumans() }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($account->is_bank_reconciliation || $account->bank_account_number)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="card border-warning">
                                                <div class="card-header bg-warning">
                                                    <h6 class="mb-0"><i class="fas fa-university mr-2"></i>Bank Account Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <table class="table table-sm mb-0">
                                                                @if($account->bank_account_number)
                                                                <tr>
                                                                    <th>Account Number:</th>
                                                                    <td><code>{{ $account->bank_account_number }}</code></td>
                                                                </tr>
                                                                @endif
                                                                @if($account->bank_name)
                                                                <tr>
                                                                    <th>Bank Name:</th>
                                                                    <td>{{ $account->bank_name }}</td>
                                                                </tr>
                                                                @endif
                                                                @if($account->bank_branch)
                                                                <tr>
                                                                    <th>Branch:</th>
                                                                    <td>{{ $account->bank_branch }}</td>
                                                                </tr>
                                                                @endif
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="alert alert-info mb-0">
                                                                <h6><i class="fas fa-info-circle mr-2"></i>Bank Reconciliation</h6>
                                                                <p class="mb-0">{{ $account->is_bank_reconciliation ? 'This account requires bank reconciliation.' : 'No bank reconciliation required.' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($account->children->count() > 0)
                        <!-- Sub-accounts Tab -->
                        <div class="tab-pane fade" id="subaccounts" role="tabpanel" aria-labelledby="subaccounts-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sitemap mr-2"></i>Sub-accounts ({{ $account->children->count() }})</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Code</th>
                                                    <th>Account Name</th>
                                                    <th>Current Balance</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($account->children as $subAccount)
                                                <tr>
                                                    <td>
                                                        <span class="badge badge-outline-primary">{{ $subAccount->account_code }}</span>
                                                    </td>
                                                    <td>
                                                        <strong>{{ $subAccount->name }}</strong>
                                                        @if($subAccount->description)
                                                            <br><small class="text-muted">{{ Str::limit($subAccount->description, 40) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($subAccount->current_balance !== null)
                                                            <span class="font-weight-bold text-{{ $subAccount->current_balance < 0 ? 'danger' : 'success' }}">
                                                                KSH {{ number_format(abs($subAccount->current_balance), 2) }}
                                                                @if($subAccount->current_balance < 0) (CR) @endif
                                                            </span>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $subAccount->is_active ? 'success' : 'secondary' }}">
                                                            {{ $subAccount->is_active ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('chart-of-accounts.show', $subAccount) }}" class="btn btn-outline-primary btn-sm" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('chart-of-accounts.edit', $subAccount) }}" class="btn btn-outline-secondary btn-sm" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Transactions Tab -->
                        <div class="tab-pane fade" id="transactions" role="tabpanel" aria-labelledby="transactions-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-exchange-alt mr-2"></i>Transaction History</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-body text-center py-5">
                                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">No Transactions Yet</h6>
                                            <p class="text-muted">Transaction history will appear here once journal entries are created for this account.</p>
                                            <a href="{{ route('journals.create', ['account_id' => $account->id]) }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Transaction
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($account->description)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Account Description</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Additional Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $account->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('chart-of-accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this account? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Account
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Account Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Account Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #{{ $account->type == 'asset' ? '28a745' : ($account->type == 'liability' ? 'ffc107' : ($account->type == 'equity' ? '17a2b8' : ($account->type == 'income' ? '007bff' : 'dc3545'))) }};">
                            <i class="fas fa-{{ $account->type == 'asset' ? 'coins' : ($account->type == 'liability' ? 'credit-card' : ($account->type == 'equity' ? 'balance-scale' : ($account->type == 'income' ? 'arrow-up' : 'arrow-down'))) }} fa-4x text-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $account->name }}</h4>
                    <p class="text-muted">{{ ucfirst($account->type) }} Account</p>
                    <p>
                        @if($account->is_active)
                            <span class="badge badge-success">Active Account</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $account->account_code }}</h5>
                                <span class="description-text">CODE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $account->children->count() }}</h5>
                                <span class="description-text">SUB-ACCOUNTS</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('chart-of-accounts.edit', $account) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Account
                    </a>
                </div>
            </div>

            <!-- Account Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Account Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Account Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($account->type) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Normal Balance:</span>
                        <span>{{ ucfirst($account->normal_balance ?? 'Debit') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Opening Balance:</span>
                        <span>KSH {{ number_format($account->opening_balance ?? 0, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Current Balance:</span>
                        <span class="text-{{ $account->current_balance >= 0 ? 'success' : 'danger' }} font-weight-bold">
                            KSH {{ number_format(abs($account->current_balance ?? 0), 2) }}
                            @if($account->current_balance < 0) (CR) @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($account->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('journals.create', ['account_id' => $account->id]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-plus mr-2"></i> Add Transaction
                        </a>
                        @if($account->children->count() == 0)
                        <a href="{{ route('chart-of-accounts.create', ['parent_id' => $account->id]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-sitemap mr-2"></i> Add Sub-account
                        </a>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="printAccount()">
                            <i class="fas fa-print mr-2"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Account Hierarchy -->
            @if($account->parent || $account->children->count() > 0)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tree mr-1"></i>
                        Account Hierarchy
                    </h3>
                </div>
                <div class="card-body">
                    @if($account->parent)
                        <div class="mb-3">
                            <strong class="text-info">Parent Account:</strong>
                            <br>
                            <a href="{{ route('chart-of-accounts.show', $account->parent) }}" class="text-decoration-none">
                                <i class="fas fa-level-up-alt mr-2"></i>{{ $account->parent->account_code }} - {{ $account->parent->name }}
                            </a>
                        </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong class="text-primary">Current Account:</strong>
                        <br>
                        <i class="fas fa-chart-bar mr-2"></i>{{ $account->account_code }} - {{ $account->name }}
                    </div>

                    @if($account->children->count() > 0)
                        <div>
                            <strong class="text-success">Sub-accounts ({{ $account->children->count() }}):</strong>
                            <ul class="list-unstyled mt-2 ml-3">
                                @foreach($account->children->take(5) as $child)
                                    <li class="mb-1">
                                        <a href="{{ route('chart-of-accounts.show', $child) }}" class="text-decoration-none">
                                            <i class="fas fa-level-down-alt mr-2"></i>{{ $child->account_code }} - {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                                @if($account->children->count() > 5)
                                    <li class="text-muted">
                                        <i class="fas fa-ellipsis-h mr-2"></i>and {{ $account->children->count() - 5 }} more...
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

// Print account function
function printAccount() {
    window.print();
}
</script>
@stop
