@extends('layouts.dashboard')

@section('title', 'Employee Payroll')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Employee Payroll</h1>
            <p class="text-muted mb-0">Manage employee salaries, wages, deductions, and payroll processing</p>
        </div>
        <div>
            <a href="{{ route('employee-payrolls.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Process Payroll
            </a>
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
                    <span class="info-box-text">Total Payroll</span>
                    <span class="info-box-number">KSH {{ number_format($totalPayroll ?? 850000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 8%
                        </span>
                        vs last month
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
                    <span class="info-box-text">Processed</span>
                    <span class="info-box-number">{{ $processedPayrolls ?? '28' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-calendar-check"></i> On schedule
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pendingPayrolls ?? '4' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 12%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-hourglass-half"></i> In progress
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-minus-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Deductions</span>
                    <span class="info-box-number">KSH {{ number_format($totalDeductions ?? 125000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calculator"></i> 14.7% of gross
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Payroll Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Payroll Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>Processed</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="month_filter">
                                <option value="">All Months</option>
                                <option value="current" {{ request('month') == 'current' ? 'selected' : '' }}>Current Month</option>
                                <option value="last" {{ request('month') == 'last' ? 'selected' : '' }}>Last Month</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search employees..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Period</th>
                                    <th>Gross Pay</th>
                                    <th>Deductions</th>
                                    <th>Net Pay</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payrolls ?? [] as $payroll)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $payroll->employee->first_name ?? 'John' }} {{ $payroll->employee->last_name ?? 'Doe' }}</div>
                                                <small class="text-muted">{{ $payroll->employee->position ?? 'Farm Worker' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $payroll->pay_period ?? 'September 2024' }}</div>
                                            <small class="text-muted">{{ $payroll->pay_date ? $payroll->pay_date->format('M d, Y') : 'Sep 30, 2024' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSH {{ number_format($payroll->gross_pay ?? 35000) }}</div>
                                            <small class="text-muted">Base + overtime</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">KSH {{ number_format($payroll->total_deductions ?? 5250) }}</div>
                                            <small class="text-muted">Tax, NHIF, NSSF</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">KSH {{ number_format(($payroll->gross_pay ?? 35000) - ($payroll->total_deductions ?? 5250)) }}</div>
                                            <small class="text-muted">
                                                @php 
                                                    $netPercentage = (($payroll->gross_pay ?? 35000) - ($payroll->total_deductions ?? 5250)) / ($payroll->gross_pay ?? 35000) * 100;
                                                @endphp
                                                {{ round($netPercentage) }}% of gross
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $payroll->status ?? 'processed';
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'processed' => 'success',
                                                'approved' => 'info',
                                                'paid' => 'primary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employee-payrolls.show', $payroll->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employee-payrolls.edit', $payroll->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $payroll->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Payroll Records Found</h5>
                                            <p class="text-muted">Start processing employee payroll to track salaries and payments.</p>
                                            <a href="{{ route('employee-payrolls.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Process First Payroll
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportPayrolls()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printPayrolls()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($payrolls ?? []) }} payroll records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Payroll Summary Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Payroll Breakdown
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="payroll-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="payrollChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Monthly Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        This Month
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="monthly-summary">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Total Processed</div>
                                <div class="text-muted small">KSH 850,000 for 28 employees</div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> 100% completion</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Average Salary</div>
                                <div class="text-muted small">KSH 30,357 per employee</div>
                                <small class="text-info"><i class="fas fa-calculator"></i> Based on 28 employees</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Total Deductions</div>
                                <div class="text-muted small">KSH 125,000 (14.7%)</div>
                                <small class="text-warning"><i class="fas fa-minus-circle"></i> Tax & benefits</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('employee-payrolls.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Process Payroll
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payroll Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Payroll Stats
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">850K</h5>
                                <span class="description-text text-success">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">28</h5>
                                <span class="description-text text-primary">PROCESSED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">725K</h5>
                                <span class="description-text text-info">NET PAY</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">125K</h5>
                                <span class="description-text text-warning">DEDUCTIONS</span>
                            </div>
                        </div>
                    </div>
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
.payroll-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Payroll Chart
$(function() {
    var ctx = document.getElementById('payrollChart').getContext('2d');
    var payrollChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Net Pay', 'Tax Deductions', 'NHIF', 'NSSF'],
            datasets: [{
                data: [725000, 85000, 25000, 15000],
                backgroundColor: ['#28a745', '#dc3545', '#17a2b8', '#ffc107'],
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

// Quick actions
function confirmDelete(payrollId) {
    if (confirm('Are you sure you want to delete this payroll record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/employee-payrolls/' + payrollId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportPayrolls() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printPayrolls() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="month_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('month', this.value);
    } else {
        params.delete('month');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('search', this.value);
        } else {
            params.delete('search');
        }
        window.location.search = params.toString();
    }
});
</script>
@stop
