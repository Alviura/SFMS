@extends('layouts.dashboard')

@section('title', 'Generate Financial Statement')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar mr-2"></i>Generate Financial Statement <small class="text-muted">({{ date('Y') }})</small></h1>
            <p class="text-muted mb-0">Create comprehensive financial reports for your farm operations</p>
        </div>
        <div>
            <button type="button" class="btn btn-info mr-2" onclick="showReportGuide()">
                <i class="fas fa-question-circle mr-2"></i>Report Guide
            </button>
            <a href="{{ route('financial-statements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Statements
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

    <!-- Financial Statement Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-chart-bar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Statements</span>
                    <span class="info-box-number">{{ $totalStatements ?? 24 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Generated reports
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-file-pdf"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">PDF Reports</span>
                    <span class="info-box-number">{{ $pdfReports ?? 18 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        This month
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
                    <span class="info-box-text">Balance Sheets</span>
                    <span class="info-box-number">{{ $balanceSheets ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 33%"></div>
                    </div>
                    <span class="progress-description">
                        Financial position
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Cash Flow</span>
                    <span class="info-box-number">{{ $cashFlowReports ?? 6 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        Liquidity reports
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <!-- Quick Templates -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card elevation-2">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <h6 class="mb-1"><i class="fas fa-magic mr-2 text-primary"></i>Quick Templates</h6>
                            <small class="text-muted">Choose a template to speed up statement generation</small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="applyTemplate('monthly_summary')">
                                    <i class="fas fa-calendar-alt mr-1"></i>Monthly
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="applyTemplate('quarterly_report')">
                                    <i class="fas fa-chart-line mr-1"></i>Quarterly
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="applyTemplate('annual_statement')">
                                    <i class="fas fa-calendar-check mr-1"></i>Annual
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="applyTemplate('tax_preparation')">
                                    <i class="fas fa-file-invoice mr-1"></i>Tax Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Financial Statement Form with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="statementTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="basic-config-tab" data-toggle="tab" href="#basic-config" role="tab" aria-controls="basic-config" aria-selected="true">
                                <i class="fas fa-cog mr-1"></i> Basic Configuration
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="data-sources-tab" data-toggle="tab" href="#data-sources" role="tab" aria-controls="data-sources" aria-selected="false">
                                <i class="fas fa-database mr-1"></i> Data Sources
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="output-options-tab" data-toggle="tab" href="#output-options" role="tab" aria-controls="output-options" aria-selected="false">
                                <i class="fas fa-file-export mr-1"></i> Output Options
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <form action="{{ route('financial-statements.store') }}" method="POST" id="statementForm">
                        @csrf
                        
                        <div class="tab-content" id="statementTabsContent">
                            <!-- Basic Configuration Tab -->
                            <div class="tab-pane fade show active" id="basic-config" role="tabpanel" aria-labelledby="basic-config-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-cog mr-2"></i>Statement Configuration</h5>
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-chart-bar mr-2 text-primary"></i>Statement Type</th>
                                                    <td>
                                                        <select class="form-control @error('type') is-invalid @enderror" 
                                                                id="type" name="type" required onchange="updateStatementFields()">
                                                            <option value="">Select Statement Type</option>
                                                            <option value="balance_sheet" {{ old('type') == 'balance_sheet' ? 'selected' : '' }}>Balance Sheet</option>
                                                            <option value="income_statement" {{ old('type') == 'income_statement' ? 'selected' : '' }}>Income Statement</option>
                                                            <option value="cash_flow_statement" {{ old('type') == 'cash_flow_statement' ? 'selected' : '' }}>Cash Flow Statement</option>
                                                            <option value="trial_balance" {{ old('type') == 'trial_balance' ? 'selected' : '' }}>Trial Balance</option>
                                                            <option value="general_ledger" {{ old('type') == 'general_ledger' ? 'selected' : '' }}>General Ledger</option>
                                                            <option value="accounts_receivable" {{ old('type') == 'accounts_receivable' ? 'selected' : '' }}>Accounts Receivable</option>
                                                            <option value="accounts_payable" {{ old('type') == 'accounts_payable' ? 'selected' : '' }}>Accounts Payable</option>
                                                        </select>
                                                        @error('type')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-heading mr-2 text-info"></i>Statement Title</th>
                                                    <td>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" name="name" value="{{ old('name') }}" required
                                                               placeholder="e.g., Monthly Balance Sheet">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-alt mr-2 text-success"></i>Period Start Date</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                                               id="start_date" name="start_date" 
                                                               value="{{ old('start_date', date('Y-m-01')) }}" required onchange="updatePreview()">
                                                        @error('start_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-times mr-2 text-danger"></i>Period End Date</th>
                                                    <td>
                                                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                                               id="end_date" name="end_date" 
                                                               value="{{ old('end_date', date('Y-m-t')) }}" required onchange="updatePreview()">
                                                        @error('end_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-warning"></i>Currency</th>
                                                    <td>
                                                        <select class="form-control @error('currency') is-invalid @enderror" id="currency" name="currency">
                                                            <option value="KES" {{ old('currency', 'KES') == 'KES' ? 'selected' : '' }}>KES - Kenyan Shilling</option>
                                                            <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                                            <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                                            <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                                        </select>
                                                        @error('currency')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-file-alt mr-2 text-muted"></i>Description</th>
                                                    <td>
                                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                                  id="description" name="description" rows="3" 
                                                                  placeholder="Brief description of this financial statement">{{ old('description') }}</textarea>
                                                        @error('description')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        <!-- Statement-specific options -->
                                        <div id="statement_options" style="display: none;">
                                            <div class="card border-info mt-3">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-sliders-h mr-2 text-info"></i>Statement-Specific Options</h6>
                                                </div>
                                                <div class="card-body" id="options_container">
                                                    <!-- Dynamic options will be inserted here -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Sources Tab -->
                            <div class="tab-pane fade" id="data-sources" role="tabpanel" aria-labelledby="data-sources-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-database mr-2"></i>Data Sources & Filters</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-success">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-check-square mr-2 text-success"></i>Include Data From</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_milk_sales" name="data_sources[]" value="milk_sales" checked>
                                                            <label class="form-check-label" for="include_milk_sales">Milk Sales Revenue</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_livestock" name="data_sources[]" value="livestock" checked>
                                                            <label class="form-check-label" for="include_livestock">Livestock Assets</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_equipment" name="data_sources[]" value="equipment" checked>
                                                            <label class="form-check-label" for="include_equipment">Equipment & Machinery</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_crops" name="data_sources[]" value="crops" checked>
                                                            <label class="form-check-label" for="include_crops">Crop Production</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_expenses" name="data_sources[]" value="expenses" checked>
                                                            <label class="form-check-label" for="include_expenses">Operating Expenses</label>
                                                        </div>
                                                        <div class="form-check mb-0">
                                                            <input type="checkbox" class="form-check-input" id="include_payroll" name="data_sources[]" value="payroll" checked>
                                                            <label class="form-check-label" for="include_payroll">Employee Payroll</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="card border-warning">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-filter mr-2 text-warning"></i>Account Categories</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="cat_assets" name="account_categories[]" value="assets" checked>
                                                            <label class="form-check-label" for="cat_assets">Assets</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="cat_liabilities" name="account_categories[]" value="liabilities" checked>
                                                            <label class="form-check-label" for="cat_liabilities">Liabilities</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="cat_equity" name="account_categories[]" value="equity" checked>
                                                            <label class="form-check-label" for="cat_equity">Equity</label>
                                                        </div>
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="cat_revenue" name="account_categories[]" value="revenue" checked>
                                                            <label class="form-check-label" for="cat_revenue">Revenue</label>
                                                        </div>
                                                        <div class="form-check mb-0">
                                                            <input type="checkbox" class="form-check-input" id="cat_expenses_cat" name="account_categories[]" value="expenses" checked>
                                                            <label class="form-check-label" for="cat_expenses_cat">Expenses</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="card border-info mt-3">
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-sliders-h mr-2 text-info"></i>Additional Filters</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="min_amount">Minimum Amount</label>
                                                            <input type="number" class="form-control" id="min_amount" name="min_amount" 
                                                                   value="{{ old('min_amount') }}" step="0.01" placeholder="0.00">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="max_amount">Maximum Amount</label>
                                                            <input type="number" class="form-control" id="max_amount" name="max_amount" 
                                                                   value="{{ old('max_amount') }}" step="0.01" placeholder="No limit">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="department">Department</label>
                                                            <select class="form-control" id="department" name="department">
                                                                <option value="">All Departments</option>
                                                                <option value="dairy" {{ old('department') == 'dairy' ? 'selected' : '' }}>Dairy Operations</option>
                                                                <option value="crops" {{ old('department') == 'crops' ? 'selected' : '' }}>Crop Production</option>
                                                                <option value="livestock" {{ old('department') == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                                                <option value="admin" {{ old('department') == 'admin' ? 'selected' : '' }}>Administration</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Output Options Tab -->
                            <div class="tab-pane fade" id="output-options" role="tabpanel" aria-labelledby="output-options-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-3"><i class="fas fa-file-export mr-2"></i>Output & Export Options</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card border-primary">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-file-alt mr-2 text-primary"></i>Export Format</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label for="format">Select Format</label>
                                                            <select class="form-control" id="format" name="format">
                                                                <option value="pdf" {{ old('format', 'pdf') == 'pdf' ? 'selected' : '' }}>PDF Report</option>
                                                                <option value="excel" {{ old('format') == 'excel' ? 'selected' : '' }}>Excel Spreadsheet</option>
                                                                <option value="csv" {{ old('format') == 'csv' ? 'selected' : '' }}>CSV Data</option>
                                                                <option value="html" {{ old('format') == 'html' ? 'selected' : '' }}>HTML Web Page</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="include_charts" name="include_charts" value="1" {{ old('include_charts') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="include_charts">Include Charts & Graphs</label>
                                                        </div>

                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="detailed_breakdown" name="detailed_breakdown" value="1" {{ old('detailed_breakdown') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="detailed_breakdown">Detailed Account Breakdown</label>
                                                        </div>

                                                        <div class="form-check mb-0">
                                                            <input type="checkbox" class="form-check-input" id="comparative_data" name="comparative_data" value="1" {{ old('comparative_data') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="comparative_data">Include Comparative Data</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card border-secondary">
                                                    <div class="card-header">
                                                        <h6 class="mb-0"><i class="fas fa-cogs mr-2 text-secondary"></i>Additional Options</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="show_notes" name="show_notes" value="1" {{ old('show_notes') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="show_notes">Include Explanatory Notes</label>
                                                        </div>
                                                        
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="show_percentages" name="show_percentages" value="1" {{ old('show_percentages') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="show_percentages">Show Percentages</label>
                                                        </div>
                                                        
                                                        <div class="form-check mb-2">
                                                            <input type="checkbox" class="form-check-input" id="hide_zero_balances" name="hide_zero_balances" value="1" {{ old('hide_zero_balances') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="hide_zero_balances">Hide Zero Balances</label>
                                                        </div>
                                                        
                                                        <div class="form-check mb-0">
                                                            <input type="checkbox" class="form-check-input" id="group_by_department" name="group_by_department" value="1" {{ old('group_by_department') ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="group_by_department">Group by Department</label>
                                                        </div>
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
                        <button type="button" class="btn btn-info" onclick="previewStatement()">
                            <i class="fas fa-eye mr-2"></i>Preview Statement
                        </button>
                        <div class="btn-group">
                            <a href="{{ route('financial-statements.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" form="statementForm" class="btn btn-primary">
                                <i class="fas fa-chart-bar mr-2"></i>Generate Statement
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Statement Preview -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-eye mr-1"></i>
                        Statement Preview
                    </h3>
                </div>
                <div class="card-body">
                    <div id="statement_preview" class="text-center p-4">
                        <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Select a statement type to see preview</p>
                    </div>
                </div>
            </div>

            <!-- Generation Progress -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Generation Progress
                    </h3>
                </div>
                <div class="card-body">
                    <div class="progress-item">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Data Collection</span>
                            <span class="progress-percent" id="data-progress">0%</span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" id="data-bar" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div class="progress-item mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Processing</span>
                            <span class="progress-percent" id="processing-progress">0%</span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-info" id="processing-bar" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div class="progress-item mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="progress-label">Formatting</span>
                            <span class="progress-percent" id="formatting-progress">0%</span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-warning" id="formatting-bar" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Quick Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Balance Sheet:</span>
                        <span class="font-weight-bold">Assets = Liabilities + Equity</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Income Statement:</span>
                        <span>Revenue - Expenses</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cash Flow:</span>
                        <span>Track liquidity</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Period Selection:</span>
                        <span>Full months preferred</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

<!-- Report Guide Modal -->
<div class="modal fade" id="reportGuideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Financial Statement Generation Guide</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Statement Types</h6>
                        <ul class="small">
                            <li><strong>Balance Sheet:</strong> Financial position at a specific date</li>
                            <li><strong>Income Statement:</strong> Revenue and expenses over a period</li>
                            <li><strong>Cash Flow:</strong> Cash receipts and payments</li>
                            <li><strong>Trial Balance:</strong> List of all account balances</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Best Practices</h6>
                        <ul class="small">
                            <li>Use complete accounting periods</li>
                            <li>Include all relevant data sources</li>
                            <li>Review for accuracy before finalizing</li>
                            <li>Save templates for recurring reports</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
// Update statement-specific fields
function updateStatementFields() {
    const statementType = document.getElementById('type').value;
    const optionsContainer = document.getElementById('options_container');
    const statementOptions = document.getElementById('statement_options');
    const nameField = document.getElementById('name');
    
    optionsContainer.innerHTML = '';
    
    if (statementType) {
        statementOptions.style.display = 'block';
        
        // Set default name if empty
        if (!nameField.value) {
            const names = {
                'balance_sheet': 'Balance Sheet',
                'income_statement': 'Income Statement', 
                'cash_flow_statement': 'Cash Flow Statement',
                'trial_balance': 'Trial Balance',
                'general_ledger': 'General Ledger',
                'accounts_receivable': 'Accounts Receivable Report',
                'accounts_payable': 'Accounts Payable Report'
            };
            nameField.value = names[statementType] || '';
        }
        
        switch(statementType) {
            case 'balance_sheet':
                optionsContainer.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="show_previous_year" name="show_previous_year" value="1">
                                <label class="form-check-label" for="show_previous_year">Show Previous Year Comparison</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="group_by_category" name="group_by_category" value="1" checked>
                                <label class="form-check-label" for="group_by_category">Group by Account Category</label>
                            </div>
                        </div>
                    </div>
                `;
                break;
            case 'income_statement':
                optionsContainer.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="show_monthly_breakdown" name="show_monthly_breakdown" value="1">
                                <label class="form-check-label" for="show_monthly_breakdown">Monthly Breakdown</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="calculate_margins" name="calculate_margins" value="1" checked>
                                <label class="form-check-label" for="calculate_margins">Calculate Profit Margins</label>
                            </div>
                        </div>
                    </div>
                `;
                break;
            case 'cash_flow':
                optionsContainer.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cash_flow_method">Method</label>
                                <select class="form-control form-control-sm" id="cash_flow_method" name="cash_flow_method">
                                    <option value="direct">Direct Method</option>
                                    <option value="indirect" selected>Indirect Method</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="show_bank_reconciliation" name="show_bank_reconciliation" value="1">
                                <label class="form-check-label" for="show_bank_reconciliation">Include Bank Reconciliation</label>
                            </div>
                        </div>
                    </div>
                `;
                break;
        }
        updatePreview();
    } else {
        statementOptions.style.display = 'none';
    }
}

// Update statement preview
function updatePreview() {
    const statementType = document.getElementById('type').value;
    const name = document.getElementById('name').value;
    const preview = document.getElementById('statement_preview');
    
    if (statementType && name) {
        const icons = {
            'balance_sheet': 'fas fa-balance-scale',
            'income_statement': 'fas fa-chart-line',
            'cash_flow_statement': 'fas fa-coins',
            'trial_balance': 'fas fa-calculator',
            'general_ledger': 'fas fa-book',
            'accounts_receivable': 'fas fa-user-clock',
            'accounts_payable': 'fas fa-file-invoice-dollar'
        };
        
        const names = {
            'balance_sheet': 'Balance Sheet',
            'income_statement': 'Income Statement',
            'cash_flow_statement': 'Cash Flow Statement',
            'trial_balance': 'Trial Balance',
            'general_ledger': 'General Ledger',
            'accounts_receivable': 'Accounts Receivable Report',
            'accounts_payable': 'Accounts Payable Report'
        };
        
        preview.innerHTML = `
            <i class="${icons[statementType]} fa-3x text-primary mb-3"></i>
            <h6 class="fw-bold">${names[statementType]}</h6>
            <p class="text-muted mb-2">${name || 'Financial Statement'}</p>
            <small class="text-muted">
                Period: ${document.getElementById('start_date').value || 'Start Date'} to ${document.getElementById('end_date').value || 'End Date'}
            </small>
        `;
    }
}

// Apply quick templates
function applyTemplate(templateType) {
    const now = new Date();
    const startField = document.getElementById('start_date');
    const endField = document.getElementById('end_date');
    const nameField = document.getElementById('name');
    
    switch(templateType) {
        case 'monthly_summary':
            startField.value = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
            endField.value = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0];
            nameField.value = `Monthly Financial Summary - ${now.toLocaleDateString('en-US', {month: 'long', year: 'numeric'})}`;
            document.getElementById('type').value = 'income_statement';
            break;
        case 'quarterly_report':
            const quarter = Math.floor(now.getMonth() / 3);
            const quarterStart = new Date(now.getFullYear(), quarter * 3, 1);
            const quarterEnd = new Date(now.getFullYear(), (quarter + 1) * 3, 0);
            startField.value = quarterStart.toISOString().split('T')[0];
            endField.value = quarterEnd.toISOString().split('T')[0];
            nameField.value = `Q${quarter + 1} ${now.getFullYear()} Financial Report`;
            document.getElementById('type').value = 'balance_sheet';
            break;
        case 'annual_statement':
            startField.value = `${now.getFullYear()}-01-01`;
            endField.value = `${now.getFullYear()}-12-31`;
            nameField.value = `Annual Financial Statement ${now.getFullYear()}`;
            document.getElementById('type').value = 'balance_sheet';
            break;
        case 'tax_preparation':
            startField.value = `${now.getFullYear()}-01-01`;
            endField.value = `${now.getFullYear()}-12-31`;
            nameField.value = `Tax Preparation Report ${now.getFullYear()}`;
            document.getElementById('type').value = 'income_statement';
            break;
    }
    
    updateStatementFields();
    updatePreview();
}

// Preview statement
function previewStatement() {
    // Simulate progress
    const progressBars = ['data-bar', 'processing-bar', 'formatting-bar'];
    const progressLabels = ['data-progress', 'processing-progress', 'formatting-progress'];
    
    progressBars.forEach((barId, index) => {
        setTimeout(() => {
            const bar = document.getElementById(barId);
            const label = document.getElementById(progressLabels[index]);
            
            if (bar && label) {
                bar.style.width = '100%';
                label.textContent = '100%';
            }
        }, (index + 1) * 1000);
    });
    
    // Show preview after completion
    setTimeout(() => {
        alert('Statement preview would be generated here');
    }, 4000);
}

function showReportGuide() {
    $('#reportGuideModal').modal('show');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for real-time preview
    const formInputs = document.querySelectorAll('#statementForm input, #statementForm select, #statementForm textarea');
    formInputs.forEach(input => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
    });
    
    // Initialize preview
    updatePreview();
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $('[data-toggle="tooltip"]').tooltip();
    }
});
</script>
@stop
