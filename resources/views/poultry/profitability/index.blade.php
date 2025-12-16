@extends('layouts.dashboard')

@section('title', 'Batch Profitability Analysis')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Batch Profitability Analysis</h1>
            <p class="text-muted mb-0">Comprehensive financial performance tracking and ROI analysis</p>
        </div>
        <div>
            <a href="{{ route('poultry.profitability.farm-summary') }}" class="btn btn-outline-primary mr-2">
                <i class="fas fa-chart-pie mr-1"></i>Farm Summary
            </a>
            <a href="{{ route('poultry.profitability.top-performers') }}" class="btn btn-success">
                <i class="fas fa-trophy mr-1"></i>Top Performers
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Batches</span>
                    <span class="info-box-number">{{ $summary['total_batches'] ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-database"></i> All batches
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Profit</span>
                    <span class="info-box-number">KES {{ number_format($summary['total_profit'] ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Net profit
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">KES {{ number_format($summary['total_revenue'] ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Gross revenue
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Costs</span>
                    <span class="info-box-number">KES {{ number_format($summary['total_cost'] ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-money-bill-wave"></i> Operating costs
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Filters -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i>
                        Filters & Search
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('poultry.profitability.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><i class="fas fa-building mr-1"></i>Farm</label>
                                    <select name="farm_id" class="form-control select2">
                                        <option value="">All Farms</option>
                                        @foreach($farms as $farm)
                                            <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><i class="fas fa-tag mr-1"></i>Batch Type</label>
                                    <select name="batch_type" class="form-control">
                                        <option value="">All Types</option>
                                        <option value="broilers" {{ request('batch_type') == 'broilers' ? 'selected' : '' }}>Broilers</option>
                                        <option value="layers" {{ request('batch_type') == 'layers' ? 'selected' : '' }}>Layers</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><i class="fas fa-info-circle mr-1"></i>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar mr-1"></i>Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                            </div>

                            <div class="col-md-8">
                                <label>&nbsp;</label>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary btn-block mr-2">
                                        <i class="fas fa-filter mr-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('poultry.profitability.index') }}" class="btn btn-secondary btn-block">
                                        <i class="fas fa-redo mr-1"></i>Reset All
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Batch Profitability Table -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-table mr-1"></i>
                        Batch Profitability Records
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-sm btn-success" onclick="compareSelected()">
                            <i class="fas fa-exchange-alt"></i> Compare Selected
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($batchesWithProfitability) && count($batchesWithProfitability) > 0)
                        <div class="table-responsive">
                            <form id="compareForm" action="{{ route('poultry.profitability.compare') }}" method="POST">
                                @csrf
                                <table class="table table-hover table-bordered">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="30"><input type="checkbox" id="selectAll"></th>
                                            <th>Batch</th>
                                            <th>Farm</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th class="text-right">Total Cost</th>
                                            <th class="text-right">Revenue</th>
                                            <th class="text-right">Profit</th>
                                            <th class="text-right">ROI %</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($batchesWithProfitability as $data)
                                            @php
                                                $batch = $data['batch'];
                                                $prof = $data['profitability'];
                                            @endphp
                                            <tr>
                                                <td><input type="checkbox" name="batch_ids[]" value="{{ $batch->id }}" class="batch-checkbox"></td>
                                                <td>
                                                    <a href="{{ route('poultry.profitability.show', $batch) }}">
                                                        <strong>{{ $batch->batch_number }}</strong>
                                                    </a>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar mr-1"></i>{{ $batch->start_date->format('M d, Y') }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <i class="fas fa-building text-primary mr-1"></i>
                                                    {{ $batch->farm->name }}
                                                </td>
                                                <td>
                                                    <span class="badge badge-info">
                                                        {{ ucfirst($batch->batch_type) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $batch->status == 'active' ? 'primary' : 'success' }}">
                                                        {{ ucfirst($batch->status) }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <strong class="text-warning">KES {{ number_format($prof['total_cost'], 2) }}</strong>
                                                </td>
                                                <td class="text-right">
                                                    <strong class="text-info">KES {{ number_format($prof['total_revenue'], 2) }}</strong>
                                                </td>
                                                <td class="text-right">
                                                    <span class="font-weight-bold {{ $prof['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                        <i class="fas fa-{{ $prof['gross_profit'] >= 0 ? 'arrow-up' : 'arrow-down' }} mr-1"></i>
                                                        KES {{ number_format($prof['gross_profit'], 2) }}
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <span class="badge badge-{{ $prof['roi'] >= 20 ? 'success' : ($prof['roi'] >= 0 ? 'warning' : 'danger') }}">
                                                        {{ number_format($prof['roi'], 1) }}%
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('poultry.profitability.show', $batch) }}" class="btn btn-sm btn-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </form>
                        </div>

                        <!-- Pagination -->
                        @if(isset($batches))
                        <div class="mt-3">
                            {{ $batches->links() }}
                        </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            No batch profitability data available. Start by recording batch costs and revenues.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Profitability Analysis Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Profitability Analysis Guide
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="profitability-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Track All Costs</div>
                                <small class="text-muted">Record every expense for accurate profitability</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Monitor Revenue</div>
                                <small class="text-muted">Track all sales and income streams</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calculator text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Calculate ROI</div>
                                <small class="text-muted">Measure return on investment regularly</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-balance-scale text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Compare Batches</div>
                                <small class="text-muted">Analyze performance across batches</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- ROI Benchmarks -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        ROI Benchmarks
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-star mr-2"></i>Excellent (>30%)</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Outstanding performance</li>
                            <li>Excellent cost management</li>
                            <li>High profit margins</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-info alert-sm mb-2">
                        <h6><i class="fas fa-thumbs-up mr-2"></i>Good (20-30%)</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Above average returns</li>
                            <li>Sustainable operations</li>
                            <li>Competitive performance</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning alert-sm mb-2">
                        <h6><i class="fas fa-exclamation-triangle mr-2"></i>Fair (10-20%)</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Moderate profitability</li>
                            <li>Room for improvement</li>
                            <li>Cost optimization needed</li>
                        </ul>
                    </div>

                    <div class="alert alert-danger alert-sm">
                        <h6><i class="fas fa-times-circle mr-2"></i>Poor (<10%)</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Low profit margins</li>
                            <li>Urgent action required</li>
                            <li>Review operations</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Key Performance Metrics -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt mr-1"></i>
                        Key Metrics to Track
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li><strong>Total Revenue:</strong> All sales income</li>
                        <li><strong>Total Costs:</strong> Direct + overhead expenses</li>
                        <li><strong>Gross Profit:</strong> Revenue minus costs</li>
                        <li><strong>Profit Margin:</strong> Profit as % of revenue</li>
                        <li><strong>ROI:</strong> Return on investment %</li>
                        <li><strong>Cost per Bird:</strong> Total cost ÷ birds</li>
                        <li><strong>Revenue per Bird:</strong> Total revenue ÷ birds</li>
                        <li><strong>Feed Conversion:</strong> Feed efficiency ratio</li>
                    </ul>
                </div>
            </div>
            <!-- /.card -->

            <!-- Profitability Improvement Tips -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Profitability Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-arrow-up mr-2"></i>Increase Revenue</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Improve product quality</li>
                            <li>Optimize pricing strategy</li>
                            <li>Expand customer base</li>
                            <li>Reduce mortality rates</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning alert-sm">
                        <h6><i class="fas fa-arrow-down mr-2"></i>Reduce Costs</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Optimize feed efficiency</li>
                            <li>Reduce wastage</li>
                            <li>Negotiate bulk discounts</li>
                            <li>Improve biosecurity</li>
                            <li>Preventive health care</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Critical Success Factors
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3 small">
                        <li>Maintain accurate financial records</li>
                        <li>Review profitability monthly</li>
                        <li>Compare against industry benchmarks</li>
                        <li>Set realistic profit targets</li>
                        <li>Monitor cash flow closely</li>
                        <li>Analyze cost trends regularly</li>
                        <li>Implement continuous improvement</li>
                        <li>Learn from top performers</li>
                    </ul>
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

.profitability-guidelines {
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

.select2-container {
    width: 100% !important;
}

.badge {
    font-size: 0.875rem;
    padding: 0.35em 0.65em;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Select all checkboxes
    $('#selectAll').click(function() {
        $('.batch-checkbox').prop('checked', this.checked);
    });
});

// Compare selected batches
function compareSelected() {
    const selected = $('.batch-checkbox:checked').length;
    if (selected < 2) {
        alert('Please select at least 2 batches to compare');
        return;
    }
    if (selected > 5) {
        alert('Please select a maximum of 5 batches to compare');
        return;
    }
    $('#compareForm').submit();
}
</script>
@stop
