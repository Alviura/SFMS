@extends('layouts.dashboard')

@section('title', 'Accountant Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-calculator mr-2"></i>Financial Management Center</h1>
            <p class="text-muted mb-0">Financial oversight, accounting, payroll management, and financial reporting</p>
        </div>
        <div>
            <span class="badge badge-{{ Auth::user()->getRoleColor() }} mr-2">
                <i class="fas fa-user-tie mr-1"></i>{{ Auth::user()->getRoleDisplayName() }}
            </span>
            <span class="badge badge-info">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
            <span class="badge badge-success">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Info boxes -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Revenue (This Month)</span>
                    <span class="info-box-number">KES {{ number_format($totalRevenue, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Expenses (This Month)</span>
                    <span class="info-box-number">KES {{ number_format($totalExpenses, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-file-invoice"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Invoices</span>
                    <span class="info-box-number">{{ $pendingInvoices }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Employees</span>
                    <span class="info-box-number">{{ $totalEmployees }}</span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Revenue & Expenses Chart -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Revenue & Expenses (Last 6 Months)
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="revenueExpensesChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cash Flow Summary -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-alt mr-1"></i>
                        Cash Flow Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-box bg-gradient-info">
                                <span class="info-box-icon"><i class="fas fa-wallet"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Opening Balance</span>
                                    <span class="info-box-number">KES {{ number_format($openingBalance, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-gradient-success">
                                <span class="info-box-icon"><i class="fas fa-arrow-down"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Inflow</span>
                                    <span class="info-box-number">KES {{ number_format($totalInflow, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-gradient-danger">
                                <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Outflow</span>
                                    <span class="info-box-number">KES {{ number_format($totalOutflow, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="progress-group">
                            <span class="progress-text">Current Balance</span>
                            <span class="float-right"><b>KES {{ number_format($openingBalance + $totalInflow - $totalOutflow, 2) }}</b></span>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Budget Items -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Budget Overview
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Budgeted</th>
                                <th>Spent</th>
                                <th>Remaining</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Feed & Supplies</td>
                                <td>KES 50,000.00</td>
                                <td>KES 32,000.00</td>
                                <td>KES 18,000.00</td>
                                <td><span class="badge badge-success">On Track</span></td>
                                <td>
                                    <a href="{{ route('budgets.index') }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Veterinary Services</td>
                                <td>KES 25,000.00</td>
                                <td>KES 28,000.00</td>
                                <td>KES -3,000.00</td>
                                <td><span class="badge badge-danger">Over Budget</span></td>
                                <td>
                                    <a href="{{ route('budgets.index') }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Equipment Maintenance</td>
                                <td>KES 15,000.00</td>
                                <td>KES 8,500.00</td>
                                <td>KES 6,500.00</td>
                                <td><span class="badge badge-success">On Track</span></td>
                                <td>
                                    <a href="{{ route('budgets.index') }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('budgets.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Create New Budget
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Financial Statements -->
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt mr-1"></i>
                        Financial Statements
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Statement Type</th>
                                <th>Period</th>
                                <th>Status</th>
                                <th>Generated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Income Statement</td>
                                <td>September 2025</td>
                                <td><span class="badge badge-success">Complete</span></td>
                                <td>Sep 28, 2025</td>
                                <td>
                                    <a href="{{ route('financial-statements.index') }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Balance Sheet</td>
                                <td>September 2025</td>
                                <td><span class="badge badge-warning">Pending</span></td>
                                <td>-</td>
                                <td>
                                    <a href="{{ route('financial-statements.create') }}" class="btn btn-xs btn-primary">
                                        <i class="fas fa-plus"></i> Generate
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>Cash Flow</td>
                                <td>September 2025</td>
                                <td><span class="badge badge-success">Complete</span></td>
                                <td>Sep 25, 2025</td>
                                <td>
                                    <a href="{{ route('financial-statements.index') }}" class="btn btn-xs btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('financial-statements.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Statements
                    </a>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-success btn-block mb-3">
                        <i class="fas fa-list mr-1"></i> Chart of Accounts
                    </a>
                    <a href="{{ route('budgets.create') }}" class="btn btn-danger btn-block mb-3">
                        <i class="fas fa-calculator mr-1"></i> Create Budget
                    </a>
                    <a href="{{ route('employee-payrolls.create') }}" class="btn btn-info btn-block mb-3">
                        <i class="fas fa-money-check-alt mr-1"></i> Process Payroll
                    </a>
                    <a href="{{ route('reports.financial') }}" class="btn btn-warning btn-block mb-3">
                        <i class="fas fa-chart-bar mr-1"></i> Generate Financial Report
                    </a>
                    <a href="{{ route('journals.create') }}" class="btn btn-secondary btn-block mb-3">
                        <i class="fas fa-book mr-1"></i> Create Journal Entry
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Expense Categories -->
            <div class="card">
                <div class="card-header bg-danger">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Expense Categories
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="expenseCategoriesChart" height="250"></canvas>
                </div>
            </div>
            <!-- /.card -->

            <!-- Upcoming Payments -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Upcoming Payments
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($upcomingPayments as $payment)
                                    <tr>
                                        <td>{{ $payment->description }}</td>
                                        <td>KES {{ number_format($payment->amount, 2) }}</td>
                                        <td>
                                            <span class="badge badge-{{ \Carbon\Carbon::parse($payment->due_date)->isPast() ? 'danger' : 'warning' }}">
                                                {{ \Carbon\Carbon::parse($payment->due_date)->format('M d, Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No upcoming payments</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Milk Sales -->
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-tint mr-1"></i>
                        Milk Sales (Last 7 Days)
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="milkSalesChart" height="200"></canvas>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payroll Summary -->
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">
                        <i class="fas fa-money-check-alt mr-1"></i>
                        Payroll Summary
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Employees</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payrollSummary as $dept => $data)
                                    <tr>
                                        <td>{{ $dept }}</td>
                                        <td>{{ $data['count'] }}</td>
                                        <td>KES {{ number_format($data['total'], 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-light font-weight-bold">
                                    <td>Total</td>
                                    <td>{{ $totalEmployees }}</td>
                                    <td>KES {{ number_format($totalPayroll, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('employee-payrolls.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View Payroll Details
                    </a>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
    <style>
        .info-box-icon {
            font-size: 1.5rem;
        }
    </style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Revenue & Expenses Chart
        var ctx = document.getElementById('revenueExpensesChart').getContext('2d');
        
        // Sample data for revenue and expenses
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Revenue',
                        data: [250000, 320000, 280000, 360000, 300000, 340000],
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: [180000, 210000, 190000, 240000, 200000, 220000],
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount (KES)'
                        }
                    }
                }
            }
        });

        // Expense Categories Chart
        var ctxExpense = document.getElementById('expenseCategoriesChart').getContext('2d');
        
        // Sample data for expense categories
        new Chart(ctxExpense, {
            type: 'doughnut',
            data: {
                labels: ['Feed', 'Salaries', 'Veterinary', 'Maintenance', 'Utilities', 'Transport', 'Equipment', 'Others'],
                datasets: [{
                    data: [35, 25, 15, 10, 5, 5, 3, 2],
                    backgroundColor: [
                        '#dc3545', // red
                        '#fd7e14', // orange
                        '#ffc107', // yellow
                        '#28a745', // green
                        '#17a2b8', // blue
                        '#6c757d', // gray
                        '#6610f2', // purple
                        '#e83e8c'  // pink
                    ]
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

        // Milk Sales Chart
        var ctxMilk = document.getElementById('milkSalesChart').getContext('2d');
        
        // Sample data for milk sales
        new Chart(ctxMilk, {
            type: 'line',
            data: {
                labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                datasets: [
                    {
                        label: 'Quantity (L)',
                        data: [120, 150, 140, 160, 145, 155, 170],
                        backgroundColor: 'rgba(23, 162, 184, 0.2)',
                        borderColor: 'rgba(23, 162, 184, 1)',
                        borderWidth: 2,
                        yAxisID: 'y',
                        fill: true
                    },
                    {
                        label: 'Revenue (KES)',
                        data: [6000, 7500, 7000, 8000, 7250, 7750, 8500],
                        backgroundColor: 'rgba(40, 167, 69, 0.2)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 2,
                        yAxisID: 'y1',
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Quantity (L)'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        title: {
                            display: true,
                            text: 'Revenue (KES)'
                        }
                    }
                }
            }
        });
    });
</script>
@stop
