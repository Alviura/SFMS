@extends('layouts.dashboard')

@section('title', 'Top Performing Batches')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-trophy mr-2"></i>Top Performing Batches</h1>
            <p class="text-muted mb-0">Ranked by performance score (ROI, Survival Rate, FCR, Efficiency)</p>
        </div>
        <div>
            <a href="{{ route('poultry.profitability.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Profitability
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-trophy"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Top Performer</span>
                    <span class="info-box-number">{{ isset($rankedBatches[0]) ? number_format($rankedBatches[0]['score'], 1) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-star"></i> Best score
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-percentage"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg ROI</span>
                    <span class="info-box-number">{{ isset($rankedBatches) ? number_format(collect($rankedBatches)->avg('profitability.roi'), 1) : '0' }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> Return on investment
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-heartbeat"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Survival</span>
                    <span class="info-box-number">{{ isset($rankedBatches) ? number_format(collect($rankedBatches)->avg('metrics.survival_rate'), 1) : '0' }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-drumstick-bite"></i> Survival rate
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg FCR</span>
                    <span class="info-box-number">{{ isset($rankedBatches) ? number_format(collect($rankedBatches)->avg('metrics.fcr'), 2) : '0.00' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-balance-scale"></i> Feed conversion
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Top Performers -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top 10 Performing Batches
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($rankedBatches) && count($rankedBatches) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="50">Rank</th>
                                        <th>Batch</th>
                                        <th>Farm</th>
                                        <th>Type</th>
                                        <th class="text-right">Score</th>
                                        <th class="text-right">ROI %</th>
                                        <th class="text-right">Survival %</th>
                                        <th class="text-right">FCR</th>
                                        <th class="text-right">Profit</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rankedBatches as $index => $data)
                                        @php
                                            $batch = $data['batch'];
                                            $prof = $data['profitability'];
                                            $metrics = $data['metrics'];
                                            $score = $data['score'];
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                @if($index == 0)
                                                    <i class="fas fa-trophy text-warning fa-2x" title="1st Place"></i>
                                                @elseif($index == 1)
                                                    <i class="fas fa-medal text-secondary fa-2x" title="2nd Place"></i>
                                                @elseif($index == 2)
                                                    <i class="fas fa-medal text-warning fa-2x" style="opacity: 0.7;" title="3rd Place"></i>
                                                @else
                                                    <span class="badge badge-primary badge-lg">{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('poultry.profitability.show', $batch) }}">
                                                    <strong>{{ $batch->batch_number }}</strong>
                                                </a>
                                                <br><small class="text-muted">
                                                    <i class="fas fa-calendar mr-1"></i>{{ $batch->start_date->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                <i class="fas fa-building text-primary mr-1"></i>
                                                {{ $batch->farm->name }}
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ ucfirst($batch->batch_type) }}</span>
                                            </td>
                                            <td class="text-right">
                                                <span class="badge badge-success badge-lg">{{ number_format($score, 1) }}</span>
                                            </td>
                                            <td class="text-right">
                                                <span class="badge badge-{{ $prof['roi'] >= 20 ? 'success' : 'primary' }}">
                                                    {{ number_format($prof['roi'], 1) }}%
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <span class="badge badge-{{ $metrics['survival_rate'] >= 95 ? 'success' : 'primary' }}">
                                                    {{ number_format($metrics['survival_rate'], 1) }}%
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <strong>{{ number_format($metrics['fcr'], 2) }}</strong>
                                            </td>
                                            <td class="text-right text-success">
                                                <strong>KES {{ number_format($prof['gross_profit'], 0) }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('poultry.profitability.show', $batch) }}" 
                                                   class="btn btn-sm btn-primary" 
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            No performance data available yet.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bottom Performers -->
            @if(isset($bottomPerformers) && count($bottomPerformers) > 0)
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Bottom 10 Performing Batches
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th width="50">Rank</th>
                                    <th>Batch</th>
                                    <th>Farm</th>
                                    <th>Type</th>
                                    <th class="text-right">Score</th>
                                    <th class="text-right">ROI %</th>
                                    <th class="text-right">Survival %</th>
                                    <th class="text-right">FCR</th>
                                    <th class="text-right">Profit/Loss</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bottomPerformers as $index => $data)
                                    @php
                                        $batch = $data['batch'];
                                        $prof = $data['profitability'];
                                        $metrics = $data['metrics'];
                                        $score = $data['score'];
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            <span class="badge badge-danger">{{ $index + 1 }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('poultry.profitability.show', $batch) }}">
                                                <strong>{{ $batch->batch_number }}</strong>
                                            </a>
                                            <br><small class="text-muted">
                                                <i class="fas fa-calendar mr-1"></i>{{ $batch->start_date->format('M d, Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <i class="fas fa-building text-primary mr-1"></i>
                                            {{ $batch->farm->name }}
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst($batch->batch_type) }}</span>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-danger">{{ number_format($score, 1) }}</span>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-{{ $prof['roi'] < 0 ? 'danger' : 'warning' }}">
                                                {{ number_format($prof['roi'], 1) }}%
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-{{ $metrics['survival_rate'] < 85 ? 'danger' : 'warning' }}">
                                                {{ number_format($metrics['survival_rate'], 1) }}%
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <strong>{{ number_format($metrics['fcr'], 2) }}</strong>
                                        </td>
                                        <td class="text-right {{ $prof['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                            <strong>KES {{ number_format($prof['gross_profit'], 0) }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('poultry.profitability.show', $batch) }}" 
                                               class="btn btn-sm btn-primary" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Recommendations -->
                    <div class="mt-3 alert alert-danger">
                        <h6 class="font-weight-bold">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Improvement Recommendations
                        </h6>
                        <ul class="mb-0">
                            <li><strong>High Mortality:</strong> Review biosecurity, vaccination schedules, and environmental conditions</li>
                            <li><strong>Poor FCR:</strong> Evaluate feed quality, feeding schedule, and bird health management</li>
                            <li><strong>Low ROI:</strong> Analyze cost structure, pricing strategy, and operational efficiency</li>
                            <li><strong>Negative Profit:</strong> Consider batch size optimization, supplier negotiations, and market timing</li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Performance Score Calculation -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Performance Score
                    </h3>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">Score Calculation:</h6>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-percentage text-primary mr-2"></i>ROI:</span>
                        <strong>40% weight</strong>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: 40%"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-heartbeat text-success mr-2"></i>Survival Rate:</span>
                        <strong>30% weight</strong>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: 30%"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-seedling text-warning mr-2"></i>FCR:</span>
                        <strong>20% weight</strong>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: 20%"></div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-chart-line text-info mr-2"></i>Efficiency:</span>
                        <strong>10% weight</strong>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-info" style="width: 10%"></div>
                    </div>

                    <div class="alert alert-info alert-sm mt-3">
                        <small><i class="fas fa-info-circle mr-1"></i>Lower FCR is better. Scores are normalized to 0-100 scale.</small>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Success Factors -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Success Factors
                    </h3>
                </div>
                <div class="card-body">
                    <div class="success-factors">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">High Survival Rate</div>
                                <small class="text-muted">Consistently above 95%</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-seedling text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Efficient FCR</div>
                                <small class="text-muted">Below 1.8 for broilers</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-percentage text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Strong ROI</div>
                                <small class="text-muted">Exceeding 20% returns</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-dollar-sign text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Cost Management</div>
                                <small class="text-muted">Efficient resource utilization</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Common Characteristics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-check mr-1"></i>
                        Common Characteristics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-chart-line mr-2"></i>Performance Indicators</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Survival rate >95%</li>
                            <li>FCR <1.8 for broilers</li>
                            <li>ROI >20%</li>
                            <li>Efficient cost management</li>
                            <li>Optimal batch sizes</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3 small">
                        <li>Strict biosecurity protocols</li>
                        <li>Quality feed and proper nutrition</li>
                        <li>Timely vaccination programs</li>
                        <li>Regular health monitoring</li>
                        <li>Optimal environmental control</li>
                        <li>Proper ventilation systems</li>
                        <li>Clean water supply</li>
                        <li>Staff training and management</li>
                        <li>Record keeping and analysis</li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->

            <!-- Improvement Tips -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-arrow-up mr-1"></i>
                        Improvement Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-primary alert-sm mb-2">
                        <h6><i class="fas fa-target mr-2"></i>To Increase ROI</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Optimize feed costs</li>
                            <li>Improve pricing strategy</li>
                            <li>Reduce mortality</li>
                            <li>Increase efficiency</li>
                        </ul>
                    </div>

                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-heartbeat mr-2"></i>To Boost Survival</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Enhance biosecurity</li>
                            <li>Follow vaccination schedule</li>
                            <li>Monitor health daily</li>
                            <li>Control environment</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning alert-sm">
                        <h6><i class="fas fa-seedling mr-2"></i>To Improve FCR</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Use quality feed</li>
                            <li>Maintain proper feeding</li>
                            <li>Minimize stress</li>
                            <li>Ensure bird health</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.info-box-number {
    font-weight: bold;
    font-size: 1.5rem;
}

.success-factors {
    font-size: 0.9rem;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 0.5rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.table td {
    vertical-align: middle;
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.badge-lg {
    font-size: 1rem;
    padding: 0.5em 0.75em;
}

.fa-2x {
    font-size: 2em;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Add any interactive features here if needed
    console.log('Top Performers page loaded successfully');
});
</script>
@stop
