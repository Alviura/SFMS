@extends('layouts.dashboard')

@section('title', 'Comparative Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-balance-scale-right mr-2"></i>Comparative Analysis</h1>
            <p class="text-muted mb-0">Compare batches, farms, and time periods side-by-side</p>
        </div>
    </div>
@stop

@section('content')
    <!-- Comparison Type Cards -->
    <div class="row">
        <div class="col-md-4">
            <div class="card card-widget widget-user-2 hover-card">
                <div class="widget-user-header bg-primary">
                    <div class="widget-user-image text-center mb-2">
                        <i class="fas fa-layer-group fa-4x text-white"></i>
                    </div>
                    <h3 class="widget-user-username text-center">Batch Comparison</h3>
                    <h5 class="widget-user-desc text-center">Compare two batches side-by-side</h5>
                </div>
                <div class="card-footer p-3">
                    <p class="text-muted mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Compare performance metrics between two batches to identify best practices and areas for improvement.
                    </p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success mr-2"></i>FCR & mortality rates</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Production metrics</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Financial performance</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Feed efficiency</li>
                    </ul>
                    <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#batchCompareModal">
                        <i class="fas fa-chart-bar mr-1"></i>Compare Batches
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget widget-user-2 hover-card">
                <div class="widget-user-header bg-success">
                    <div class="widget-user-image text-center mb-2">
                        <i class="fas fa-warehouse fa-4x text-white"></i>
                    </div>
                    <h3 class="widget-user-username text-center">Farm Comparison</h3>
                    <h5 class="widget-user-desc text-center">Compare performance across farms</h5>
                </div>
                <div class="card-footer p-3">
                    <p class="text-muted mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Benchmark farm performance to identify top performers and share best practices across operations.
                    </p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success mr-2"></i>Overall profitability</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Average batch performance</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Resource utilization</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Cost efficiency</li>
                    </ul>
                    <button type="button" class="btn btn-success btn-block" data-toggle="modal" data-target="#farmCompareModal">
                        <i class="fas fa-chart-pie mr-1"></i>Compare Farms
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-widget widget-user-2 hover-card">
                <div class="widget-user-header bg-info">
                    <div class="widget-user-image text-center mb-2">
                        <i class="fas fa-calendar-alt fa-4x text-white"></i>
                    </div>
                    <h3 class="widget-user-username text-center">Period Comparison</h3>
                    <h5 class="widget-user-desc text-center">Compare current vs previous periods</h5>
                </div>
                <div class="card-footer p-3">
                    <p class="text-muted mb-3">
                        <i class="fas fa-info-circle mr-2"></i>Track progress over time by comparing performance across different time periods.
                    </p>
                    <ul class="list-unstyled mb-3">
                        <li><i class="fas fa-check text-success mr-2"></i>Month over month trends</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Quarter over quarter growth</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Year over year progress</li>
                        <li><i class="fas fa-check text-success mr-2"></i>Performance trends</li>
                    </ul>
                    <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#periodCompareModal">
                        <i class="fas fa-chart-line mr-1"></i>Compare Periods
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lightbulb mr-1"></i>Benefits of Comparative Analysis
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-trophy text-warning mr-2"></i>Identify Best Practices</h5>
                    <p class="text-muted">
                        Discover what makes your top-performing batches and farms successful. Replicate winning strategies across your entire operation.
                    </p>

                    <h5><i class="fas fa-chart-line text-success mr-2"></i>Track Progress</h5>
                    <p class="text-muted">
                        Monitor improvements over time and measure the impact of operational changes. See how your current performance compares to past periods.
                    </p>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-exclamation-triangle text-danger mr-2"></i>Identify Problem Areas</h5>
                    <p class="text-muted">
                        Quickly spot underperforming batches or farms that need attention. Take corrective action before problems escalate.
                    </p>

                    <h5><i class="fas fa-dollar-sign text-primary mr-2"></i>Improve Profitability</h5>
                    <p class="text-muted">
                        Make data-driven decisions to optimize resource allocation, reduce costs, and maximize profits across all operations.
                    </p>
                </div>
            </div>
        </div>
    </div>
@stop

<!-- Batch Comparison Modal -->
<div class="modal fade" id="batchCompareModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="GET" action="{{ route('poultry.analytics.comparative.batch-compare') }}">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-layer-group mr-2"></i>Select Batches to Compare
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Batch</label>
                        <select name="batch1_id" class="form-control" required>
                            <option value="">Select first batch...</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}">
                                    {{ $batch->batch_code }} - {{ $batch->farm->name }} ({{ ucfirst($batch->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Second Batch</label>
                        <select name="batch2_id" class="form-control" required>
                            <option value="">Select second batch...</option>
                            @foreach($batches as $batch)
                                <option value="{{ $batch->id }}">
                                    {{ $batch->batch_code }} - {{ $batch->farm->name }} ({{ ucfirst($batch->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-chart-bar mr-1"></i>Compare Batches
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Farm Comparison Modal -->
<div class="modal fade" id="farmCompareModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="GET" action="{{ route('poultry.analytics.comparative.farm-compare') }}">
                <div class="modal-header bg-success">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-warehouse mr-2"></i>Select Farms to Compare
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Farm</label>
                        <select name="farm1_id" class="form-control" required>
                            <option value="">Select first farm...</option>
                            @foreach($farms as $farm)
                                <option value="{{ $farm->id }}">{{ $farm->name }} ({{ $farm->location }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Second Farm</label>
                        <select name="farm2_id" class="form-control" required>
                            <option value="">Select second farm...</option>
                            @foreach($farms as $farm)
                                <option value="{{ $farm->id }}">{{ $farm->name }} ({{ $farm->location }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Time Period</label>
                        <select name="period" class="form-control">
                            <option value="year">Current Year</option>
                            <option value="quarter">Current Quarter</option>
                            <option value="month">Current Month</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-chart-pie mr-1"></i>Compare Farms
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Period Comparison Modal -->
<div class="modal fade" id="periodCompareModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="GET" action="{{ route('poultry.analytics.comparative.period-compare') }}">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-calendar-alt mr-2"></i>Select Periods to Compare
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Period Type</label>
                        <select name="period_type" class="form-control" required>
                            <option value="month">Month over Month</option>
                            <option value="quarter">Quarter over Quarter</option>
                            <option value="year">Year over Year</option>
                        </select>
                        <small class="form-text text-muted">
                            Compares current period with the previous period of the same type
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Farm (Optional)</label>
                        <select name="farm_id" class="form-control">
                            <option value="">All Farms</option>
                            @foreach($farms as $farm)
                                <option value="{{ $farm->id }}">{{ $farm->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-chart-line mr-1"></i>Compare Periods
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('css')
<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}
.widget-user-image {
    padding-top: 20px;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Validate batch selection
    $('#batchCompareModal form').on('submit', function(e) {
        var batch1 = $('select[name="batch1_id"]').val();
        var batch2 = $('select[name="batch2_id"]').val();
        
        if (batch1 === batch2) {
            e.preventDefault();
            alert('Please select two different batches to compare.');
            return false;
        }
    });

    // Validate farm selection
    $('#farmCompareModal form').on('submit', function(e) {
        var farm1 = $('select[name="farm1_id"]').val();
        var farm2 = $('select[name="farm2_id"]').val();
        
        if (farm1 === farm2) {
            e.preventDefault();
            alert('Please select two different farms to compare.');
            return false;
        }
    });
});
</script>
@stop
