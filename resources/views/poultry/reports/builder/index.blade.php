@extends('layouts.dashboard')

@section('title', 'Report Builder')

@section('content_header')
    <h1><i class="fas fa-file-alt mr-2"></i>Custom Report Builder</h1>
    <p class="text-muted">Generate custom reports based on your criteria</p>
@stop

@section('content')
    <!-- Report Builder Form -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-cog mr-1"></i>Report Configuration</h3>
        </div>
        <form method="GET" action="{{ route('poultry.reports.builder.generate') }}">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Report Type</label>
                            <select name="report_type" class="form-control" required>
                                <option value="">Select report type...</option>
                                @foreach($reportTypes as $key => $label)
                                    <option value="{{ $key }}" {{ (isset($reportType) && $reportType == $key) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Farm (Optional)</label>
                            <select name="farm_id" class="form-control">
                                <option value="">All Farms</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}" {{ (isset($farmId) && $farmId == $farm->id) ? 'selected' : '' }}>
                                        {{ $farm->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date From</label>
                            <input type="date" name="date_from" class="form-control" value="{{ $dateFrom ?? date('Y-m-01') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date To</label>
                            <input type="date" name="date_to" class="form-control" value="{{ $dateTo ?? date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-play mr-1"></i>Generate Report
                </button>
                @if(isset($reportData))
                    <button type="button" class="btn btn-success" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i>Print Report
                    </button>
                @endif
            </div>
        </form>
    </div>

    @if(isset($reportData))
        <!-- Report Results -->
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title text-white">
                    <i class="fas fa-chart-bar mr-1"></i>
                    {{ $reportTypes[$reportType] ?? 'Report Results' }}
                </h3>
                <div class="card-tools">
                    <span class="badge badge-light">
                        {{ date('M d, Y', strtotime($dateFrom)) }} - {{ date('M d, Y', strtotime($dateTo)) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                @if($reportType == 'batch_summary')
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th>Batch Code</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th class="text-right">Birds</th>
                                    <th class="text-right">Mortality %</th>
                                    <th class="text-right">Eggs</th>
                                    <th class="text-right">Profit</th>
                                    <th class="text-right">Margin %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reportData as $row)
                                    <tr>
                                        <td><strong>{{ $row['batch_code'] }}</strong></td>
                                        <td>{{ $row['farm'] }}</td>
                                        <td>{{ ucfirst($row['type']) }}</td>
                                        <td><span class="badge badge-{{ $row['status'] == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($row['status']) }}</span></td>
                                        <td class="text-right">{{ number_format($row['current_birds']) }}</td>
                                        <td class="text-right">{{ number_format($row['mortality_rate'], 1) }}%</td>
                                        <td class="text-right">{{ number_format($row['total_eggs']) }}</td>
                                        <td class="text-right"><span class="{{ $row['profit'] >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($row['profit'], 2) }}</span></td>
                                        <td class="text-right">{{ number_format($row['profit_margin'], 1) }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center text-muted">No data available</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @elseif($reportType == 'financial_overview')
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Revenue</span>
                                    <span class="info-box-number">${{ number_format($reportData['total_revenue'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-danger">
                                <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Costs</span>
                                    <span class="info-box-number">${{ number_format($reportData['total_costs'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-primary">
                                <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Net Profit</span>
                                    <span class="info-box-number">${{ number_format($reportData['profit'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Profit Margin</span>
                                    <span class="info-box-number">{{ number_format($reportData['profit_margin'], 1) }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5>Cost Breakdown</h5>
                    <table class="table table-striped">
                        <thead><tr><th>Cost Type</th><th class="text-right">Amount</th></tr></thead>
                        <tbody>
                            @foreach($reportData['cost_breakdown'] as $type => $amount)
                                <tr>
                                    <td>{{ ucfirst(str_replace('_', ' ', $type)) }}</td>
                                    <td class="text-right">${{ number_format($amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                @elseif($reportType == 'production_summary')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ number_format($reportData['total_birds']) }}</h3>
                                    <p>Total Birds</p>
                                </div>
                                <div class="icon"><i class="fas fa-kiwi-bird"></i></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ number_format($reportData['total_eggs']) }}</h3>
                                    <p>Total Eggs Produced</p>
                                </div>
                                <div class="icon"><i class="fas fa-egg"></i></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ number_format($reportData['mortality_rate'], 1) }}%</h3>
                                    <p>Mortality Rate</p>
                                </div>
                                <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                            </div>
                        </div>
                    </div>
                    <table class="table table-striped">
                        <tr><th>Metric</th><th class="text-right">Value</th></tr>
                        <tr><td>Batch Count</td><td class="text-right">{{ $reportData['batch_count'] }}</td></tr>
                        <tr><td>Current Birds</td><td class="text-right">{{ number_format($reportData['current_birds']) }}</td></tr>
                        <tr><td>Total Mortality</td><td class="text-right">{{ number_format($reportData['total_mortality']) }}</td></tr>
                        <tr><td>Avg Eggs per Bird</td><td class="text-right">{{ number_format($reportData['avg_eggs_per_bird'], 1) }}</td></tr>
                        <tr><td>Total Feed (kg)</td><td class="text-right">{{ number_format($reportData['total_feed_kg']) }}</td></tr>
                        <tr><td>Avg Feed per Bird (kg)</td><td class="text-right">{{ number_format($reportData['avg_feed_per_bird'], 1) }}</td></tr>
                    </table>

                @elseif($reportType == 'cost_analysis')
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Cost Distribution</h5>
                            <table class="table table-striped">
                                <thead><tr><th>Cost Type</th><th class="text-right">Amount</th><th class="text-right">Percentage</th></tr></thead>
                                <tbody>
                                    @foreach($reportData['cost_by_type'] as $type => $amount)
                                        <tr>
                                            <td>{{ ucfirst(str_replace('_', ' ', $type)) }}</td>
                                            <td class="text-right">${{ number_format($amount, 2) }}</td>
                                            <td class="text-right">{{ number_format($reportData['cost_percentages'][$type], 1) }}%</td>
                                        </tr>
                                    @endforeach
                                    <tr class="font-weight-bold">
                                        <td>Total</td>
                                        <td class="text-right">${{ number_format($reportData['total_cost'], 2) }}</td>
                                        <td class="text-right">100%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Summary</h5>
                            <dl class="row">
                                <dt class="col-sm-8">Total Batches:</dt>
                                <dd class="col-sm-4 text-right">{{ $reportData['batch_count'] }}</dd>
                                <dt class="col-sm-8">Total Cost:</dt>
                                <dd class="col-sm-4 text-right">${{ number_format($reportData['total_cost'], 2) }}</dd>
                                <dt class="col-sm-8">Avg Cost per Batch:</dt>
                                <dd class="col-sm-4 text-right">${{ number_format($reportData['avg_cost_per_batch'], 2) }}</dd>
                            </dl>
                        </div>
                    </div>

                @elseif($reportType == 'profitability')
                    <table class="table table-striped table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Farm</th>
                                <th class="text-right">Batches</th>
                                <th class="text-right">Revenue</th>
                                <th class="text-right">Costs</th>
                                <th class="text-right">Profit</th>
                                <th class="text-right">Margin %</th>
                                <th class="text-right">Avg Profit/Batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportData as $farm => $data)
                                <tr>
                                    <td><strong>{{ $farm }}</strong></td>
                                    <td class="text-right">{{ $data['batches'] }}</td>
                                    <td class="text-right">${{ number_format($data['revenue'], 2) }}</td>
                                    <td class="text-right">${{ number_format($data['costs'], 2) }}</td>
                                    <td class="text-right"><span class="{{ $data['profit'] >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($data['profit'], 2) }}</span></td>
                                    <td class="text-right">{{ number_format($data['profit_margin'], 1) }}%</td>
                                    <td class="text-right">${{ number_format($data['avg_profit_per_batch'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endif
@stop

@section('css')
<style>
@media print {
    .card-header, .btn, .content-header, .main-sidebar, .main-header, .card-footer { display: none !important; }
}
</style>
@stop
