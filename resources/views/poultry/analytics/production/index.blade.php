@extends('layouts.dashboard')

@section('title', 'Poultry Production Analytics')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-industry mr-2"></i>Poultry Production Analytics</h1>
            <p class="text-muted mb-0">Comprehensive production performance metrics and operational insights</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportProductionReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <button class="btn btn-primary" onclick="generateProductionReport()">
                <i class="fas fa-chart-bar mr-1"></i>Generate Report
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Egg Production</span>
                    <span class="info-box-number">{{ number_format($totalEggs ?? 45820) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-percentage"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Lay Rate</span>
                    <span class="info-box-number">{{ number_format($layRate ?? 87.5, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 87.5%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 5%
                        </span>
                        improvement
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Conversion Ratio</span>
                    <span class="info-box-number">{{ number_format($fcr ?? 2.05, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-down"></i> 8%
                        </span>
                        optimization
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-heartbeat"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Mortality Rate</span>
                    <span class="info-box-number">{{ number_format($mortalityRate ?? 2.3, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 23%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-down"></i> 15%
                        </span>
                        reduction
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Production-Specific Metrics -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-primary elevation-2">
                <div class="inner">
                    <h3>{{ number_format($activeFlocks ?? 8) }}</h3>
                    <p>Active Flocks</p>
                </div>
                <div class="icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <a href="#" class="small-box-footer">
                    {{ number_format($totalBirds ?? 5240) }} total birds
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>{{ number_format($avgWeight ?? 2.4, 1) }} kg</h3>
                    <p>Average Bird Weight</p>
                </div>
                <div class="icon">
                    <i class="fas fa-weight"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 10% growth
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>{{ number_format($feedConsumption ?? 18500) }} kg</h3>
                    <p>Total Feed Consumed</p>
                </div>
                <div class="icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-calculator"></i> {{ number_format($avgFeedPerBird ?? 3.5, 1) }} kg/bird
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>{{ number_format($eggGradeA ?? 78) }}%</h3>
                    <p>Grade A Eggs</p>
                </div>
                <div class="icon">
                    <i class="fas fa-star"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-check"></i> Quality standard
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Production Performance Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Production Performance Trends
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex flex-wrap">
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 120px;" id="periodFilter">
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 140px;" id="metricFilter">
                                <option value="all">All Metrics</option>
                                <option value="eggs">Egg Production</option>
                                <option value="weight">Bird Weight</option>
                                <option value="feed">Feed Consumption</option>
                            </select>
                            <input type="date" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="productionChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 12%
                                </span>
                                <h5 class="description-header">45,820</h5>
                                <span class="description-text">EGG OUTPUT</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 5%
                                </span>
                                <h5 class="description-header">87.5%</h5>
                                <span class="description-text">LAY RATE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-down"></i> 8%
                                </span>
                                <h5 class="description-header">2.05</h5>
                                <span class="description-text">FCR</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-down"></i> 15%
                                </span>
                                <h5 class="description-header">2.3%</h5>
                                <span class="description-text">MORTALITY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Growth Performance Chart -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Bird Growth & Weight Performance
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="growthChart" style="height: 280px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center border-right">
                                <h5 class="text-success">2.4 kg</h5>
                                <small class="text-muted">Current Avg Weight</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center border-right">
                                <h5 class="text-info">2.5 kg</h5>
                                <small class="text-muted">Target Weight</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h5 class="text-primary">96%</h5>
                                <small class="text-muted">Target Achievement</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Egg Production Details -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-egg mr-1"></i>
                        Egg Production & Quality Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="eggQualityChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-legend">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Grade A (Large)</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-success">35,740 eggs</div>
                                        <small class="text-muted">78% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Grade B (Medium)</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-info">7,330 eggs</div>
                                        <small class="text-muted">16% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Grade C (Small)</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-warning">2,290 eggs</div>
                                        <small class="text-muted">5% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Rejected/Damaged</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-danger">460 eggs</div>
                                        <small class="text-muted">1% of total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Production Records -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Production Records
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped m-0">
                            <thead>
                                <tr>
                                    <th>House/Batch</th>
                                    <th>Record Type</th>
                                    <th>Quantity/Metric</th>
                                    <th>Performance</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-egg text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">House A - Batch #145</div>
                                                <small class="text-muted">Layer Chickens - 650 birds</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">Egg Collection</div>
                                            <small class="text-muted">Daily Record</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">582 eggs</td>
                                    <td>
                                        <span class="badge badge-success">89.5% Lay Rate</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Excellent</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">House B - Batch #142</div>
                                                <small class="text-muted">Broiler - 800 birds</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">Feed Consumption</div>
                                            <small class="text-muted">Weekly Record</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">2,850 kg</td>
                                    <td>
                                        <span class="badge badge-success">FCR: 1.95</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Optimal</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-weight text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">House C - Batch #140</div>
                                                <small class="text-muted">Broiler - 1,200 birds</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-info">Weight Sampling</div>
                                            <small class="text-muted">Weekly Check</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">2.48 kg avg</td>
                                    <td>
                                        <span class="badge badge-success">+3% vs target</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>Nov 12, 2024</div>
                                            <small class="text-muted">Yesterday</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">On Track</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Chart">
                                                <i class="fas fa-chart-line"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-heartbeat text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">House D - Batch #138</div>
                                                <small class="text-muted">Layer - 480 birds</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">Mortality Event</div>
                                            <small class="text-muted">Health Record</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">3 birds</td>
                                    <td>
                                        <span class="badge badge-warning">Investigate</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>Nov 11, 2024</div>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-warning">Review Required</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-danger" title="View Details">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Report">
                                                <i class="fas fa-file-medical"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Farm-Wide</div>
                                                <small class="text-muted">All houses - Vaccination</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">Health Program</div>
                                            <small class="text-muted">Preventive Care</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">5,240 birds</td>
                                    <td>
                                        <span class="badge badge-success">100% Coverage</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>Nov 10, 2024</div>
                                            <small class="text-muted">3 days ago</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Report">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list mr-1"></i>View All Production Records
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Production Health Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Production Health Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="production-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Feed Efficiency</div>
                                <div class="text-muted small">Feed conversion optimization</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 85%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-down"></i> FCR 2.05</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Mortality Control</div>
                                <div class="text-muted small">Health & survival rate</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: 23%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-down"></i> 2.3% mortality</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mortality Analysis -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Mortality Analysis
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="mortalityChart" style="height: 220px;"></canvas>
                    <div class="mt-3">
                        <h5 class="mb-3">Mortality Causes</h5>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Cause</th>
                                    <th>Count</th>
                                    <th>%</th>
                                    <th>Trend</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><i class="fas fa-virus text-danger mr-1"></i> Disease</td>
                                    <td>45</td>
                                    <td>38%</td>
                                    <td><span class="badge badge-success"><i class="fas fa-arrow-down"></i> -12%</span></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-temperature-high text-warning mr-1"></i> Heat Stress</td>
                                    <td>28</td>
                                    <td>24%</td>
                                    <td><span class="badge badge-warning"><i class="fas fa-minus"></i> Stable</span></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-utensils text-info mr-1"></i> Nutritional</td>
                                    <td>22</td>
                                    <td>19%</td>
                                    <td><span class="badge badge-success"><i class="fas fa-arrow-down"></i> -8%</span></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-exclamation-circle text-secondary mr-1"></i> Other</td>
                                    <td>23</td>
                                    <td>19%</td>
                                    <td><span class="badge badge-info"><i class="fas fa-minus"></i> Normal</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header text-danger">118</h5>
                                <span class="description-text">TOTAL LOSSES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">-15%</h5>
                                <span class="description-text">VS LAST MONTH</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FCR Benchmarks -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale mr-1"></i>
                        Feed Conversion Benchmarks
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="fcrChart" style="height: 200px;"></canvas>
                    <div class="mt-3">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="font-weight-bold">Excellent</span>
                                    <small class="text-muted d-block">&lt; 1.8 FCR</small>
                                </div>
                                <span class="badge badge-success badge-pill">Target</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="font-weight-bold">Good</span>
                                    <small class="text-muted d-block">1.8 - 2.2 FCR</small>
                                </div>
                                <span class="badge badge-info badge-pill">Current: 2.05</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <span class="font-weight-bold">Needs Improvement</span>
                                    <small class="text-muted d-block">&gt; 2.2 FCR</small>
                                </div>
                                <span class="badge badge-warning badge-pill">Action Required</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Production Alerts -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-1"></i>
                        Production Alerts & Insights
                    </h3>
                </div>
                <div class="card-body">
                    <div class="production-alerts">
                        <div class="alert alert-success mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-check-circle"></i> Laying Rate Above Target
                            </h5>
                            <p class="mb-0 small">Current lay rate of 87.5% exceeds the 85% target. Excellent performance!</p>
                        </div>
                        <div class="alert alert-warning mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-exclamation-triangle"></i> Feed Stock Low - House B
                            </h5>
                            <p class="mb-0 small">Feed inventory running low. Restock within 2 days to avoid disruption.</p>
                        </div>
                        <div class="alert alert-info mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-chart-line"></i> Growth Rate Improving
                            </h5>
                            <p class="mb-0 small">Average bird weight increased by 10% this month. Great progress!</p>
                        </div>
                        <div class="alert alert-danger mb-0">
                            <h5 class="alert-heading">
                                <i class="fas fa-heartbeat"></i> Mortality Spike - House D
                            </h5>
                            <p class="mb-0 small">Unusual mortality pattern detected. Veterinary assessment recommended.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- House Performance Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-home mr-1"></i>
                        House Performance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">8</h5>
                                <span class="description-text">ACTIVE HOUSES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">5,240</h5>
                                <span class="description-text">TOTAL BIRDS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">18.5T</h5>
                                <span class="description-text">FEED CONSUMED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">97.7%</h5>
                                <span class="description-text">SURVIVAL RATE</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary mr-1" onclick="viewHouseDetails()">
                        <i class="fas fa-list mr-1"></i>View All Houses
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="compareHouses()">
                        <i class="fas fa-chart-bar mr-1"></i>Compare
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Production Information -->
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Production Metrics & KPI Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary"><i class="fas fa-chart-bar mr-1"></i> Key Performance Indicators</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Lay Rate:</strong> Percentage of hens laying eggs daily (target: 85-90%)
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Feed Conversion Ratio (FCR):</strong> Feed required per kg of weight gain (target: &lt; 2.0)
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Mortality Rate:</strong> Percentage of bird deaths (target: &lt; 3%)
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Average Daily Gain (ADG):</strong> Weight gain per day for broilers
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Egg Quality:</strong> Grade A percentage (target: &gt; 75%)
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="fas fa-lightbulb mr-1"></i> Production Best Practices</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-seedling text-success mr-1"></i>
                                    <strong>Feed Management:</strong> Maintain consistent feeding schedules and quality
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-thermometer-half text-info mr-1"></i>
                                    <strong>Climate Control:</strong> Optimal temperature and ventilation for bird comfort
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-shield-virus text-warning mr-1"></i>
                                    <strong>Health Monitoring:</strong> Regular health checks and vaccination programs
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-water text-primary mr-1"></i>
                                    <strong>Water Quality:</strong> Clean, fresh water available 24/7
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-broom text-secondary mr-1"></i>
                                    <strong>Biosecurity:</strong> Strict hygiene and disease prevention protocols
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-chart-line text-danger mr-1"></i>
                                    <strong>Data Tracking:</strong> Daily production records for trend analysis
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.hover-shadow {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.chart-legend .border-bottom:last-child {
    border-bottom: none !important;
}
.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}
@media print {
    .btn, .card-tools, .sidebar, .main-header, .main-footer {
        display: none !important;
    }
    .card {
        page-break-inside: avoid;
    }
}
@media (max-width: 768px) {
    .description-block {
        margin-bottom: 15px;
    }
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    // Production Performance Chart
    var ctx1 = document.getElementById('productionChart').getContext('2d');
    var productionChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
            datasets: [{
                label: 'Egg Production',
                data: [5240, 5385, 5520, 5640, 5720, 5820, 5740, 5820],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y'
            }, {
                label: 'Lay Rate (%)',
                data: [82, 84, 85, 86, 87, 88, 87, 87.5],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y1'
            }, {
                label: 'Feed Consumption (kg)',
                data: [2200, 2250, 2300, 2320, 2350, 2380, 2360, 2370],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4,
                yAxisID: 'y'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Eggs / Feed (kg)'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Lay Rate (%)'
                    },
                    grid: {
                        drawOnChartArea: false
                    },
                    max: 100
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Growth Chart
    var ctx2 = document.getElementById('growthChart').getContext('2d');
    var growthChart = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
            datasets: [{
                label: 'Actual Weight (kg)',
                data: [0.15, 0.52, 1.18, 1.85, 2.35, 2.75, 3.05, 3.25],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }, {
                label: 'Target Weight (kg)',
                data: [0.15, 0.55, 1.25, 2.0, 2.5, 3.0, 3.3, 3.5],
                borderColor: '#17a2b8',
                borderDash: [5, 5],
                fill: false,
                tension: 0.4,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' kg';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Weight (kg)'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Egg Quality Chart
    var ctx3 = document.getElementById('eggQualityChart').getContext('2d');
    var eggQualityChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Grade A (Large)', 'Grade B (Medium)', 'Grade C (Small)', 'Rejected/Damaged'],
            datasets: [{
                data: [35740, 7330, 2290, 460],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545'],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        font: {
                            size: 11
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Mortality Chart
    var ctx4 = document.getElementById('mortalityChart').getContext('2d');
    var mortalityChart = new Chart(ctx4, {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
            datasets: [{
                label: 'Mortality Count',
                data: [18, 16, 14, 15, 12, 13, 15, 15],
                backgroundColor: 'rgba(220, 53, 69, 0.7)',
                borderColor: '#dc3545',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Deaths: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Deaths'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // FCR Chart
    var ctx5 = document.getElementById('fcrChart').getContext('2d');
    var fcrChart = new Chart(ctx5, {
        type: 'horizontalBar',
        data: {
            labels: ['House A', 'House B', 'House C', 'House D', 'House E', 'Farm Average'],
            datasets: [{
                label: 'FCR',
                data: [1.85, 1.95, 2.05, 2.18, 2.25, 2.05],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)',
                    'rgba(23, 162, 184, 0.7)'
                ],
                borderColor: ['#28a745', '#28a745', '#ffc107', '#ffc107', '#dc3545', '#17a2b8'],
                borderWidth: 2
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'FCR: ' + context.parsed.x;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 3,
                    title: {
                        display: true,
                        text: 'Feed Conversion Ratio'
                    }
                }
            }
        }
    });

    // Filter handlers
    $('#periodFilter, #metricFilter').on('change', function() {
        console.log('Filter changed:', this.id, this.value);
        // Implement filter logic here
    });
});

function exportProductionReport() {
    Swal.fire({
        title: 'Export Production Report',
        html: `
            <div class="form-group text-left">
                <label>Export Format:</label>
                <select class="form-control" id="exportFormat">
                    <option value="pdf">PDF Document</option>
                    <option value="excel">Excel Spreadsheet</option>
                    <option value="csv">CSV File</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Date Range:</label>
                <div class="row">
                    <div class="col-6">
                        <input type="date" class="form-control" id="startDate" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-6">
                        <input type="date" class="form-control" id="endDate" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
            </div>
            <div class="form-group text-left mt-3">
                <label>Include Metrics:</label>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includeEggs" checked>
                    <label class="custom-control-label" for="includeEggs">Egg Production</label>
                </div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includeFCR" checked>
                    <label class="custom-control-label" for="includeFCR">Feed Conversion</label>
                </div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includeMortality" checked>
                    <label class="custom-control-label" for="includeMortality">Mortality Data</label>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-download mr-1"></i> Export',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8',
        width: '500px'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Exporting...',
                text: 'Please wait while we generate your production report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Production report exported successfully', 'success');
            });
        }
    });
}

function generateProductionReport() {
    Swal.fire({
        title: 'Generate Production Report',
        html: `
            <div class="form-group text-left">
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="comprehensive">Comprehensive Production Report</option>
                    <option value="summary">Executive Summary</option>
                    <option value="detailed">Detailed Analysis</option>
                    <option value="comparative">House Comparison</option>
                    <option value="kpi">KPI Dashboard</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Period:</label>
                <select class="form-control" id="reportPeriod">
                    <option value="current_week">Current Week</option>
                    <option value="last_week">Last Week</option>
                    <option value="current_month">Current Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="quarter">Current Quarter</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Select Houses:</label>
                <select class="form-control" id="houseSelection" multiple size="4">
                    <option value="all" selected>All Houses</option>
                    <option value="house_a">House A</option>
                    <option value="house_b">House B</option>
                    <option value="house_c">House C</option>
                    <option value="house_d">House D</option>
                </select>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-chart-bar mr-1"></i> Generate',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#007bff',
        width: '500px'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait while we compile your production data',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Production report generated successfully', 'success');
            });
        }
    });
}

function viewHouseDetails() {
    Swal.fire({
        title: 'Select House',
        input: 'select',
        inputOptions: {
            'house_a': 'House A - Layer (650 birds)',
            'house_b': 'House B - Broiler (800 birds)',
            'house_c': 'House C - Broiler (1,200 birds)',
            'house_d': 'House D - Layer (480 birds)',
            'house_e': 'House E - Mixed (520 birds)'
        },
        inputPlaceholder: 'Select a house',
        showCancelButton: true,
        inputValidator: (value) => {
            if (!value) {
                return 'You need to select a house!'
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '/poultry/houses/' + result.value;
        }
    });
}

function compareHouses() {
    Swal.fire({
        title: 'Compare Houses',
        html: `
            <div class="form-group text-left">
                <label>Select Houses to Compare (Hold Ctrl/Cmd for multiple):</label>
                <select class="form-control" id="housesToCompare" multiple size="5">
                    <option value="house_a">House A - Layer (650 birds)</option>
                    <option value="house_b">House B - Broiler (800 birds)</option>
                    <option value="house_c">House C - Broiler (1,200 birds)</option>
                    <option value="house_d">House D - Layer (480 birds)</option>
                    <option value="house_e">House E - Mixed (520 birds)</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Compare By:</label>
                <select class="form-control" id="compareMetric">
                    <option value="all">All Metrics</option>
                    <option value="production">Production Performance</option>
                    <option value="fcr">Feed Conversion Ratio</option>
                    <option value="mortality">Mortality Rates</option>
                    <option value="growth">Growth Performance</option>
                </select>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-chart-bar mr-1"></i> Compare',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            var houses = $('#housesToCompare').val();
            if (houses && houses.length >= 2) {
                Swal.fire('Success!', 'Generating comparison report...', 'success');
            } else {
                Swal.fire('Error!', 'Please select at least 2 houses to compare', 'error');
            }
        }
    });
}
</script>
@stop
