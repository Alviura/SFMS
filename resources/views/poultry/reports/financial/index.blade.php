@extends('layouts.dashboard')

@section('title', 'Poultry Financial Reports')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-chart-bar mr-2"></i>Poultry Financial Reports</h1>
            <p class="text-muted mb-0">Comprehensive financial analytics and accounting reports for poultry operations</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportFinancialReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <button class="btn btn-primary" onclick="generateFinancialReport()">
                <i class="fas fa-chart-bar mr-1"></i>Generate Report
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">KSh {{ number_format($totalRevenue ?? 425000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 82%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 15%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Profit</span>
                    <span class="info-box-number">KSh {{ number_format($netProfit ?? 165000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 20%
                        </span>
                        profit margin
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Expenses</span>
                    <span class="info-box-number">KSh {{ number_format($totalExpenses ?? 260000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 61%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-down"></i> 8%
                        </span>
                        cost reduction
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Cash Flow</span>
                    <span class="info-box-number">KSh {{ number_format($cashFlow ?? 145000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 73%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-arrow-up"></i> 10%
                        </span>
                        improvement
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Poultry-Specific Metrics -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($eggRevenue ?? 285000) }}</h3>
                    <p>Egg Sales Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-egg"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 18% increase
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($chickenRevenue ?? 140000) }}</h3>
                    <p>Chicken Sales Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-drumstick-bite"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 12% increase
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($feedCosts ?? 95000) }}</h3>
                    <p>Feed Expenses</p>
                </div>
                <div class="icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-down"></i> 5% decrease
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-danger elevation-2">
                <div class="inner">
                    <h3>{{ number_format($feedConversionRatio ?? 2.1, 2) }}</h3>
                    <p>Feed Conversion Ratio</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-check"></i> Optimal range
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Financial Performance Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Financial Performance Trends
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex flex-wrap">
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 120px;" id="periodFilter">
                                <option value="monthly">Monthly</option>
                                <option value="quarterly" selected>Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 140px;" id="categoryFilter">
                                <option value="all">All Categories</option>
                                <option value="eggs">Egg Revenue</option>
                                <option value="chickens">Chicken Sales</option>
                                <option value="expenses">Expenses</option>
                            </select>
                            <input type="date" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="financialChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 15%
                                </span>
                                <h5 class="description-header">KSh 425K</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-caret-down"></i> 8%
                                </span>
                                <h5 class="description-header">KSh 260K</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 20%
                                </span>
                                <h5 class="description-header">KSh 165K</h5>
                                <span class="description-text">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-caret-up"></i> 10%
                                </span>
                                <h5 class="description-header">38.8%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Revenue Breakdown -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Product Revenue Breakdown
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="productRevenueChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-legend">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Egg Sales</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-success">KSh 285,000</div>
                                        <small class="text-muted">67% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Chicken Sales</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-info">KSh 140,000</div>
                                        <small class="text-muted">33% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Total Revenue</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-primary">KSh 425,000</div>
                                        <small class="text-success"><i class="fas fa-arrow-up"></i> +15% growth</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Financial Transactions
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th>Transaction Details</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-egg text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Egg Sales - Batch #145</div>
                                                <small class="text-muted">3,500 eggs @ KSh 18 each</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">Revenue</div>
                                            <small class="text-muted">Egg Products</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">+KSh 63,000</td>
                                    <td><span class="badge badge-success">Income</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Invoice">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Feed Purchase</div>
                                                <small class="text-muted">Monthly poultry feed supply - 2 tons</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">Expense</div>
                                            <small class="text-muted">Feed & Nutrition</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 28,000</td>
                                    <td><span class="badge badge-warning">Expense</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 12, 2024</div>
                                            <small class="text-muted">Yesterday</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-drumstick-bite text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Broiler Chicken Sales</div>
                                                <small class="text-muted">45 chickens @ KSh 850 each</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-info">Revenue</div>
                                            <small class="text-muted">Chicken Sales</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">+KSh 38,250</td>
                                    <td><span class="badge badge-success">Income</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 11, 2024</div>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Invoice">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Veterinary Services</div>
                                                <small class="text-muted">Monthly health check and vaccinations</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">Expense</div>
                                            <small class="text-muted">Health & Medicine</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 15,500</td>
                                    <td><span class="badge badge-danger">Healthcare</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 10, 2024</div>
                                            <small class="text-muted">3 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Receipt">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-users text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Employee Wages - Poultry Staff</div>
                                                <small class="text-muted">Monthly payroll for 5 workers</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-secondary">Expense</div>
                                            <small class="text-muted">Labor Costs</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 45,000</td>
                                    <td><span class="badge badge-secondary">Payroll</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 08, 2024</div>
                                            <small class="text-muted">5 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Payslips">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list mr-1"></i>View All Transactions
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Financial Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Financial Health Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="financial-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Revenue Growth</div>
                                <div class="text-muted small">Month over month comparison</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 87%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +15% increase</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Cost Efficiency</div>
                                <div class="text-muted small">Expense management & control</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 73%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-minus"></i> -8% reduction</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Profit Margin</div>
                                <div class="text-muted small">Return on investment ratio</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: 39%"></div>
                                </div>
                                <small class="text-info"><i class="fas fa-percentage"></i> 38.8% margin</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expense Breakdown -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Expense Breakdown
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="expenseChart" style="height: 220px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-seedling"></i>
                                </span>
                                <h5 class="description-header">37%</h5>
                                <span class="description-text">FEED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-users"></i>
                                </span>
                                <h5 class="description-header">28%</h5>
                                <span class="description-text">LABOR</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Accounting Reports -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice mr-1"></i>
                        Financial Statements
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('poultry.reports.trial-balance') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-balance-scale text-primary mr-2"></i>
                                <span class="font-weight-bold">Trial Balance</span>
                                <p class="mb-0 small text-muted">Verify debits equal credits</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('poultry.reports.income-statement') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-chart-line text-success mr-2"></i>
                                <span class="font-weight-bold">Income Statement</span>
                                <p class="mb-0 small text-muted">Revenue, expenses & profit</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('poultry.reports.balance-sheet') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-chart-pie text-info mr-2"></i>
                                <span class="font-weight-bold">Balance Sheet</span>
                                <p class="mb-0 small text-muted">Assets, liabilities & equity</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="{{ route('poultry.reports.cash-flow') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-money-bill-wave text-warning mr-2"></i>
                                <span class="font-weight-bold">Cash Flow Statement</span>
                                <p class="mb-0 small text-muted">Cash inflows & outflows</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Financial Alerts & Insights -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Financial Alerts & Insights
                    </h3>
                </div>
                <div class="card-body">
                    <div class="financial-alerts">
                        <div class="alert alert-success mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-check-circle"></i> Revenue Target Achieved
                            </h5>
                            <p class="mb-0 small">Monthly revenue goal exceeded by 15%. Great performance!</p>
                        </div>
                        <div class="alert alert-warning mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-clock"></i> Feed Stock Running Low
                            </h5>
                            <p class="mb-0 small">Consider reordering feed supplies within 3 days.</p>
                        </div>
                        <div class="alert alert-info mb-0">
                            <h5 class="alert-heading">
                                <i class="fas fa-chart-line"></i> Profit Margin Improving
                            </h5>
                            <p class="mb-0 small">Cost efficiency measures showing positive results.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Summary Card -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Monthly Performance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">425K</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">260K</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">165K</h5>
                                <span class="description-text">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">38.8%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary mr-1" onclick="alert('Budget planning feature')">
                        <i class="fas fa-calculator mr-1"></i>Budget Planning
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="alert('Forecast feature')">
                        <i class="fas fa-chart-line mr-1"></i>Forecast
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Additional Information -->
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Financial Report Information & Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="fas fa-file-alt mr-1"></i> Available Financial Reports</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Trial Balance:</strong> Verifies accounting accuracy by ensuring total debits equal total credits
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Income Statement (P&L):</strong> Shows profitability over a period with revenue and expense breakdown
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Balance Sheet:</strong> Shows financial position at a specific date (assets, liabilities, equity)
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Cash Flow Statement:</strong> Shows how cash moves through operations, investing, and financing
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="fas fa-star mr-1"></i> Report Features & Capabilities</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-calendar text-info mr-1"></i>
                                    <strong>Customizable Date Ranges:</strong> Select specific periods for analysis
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-sync text-info mr-1"></i>
                                    <strong>Real-time Data:</strong> Automatically updated from GL postings and transactions
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-print text-info mr-1"></i>
                                    <strong>Print-friendly Formats:</strong> Professional layouts optimized for printing
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-file-export text-info mr-1"></i>
                                    <strong>Export Capabilities:</strong> Download reports in PDF, Excel formats
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-chart-bar text-info mr-1"></i>
                                    <strong>Visual Analytics:</strong> Interactive charts and graphs for better insights
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-filter text-info mr-1"></i>
                                    <strong>Advanced Filtering:</strong> Filter by batch, house, product type, and more
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    background-color: #f8f9fa;
    padding-left: 1.5rem;
}
.chart-legend .border-bottom:last-child {
    border-bottom: none !important;
}
@media print {
    .btn, .card-tools, .sidebar, .main-header, .main-footer {
        display: none !important;
    }
    .card {
        page-break-inside: avoid;
    }
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    // Financial Performance Chart
    var ctx = document.getElementById('financialChart').getContext('2d');
    var financialChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
            datasets: [{
                label: 'Total Revenue',
                data: [365, 385, 405, 415, 425, 442, 428, 445, 435, 450, 425],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Egg Revenue',
                data: [245, 258, 272, 278, 285, 296, 287, 298, 292, 302, 285],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Chicken Revenue',
                data: [120, 127, 133, 137, 140, 146, 141, 147, 143, 148, 140],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Total Expenses',
                data: [282, 275, 285, 271, 260, 268, 254, 265, 258, 270, 260],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Net Profit',
                data: [83, 110, 120, 144, 165, 174, 174, 180, 177, 180, 165],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.2)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': KSh ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + value.toLocaleString();
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });

    // Product Revenue Chart
    var ctx2 = document.getElementById('productRevenueChart').getContext('2d');
    var productRevenueChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Egg Sales', 'Chicken Sales'],
            datasets: [{
                data: [285, 140],
                backgroundColor: ['#28a745', '#17a2b8'],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': KSh ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Expense Breakdown Chart
    var ctx3 = document.getElementById('expenseChart').getContext('2d');
    var expenseChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Feed & Nutrition', 'Labor Costs', 'Veterinary & Health', 'Utilities', 'Equipment & Maintenance', 'Other'],
            datasets: [{
                data: [95, 73, 35, 28, 18, 11],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8',
                    '#dc3545',
                    '#fd7e14',
                    '#6c757d',
                    '#6610f2'
                ],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 10,
                        usePointStyle: true,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': KSh ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Filter handlers
    $('#periodFilter, #categoryFilter').on('change', function() {
        // Implement filter logic here
        console.log('Filter changed:', this.id, this.value);
        // You would typically make an AJAX request to fetch filtered data
    });
});

function exportFinancialReport() {
    Swal.fire({
        title: 'Export Financial Report',
        html: `
            <div class="form-group text-left">
                <label>Export Format:</label>
                <select class="form-control" id="exportFormat">
                    <option value="pdf">PDF Document</option>
                    <option value="excel">Excel Spreadsheet</option>
                    <option value="csv">CSV File</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Date Range:</label>
                <div class="row">
                    <div class="col-6">
                        <input type="date" class="form-control" id="startDate" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-6">
                        <input type="date" class="form-control" id="endDate" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-download mr-1"></i> Export',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            // Implement export functionality
            Swal.fire({
                title: 'Exporting...',
                text: 'Please wait while we generate your report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Report exported successfully', 'success');
            });
        }
    });
}

function generateFinancialReport() {
    Swal.fire({
        title: 'Generate Custom Report',
        html: `
            <div class="form-group text-left">
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="comprehensive">Comprehensive Financial Report</option>
                    <option value="summary">Executive Summary</option>
                    <option value="detailed">Detailed Analysis</option>
                    <option value="comparative">Comparative Report</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Period:</label>
                <select class="form-control" id="reportPeriod">
                    <option value="current_month">Current Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="quarter">Current Quarter</option>
                    <option value="year">Current Year</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-chart-bar mr-1"></i> Generate',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#007bff'
    }).then((result) => {
        if (result.isConfirmed) {
            // Implement report generation
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait while we compile your financial data',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Report generated successfully', 'success');
            });
        }
    });
}
</script>
@stop
