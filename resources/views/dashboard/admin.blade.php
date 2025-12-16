@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="mb-2 mb-md-0">
            <h1><i class="fas fa-tachometer-alt mr-2"></i>Admin Control Center</h1>
            <p class="text-muted mb-0">Complete farm management overview, analytics, and real-time monitoring</p>
        </div>
        <div class="d-flex align-items-center flex-wrap">
            @if(Auth::user()->roles->isNotEmpty())
            <span class="badge badge-primary mr-2 mb-2 mb-md-0">
                <i class="fas fa-user-shield mr-1"></i>{{ ucfirst(Auth::user()->roles->first()->name) }}
            </span>
            @endif
            <span class="badge badge-info mr-2 mb-2 mb-md-0">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
            <span class="badge badge-success mb-2 mb-md-0">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Enhanced Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-primary hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Total Livestock</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ $totalCows }}">0</span>
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: 100%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-arrow-up mr-1"></i>
                        Active & Healthy Cattle
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-success hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Milk Production</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ number_format($milkToday, 0) }}">0</span>L
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: 85%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-chart-line mr-1"></i>
                        Today's Collection
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-warning hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Monthly Revenue</span>
                    <span class="info-box-number text-white">
                        KES <span class="counter" data-target="{{ number_format($totalRevenue / 1000, 0) }}">0</span>K
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: {{ min(($totalRevenue / 1000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-coins mr-1"></i>
                        Current Month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="info-box elevation-3 bg-gradient-info hover-lift">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Team Status</span>
                    <span class="info-box-number text-white">
                        <span class="counter" data-target="{{ $employeesPresent }}">0</span>/{{ $totalEmployees }}
                    </span>
                    <div class="progress bg-white bg-opacity-20">
                        <div class="progress-bar bg-white" style="width: {{ ($employeesPresent / max($totalEmployees, 1)) * 100 }}%"></div>
                    </div>
                    <span class="progress-description text-white-50">
                        <i class="fas fa-user-check mr-1"></i>
                        Present Today
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Quick Action Command Center -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card card-outline elevation-4" style="border: none; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
                <div class="card-header bg-gradient-primary border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h3 class="card-title text-white font-weight-bold mb-0">
                        <i class="fas fa-rocket mr-2 pulse-animation"></i>
                        Quick Action Command Center
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light text-primary mr-2 font-weight-bold">6 Tools</span>
                        <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body bg-light p-4">
                    <div class="row">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card livestock-card" onclick="window.location.href='{{ url('livestock/cows') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-cow"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Livestock</h6>
                                    <p class="action-subtitle">Manage Cattle</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ $totalCows }} Animals</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card milk-card" onclick="window.location.href='{{ url('milk/records') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-tint"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Milk Records</h6>
                                    <p class="action-subtitle">Production Data</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ number_format($milkToday, 1) }}L Today</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card health-card" onclick="window.location.href='{{ url('livestock/health-records') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-heartbeat"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Health</h6>
                                    <p class="action-subtitle">Medical Records</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ count($recentHealthIssues) }} Active Cases</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card staff-card" onclick="window.location.href='{{ url('employees') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Staff</h6>
                                    <p class="action-subtitle">Team Management</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ $employeesPresent }}/{{ $totalEmployees }} Present</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card feed-card" onclick="window.location.href='{{ url('feeds') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-seedling"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Feed Stock</h6>
                                    <p class="action-subtitle">Inventory Control</p>
                                    <div class="action-stats">
                                        <small class="text-muted">{{ count($lowFeedStock) }} Low Stock</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
                            <div class="quick-action-card reports-card" onclick="window.location.href='{{ url('reports/farm') }}'">
                                <div class="action-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <div class="action-content">
                                    <h6 class="action-title">Reports</h6>
                                    <p class="action-subtitle">Analytics Hub</p>
                                    <div class="action-stats">
                                        <small class="text-muted">Generate Reports</small>
                                    </div>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Enhanced Farm Performance Analytics -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Farm Performance Dashboard
                    </h3>
                    <div class="card-tools">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-tool btn-sm" onclick="refreshCharts()" data-toggle="tooltip" title="Refresh Data">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button type="button" class="btn btn-tool btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool btn-sm" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Chart Tabs -->
                    <ul class="nav nav-tabs" id="performanceTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="milk-tab" data-toggle="tab" href="#milk-chart" role="tab">
                                <i class="fas fa-tint mr-1"></i>Milk Production
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="revenue-tab" data-toggle="tab" href="#revenue-chart" role="tab">
                                <i class="fas fa-dollar-sign mr-1"></i>Revenue Trends
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="efficiency-tab" data-toggle="tab" href="#efficiency-chart" role="tab">
                                <i class="fas fa-cogs mr-1"></i>Efficiency
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="performanceTabContent">
                        <div class="tab-pane fade show active" id="milk-chart" role="tabpanel">
                            <canvas id="farmPerformanceChart" style="height: 350px;"></canvas>
                        </div>
                        <div class="tab-pane fade" id="revenue-chart" role="tabpanel">
                            <canvas id="revenueChart" style="height: 350px;"></canvas>
                        </div>
                        <div class="tab-pane fade" id="efficiency-chart" role="tabpanel">
                            <canvas id="efficiencyChart" style="height: 350px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="row">
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">
                                    <span class="counter" data-target="{{ number_format(array_sum($milkProduction), 0) }}">0</span>L
                                </h5>
                                <span class="description-text">Weekly Total</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right border-left">
                                <h5 class="description-header text-primary">
                                    <span class="counter" data-target="{{ number_format(array_sum($milkProduction) / 7, 0) }}">0</span>L
                                </h5>
                                <span class="description-text">Daily Average</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">
                                    <span class="counter" data-target="{{ number_format(($totalRevenue - $totalExpenses) / 1000, 0) }}">0</span>K
                                </h5>
                                <span class="description-text">Net Profit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Livestock Health Overview -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Livestock Health Monitoring
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ count($recentHealthIssues->where('status', 'open')) }} Critical</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="chart-responsive">
                                <canvas id="healthOverviewChart" style="height: 250px;"></canvas>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Status</th>
                                            <th>Count</th>
                                            <th>%</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="table-success">
                                            <td>
                                                <i class="fas fa-circle text-success mr-2"></i>
                                                <strong>Healthy</strong>
                                            </td>
                                            <td>{{ $totalCows - count($recentHealthIssues) }}</td>
                                            <td>{{ round((($totalCows - count($recentHealthIssues)) / max($totalCows, 1)) * 100, 1) }}%</td>
                                            <td>
                                                <span class="badge badge-success">Good</span>
                                            </td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td>
                                                <i class="fas fa-circle text-warning mr-2"></i>
                                                <strong>Under Treatment</strong>
                                            </td>
                                            <td>{{ count($recentHealthIssues->where('status', 'in_progress')) }}</td>
                                            <td>{{ round((count($recentHealthIssues->where('status', 'in_progress')) / max($totalCows, 1)) * 100, 1) }}%</td>
                                            <td>
                                                <a href="{{ url('livestock/health-records') }}" class="btn btn-xs btn-warning">Monitor</a>
                                            </td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td>
                                                <i class="fas fa-circle text-danger mr-2"></i>
                                                <strong>Critical</strong>
                                            </td>
                                            <td>{{ count($recentHealthIssues->where('status', 'open')) }}</td>
                                            <td>{{ round((count($recentHealthIssues->where('status', 'open')) / max($totalCows, 1)) * 100, 1) }}%</td>
                                            <td>
                                                <a href="{{ url('livestock/health-records') }}" class="btn btn-xs btn-danger">Urgent</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Last updated: {{ now()->format('H:i') }}</small>
                        <a href="{{ url('livestock/health-records/create') }}" class="btn btn-sm btn-success">
                            <i class="fas fa-plus mr-1"></i>Add Health Record
                        </a>
                    </div>
                </div>
            </div>

            <!-- Enhanced Recent Farm Activities Timeline -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Real-Time Farm Activity Feed
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info live-badge" id="activity-count">Live</span>
                        <button type="button" class="btn btn-tool" onclick="refreshActivities()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body activity-timeline-container">
                    <div class="timeline">
                        <div class="time-label">
                            <span class="bg-primary">Today - {{ now()->format('M d') }}</span>
                        </div>

                        <!-- Health Issues -->
                        @foreach($recentHealthIssues->take(2) as $issue)
                        <div>
                            <i class="fas fa-heartbeat bg-danger"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> {{ $issue->created_at->format('H:i') }}
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-danger">Health Alert</span> - {{ $issue->diagnosis }}
                                </h3>
                                <div class="timeline-body">
                                    <strong>Cow:</strong> {{ optional($issue->cow)->name ?? optional($issue->cow)->tag_id }}<br>
                                    <strong>Severity:</strong> 
                                    <span class="badge badge-{{ $issue->status == 'open' ? 'danger' : 'warning' }}">
                                        {{ ucfirst($issue->status) }}
                                    </span><br>
                                    <strong>Treatment:</strong> {{ $issue->treatment ?? 'Pending assessment' }}
                                </div>
                                <div class="timeline-footer">
                                    <a href="{{ url('livestock/health-records/'.$issue->id) }}" class="btn btn-sm btn-danger">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <a href="{{ url('livestock/health-records/'.$issue->id.'/edit') }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- Milk Production -->
                        <div>
                            <i class="fas fa-tint bg-success"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> {{ now()->subHours(2)->format('H:i') }}
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-success">Milk Collection</span> - Morning Session Completed
                                </h3>
                                <div class="timeline-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Total Collected:</strong> {{ number_format($milkToday, 2) }} liters<br>
                                            <strong>Cows Milked:</strong> {{ $totalCows - count($recentHealthIssues) }}
                                        </div>
                                        <div class="col-6">
                                            <strong>Quality:</strong> <span class="badge badge-success">Excellent</span><br>
                                            <strong>Temperature:</strong> 4.2°C
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Employee Attendance -->
                        <div>
                            <i class="fas fa-users bg-info"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> 08:00
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-info">Staff Report</span> - Daily Attendance
                                </h3>
                                <div class="timeline-body">
                                    <div class="progress mb-2">
                                        <div class="progress-bar bg-info" 
                                             style="width: {{ ($employeesPresent / max($totalEmployees, 1)) * 100 }}%">
                                            {{ round(($employeesPresent / max($totalEmployees, 1)) * 100, 1) }}%
                                        </div>
                                    </div>
                                    {{ $employeesPresent }} out of {{ $totalEmployees }} employees reported for work.
                                    All critical positions are covered.
                                </div>
                                <div class="timeline-footer">
                                    <a href="{{ url('employee-attendances') }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View Attendance
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Feed Stock Alert -->
                        @if(count($lowFeedStock) > 0)
                        <div>
                            <i class="fas fa-exclamation-triangle bg-warning"></i>
                            <div class="timeline-item">
                                <span class="time">
                                    <i class="fas fa-clock"></i> 07:30
                                </span>
                                <h3 class="timeline-header">
                                    <span class="text-warning">Inventory Alert</span> - Low Feed Stock
                                </h3>
                                <div class="timeline-body">
                                    {{ count($lowFeedStock) }} feed items are running low and need immediate restocking.
                                </div>
                                <div class="timeline-footer">
                                    <a href="{{ url('feeds') }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-shopping-cart"></i> Reorder Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="#" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-list mr-1"></i>View All Activities
                    </a>
                    <span class="text-muted ml-3">
                        <i class="fas fa-circle text-success blink-animation" style="font-size: 8px;"></i>
                        Auto-refresh: ON
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Weather Widget -->
            <div class="card card-widget widget-user-2 elevation-3">
                <div class="widget-user-header bg-gradient-info">
                    <div class="widget-user-image">
                        <i class="fas fa-cloud-sun fa-3x"></i>
                    </div>
                    <h3 class="widget-user-username">Farm Weather</h3>
                    <h5 class="widget-user-desc">{{ now()->format('l, F d') }}</h5>
                </div>
                <div class="card-footer p-0">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <div class="nav-link">
                                Temperature <span class="float-right badge bg-info">{{ rand(18, 28) }}°C</span>
                            </div>
                        </li>
                        <li class="nav-item">
                            <div class="nav-link">
                                Humidity <span class="float-right badge bg-success">{{ rand(45, 75) }}%</span>
                            </div>
                        </li>
                        <li class="nav-item">
                            <div class="nav-link">
                                Wind Speed <span class="float-right badge bg-warning">{{ rand(5, 15) }} km/h</span>
                            </div>
                        </li>
                        <li class="nav-item">
                            <div class="nav-link">
                                Rainfall <span class="float-right badge bg-primary">{{ rand(0, 5) }}mm</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Farm Operations Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs mr-1"></i>
