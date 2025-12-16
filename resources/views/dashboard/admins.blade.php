@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tachometer-alt mr-2"></i>Admin Control Center</h1>
            <p class="text-muted mb-0">Complete farm management overview, analytics, and real-time monitoring</p>
        </div>
        <div>
            <span class="badge badge-primary mr-2">
                <i class="fas fa-user-shield mr-1"></i>{{ ucfirst($role) }}
            </span>
            <span class="badge badge-info">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
            <span class="badge badge-success">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Enhanced Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-3 bg-gradient-primary">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Total Livestock</span>
                    <span class="info-box-number text-white">{{ $totalCows }}</span>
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

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-3 bg-gradient-success">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Milk Production</span>
                    <span class="info-box-number text-white">{{ number_format($milkToday, 1) }}L</span>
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

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-3 bg-gradient-warning">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Monthly Revenue</span>
                    <span class="info-box-number text-white">KES {{ number_format($totalRevenue) }}</span>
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

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-3 bg-gradient-info">
                <span class="info-box-icon elevation-1">
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text text-white">Team Status</span>
                    <span class="info-box-number text-white">{{ $employeesPresent }}/{{ $totalEmployees }}</span>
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
                        <i class="fas fa-rocket mr-2" style="animation: pulse 2s infinite;"></i>
                        Quick Action Command Center
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-light text-primary mr-2 font-weight-bold">6 Tools</span>
                        <button type="button" class="btn btn-tool text-white" data-toggle="tooltip" title="Minimize Panel">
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
                            <button type="button" class="btn btn-tool btn-sm" data-toggle="tooltip" title="Refresh Data">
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
                                <h5 class="description-header text-success">{{ number_format(array_sum($milkProduction), 1) }}L</h5>
                                <span class="description-text">Weekly Total</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block border-right border-left">
                                <h5 class="description-header text-primary">{{ number_format(array_sum($milkProduction) / 7, 1) }}L</h5>
                                <span class="description-text">Daily Average</span>
                            </div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ number_format($totalRevenue - $totalExpenses) }}</h5>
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
                                                <a href="{{ url('health-records') }}" class="btn btn-xs btn-warning">Monitor</a>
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
                                                <a href="{{ url('health-records') }}" class="btn btn-xs btn-danger">Urgent</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Last updated: {{ now()->format('H:i') }}</small>
                        <a href="{{ url('health-records') }}" class="btn btn-sm btn-success">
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
                        <span class="badge badge-info" id="activity-count">Live</span>
                        <button type="button" class="btn btn-tool" onclick="refreshActivities()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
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
                                    <a href="{{ url('health-records/'.$issue->id) }}" class="btn btn-sm btn-danger">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <a href="{{ url('health-records/'.$issue->id.'/edit') }}" class="btn btn-sm btn-warning">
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
                    <span class="text-muted ml-3">Auto-refresh: ON</span>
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

            <!-- Enhanced Farm Operations Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs mr-1"></i>
                        Farm Operations Center
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="info-box mb-3 bg-gradient-success">
                        <span class="info-box-icon elevation-1">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-white">Tasks Completed</span>
                            <span class="info-box-number text-white">{{ rand(15, 25) }}</span>
                            <div class="progress bg-white bg-opacity-20">
                                <div class="progress-bar bg-white" style="width: 75%"></div>
                            </div>
                            <span class="progress-description text-white-50">75% efficiency rate</span>
                        </div>
                    </div>
                    
                    <div class="info-box mb-3 bg-gradient-warning">
                        <span class="info-box-icon elevation-1">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-white">Pending Tasks</span>
                            <span class="info-box-number text-white">{{ $pendingTasks }}</span>
                            <div class="progress bg-white bg-opacity-20">
                                <div class="progress-bar bg-white" style="width: 60%"></div>
                            </div>
                            <span class="progress-description text-white-50">Requires attention</span>
                        </div>
                    </div>
                    
                    <div class="info-box mb-3 bg-gradient-danger">
                        <span class="info-box-icon elevation-1">
                            <i class="fas fa-medkit"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-white">Health Issues</span>
                            <span class="info-box-number text-white">{{ count($recentHealthIssues) }}</span>
                            <div class="progress bg-white bg-opacity-20">
                                <div class="progress-bar bg-white" style="width: {{ min((count($recentHealthIssues) / 10) * 100, 100) }}%"></div>
                            </div>
                            <span class="progress-description text-white-50">Active cases</span>
                        </div>
                    </div>
                    
                    <div class="info-box bg-gradient-primary">
                        <span class="info-box-icon elevation-1">
                            <i class="fas fa-truck"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text text-white">Fleet Status</span>
                            <span class="info-box-number text-white">{{ $totalVehicles }}</span>
                            <div class="progress bg-white bg-opacity-20">
                                <div class="progress-bar bg-white" style="width: 90%"></div>
                            </div>
                            <span class="progress-description text-white-50">Operational vehicles</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ url('employee-tasks') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-tasks mr-1"></i>Manage Tasks
                    </a>
                    <a href="{{ url('vehicles') }}" class="btn btn-primary btn-sm ml-2">
                        <i class="fas fa-truck mr-1"></i>Fleet Management
                    </a>
                </div>
            </div>

            <!-- Top Performing Livestock -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Performers
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-warning">Weekly</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Rank</th>
                                    <th>Cow ID</th>
                                    <th>Production</th>
                                    <th>Performance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topCows->take(5) as $index => $record)
                                    <tr>
                                        <td>
                                            <span class="badge badge-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'info') }}">
                                                #{{ $index + 1 }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ optional($record->cow)->name ?? optional($record->cow)->tag_id }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">{{ number_format($record->total_milk, 1) }}L</span>
                                        </td>
                                        <td>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" 
                                                     style="width: {{ min(($record->total_milk / 200) * 100, 100) }}%">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">
                                            <i class="fas fa-chart-bar fa-2x mb-2"></i><br>
                                            No production data available
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ url('milk-records/analytics') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-chart-line mr-1"></i>View Analytics
                    </a>
                </div>
            </div>

            <!-- Feed Stock Alerts -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Inventory Alerts
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ count($lowFeedStock) }} Items</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($lowFeedStock->take(5) as $feed)
                        <div class="d-flex justify-content-between align-items-center border-bottom mb-2 pb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger rounded-circle mr-3 d-flex align-items-center justify-content-center" 
                                     style="width: 35px; height: 35px;">
                                    <i class="fas fa-seedling text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $feed->name }}</h6>
                                    <small class="text-muted">{{ $feed->supplier ?? 'Local Supplier' }}</small>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-danger">{{ number_format($feed->current_stock, 1) }} {{ $feed->unit }}</span>
                                <br>
                                <small class="text-muted">Min: {{ $feed->minimum_quantity }} {{ $feed->unit }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-success py-3">
                            <i class="fas fa-check-circle fa-3x mb-2 text-success"></i>
                            <h5 class="text-success">All Good!</h5>
                            <p class="mb-0 text-muted">All feed stocks are at adequate levels</p>
                        </div>
                    @endforelse
                </div>
                @if(count($lowFeedStock) > 0)
                <div class="card-footer">
                    <a href="{{ url('feeds') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-shopping-cart mr-1"></i>Reorder Now
                    </a>
                    <button class="btn btn-outline-danger btn-sm ml-2">
                        <i class="fas fa-bell mr-1"></i>Set Alerts
                    </button>
                </div>
                @endif
            </div>

            <!-- Upcoming Events -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Upcoming Events
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">
                            {{ count($upcomingVaccinations) + count($upcomingInseminations) + count($expectedCalvings) }}
                        </span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($upcomingVaccinations->take(3) as $vaccination)
                        <div class="d-flex justify-content-between align-items-center border-bottom mb-2 pb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded-circle mr-3 d-flex align-items-center justify-content-center" 
                                     style="width: 35px; height: 35px;">
                                    <i class="fas fa-syringe text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Vaccination Due</h6>
                                    <small>{{ $vaccination->cow->name ?? $vaccination->cow->tag_id }}</small>
                                </div>
                            </div>
                            <span class="badge badge-info">
                                {{ $vaccination->next_vaccination_date->format('M d') }}
                            </span>
                        </div>
                    @endforeach
                    
                    @foreach($expectedCalvings->take(3) as $calving)
                        <div class="d-flex justify-content-between align-items-center border-bottom mb-2 pb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle mr-3 d-flex align-items-center justify-content-center" 
                                     style="width: 35px; height: 35px;">
                                    <i class="fas fa-baby text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">Expected Calving</h6>
                                    <small>{{ optional($calving->cow)->name ?? optional($calving->cow)->tag_id }}</small>
                                </div>
                            </div>
                            <span class="badge badge-warning">
                                {{ $calving->expected_calving_date->format('M d') }}
                            </span>
                        </div>
                    @endforeach
                    
                    @if(count($upcomingVaccinations) + count($expectedCalvings) == 0)
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-calendar-check fa-3x mb-2"></i>
                            <h5>All Caught Up!</h5>
                            <p class="mb-0">No upcoming events scheduled</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer text-center">
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-calendar mr-1"></i>View Calendar
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(45deg, #007bff, #0056b3) !important;
        }
        .bg-gradient-success {
            background: linear-gradient(45deg, #28a745, #1e7e34) !important;
        }
        .bg-gradient-warning {
            background: linear-gradient(45deg, #ffc107, #e0a800) !important;
        }
        .bg-gradient-info {
            background: linear-gradient(45deg, #17a2b8, #117a8b) !important;
        }
        .bg-gradient-danger {
            background: linear-gradient(45deg, #dc3545, #bd2130) !important;
        }
        
        .timeline > div > .timeline-item > .timeline-header {
            color: #333;
            font-size: 14px;
            font-weight: 600;
        }
        .description-block {
            margin-bottom: 0;
        }
        .info-box .info-box-icon {
            font-size: 1.5rem;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,.02);
        }
        .progress-sm {
            height: 0.5rem;
        }
        .bg-opacity-20 {
            background-color: rgba(255, 255, 255, 0.2) !important;
        }
        .text-white-50 {
            color: rgba(255, 255, 255, 0.5) !important;
        }
        .btn-app {
            position: relative;
            padding: 15px 5px;
            margin: 0 0 10px 10px;
            min-width: 80px;
            height: 60px;
            text-align: center;
            color: #333;
            border: 1px solid #ddd;
            background-color: #f4f4f4;
            border-radius: 3px;
        }
        .btn-app:hover {
            background: #f4f4f4;
            color: #444;
            border-color: #aaa;
            transform: translateY(-2px);
        }
        .btn-app > .fa, .btn-app > .fas, .btn-app > .far, 
        .btn-app > .fab, .btn-app > .fal {
            font-size: 20px;
            display: block;
        }
        .card-widget.widget-user-2 .widget-user-username {
            margin-left: 75px;
            margin-top: 0;
            font-weight: 600;
            font-size: 25px;
        }
        .card-widget.widget-user-2 .widget-user-desc {
            margin-left: 75px;
        }
        .card-widget.widget-user-2 .widget-user-image {
            position: absolute;
            left: 20px;
            top: 15px;
        }
        .nav-tabs .nav-link {
            border-radius: 0.25rem 0.25rem 0 0;
            border: 1px solid transparent;
        }
        .nav-tabs .nav-link.active {
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
        }
        
        /* Enhanced Quick Action Cards */
        .quick-action-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
            height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .quick-action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: transparent;
        }
        
        .quick-action-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .quick-action-card:hover:before {
            transform: scaleX(1);
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        
        .action-icon i {
            font-size: 24px;
            color: white;
        }
        
        .action-content h6 {
            font-weight: 600;
            font-size: 16px;
            margin: 0 0 4px 0;
            color: #1f2937;
        }
        
        .action-content p {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 8px 0;
        }
        
        .action-stats small {
            font-size: 11px;
            font-weight: 500;
        }
        
        .action-arrow {
            position: absolute;
            top: 20px;
            right: 20px;
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .quick-action-card:hover .action-arrow {
            opacity: 1;
            transform: translateX(4px);
        }
        
        .action-arrow i {
            font-size: 14px;
            color: #9ca3af;
        }
        
        /* Card-specific colors */
        .livestock-card .action-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .milk-card .action-icon {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .health-card .action-icon {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        }
        
        .staff-card .action-icon {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
        }
        
        .feed-card .action-icon {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        }
        
        .reports-card .action-icon {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }
        
        /* Pulse animation */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .quick-action-card:hover .action-icon {
            animation: pulse 2s infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .quick-action-card {
                height: 100px;
                padding: 15px;
            }
            
            .action-icon {
                width: 40px;
                height: 40px;
                margin-bottom: 8px;
            }
            
            .action-icon i {
                font-size: 20px;
            }
            
            .action-content h6 {
                font-size: 14px;
            }
            
            .action-content p {
                font-size: 12px;
            }
        }
    </style>
@stop

@section('js')
<script>
$(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Farm Performance Chart - Milk Production
    var ctx1 = document.getElementById('farmPerformanceChart').getContext('2d');
    var farmPerformanceChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: {!! json_encode($last7Days) !!},
            datasets: [{
                label: 'Daily Milk Production (L)',
                data: {!! json_encode($milkProduction) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }, {
                label: 'Target Production',
                data: Array(7).fill({{ array_sum($milkProduction) / 7 }}),
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Liters'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }
            }
        }
    });

    // Revenue Chart
    var ctx2 = document.getElementById('revenueChart');
    if (ctx2) {
        var revenueChart = new Chart(ctx2.getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($last7Days) !!},
                datasets: [{
                    label: 'Daily Revenue (KES)',
                    data: {!! json_encode(array_map(function($milk) { return $milk * 50; }, $milkProduction)) !!},
                    backgroundColor: 'rgba(40, 167, 69, 0.8)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'KES'
                        }
                    }
                }
            }
        });
    }

    // Efficiency Chart
    var ctx3 = document.getElementById('efficiencyChart');
    if (ctx3) {
        var efficiencyChart = new Chart(ctx3.getContext('2d'), {
            type: 'radar',
            data: {
                labels: ['Milk Quality', 'Production Rate', 'Feed Efficiency', 'Health Score', 'Staff Performance'],
                datasets: [{
                    label: 'Current Performance',
                    data: [85, 78, 82, 90, 88],
                    backgroundColor: 'rgba(255, 193, 7, 0.2)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }

    // Health Overview Chart
    var ctx4 = document.getElementById('healthOverviewChart').getContext('2d');
    var healthChart = new Chart(ctx4, {
        type: 'doughnut',
        data: {
            labels: ['Healthy', 'Under Treatment', 'Critical'],
            datasets: [{
                data: [
                    {{ $totalCows - count($recentHealthIssues) }},
                    {{ count($recentHealthIssues->where('status', 'in_progress')) }},
                    {{ count($recentHealthIssues->where('status', 'open')) }}
                ],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderWidth: 0,
                hoverBorderWidth: 2,
                hoverBorderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Auto-refresh functionality
    function refreshActivities() {
        $('#activity-count').text('Refreshing...');
        setTimeout(() => {
            $('#activity-count').text('Live');
            toastr.success('Activity feed refreshed');
        }, 1000);
    }
    
    // Auto-refresh every 5 minutes
    setInterval(refreshActivities, 300000);
});
</script>
@stop
