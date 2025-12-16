@extends('layouts.dashboard')

@section('title', 'Farm Profitability Summary')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('poultry.profitability.index') }}">Profitability</a></li>
            <li class="breadcrumb-item active">Farm Summary</li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">Farm Profitability Summary</h1>
            <p class="text-muted">Overview of profitability across all farms</p>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('poultry.profitability.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Overall Summary -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Batches</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $overallSummary['total_batches'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Cost</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($overallSummary['total_cost'], 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Revenue</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($overallSummary['total_revenue'], 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Profit</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">KES {{ number_format($overallSummary['total_profit'], 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Farm Breakdown Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Farm-by-Farm Breakdown</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Farm</th>
                            <th class="text-center">Batches</th>
                            <th class="text-right">Total Cost</th>
                            <th class="text-right">Total Revenue</th>
                            <th class="text-right">Total Profit</th>
                            <th class="text-right">Profit Margin</th>
                            <th class="text-right">Avg Cost/Bird</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($farmData as $data)
                            @php
                                $summary = $data['summary'];
                                $profitMargin = $summary['total_revenue'] > 0 
                                    ? ($summary['total_profit'] / $summary['total_revenue']) * 100 
                                    : 0;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $data['farm']->name }}</strong><br>
                                    <small class="text-muted">{{ $data['farm']->location }}</small>
                                </td>
                                <td class="text-center">{{ $data['batch_count'] }}</td>
                                <td class="text-right">KES {{ number_format($summary['total_cost'], 0) }}</td>
                                <td class="text-right">KES {{ number_format($summary['total_revenue'], 0) }}</td>
                                <td class="text-right {{ $summary['total_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    <strong>KES {{ number_format($summary['total_profit'], 0) }}</strong>
                                </td>
                                <td class="text-right">
                                    <span class="badge badge-{{ $profitMargin >= 15 ? 'success' : ($profitMargin >= 0 ? 'warning' : 'danger') }}">
                                        {{ number_format($profitMargin, 1) }}%
                                    </span>
                                </td>
                                <td class="text-right">KES {{ number_format($summary['average_cost_per_bird'], 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td>TOTAL</td>
                            <td class="text-center">{{ $overallSummary['total_batches'] }}</td>
                            <td class="text-right">KES {{ number_format($overallSummary['total_cost'], 0) }}</td>
                            <td class="text-right">KES {{ number_format($overallSummary['total_revenue'], 0) }}</td>
                            <td class="text-right {{ $overallSummary['total_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                KES {{ number_format($overallSummary['total_profit'], 0) }}
                            </td>
                            <td class="text-right">
                                {{ $overallSummary['total_revenue'] > 0 ? number_format(($overallSummary['total_profit'] / $overallSummary['total_revenue']) * 100, 1) : 0 }}%
                            </td>
                            <td class="text-right">KES {{ number_format($overallSummary['average_cost_per_bird'], 0) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Batch Type Breakdown -->
    @if(isset($overallSummary['by_type']) && count($overallSummary['by_type']) > 0)
    <div class="row">
        @foreach($overallSummary['by_type'] as $type => $typeData)
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ ucfirst($type) }} Performance</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <p class="mb-2"><strong>Batches:</strong> {{ $typeData['count'] }}</p>
                            <p class="mb-2"><strong>Total Cost:</strong> KES {{ number_format($typeData['total_cost'], 0) }}</p>
                        </div>
                        <div class="col-6">
                            <p class="mb-2"><strong>Revenue:</strong> KES {{ number_format($typeData['total_revenue'], 0) }}</p>
                            <p class="mb-2 {{ $typeData['total_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <strong>Profit:</strong> KES {{ number_format($typeData['total_profit'], 0) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
