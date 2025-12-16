@extends('layouts.dashboard')

@section('title', 'Comprehensive Farm Reports')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-chart-line mr-2"></i>Comprehensive Farm Reports</h1>
            <p class="text-muted mb-0">Complete analytics and reporting for all farm operations including crops, livestock, dairy, and poultry</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <button class="btn btn-primary" onclick="generateReport()">
                <i class="fas fa-chart-bar mr-1"></i>Generate Report
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Primary Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">KSh {{ number_format($totalRevenue ?? 1285000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 18%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Net Profit</span>
                    <span class="info-box-number">KSh {{ number_format($netProfit ?? 565000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 44%
                        </span>
                        profit margin
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Expenses</span>
                    <span class="info-box-number">KSh {{ number_format($totalExpenses ?? 720000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 56%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-down"></i> 12%
                        </span>
                        cost reduction
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-pie"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Farm Efficiency</span>
                    <span class="info-box-number">92.5%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 92.5%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-arrow-up"></i> 8%
                        </span>
                        improvement
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Farm Operations Breakdown -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($dairyRevenue ?? 485000) }}</h3>
                    <p>Dairy Operations Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tint"></i>
                </div>
                <a href="#dairy-section" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 22% increase
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($poultryRevenue ?? 425000) }}</h3>
                    <p>Poultry Operations Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-egg"></i>
                </div>
                <a href="#poultry-section" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 15% increase
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($cropRevenue ?? 285000) }}</h3>
                    <p>Crop Production Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <a href="#crop-section" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 10% increase
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-danger elevation-2">
                <div class="inner">
                    <h3>{{ number_format($totalLivestock ?? 387) }}</h3>
                    <p>Total Livestock Count</p>
                </div>
                <div class="icon">
                    <i class="fas fa-horse"></i>
                </div>
                <a href="#livestock-section" class="small-box-footer">
                    <i class="fas fa-check"></i> All healthy
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Farm Performance Trends -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Farm Performance Trends
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex flex-wrap">
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 120px;" id="periodFilter">
                                <option value="monthly">Monthly</option>
                                <option value="quarterly" selected>Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 140px;" id="categoryFilter">
                                <option value="all">All Operations</option>
                                <option value="dairy">Dairy</option>
                                <option value="poultry">Poultry</option>
                                <option value="crops">Crops</option>
                            </select>
                            <input type="date" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="farmPerformanceChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 18%
                                </span>
                                <h5 class="description-header">KSh 1.29M</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-caret-down"></i> 12%
                                </span>
                                <h5 class="description-header">KSh 720K</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 28%
                                </span>
                                <h5 class="description-header">KSh 565K</h5>
                                <span class="description-text">PROFIT</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-caret-up"></i> 12%
                                </span>
                                <h5 class="description-header">43.9%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue by Operation Breakdown -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Revenue by Farm Operation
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
                            <canvas id="revenueBreakdownChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-legend">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Dairy Operations</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-success">KSh 485,000</div>
                                        <small class="text-muted">37.7% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Poultry Operations</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-info">KSh 425,000</div>
                                        <small class="text-muted">33.1% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Crop Production</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-warning">KSh 285,000</div>
                                        <small class="text-muted">22.2% of total</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Other Operations</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-secondary">KSh 90,000</div>
                                        <small class="text-muted">7.0% of total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daily Operations & Activities -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Farm Operations & Activities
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
                                    <th>Operation Details</th>
                                    <th>Category</th>
                                    <th>Value/Quantity</th>
                                    <th>Type</th>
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
                                                <i class="fas fa-tint text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Milk Production - Morning Collection</div>
                                                <small class="text-muted">2,450 liters from 85 cows</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">Dairy</div>
                                            <small class="text-muted">Milk Production</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">+KSh 147,000</td>
                                    <td><span class="badge badge-success">Production</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today, 6:00 AM</small>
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
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-egg text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Egg Collection - Daily Harvest</div>
                                                <small class="text-muted">4,250 eggs @ KSh 18 each</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-info">Poultry</div>
                                            <small class="text-muted">Egg Production</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">+KSh 76,500</td>
                                    <td><span class="badge badge-info">Production</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today, 7:30 AM</small>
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
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Feed Purchase - Monthly Supply</div>
                                                <small class="text-muted">5 tons mixed feed for all livestock</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">General</div>
                                            <small class="text-muted">Feed & Supplies</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 125,000</td>
                                    <td><span class="badge badge-warning">Expense</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 12, 2024</div>
                                            <small class="text-muted">Yesterday</small>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-success">Completed</span></td>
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
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-tractor text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Field Cultivation - West Field</div>
                                                <small class="text-muted">12 hectares prepared for planting</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">Crops</div>
                                            <small class="text-muted">Land Preparation</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 45,000</td>
                                    <td><span class="badge badge-primary">Operations</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 11, 2024</div>
                                            <small class="text-muted">2 days ago</small>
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
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-md text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Veterinary Services - Monthly Check</div>
                                                <small class="text-muted">Health inspection & vaccinations for all livestock</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">Healthcare</div>
                                            <small class="text-muted">Veterinary Services</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">-KSh 38,500</td>
                                    <td><span class="badge badge-danger">Healthcare</span></td>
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
                                            <button class="btn btn-sm btn-primary" title="Print Receipt">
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
                        <i class="fas fa-list mr-1"></i>View All Operations
                    </a>
                </div>
            </div>

            <!-- Production Performance by Category -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Production Performance by Category
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover m-0">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Current Production</th>
                                    <th>Target</th>
                                    <th>Achievement</th>
                                    <th>Trend</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-tint text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Milk Production</div>
                                                <small class="text-muted">Daily average</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">2,450L</td>
                                    <td>2,800L</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" style="width: 87.5%;">87.5%</div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-arrow-up text-success"></i> +12%</td>
                                    <td><span class="badge badge-success">Excellent</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-egg text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Egg Production</div>
                                                <small class="text-muted">Daily collection</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-info">4,250 eggs</td>
                                    <td>4,500 eggs</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-info" style="width: 94.4%;">94.4%</div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-arrow-up text-success"></i> +15%</td>
                                    <td><span class="badge badge-success">Very Good</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Crop Yield</div>
                                                <small class="text-muted">Per hectare</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-warning">8.5 tons</td>
                                    <td>10 tons</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-warning" style="width: 85%;">85%</div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-arrow-up text-success"></i> +8%</td>
                                    <td><span class="badge badge-warning">Good</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-drumstick-bite text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Broiler Production</div>
                                                <small class="text-muted">Growth rate</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">1,850 birds</td>
                                    <td>2,000 birds</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-danger" style="width: 92.5%;">92.5%</div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-arrow-up text-success"></i> +18%</td>
                                    <td><span class="badge badge-success">Excellent</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-sm btn-outline-info mr-1">
                        <i class="fas fa-chart-line mr-1"></i>View Trends
                    </button>
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-file-export mr-1"></i>Export Data
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Farm Health Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Farm Health Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="farm-health-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Revenue Growth</div>
                                <div class="text-muted small">Month over month comparison</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 88%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +18% increase</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Operational Efficiency</div>
                                <div class="text-muted small">Resource utilization & management</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 92.5%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-check"></i> 92.5% efficiency</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Profit Margin</div>
                                <div class="text-muted small">Return on investment ratio</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: 43.9%"></div>
                                </div>
                                <small class="text-info"><i class="fas fa-percentage"></i> 43.9% margin</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expense Breakdown -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Expense Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="expenseChart" style="height: 220px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-seedling"></i>
                                </span>
                                <h5 class="description-header">42%</h5>
                                <span class="description-text">FEED & SUPPLIES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-users"></i>
                                </span>
                                <h5 class="description-header">31%</h5>
                                <span class="description-text">LABOR</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Farm Assets & Resources -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-warehouse mr-1"></i>
                        Farm Assets & Resources
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-map-marked-alt text-primary mr-2"></i>
                                <span class="font-weight-bold">Total Farm Area</span>
                                <p class="mb-0 small text-muted">125 hectares fully utilized</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-horse text-success mr-2"></i>
                                <span class="font-weight-bold">Livestock Inventory</span>
                                <p class="mb-0 small text-muted">387 animals across all categories</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-tractor text-info mr-2"></i>
                                <span class="font-weight-bold">Farm Equipment</span>
                                <p class="mb-0 small text-muted">18 tractors & machinery units</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-warehouse text-warning mr-2"></i>
                                <span class="font-weight-bold">Storage Facilities</span>
                                <p class="mb-0 small text-muted">8 warehouses & cold storage units</p>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Farm Alerts & Notifications -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Farm Alerts & Notifications
                    </h3>
                </div>
                <div class="card-body">
                    <div class="farm-alerts">
                        <div class="alert alert-success mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-check-circle"></i> Production Targets Met
                            </h5>
                            <p class="mb-0 small">All operations exceeded monthly targets. Excellent performance!</p>
                        </div>
                        <div class="alert alert-warning mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-clock"></i> Feed Stock Alert
                            </h5>
                            <p class="mb-0 small">Feed inventory for poultry running low. Reorder within 7 days.</p>
                        </div>
                        <div class="alert alert-info mb-0">
                            <h5 class="alert-heading">
                                <i class="fas fa-calendar-check"></i> Scheduled Maintenance
                            </h5>
                            <p class="mb-0 small">3 tractors due for scheduled maintenance next week.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Performance Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Monthly Performance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">1.29M</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">720K</h5>
                                <span class="description-text">EXPENSES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">565K</h5>
                                <span class="description-text">NET PROFIT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">43.9%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary mr-1" onclick="alert('Budget planning feature')">
                        <i class="fas fa-calculator mr-1"></i>Budget Plan
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="alert('Forecast feature')">
                        <i class="fas fa-chart-line mr-1"></i>Forecast
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Additional Information & Guidelines -->
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Farm Report Information & Guidelines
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
                            <h5 class="text-primary"><i class="fas fa-file-alt mr-1"></i> Available Farm Reports</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Production Reports:</strong> Track daily, weekly, and monthly production across all farm operations
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Financial Performance:</strong> Complete revenue, expense, and profitability analysis
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Livestock Management:</strong> Health records, breeding schedules, and inventory tracking
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Crop Analytics:</strong> Yield analysis, soil health, and planting schedules
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Resource Utilization:</strong> Equipment usage, labor efficiency, and supply management
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="fas fa-star mr-1"></i> Report Features & Capabilities</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-calendar text-info mr-1"></i>
                                    <strong>Flexible Date Ranges:</strong> Custom period selection for detailed analysis
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-sync text-info mr-1"></i>
                                    <strong>Real-time Updates:</strong> Automatically synced with live farm data
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-print text-info mr-1"></i>
                                    <strong>Print-ready Formats:</strong> Professional layouts optimized for documentation
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-file-export text-info mr-1"></i>
                                    <strong>Multiple Export Options:</strong> PDF, Excel, and CSV formats available
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-chart-bar text-info mr-1"></i>
                                    <strong>Interactive Visualizations:</strong> Dynamic charts and graphs for insights
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-filter text-info mr-1"></i>
                                    <strong>Advanced Filtering:</strong> Filter by operation, category, period, and more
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
.list-group-item {
    transition: all 0.2s ease;
}
.list-group-item:hover {
    background-color: #f8f9fa;
    padding-left: 1.5rem;
}
.chart-legend .border-bottom:last-child {
    border-bottom: none !important;
}
@media print {
    .btn, .card-tools, .sidebar, .main-header, .main-footer {
        display: none !important;
    }
    .card {
        page-break-inside: avoid;
    }
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(function() {
    // Farm Performance Chart
    var ctx = document.getElementById('farmPerformanceChart').getContext('2d');
    var farmChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
            datasets: [{
                label: 'Total Revenue',
                data: [1085, 1125, 1165, 1195, 1285, 1325, 1298, 1315, 1285, 1350, 1285],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Dairy Revenue',
                data: [395, 412, 428, 445, 485, 502, 488, 498, 485, 512, 485],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Poultry Revenue',
                data: [365, 385, 405, 415, 425, 442, 428, 445, 425, 450, 425],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Crop Revenue',
                data: [255, 268, 272, 275, 285, 291, 282, 292, 285, 298, 285],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Total Expenses',
                data: [815, 792, 785, 765, 720, 745, 712, 728, 720, 735, 720],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true,
                tension: 0.4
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
                            return context.dataset.label + ': KSh ' + context.parsed.y.toLocaleString() + 'K';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + value + 'K';
                        }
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
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });

    // Revenue Breakdown Chart
    var ctx2 = document.getElementById('revenueBreakdownChart').getContext('2d');
    var revenueChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Dairy Operations', 'Poultry Operations', 'Crop Production', 'Other Operations'],
            datasets: [{
                data: [485, 425, 285, 90],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#6c757d'],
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
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = ((value / total) * 100).toFixed(1);
                            return label + ': KSh ' + value.toLocaleString() + 'K (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Expense Distribution Chart
    var ctx3 = document.getElementById('expenseChart').getContext('2d');
    var expenseChart = new Chart(ctx3, {
        type: 'doughnut',
        data: {
            labels: ['Feed & Supplies', 'Labor Costs', 'Veterinary & Health', 'Utilities & Fuel', 'Equipment Maintenance', 'Other Expenses'],
            datasets: [{
                data: [302, 223, 92, 58, 32, 13],
                backgroundColor: [
                    '#ffc107',
                    '#17a2b8',
                    '#dc3545',
                    '#fd7e14',
                    '#6c757d',
                    '#6610f2'
                ],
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
                        padding: 10,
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
                            return label + ': KSh ' + value.toLocaleString() + 'K (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Filter handlers
    $('#periodFilter, #categoryFilter').on('change', function() {
        console.log('Filter changed:', this.id, this.value);
        // Implement filter logic with AJAX here
    });
});

function exportReport() {
    Swal.fire({
        title: 'Export Farm Report',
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
                <label>Include Sections:</label>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includeDairy" checked>
                    <label class="custom-control-label" for="includeDairy">Dairy Operations</label>
                </div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includePoultry" checked>
                    <label class="custom-control-label" for="includePoultry">Poultry Operations</label>
                </div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="includeCrops" checked>
                    <label class="custom-control-label" for="includeCrops">Crop Production</label>
                </div>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-download mr-1"></i> Export',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#17a2b8'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Exporting...',
                text: 'Please wait while we generate your report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Farm report exported successfully', 'success');
            });
        }
    });
}

function generateReport() {
    Swal.fire({
        title: 'Generate Custom Report',
        html: `
            <div class="form-group text-left">
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="comprehensive">Comprehensive Farm Report</option>
                    <option value="production">Production Summary</option>
                    <option value="financial">Financial Overview</option>
                    <option value="operational">Operational Analysis</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Period:</label>
                <select class="form-control" id="reportPeriod">
                    <option value="current_month">Current Month</option>
                    <option value="last_month">Last Month</option>
                    <option value="quarter">Current Quarter</option>
                    <option value="year">Current Year</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-chart-bar mr-1"></i> Generate',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#007bff'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Generating Report...',
                text: 'Please wait while we compile your farm data',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Report generated successfully', 'success');
            });
        }
    });
}
</script>
@stop
