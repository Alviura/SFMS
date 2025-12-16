@extends('layouts.admin')

@section('title', 'Labor & Overhead Analysis')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Labor & Overhead Cost Analysis</h1>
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
            <form method="GET" action="{{ route('poultry.reports.cost.labor-overhead') }}">
                <div class="row">
                    <div class="col-md-4">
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
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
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
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Labor Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($analysisData->sum('labor_cost'), 2) }}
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
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Utilities</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($analysisData->sum('utilities_cost'), 2) }}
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
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Overhead</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($analysisData->sum('overhead_cost'), 2) }}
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
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Indirect Costs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($analysisData->sum('total_indirect'), 2) }}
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
        <!-- Overhead Distribution Chart -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Indirect Cost Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="overheadChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Average Cost Percentages -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Distribution Metrics</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border-left-success p-3 bg-light">
                                <div class="small text-gray-600">Average Labor %</div>
                                <div class="h4 mb-0 font-weight-bold text-success">
                                    {{ number_format($analysisData->avg('indirect_percentage') * ($analysisData->sum('labor_cost') / $analysisData->sum('total_indirect')), 1) }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-left-warning p-3 bg-light">
                                <div class="small text-gray-600">Average Utilities %</div>
                                <div class="h4 mb-0 font-weight-bold text-warning">
                                    {{ number_format($analysisData->avg('indirect_percentage') * ($analysisData->sum('utilities_cost') / $analysisData->sum('total_indirect')), 1) }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-left-info p-3 bg-light">
                                <div class="small text-gray-600">Average Overhead %</div>
                                <div class="h4 mb-0 font-weight-bold text-info">
                                    {{ number_format($analysisData->avg('indirect_percentage') * ($analysisData->sum('overhead_cost') / $analysisData->sum('total_indirect')), 1) }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-left-primary p-3 bg-light">
                                <div class="small text-gray-600">Avg Indirect % of Total</div>
                                <div class="h4 mb-0 font-weight-bold text-primary">
                                    {{ number_format($analysisData->avg('indirect_percentage'), 1) }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Batch-Level Analysis -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Batch-Level Indirect Cost Analysis</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Farm</th>
                            <th class="text-right">Labor</th>
                            <th class="text-right">Utilities</th>
                            <th class="text-right">Overhead</th>
                            <th class="text-right">Other</th>
                            <th class="text-right">Total Indirect</th>
                            <th class="text-right">% of Total Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($analysisData as $data)
                            @php
                                $percentageClass = 'secondary';
                                if ($data['indirect_percentage'] > 30) {
                                    $percentageClass = 'danger';
                                } elseif ($data['indirect_percentage'] > 20) {
                                    $percentageClass = 'warning';
                                } elseif ($data['indirect_percentage'] > 0) {
                                    $percentageClass = 'success';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                        {{ $data['batch']->batch_number }}
                                    </a>
                                </td>
                                <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                <td class="text-right">KES {{ number_format($data['labor_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($data['utilities_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($data['overhead_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($data['other_costs'], 2) }}</td>
                                <td class="text-right font-weight-bold">
                                    KES {{ number_format($data['total_indirect'], 2) }}
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $percentageClass }}">
                                        {{ number_format($data['indirect_percentage'], 1) }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="font-weight-bold bg-light">
                        <tr>
                            <td colspan="2">TOTAL</td>
                            <td class="text-right">KES {{ number_format($analysisData->sum('labor_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($analysisData->sum('utilities_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($analysisData->sum('overhead_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($analysisData->sum('other_costs'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($analysisData->sum('total_indirect'), 2) }}</td>
                            <td class="text-right">
                                <span class="badge badge-primary">
                                    {{ number_format($analysisData->avg('indirect_percentage'), 1) }}%
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Farm-Level Summary -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Farm-Level Summary</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Farm</th>
                            <th class="text-center">Batches</th>
                            <th class="text-right">Labor Cost</th>
                            <th class="text-right">Utilities Cost</th>
                            <th class="text-right">Overhead Cost</th>
                            <th class="text-right">Total Indirect</th>
                            <th class="text-right">Avg per Batch</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($farmSummary as $summary)
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.farms.show', $summary['farm']->id) }}">
                                        {{ $summary['farm']->name }}
                                    </a>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $summary['batch_count'] }}</span>
                                </td>
                                <td class="text-right">KES {{ number_format($summary['labor_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($summary['utilities_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($summary['overhead_cost'], 2) }}</td>
                                <td class="text-right font-weight-bold">
                                    KES {{ number_format($summary['total'], 2) }}
                                </td>
                                <td class="text-right">
                                    KES {{ number_format($summary['total'] / $summary['batch_count'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="font-weight-bold bg-light">
                        <tr>
                            <td>TOTAL</td>
                            <td class="text-center">{{ $farmSummary->sum('batch_count') }}</td>
                            <td class="text-right">KES {{ number_format($farmSummary->sum('labor_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($farmSummary->sum('utilities_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($farmSummary->sum('overhead_cost'), 2) }}</td>
                            <td class="text-right">KES {{ number_format($farmSummary->sum('total'), 2) }}</td>
                            <td class="text-right">
                                KES {{ number_format($farmSummary->sum('total') / $farmSummary->sum('batch_count'), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Info Alert -->
    <div class="alert alert-info">
        <h5><i class="fas fa-info-circle mr-2"></i>Understanding Indirect Costs</h5>
        <p class="mb-0">
            <strong>Indirect costs</strong> (labor, utilities, overhead, and other) are expenses that cannot be directly attributed to a specific product but are necessary for operations. 
            A typical indirect cost percentage ranges from <strong>15-25%</strong> of total costs. Higher percentages may indicate inefficiencies or overhead issues.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Overhead Distribution Pie Chart
    const ctx = document.getElementById('overheadChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Labor', 'Utilities', 'Overhead', 'Other'],
            datasets: [{
                data: [
                    {{ $analysisData->sum('labor_cost') }},
                    {{ $analysisData->sum('utilities_cost') }},
                    {{ $analysisData->sum('overhead_cost') }},
                    {{ $analysisData->sum('other_costs') }}
                ],
                backgroundColor: [
                    '#1cc88a',
                    '#f6c23e',
                    '#36b9cc',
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
                            
                            // Calculate percentage
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            label += ' (' + percentage + '%)';
                            
                            return label;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
