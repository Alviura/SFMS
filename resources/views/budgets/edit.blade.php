@extends('layouts.dashboard')

@section('title', 'Edit Budget')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Budget</h1>
            <p class="text-muted mb-0">Update budget information and financial planning details</p>
        </div>
        <div>
            <a href="{{ route('budgets.show', $budget) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('budgets.update', $budget) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Budget Details -->
        <div class="col-lg-8">
            <!-- Basic Budget Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-2"></i>
                        Budget Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="budget_name">Budget Name <span class="text-danger">*</span></label>
                                <input type="text" name="budget_name" id="budget_name" class="form-control @error('budget_name') is-invalid @enderror" 
                                       value="{{ old('budget_name', $budget->budget_name) }}" required
                                       placeholder="e.g., Annual Budget 2024, Q1 Operations Budget">
                                <div class="invalid-feedback">Please enter budget name.</div>
                                @error('budget_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="budget_code">Budget Code</label>
                                <input type="text" name="budget_code" id="budget_code" class="form-control @error('budget_code') is-invalid @enderror" 
                                       value="{{ old('budget_code', $budget->budget_code) }}"
                                       placeholder="e.g., BUD-2024-001, OPS-Q1">
                                @error('budget_code')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fiscal_year">Fiscal Year <span class="text-danger">*</span></label>
                                <input type="number" name="fiscal_year" id="fiscal_year" class="form-control @error('fiscal_year') is-invalid @enderror" 
                                       value="{{ old('fiscal_year', $budget->fiscal_year ?? date('Y')) }}" required
                                       min="2020" max="2099"
                                       placeholder="e.g., {{ date('Y') }}">
                                <div class="invalid-feedback">Please enter fiscal year.</div>
                                @error('fiscal_year')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="budget_type">Budget Type</label>
                                <select name="budget_type" id="budget_type" class="form-control @error('budget_type') is-invalid @enderror">
                                    <option value="annual" {{ old('budget_type', $budget->budget_type) == 'annual' ? 'selected' : '' }}>Annual Budget</option>
                                    <option value="quarterly" {{ old('budget_type', $budget->budget_type) == 'quarterly' ? 'selected' : '' }}>Quarterly Budget</option>
                                    <option value="monthly" {{ old('budget_type', $budget->budget_type) == 'monthly' ? 'selected' : '' }}>Monthly Budget</option>
                                    <option value="project" {{ old('budget_type', $budget->budget_type) == 'project' ? 'selected' : '' }}>Project Budget</option>
                                    <option value="operational" {{ old('budget_type', $budget->budget_type) == 'operational' ? 'selected' : '' }}>Operational Budget</option>
                                </select>
                                @error('budget_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                       value="{{ old('start_date', $budget->start_date ? $budget->start_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select start date.</div>
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">End Date <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                       value="{{ old('end_date', $budget->end_date ? $budget->end_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select end date.</div>
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="draft" {{ old('status', $budget->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="pending" {{ old('status', $budget->status) == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                                    <option value="approved" {{ old('status', $budget->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="active" {{ old('status', $budget->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="closed" {{ old('status', $budget->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                    <option value="cancelled" {{ old('status', $budget->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="currency">Currency</label>
                                <select name="currency" id="currency" class="form-control @error('currency') is-invalid @enderror">
                                    <option value="KSH" {{ old('currency', $budget->currency ?? 'KSH') == 'KSH' ? 'selected' : '' }}>Kenyan Shilling (KSH)</option>
                                    <option value="USD" {{ old('currency', $budget->currency) == 'USD' ? 'selected' : '' }}>US Dollar (USD)</option>
                                    <option value="EUR" {{ old('currency', $budget->currency) == 'EUR' ? 'selected' : '' }}>Euro (EUR)</option>
                                </select>
                                @error('currency')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3"
                                          placeholder="Detailed description of the budget purpose, scope, and objectives...">{{ old('description', $budget->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Budget Amounts -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave mr-2"></i>
                        Budget Amounts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="total_budget">Total Budget Amount (KSh) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="total_budget" id="total_budget" class="form-control @error('total_budget') is-invalid @enderror" 
                                       value="{{ old('total_budget', $budget->total_budget) }}" required
                                       placeholder="0.00" onchange="calculateVariance()">
                                <div class="invalid-feedback">Please enter total budget amount.</div>
                                @error('total_budget')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="allocated_amount">Allocated Amount (KSh)</label>
                                <input type="number" step="0.01" name="allocated_amount" id="allocated_amount" class="form-control" readonly
                                       value="{{ $budget->allocated_amount ?? 0 }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Sum of all budget line items</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="spent_amount">Spent Amount (KSh)</label>
                                <input type="number" step="0.01" name="spent_amount" id="spent_amount" class="form-control" readonly
                                       value="{{ $budget->spent_amount ?? 0 }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Actual expenses against budget</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="remaining_amount">Remaining Amount (KSh)</label>
                                <input type="number" step="0.01" name="remaining_amount" id="remaining_amount" class="form-control" readonly
                                       value="{{ ($budget->total_budget ?? 0) - ($budget->spent_amount ?? 0) }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Total budget minus spent amount</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="variance_amount">Variance (KSh)</label>
                                <input type="number" step="0.01" name="variance_amount" id="variance_amount" class="form-control" readonly
                                       value="{{ ($budget->total_budget ?? 0) - ($budget->allocated_amount ?? 0) }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Budget vs allocated difference</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="utilization_percentage">Utilization (%)</label>
                                <input type="number" step="0.01" name="utilization_percentage" id="utilization_percentage" class="form-control" readonly
                                       value="{{ $budget->total_budget > 0 ? round((($budget->spent_amount ?? 0) / $budget->total_budget) * 100, 2) : 0 }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Percentage of budget utilized</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Budget Management -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i>
                        Budget Management
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="department">Department/Division</label>
                                <input type="text" name="department" id="department" class="form-control @error('department') is-invalid @enderror" 
                                       value="{{ old('department', $budget->department) }}"
                                       placeholder="e.g., Operations, Marketing, IT">
                                @error('department')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="manager_name">Budget Manager</label>
                                <input type="text" name="manager_name" id="manager_name" class="form-control @error('manager_name') is-invalid @enderror" 
                                       value="{{ old('manager_name', $budget->manager_name) }}"
                                       placeholder="Name of budget manager/owner">
                                @error('manager_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="approval_level">Approval Level Required</label>
                                <select name="approval_level" id="approval_level" class="form-control @error('approval_level') is-invalid @enderror">
                                    <option value="1" {{ old('approval_level', $budget->approval_level) == '1' ? 'selected' : '' }}>Department Head</option>
                                    <option value="2" {{ old('approval_level', $budget->approval_level) == '2' ? 'selected' : '' }}>Finance Manager</option>
                                    <option value="3" {{ old('approval_level', $budget->approval_level) == '3' ? 'selected' : '' }}>General Manager</option>
                                    <option value="4" {{ old('approval_level', $budget->approval_level) == '4' ? 'selected' : '' }}>Board Approval</option>
                                </select>
                                @error('approval_level')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="review_frequency">Review Frequency</label>
                                <select name="review_frequency" id="review_frequency" class="form-control @error('review_frequency') is-invalid @enderror">
                                    <option value="monthly" {{ old('review_frequency', $budget->review_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="quarterly" {{ old('review_frequency', $budget->review_frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                    <option value="semi-annually" {{ old('review_frequency', $budget->review_frequency) == 'semi-annually' ? 'selected' : '' }}>Semi-Annually</option>
                                    <option value="annually" {{ old('review_frequency', $budget->review_frequency) == 'annually' ? 'selected' : '' }}>Annually</option>
                                </select>
                                @error('review_frequency')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Additional notes about budget assumptions, constraints, or special considerations...">{{ old('notes', $budget->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Budget Summary -->
        <div class="col-lg-4">
            <!-- Current Budget Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Budget</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="text-center mb-3">
                            <i class="fas fa-chart-pie fa-3x text-primary mb-2"></i>
                            <h5>{{ $budget->budget_name ?? 'Budget' }}</h5>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Code:</span>
                            <span class="font-weight-bold">{{ $budget->budget_code ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Fiscal Year:</span>
                            <span class="font-weight-bold">{{ $budget->fiscal_year ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Type:</span>
                            <span class="badge badge-{{ $budget->budget_type == 'annual' ? 'primary' : 'info' }}">
                                {{ ucfirst($budget->budget_type ?? 'Annual') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $budget->status == 'active' ? 'success' : ($budget->status == 'draft' ? 'secondary' : 'warning') }}">
                                {{ ucfirst($budget->status ?? 'Draft') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Period:</span>
                            <span class="font-weight-bold">
                                {{ $budget->start_date ? $budget->start_date->format('M Y') : 'N/A' }} - 
                                {{ $budget->end_date ? $budget->end_date->format('M Y') : 'N/A' }}
                            </span>
                        </div>
                        @if($budget->department)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Department:</span>
                            <span class="font-weight-bold">{{ $budget->department }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Budget Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Budget Statistics</h3>
                </div>
                <div class="card-body">
                    <div class="statistics-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Budget:</span>
                            <span class="font-weight-bold">KSh {{ number_format($budget->total_budget ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Allocated:</span>
                            <span class="font-weight-bold">KSh {{ number_format($budget->allocated_amount ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Spent:</span>
                            <span class="font-weight-bold">KSh {{ number_format($budget->spent_amount ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Remaining:</span>
                            <span class="font-weight-bold">KSh {{ number_format(($budget->total_budget ?? 0) - ($budget->spent_amount ?? 0), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Utilization:</span>
                            <span class="font-weight-bold">
                                {{ $budget->total_budget > 0 ? round((($budget->spent_amount ?? 0) / $budget->total_budget) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        @if(isset($budget->budget_items))
                        <div class="d-flex justify-content-between mb-2">
                            <span>Line Items:</span>
                            <span class="font-weight-bold">{{ $budget->budget_items->count() ?? 0 }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Management Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Management Tips</h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Budget Planning</h6>
                            <small>Set realistic budget amounts based on historical data and future projections for better accuracy</small>
                        </div>
                        
                        <div class="alert alert-success mb-3">
                            <h6><i class="fas fa-chart-line mr-2"></i>Monitoring</h6>
                            <small>Regular budget reviews help identify variances early and enable corrective actions</small>
                        </div>
                        
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Variance Control</h6>
                            <small>Establish approval processes for budget changes and maintain audit trails for accountability</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setFiscalYear()">
                            <i class="fas fa-calendar mr-2"></i>Set Current Fiscal Year
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="generateBudgetCode()">
                            <i class="fas fa-barcode mr-2"></i>Generate Budget Code
                        </button>
                        <a href="{{ route('budget-items.index', ['budget_id' => $budget->id]) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list mr-2"></i>Manage Line Items
                        </a>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="calculateBudgetTotals()">
                            <i class="fas fa-calculator mr-2"></i>Recalculate Totals
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Budget
                        </button>
                        <div>
                            <a href="{{ route('budgets.show', $budget) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Budget
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this budget?</p>
                <p class="text-center text-muted">
                    <strong>{{ $budget->budget_name ?? 'Budget' }}</strong>
                    for Fiscal Year {{ $budget->fiscal_year ?? 'N/A' }}
                </p>
                @if(isset($budget->budget_items) && $budget->budget_items->count() > 0)
                <div class="alert alert-warning">
                    <strong>Warning:</strong> This budget has {{ $budget->budget_items->count() }} line item(s). 
                    Deleting will remove all associated budget data.
                </div>
                @endif
                <p class="text-center text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('budgets.destroy', $budget) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Budget</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .statistics-info, .tips-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 .btn + .btn {
    margin-top: 0.5rem;
}
</style>
@stop

@section('js')
<script>
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Calculate variance and other budget metrics
function calculateVariance() {
    const totalBudget = parseFloat(document.getElementById('total_budget').value) || 0;
    const allocatedAmount = parseFloat(document.getElementById('allocated_amount').value) || 0;
    const spentAmount = parseFloat(document.getElementById('spent_amount').value) || 0;
    
    // Calculate remaining amount
    const remainingAmount = totalBudget - spentAmount;
    document.getElementById('remaining_amount').value = remainingAmount.toFixed(2);
    
    // Calculate variance
    const variance = totalBudget - allocatedAmount;
    document.getElementById('variance_amount').value = variance.toFixed(2);
    
    // Calculate utilization percentage
    const utilization = totalBudget > 0 ? (spentAmount / totalBudget) * 100 : 0;
    document.getElementById('utilization_percentage').value = utilization.toFixed(2);
}

// Quick actions
function setFiscalYear() {
    const currentYear = new Date().getFullYear();
    document.getElementById('fiscal_year').value = currentYear;
    
    // Set start and end dates if empty
    if (!document.getElementById('start_date').value) {
        document.getElementById('start_date').value = currentYear + '-01-01';
    }
    if (!document.getElementById('end_date').value) {
        document.getElementById('end_date').value = currentYear + '-12-31';
    }
    toastr.info('Fiscal year set to current year');
}

function generateBudgetCode() {
    const budgetType = document.getElementById('budget_type').value;
    const fiscalYear = document.getElementById('fiscal_year').value;
    const randomNum = Math.floor(Math.random() * 999) + 1;
    
    let prefix = 'BUD';
    if (budgetType === 'operational') prefix = 'OPS';
    else if (budgetType === 'project') prefix = 'PRJ';
    else if (budgetType === 'quarterly') prefix = 'QRT';
    else if (budgetType === 'monthly') prefix = 'MON';
    
    const budgetCode = `${prefix}-${fiscalYear}-${String(randomNum).padStart(3, '0')}`;
    document.getElementById('budget_code').value = budgetCode;
    toastr.success('Budget code generated: ' + budgetCode);
}

function calculateBudgetTotals() {
    // This would typically call an API to recalculate totals from budget items
    toastr.info('Budget totals recalculated');
    calculateVariance();
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Date validation
$('#start_date, #end_date').on('change', function() {
    const startDate = new Date($('#start_date').val());
    const endDate = new Date($('#end_date').val());
    
    if (startDate && endDate && startDate >= endDate) {
        toastr.error('End date must be after start date');
        $(this).val('');
    }
});

// Initialize calculations on page load
$(document).ready(function() {
    calculateVariance();
});
</script>
@stop
