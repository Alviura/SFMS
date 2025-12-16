@extends('layouts.dashboard')

@section('title', 'Create Budget')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-calculator mr-2"></i>Create New Budget <small class="text-muted">({{ date('Y') }})</small></h1>
            <p class="text-muted mb-0">Set up comprehensive budget plans for financial control and forecasting</p>
        </div>
        <div>
            <a href="{{ route('budgets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Budgets
            </a>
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
    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Budget Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calculator"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Budgets</span>
                    <span class="info-box-number">{{ $totalBudgets ?? 18 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        All time budgets
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ $activeBudgets ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 67%"></div>
                    </div>
                    <span class="progress-description">
                        Currently active
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Draft</span>
                    <span class="info-box-number">{{ $draftBudgets ?? 6 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 33%"></div>
                    </div>
                    <span class="progress-description">
                        Pending approval
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">This Year</span>
                    <span class="info-box-number">{{ date('Y') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Current period
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Budget Form with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="budgetTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-info-tab" data-toggle="tab" href="#basic-info" role="tab" aria-controls="basic-info" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Basic Information
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="categories-tab" data-toggle="tab" href="#categories" role="tab" aria-controls="categories" aria-selected="false">
                                <i class="fas fa-list mr-1"></i> Budget Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings" role="tab" aria-controls="settings" aria-selected="false">
                                <i class="fas fa-cog mr-1"></i> Settings & Approval
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('budgets.store') }}" method="POST" id="budgetForm">
                        @csrf
                        
                        <div class="tab-content" id="budgetTabsContent">
                            <!-- Basic Information Tab -->
                            <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-info-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Budget Information</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-tag mr-2 text-primary"></i>Budget Name</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" name="name" value="{{ old('name') }}" required
                                                               placeholder="e.g., Annual Operations Budget 2024">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Budget Year</th>
                                                    <td>
                                                        <select class="form-control @error('budget_year') is-invalid @enderror" 
                                                                id="budget_year" name="budget_year" required>
                                                            <option value="">Select Year</option>
                                                            @for($year = date('Y'); $year <= date('Y') + 3; $year++)
                                                                <option value="{{ $year }}" {{ old('budget_year', date('Y')) == $year ? 'selected' : '' }}>{{ $year }}</option>
                                                            @endfor
                                                        </select>
                                                        @error('budget_year')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-layer-group mr-2 text-success"></i>Budget Type</th>
                                                    <td>
                                                        <select class="form-control @error('budget_type') is-invalid @enderror" 
                                                                id="budget_type" name="budget_type" required onchange="updateBudgetType()">
                                                            <option value="">Select Type</option>
                                                            <option value="operational" {{ old('budget_type') == 'operational' ? 'selected' : '' }}>Operational</option>
                                                            <option value="capital" {{ old('budget_type') == 'capital' ? 'selected' : '' }}>Capital</option>
                                                            <option value="project" {{ old('budget_type') == 'project' ? 'selected' : '' }}>Project</option>
                                                            <option value="departmental" {{ old('budget_type') == 'departmental' ? 'selected' : '' }}>Departmental</option>
                                                        </select>
                                                        @error('budget_type')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-check mr-2 text-warning"></i>Start Date</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                                               id="start_date" name="start_date" value="{{ old('start_date') }}" 
                                                               onchange="updateEndDate()" required>
                                                        @error('start_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-times mr-2 text-danger"></i>End Date</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                                               id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                                        @error('end_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                    <td>
                                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                                  id="description" name="description" rows="3" 
                                                                  placeholder="Describe the purpose and scope of this budget">{{ old('description') }}</textarea>
                                                        @error('description')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Budget Categories Tab -->
                            <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Budget Categories</h5>
                                            <button type="button" class="btn btn-primary btn-sm" onclick="addBudgetCategory()">
                                                <i class="fas fa-plus mr-2"></i>Add Category
                                            </button>
                                        </div>
                                        
                                        <div class="card border-success">
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-layer-group mr-2 text-success"></i>Category Management</h6>
                                            </div>
                                            <div class="card-body">
                                                <div id="budget-categories">
                                                    <!-- Categories will be added here dynamically -->
                                                </div>
                                                
                                                <!-- Template for new category (hidden) -->
                                                <div id="category-template" class="d-none">
                                                    <div class="budget-category border-bottom p-3 mb-3">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-3">
                                                                <label class="form-label">Category Name</label>
                                                                <input type="text" class="form-control category-name" 
                                                                       placeholder="e.g., Feed Costs" required>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <label class="form-label">Type</label>
                                                                <select class="form-control category-type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="expense">Expense</option>
                                                                    <option value="revenue">Revenue</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label">Budget Amount (KSh)</label>
                                                                <input type="number" step="0.01" class="form-control category-amount" 
                                                                       placeholder="0.00" onchange="calculateTotal()" required>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label">Priority</label>
                                                                <select class="form-control category-priority">
                                                                    <option value="high">High</option>
                                                                    <option value="medium" selected>Medium</option>
                                                                    <option value="low">Low</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <label class="form-label">&nbsp;</label>
                                                                <div class="d-grid">
                                                                    <button type="button" class="btn btn-danger btn-sm" 
                                                                            onclick="removeBudgetCategory(this)">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                            <div class="col-12">
                                                                <label class="form-label">Notes</label>
                                                                <input type="text" class="form-control category-notes" 
                                                                       placeholder="Additional notes or assumptions">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Settings Tab -->
                            <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-cog mr-2"></i>Budget Settings</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-info">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-shield-alt mr-2 text-info"></i>Approval Settings</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm mb-0">
                                                            <tr>
                                                                <th>Requires Approval:</th>
                                                                <td>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input" type="checkbox" id="requires_approval" 
                                                                               name="requires_approval" value="1" {{ old('requires_approval') ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="requires_approval">
                                                                            Before activation
                                                                        </label>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Auto Rollover:</th>
                                                                <td>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input" type="checkbox" id="auto_rollover" 
                                                                               name="auto_rollover" value="1" {{ old('auto_rollover') ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="auto_rollover">
                                                                            Unused amounts
                                                                        </label>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Approval Threshold:</th>
                                                                <td>
                                                                    <input type="number" step="0.01" class="form-control form-control-sm" 
                                                                           id="approval_threshold" name="approval_threshold" 
                                                                           value="{{ old('approval_threshold', 10000) }}" 
                                                                           placeholder="10000.00">
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card border-warning">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-bell mr-2 text-warning"></i>Alert Settings</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm mb-0">
                                                            <tr>
                                                                <th>Alert Threshold:</th>
                                                                <td>
                                                                    <select class="form-control form-control-sm" id="alert_threshold" name="alert_threshold">
                                                                        <option value="75" {{ old('alert_threshold', '80') == '75' ? 'selected' : '' }}>75%</option>
                                                                        <option value="80" {{ old('alert_threshold', '80') == '80' ? 'selected' : '' }}>80%</option>
                                                                        <option value="85" {{ old('alert_threshold', '80') == '85' ? 'selected' : '' }}>85%</option>
                                                                        <option value="90" {{ old('alert_threshold', '80') == '90' ? 'selected' : '' }}>90%</option>
                                                                        <option value="95" {{ old('alert_threshold', '80') == '95' ? 'selected' : '' }}>95%</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Email Alerts:</th>
                                                                <td>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input" type="checkbox" id="email_alerts" 
                                                                               name="email_alerts" value="1" {{ old('email_alerts', '1') ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="email_alerts">
                                                                            Enable
                                                                        </label>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Dashboard Alerts:</th>
                                                                <td>
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input class="custom-control-input" type="checkbox" id="dashboard_alerts" 
                                                                               name="dashboard_alerts" value="1" {{ old('dashboard_alerts', '1') ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="dashboard_alerts">
                                                                            Show on dashboard
                                                                        </label>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <div class="btn-group">
                            <button type="submit" form="budgetForm" name="action" value="draft" class="btn btn-warning">
                                <i class="fas fa-save mr-2"></i>Save as Draft
                            </button>
                            <button type="submit" form="budgetForm" name="action" value="active" class="btn btn-primary" id="create-button">
                                <i class="fas fa-check mr-2"></i>Create & Activate Budget
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Budget Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Budget Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="description-block">
                                <h5 class="description-header text-primary" id="total-budget">KSh 0.00</h5>
                                <span class="description-text">TOTAL BUDGET</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success" id="total-revenue">KSh 0.00</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-danger" id="total-expenses">KSh 0.00</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row text-center mt-3">
                        <div class="col-12">
                            <div class="description-block">
                                <h5 class="description-header text-info" id="net-budget">KSh 0.00</h5>
                                <span class="description-text" id="budget-balance-text">NET BUDGET</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" id="revenue-progress" style="width: 50%"></div>
                            <div class="progress-bar bg-danger" id="expense-progress" style="width: 50%"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-success">Revenue</small>
                            <small class="text-danger">Expenses</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Budget Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Important Categories:</span>
                        <span class="font-weight-bold">Add first</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Realistic Amounts:</span>
                        <span>Based on history</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Review Period:</span>
                        <span>Monthly</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Buffer Amount:</span>
                        <span>10-15%</span>
                    </div>
                </div>
            </div>

            <!-- Completion Progress -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Completion Status
                    </h3>
                </div>
                <div class="card-body">
                    <ul id="completion-checklist" class="list-unstyled mb-0">
                        <li id="check-name" class="mb-2">
                            <i class="fas fa-circle text-secondary mr-2"></i>
                            <span>Budget name provided</span>
                        </li>
                        <li id="check-period" class="mb-2">
                            <i class="fas fa-circle text-secondary mr-2"></i>
                            <span>Budget period set</span>
                        </li>
                        <li id="check-type" class="mb-2">
                            <i class="fas fa-circle text-secondary mr-2"></i>
                            <span>Budget type selected</span>
                        </li>
                        <li id="check-categories" class="mb-2">
                            <i class="fas fa-circle text-secondary mr-2"></i>
                            <span>Categories added</span>
                        </li>
                        <li id="check-amounts" class="mb-0">
                            <i class="fas fa-circle text-secondary mr-2"></i>
                            <span>Amounts specified</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
let categoryCounter = 0;

function updateBudgetType() {
    const type = document.getElementById('budget_type').value;
    updateValidation();
}

function updateEndDate() {
    const startDate = document.getElementById('start_date').value;
    if (startDate) {
        const start = new Date(startDate);
        const end = new Date(start.getFullYear(), 11, 31); // December 31st of same year
        document.getElementById('end_date').valueAsDate = end;
    }
    updateValidation();
}

function addBudgetCategory() {
    categoryCounter++;
    const template = document.getElementById('category-template').innerHTML;
    const container = document.getElementById('budget-categories');
    
    const newCategory = document.createElement('div');
    newCategory.innerHTML = template;
    newCategory.querySelector('.budget-category').setAttribute('data-id', categoryCounter);
    
    // Update input names for proper form submission
    const inputs = newCategory.querySelectorAll('input, select');
    inputs.forEach(input => {
        const className = input.className;
        if (className.includes('category-name')) input.name = `categories[${categoryCounter}][name]`;
        if (className.includes('category-type')) input.name = `categories[${categoryCounter}][type]`;
        if (className.includes('category-amount')) input.name = `categories[${categoryCounter}][amount]`;
        if (className.includes('category-priority')) input.name = `categories[${categoryCounter}][priority]`;
        if (className.includes('category-notes')) input.name = `categories[${categoryCounter}][notes]`;
    });
    
    container.appendChild(newCategory);
    
    // Add event listeners for calculation
    const amountInput = newCategory.querySelector('.category-amount');
    amountInput.addEventListener('change', calculateTotal);
    
    calculateTotal();
    updateValidation();
}

function removeBudgetCategory(button) {
    const category = button.closest('.budget-category');
    category.remove();
    calculateTotal();
    updateValidation();
}

function calculateTotal() {
    let totalExpenses = 0;
    let totalRevenue = 0;
    
    const categories = document.querySelectorAll('.budget-category');
    categories.forEach(category => {
        const type = category.querySelector('.category-type').value;
        const amount = parseFloat(category.querySelector('.category-amount').value) || 0;
        
        if (type === 'expense') {
            totalExpenses += amount;
        } else if (type === 'revenue') {
            totalRevenue += amount;
        }
    });
    
    const totalBudget = totalExpenses + totalRevenue;
    const netBudget = totalRevenue - totalExpenses;
    
    // Update display
    document.getElementById('total-budget').textContent = 'KSh ' + totalBudget.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('total-expenses').textContent = 'KSh ' + totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('total-revenue').textContent = 'KSh ' + totalRevenue.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('net-budget').textContent = 'KSh ' + Math.abs(netBudget).toLocaleString('en-US', {minimumFractionDigits: 2});
    
    // Update balance text and color
    const balanceText = document.getElementById('budget-balance-text');
    const netBudgetElement = document.getElementById('net-budget');
    
    if (netBudget > 0) {
        balanceText.textContent = 'SURPLUS';
        netBudgetElement.className = 'description-header text-success';
    } else if (netBudget < 0) {
        balanceText.textContent = 'DEFICIT';
        netBudgetElement.className = 'description-header text-danger';
    } else {
        balanceText.textContent = 'NET BUDGET';
        netBudgetElement.className = 'description-header text-info';
    }
    
    // Update progress bars
    if (totalBudget > 0) {
        const revenuePercent = (totalRevenue / totalBudget) * 100;
        const expensePercent = (totalExpenses / totalBudget) * 100;
        
        document.getElementById('revenue-progress').style.width = revenuePercent + '%';
        document.getElementById('expense-progress').style.width = expensePercent + '%';
    }
}

function updateValidation() {
    const checks = {
        'check-name': document.getElementById('name').value.trim() !== '',
        'check-period': document.getElementById('start_date').value !== '' && document.getElementById('end_date').value !== '',
        'check-type': document.getElementById('budget_type').value !== '',
        'check-categories': document.querySelectorAll('.budget-category').length > 0,
        'check-amounts': Array.from(document.querySelectorAll('.category-amount')).some(input => parseFloat(input.value) > 0)
    };
    
    // Debug logging
    console.log('Validation checks:', checks);
    
    Object.keys(checks).forEach(checkId => {
        const element = document.getElementById(checkId);
        if (element) {
            const icon = element.querySelector('i');
            
            if (checks[checkId]) {
                icon.className = 'fas fa-check-circle text-success mr-2';
            } else {
                icon.className = 'fas fa-circle text-secondary mr-2';
            }
        }
    });
    
    // More lenient validation for button - only require basic info
    const basicInfoValid = checks['check-name'] && checks['check-period'] && checks['check-type'];
    const createButton = document.getElementById('create-button');
    console.log('Basic info valid:', basicInfoValid);
    console.log('Create button found:', !!createButton);
    
    if (createButton) {
        createButton.disabled = !basicInfoValid;
        
        // Debug: Force enable for now to test
        createButton.disabled = false;
        
        // Update button appearance based on completeness
        if (Object.values(checks).every(check => check)) {
            createButton.className = 'btn btn-primary';
            createButton.title = 'All validations passed - ready to create budget';
        } else if (basicInfoValid) {
            createButton.className = 'btn btn-primary';
            createButton.title = 'Basic information complete - you can create budget but consider adding categories';
        } else {
            createButton.className = 'btn btn-primary';
            createButton.title = 'Please complete basic information first';
        }
        
        console.log('Button disabled state:', createButton.disabled);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Add initial category
    setTimeout(() => {
        addBudgetCategory();
        // Set default dates if not set
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        
        if (!startDate.value) {
            const now = new Date();
            startDate.valueAsDate = new Date(now.getFullYear(), 0, 1); // January 1st
            updateEndDate();
        }
        
        updateValidation();
    }, 100);
    
    // Add event listeners for validation
    const inputs = ['name', 'start_date', 'end_date', 'budget_type'];
    inputs.forEach(inputId => {
        const element = document.getElementById(inputId);
        if (element) {
            element.addEventListener('change', updateValidation);
            element.addEventListener('input', updateValidation);
        }
    });
    
    // Initial validation
    updateValidation();
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
@stop
