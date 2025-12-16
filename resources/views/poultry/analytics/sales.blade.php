@extends('layouts.dashboard')

@section('title', 'Poultry Sales Analytics')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-chart-line mr-2"></i>Poultry Sales Analytics & Insights</h1>
            <p class="text-muted mb-0">Comprehensive sales performance, customer analytics, and revenue tracking</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary mr-2" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
            <button class="btn btn-info mr-2" onclick="exportSalesReport()">
                <i class="fas fa-download mr-1"></i>Export
            </button>
            <button class="btn btn-primary" onclick="generateSalesAnalytics()">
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
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Sales Revenue</span>
                    <span class="info-box-number">KSh {{ number_format($salesOverview['total_sales'] ?? 1250000) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> {{ $salesOverview['growth_rate'] ?? 18 }}%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-shopping-cart"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Orders</span>
                    <span class="info-box-number">{{ $salesOverview['total_orders'] ?? 487 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 15%
                        </span>
                        order increase
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Customers</span>
                    <span class="info-box-number">{{ $salesOverview['total_customers'] ?? 156 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 82%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-user-plus"></i> 12
                        </span>
                        new customers
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2 hover-shadow">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-receipt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg. Order Value</span>
                    <span class="info-box-number">KSh {{ number_format($salesOverview['avg_order_value'] ?? 2567) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 68%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> 8%
                        </span>
                        value increase
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Product-Specific Metrics -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-success elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($productSales['eggs'] ?? 685000) }}</h3>
                    <p>Egg Sales Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-egg"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 55% of total <i class="fas fa-arrow-circle-right ml-2"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-primary elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($productSales['live_birds'] ?? 375000) }}</h3>
                    <p>Live Birds Sales</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dove"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 30% of total <i class="fas fa-arrow-circle-right ml-2"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-info elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($productSales['dressed'] ?? 150000) }}</h3>
                    <p>Dressed Chicken</p>
                </div>
                <div class="icon">
                    <i class="fas fa-drumstick-bite"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-caret-up"></i> 12% of total <i class="fas fa-arrow-circle-right ml-2"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="small-box bg-gradient-warning elevation-2">
                <div class="inner">
                    <h3>KSh {{ number_format($productSales['byproducts'] ?? 40000) }}</h3>
                    <p>By-Products</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="#" class="small-box-footer">
                    <i class="fas fa-check"></i> 3% of total <i class="fas fa-arrow-circle-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Sales Trend Chart -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Sales Performance Trends
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex flex-wrap">
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 120px;" id="periodFilter">
                                <option value="monthly" selected>Monthly</option>
                                <option value="quarterly">Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2 mb-1" style="width: 140px;" id="productFilter">
                                <option value="all">All Products</option>
                                <option value="eggs">Eggs Only</option>
                                <option value="birds">Live Birds</option>
                                <option value="dressed">Dressed Chicken</option>
                            </select>
                            <input type="date" class="form-control form-control-sm mb-1" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="salesTrendChart" style="height: 320px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 18%
                                </span>
                                <h5 class="description-header">KSh 1.25M</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-primary">
                                    <i class="fas fa-shopping-cart"></i> 15%
                                </span>
                                <h5 class="description-header">487</h5>
                                <span class="description-text">ORDERS</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-users"></i> 12
                                </span>
                                <h5 class="description-header">156</h5>
                                <span class="description-text">CUSTOMERS</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-arrow-up"></i> 8%
                                </span>
                                <h5 class="description-header">KSh 2.5K</h5>
                                <span class="description-text">AVG VALUE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Performance Breakdown -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Product Sales Breakdown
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
                            <canvas id="productRevenueChart" style="height: 250px;"></canvas>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-legend">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Egg Sales</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-success">KSh 685,000</div>
                                        <small class="text-muted">55% of revenue</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Live Birds</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-primary">KSh 375,000</div>
                                        <small class="text-muted">30% of revenue</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">Dressed Chicken</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-info">KSh 150,000</div>
                                        <small class="text-muted">12% of revenue</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning rounded mr-2" style="width: 15px; height: 15px;"></div>
                                        <span class="font-weight-bold">By-Products</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-weight-bold text-warning">KSh 40,000</div>
                                        <small class="text-muted">3% of revenue</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Customers Performance -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Top Customers & Performance
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="topCustomersChart" style="height: 280px;"></canvas>
                </div>
            </div>

            <!-- Recent Sales Transactions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Sales Transactions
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
                                    <th>Transaction Details</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Payment Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-receipt text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">INV-2024-1145</div>
                                                <small class="text-muted">Order #1145</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Nairobi Hotels Ltd</div>
                                            <small class="text-muted">Premium Customer</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-success">Eggs - 50 Trays</span>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">KSh 22,500</td>
                                    <td><span class="badge badge-success">Paid</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 13, 2024</div>
                                            <small class="text-muted">Today</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Invoice">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-receipt text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">INV-2024-1144</div>
                                                <small class="text-muted">Order #1144</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Fresh Foods Market</div>
                                            <small class="text-muted">Regular Customer</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-primary">Live Birds - 30</span>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">KSh 37,500</td>
                                    <td><span class="badge badge-warning">Partial</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 12, 2024</div>
                                            <small class="text-muted">Yesterday</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning" title="Follow Up">
                                                <i class="fas fa-phone"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-info rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-receipt text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">INV-2024-1143</div>
                                                <small class="text-muted">Order #1143</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">City Restaurants</div>
                                            <small class="text-muted">VIP Customer</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-info">Dressed - 25 kg</span>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">KSh 18,750</td>
                                    <td><span class="badge badge-success">Paid</span></td>
                                    <td>
                                        <div>
                                            <div>Nov 11, 2024</div>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="Print Invoice">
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
                        <i class="fas fa-list mr-1"></i>View All Transactions
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Payment Collection Status -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-check-alt mr-1"></i>
                        Payment Collection
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="paymentStatusChart" style="height: 220px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <h5 class="description-header">87%</h5>
                                <span class="description-text">COLLECTED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <h5 class="description-header">13%</h5>
                                <span class="description-text">PENDING</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Performance Metrics -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Performance Metrics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="performance-metrics">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Revenue Growth</div>
                                <div class="text-muted small">Month-over-month increase</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 88%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> +18% growth</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-primary">Order Fulfillment</div>
                                <div class="text-muted small">On-time delivery rate</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: 95%"></div>
                                </div>
                                <small class="text-primary"><i class="fas fa-check"></i> 95% on-time</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Customer Retention</div>
                                <div class="text-muted small">Repeat customer rate</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 82%"></div>
                                </div>
                                <small class="text-warning"><i class="fas fa-users"></i> 82% retention</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Segmentation -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users-cog mr-1"></i>
                        Customer Segmentation
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="customerSegmentChart" style="height: 200px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header text-success">45</h5>
                                <span class="description-text small">VIP</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header text-primary">78</h5>
                                <span class="description-text small">Regular</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header text-warning">33</h5>
                                <span class="description-text small">New</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-egg text-success mr-2"></i>
                                <span class="font-weight-bold">Eggs Sold</span>
                            </div>
                            <span class="badge badge-success badge-pill">15,250 trays</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-dove text-primary mr-2"></i>
                                <span class="font-weight-bold">Birds Sold</span>
                            </div>
                            <span class="badge badge-primary badge-pill">1,250 birds</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-drumstick-bite text-info mr-2"></i>
                                <span class="font-weight-bold">Dressed Chicken</span>
                            </div>
                            <span class="badge badge-info badge-pill">450 kg</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-percentage text-warning mr-2"></i>
                                <span class="font-weight-bold">Profit Margin</span>
                            </div>
                            <span class="badge badge-warning badge-pill">32%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Alerts -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Sales Alerts & Insights
                    </h3>
                </div>
                <div class="card-body">
                    <div class="sales-alerts">
                        <div class="alert alert-success mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-trophy"></i> Top Performance
                            </h5>
                            <p class="mb-0 small">Sales revenue exceeded target by 18%. Excellent performance!</p>
                        </div>
                        <div class="alert alert-warning mb-3">
                            <h5 class="alert-heading">
                                <i class="fas fa-exclamation-circle"></i> Payment Follow-Up
                            </h5>
                            <p class="mb-0 small">5 customers have pending payments worth KSh 42,500.</p>
                        </div>
                        <div class="alert alert-info mb-0">
                            <h5 class="alert-heading">
                                <i class="fas fa-lightbulb"></i> Growth Opportunity
                            </h5>
                            <p class="mb-0 small">12 new customers this month. Consider loyalty program.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Summary -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Monthly Sales Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">KSh 1.25M</h5>
                                <span class="description-text">REVENUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">487</h5>
                                <span class="description-text">ORDERS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">156</h5>
                                <span class="description-text">CUSTOMERS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">32%</h5>
                                <span class="description-text">MARGIN</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary mr-1" onclick="viewSalesForecast()">
                        <i class="fas fa-chart-line mr-1"></i>Forecast
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="customerAnalysis()">
                        <i class="fas fa-users mr-1"></i>Analysis
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section - Customer Analysis Table -->
    <div class="row">
        <div class="col-12">
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users-cog mr-1"></i>
                        Detailed Customer Purchase Analysis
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
                                    <th>Customer Details</th>
                                    <th>Order Statistics</th>
                                    <th>Revenue Metrics</th>
                                    <th>Payment Status</th>
                                    <th>Performance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customerAnalysis['top_customers'] ?? [] as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle mr-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px; background-color: #28a745;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $customer['name'] }}</div>
                                                <small class="text-muted">Customer ID: #{{ $customer['id'] ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $customer['orders'] }} Orders</div>
                                            <small class="text-muted">Last order: {{ $customer['last_order'] ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($customer['revenue'], 2) }}</div>
                                            <small class="text-muted">Avg: KSh {{ number_format($customer['avg_order'], 2) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-{{ $customer['outstanding'] > 0 ? 'warning' : 'success' }}">
                                                KSh {{ number_format($customer['outstanding'], 2) }}
                                            </div>
                                            <small class="text-muted">Outstanding</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $customer['status'] == 'good' ? 'success' : 'warning' }} badge-lg">
                                            <i class="fas fa-{{ $customer['status'] == 'good' ? 'check-circle' : 'clock' }}"></i>
                                            {{ ucfirst($customer['status']) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info" title="View Profile">
                                                <i class="fas fa-user"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary" title="View Orders">
                                                <i class="fas fa-shopping-cart"></i>
                                            </button>
                                            <button class="btn btn-sm btn-success" title="Contact">
                                                <i class="fas fa-phone"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                            <h5>No customer data available</h5>
                                            <p>Customer analytics will appear here once sales are recorded.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-users mr-1"></i>View All Customers
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Section -->
    <div class="row">
        <div class="col-12">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Sales Analytics Information & Guidelines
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
                            <h5 class="text-primary"><i class="fas fa-chart-bar mr-1"></i> Sales Metrics Explained</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Total Revenue:</strong> Sum of all sales transactions in the period
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Growth Rate:</strong> Percentage increase compared to previous period
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Average Order Value:</strong> Total revenue divided by number of orders
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Customer Retention:</strong> Percentage of repeat customers
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <strong>Payment Collection:</strong> Percentage of invoices paid vs outstanding
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-success"><i class="fas fa-lightbulb mr-1"></i> Sales Management Tips</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    <strong>Track Trends:</strong> Monitor sales patterns to identify peak periods
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    <strong>Customer Focus:</strong> Prioritize high-value customers for retention
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    <strong>Follow-Up:</strong> Regular payment collection follow-ups
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    <strong>Product Mix:</strong> Analyze which products drive most revenue
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    <strong>Growth Strategies:</strong> Use data to plan expansion and marketing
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
.badge-lg {
    font-size: 0.9rem;
    padding: 0.4rem 0.6rem;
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
    // Sales Trend Chart
    var ctx = document.getElementById('salesTrendChart').getContext('2d');
    var salesTrendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Total Revenue (KSh)',
                data: [950000, 1025000, 980000, 1100000, 1150000, 1200000, 1180000, 1225000, 1195000, 1250000, 1230000, 1250000],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }, {
                label: 'Eggs Revenue',
                data: [520000, 560000, 540000, 605000, 630000, 660000, 650000, 675000, 660000, 685000, 680000, 685000],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Live Birds Revenue',
                data: [285000, 310000, 295000, 330000, 345000, 360000, 355000, 370000, 360000, 375000, 370000, 375000],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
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
                            return context.dataset.label + ': KSh ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + (value / 1000) + 'K';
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
            }
        }
    });

    // Product Revenue Chart
    var ctx2 = document.getElementById('productRevenueChart').getContext('2d');
    var productRevenueChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Eggs', 'Live Birds', 'Dressed Chicken', 'By-Products'],
            datasets: [{
                data: [685000, 375000, 150000, 40000],
                backgroundColor: ['#28a745', '#007bff', '#17a2b8', '#ffc107'],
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
                            return label + ': KSh ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Top Customers Chart
    var ctx3 = document.getElementById('topCustomersChart').getContext('2d');
    var topCustomersChart = new Chart(ctx3, {
        type: 'bar',
        data: {
            labels: ['Nairobi Hotels', 'Fresh Foods Mkt', 'City Restaurants', 'Green Valley', 'Metro Shops'],
            datasets: [{
                label: 'Revenue (KSh)',
                data: [185000, 145000, 125000, 98000, 87000],
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: '#28a745',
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
                            return 'Revenue: KSh ' + context.parsed.x.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + (value / 1000) + 'K';
                        }
                    }
                }
            }
        }
    });

    // Payment Status Chart
    var ctx4 = document.getElementById('paymentStatusChart').getContext('2d');
    var paymentStatusChart = new Chart(ctx4, {
        type: 'pie',
        data: {
            labels: ['Paid', 'Partial Payment', 'Pending'],
            datasets: [{
                data: [70, 17, 13],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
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
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.parsed || 0;
                            return label + ': ' + value + '%';
                        }
                    }
                }
            }
        }
    });

    // Customer Segment Chart
    var ctx5 = document.getElementById('customerSegmentChart').getContext('2d');
    var customerSegmentChart = new Chart(ctx5, {
        type: 'doughnut',
        data: {
            labels: ['VIP Customers', 'Regular Customers', 'New Customers'],
            datasets: [{
                data: [45, 78, 33],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(0, 123, 255, 0.8)',
                    'rgba(255, 193, 7, 0.8)'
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
                }
            }
        }
    });

    // Filter handlers
    $('#periodFilter, #productFilter').on('change', function() {
        console.log('Filter changed:', this.id, this.value);
    });
});

function exportSalesReport() {
    Swal.fire({
        title: 'Export Sales Report',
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
                <label>Report Type:</label>
                <select class="form-control" id="reportType">
                    <option value="summary">Sales Summary</option>
                    <option value="detailed">Detailed Analysis</option>
                    <option value="customer">Customer Report</option>
                    <option value="product">Product Breakdown</option>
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
                text: 'Please wait while we generate your sales report',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Sales report exported successfully', 'success');
            });
        }
    });
}

function generateSalesAnalytics() {
    Swal.fire({
        title: 'Generate Sales Analytics',
        html: `
            <div class="form-group text-left">
                <label>Analysis Type:</label>
                <select class="form-control" id="analysisType">
                    <option value="performance">Performance Analysis</option>
                    <option value="trends">Trend Analysis</option>
                    <option value="customer">Customer Analytics</option>
                    <option value="forecast">Sales Forecast</option>
                </select>
            </div>
            <div class="form-group text-left mt-3">
                <label>Period:</label>
                <select class="form-control" id="analysisPeriod">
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
                title: 'Generating Analytics...',
                text: 'Please wait while we analyze your sales data',
                icon: 'info',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                Swal.fire('Success!', 'Sales analytics generated successfully', 'success');
            });
        }
    });
}

function viewSalesForecast() {
    Swal.fire({
        title: 'Sales Forecast',
        text: 'Loading sales forecast data...',
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
}

function customerAnalysis() {
    Swal.fire({
        title: 'Customer Analysis',
        text: 'Loading detailed customer analytics...',
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
}
</script>
@stop
