@extends('layouts.dashboard')

@section('title', 'Journal Entry Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-book mr-2"></i>Journal Entry #{{ $journal->reference_number ?? 'JE-'.$journal->id }} <small class="text-muted">({{ ucfirst($journal->status) }})</small></h1>
            <p class="text-muted mb-0">Journal entry details, transaction records and balance information</p>
        </div>
        <div>
            <a href="{{ route('journals.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Journal Entries
            </a>
            @if($journal->status != 'posted')
            <a href="{{ route('journals.edit', $journal) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Entry
            </a>
            @endif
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

    <!-- Journal Summary Stats -->
    @php
        $totalDebits = $journal->entries->where('type', 'debit')->sum('amount');
        $totalCredits = $journal->entries->where('type', 'credit')->sum('amount');
        $isBalanced = abs($totalDebits - $totalCredits) < 0.01;
        $entryCount = $journal->entries->count();
        $accountCount = $journal->entries->pluck('account_id')->unique()->count();
    @endphp
    
    <div class="row">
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
                        Entry status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-list"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Entries</span>
                    <span class="info-box-number">{{ $entryCount }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min($entryCount * 20, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Journal entries
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-sitemap"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Accounts</span>
                    <span class="info-box-number">{{ $accountCount }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min($accountCount * 25, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Affected accounts
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $isBalanced ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $isBalanced ? 'check-circle' : 'exclamation-triangle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Balance</span>
                    <span class="info-box-number">{{ $isBalanced ? 'OK' : 'Error' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $isBalanced ? 'success' : 'danger' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $isBalanced ? 'Balanced' : 'Unbalanced' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Journal Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="journalTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="entries-tab" data-toggle="tab" href="#entries" role="tab" aria-controls="entries" aria-selected="false">
                                <i class="fas fa-list mr-1"></i> Entries ({{ $entryCount }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="accounts-tab" data-toggle="tab" href="#accounts" role="tab" aria-controls="accounts" aria-selected="false">
                                <i class="fas fa-sitemap mr-1"></i> Affected Accounts ({{ $accountCount }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="audit-tab" data-toggle="tab" href="#audit" role="tab" aria-controls="audit" aria-selected="false">
                                <i class="fas fa-history mr-1"></i> Audit Trail
                            </a>
                        </li>
                        @if($journal->description)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="journalTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Journal Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Reference Number</th>
                                                <td><span class="badge badge-primary">{{ $journal->reference_number ?? 'JE-'.$journal->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-info"></i>Transaction Date</th>
                                                <td><strong>{{ $journal->date ? $journal->date->format('F j, Y') : 'N/A' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-success"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($journal->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-balance-scale mr-2 text-{{ $isBalanced ? 'success' : 'danger' }}"></i>Balance Status</th>
                                                <td>
                                                    @if($isBalanced)
                                                        <span class="badge badge-success">Balanced</span>
                                                    @else
                                                        <span class="badge badge-danger">Unbalanced</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Created By</th>
                                                <td>{{ $journal->creator->name ?? 'Unknown' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-secondary"></i>Created Date</th>
                                                <td>{{ $journal->created_at->format('F j, Y g:i A') }}</td>
                                            </tr>
                                            @if($journal->updated_at != $journal->created_at)
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-warning"></i>Last Modified</th>
                                                <td>{{ $journal->updated_at->format('F j, Y g:i A') }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Entries Tab -->
                        <div class="tab-pane fade" id="entries" role="tabpanel" aria-labelledby="entries-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-list mr-2"></i>Journal Entries</h5>
                                    
                                    @if($journal->entries && $journal->entries->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Account</th>
                                                    <th>Type</th>
                                                    <th>Amount</th>
                                                    <th>Description</th>
                                                    <th>Impact</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($journal->entries as $entry)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $entry->account->account_code ?? 'N/A' }}</strong>
                                                            <br><small class="text-muted">{{ $entry->account->name ?? 'Unknown Account' }}</small>
                                                            <br><span class="badge badge-outline-{{ $entry->account->type == 'asset' ? 'success' : ($entry->account->type == 'liability' ? 'warning' : ($entry->account->type == 'equity' ? 'info' : ($entry->account->type == 'income' ? 'primary' : 'danger'))) }}">{{ ucfirst($entry->account->type ?? 'Unknown') }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $entry->type == 'debit' ? 'success' : 'primary' }}">
                                                            <i class="fas fa-{{ $entry->type == 'debit' ? 'plus' : 'minus' }} mr-1"></i>
                                                            {{ ucfirst($entry->type) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="font-weight-bold text-{{ $entry->type == 'debit' ? 'success' : 'primary' }}">
                                                            KSH {{ number_format($entry->amount, 2) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $entry->description ?? $journal->description }}</td>
                                                    <td>
                                                        @php
                                                            $impact = '';
                                                            $impactClass = 'text-muted';
                                                            if($entry->type == 'debit') {
                                                                if(in_array($entry->account->type, ['asset', 'expense'])) {
                                                                    $impact = 'Increases';
                                                                    $impactClass = 'text-success';
                                                                } else {
                                                                    $impact = 'Decreases';
                                                                    $impactClass = 'text-danger';
                                                                }
                                                            } else {
                                                                if(in_array($entry->account->type, ['liability', 'equity', 'income'])) {
                                                                    $impact = 'Increases';
                                                                    $impactClass = 'text-success';
                                                                } else {
                                                                    $impact = 'Decreases';
                                                                    $impactClass = 'text-danger';
                                                                }
                                                            }
                                                        @endphp
                                                        <span class="{{ $impactClass }}">
                                                            <i class="fas fa-{{ $impactClass == 'text-success' ? 'arrow-up' : 'arrow-down' }} mr-1"></i>
                                                            {{ $impact }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="table-light border-top-2">
                                                <tr>
                                                    <th colspan="2" class="text-right">Totals:</th>
                                                    <th class="text-primary">
                                                        Debits: KSH {{ number_format($totalDebits, 2) }}
                                                        <br>Credits: KSH {{ number_format($totalCredits, 2) }}
                                                    </th>
                                                    <th>—</th>
                                                    <th>
                                                        @if($isBalanced)
                                                            <span class="text-success">
                                                                <i class="fas fa-check-circle mr-1"></i>Balanced
                                                            </span>
                                                        @else
                                                            <span class="text-danger">
                                                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                                                Diff: KSH {{ number_format(abs($totalDebits - $totalCredits), 2) }}
                                                            </span>
                                                        @endif
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    @else
                                    <div class="card border-warning">
                                        <div class="card-body text-center py-5">
                                            <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                                            <h6 class="text-muted">No Entries Found</h6>
                                            <p class="text-muted">This journal entry has no associated entries.</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Accounts Tab -->
                        <div class="tab-pane fade" id="accounts" role="tabpanel" aria-labelledby="accounts-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sitemap mr-2"></i>Affected Accounts</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Account</th>
                                                    <th>Type</th>
                                                    <th>Debit Total</th>
                                                    <th>Credit Total</th>
                                                    <th>Net Effect</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($journal->entries->groupBy('account_id') as $accountId => $accountEntries)
                                                    @php 
                                                        $account = $accountEntries->first()->account;
                                                        $accountDebits = $accountEntries->where('type', 'debit')->sum('amount');
                                                        $accountCredits = $accountEntries->where('type', 'credit')->sum('amount');
                                                        $netEffect = $accountDebits - $accountCredits;
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $account->account_code }}</strong> - {{ $account->name }}
                                                                <br><small class="text-muted">{{ ucfirst($account->type) }} Account</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-{{ $account->type == 'asset' ? 'success' : ($account->type == 'liability' ? 'warning' : ($account->type == 'equity' ? 'info' : ($account->type == 'income' ? 'primary' : 'danger'))) }}">
                                                                {{ ucfirst($account->type) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($accountDebits > 0)
                                                                <span class="text-success font-weight-bold">KSH {{ number_format($accountDebits, 2) }}</span>
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($accountCredits > 0)
                                                                <span class="text-primary font-weight-bold">KSH {{ number_format($accountCredits, 2) }}</span>
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="text-{{ $netEffect > 0 ? 'success' : ($netEffect < 0 ? 'primary' : 'muted') }} font-weight-bold">
                                                                @if($netEffect != 0)
                                                                    {{ $netEffect > 0 ? '+' : '' }}KSH {{ number_format($netEffect, 2) }}
                                                                @else
                                                                    Balanced
                                                                @endif
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Audit Trail Tab -->
                        <div class="tab-pane fade" id="audit" role="tabpanel" aria-labelledby="audit-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-history mr-2"></i>Audit Trail</h5>
                                    
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="timeline-title">Entry Created</h6>
                                                        <p class="timeline-text mb-1">{{ $journal->created_at->format('F j, Y g:i A') }}</p>
                                                        <small class="text-muted">by {{ $journal->creator->name ?? 'Unknown' }}</small>
                                                    </div>
                                                    <span class="badge badge-success">Create</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($journal->updated_at != $journal->created_at)
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-info"></div>
                                            <div class="timeline-content">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="timeline-title">Entry Modified</h6>
                                                        <p class="timeline-text mb-1">{{ $journal->updated_at->format('F j, Y g:i A') }}</p>
                                                        <small class="text-muted">by {{ $journal->creator->name ?? 'Unknown' }}</small>
                                                    </div>
                                                    <span class="badge badge-info">Update</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        @if($journal->status == 'posted')
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h6 class="timeline-title">Entry Posted</h6>
                                                        <p class="timeline-text mb-1">{{ $journal->created_at->format('F j, Y g:i A') }}</p>
                                                        <small class="text-muted">Transaction finalized</small>
                                                    </div>
                                                    <span class="badge badge-primary">Post</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($journal->description)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Journal Description</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Description</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $journal->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @if($journal->status == 'draft')
                <div class="card-footer">
                    <form action="{{ route('journals.destroy', $journal) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this journal entry? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Entry
                        </button>
                    </form>
                </div>
                @endif
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Journal Profile & Basic Info -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Journal Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; border: 4px solid #{{ $journal->status == 'posted' ? '28a745' : ($journal->status == 'draft' ? 'ffc107' : '6c757d') }};">
                            <i class="fas fa-{{ $journal->status == 'posted' ? 'check-circle' : ($journal->status == 'draft' ? 'edit' : 'clock') }} fa-4x text-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $journal->reference_number ?? 'JE-'.$journal->id }}</h4>
                    <p class="text-muted">{{ ucfirst($journal->status) }} Journal Entry</p>
                    <p>
                        @if($isBalanced)
                            <span class="badge badge-success">Balanced Entry</span>
                        @else
                            <span class="badge badge-danger">Unbalanced</span>
                        @endif
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $entryCount }}</h5>
                                <span class="description-text">ENTRIES</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $accountCount }}</h5>
                                <span class="description-text">ACCOUNTS</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($journal->status != 'posted')
                    <a href="{{ route('journals.edit', $journal) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Entry
                    </a>
                    @endif
                </div>
            </div>

            <!-- Journal Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Journal Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Reference:</span>
                        <span class="font-weight-bold">{{ $journal->reference_number ?? 'JE-'.$journal->id }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Date:</span>
                        <span>{{ $journal->date ? $journal->date->format('M j, Y') : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Debits:</span>
                        <span class="text-success font-weight-bold">KSH {{ number_format($totalDebits, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Credits:</span>
                        <span class="text-primary font-weight-bold">KSH {{ number_format($totalCredits, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $journal->status == 'posted' ? 'success' : ($journal->status == 'draft' ? 'warning' : 'secondary') }}">{{ ucfirst($journal->status) }}</span>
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
                        @if($journal->status != 'posted')
                        <a href="{{ route('journals.edit', $journal) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Entry
                        </a>
                        @endif
                        <button class="btn btn-success btn-block" onclick="duplicateJournal()">
                            <i class="fas fa-copy mr-2"></i> Duplicate Entry
                        </button>
                        @if($journal->status == 'draft')
                        <button class="btn btn-info btn-block" onclick="postJournal()">
                            <i class="fas fa-check mr-2"></i> Post Entry
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="printJournal()">
                            <i class="fas fa-print mr-2"></i> Print Entry
                        </button>
                    </div>
                </div>
            </div>

            <!-- Balance Details -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>
                        Balance Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6 border-right">
                            <h4 class="text-success mb-1">{{ number_format($totalDebits, 0) }}</h4>
                            <small class="text-muted">Total Debits</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-primary mb-1">{{ number_format($totalCredits, 0) }}</h4>
                            <small class="text-muted">Total Credits</small>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-12">
                            @if($isBalanced)
                                <div class="alert alert-success mb-0">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <strong>Entry is Balanced</strong>
                                </div>
                            @else
                                <div class="alert alert-danger mb-0">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Unbalanced by KSH {{ number_format(abs($totalDebits - $totalCredits), 2) }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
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

// Print journal function
function printJournal() {
    window.print();
}

// Duplicate journal function
function duplicateJournal() {
    if (confirm('Create a duplicate of this journal entry?')) {
        window.location.href = '{{ route("journals.create") }}?duplicate={{ $journal->id }}';
    }
}

// Post journal function
function postJournal() {
    if (confirm('Post this journal entry? This action cannot be undone.')) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("journals.update", $journal) }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = 'posted';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@stop

@section('css')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.timeline-title {
    margin: 0 0 5px 0;
    font-size: 0.9rem;
    font-weight: 600;
}

.timeline-text {
    margin: 0 0 5px 0;
    font-size: 0.85rem;
}

.badge-outline-success {
    color: #28a745;
    border: 1px solid #28a745;
    background-color: transparent;
}

.badge-outline-warning {
    color: #ffc107;
    border: 1px solid #ffc107;
    background-color: transparent;
}

.badge-outline-info {
    color: #17a2b8;
    border: 1px solid #17a2b8;
    background-color: transparent;
}

.badge-outline-primary {
    color: #007bff;
    border: 1px solid #007bff;
    background-color: transparent;
}

.badge-outline-danger {
    color: #dc3545;
    border: 1px solid #dc3545;
    background-color: transparent;
}

@media print {
    .btn, .card-header .btn-group {
        display: none !important;
    }
    .table-responsive {
        overflow: visible !important;
    }
}
</style>
@stop
