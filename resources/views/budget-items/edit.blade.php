@extends('layouts.responsive-dashboard')

@section('title', 'Edit Budget Item')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Edit Budget Item</h2>
            <p class="text-muted mb-0">Update budget line item details and information</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('budget-items.show', $budgetItem) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-2"></i>View Item
            </a>
            @if($budgetItem->budget)
                <a href="{{ route('budgets.show', $budgetItem->budget) }}" class="btn btn-outline-success">
                    <i class="fas fa-chart-line me-2"></i>View Budget
                </a>
            @endif
            <a href="{{ route('budget-items.index', ['budget' => $budgetItem->budget_id]) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Items
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    @if($budgetItem->status == 'approved')
        <div class="alert alert-info border-0 mb-4">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Approved Item:</strong> This item has been approved. Changes will require re-approval and may affect budget calculations.
        </div>
    @elseif($budgetItem->status == 'rejected')
        <div class="alert alert-warning border-0 mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Rejected Item:</strong> This item was rejected. You can edit and resubmit for approval.
            @if($budgetItem->rejection_reason)
                <br><small>Rejection Reason: {{ $budgetItem->rejection_reason }}</small>
            @endif
        </div>
    @endif

    <form action="{{ route('budget-items.update', $budgetItem) }}" method="POST" id="budgetItemForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Main Form -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle text-primary me-2"></i>Item Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="description" class="form-label required">Description</label>
                                <input type="text" class="form-control @error('description') is-invalid @enderror" 
                                       id="description" name="description" value="{{ old('description', $budgetItem->description) }}" required
                                       placeholder="e.g., Veterinary Services for Herd Health Check">
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="type" class="form-label required">Type</label>
                                <select class="form-select @error('type') is-invalid @enderror" 
                                        id="type" name="type" required onchange="updateTypeSelection()">
                                    <option value="">Select Type</option>
                                    <option value="expense" {{ old('type', $budgetItem->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                                    <option value="revenue" {{ old('type', $budgetItem->type) == 'revenue' ? 'selected' : '' }}>Revenue</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="amount" class="form-label required">Amount (KSh)</label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount', $budgetItem->amount) }}" required
                                       placeholder="0.00" onchange="updateCalculations()">
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="transaction_date" class="form-label required">Date</label>
                                <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" 
                                       id="transaction_date" name="transaction_date" 
                                       value="{{ old('transaction_date', $budgetItem->transaction_date?->format('Y-m-d')) }}" required>
                                @error('transaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" onchange="updateStatusInfo()">
                                    <option value="pending" {{ old('status', $budgetItem->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status', $budgetItem->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status', $budgetItem->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <div id="status-help" class="form-text"></div>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Additional notes, details, or justification for this budget item">{{ old('notes', $budgetItem->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Budget & Category Assignment -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-folder text-success me-2"></i>Assignment
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="budget_id" class="form-label required">Budget</label>
                                <select class="form-select @error('budget_id') is-invalid @enderror" 
                                        id="budget_id" name="budget_id" required onchange="loadBudgetCategories()">
                                    <option value="">Select Budget</option>
                                    @foreach($budgets ?? [] as $budgetOption)
                                        <option value="{{ $budgetOption->id }}" 
                                                data-status="{{ $budgetOption->status }}"
                                                {{ old('budget_id', $budgetItem->budget_id) == $budgetOption->id ? 'selected' : '' }}>
                                            {{ $budgetOption->name }} ({{ $budgetOption->budget_year }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('budget_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Select Category (Optional)</option>
                                    @foreach($categories ?? [] as $categoryOption)
                                        <option value="{{ $categoryOption->id }}" 
                                                data-type="{{ $categoryOption->type }}"
                                                {{ old('category_id', $budgetItem->category_id) == $categoryOption->id ? 'selected' : '' }}>
                                            {{ $categoryOption->name }} ({{ ucfirst($categoryOption->type) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Categories help organize and track different types of expenses/revenues</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-cog text-info me-2"></i>Additional Information
                            </h5>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleAdvancedOptions()">
                                <i class="fas fa-chevron-down me-1"></i>
                                <span id="advanced-toggle-text">{{ ($budgetItem->reference_number || $budgetItem->vendor || $budgetItem->payment_method || $budgetItem->tax_amount || $budgetItem->is_recurring) ? 'Hide Options' : 'Show Options' }}</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body" id="advanced-options" style="display: {{ ($budgetItem->reference_number || $budgetItem->vendor || $budgetItem->payment_method || $budgetItem->tax_amount || $budgetItem->is_recurring) ? 'block' : 'none' }};">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reference_number" class="form-label">Reference Number</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                                       id="reference_number" name="reference_number" value="{{ old('reference_number', $budgetItem->reference_number) }}"
                                       placeholder="e.g., INV-2024-001, RCP-001">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Invoice number, receipt number, or other reference</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vendor" class="form-label">Vendor/Source</label>
                                <input type="text" class="form-control @error('vendor') is-invalid @enderror" 
                                       id="vendor" name="vendor" value="{{ old('vendor', $budgetItem->vendor) }}"
                                       placeholder="e.g., ABC Veterinary Services">
                                @error('vendor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Who you paid or received payment from</div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method">
                                    <option value="">Select Method</option>
                                    <option value="cash" {{ old('payment_method', $budgetItem->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method', $budgetItem->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="mobile_money" {{ old('payment_method', $budgetItem->payment_method) == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="check" {{ old('payment_method', $budgetItem->payment_method) == 'check' ? 'selected' : '' }}>Check</option>
                                    <option value="card" {{ old('payment_method', $budgetItem->payment_method) == 'card' ? 'selected' : '' }}>Card</option>
                                    <option value="other" {{ old('payment_method', $budgetItem->payment_method) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="tax_amount" class="form-label">Tax Amount (KSh)</label>
                                <input type="number" step="0.01" class="form-control @error('tax_amount') is-invalid @enderror" 
                                       id="tax_amount" name="tax_amount" value="{{ old('tax_amount', $budgetItem->tax_amount ?? '0') }}"
                                       placeholder="0.00" onchange="updateCalculations()">
                                @error('tax_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="is_recurring" class="form-label">Recurring Item</label>
                                <select class="form-select @error('is_recurring') is-invalid @enderror" 
                                        id="is_recurring" name="is_recurring" onchange="toggleRecurringOptions()">
                                    <option value="0" {{ old('is_recurring', $budgetItem->is_recurring) == '0' ? 'selected' : '' }}>One-time</option>
                                    <option value="1" {{ old('is_recurring', $budgetItem->is_recurring) == '1' ? 'selected' : '' }}>Recurring</option>
                                </select>
                                @error('is_recurring')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Recurring Options -->
                        <div id="recurring-options" style="display: {{ $budgetItem->is_recurring ? 'block' : 'none' }};" class="row mt-3 pt-3 border-top">
                            <div class="col-md-6 mb-3">
                                <label for="recurring_frequency" class="form-label">Frequency</label>
                                <select class="form-select @error('recurring_frequency') is-invalid @enderror" 
                                        id="recurring_frequency" name="recurring_frequency">
                                    <option value="">Select Frequency</option>
                                    <option value="weekly" {{ old('recurring_frequency', $budgetItem->recurring_frequency) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('recurring_frequency', $budgetItem->recurring_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="quarterly" {{ old('recurring_frequency', $budgetItem->recurring_frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="annually" {{ old('recurring_frequency', $budgetItem->recurring_frequency) == 'annually' ? 'selected' : '' }}>Annually</option>
                                </select>
                                @error('recurring_frequency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="recurring_until" class="form-label">Recurring Until</label>
                                <input type="date" class="form-control @error('recurring_until') is-invalid @enderror" 
                                       id="recurring_until" name="recurring_until" 
                                       value="{{ old('recurring_until', $budgetItem->recurring_until?->format('Y-m-d')) }}">
                                @error('recurring_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Leave empty for indefinite recurring</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between">
                    <div>
                        <button type="button" class="btn btn-outline-info" onclick="previewChanges()">
                            <i class="fas fa-eye me-2"></i>Preview Changes
                        </button>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('budget-items.show', $budgetItem) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" id="submit-button">
                            <i class="fas fa-save me-2"></i>Update Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Current vs Updated Comparison -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-exchange-alt text-primary me-2"></i>Changes Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <small class="text-muted">Current Amount</small>
                                <h5 class="mb-1 text-{{ $budgetItem->type == 'expense' ? 'danger' : 'success' }}">
                                    {{ $budgetItem->type == 'expense' ? '-' : '+' }}KSh {{ number_format($budgetItem->amount, 2) }}
                                </h5>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Updated Amount</small>
                                <h5 class="mb-1" id="updated-amount">
                                    <span id="updated-amount-text">KSh {{ number_format($budgetItem->amount, 2) }}</span>
                                </h5>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div id="change-indicator" class="text-center" style="display: none;">
                            <div class="alert alert-warning py-2">
                                <small><strong>Change:</strong> <span id="change-amount"></span></small>
                            </div>
                        </div>
                        
                        <dl class="row mb-0 small">
                            <dt class="col-sm-5">Base Amount:</dt>
                            <dd class="col-sm-7" id="summary-base">KSh {{ number_format(($budgetItem->amount ?? 0) - ($budgetItem->tax_amount ?? 0), 2) }}</dd>
                            
                            <dt class="col-sm-5">Tax Amount:</dt>
                            <dd class="col-sm-7" id="summary-tax">KSh {{ number_format($budgetItem->tax_amount ?? 0, 2) }}</dd>
                            
                            <dt class="col-sm-5">Total Amount:</dt>
                            <dd class="col-sm-7"><strong id="summary-total">KSh {{ number_format($budgetItem->amount ?? 0, 2) }}</strong></dd>
                        </dl>
                    </div>
                </div>

                <!-- Budget Impact -->
                @if($budgetItem->budget)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-pie text-info me-2"></i>Budget Impact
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
                            
                            <div class="mt-3" id="impact-warning" style="display: none;">
                                <div class="alert alert-warning small mb-0">
                                    <strong>Impact:</strong>
                                    <div id="impact-text"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Edit History -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-history text-secondary me-2"></i>Edit History
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <div class="mb-2">
                                <strong>Created:</strong><br>
                                {{ $budgetItem->created_at->format('M j, Y \a\t g:i A') }}
                                @if($budgetItem->creator)
                                    <br><span class="text-muted">by {{ $budgetItem->creator->name }}</span>
                                @endif
                            </div>
                            <div class="mb-2">
                                <strong>Last Updated:</strong><br>
                                {{ $budgetItem->updated_at->format('M j, Y \a\t g:i A') }}
                                @if($budgetItem->updater)
                                    <br><span class="text-muted">by {{ $budgetItem->updater->name }}</span>
                                @endif
                            </div>
                            @if($budgetItem->approved_at)
                            <div class="mb-2">
                                <strong>Approved:</strong><br>
                                {{ $budgetItem->approved_at->format('M j, Y \a\t g:i A') }}
                                @if($budgetItem->approver)
                                    <br><span class="text-muted">by {{ $budgetItem->approver->name }}</span>
                                @endif
                            </div>
                            @endif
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
                            <a href="{{ route('budget-items.show', $budgetItem) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                            <button class="btn btn-outline-secondary btn-sm" onclick="duplicateItem()">
                                <i class="fas fa-copy me-2"></i>Duplicate Item
                            </button>
                            @if($budgetItem->budget)
                                <a href="{{ route('budget-items.create', ['budget' => $budgetItem->budget_id, 'category' => $budgetItem->category_id]) }}" 
                                   class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-plus me-2"></i>Add Similar Item
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Changes Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="preview-content">
                <!-- Preview content will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitForm()">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const originalAmount = {{ $budgetItem->amount ?? 0 }};
const originalType = '{{ $budgetItem->type }}';

function updateTypeSelection() {
    const type = document.getElementById('type').value;
    const updatedAmountElement = document.getElementById('updated-amount-text');
    
    // Filter categories based on type
    filterCategoriesByType(type);
    updateCalculations();
    updateChangeIndicator();
}

function filterCategoriesByType(selectedType) {
    const categorySelect = document.getElementById('category_id');
    const options = categorySelect.querySelectorAll('option');
    
    options.forEach(option => {
        if (option.value === '') return; // Keep the default option
        
        const optionType = option.getAttribute('data-type');
        if (selectedType && optionType && optionType !== selectedType) {
            option.style.display = 'none';
        } else {
            option.style.display = 'block';
        }
    });
}

function updateCalculations() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const taxAmount = parseFloat(document.getElementById('tax_amount').value) || 0;
    const totalAmount = amount + taxAmount;
    const type = document.getElementById('type').value;
    
    // Update summary
    document.getElementById('summary-base').textContent = 'KSh ' + (totalAmount - taxAmount).toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-tax').textContent = 'KSh ' + taxAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-total').textContent = 'KSh ' + totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    
    // Update the updated amount display
    const updatedAmountElement = document.getElementById('updated-amount-text');
    const sign = type === 'expense' ? '-' : (type === 'revenue' ? '+' : '');
    updatedAmountElement.textContent = sign + 'KSh ' + totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    updatedAmountElement.className = type === 'expense' ? 'text-danger' : (type === 'revenue' ? 'text-success' : '');
    
    updateChangeIndicator();
    showBudgetImpact(totalAmount);
}

function updateChangeIndicator() {
    const currentAmount = parseFloat(document.getElementById('amount').value) || 0;
    const currentType = document.getElementById('type').value;
    const change = currentAmount - originalAmount;
    const changeIndicator = document.getElementById('change-indicator');
    const changeAmountElement = document.getElementById('change-amount');
    
    if (change !== 0 || currentType !== originalType) {
        changeIndicator.style.display = 'block';
        if (change > 0) {
            changeAmountElement.textContent = '+KSh ' + change.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' increase';
            changeAmountElement.className = 'text-success';
        } else if (change < 0) {
            changeAmountElement.textContent = '-KSh ' + Math.abs(change).toLocaleString('en-US', {minimumFractionDigits: 2}) + ' decrease';
            changeAmountElement.className = 'text-danger';
        } else if (currentType !== originalType) {
            changeAmountElement.textContent = 'Type changed from ' + originalType + ' to ' + currentType;
            changeAmountElement.className = 'text-info';
        }
    } else {
        changeIndicator.style.display = 'none';
    }
}

function showBudgetImpact(amount) {
    const impactWarning = document.getElementById('impact-warning');
    const impactText = document.getElementById('impact-text');
    const type = document.getElementById('type').value;
    const originalAmountValue = {{ $budgetItem->amount ?? 0 }};
    const difference = amount - originalAmountValue;
    
    if (difference !== 0 && type) {
        impactWarning.style.display = 'block';
        const impact = (type === 'expense') ? 
            (difference > 0 ? 'increase' : 'decrease') : 
            (difference > 0 ? 'increase' : 'decrease');
        
        impactText.innerHTML = `Changes will ${impact} budget utilization by <strong>KSh ${Math.abs(difference).toLocaleString('en-US', {minimumFractionDigits: 2})}</strong>`;
    } else {
        impactWarning.style.display = 'none';
    }
}

function updateStatusInfo() {
    const status = document.getElementById('status').value;
    const helpText = document.getElementById('status-help');
    
    switch(status) {
        case 'pending':
            helpText.textContent = 'Item requires approval before affecting budget calculations';
            helpText.className = 'form-text text-warning';
            break;
        case 'approved':
            helpText.textContent = 'Item is approved and included in budget calculations';
            helpText.className = 'form-text text-success';
            break;
        case 'rejected':
            helpText.textContent = 'Item is rejected and excluded from budget calculations';
            helpText.className = 'form-text text-danger';
            break;
    }
}

function toggleAdvancedOptions() {
    const options = document.getElementById('advanced-options');
    const toggleText = document.getElementById('advanced-toggle-text');
    const icon = document.querySelector('#advanced-toggle-text').previousElementSibling;
    
    if (options.style.display === 'none') {
        options.style.display = 'block';
        toggleText.textContent = 'Hide Options';
        icon.className = 'fas fa-chevron-up me-1';
    } else {
        options.style.display = 'none';
        toggleText.textContent = 'Show Options';
        icon.className = 'fas fa-chevron-down me-1';
    }
}

function toggleRecurringOptions() {
    const isRecurring = document.getElementById('is_recurring').value;
    const recurringOptions = document.getElementById('recurring-options');
    
    if (isRecurring === '1') {
        recurringOptions.style.display = 'block';
    } else {
        recurringOptions.style.display = 'none';
    }
}

function loadBudgetCategories() {
    const budgetId = document.getElementById('budget_id').value;
    if (!budgetId) return;
    
    // This would normally make an AJAX request to load categories for the selected budget
    console.log('Loading categories for budget:', budgetId);
}

function previewChanges() {
    // Build preview content
    const description = document.getElementById('description').value || 'No description';
    const type = document.getElementById('type').value || 'Not selected';
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const date = document.getElementById('transaction_date').value || 'Not set';
    const notes = document.getElementById('notes').value || 'No notes';
    
    const originalData = {
        description: {!! json_encode($budgetItem->description ?? '') !!},
        type: {!! json_encode($budgetItem->type ?? '') !!},
        amount: {{ $budgetItem->amount ?? 0 }},
        date: {!! json_encode($budgetItem->transaction_date?->format("Y-m-d") ?? '') !!},
        notes: {!! json_encode($budgetItem->notes ?? '') !!}
    };
    
    const previewContent = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-danger">Current Values</h6>
                <dl class="row">
                    <dt class="col-sm-4">Description:</dt>
                    <dd class="col-sm-8">${originalData.description}</dd>
                    
                    <dt class="col-sm-4">Type:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-${originalData.type === 'expense' ? 'danger' : 'success'}">
                            ${originalData.type.charAt(0).toUpperCase() + originalData.type.slice(1)}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Amount:</dt>
                    <dd class="col-sm-8">KSh ${originalData.amount.toLocaleString('en-US', {minimumFractionDigits: 2})}</dd>
                    
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">${originalData.date ? new Date(originalData.date).toLocaleDateString() : 'Not set'}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <h6 class="text-success">Updated Values</h6>
                <dl class="row">
                    <dt class="col-sm-4">Description:</dt>
                    <dd class="col-sm-8">${description}</dd>
                    
                    <dt class="col-sm-4">Type:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-${type === 'expense' ? 'danger' : 'success'}">
                            ${type.charAt(0).toUpperCase() + type.slice(1)}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Amount:</dt>
                    <dd class="col-sm-8">KSh ${amount.toLocaleString('en-US', {minimumFractionDigits: 2})}</dd>
                    
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">${new Date(date).toLocaleDateString()}</dd>
                </dl>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-12">
                <h6>Changes Summary:</h6>
                <ul class="list-unstyled">
                    ${description !== originalData.description ? `<li><span class="text-info">Description changed</span></li>` : ''}
                    ${type !== originalData.type ? `<li><span class="text-info">Type changed from ${originalData.type} to ${type}</span></li>` : ''}
                    ${amount !== originalData.amount ? `<li><span class="text-info">Amount changed by KSh ${(amount - originalData.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</span></li>` : ''}
                    ${date !== originalData.date ? `<li><span class="text-info">Date changed</span></li>` : ''}
                </ul>
                ${description === originalData.description && type === originalData.type && amount === originalData.amount && date === originalData.date ? '<em class="text-muted">No changes detected</em>' : ''}
            </div>
        </div>
    `;
    
    document.getElementById('preview-content').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function duplicateItem() {
    if (confirm('Create a duplicate of this budget item?')) {
        window.location.href = '{{ route("budget-items.create") }}?duplicate={{ $budgetItem->id }}';
    }
}

function submitForm() {
    document.getElementById('budgetItemForm').submit();
}

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    // Set initial calculations
    updateCalculations();
    updateStatusInfo();
    
    // Add input event listeners
    document.getElementById('amount').addEventListener('input', updateCalculations);
    document.getElementById('tax_amount').addEventListener('input', updateCalculations);
    document.getElementById('type').addEventListener('change', updateTypeSelection);
    
    // Initialize recurring options visibility
    toggleRecurringOptions();
    
    // Initialize filter for categories based on current type
    const currentType = document.getElementById('type').value;
    if (currentType) {
        filterCategoriesByType(currentType);
    }
});
</script>
@endpush

@push('styles')
<style>
.required::after {
    content: ' *';
    color: #dc3545;
}

.form-control:focus,
.form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.alert-light {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-bottom: 0.5rem;
        border-radius: 0.375rem !important;
    }
}
</style>
@endpush
@endsection
