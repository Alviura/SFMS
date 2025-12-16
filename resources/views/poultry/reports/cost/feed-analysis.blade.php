@extends('layouts.admin')

@section('title', 'Feed Cost Analysis')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Feed Cost Analysis</h1>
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
            <form method="GET" action="{{ route('poultry.reports.cost.feed-analysis') }}">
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
                            <label>Batch Type</label>
                            <select name="batch_type" class="form-control">
                                <option value="">All Types</option>
                                <option value="broilers" {{ request('batch_type') == 'broilers' ? 'selected' : '' }}>Broilers</option>
                                <option value="layers" {{ request('batch_type') == 'layers' ? 'selected' : '' }}>Layers</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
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
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Feed (Kg)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($feedData->sum('feed_quantity'), 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wheat-awn fa-2x text-gray-300"></i>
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
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Average FCR</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($feedData->where('fcr', '>', 0)->avg('fcr'), 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Feed Cost</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                KES {{ number_format($feedData->sum('feed_cost'), 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Trends Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Feed Trends</h6>
                </div>
                <div class="card-body">
                    <canvas id="feedTrendsChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Average Cost per Kg -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cost Metrics</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="small text-gray-500">Average Cost per Kg</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            KES {{ number_format($feedData->where('feed_quantity', '>', 0)->avg('cost_per_kg'), 2) }}
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="small text-gray-500">Total Batches Analyzed</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            {{ $feedData->count() }}
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="small text-gray-500">Best FCR Achieved</div>
                        <div class="h4 mb-0 font-weight-bold text-success">
                            {{ $bestFCR->count() > 0 ? number_format($bestFCR->first()['fcr'], 2) : 'N/A' }}
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500">Worst FCR</div>
                        <div class="h4 mb-0 font-weight-bold text-danger">
                            {{ $worstFCR->count() > 0 ? number_format($worstFCR->first()['fcr'], 2) : 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Batch-Level Feed Analysis -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Batch-Level Feed Analysis</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Farm</th>
                            <th>Type</th>
                            <th class="text-right">Feed Qty (Kg)</th>
                            <th class="text-right">Feed Cost</th>
                            <th class="text-right">Cost/Kg</th>
                            <th class="text-right">FCR</th>
                            <th class="text-center">Efficiency</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedData as $data)
                            @php
                                $avgFCR = $feedData->where('fcr', '>', 0)->avg('fcr');
                                $efficiency = $data['fcr'] > 0 && $avgFCR > 0 
                                    ? (($avgFCR - $data['fcr']) / $avgFCR) * 100 
                                    : 0;
                                $efficiencyClass = $efficiency > 10 ? 'success' : ($efficiency < -10 ? 'danger' : 'warning');
                            @endphp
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
                                <td class="text-right">{{ number_format($data['feed_quantity'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($data['feed_cost'], 2) }}</td>
                                <td class="text-right">KES {{ number_format($data['cost_per_kg'], 2) }}</td>
                                <td class="text-right">
                                    <strong>{{ $data['fcr'] > 0 ? number_format($data['fcr'], 2) : 'N/A' }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($data['fcr'] > 0)
                                        <span class="badge badge-{{ $efficiencyClass }}">
                                            {{ $efficiency > 0 ? '+' : '' }}{{ number_format($efficiency, 1) }}%
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Best FCR Performers -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-trophy mr-2"></i>Best FCR Performers (Top 5)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th class="text-right">FCR</th>
                                    <th class="text-right">Feed Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bestFCR as $index => $data)
                                    <tr>
                                        <td>
                                            <span class="badge badge-success">{{ $index + 1 }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                                {{ $data['batch']->batch_number }}
                                            </a>
                                        </td>
                                        <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                        <td class="text-right font-weight-bold text-success">
                                            {{ number_format($data['fcr'], 2) }}
                                        </td>
                                        <td class="text-right">
                                            KES {{ number_format($data['feed_cost'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Worst FCR Performers -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Needs Improvement (Bottom 5)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th class="text-right">FCR</th>
                                    <th class="text-right">Feed Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($worstFCR as $index => $data)
                                    <tr>
                                        <td>
                                            <span class="badge badge-danger">{{ $index + 1 }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('poultry.batches.show', $data['batch']->id) }}">
                                                {{ $data['batch']->batch_number }}
                                            </a>
                                        </td>
                                        <td>{{ $data['batch']->farm->name ?? 'N/A' }}</td>
                                        <td class="text-right font-weight-bold text-danger">
                                            {{ number_format($data['fcr'], 2) }}
                                        </td>
                                        <td class="text-right">
                                            KES {{ number_format($data['feed_cost'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No data available</td>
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
        <h5><i class="fas fa-info-circle mr-2"></i>Understanding FCR (Feed Conversion Ratio)</h5>
        <p class="mb-0">
            <strong>FCR</strong> measures how efficiently birds convert feed into body weight. 
            <strong>Lower FCR is better</strong> - it means less feed is needed to achieve the same weight gain.
            For broilers, a typical FCR ranges from 1.5 to 2.0. For layers, FCR is calculated differently based on egg production.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // Monthly Feed Trends Chart
    const ctx = document.getElementById('feedTrendsChart').getContext('2d');
    
    const monthlyData = @json($monthlyTrends->values());
    const labels = monthlyData.map(item => item.month);
    const feedQuantities = monthlyData.map(item => item.total_feed_kg);
    const feedCosts = monthlyData.map(item => item.total_cost);
    const avgFCRs = monthlyData.map(item => item.avg_fcr);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Feed Quantity (Kg)',
                    data: feedQuantities,
                    borderColor: '#f6c23e',
                    backgroundColor: 'rgba(246, 194, 62, 0.1)',
                    yAxisID: 'y',
                    tension: 0.4
                },
                {
                    label: 'Feed Cost (KES)',
                    data: feedCosts,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    yAxisID: 'y1',
                    tension: 0.4
                },
                {
                    label: 'Average FCR',
                    data: avgFCRs,
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    yAxisID: 'y2',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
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
                            if (context.datasetIndex === 1) {
                                label += 'KES ' + context.parsed.y.toLocaleString();
                            } else {
                                label += context.parsed.y.toLocaleString();
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Feed Quantity (Kg)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Feed Cost (KES)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                },
                y2: {
                    type: 'linear',
                    display: false,
                    position: 'right',
                }
            }
        }
    });
</script>
@endpush
