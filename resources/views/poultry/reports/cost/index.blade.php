@extends('layouts.admin')

@section('title', 'Cost Reports')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Cost Analysis Reports</h1>
    </div>
    
    <div class="row">
        <!-- Cost Breakdown Report -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="fas fa-chart-pie fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Cost Breakdown</h5>
                    <p class="text-muted">Detailed cost analysis by category across all batches</p>
                    <a href="{{ route('poultry.reports.cost.breakdown') }}" class="btn btn-primary">
                        <i class="fas fa-chart-bar mr-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Feed Cost Analysis -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="fas fa-wheat-awn fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Feed Cost Analysis</h5>
                    <p class="text-muted">FCR trends, feed efficiency, and consumption patterns</p>
                    <a href="{{ route('poultry.reports.cost.feed-analysis') }}" class="btn btn-warning">
                        <i class="fas fa-chart-line mr-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Labor & Overhead -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Labor & Overhead</h5>
                    <p class="text-muted">Indirect cost analysis and distribution</p>
                    <a href="{{ route('poultry.reports.cost.labor-overhead') }}" class="btn btn-success">
                        <i class="fas fa-industry mr-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Cost Variance -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="fas fa-balance-scale fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Cost Variance Analysis</h5>
                    <p class="text-muted">Comparison with averages and benchmarks</p>
                    <a href="{{ route('poultry.reports.cost.variance') }}" class="btn btn-info">
                        <i class="fas fa-exchange-alt mr-1"></i> View Report
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>About Cost Reports</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Cost Breakdown Report</h6>
                            <p>Provides comprehensive analysis of all cost categories including chicks, feed, medication, labor, utilities, and overhead costs. View total spending and per-batch breakdowns.</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Feed Cost Analysis</h6>
                            <p>Analyzes feed consumption, costs, and efficiency metrics (FCR). Track monthly trends and identify best/worst performing batches.</p>
                        </div>
                        <div class="col-md-6 mt-3">
                            <h6 class="font-weight-bold">Labor & Overhead Report</h6>
                            <p>Examines indirect costs including labor, utilities, and overhead. Compare costs across farms and calculate percentage of total costs.</p>
                        </div>
                        <div class="col-md-6 mt-3">
                            <h6 class="font-weight-bold">Variance Analysis</h6>
                            <p>Compares actual batch costs against averages to identify outliers. Helps in cost control and identifying areas for improvement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
