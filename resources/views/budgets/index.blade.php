@extends('layouts.dashboard')

@section('title', 'Budget Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-calculator mr-2"></i>Budget Management</h1>
            <p class="text-muted mb-0">Plan and track financial budgets, allocations, and performance</p>
        </div>
        <div>
            <a href="{{ route('budgets.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Create Budget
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
                    <i class="fas fa-calculator"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Budgets</span>
                    <span class="info-box-number">{{ $totalBudgets ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 3 new
                        </span>
                        this quarter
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
                    <span class="info-box-text">Allocated Budget</span>
                    <span class="info-box-number">KSh {{ $totalAllocated ?? '5.2' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 15% increase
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
                    <span class="info-box-text">Actual Spent</span>
                    <span class="info-box-number">KSh {{ $totalSpent ?? '3.8' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 73%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-percentage"></i> 73% utilized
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
                    <span class="info-box-text">Variance</span>
                    <span class="info-box-number">{{ $budgetVariance ?? '+27' }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 27%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-thumbs-up"></i> Under budget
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
                        Budget Plans
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="">All Periods</option>
                                <option value="2024" {{ request('period') == '2024' ? 'selected' : '' }}>2024</option>
                                <option value="2023" {{ request('period') == '2023' ? 'selected' : '' }}>2023</option>
                                <option value="2022" {{ request('period') == '2022' ? 'selected' : '' }}>2022</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search budgets..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Budget Details</th>
                                    <th>Period</th>
                                    <th>Allocated Amount</th>
                                    <th>Spent Amount</th>
                                    <th>Variance</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($budgets ?? [] as $budget)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-calculator text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $budget->budget_name ?? 'Operations Budget 2024' }}</div>
                                                <small class="text-muted">{{ $budget->description ?? 'Annual operational expenses budget' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $budget->budget_year ?? '2024' }}</div>
                                            <small class="text-muted">{{ $budget->start_date ? $budget->start_date->format('M Y') : 'Jan 2024' }} - {{ $budget->end_date ? $budget->end_date->format('M Y') : 'Dec 2024' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">KSh {{ number_format($budget->total_allocated ?? 850000) }}</div>
                                            <small class="text-muted">{{ $budget->budget_items_count ?? 12 }} line items</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">KSh {{ number_format($budget->total_spent ?? 620000) }}</div>
                                            <small class="text-muted">{{ $budget->transactions_count ?? 45 }} transactions</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $allocated = $budget->total_allocated ?? 850000;
                                            $spent = $budget->total_spent ?? 620000;
                                            $variance = $allocated > 0 ? (($allocated - $spent) / $allocated) * 100 : 0;
                                            $varianceColor = $variance > 0 ? 'success' : ($variance > -10 ? 'warning' : 'danger');
                                        @endphp
                                        <span class="badge badge-{{ $varianceColor }}">
                                            {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 1) }}%
                                        </span>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $budget->status ?? 'active';
                                            $statusColors = [
                                                'draft' => 'secondary',
                                                'approved' => 'info',
                                                'active' => 'success',
                                                'closed' => 'warning'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('budgets.show', $budget->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('budgets.edit', $budget->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $budget->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-calculator fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Budgets Found</h5>
                                            <p class="text-muted">Create your first budget to start planning your finances.</p>
                                            <a href="{{ route('budgets.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Create Budget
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportBudgets()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printBudgets()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($budgets ?? []) }} budget plans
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
                        Budget Allocation
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="budgetChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Budget Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="budget-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Marketing Budget</div>
                                <div class="text-muted small">85% utilized - KSh 170K of KSh 200K</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Near limit</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Equipment Maintenance</div>
                                <div class="text-muted small">105% utilized - Over budget by KSh 15K</div>
                                <small class="text-danger"><i class="fas fa-exclamation-circle"></i> Over budget</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Training Budget</div>
                                <div class="text-muted small">25% utilized - KSh 50K remaining</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Available funds</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('budgets.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>New Budget
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Budget Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">5.2M</h5>
                                <span class="description-text text-primary">ALLOCATED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">3.8M</h5>
                                <span class="description-text text-warning">SPENT</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">1.4M</h5>
                                <span class="description-text text-success">REMAINING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">12</h5>
                                <span class="description-text text-info">BUDGETS</span>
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
    var ctx = document.getElementById('budgetChart').getContext('2d');
    var budgetChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Operations', 'Marketing', 'Equipment', 'Training', 'Others'],
            datasets: [{
                data: [40, 20, 25, 10, 5],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8', '#6c757d'],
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

function confirmDelete(budgetId) {
    if (confirm('Are you sure you want to delete this budget? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/budgets/' + budgetId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportBudgets() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printBudgets() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const periodFilter = document.querySelector('select[name="period_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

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
