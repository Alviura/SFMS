@extends('layouts.dashboard')

@section('title', 'Financial Reports')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-bar mr-2"></i>Financial Reports</h1>
            <p class="text-muted mb-0">Comprehensive financial analytics and farm accounting reports</p>
        </div>
        <div>
            <button class="btn btn-info mr-2" onclick="exportFinancialReport()">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
            <button class="btn btn-primary" onclick="generateFinancialReport()">
                <i class="fas fa-chart-bar mr-2"></i>Generate Report
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">KSh {{ number_format($totalRevenue ?? 485000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Profit</span>
                    <span class="info-box-number">KSh {{ number_format($netProfit ?? 185000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 18%
                        </span>
                        profit margin
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Expenses</span>
                    <span class="info-box-number">KSh {{ number_format($totalExpenses ?? 300000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 62%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-caret-down"></i> 5%
                        </span>
                        cost reduction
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
                    <span class="info-box-text">Cash Flow</span>
                    <span class="info-box-number">KSh {{ number_format($cashFlow ?? 125000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-arrow-up"></i> 8%
                        </span>
                        improvement
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Financial Performance Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Financial Performance
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="monthly">Monthly</option>
                                <option value="quarterly" selected>Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="revenue">Revenue</option>
                                <option value="expenses">Expenses</option>
                                <option value="profit">Profit</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Chart Container -->
                    <canvas id="financialChart" style="height: 300px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 12%
                                </span>
                                <h5 class="description-header">KSh 485K</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-caret-down"></i> 5%
                                </span>
                                <h5 class="description-header">KSh 300K</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 18%
                                </span>
                                <h5 class="description-header">KSh 185K</h5>
                                <span class="description-text">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-caret-up"></i> 8%
                                </span>
                                <h5 class="description-header">38.1%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Transactions Table -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Transactions
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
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
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-tint text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Milk Sales</div>
                                                <small class="text-muted">Weekly milk delivery payment</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">Revenue</div>
                                            <small class="text-muted">Dairy Products</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">+KSh 125,000</td>
                                    <td><span class="badge badge-success">Income</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 15, 2024</div>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Feed Purchase</div>
                                                <small class="text-muted">Monthly cattle feed supply</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">Expense</div>
                                            <small class="text-muted">Feed & Nutrition</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 45,000</td>
                                    <td><span class="badge badge-warning">Expense</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 14, 2024</div>
                                            <small class="text-muted">3 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Employee Salaries</div>
                                                <small class="text-muted">Monthly payroll</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-info">Expense</div>
                                            <small class="text-muted">Labor Costs</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 85,000</td>
                                    <td><span class="badge badge-info">Payroll</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 12, 2024</div>
                                            <small class="text-muted">5 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Financial Overview -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Financial Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="financial-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Revenue Growth</div>
                                <div class="text-muted small">Month over month</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +12% increase</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Cost Control</div>
                                <div class="text-muted small">Expense management</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 70%"></div>
                                </div>
                                <small class="text-warning"><i class="fas fa-minus"></i> -5% reduction</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Profit Margin</div>
                                <div class="text-muted small">Return on investment</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 38%"></div>
                                </div>
                                <small class="text-info"><i class="fas fa-percentage"></i> 38.1% margin</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expense Breakdown -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Expense Breakdown
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="expenseChart" style="height: 200px;"></canvas>
                </div>
            </div>

            <!-- Financial Alerts -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Financial Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="financial-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Budget Target</div>
                                <div class="text-muted small">Monthly budget on track</div>
                                <small class="text-success"><i class="fas fa-check"></i> 85% utilized</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Cash Flow</div>
                                <div class="text-muted small">Monitor upcoming payments</div>
                                <small class="text-warning"><i class="fas fa-clock"></i> 3 days buffer</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Revenue Forecast</div>
                                <div class="text-muted small">Next quarter projection</div>
                                <small class="text-info"><i class="fas fa-chart-line"></i> +15% growth</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-calculator mr-1"></i>Budget Planning
                    </button>
                </div>
            </div>

            <!-- Quick Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Monthly Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">485K</h5>
                                <span class="description-text text-success">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">300K</h5>
                                <span class="description-text text-warning">EXPENSES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">185K</h5>
                                <span class="description-text text-primary">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">38.1%</h5>
                                <span class="description-text text-info">MARGIN</span>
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
    // Financial Performance Chart
    var ctx = document.getElementById('financialChart').getContext('2d');
    var financialChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            datasets: [{
                label: 'Revenue',
                data: [385, 425, 445, 465, 485, 512, 478, 495, 485],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true
            }, {
                label: 'Expenses',
                data: [315, 295, 325, 308, 300, 322, 298, 315, 300],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true
            }, {
                label: 'Profit',
                data: [70, 130, 120, 157, 185, 190, 180, 180, 185],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + value + 'K';
                        }
                    }
                }
            }
        }
    });

    // Expense Breakdown Chart
    var ctx2 = document.getElementById('expenseChart').getContext('2d');
    var expenseChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Labor', 'Feed', 'Equipment', 'Utilities', 'Other'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#fd7e14', '#6c757d'],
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

function exportFinancialReport() {
    alert('Exporting financial report...');
    // Implement export functionality
}

function generateFinancialReport() {
    alert('Generating detailed financial report...');
    // Implement report generation
}
</script>
@stop
