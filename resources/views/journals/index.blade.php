@extends('layouts.dashboard')

@section('title', 'Financial Journals')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-book mr-2"></i>Financial Journals</h1>
            <p class="text-muted mb-0">Manage journal entries, transactions, and accounting records</p>
        </div>
        <div>
            <a href="{{ route('journals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Journal Entry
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
                    <i class="fas fa-book"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Entries</span>
                    <span class="info-box-number">{{ $totalEntries ?? '347' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 18%
                        </span>
                        vs last month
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
                    <span class="info-box-text">Total Debits</span>
                    <span class="info-box-number">KSh {{ $totalDebits ?? '2.8' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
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
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-scale-balanced"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Credits</span>
                    <span class="info-box-number">KSh {{ $totalCredits ?? '2.8' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-balance-scale"></i> Balanced
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Unbalanced</span>
                    <span class="info-box-number">{{ $unbalancedEntries ?? '3' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-eye"></i> Need review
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
                        Journal Entries
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="general" {{ request('type') == 'general' ? 'selected' : '' }}>General</option>
                                <option value="adjusting" {{ request('type') == 'adjusting' ? 'selected' : '' }}>Adjusting</option>
                                <option value="closing" {{ request('type') == 'closing' ? 'selected' : '' }}>Closing</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="">All Periods</option>
                                <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>This Month</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search entries..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Entry Details</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($journals ?? [] as $journal)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-book text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $journal->journal_number ?? 'JE-2024-001' }}</div>
                                                <small class="text-muted">Reference: {{ $journal->reference ?? 'REF-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $journal->type ?? 'general';
                                            $typeColors = [
                                                'general' => 'primary',
                                                'adjusting' => 'warning',
                                                'closing' => 'info',
                                                'reversing' => 'secondary'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $journal->description ?? 'Purchase of office supplies' }}</div>
                                            <small class="text-muted">{{ $journal->notes ?? 'Monthly office expenses' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $journal->transaction_date ? $journal->transaction_date->format('M d, Y') : 'Sep 15, 2024' }}</div>
                                            <small class="text-muted">{{ $journal->transaction_date ? $journal->transaction_date->diffForHumans() : '2 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">KSh {{ number_format($journal->total_amount ?? 25000) }}</div>
                                            <small class="text-muted">{{ $journal->currency ?? 'KES' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $journal->status ?? 'posted';
                                            $statusColors = [
                                                'draft' => 'secondary',
                                                'posted' => 'success',
                                                'pending' => 'warning',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('journals.show', $journal->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('journals.edit', $journal->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $journal->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Journal Entries Found</h5>
                                            <p class="text-muted">Start recording your financial transactions and journal entries.</p>
                                            <a href="{{ route('journals.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Entry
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportJournals()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printJournals()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($journals ?? []) }} journal entries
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
                        Entry Types
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="journalChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Review Required
                    </h3>
                </div>
                <div class="card-body">
                    <div class="review-entries">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">JE-2024-045</div>
                                <div class="text-muted small">Unbalanced entry - KSh 5,000 difference</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Needs correction</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">JE-2024-043</div>
                                <div class="text-muted small">Pending approval from supervisor</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Awaiting review</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-secondary">JE-2024-041</div>
                                <div class="text-muted small">Draft entry - incomplete</div>
                                <small class="text-secondary"><i class="fas fa-edit"></i> Draft status</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('journals.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Entry
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Journal Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">347</h5>
                                <span class="description-text text-primary">ENTRIES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2.8M</h5>
                                <span class="description-text text-success">DEBITS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">2.8M</h5>
                                <span class="description-text text-info">CREDITS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">3</h5>
                                <span class="description-text text-warning">UNBALANCED</span>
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
    var ctx = document.getElementById('journalChart').getContext('2d');
    var journalChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['General', 'Adjusting', 'Closing', 'Reversing'],
            datasets: [{
                data: [65, 20, 10, 5],
                backgroundColor: ['#007bff', '#ffc107', '#17a2b8', '#6c757d'],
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

function confirmDelete(journalId) {
    if (confirm('Are you sure you want to delete this journal entry? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/journals/' + journalId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportJournals() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printJournals() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const typeFilter = document.querySelector('select[name="type_filter"]');
    const periodFilter = document.querySelector('select[name="period_filter"]');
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

    if (periodFilter) {
        periodFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('period', this.value);
            } else {
                params.delete('period');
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