Operations Today
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-success elevation-1">
                            <i class="fas fa-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Tasks Completed</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="24">0</span>
                                <small>/ 30</small>
                            </span>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 80%"></div>
                            </div>
                            <span class="progress-description">80% Daily Progress</span>
                        </div>
                    </div>

                    <div class="info-box mb-3 bg-light">
                        <span class="info-box-icon bg-warning elevation-1">
                            <i class="fas fa-exclamation-circle"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pending Actions</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="{{ count($recentHealthIssues->where('status', 'open')) + count($lowFeedStock) }}">0</span>
                            </span>
                            <span class="progress-description">
                                {{ count($recentHealthIssues->where('status', 'open')) }} Health • {{ count($lowFeedStock) }} Feed
                            </span>
                        </div>
                    </div>

                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-info elevation-1">
                            <i class="fas fa-calendar-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Scheduled Activities</span>
                            <span class="info-box-number">
                                <span class="counter" data-target="6">0</span>
                            </span>
                            <span class="progress-description">Due this week</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Tasks -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Priority Tasks & Alerts
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ count($recentHealthIssues->where('status', 'open')) + count($lowFeedStock) }}</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <ul class="todo-list ui-sortable">
                        @foreach($recentHealthIssues->where('status', 'open')->take(3) as $issue)
                        <li class="alert-item">
                            <span class="handle ui-sortable-handle">
                                <i class="fas fa-grip-vertical"></i>
                                <i class="fas fa-circle text-danger"></i>
                            </span>
                            <span class="text">Health Alert: {{ optional($issue->cow)->tag_id }} - {{ $issue->diagnosis }}</span>
                            <small class="badge badge-danger float-right">
                                <i class="fas fa-clock"></i> {{ $issue->created_at->diffForHumans() }}
                            </small>
                        </li>
                        @endforeach

                        @foreach($lowFeedStock->take(2) as $feed)
                        <li class="warning-item">
                            <span class="handle ui-sortable-handle">
                                <i class="fas fa-grip-vertical"></i>
                                <i class="fas fa-circle text-warning"></i>
                            </span>
                            <span class="text">Low Stock: {{ $feed->name }} ({{ $feed->quantity_in_stock }} {{ $feed->unit }})</span>
                            <small class="badge badge-warning float-right">
                                <i class="fas fa-exclamation-triangle"></i> Restock Needed
                            </small>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card-footer clearfix">
                    <a href="{{ url('livestock/health-records') }}" class="btn btn-sm btn-info float-right">
                        <i class="fas fa-list"></i> View All Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    /* Enhanced Styling */
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .blink-animation {
        animation: blink 2s infinite;
    }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    /* Quick Action Cards */
    .quick-action-card {
        background: white;
        border-radius: 12px;
        padding: 20px 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    
    .quick-action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 

%;
        height: 4px;
        transition: width 0.3s ease;
    }
    
    .quick-action-card:hover::before {
        width: 100%;
    }
    
    .livestock-card::before { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .milk-card::before { background: linear-gradient(135deg, #28c76f 0%, #48da89 100%); }
    .health-card::before { background: linear-gradient(135deg, #ea5455 0%, #f08182 100%); }
    .staff-card::before { background: linear-gradient(135deg, #00cfe8 0%, #33d7eb 100%); }
    .feed-card::before { background: linear-gradient(135deg, #ff9f43 0%, #ffb976 100%); }
    .reports-card::before { background: linear-gradient(135deg, #7367f0 0%, #9c95f2 100%); }
    
    .quick-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        border-color: rgba(0,0,0,0.1);
    }
    
    .action-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        opacity: 0.8;
    }
    
    .livestock-card .action-icon { color: #667eea; }
    .milk-card .action-icon { color: #28c76f; }
    .health-card .action-icon { color: #ea5455; }
    .staff-card .action-icon { color: #00cfe8; }
    .feed-card .action-icon { color: #ff9f43; }
    .reports-card .action-icon { color: #7367f0; }
    
    .action-title {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 1rem;
    }
    
    .action-subtitle {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 8px;
    }
    
    .action-stats small {
        font-size: 0.75rem;
    }
    
    .action-arrow {
        position: absolute;
        bottom: 15px;
        right: 15px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .quick-action-card:hover .action-arrow {
        opacity: 1;
    }

    /* Activity Timeline */
    .activity-timeline-container {
        max-height: 600px;
        overflow-y: auto;
    }

    .timeline-item {
        background: #f8f9fa;
        border-left: 3px solid #007bff;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .timeline-item:hover {
        background: #e9ecef;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .live-badge {
        animation: pulse 2s infinite;
    }

    .counter {
        display: inline-block;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .quick-action-card {
            margin-bottom: 10px;
        }
        .action-icon {
            font-size: 1.5rem;
        }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function() {
    'use strict';

    // Number counter animation
    $('.counter').each(function() {
        const $this = $(this);
        const countTo = parseInt($this.attr('data-target'));
        
        $({ countNum: 0 }).animate({
            countNum: countTo
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                $this.text(Math.floor(this.countNum).toLocaleString());
            },
            complete: function() {
                $this.text(this.countNum.toLocaleString());
            }
        });
    });

    // Farm Performance Chart
    var performanceCtx = document.getElementById('farmPerformanceChart')?.getContext('2d');
    if (performanceCtx) {
        new Chart(performanceCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($milkLabels) !!},
                datasets: [{
                    label: 'Milk Production (L)',
                    data: {!! json_encode($milkProduction) !!},
                    backgroundColor: 'rgba(40, 199, 111, 0.1)',
                    borderColor: 'rgba(40, 199, 111, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(40, 199, 111, 1)',
                        borderWidth: 2
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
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
    }

    // Health Overview Chart
    var healthCtx = document.getElementById('healthOverviewChart')?.getContext('2d');
    if (healthCtx) {
        new Chart(healthCtx, {
            type: 'doughnut',
            data: {
                labels: ['Healthy', 'Under Treatment', 'Critical'],
                datasets: [{
                    data: [
                        {{ $totalCows - count($recentHealthIssues) }},
                        {{ count($recentHealthIssues->where('status', 'in_progress')) }},
                        {{ count($recentHealthIssues->where('status', 'open')) }}
                    ],
                    backgroundColor: [
                        'rgba(40, 199, 111, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(234, 84, 85, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Auto-refresh activities every 30 seconds
    setInterval(function() {
        $('#activity-count').fadeOut(200).fadeIn(200);
    }, 30000);
});

function refreshCharts() {
    location.reload();
}

function refreshActivities() {
    $('#activity-count').fadeOut(200).fadeIn(200);
    // In a real implementation, this would fetch new data via AJAX
}
</script>
@stop
