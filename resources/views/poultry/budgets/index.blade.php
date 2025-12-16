@extends('layouts.dashboard')

@section('title', 'Poultry Budgets')

@section('content_header')
    <h1>Poultry Budgets</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Poultry Budgets</h1>
        <a href="{{ route('poultry.budgets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Create Budget
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Budgets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $budgets->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Budgets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $budgets->where('status', 'active')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Draft Budgets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $budgets->where('status', 'draft')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-edit fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Budgeted</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($budgets->sum('total_expense'), 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Budgets List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Budget List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Period</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="text-right">Budgeted Amount</th>
                            <th class="text-right">Actual Amount</th>
                            <th class="text-right">Variance</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($budgets as $budget)
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.budgets.show', $budget->id) }}" class="font-weight-bold">
                                        {{ $budget->name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ ucfirst($budget->period) }}</span>
                                </td>
                                <td>{{ $budget->start_date->format('M d, Y') }}</td>
                                <td>{{ $budget->end_date->format('M d, Y') }}</td>
                                <td>
                                    @if($budget->status === 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($budget->status === 'draft')
                                        <span class="badge badge-warning">Draft</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($budget->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-right">KES {{ number_format($budget->total_expense, 2) }}</td>
                                <td class="text-right">KES {{ number_format($budget->total_actual_expense, 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $budget->expense_variance;
                                        $class = $variance > 0 ? 'text-danger' : 'text-success';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $variance > 0 ? '+' : '' }}KES {{ number_format($variance, 2) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('poultry.budgets.show', $budget->id) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('poultry.budgets.vs-actual', $budget->id) }}" 
                                           class="btn btn-sm btn-primary" title="Vs Actual">
                                            <i class="fas fa-chart-bar"></i>
                                        </a>
                                        @if($budget->status === 'draft')
                                            <a href="{{ route('poultry.budgets.edit', $budget->id) }}" 
                                               class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('poultry.budgets.approve', $budget->id) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Approve" onclick="return confirm('Approve this budget?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('poultry.budgets.destroy', $budget->id) }}" 
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        title="Delete" onclick="return confirm('Delete this budget?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    No budgets found. <a href="{{ route('poultry.budgets.create') }}">Create your first budget</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($budgets->hasPages())
                <div class="mt-3">
                    {{ $budgets->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Info Box -->
    <div class="alert alert-info">
        <h5><i class="fas fa-info-circle mr-2"></i>About Budgets</h5>
        <p class="mb-0">
            <strong>Budgets</strong> help you plan and track your poultry farm expenses by category. 
            Create budgets for different time periods (monthly, quarterly, annual), set target amounts for each cost category, 
            and compare actual costs against your budget to identify variances and control expenses effectively.
        </p>
    </div>
</div>
@endsection
