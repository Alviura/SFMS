@extends('layouts.responsive-dashboard')

@section('title', 'Budget Items')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Budget Items</h2>
            <p class="text-muted mb-0">
                Manage individual budget line items and expense tracking
                @if(request('budget'))
                    for {{ $budget->name ?? 'Selected Budget' }}
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('budget-items.create', request()->only(['budget', 'category'])) }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Item
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportData('pdf')">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF Report
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportData('excel')">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel File
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportData('csv')">
                        <i class="fas fa-file-csv text-info me-2"></i>CSV File
                    </a></li>
                </ul>
            </div>
            @if(request('budget'))
                <a href="{{ route('budgets.show', request('budget')) }}" class="btn btn-outline-info">
                    <i class="fas fa-chart-line me-2"></i>View Budget
                </a>
            @else
                <a href="{{ route('budgets.index') }}" class="btn btn-outline-info">
                    <i class="fas fa-folder me-2"></i>All Budgets
                </a>
            @endif
        </div>
    </div>

    <!-- Budget Context Alert -->
    @if(request('budget') && isset($budget))
        <div class="alert alert-info border-0 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-3 fa-lg"></i>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Budget: {{ $budget->name }}</h6>
                    <small class="mb-0">
                        {{ ucfirst($budget->budget_type) }} Budget • {{ $budget->budget_year }}
                        @if($budget->total_budget)
                            • Total: KSh {{ number_format($budget->total_budget, 2) }}
                        @endif
                    </small>
                </div>
                <div class="ms-3">
                    <span class="badge bg-{{ $budget->status == 'active' ? 'success' : ($budget->status == 'draft' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($budget->status) }}
                    </span>
                </div>
            </div>
        </div>
    @endif

    <!-- Filter and Stats Row -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <!-- Filters -->
            <div class="card border-0 shadow-sm">
                <div class="card-body py-3">
                    <form method="GET" class="row g-3 align-items-end">
                        @if(request('budget'))
                            <input type="hidden" name="budget" value="{{ request('budget') }}">
                        @endif
                        
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Search Items</label>
                            <input type="text" class="form-control" name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search by description...">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Type</label>
                            <select class="form-select" name="type">
                                <option value="">All Types</option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                                <option value="revenue" {{ request('type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Date Range</label>
                            <select class="form-select" name="period">
                                <option value="">All Time</option>
                                <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>This Month</option>
                                <option value="quarter" {{ request('period') == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search me-1"></i>Filter
                                </button>
                                <a href="{{ route('budget-items.index', request()->only('budget')) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="row g-3">
                <div class="col-6">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body text-center py-3">
                            <h5 class="mb-1">{{ $totalItems ?? 0 }}</h5>
                            <small>Total Items</small>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 bg-success text-white">
                        <div class="card-body text-center py-3">
                            <h5 class="mb-1">KSh {{ number_format($totalAmount ?? 0, 0) }}</h5>
                            <small>Total Amount</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Items Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Budget Items</h5>
                <div class="d-flex gap-2">
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" onclick="toggleView('table')" id="table-view">
                            <i class="fas fa-table"></i>
                        </button>
                        <button class="btn btn-outline-secondary" onclick="toggleView('card')" id="card-view">
                            <i class="fas fa-th-large"></i>
                        </button>
                    </div>
                    <button class="btn btn-outline-info btn-sm" onclick="refreshData()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($budgetItems->count() > 0)
                <!-- Table View -->
                <div id="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" class="form-check-input" id="select-all">
                                    </th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th class="text-end">Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($budgetItems as $item)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input item-checkbox" 
                                                   value="{{ $item->id }}">
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $item->description }}</strong>
                                                @if($item->notes)
                                                    <br><small class="text-muted">{{ Str::limit($item->notes, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($item->category)
                                                <span class="badge bg-light text-dark">{{ $item->category->name }}</span>
                                            @else
                                                <span class="text-muted">Uncategorized</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $item->type == 'expense' ? 'danger' : 'success' }}">
                                                <i class="fas fa-{{ $item->type == 'expense' ? 'minus' : 'plus' }} me-1"></i>
                                                {{ ucfirst($item->type) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-{{ $item->type == 'expense' ? 'danger' : 'success' }}">
                                                {{ $item->type == 'expense' ? '-' : '+' }}KSh {{ number_format($item->amount, 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $item->transaction_date->format('M j, Y') }}</span>
                                            @if($item->transaction_date->isToday())
                                                <small class="badge bg-primary ms-1">Today</small>
                                            @elseif($item->transaction_date->isYesterday())
                                                <small class="badge bg-secondary ms-1">Yesterday</small>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($item->status ?? 'pending')
                                                @case('approved')
                                                    <span class="badge bg-success">Approved</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                    @break
                                                @case('pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('budget-items.show', $item) }}">
                                                        <i class="fas fa-eye me-2"></i>View Details
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="{{ route('budget-items.edit', $item) }}">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" 
                                                           onclick="confirmDelete({{ $item->id }}, '{{ $item->description }}')">
                                                        <i class="fas fa-trash me-2"></i>Delete
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Card View (Hidden by default) -->
                <div id="card-container" style="display: none;">
                    <div class="row g-3 p-3">
                        @foreach($budgetItems as $item)
                            <div class="col-md-6 col-lg-4">
                                <div class="card border h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-1">{{ Str::limit($item->description, 30) }}</h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-light dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('budget-items.show', $item) }}">View</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('budget-items.edit', $item) }}">Edit</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" 
                                                           onclick="confirmDelete({{ $item->id }}, '{{ $item->description }}')">Delete</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-2">
                                            @if($item->category)
                                                <span class="badge bg-light text-dark small">{{ $item->category->name }}</span>
                                            @endif
                                            <span class="badge bg-{{ $item->type == 'expense' ? 'danger' : 'success' }} small ms-1">
                                                {{ ucfirst($item->type) }}
                                            </span>
                                        </div>
                                        
                                        <div class="text-center py-2">
                                            <h4 class="mb-1 text-{{ $item->type == 'expense' ? 'danger' : 'success' }}">
                                                {{ $item->type == 'expense' ? '-' : '+' }}KSh {{ number_format($item->amount, 2) }}
                                            </h4>
                                            <small class="text-muted">{{ $item->transaction_date->format('M j, Y') }}</small>
                                        </div>
                                        
                                        @if($item->notes)
                                            <p class="text-muted small mb-2">{{ Str::limit($item->notes, 60) }}</p>
                                        @endif
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-{{ $item->status == 'approved' ? 'success' : ($item->status == 'rejected' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($item->status ?? 'pending') }}
                                            </span>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('budget-items.show', $item) }}" class="btn btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('budget-items.edit', $item) }}" class="btn btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Budget Items Found</h5>
                    <p class="text-muted mb-4">
                        @if(request()->hasAny(['search', 'category', 'type', 'period']))
                            No budget items match your current filters. Try adjusting your search criteria.
                        @else
                            Start tracking your budget by adding your first budget item.
                        @endif
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('budget-items.create', request()->only(['budget', 'category'])) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add First Item
                        </a>
                        @if(request()->hasAny(['search', 'category', 'type', 'period']))
                            <a href="{{ route('budget-items.index', request()->only('budget')) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Clear Filters
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
        
        @if($budgetItems->hasPages())
            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $budgetItems->firstItem() }} to {{ $budgetItems->lastItem() }} of {{ $budgetItems->total() }} items
                    </small>
                    {{ $budgetItems->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Bulk Actions -->
    <div id="bulk-actions" class="mt-3" style="display: none;">
        <div class="card border-warning">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span><strong id="selected-count">0</strong> items selected</span>
                    <div class="btn-group">
                        <button class="btn btn-outline-success btn-sm" onclick="bulkAction('approve')">
                            <i class="fas fa-check me-1"></i>Approve
                        </button>
                        <button class="btn btn-outline-warning btn-sm" onclick="bulkAction('pending')">
                            <i class="fas fa-clock me-1"></i>Mark Pending
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="bulkAction('delete')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                            <i class="fas fa-times me-1"></i>Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this budget item?</p>
                <p class="text-center text-muted">
                    <strong id="delete-item-name"></strong>
                </p>
                <div class="alert alert-warning">
                    <small><strong>Warning:</strong> This action cannot be undone and will affect budget calculations.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="delete-form" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Item</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let selectedItems = [];

function toggleView(view) {
    const tableContainer = document.getElementById('table-container');
    const cardContainer = document.getElementById('card-container');
    const tableBtn = document.getElementById('table-view');
    const cardBtn = document.getElementById('card-view');

    if (view === 'table') {
        tableContainer.style.display = 'block';
        cardContainer.style.display = 'none';
        tableBtn.classList.add('active');
        cardBtn.classList.remove('active');
    } else {
        tableContainer.style.display = 'none';
        cardContainer.style.display = 'block';
        tableBtn.classList.remove('active');
        cardBtn.classList.add('active');
    }
    
    localStorage.setItem('budget-items-view', view);
}

function refreshData() {
    location.reload();
}

function exportData(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);
    window.location.href = '{{ route("budget-items.index") }}?' + params.toString();
}

function confirmDelete(itemId, itemName) {
    document.getElementById('delete-item-name').textContent = itemName;
    const baseUrl = '{{ route("budget-items.destroy", "PLACEHOLDER") }}';
    document.getElementById('delete-form').action = baseUrl.replace('PLACEHOLDER', itemId);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Selection handling
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateSelection();
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('item-checkbox')) {
        updateSelection();
    }
});

