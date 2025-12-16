@extends('layouts.dashboard')

@section('title', 'Financial Statements')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar mr-2"></i>Financial Statements</h1>
            <p class="text-muted mb-0">Generate and manage financial reports, statements, and analysis</p>
        </div>
        <div>
            <a href="{{ route('financial-statements.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Generate Statement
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
                    <i class="fas fa-chart-bar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Statements</span>
                    <span class="info-box-number">{{ $totalStatements ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 6 new
                        </span>
                        this month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Revenue</span>
                    <span class="info-box-number">KSh {{ $netRevenue ?? '3.2' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 18% growth
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Expenses</span>
                    <span class="info-box-number">KSh {{ $totalExpenses ?? '2.1' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 66%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-percentage"></i> 66% of revenue
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-pie"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Profit</span>
                    <span class="info-box-number">KSh {{ $netProfit ?? '1.1' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 34%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-thumbs-up"></i> 34% margin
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
                        Financial Reports
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income Statement</option>
                                <option value="balance" {{ request('type') == 'balance' ? 'selected' : '' }}>Balance Sheet</option>
                                <option value="cashflow" {{ request('type') == 'cashflow' ? 'selected' : '' }}>Cash Flow</option>
                                <option value="trial" {{ request('type') == 'trial' ? 'selected' : '' }}>Trial Balance</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="">All Periods</option>
                                <option value="current" {{ request('period') == 'current' ? 'selected' : '' }}>Current Month</option>
                                <option value="quarter" {{ request('period') == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                                <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>This Year</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search statements..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Statement Details</th>
                                    <th>Type</th>
                                    <th>Period</th>
                                    <th>Generated Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($statements ?? [] as $statement)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-chart-bar text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $statement->statement_name ?? 'Income Statement - Q3 2024' }}</div>
                                                <small class="text-muted">{{ $statement->description ?? 'Quarterly income and expense analysis' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $statement->statement_type ?? 'income';
                                            $typeColors = [
                                                'income' => 'success',
                                                'balance' => 'info',
                                                'cashflow' => 'warning',
                                                'trial' => 'primary'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }} Statement
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $statement->period_name ?? 'Q3 2024' }}</div>
                                            <small class="text-muted">{{ $statement->start_date ? $statement->start_date->format('M d') : 'Jul 1' }} - {{ $statement->end_date ? $statement->end_date->format('M d, Y') : 'Sep 30, 2024' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $statement->generated_date ? $statement->generated_date->format('M d, Y') : 'Sep 15, 2024' }}</div>
                                            <small class="text-muted">{{ $statement->generated_date ? $statement->generated_date->diffForHumans() : '2 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($statement->total_amount ?? 850000) }}</div>
                                            <small class="text-muted">{{ $statement->line_items_count ?? 25 }} line items</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $statement->status ?? 'final';
                                            $statusColors = [
                                                'draft' => 'secondary',
                                                'review' => 'warning',
                                                'final' => 'success',
                                                'archived' => 'info'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('financial-statements.show', $statement->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-success" onclick="downloadPDF({{ $statement->id ?? 1 }})">
                                                <i class="fas fa-file-pdf"></i>
                                            </button>
                                            <a href="{{ route('financial-statements.edit', $statement->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Financial Statements Found</h5>
                                            <p class="text-muted">Generate your first financial statement to analyze performance.</p>
                                            <a href="{{ route('financial-statements.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Generate Statement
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportStatements()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printStatements()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($statements ?? []) }} financial statements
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
                        Statement Types
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="statementChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Quick Reports
                    </h3>
                </div>
                <div class="card-body">
                    <div class="quick-reports">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Current Month P&L</div>
                                <div class="text-muted small">Revenue: KSh 850K | Profit: KSh 340K</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> 40% margin</small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Balance Sheet</div>
                                <div class="text-muted small">Assets: KSh 4.2M | Liabilities: KSh 1.8M</div>
                                <small class="text-info"><i class="fas fa-balance-scale"></i> Healthy ratio</small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Cash Flow</div>
                                <div class="text-muted small">Operating: +KSh 420K | Net: +KSh 280K</div>
                                <small class="text-warning"><i class="fas fa-chart-line"></i> Positive flow</small>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('financial-statements.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Generate Report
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
                                <h5 class="description-header">3.2M</h5>
                                <span class="description-text text-success">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2.1M</h5>
                                <span class="description-text text-warning">EXPENSES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">1.1M</h5>
                                <span class="description-text text-info">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-primary">STATEMENTS</span>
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
    var ctx = document.getElementById('statementChart').getContext('2d');
    var statementChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Income Statement', 'Balance Sheet', 'Cash Flow', 'Trial Balance'],
            datasets: [{
                data: [40, 30, 20, 10],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#007bff'],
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

function downloadPDF(statementId) {
    window.open('/financial-statements/' + statementId + '/pdf', '_blank');
}

function exportStatements() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printStatements() {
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
