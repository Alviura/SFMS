@extends('layouts.admin')

@section('title', 'Cost Variance Analysis')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Cost Variance Analysis</h1>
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
            <form method="GET" action="{{ route('poultry.reports.cost.variance') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Batch Type</label>
                            <select name="batch_type" class="form-control">
                                <option value="broilers" {{ request('batch_type', 'broilers') == 'broilers' ? 'selected' : '' }}>Broilers</option>
                                <option value="layers" {{ request('batch_type') == 'layers' ? 'selected' : '' }}>Layers</option>
                            </select>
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

    <!-- Average Costs Display -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-chart-line mr-2"></i>Average Costs (Benchmark)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 text-center mb-3">
                            <div class="small text-gray-600">Chick Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-primary">
                                KES {{ number_format($avgCosts['chick_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-md-2 text-center mb-3">
                            <div class="small text-gray-600">Feed Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-warning">
                                KES {{ number_format($avgCosts['feed_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-md-2 text-center mb-3">
                            <div class="small text-gray-600">Medication Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-success">
                                KES {{ number_format($avgCosts['medication_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-md-2 text-center mb-3">
                            <div class="small text-gray-600">Labor Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-info">
                                KES {{ number_format($avgCosts['labor_cost'], 2) }}
                            </div>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="small text-gray-600">Total Cost</div>
                            <div class="h4 mb-0 font-weight-bold text-primary">
                                KES {{ number_format($avgCosts['total_cost'], 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Variance Summary Chart -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Variance Overview</h6>
                </div>
                <div class="card-body">
                    <canvas id="varianceChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Variance Table -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Detailed Variance Analysis (Last 20 Batches)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm" id="dataTable">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle">Batch</th>
                            <th rowspan="2" class="align-middle">Farm</th>
                            <th colspan="2" class="text-center bg-light">Chick Cost</th>
                            <th colspan="2" class="text-center bg-light">Feed Cost</th>
                            <th colspan="2" class="text-center bg-light">Medication</th>
                            <th colspan="2" class="text-center bg-light">Labor</th>
                            <th colspan="2" class="text-center bg-light">Total Cost</th>
                        </tr>
                        <tr>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                            <th class="text-right">Actual</th>
                            <th class="text-right">Variance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($varianceData as $data)
                            <tr>
                                <td>
                                    <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                        {{ $data['batch']->batch_number }}
                                    </a>
                                </td>
                                <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                
                                <!-- Chick Cost -->
                                <td class="text-right">{{ number_format($data['costs']['chick_cost'], 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $data['variances']['chick_cost'];
                                        $class = $variance < 0 ? 'text-success' : 'text-danger';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                                    </span>
                                </td>
                                
                                <!-- Feed Cost -->
                                <td class="text-right">{{ number_format($data['costs']['feed_cost'], 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $data['variances']['feed_cost'];
                                        $class = $variance < 0 ? 'text-success' : 'text-danger';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                                    </span>
                                </td>
                                
                                <!-- Medication Cost -->
                                <td class="text-right">{{ number_format($data['costs']['medication_cost'], 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $data['variances']['medication_cost'];
                                        $class = $variance < 0 ? 'text-success' : 'text-danger';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                                    </span>
                                </td>
                                
                                <!-- Labor Cost -->
                                <td class="text-right">{{ number_format($data['costs']['labor_cost'], 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $data['variances']['labor_cost'];
                                        $class = $variance < 0 ? 'text-success' : 'text-danger';
                                    @endphp
                                    <span class="{{ $class }} font-weight-bold">
                                        {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                                    </span>
                                </td>
                                
                                <!-- Total Cost -->
                                <td class="text-right font-weight-bold">{{ number_format($data['costs']['total_cost'], 2) }}</td>
                                <td class="text-right">
                                    @php
                                        $variance = $data['variances']['total_cost'];
                                        $class = $variance < 0 ? 'text-success' : 'text-danger';
                                        $badgeClass = $variance < 0 ? 'badge-success' : 'badge-danger';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $variance > 0 ? '+' : '' }}{{ number_format($variance, 2) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Variance Summary Cards -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-left-success">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-arrow-down mr-2"></i>Below Average (Better Performance)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th class="text-right">Actual Cost</th>
                                    <th class="text-right">Savings</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $belowAverage = $varianceData->filter(fn($d) => $d['variances']['total_cost'] < 0)
                                        ->sortBy('variances.total_cost')
                                        ->take(5);
                                @endphp
                                @forelse($belowAverage as $data)
                                    <tr>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                                {{ $data['batch']->batch_number }}
                                            </a>
                                        </td>
                                        <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                        <td class="text-right">KES {{ number_format($data['costs']['total_cost'], 2) }}</td>
                                        <td class="text-right text-success font-weight-bold">
                                            KES {{ number_format(abs($data['variances']['total_cost']), 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No batches below average</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow border-left-danger">
                <div class="card-header bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-arrow-up mr-2"></i>Above Average (Needs Attention)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th class="text-right">Actual Cost</th>
                                    <th class="text-right">Overage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $aboveAverage = $varianceData->filter(fn($d) => $d['variances']['total_cost'] > 0)
                                        ->sortByDesc('variances.total_cost')
                                        ->take(5);
                                @endphp
                                @forelse($aboveAverage as $data)
                                    <tr>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                                {{ $data['batch']->batch_number }}
                                            </a>
                                        </td>
                                        <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                        <td class="text-right">KES {{ number_format($data['costs']['total_cost'], 2) }}</td>
                                        <td class="text-right text-danger font-weight-bold">
                                            +KES {{ number_format($data['variances']['total_cost'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No batches above average</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Box -->
    <div class="alert alert-info">
        <h5><i class="fas fa-info-circle mr-2"></i>Understanding Cost Variance</h5>
        <p class="mb-0">
            <strong>Cost variance</strong> shows the difference between actual costs and average costs. 
            <span class="text-success font-weight-bold">Negative variance (green)</span> means costs are below average, which is good. 
            <span class="text-danger font-weight-bold">Positive variance (red)</span> means costs are above average, which requires investigation.
            Use this analysis to identify best practices from high-performing batches and address issues in underperforming ones.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Variance Chart
    const ctx = document.getElementById('varianceChart').getContext('2d');
    
    const batchLabels = @json($varianceData->pluck('batch.batch_number')->values());
    const chickVariances = @json($varianceData->pluck('variances.chick_cost')->values());
    const feedVariances = @json($varianceData->pluck('variances.feed_cost')->values());
    const medicationVariances = @json($varianceData->pluck('variances.medication_cost')->values());
    const laborVariances = @json($varianceData->pluck('variances.labor_cost')->values());
    const totalVariances = @json($varianceData->pluck('variances.total_cost')->values());

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: batchLabels,
            datasets: [
                {
                    label: 'Chick Cost Variance',
                    data: chickVariances,
                    backgroundColor: 'rgba(78, 115, 223, 0.7)',
                    borderColor: '#4e73df',
                    borderWidth: 1
                },
                {
                    label: 'Feed Cost Variance',
                    data: feedVariances,
                    backgroundColor: 'rgba(246, 194, 62, 0.7)',
                    borderColor: '#f6c23e',
                    borderWidth: 1
                },
                {
                    label: 'Medication Variance',
                    data: medicationVariances,
                    backgroundColor: 'rgba(28, 200, 138, 0.7)',
                    borderColor: '#1cc88a',
                    borderWidth: 1
                },
                {
                    label: 'Labor Variance',
                    data: laborVariances,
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
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            const value = context.parsed.y;
                            label += (value > 0 ? '+' : '') + 'KES ' + value.toLocaleString();
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    stacked: false,
                },
                y: {
                    stacked: false,
                    title: {
                        display: true,
                        text: 'Variance (KES)'
                    },
                    ticks: {
                        callback: function(value) {
                            return (value > 0 ? '+' : '') + 'KES ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
