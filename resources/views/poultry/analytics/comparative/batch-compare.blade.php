@extends('layouts.dashboard')

@section('title', 'Batch Comparison')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-layer-group mr-2"></i>Batch Comparison</h1>
            <p class="text-muted mb-0">Side-by-side performance comparison</p>
        </div>
        <a href="{{ route('poultry.analytics.comparative.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back to Comparative Analysis
        </a>
    </div>
@stop

@section('content')
    <!-- Batch Info Cards -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-2"></i>Batch 1: {{ $batch1->batch_code }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-5">Farm:</dt>
                        <dd class="col-sm-7">{{ $batch1->farm->name }}</dd>
                        <dt class="col-sm-5">Type:</dt>
                        <dd class="col-sm-7">{{ ucfirst($batch1->batch_type) }}</dd>
                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7"><span class="badge badge-{{ $batch1->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($batch1->status) }}</span></dd>
                        <dt class="col-sm-5">Start Date:</dt>
                        <dd class="col-sm-7">{{ $batch1->start_date ? date('M d, Y', strtotime($batch1->start_date)) : 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-2"></i>Batch 2: {{ $batch2->batch_code }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-5">Farm:</dt>
                        <dd class="col-sm-7">{{ $batch2->farm->name }}</dd>
                        <dt class="col-sm-5">Type:</dt>
                        <dd class="col-sm-7">{{ ucfirst($batch2->batch_type) }}</dd>
                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7"><span class="badge badge-{{ $batch2->status == 'active' ? 'success' : 'secondary' }}">{{ ucfirst($batch2->status) }}</span></dd>
                        <dt class="col-sm-5">Start Date:</dt>
                        <dd class="col-sm-7">{{ $batch2->start_date ? date('M d, Y', strtotime($batch2->start_date)) : 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Comparison Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-table mr-1"></i>Performance Metrics Comparison</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="bg-light">
                        <tr>
                            <th width="40%">Metric</th>
                            <th width="25%" class="text-center bg-primary text-white">{{ $batch1->batch_code }}</th>
                            <th width="25%" class="text-center bg-success text-white">{{ $batch2->batch_code }}</th>
                            <th width="10%" class="text-center">Difference</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-light"><td colspan="4"><strong>Bird Population</strong></td></tr>
                        <tr>
                            <td>Initial Quantity</td>
                            <td class="text-center">{{ number_format($batch1Metrics['initial_quantity']) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['initial_quantity']) }}</td>
                            <td class="text-center">
                                @if(isset($differences['initial_quantity']))
                                    <span class="badge badge-{{ $differences['initial_quantity']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['initial_quantity']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['initial_quantity']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Current Quantity</td>
                            <td class="text-center">{{ number_format($batch1Metrics['current_quantity']) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['current_quantity']) }}</td>
                            <td class="text-center">
                                @if(isset($differences['current_quantity']))
                                    <span class="badge badge-{{ $differences['current_quantity']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['current_quantity']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['current_quantity']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Mortality Count</td>
                            <td class="text-center">{{ number_format($batch1Metrics['mortality_count']) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['mortality_count']) }}</td>
                            <td class="text-center">
                                @if(isset($differences['mortality_count']))
                                    <span class="badge badge-{{ $differences['mortality_count']['absolute'] < 0 ? 'success' : 'danger' }}">
                                        {{ $differences['mortality_count']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['mortality_count']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Mortality Rate</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch1Metrics['mortality_rate'], 2) }}%</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch2Metrics['mortality_rate'], 2) }}%</strong></td>
                            <td class="text-center">
                                @if(isset($differences['mortality_rate']))
                                    <span class="badge badge-{{ $differences['mortality_rate']['absolute'] < 0 ? 'success' : 'danger' }}">
                                        {{ $differences['mortality_rate']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['mortality_rate']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <tr class="bg-light"><td colspan="4"><strong>Production Metrics</strong></td></tr>
                        <tr>
                            <td>Total Eggs</td>
                            <td class="text-center">{{ number_format($batch1Metrics['total_eggs']) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['total_eggs']) }}</td>
                            <td class="text-center">
                                @if(isset($differences['total_eggs']))
                                    <span class="badge badge-{{ $differences['total_eggs']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['total_eggs']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['total_eggs']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Eggs per Bird</td>
                            <td class="text-center">{{ number_format($batch1Metrics['eggs_per_bird'], 1) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['eggs_per_bird'], 1) }}</td>
                            <td class="text-center">
                                @if(isset($differences['eggs_per_bird']))
                                    <span class="badge badge-{{ $differences['eggs_per_bird']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['eggs_per_bird']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['eggs_per_bird']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <tr class="bg-light"><td colspan="4"><strong>Feed Efficiency</strong></td></tr>
                        <tr>
                            <td>Total Feed (kg)</td>
                            <td class="text-center">{{ number_format($batch1Metrics['total_feed_kg'], 0) }}</td>
                            <td class="text-center">{{ number_format($batch2Metrics['total_feed_kg'], 0) }}</td>
                            <td class="text-center">
                                @if(isset($differences['total_feed_kg']))
                                    <span class="badge badge-info">
                                        {{ $differences['total_feed_kg']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['total_feed_kg']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Feed Conversion Ratio (FCR)</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch1Metrics['fcr'], 2) }}</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch2Metrics['fcr'], 2) }}</strong></td>
                            <td class="text-center">
                                @if(isset($differences['fcr']))
                                    <span class="badge badge-{{ $differences['fcr']['absolute'] < 0 ? 'success' : 'danger' }}">
                                        {{ $differences['fcr']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['fcr']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <tr class="bg-light"><td colspan="4"><strong>Financial Performance</strong></td></tr>
                        <tr>
                            <td>Total Costs</td>
                            <td class="text-center">${{ number_format($batch1Metrics['total_costs'], 2) }}</td>
                            <td class="text-center">${{ number_format($batch2Metrics['total_costs'], 2) }}</td>
                            <td class="text-center">
                                @if(isset($differences['total_costs']))
                                    <span class="badge badge-{{ $differences['total_costs']['absolute'] < 0 ? 'success' : 'danger' }}">
                                        {{ $differences['total_costs']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['total_costs']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Revenue</td>
                            <td class="text-center">${{ number_format($batch1Metrics['revenue'], 2) }}</td>
                            <td class="text-center">${{ number_format($batch2Metrics['revenue'], 2) }}</td>
                            <td class="text-center">
                                @if(isset($differences['revenue']))
                                    <span class="badge badge-{{ $differences['revenue']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['revenue']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['revenue']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Profit</strong></td>
                            <td class="text-center"><strong class="{{ $batch1Metrics['profit'] >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($batch1Metrics['profit'], 2) }}</strong></td>
                            <td class="text-center"><strong class="{{ $batch2Metrics['profit'] >= 0 ? 'text-success' : 'text-danger' }}">${{ number_format($batch2Metrics['profit'], 2) }}</strong></td>
                            <td class="text-center">
                                @if(isset($differences['profit']))
                                    <span class="badge badge-{{ $differences['profit']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['profit']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['profit']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Profit Margin</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch1Metrics['profit_margin'], 1) }}%</strong></td>
                            <td class="text-center"><strong>{{ number_format($batch2Metrics['profit_margin'], 1) }}%</strong></td>
                            <td class="text-center">
                                @if(isset($differences['profit_margin']))
                                    <span class="badge badge-{{ $differences['profit_margin']['absolute'] > 0 ? 'success' : 'danger' }}">
                                        {{ $differences['profit_margin']['absolute'] > 0 ? '+' : '' }}{{ number_format($differences['profit_margin']['percent'], 1) }}%
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Winner  Analysis -->
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-trophy mr-1"></i>Comparison Analysis</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-star text-warning mr-2"></i>Better Performing Batch</h5>
                    @php
                        $batch1Score = 0;
                        $batch2Score = 0;
                        
                        // Score based on key metrics (lower is better for mortality and FCR, higher for profit)
                        if($batch1Metrics['mortality_rate'] < $batch2Metrics['mortality_rate']) $batch1Score++; else $batch2Score++;
                        if($batch1Metrics['fcr'] < $batch2Metrics['fcr'] && $batch1Metrics['fcr'] > 0) $batch1Score++; else if($batch2Metrics['fcr'] > 0) $batch2Score++;
                        if($batch1Metrics['profit'] > $batch2Metrics['profit']) $batch1Score++; else $batch2Score++;
                        if($batch1Metrics['profit_margin'] > $batch2Metrics['profit_margin']) $batch1Score++; else $batch2Score++;
                        
                        $winner = $batch1Score > $batch2Score ? $batch1 : $batch2;
                        $winnerMetrics = $batch1Score > $batch2Score ? $batch1Metrics : $batch2Metrics;
                    @endphp
                    <div class="alert alert-success">
                        <h6><i class="fas fa-trophy mr-2"></i>{{ $winner->batch_code }}</h6>
                        <p class="mb-0">This batch shows better overall performance across key metrics including mortality rate, feed efficiency, and profitability.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-lightbulb text-info mr-2"></i>Key Insights</h5>
                    <ul>
                        @if($batch1Metrics['mortality_rate'] < $batch2Metrics['mortality_rate'])
                            <li class="text-success">{{ $batch1->batch_code }} has {{ number_format(abs($differences['mortality_rate']['percent'] ?? 0), 1) }}% lower mortality rate</li>
                        @else
                            <li class="text-success">{{ $batch2->batch_code }} has {{ number_format(abs($differences['mortality_rate']['percent'] ?? 0), 1) }}% lower mortality rate</li>
                        @endif
                        
                        @if($batch1Metrics['profit'] > $batch2Metrics['profit'])
                            <li class="text-success">{{ $batch1->batch_code }} generated {{ number_format(abs($differences['profit']['absolute'] ?? 0), 2) }} more profit</li>
                        @else
                            <li class="text-success">{{ $batch2->batch_code }} generated ${{ number_format(abs($differences['profit']['absolute'] ?? 0), 2) }} more profit</li>
                        @endif
                        
                        <li class="text-info">Consider analyzing the better performer's practices for replication</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
tbody tr:hover {
    background-color: #f8f9fa;
}
</style>
@stop
