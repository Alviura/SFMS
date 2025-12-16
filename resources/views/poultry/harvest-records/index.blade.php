@extends('layouts.dashboard')

@section('title', 'Harvest Records Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Harvest Records Management</h1>
            <p class="text-muted mb-0">Track and manage batch harvesting operations and quality</p>
        </div>
        <div>
            <a href="{{ route('poultry.harvests.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record New Harvest
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Birds Harvested</span>
                    <span class="info-box-number">{{ number_format($harvests->sum('birds_harvested') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> Total
                        </span>
                        birds processed
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Processed Weight</span>
                    <span class="info-box-number">{{ number_format($harvests->sum('processed_weight_kg') ?? 0, 0) }} kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Total
                        </span>
                        processed output
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-percent"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Dressing %</span>
                    <span class="info-box-number">{{ $harvests->count() > 0 ? number_format($harvests->avg('dressing_percentage'), 1) : 0 }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $harvests->count() > 0 ? $harvests->avg('dressing_percentage') : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-chart-line"></i> Dressing
                        </span>
                        percentage avg
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Excellent Quality</span>
                    <span class="info-box-number">{{ $harvests->where('quality_rating', 'excellent')->count() ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ $harvests->count() > 0 ? round(($harvests->where('quality_rating', 'excellent')->count() / $harvests->count()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-star"></i> Quality
                        </span>
                        rating excellent
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Harvest Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Harvest Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 150px;" onchange="filterByQuality(this.value)">
                                <option value="">All Quality</option>
                                <option value="excellent" {{ request('quality') == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                <option value="good" {{ request('quality') == 'good' ? 'selected' : '' }}>Good</option>
                                <option value="fair" {{ request('quality') == 'fair' ? 'selected' : '' }}>Fair</option>
                                <option value="poor" {{ request('quality') == 'poor' ? 'selected' : '' }}>Poor</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Harvest Details</th>
                                    <th>Batch</th>
                                    <th>Birds</th>
                                    <th>Live Weight</th>
                                    <th>Processed</th>
                                    <th>Dressing %</th>
                                    <th>Grade A</th>
                                    <th>Quality</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($harvests as $harvest)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-truck-loading text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $harvest->harvest_date->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $harvest->harvest_date->format('l') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <a href="{{ route('poultry.batches.show', $harvest->batch) }}" class="font-weight-bold">
                                                {{ $harvest->batch->batch_number }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $harvest->batch->batch_type }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ number_format($harvest->birds_harvested) }}</div>
                                            @if($harvest->rejected_count > 0)
                                                <small class="text-danger">Rejected: {{ $harvest->rejected_count }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <div class="font-weight-bold">{{ number_format($harvest->total_live_weight_kg, 2) }} kg</div>
                                    </td>
                                    <td class="text-right">
                                        <div>
                                            <div class="font-weight-bold text-success">{{ number_format($harvest->processed_weight_kg, 2) }} kg</div>
                                            <small class="text-muted">Avg: {{ number_format($harvest->average_weight_kg, 2) }} kg</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $harvest->dressing_percentage >= 70 ? 'success' : ($harvest->dressing_percentage >= 65 ? 'warning' : 'danger') }}">
                                            {{ number_format($harvest->dressing_percentage, 1) }}%
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $harvest->grade_a_count }}</div>
                                            <small class="text-muted">{{ number_format($harvest->grade_a_percentage, 1) }}%</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($harvest->quality_rating == 'excellent')
                                            <span class="badge badge-success">
                                                <i class="fas fa-star"></i> Excellent
                                            </span>
                                        @elseif($harvest->quality_rating == 'good')
                                            <span class="badge badge-info">
                                                <i class="fas fa-thumbs-up"></i> Good
                                            </span>
                                        @elseif($harvest->quality_rating == 'fair')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-minus-circle"></i> Fair
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i> Poor
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.harvests.show', $harvest) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.harvests.edit', $harvest) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-truck-loading fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Harvest Records</h5>
                                            <p class="text-muted">Start by recording your first batch harvest operation.</p>
                                            <a href="{{ route('poultry.harvests.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Record First Harvest
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        {{ $harvests->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $harvests->firstItem() ?? 0 }} to {{ $harvests->lastItem() ?? 0 }} of {{ $harvests->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Grade Distribution -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Grade Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalGraded = $harvests->sum('birds_harvested') - $harvests->sum('rejected_count');
                    @endphp
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ number_format($harvests->sum('grade_a_count')) }}</h5>
                                <span class="description-text">GRADE A</span>
                                <small class="text-muted d-block">{{ $totalGraded > 0 ? number_format(($harvests->sum('grade_a_count') / $totalGraded) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ number_format($harvests->sum('grade_b_count')) }}</h5>
                                <span class="description-text">GRADE B</span>
                                <small class="text-muted d-block">{{ $totalGraded > 0 ? number_format(($harvests->sum('grade_b_count') / $totalGraded) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ number_format($harvests->sum('grade_c_count')) }}</h5>
                                <span class="description-text">GRADE C</span>
                                <small class="text-muted d-block">{{ $totalGraded > 0 ? number_format(($harvests->sum('grade_c_count') / $totalGraded) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-danger">{{ number_format($harvests->sum('rejected_count')) }}</h5>
                                <span class="description-text">REJECTED</span>
                                <small class="text-muted d-block">{{ $harvests->sum('birds_harvested') > 0 ? number_format(($harvests->sum('rejected_count') / $harvests->sum('birds_harvested')) * 100, 1) : 0 }}%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Analysis -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Cost Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $totalCost = $harvests->sum('total_cost');
                        $totalBirds = $harvests->sum('birds_harvested');
                        $totalWeight = $harvests->sum('processed_weight_kg');
                        $avgCostPerBird = $totalBirds > 0 ? $totalCost / $totalBirds : 0;
                        $avgCostPerKg = $totalWeight > 0 ? $totalCost / $totalWeight : 0;
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-danger">Total Harvest Cost</div>
                            <div class="text-muted small">KES {{ number_format($harvests->sum('harvest_cost'), 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: {{ $totalCost > 0 ? min(($harvests->sum('harvest_cost') / $totalCost) * 100, 100) : 0 }}%"></div>
                            </div>
                            <small class="text-muted">Harvesting operations</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-warning">Processing Cost</div>
                            <div class="text-muted small">KES {{ number_format($harvests->sum('processing_cost'), 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: {{ $totalCost > 0 ? min(($harvests->sum('processing_cost') / $totalCost) * 100, 100) : 0 }}%"></div>
                            </div>
                            <small class="text-muted">Processing operations</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-primary">Grand Total</div>
                            <div class="text-muted small">KES {{ number_format($totalCost, 2) }}</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">KES {{ number_format($avgCostPerBird, 2) }}/bird | KES {{ number_format($avgCostPerKg, 2) }}/kg</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-layer-group mr-1"></i>View Batches
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quality Statistics -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Quality Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $harvests->where('quality_rating', 'excellent')->count() }}</h5>
                                <span class="description-text text-success">EXCELLENT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $harvests->where('quality_rating', 'good')->count() }}</h5>
                                <span class="description-text text-info">GOOD</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $harvests->where('quality_rating', 'fair')->count() }}</h5>
                                <span class="description-text text-warning">FAIR</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $harvests->where('quality_rating', 'poor')->count() }}</h5>
                                <span class="description-text text-danger">POOR</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-clipboard-list mr-1"></i>Production
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.analytics.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-chart-bar mr-1"></i>Analytics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->

    <!-- Advanced Search Modal -->
    <div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-search mr-2"></i>Advanced Search
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('poultry.harvests.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Search Batch</label>
                                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Enter batch number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quality">Quality Rating</label>
                                    <select class="form-control" id="quality" name="quality">
                                        <option value="">All Quality Ratings</option>
                                        <option value="excellent" {{ request('quality') == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                        <option value="good" {{ request('quality') == 'good' ? 'selected' : '' }}>Good</option>
                                        <option value="fair" {{ request('quality') == 'fair' ? 'selected' : '' }}>Fair</option>
                                        <option value="poor" {{ request('quality') == 'poor' ? 'selected' : '' }}>Poor</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="from_date">From Date</label>
                                    <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="to_date">To Date</label>
                                    <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_dressing">Min Dressing %</label>
                                    <input type="number" step="0.1" class="form-control" id="min_dressing" name="min_dressing" value="{{ request('min_dressing') }}" placeholder="e.g., 65">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_birds">Min Birds</label>
                                    <input type="number" class="form-control" id="min_birds" name="min_birds" value="{{ request('min_birds') }}" placeholder="e.g., 100">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.harvests.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo mr-1"></i>Reset
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
.table td {
    vertical-align: middle;
}
.info-box-number {
    font-size: 1.8rem;
    font-weight: 700;
}
.progress {
    background-color: #f4f4f4;
}
.description-header {
    margin: 0;
    padding: 0;
    font-weight: bold;
    font-size: 1.5rem;
}
.description-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
}
</style>
@stop

@section('js')
<script>
// Filter function
function filterByQuality(quality) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (quality) {
        url.searchParams.set('quality', quality);
    } else {
        url.searchParams.delete('quality');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
