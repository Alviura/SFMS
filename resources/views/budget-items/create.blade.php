@extends('layouts.responsive-dashboard')

@section('title', 'Add Budget Item')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Add Budget Item</h2>
            <p class="text-muted mb-0">Create a new budget line item for expense or revenue tracking</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(request('budget'))
                <a href="{{ route('budgets.show', request('budget')) }}" class="btn btn-outline-info">
                    <i class="fas fa-chart-line me-2"></i>View Budget
                </a>
            @endif
            <a href="{{ route('budget-items.index', request()->only(['budget', 'category'])) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Items
            </a>
        </div>
    </div>

    <!-- Budget Context -->
    @if(request('budget') && isset($budget))
        <div class="alert alert-info border-0 mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-3 fa-lg"></i>
                <div class="flex-grow-1">
                    <h6 class="mb-1">Budget: {{ $budget->name }}</h6>
                    <small class="mb-0">
                        {{ ucfirst($budget->budget_type) }} Budget • {{ $budget->budget_year }}
                        @if($budget->total_budget)
                            • Available: KSh {{ number_format(($budget->total_budget ?? 0) - ($budget->utilized_amount ?? 0), 2) }}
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

    <form action="{{ route('budget-items.store') }}" method="POST" id="budgetItemForm">
        @csrf
        @if(request('budget'))
            <input type="hidden" name="budget_id" value="{{ request('budget') }}">
        @endif
        @if(request('category'))
            <input type="hidden" name="category_id" value="{{ request('category') }}">
        @endif
        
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
                                       id="description" name="description" value="{{ old('description') }}" required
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
                                    <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                                    <option value="revenue" {{ old('type') == 'revenue' ? 'selected' : '' }}>Revenue</option>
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
                                       id="amount" name="amount" value="{{ old('amount') }}" required
                                       placeholder="0.00" onchange="updateCalculations()">
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="transaction_date" class="form-label required">Date</label>
                                <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" 
                                       id="transaction_date" name="transaction_date" 
                                       value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                                @error('transaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status">
                                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Additional notes, details, or justification for this budget item">{{ old('notes') }}</textarea>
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
                            @if(!request('budget'))
                            <div class="col-md-6 mb-3">
                                <label for="budget_id" class="form-label required">Budget</label>
                                <select class="form-select @error('budget_id') is-invalid @enderror" 
                                        id="budget_id" name="budget_id" required onchange="loadBudgetCategories()">
                                    <option value="">Select Budget</option>
                                    @foreach($budgets ?? [] as $budgetOption)
                                        <option value="{{ $budgetOption->id }}" 
                                                data-status="{{ $budgetOption->status }}"
                                                {{ old('budget_id') == $budgetOption->id ? 'selected' : '' }}>
                                            {{ $budgetOption->name }} ({{ $budgetOption->budget_year }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('budget_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif
                            
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Select Category (Optional)</option>
                                    @foreach($categories ?? [] as $categoryOption)
                                        <option value="{{ $categoryOption->id }}" 
                                                data-type="{{ $categoryOption->type }}"
                                                {{ old('category_id', request('category')) == $categoryOption->id ? 'selected' : '' }}>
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
                        
                        <!-- Category Quick Add -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-light border">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">
                                                <i class="fas fa-lightbulb me-1"></i>
                                                Need a new category? You can add one quickly here.
                                            </small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="showAddCategoryForm()">
                                            <i class="fas fa-plus me-1"></i>Add Category
                                        </button>
                                    </div>
                                    
                                    <!-- Quick Add Category Form (Hidden) -->
                                    <div id="quick-category-form" style="display: none;" class="mt-3 pt-3 border-top">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" id="quick_category_name" 
                                                       placeholder="Category name">
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select" id="quick_category_type">
                                                    <option value="expense">Expense</option>
                                                    <option value="revenue">Revenue</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-success btn-sm" onclick="addQuickCategory()">
                                                        <i class="fas fa-check me-1"></i>Add
                                                    </button>
                                                    <button type="button" class="btn btn-secondary btn-sm" onclick="hideAddCategoryForm()">
                                                        <i class="fas fa-times me-1"></i>Cancel
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                <span id="advanced-toggle-text">Show Options</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body" id="advanced-options" style="display: none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reference_number" class="form-label">Reference Number</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" 
                                       id="reference_number" name="reference_number" value="{{ old('reference_number') }}"
                                       placeholder="e.g., INV-2024-001, RCP-001">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Invoice number, receipt number, or other reference</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vendor" class="form-label">Vendor/Source</label>
                                <input type="text" class="form-control @error('vendor') is-invalid @enderror" 
                                       id="vendor" name="vendor" value="{{ old('vendor') }}"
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
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                                    <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                                    <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="tax_amount" class="form-label">Tax Amount (KSh)</label>
                                <input type="number" step="0.01" class="form-control @error('tax_amount') is-invalid @enderror" 
                                       id="tax_amount" name="tax_amount" value="{{ old('tax_amount', '0') }}"
                                       placeholder="0.00" onchange="updateCalculations()">
                                @error('tax_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="is_recurring" class="form-label">Recurring Item</label>
                                <select class="form-select @error('is_recurring') is-invalid @enderror" 
                                        id="is_recurring" name="is_recurring" onchange="toggleRecurringOptions()">
                                    <option value="0" {{ old('is_recurring', '0') == '0' ? 'selected' : '' }}>One-time</option>
                                    <option value="1" {{ old('is_recurring') == '1' ? 'selected' : '' }}>Recurring</option>
                                </select>
                                @error('is_recurring')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Recurring Options (Hidden by default) -->
                        <div id="recurring-options" style="display: none;" class="row mt-3 pt-3 border-top">
                            <div class="col-md-6 mb-3">
                                <label for="recurring_frequency" class="form-label">Frequency</label>
                                <select class="form-select @error('recurring_frequency') is-invalid @enderror" 
                                        id="recurring_frequency" name="recurring_frequency">
                                    <option value="">Select Frequency</option>
                                    <option value="weekly" {{ old('recurring_frequency') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('recurring_frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="quarterly" {{ old('recurring_frequency') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="annually" {{ old('recurring_frequency') == 'annually' ? 'selected' : '' }}>Annually</option>
                                </select>
                                @error('recurring_frequency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="recurring_until" class="form-label">Recurring Until</label>
                                <input type="date" class="form-control @error('recurring_until') is-invalid @enderror" 
                                       id="recurring_until" name="recurring_until" value="{{ old('recurring_until') }}">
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
                        <button type="button" class="btn btn-outline-info" onclick="previewItem()">
                            <i class="fas fa-eye me-2"></i>Preview
                        </button>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('budget-items.index', request()->only(['budget', 'category'])) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success" id="submit-button">
                            <i class="fas fa-save me-2"></i>Create Item
                        </button>
                        <button type="submit" name="save_and_add" value="1" class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i>Save & Add Another
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Summary -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-calculator text-primary me-2"></i>Item Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <h4 class="mb-1" id="summary-amount">KSh 0.00</h4>
                            <p class="text-muted mb-0">
                                <span id="summary-type-icon" class="me-1"></span>
                                <span id="summary-type-text">Select type</span>
                            </p>
                        </div>
                        
                        <hr>
                        
                        <dl class="row mb-0 small">
                            <dt class="col-sm-5">Base Amount:</dt>
                            <dd class="col-sm-7" id="summary-base">KSh 0.00</dd>
                            
                            <dt class="col-sm-5">Tax Amount:</dt>
                            <dd class="col-sm-7" id="summary-tax">KSh 0.00</dd>
                            
                            <dt class="col-sm-5">Total Amount:</dt>
                            <dd class="col-sm-7"><strong id="summary-total">KSh 0.00</strong></dd>
                        </dl>
                        
                        <div class="mt-3" id="budget-impact" style="display: none;">
                            <div class="alert alert-info small mb-0">
                                <strong>Budget Impact:</strong>
                                <div id="budget-impact-text"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-lightbulb text-warning me-2"></i>Quick Tips
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <div class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong>Be Specific:</strong> Use clear, descriptive names for easy tracking.
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong>Add Notes:</strong> Include details like purpose or justification.
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong>Use Categories:</strong> Organize items for better analysis.
                            </div>
                            <div class="mb-0">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong>Reference Numbers:</strong> Include invoice or receipt numbers.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-history text-secondary me-2"></i>Recent Items
                        </h6>
                    </div>
                    <div class="card-body">
                        @if(isset($recentItems) && $recentItems->count() > 0)
                            @foreach($recentItems as $recentItem)
                                <div class="d-flex justify-content-between align-items-start mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <div class="flex-grow-1">
                                        <small class="fw-medium">{{ Str::limit($recentItem->description, 30) }}</small>
                                        <br><small class="text-muted">{{ $recentItem->transaction_date->format('M j') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-{{ $recentItem->type == 'expense' ? 'danger' : 'success' }} fw-medium">
                                            {{ $recentItem->type == 'expense' ? '-' : '+' }}KSh {{ number_format($recentItem->amount, 0) }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted mb-0 small">No recent items found.</p>
                        @endif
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
                <h5 class="modal-title">Item Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="preview-content">
                <!-- Preview content will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" onclick="submitForm()">
                    <i class="fas fa-save me-2"></i>Create Item
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateTypeSelection() {
    const type = document.getElementById('type').value;
    const icon = document.getElementById('summary-type-icon');
    const text = document.getElementById('summary-type-text');
    
    if (type === 'expense') {
        icon.innerHTML = '<i class="fas fa-minus text-danger"></i>';
        text.textContent = 'Expense';
        text.className = 'text-danger';
    } else if (type === 'revenue') {
        icon.innerHTML = '<i class="fas fa-plus text-success"></i>';
        text.textContent = 'Revenue';
        text.className = 'text-success';
    } else {
        icon.innerHTML = '';
        text.textContent = 'Select type';
        text.className = 'text-muted';
    }
    
    // Filter categories based on type
    filterCategoriesByType(type);
    updateCalculations();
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
    
    // Update summary
    document.getElementById('summary-amount').textContent = 'KSh ' + totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-base').textContent = 'KSh ' + amount.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-tax').textContent = 'KSh ' + taxAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('summary-total').textContent = 'KSh ' + totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2});
    
    // Show budget impact if budget is selected
    showBudgetImpact(totalAmount);
}

function showBudgetImpact(amount) {
    const budgetId = document.getElementById('budget_id')?.value || '{{ request("budget") }}';
    if (budgetId && amount > 0) {
        const budgetImpact = document.getElementById('budget-impact');
        const budgetImpactText = document.getElementById('budget-impact-text');
        const type = document.getElementById('type').value;
        
        if (type) {
            budgetImpact.style.display = 'block';
            const impact = type === 'expense' ? 'decrease' : 'increase';
            budgetImpactText.innerHTML = `This ${type} will ${impact} the budget utilization by <strong>KSh ${amount.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong>`;
        } else {
            budgetImpact.style.display = 'none';
        }
    } else {
        document.getElementById('budget-impact').style.display = 'none';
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

function showAddCategoryForm() {
    document.getElementById('quick-category-form').style.display = 'block';
}

function hideAddCategoryForm() {
    document.getElementById('quick-category-form').style.display = 'none';
    document.getElementById('quick_category_name').value = '';
}

function addQuickCategory() {
    const name = document.getElementById('quick_category_name').value;
    const type = document.getElementById('quick_category_type').value;
    
    if (!name.trim()) {
        alert('Please enter a category name');
        return;
    }
    
    // This would normally make an AJAX request to create the category
    // For now, we'll just add it to the dropdown
    const categorySelect = document.getElementById('category_id');
    const option = document.createElement('option');
    option.value = 'new_' + Date.now(); // Temporary ID
    option.textContent = name + ' (' + type.charAt(0).toUpperCase() + type.slice(1) + ')';
    option.setAttribute('data-type', type);
    option.selected = true;
    categorySelect.appendChild(option);
    
    hideAddCategoryForm();
    alert('Category added! Note: This is a temporary addition for preview. The category will be created when you save the item.');
}

function loadBudgetCategories() {
    const budgetId = document.getElementById('budget_id').value;
    if (!budgetId) return;
    
    // This would normally make an AJAX request to load categories for the selected budget
    console.log('Loading categories for budget:', budgetId);
}

function previewItem() {
    // Build preview content
    const description = document.getElementById('description').value || 'No description';
    const type = document.getElementById('type').value || 'Not selected';
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const date = document.getElementById('transaction_date').value || 'Not set';
    const notes = document.getElementById('notes').value || 'No notes';
    
    const previewContent = `
        <div class="row">
            <div class="col-md-8">
                <h6 class="text-primary">Item Details</h6>
                <dl class="row">
                    <dt class="col-sm-4">Description:</dt>
                    <dd class="col-sm-8">${description}</dd>
                    
                    <dt class="col-sm-4">Type:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-${type === 'expense' ? 'danger' : 'success'}">
                            <i class="fas fa-${type === 'expense' ? 'minus' : 'plus'} me-1"></i>
                            ${type.charAt(0).toUpperCase() + type.slice(1)}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Amount:</dt>
                    <dd class="col-sm-8">
                        <strong class="text-${type === 'expense' ? 'danger' : 'success'}">
                            ${type === 'expense' ? '-' : '+'}KSh ${amount.toLocaleString('en-US', {minimumFractionDigits: 2})}
                        </strong>
                    </dd>
                    
                    <dt class="col-sm-4">Date:</dt>
                    <dd class="col-sm-8">${new Date(date).toLocaleDateString()}</dd>
                    
                    <dt class="col-sm-4">Notes:</dt>
                    <dd class="col-sm-8">${notes}</dd>
                </dl>
            </div>
            <div class="col-md-4">
                <div class="alert alert-light">
                    <h6>Summary</h6>
                    <div class="text-center">
                        <h4 class="text-${type === 'expense' ? 'danger' : 'success'}">${type === 'expense' ? '-' : '+'}KSh ${amount.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                        <small class="text-muted">${type} item</small>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('preview-content').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function submitForm() {
    document.getElementById('budgetItemForm').submit();
}

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    // Set initial calculations
    updateCalculations();
    
    // Add input event listeners
    document.getElementById('amount').addEventListener('input', updateCalculations);
    document.getElementById('tax_amount').addEventListener('input', updateCalculations);
    
    // Initialize recurring options visibility
    toggleRecurringOptions();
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
