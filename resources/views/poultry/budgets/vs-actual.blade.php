@extends('layouts.dashboard')

@section('title', 'Budget vs Actual')

@section('content_header')
    <h1>Budget vs Actual Comparison</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Budget vs Actual Comparison</h1>
        <div>
            <form action="{{ route('poultry.budgets.update-actuals', $budget->id) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-sync mr-1"></i> Refresh Actuals
                </button>
            </form>
            <a href="{{ route('poultry.budgets.show', $budget->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Back to Details
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <!-- Budget Info Header -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label class="text-muted small">Budget Name</label>
                    <div class="font-weight-bold">{{ $budget->name }}</div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Period</label>
                    <div>{{ $budget->start_date->format('M d, Y') }} - {{ $budget->end_date->format('M d, Y') }}</div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($budget->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-{{ $budget->status === 'draft' ? 'warning' : 'secondary' }}">
                                {{ ucfirst($budget->status) }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="text-muted small">Last Updated</label>
                    <div>{{ $budget->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Budgeted Amount</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($budget->total_expense, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Actual Spending</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($budget->total_actual_expense, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            @php
                $variance = $budget->expense_variance;
                $varClass = $variance > 0 ? 'danger' : 'success';
                $icon = $variance > 0 ? 'arrow-up' : 'arrow-down';
            @endphp
            <div class="card border-left-{{ $varClass }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-{{ $varClass }} text-uppercase mb-1">
                                Variance ({{ $variance > 0 ? 'Over' : 'Under' }} Budget)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $variance > 0 ? '+' : '' }}KES {{ number_format($variance, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-{{ $icon }} fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Budget vs Actual Chart -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Budget vs Actual by Category</h6>
                </div>
                <div class="card-body">
                    <canvas id="budgetVsActualChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Variance Chart -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Variance Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="varianceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Comparison Table -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Detailed Comparison</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Category</th>
                            <th class="text-right">Budgeted</th>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">% Variance</th>
                            <th class="text-right">% of Budget Used</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($budget->budgetItems as $item)
                            @php
                                $utilized = $item->amount > 0 ? ($item->actual_amount / $item->amount) * 100 : 0;
                                $statusClass = $item->actual_amount > $item->amount ? 'danger' : ($utilized > 90 ? 'warning' : 'success');
                            @endphp
                            <tr>
                                <td class="font-weight-bold">{{ ucfirst($item->name) }}</td>
                                <td class="text-right">KES {{ number_format($item->amount, 2) }}</td>
                                <td class="text-right">KES {{ number_format($item->actual_amount, 2) }}</td>
                                <td class="text-right">
                                    <span class="font-weight-bold text-{{ $item->variance > 0 ? 'danger' : 'success' }}">
                                        {{ $item->variance > 0 ? '+' : '' }}KES {{ number_format($item->variance, 2) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="text-{{ $item->variance_percentage > 0 ? 'danger' : 'success' }}">
                                        {{ $item->variance_percentage > 0 ? '+' : '' }}{{ number_format($item->variance_percentage, 1) }}%
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-{{ $statusClass }}" 
                                             role="progressbar" 
                                             style="width: {{ min($utilized, 100) }}%"
                                             aria-valuenow="{{ $utilized }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            {{ number_format($utilized, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($item->actual_amount > $item->amount)
                                        <span class="badge badge-danger">Over Budget</span>
                                    @elseif($utilized > 90)
                                        <span class="badge badge-warning">Near Limit</span>
                                    @else
                                        <span class="badge badge-success">Within Budget</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="font-weight-bold bg-light">
                        <tr>
                            <td>TOTAL</td>
                            <td class="text-right">KES {{ number_format($budget->total_expense, 2) }}</td>
                            <td class="text-right">KES {{ number_format($budget->total_actual_expense, 2) }}</td>
                            <td class="text-right">
                                <span class="text-{{ $budget->expense_variance > 0 ? 'danger' : 'success' }}">
                                    {{ $budget->expense_variance > 0 ? '+' : '' }}KES {{ number_format($budget->expense_variance, 2) }}
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="text-{{ $budget->expense_variance_percentage > 0 ? 'danger' : 'success' }}">
                                    {{ $budget->expense_variance_percentage > 0 ? '+' : '' }}{{ number_format($budget->expense_variance_percentage, 1) }}%
                                </span>
                            </td>
                            <td class="text-right">
                                @php
                                    $totalUtilized = $budget->total_expense > 0 ? ($budget->total_actual_expense / $budget->total_expense) * 100 : 0;
                                @endphp
                                {{ number_format($totalUtilized, 1) }}%
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Analysis & Recommendations -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-lightbulb mr-2"></i>Budget Analysis & Recommendations
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-success">Areas Performing Well</h6>
                    <ul>
                        @php
                            $underBudget = $budget->budgetItems->filter(fn($i) => $i->actual_amount < $i->amount * 0.9);
                        @endphp
                        @forelse($underBudget as $item)
                            <li>
                                <strong>{{ ucfirst($item->name) }}</strong>: 
                                Under budget by KES {{ number_format($item->amount - $item->actual_amount, 2) }}
                            </li>
                        @empty
                            <li>No categories significantly under budget</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="font-weight-bold text-danger">Areas Needing Attention</h6>
                    <ul>
                        @php
                            $overBudget = $budget->budgetItems->filter(fn($i) => $i->actual_amount > $i->amount);
                        @endphp
                        @forelse($overBudget as $item)
                            <li>
                                <strong>{{ ucfirst($item->name) }}</strong>: 
                                Over budget by KES {{ number_format($item->actual_amount - $item->amount, 2) }}
                            </li>
                        @empty
                            <li>All categories within budget</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Budget vs Actual Bar Chart
    const ctx1 = document.getElementById('budgetVsActualChart').getContext('2d');
    const categories = @json($budget->budgetItems->pluck('name'));
    const budgeted = @json($budget->budgetItems->pluck('amount'));
    const actual = @json($budget->budgetItems->pluck('actual_amount'));

    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: categories.map(c => c.charAt(0).toUpperCase() + c.slice(1)),
            datasets: [
                {
                    label: 'Budgeted',
                    data: budgeted,
                    backgroundColor: 'rgba(78, 115, 223, 0.7)',
                    borderColor: '#4e73df',
                    borderWidth: 1
                },
                {
                    label: 'Actual',
                    data: actual,
                    backgroundColor: 'rgba(54, 185, 204, 0.7)',
                    borderColor: '#36b9cc',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': KES ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KES ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Variance Pie Chart
    const ctx2 = document.getElementById('varianceChart').getContext('2d');
    const variances = @json($budget->budgetItems->pluck('variance'));
    const positiveVar = variances.filter(v => v > 0).reduce((a, b) => a + b, 0);
    const negativeVar = Math.abs(variances.filter(v => v < 0).reduce((a, b) => a + b, 0));

    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Over Budget', 'Under Budget'],
            datasets: [{
                data: [positiveVar, negativeVar],
                backgroundColor: [
                    'rgba(231, 74, 59, 0.7)',
                    'rgba(28, 200, 138, 0.7)'
                ],
                borderColor: ['#e74a3b', '#1cc88a'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': KES ' + context.parsed.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
