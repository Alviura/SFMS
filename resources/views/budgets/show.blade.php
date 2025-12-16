@extends('layouts.responsive-dashboard')

@section('title', 'Budget Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">{{ $budget->name ?? 'Budget Details' }}</h2>
            <p class="text-muted mb-0">
                {{ $budget->budget_type ? ucfirst($budget->budget_type) : '' }} Budget 
                {{ $budget->budget_year ?? date('Y') }}
                @if($budget->start_date && $budget->end_date)
                    • {{ $budget->start_date->format('M j') }} - {{ $budget->end_date->format('M j, Y') }}
                @endif
            </p>
        </div>
        <div class="btn-group">
            <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-2"></i>Edit Budget
            </a>
            <a href="{{ route('budget-items.index', ['budget' => $budget->id]) }}" class="btn btn-outline-info">
                <i class="fas fa-list me-2"></i>Budget Items
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportBudget('pdf')">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF Report
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportBudget('excel')">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel Spreadsheet
                    </a></li>
                </ul>
            </div>
            <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Budgets
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if($budget->status == 'draft')
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Draft Budget:</strong> This budget is still in draft mode and needs to be activated.
            <a href="{{ route('budgets.edit', $budget) }}" class="alert-link">Edit and activate now</a>
        </div>
    @elseif($budget->status == 'completed')
        <div class="alert alert-secondary mb-4">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Completed:</strong> This budget period has ended and the budget is now closed.
        </div>
    @endif

    <!-- Budget Overview -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill-wave fa-2x text-primary mb-2"></i>
                    <h3 class="mb-1">KSh {{ number_format($budget->total_budget ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0 small">Total Budget</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    @php $utilized = $budget->utilized_amount ?? 0; @endphp
                    <i class="fas fa-chart-pie fa-2x text-info mb-2"></i>
                    <h3 class="mb-1">KSh {{ number_format($utilized, 2) }}</h3>
                    <p class="text-muted mb-0 small">Utilized</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    @php $remaining = ($budget->total_budget ?? 0) - $utilized; @endphp
                    <i class="fas fa-piggy-bank fa-2x text-success mb-2"></i>
                    <h3 class="mb-1 {{ $remaining < 0 ? 'text-danger' : 'text-success' }}">
                        KSh {{ number_format(abs($remaining), 2) }}
                    </h3>
                    <p class="text-muted mb-0 small">{{ $remaining < 0 ? 'Over Budget' : 'Remaining' }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    @php 
                        $utilizationPercent = ($budget->total_budget ?? 0) > 0 ? ($utilized / $budget->total_budget) * 100 : 0;
                        $statusColor = $utilizationPercent >= 100 ? 'text-danger' : ($utilizationPercent >= 80 ? 'text-warning' : 'text-success');
                    @endphp
                    <i class="fas fa-percentage fa-2x {{ $statusColor }} mb-2"></i>
                    <h3 class="mb-1 {{ $statusColor }}">{{ number_format($utilizationPercent, 1) }}%</h3>
                    <p class="text-muted mb-0 small">Utilization</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Budget Progress</h6>
                <small class="text-muted">{{ number_format($utilizationPercent, 1) }}% utilized</small>
            </div>
            <div class="progress" style="height: 20px;">
                @php $progressClass = $utilizationPercent >= 100 ? 'bg-danger' : ($utilizationPercent >= 80 ? 'bg-warning' : 'bg-success'); @endphp
                <div class="progress-bar {{ $progressClass }}" 
                     style="width: {{ min($utilizationPercent, 100) }}%" 
                     title="{{ number_format($utilizationPercent, 1) }}%">
                    {{ number_format($utilizationPercent, 1) }}%
                </div>
            </div>
            <div class="d-flex justify-content-between mt-2 small text-muted">
                <span>KSh 0</span>
                <span>KSh {{ number_format($budget->total_budget ?? 0, 0) }}</span>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Budget Categories -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-list text-primary me-2"></i>Budget Categories
                        </h5>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-info" onclick="toggleCategoryView()">
                                <i class="fas fa-eye me-1"></i><span id="view-toggle">Detailed View</span>
                            </button>
                            <button class="btn btn-outline-success" onclick="refreshBudgetData()">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($budgetCategories) && $budgetCategories->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="categories-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Budget Amount</th>
                                        <th>Actual Spent</th>
                                        <th>Remaining</th>
                                        <th>Progress</th>
                                        <th class="detail-column" style="display: none;">Priority</th>
                                        <th class="detail-column" style="display: none;">Notes</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($budgetCategories as $category)
                                        @php
                                            $actualSpent = $category->actual_spent ?? 0;
                                            $budgetAmount = $category->budget_amount ?? 0;
                                            $remaining = $budgetAmount - $actualSpent;
                                            $categoryProgress = $budgetAmount > 0 ? ($actualSpent / $budgetAmount) * 100 : 0;
                                            $progressClass = $categoryProgress >= 100 ? 'bg-danger' : ($categoryProgress >= 80 ? 'bg-warning' : 'bg-success');
                                        @endphp
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $category->name }}</strong>
                                                    @if($category->description)
                                                        <br><small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $category->type == 'expense' ? 'danger' : 'success' }}">
                                                    {{ ucfirst($category->type) }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong class="text-primary">KSh {{ number_format($budgetAmount, 2) }}</strong>
                                            </td>
                                            <td>
                                                <span class="fw-medium {{ $categoryProgress > 90 ? 'text-danger' : 'text-success' }}">
                                                    KSh {{ number_format($actualSpent, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="{{ $remaining < 0 ? 'text-danger' : 'text-success' }} fw-medium">
                                                    KSh {{ number_format(abs($remaining), 2) }}
                                                    @if($remaining < 0)
                                                        <small class="text-danger">(Over)</small>
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 8px; width: 80px;">
                                                    <div class="progress-bar {{ $progressClass }}" 
                                                         style="width: {{ min($categoryProgress, 100) }}%" 
                                                         title="{{ number_format($categoryProgress, 1) }}%">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ number_format($categoryProgress, 1) }}%</small>
                                            </td>
                                            <td class="detail-column" style="display: none;">
                                                <span class="badge bg-light text-dark">{{ ucfirst($category->priority ?? 'medium') }}</span>
                                            </td>
                                            <td class="detail-column" style="display: none;">
                                                <small class="text-muted">{{ $category->notes ?? '—' }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('budget-items.index', ['category' => $category->id]) }}" 
                                                       class="btn btn-outline-info btn-sm" title="View Items">
                                                        <i class="fas fa-list"></i>
                                                    </a>
                                                    <button class="btn btn-outline-primary btn-sm" 
                                                            onclick="showCategoryDetails({{ $category->id }})" title="Details">
                                                        <i class="fas fa-info"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Categories Found</h5>
                            <p class="text-muted mb-4">This budget doesn't have any categories defined yet.</p>
                            <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Categories
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history text-info me-2"></i>Recent Transactions
                        </h5>
                        <a href="{{ route('budget-items.index', ['budget' => $budget->id]) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-external-link-alt me-1"></i>View All
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentTransactions) && $recentTransactions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentTransactions as $transaction)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $transaction->description }}</h6>
                                            <p class="mb-1 text-muted small">
                                                {{ $transaction->category_name ?? 'Uncategorized' }} • 
                                                {{ $transaction->created_at->format('M j, Y') }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-medium {{ $transaction->type == 'expense' ? 'text-danger' : 'text-success' }}">
                                                {{ $transaction->type == 'expense' ? '-' : '+' }}KSh {{ number_format($transaction->amount, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No recent transactions found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Budget Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-info-circle text-primary me-2"></i>Budget Information
                    </h6>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7">
                            @switch($budget->status)
                                @case('active')
                                    <span class="badge bg-success">Active</span>
                                    @break
                                @case('draft')
                                    <span class="badge bg-warning">Draft</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-secondary">Completed</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                    @break
                                @default
                                    <span class="badge bg-light text-dark">{{ ucfirst($budget->status) }}</span>
                            @endswitch
                        </dd>

                        <dt class="col-sm-5">Created:</dt>
                        <dd class="col-sm-7">{{ $budget->created_at->format('M j, Y') }}</dd>

                        <dt class="col-sm-5">Updated:</dt>
                        <dd class="col-sm-7">{{ $budget->updated_at->format('M j, Y') }}</dd>

                        @if($budget->approved_at)
                        <dt class="col-sm-5">Approved:</dt>
                        <dd class="col-sm-7">{{ $budget->approved_at->format('M j, Y') }}</dd>
                        @endif

                        @if($budget->created_by)
                        <dt class="col-sm-5">Created By:</dt>
                        <dd class="col-sm-7">{{ $budget->creator->name ?? 'System' }}</dd>
                        @endif

                        @if($budget->alert_threshold)
                        <dt class="col-sm-5">Alert Level:</dt>
                        <dd class="col-sm-7">{{ $budget->alert_threshold }}%</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar text-success me-2"></i>Performance Metrics
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $daysInPeriod = $budget->start_date && $budget->end_date ? $budget->start_date->diffInDays($budget->end_date) : 365;
                        $daysElapsed = $budget->start_date ? $budget->start_date->diffInDays(now()) : 0;
                        $timeProgress = $daysInPeriod > 0 ? min(($daysElapsed / $daysInPeriod) * 100, 100) : 0;
                        $efficiencyRatio = $timeProgress > 0 ? $utilizationPercent / $timeProgress : 0;
                    @endphp
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Time Progress</small>
                            <small class="fw-medium">{{ number_format($timeProgress, 1) }}%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: {{ $timeProgress }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Budget Efficiency</small>
                            <small class="fw-medium {{ $efficiencyRatio > 1.2 ? 'text-danger' : ($efficiencyRatio > 1 ? 'text-warning' : 'text-success') }}">
                                {{ number_format($efficiencyRatio, 2) }}x
                            </small>
                        </div>
                        <small class="text-muted">
                            @if($efficiencyRatio > 1.2)
                                Spending ahead of schedule
                            @elseif($efficiencyRatio > 1)
                                Slightly ahead of schedule
                            @elseif($efficiencyRatio > 0.8)
                                On track
                            @else
                                Behind schedule
                            @endif
                        </small>
                    </div>

                    <hr>

                    <div class="row text-center small">
                        <div class="col-6">
                            <div class="text-muted">Days Remaining</div>
                            <div class="fw-medium">
                                {{ $budget->end_date ? max(0, now()->diffInDays($budget->end_date)) : '—' }}
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted">Categories</div>
                            <div class="fw-medium">{{ $budgetCategories->count() ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('budget-items.create', ['budget' => $budget->id]) }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-plus me-2"></i>Add Expense
                        </a>
                        <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit Budget
                        </a>
                        <button class="btn btn-outline-info btn-sm" onclick="duplicateBudget()">
                            <i class="fas fa-copy me-2"></i>Duplicate Budget
                        </button>
                        @if($budget->status == 'draft')
                        <button class="btn btn-outline-warning btn-sm" onclick="activateBudget()">
                            <i class="fas fa-play me-2"></i>Activate Budget
                        </button>
                        @elseif($budget->status == 'active')
                        <button class="btn btn-outline-secondary btn-sm" onclick="completeBudget()">
                            <i class="fas fa-check me-2"></i>Complete Budget
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Category Details Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Category Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="category-details">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let detailedView = false;

function exportBudget(format) {
    window.location.href = '{{ route("budgets.show", $budget) }}/export/' + format;
}

function toggleCategoryView() {
    detailedView = !detailedView;
    const detailColumns = document.querySelectorAll('.detail-column');
    const toggleText = document.getElementById('view-toggle');
    
    detailColumns.forEach(column => {
        column.style.display = detailedView ? 'table-cell' : 'none';
    });
    
    toggleText.textContent = detailedView ? 'Simple View' : 'Detailed View';
}

function refreshBudgetData() {
    location.reload();
}

function showCategoryDetails(categoryId) {
    document.getElementById('category-details').innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
    
    // This would load category details via AJAX
    setTimeout(function() {
        var htmlContent = '<div class="alert alert-info">';
        htmlContent += '<i class="fas fa-info-circle me-2"></i>';
        htmlContent += 'Category details would be loaded here via AJAX call.';
        htmlContent += '</div>';
        document.getElementById('category-details').innerHTML = htmlContent;
    }, 1000);
}

function duplicateBudget() {
    if (confirm('Create a copy of this budget?')) {
        window.location.href = '{{ route("budgets.create") }}?duplicate={{ $budget->id }}';
    }
}

function activateBudget() {
    if (confirm('Activate this budget? This will make it the current active budget.')) {
        // Submit form to activate budget
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("budgets.update", $budget) }}';
        form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                        '<input type="hidden" name="_method" value="PUT">' +
                        '<input type="hidden" name="status" value="active">';
        document.body.appendChild(form);
        form.submit();
    }
}

function completeBudget() {
    if (confirm('Complete this budget? This will close the budget and prevent further changes.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("budgets.update", $budget) }}';
        form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                        '<input type="hidden" name="_method" value="PUT">' +
                        '<input type="hidden" name="status" value="completed">';
        document.body.appendChild(form);
        form.submit();
    }
}

// Auto-refresh every 5 minutes if budget is active
document.addEventListener('DOMContentLoaded', function() {
    const budgetStatus = '{{ $budget->status ?? '' }}';
    if (budgetStatus === 'active') {
        setInterval(function() {
            console.log('Auto-refreshing budget data...');
            // This would refresh only the data parts via AJAX
        }, 300000);
    }
});
</script>
@endpush
@endsection
