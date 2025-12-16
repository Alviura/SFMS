@extends('layouts.responsive-dashboard')

@section('title', 'Budget Item Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Budget Item Details</h2>
            <p class="text-muted mb-0">View detailed information about this budget line item</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('budget-items.edit', $budgetItem) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-2"></i>Edit Item
            </a>
            @if($budgetItem->budget)
                <a href="{{ route('budgets.show', $budgetItem->budget) }}" class="btn btn-outline-info">
                    <i class="fas fa-chart-line me-2"></i>View Budget
                </a>
            @endif
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-cog me-2"></i>Actions
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="duplicateItem()">
                        <i class="fas fa-copy me-2"></i>Duplicate Item
                    </a></li>
                    @if($budgetItem->status == 'pending')
                        <li><a class="dropdown-item text-success" href="#" onclick="approveItem()">
                            <i class="fas fa-check me-2"></i>Approve Item
                        </a></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="rejectItem()">
                            <i class="fas fa-times me-2"></i>Reject Item
                        </a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteItem()">
                        <i class="fas fa-trash me-2"></i>Delete Item
                    </a></li>
                </ul>
            </div>
            <a href="{{ route('budget-items.index', ['budget' => $budgetItem->budget_id]) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Items
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if($budgetItem->status == 'rejected')
        <div class="alert alert-danger border-0 mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Rejected Item:</strong> This budget item has been rejected and will not count towards budget utilization.
            @if($budgetItem->rejection_reason)
                <br><small>Reason: {{ $budgetItem->rejection_reason }}</small>
            @endif
        </div>
    @elseif($budgetItem->status == 'pending')
        <div class="alert alert-warning border-0 mb-4">
            <i class="fas fa-clock me-2"></i>
            <strong>Pending Approval:</strong> This item is awaiting approval before being included in budget calculations.
        </div>
    @endif

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle text-primary me-2"></i>Item Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <h6 class="text-muted mb-2">Description</h6>
                            <h4 class="mb-0">{{ $budgetItem->description }}</h4>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted mb-2">Type</h6>
                            <span class="badge bg-{{ $budgetItem->type == 'expense' ? 'danger' : 'success' }} fs-6 px-3 py-2">
                                <i class="fas fa-{{ $budgetItem->type == 'expense' ? 'minus' : 'plus' }} me-2"></i>
                                {{ ucfirst($budgetItem->type) }}
                            </span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted mb-2">Amount</h6>
                            <h3 class="mb-0 text-{{ $budgetItem->type == 'expense' ? 'danger' : 'success' }}">
                                {{ $budgetItem->type == 'expense' ? '-' : '+' }}KSh {{ number_format($budgetItem->amount, 2) }}
                            </h3>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted mb-2">Transaction Date</h6>
                            <p class="mb-0 h5">{{ $budgetItem->transaction_date->format('M j, Y') }}</p>
                            <small class="text-muted">
                                @if($budgetItem->transaction_date->isToday())
                                    Today
                                @elseif($budgetItem->transaction_date->isYesterday())
                                    Yesterday
                                @elseif($budgetItem->transaction_date->isFuture())
                                    {{ $budgetItem->transaction_date->diffForHumans() }}
                                @else
                                    {{ $budgetItem->transaction_date->diffForHumans() }}
                                @endif
                            </small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <h6 class="text-muted mb-2">Status</h6>
                            @switch($budgetItem->status)
                                @case('approved')
                                    <span class="badge bg-success fs-6 px-3 py-2">
                                        <i class="fas fa-check me-2"></i>Approved
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger fs-6 px-3 py-2">
                                        <i class="fas fa-times me-2"></i>Rejected
                                    </span>
                                    @break
                                @case('pending')
                                    <span class="badge bg-warning fs-6 px-3 py-2">
                                        <i class="fas fa-clock me-2"></i>Pending
                                    </span>
                                    @break
                                @default
                                    <span class="badge bg-secondary fs-6 px-3 py-2">
                                        {{ ucfirst($budgetItem->status) }}
                                    </span>
                            @endswitch
                        </div>
                    </div>

                    @if($budgetItem->notes)
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-2">Notes</h6>
                                <div class="bg-light p-3 rounded">
                                    <p class="mb-0">{{ $budgetItem->notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Assignment Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-folder text-success me-2"></i>Budget Assignment
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-2">Budget</h6>
                            @if($budgetItem->budget)
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1">
                                            <a href="{{ route('budgets.show', $budgetItem->budget) }}" class="text-decoration-none">
                                                {{ $budgetItem->budget->name }}
                                            </a>
                                        </h5>
                                        <small class="text-muted">
                                            {{ ucfirst($budgetItem->budget->budget_type) }} Budget • {{ $budgetItem->budget->budget_year }}
                                        </small>
                                    </div>
                                    <span class="badge bg-{{ $budgetItem->budget->status == 'active' ? 'success' : ($budgetItem->budget->status == 'draft' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($budgetItem->budget->status) }}
                                    </span>
                                </div>
                            @else
                                <p class="text-muted mb-0">No budget assigned</p>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted mb-2">Category</h6>
                            @if($budgetItem->category)
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-light text-dark me-2">{{ $budgetItem->category->name }}</span>
                                    <small class="text-muted">{{ ucfirst($budgetItem->category->type) }} Category</small>
                                </div>
                            @else
                                <p class="text-muted mb-0">Uncategorized</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Details -->
            @if($budgetItem->reference_number || $budgetItem->vendor || $budgetItem->payment_method || $budgetItem->tax_amount)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-list text-info me-2"></i>Additional Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($budgetItem->reference_number)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted mb-2">Reference Number</h6>
                                    <p class="mb-0 fw-medium">{{ $budgetItem->reference_number }}</p>
                                </div>
                            @endif
                            @if($budgetItem->vendor)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted mb-2">Vendor/Source</h6>
                                    <p class="mb-0 fw-medium">{{ $budgetItem->vendor }}</p>
                                </div>
                            @endif
                            @if($budgetItem->payment_method)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted mb-2">Payment Method</h6>
                                    <p class="mb-0">{{ str_replace('_', ' ', ucfirst($budgetItem->payment_method)) }}</p>
                                </div>
                            @endif
                            @if($budgetItem->tax_amount && $budgetItem->tax_amount > 0)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted mb-2">Tax Amount</h6>
                                    <p class="mb-0 fw-medium">KSh {{ number_format($budgetItem->tax_amount, 2) }}</p>
                                </div>
                            @endif
                        </div>
                        
                        @if($budgetItem->tax_amount && $budgetItem->tax_amount > 0)
                            <div class="alert alert-light">
                                <strong>Total Amount Breakdown:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Base Amount: KSh {{ number_format($budgetItem->amount - $budgetItem->tax_amount, 2) }}</li>
                                    <li>Tax: KSh {{ number_format($budgetItem->tax_amount, 2) }}</li>
                                    <li><strong>Total: KSh {{ number_format($budgetItem->amount, 2) }}</strong></li>
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Recurring Information -->
            @if($budgetItem->is_recurring)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-sync text-warning me-2"></i>Recurring Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="text-muted mb-2">Frequency</h6>
                                <p class="mb-0 fw-medium">{{ ucfirst($budgetItem->recurring_frequency ?? 'Not set') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="text-muted mb-2">Recurring Until</h6>
                                <p class="mb-0 fw-medium">
                                    @if($budgetItem->recurring_until)
                                        {{ $budgetItem->recurring_until->format('M j, Y') }}
                                    @else
                                        Indefinite
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Recurring Item:</strong> This item will automatically create new entries based on the specified frequency.
                            @if($budgetItem->recurring_until)
                                The recurring pattern will end on {{ $budgetItem->recurring_until->format('M j, Y') }}.
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Related Items -->
            @if($budgetItem->is_recurring && isset($relatedItems) && $relatedItems->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-link text-secondary me-2"></i>Related Recurring Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($relatedItems as $relatedItem)
                                        <tr>
                                            <td>{{ $relatedItem->transaction_date->format('M j, Y') }}</td>
                                            <td>
                                                <span class="text-{{ $relatedItem->type == 'expense' ? 'danger' : 'success' }} fw-medium">
                                                    {{ $relatedItem->type == 'expense' ? '-' : '+' }}KSh {{ number_format($relatedItem->amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $relatedItem->status == 'approved' ? 'success' : ($relatedItem->status == 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($relatedItem->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('budget-items.show', $relatedItem) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar text-primary me-2"></i>Quick Stats
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <h2 class="mb-1 text-{{ $budgetItem->type == 'expense' ? 'danger' : 'success' }}">
                            {{ $budgetItem->type == 'expense' ? '-' : '+' }}KSh {{ number_format($budgetItem->amount, 2) }}
                        </h2>
                        <small class="text-muted">{{ ucfirst($budgetItem->type) }} Amount</small>
                    </div>
                    
                    @if($budgetItem->budget)
                        @php
                            $budgetTotal = $budgetItem->budget->total_budget ?? 0;
                            $percentageOfBudget = $budgetTotal > 0 ? ($budgetItem->amount / $budgetTotal) * 100 : 0;
                        @endphp
                        <hr>
                        <div>
                            <h4 class="mb-1">{{ number_format($percentageOfBudget, 1) }}%</h4>
                            <small class="text-muted">of Total Budget</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-history text-secondary me-2"></i>Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline small">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Created</h6>
                                <p class="mb-0 text-muted">{{ $budgetItem->created_at->format('M j, Y \a\t g:i A') }}</p>
                                @if($budgetItem->creator)
                                    <small class="text-muted">by {{ $budgetItem->creator->name }}</small>
                                @endif
                            </div>
                        </div>
                        
                        @if($budgetItem->updated_at != $budgetItem->created_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Last Updated</h6>
                                    <p class="mb-0 text-muted">{{ $budgetItem->updated_at->format('M j, Y \a\t g:i A') }}</p>
                                    @if($budgetItem->updater)
                                        <small class="text-muted">by {{ $budgetItem->updater->name }}</small>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($budgetItem->approved_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Approved</h6>
                                    <p class="mb-0 text-muted">{{ $budgetItem->approved_at->format('M j, Y \a\t g:i A') }}</p>
                                    @if($budgetItem->approver)
                                        <small class="text-muted">by {{ $budgetItem->approver->name }}</small>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($budgetItem->status == 'rejected' && $budgetItem->rejected_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Rejected</h6>
                                    <p class="mb-0 text-muted">{{ $budgetItem->rejected_at->format('M j, Y \a\t g:i A') }}</p>
                                    @if($budgetItem->rejection_reason)
                                        <small class="text-muted">Reason: {{ $budgetItem->rejection_reason }}</small>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Budget Impact -->
            @if($budgetItem->budget && $budgetItem->status == 'approved')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-impact text-warning me-2"></i>Budget Impact
                        </h6>
                    </div>
                    <div class="card-body">
                        @php
                            $budget = $budgetItem->budget;
                            $utilized = $budget->utilized_amount ?? 0;
                            $totalBudget = $budget->total_budget ?? 0;
                            $remaining = $totalBudget - $utilized;
                            $utilizationPercent = $totalBudget > 0 ? ($utilized / $totalBudget) * 100 : 0;
                        @endphp
                        
                        <div class="mb-3">
                            <small class="text-muted">Current Budget Utilization</small>
                            <div class="progress mt-1" style="height: 8px;">
                                <div class="progress-bar {{ $utilizationPercent >= 100 ? 'bg-danger' : ($utilizationPercent >= 80 ? 'bg-warning' : 'bg-success') }}" 
                                     style="width: {{ min($utilizationPercent, 100) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">{{ number_format($utilizationPercent, 1) }}%</small>
                                <small class="text-muted">KSh {{ number_format($totalBudget, 0) }}</small>
                            </div>
                        </div>
                        
                        <div class="small">
                            <div class="d-flex justify-content-between mb-1">
                                <span>This Item:</span>
                                <span class="fw-medium text-{{ $budgetItem->type == 'expense' ? 'danger' : 'success' }}">
                                    KSh {{ number_format($budgetItem->amount, 2) }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Total Utilized:</span>
                                <span class="fw-medium">KSh {{ number_format($utilized, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>{{ $remaining < 0 ? 'Over Budget:' : 'Remaining:' }}</span>
                                <span class="fw-medium {{ $remaining < 0 ? 'text-danger' : 'text-success' }}">
                                    KSh {{ number_format(abs($remaining), 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('budget-items.edit', $budgetItem) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit Item
                        </a>
                        <button class="btn btn-outline-info btn-sm" onclick="duplicateItem()">
                            <i class="fas fa-copy me-2"></i>Duplicate Item
                        </button>
                        @if($budgetItem->budget)
                            <a href="{{ route('budget-items.create', ['budget' => $budgetItem->budget_id, 'category' => $budgetItem->category_id]) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="fas fa-plus me-2"></i>Add Similar Item
                            </a>
                        @endif
                        <hr>
                        @if($budgetItem->status == 'pending')
                            <button class="btn btn-outline-success btn-sm" onclick="approveItem()">
                                <i class="fas fa-check me-2"></i>Approve
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="rejectItem()">
                                <i class="fas fa-times me-2"></i>Reject
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Budget Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to reject this budget item?</p>
                <div class="mb-3">
                    <label for="rejection_reason" class="form-label">Rejection Reason (Optional)</label>
                    <textarea class="form-control" id="rejection_reason" rows="3" placeholder="Provide a reason for rejection..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmReject()">Reject Item</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Budget Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this budget item?</p>
                <p class="text-center text-muted">
                    <strong>{{ $budgetItem->description }}</strong>
                </p>
                <div class="alert alert-warning">
                    <small><strong>Warning:</strong> This action cannot be undone and will affect budget calculations.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="delete-form" method="POST" action="{{ route('budget-items.destroy', $budgetItem) }}">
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
function duplicateItem() {
    if (confirm('Create a duplicate of this budget item?')) {
        window.location.href = '{{ route("budget-items.create") }}?duplicate={{ $budgetItem->id }}';
    }
}

function approveItem() {
    if (confirm('Approve this budget item? This will include it in budget calculations.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("budget-items.update", $budgetItem) }}';
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="status" value="approved">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function rejectItem() {
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function confirmReject() {
    const reason = document.getElementById('rejection_reason').value;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("budget-items.update", $budgetItem) }}';
    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="status" value="rejected">
        <input type="hidden" name="rejection_reason" value="${reason}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function deleteItem() {
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    top: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    margin-left: 10px;
}

.fs-6 {
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .timeline {
        padding-left: 20px;
    }
    
    .timeline-marker {
        left: -20px;
        width: 8px;
        height: 8px;
    }
}
</style>
@endpush
@endsection