function updateSelection() {
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    selectedItems = Array.from(checkboxes).map(cb => cb.value);
    
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    if (selectedItems.length > 0) {
        bulkActions.style.display = 'block';
        selectedCount.textContent = selectedItems.length;
    } else {
        bulkActions.style.display = 'none';
    }
    
    // Update select all checkbox
    const selectAll = document.getElementById('select-all');
    const totalCheckboxes = document.querySelectorAll('.item-checkbox').length;
    selectAll.checked = selectedItems.length === totalCheckboxes;
    selectAll.indeterminate = selectedItems.length > 0 && selectedItems.length < totalCheckboxes;
}

function clearSelection() {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('select-all').checked = false;
    updateSelection();
}

function bulkAction(action) {
    if (selectedItems.length === 0) return;
    
    let message = '';
    switch(action) {
        case 'approve':
            message = `Approve ${selectedItems.length} selected items?`;
            break;
        case 'pending':
            message = `Mark ${selectedItems.length} selected items as pending?`;
            break;
        case 'delete':
            message = `Delete ${selectedItems.length} selected items? This cannot be undone.`;
            break;
    }
    
    if (confirm(message)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("budget-items.bulk-action") }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="action" value="${action}">
            <input type="hidden" name="items" value="${selectedItems.join(',')}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

// Initialize view preference
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('budget-items-view') || 'table';
    toggleView(savedView);
});
</script>
@endpush

@push('styles')
<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.btn-group-sm .btn {
    font-size: 0.875rem;
}

.badge {
    font-size: 0.75em;
}

.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
}
</style>
@endpush
@endsection
