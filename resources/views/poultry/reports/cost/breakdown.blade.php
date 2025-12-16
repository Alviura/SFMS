@extends('layouts.admin')

@section('title', 'Cost Breakdown Report')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Cost Breakdown Report</h1>
        <a href="{{ route('poultry.reports.cost.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Back to Reports
        </a>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-2"></i>Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('poultry.reports.cost.breakdown') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Farm</label>
                            <select name="farm_id" class="form-control">
                                <option value="">All Farms</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                        {{ $farm->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Batch Type</label>
                            <select name="batch_type" class="form-control">
                                <option value="">All Types</option>
                                <option value="broilers" {{ request('batch_type') == 'broilers' ? 'selected' : '' }}>Broilers</option>
                                <option value="layers" {{ request('batch_type') == 'layers' ? 'selected' : '' }}>Layers</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search mr-1"></i> Apply
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Chick Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['chick_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-egg fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Feed Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['feed_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wheat-awn fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Medication Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['medication_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-pills fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Labor Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['labor_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Utilities Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['utilities_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bolt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Overhead Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['overhead_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-industry fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Mortality Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['mortality_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-heart-broken fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($totalCosts['total'], 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Cost Distribution Chart -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="costPieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Batch Breakdown Table -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Batch-Level Breakdown</h6>
                    <small class="text-muted">{{ $batchData->count() }} batches</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th class="text-right">Feed Cost</th>
                                    <th class="text-right">Medication</th>
                                    <th class="text-right">Labor</th>
                                    <th class="text-right">Total Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($batchData as $data)
                                    <tr>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                                {{ $data['batch']->batch_number }}
                                            </a>
                                        </td>
                                        <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $data['batch']->batch_type == 'broilers' ? 'primary' : 'success' }}">
                                                {{ ucfirst($data['batch']->batch_type) }}
                                            </span>
                                        </td>
                                        <td class="text-right">{{ number_format($data['costs']['feed_cost'], 2) }}</td>
                                        <td class="text-right">{{ number_format($data['costs']['medication_cost'], 2) }}</td>
                                        <td class="text-right">{{ number_format($data['costs']['labor_cost'], 2) }}</td>
                                        <td class="text-right font-weight-bold">{{ number_format($data['costs']['total_cost'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Batch Data -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Complete Cost Breakdown by Batch</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Batch</th>
                            <th class="text-right">Chicks</th>
                            <th class="text-right">Feed</th>
                            <th class="text-right">Medication</th>
                            <th class="text-right">Labor</th>
                            <th class="text-right">Utilities</th>
                            <th class="text-right">Overhead</th>
                            <th class="text-right">Mortality</th>
                            <th class="text-right">Other</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($batchData as $data)
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                        {{ $data['batch']->batch_number }}
                                    </a>
                                </td>
                                <td class="text-right">{{ number_format($data['costs']['chick_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['feed_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['medication_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['labor_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['utilities_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['overhead_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['mortality_cost'], 2) }}</td>
                                <td class="text-right">{{ number_format($data['costs']['other_costs'], 2) }}</td>
                                <td class="text-right font-weight-bold">{{ number_format($data['costs']['total_cost'], 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="font-weight-bold bg-light">
                            <td>TOTAL</td>
                            <td class="text-right">{{ number_format($totalCosts['chick_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['feed_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['medication_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['labor_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['utilities_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['overhead_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['mortality_cost'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['other_costs'], 2) }}</td>
                            <td class="text-right">{{ number_format($totalCosts['total'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Cost Distribution Pie Chart
    const ctx = document.getElementById('costPieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Chicks', 'Feed', 'Medication', 'Labor', 'Utilities', 'Overhead', 'Mortality', 'Other'],
            datasets: [{
                data: [
                    {{ $totalCosts['chick_cost'] }},
                    {{ $totalCosts['feed_cost'] }},
                    {{ $totalCosts['medication_cost'] }},
                    {{ $totalCosts['labor_cost'] }},
                    {{ $totalCosts['utilities_cost'] }},
                    {{ $totalCosts['overhead_cost'] }},
                    {{ $totalCosts['mortality_cost'] }},
                    {{ $totalCosts['other_costs'] }}
                ],
                backgroundColor: [
                    '#4e73df',
                    '#f6c23e',
                    '#1cc88a',
                    '#36b9cc',
                    '#6c757d',
                    '#5a5c69',
                    '#e74a3b',
                    '#858796'
                ]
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
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += 'KES ' + context.parsed.toLocaleString();
                            return label;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
