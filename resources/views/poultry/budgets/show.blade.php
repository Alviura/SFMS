@extends('layouts.dashboard')

@section('title', 'Budget Details')

@section('content_header')
    <h1>Budget Details</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Budget Details</h1>
        <div>
            <a href="{{ route('poultry.budgets.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Back to List
            </a>
            @if($budget->status === 'draft')
                <a href="{{ route('poultry.budgets.edit', $budget->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
            @endif
            <a href="{{ route('poultry.budgets.vs-actual', $budget->id) }}" class="btn btn-primary">
                <i class="fas fa-chart-bar mr-1"></i> Vs Actual
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    <!-- Budget Overview -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-info-circle mr-2"></i>Budget Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Budget Name</label>
                            <div class="font-weight-bold">{{ $budget->name }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Period</label>
                            <div>
                                <span class="badge badge-secondary">{{ ucfirst($budget->period) }}</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Start Date</label>
                            <div class="font-weight-bold">{{ $budget->start_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">End Date</label>
                            <div class="font-weight-bold">{{ $budget->end_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Status</label>
                            <div>
                                @if($budget->status === 'active')
                                    <span class="badge badge-success">Active</span>
                                @elseif($budget->status === 'draft')
                                    <span class="badge badge-warning">Draft</span>
                                @else
                                    <span class="badge badge-secondary">{{ ucfirst($budget->status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Created By</label>
                            <div>{{ $budget->creator->name ?? 'N/A' }}</div>
                        </div>
                        @if($budget->description)
                            <div class="col-12">
                                <label class="text-muted small">Description</label>
                                <div>{{ $budget->description }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-dollar-sign mr-2"></i>Budget Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Budgeted Amount</label>
                        <div class="h4 mb-0 text-primary">
                            KES {{ number_format($budget->total_expense, 2) }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Actual Spending</label>
                        <div class="h4 mb-0 text-info">
                            KES {{ number_format($budget->total_actual_expense, 2) }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Variance</label>
                        @php
                            $variance = $budget->expense_variance;
                            $class = $variance > 0 ? 'text-danger' : 'text-success';
                        @endphp
                        <div class="h4 mb-0 {{ $class }}">
                            {{ $variance > 0 ? '+' : '' }}KES {{ number_format($variance, 2) }}
                        </div>
                    </div>
                    <div>
                        <label class="text-muted small">Budget Utilization</label>
                        @php
                            $utilization = $budget->total_expense > 0 
                                ? ($budget->total_actual_expense / $budget->total_expense) * 100 
                                : 0;
                            $progressClass = $utilization > 100 ? 'bg-danger' : ($utilization > 90 ? 'bg-warning' : 'bg-success');
                        @endphp
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar {{ $progressClass }}" 
                                 role="progressbar" 
                                 style="width: {{ min($utilization, 100) }}%"
                                 aria-valuenow="{{ $utilization }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ number_format($utilization, 1) }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Items -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list mr-2"></i>Budget Items ({{ $budget->budgetItems->count() }})
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Category</th>
                            <th class="text-right">Budgeted Amount</th>
                            <th class="text-right">Actual Amount</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">% Variance</th>
                            <th class="text-center">Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($budget->budgetItems as $item)
                            <tr>
                                <td class="font-weight-bold">{{ ucfirst($item->name) }}</td>
                                <td class="text-right">KES {{ number_format($item->amount, 2) }}</td>
                                <td class="text-right">KES {{ number_format($item->actual_amount, 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $itemVariance = $item->variance;
                                        $class = $itemVariance > 0 ? 'text-danger' : 'text-success';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $itemVariance > 0 ? '+' : '' }}KES {{ number_format($itemVariance, 2) }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    @php
                                        $percentVariance = $item->variance_percentage;
                                        $class = $percentVariance > 0 ? 'text-danger' : 'text-success';
                                    @endphp
                                    <span class="{{ $class }}">
                                        {{ $percentVariance > 0 ? '+' : '' }}{{ number_format($percentVariance, 1) }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($item->actual_amount > $item->amount)
                                        <span class="badge badge-danger">Over Budget</span>
                                    @elseif($item->actual_amount < $item->amount * 0.9)
                                        <span class="badge badge-success">Under Budget</span>
                                    @else
                                        <span class="badge badge-warning">On Track</span>
                                    @endif
                                </td>
                                <td>{{ $item->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No budget items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="font-weight-bold bg-light">
                        <tr>
                            <td>TOTAL</td>
                            <td class="text-right">KES {{ number_format($budget->total_expense, 2) }}</td>
                            <td class="text-right">KES {{ number_format($budget->total_actual_expense, 2) }}</td>
                            <td class="text-right">
                                @php
                                    $variance = $budget->expense_variance;
                                    $class = $variance > 0 ? 'text-danger' : 'text-success';
                                @endphp
                                <span class="{{ $class }}">
                                    {{ $variance > 0 ? '+' : '' }}KES {{ number_format($variance, 2) }}
                                </span>
                            </td>
                            <td class="text-right">
                                @php
                                    $percentVariance = $budget->expense_variance_percentage;
                                    $class = $percentVariance > 0 ? 'text-danger' : 'text-success';
                                @endphp
                                <span class="{{ $class }}">
                                    {{ $percentVariance > 0 ? '+' : '' }}{{ number_format($percentVariance, 1) }}%
                                </span>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    @if($budget->status === 'draft')
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">Budget Actions</h6>
                        <small class="text-muted">This budget is in draft status</small>
                    </div>
                    <div>
                        <form action="{{ route('poultry.budgets.approve', $budget->id) }}" 
                              method="POST" 
                              style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to approve this budget? Once approved, it cannot be edited.')">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check mr-1"></i> Approve Budget
                            </button>
                        </form>
                        
                        <a href="{{ route('poultry.budgets.edit', $budget->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit mr-1"></i> Edit Budget
                        </a>
                        
                        <form action="{{ route('poultry.budgets.destroy', $budget->id) }}" 
                              method="POST" 
                              style="display: inline;"
                              onsubmit="return confirm('Are you sure you want to delete this budget? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash mr-1"></i> Delete Budget
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
