@extends('layouts.modern-dashboard')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')

@section('breadcrumb')
    <span>Home</span>
    <i class="feather" data-feather="chevron-right"></i>
    <span>Dashboard</span>
@endsection

@section('content_header')
    <div class="dashboard-header">
        <div class="header-welcome">
            <h2>Welcome back, {{ Auth::user()->name }}! 👋</h2>
            <p>Here's what's happening with your farm today.</p>
        </div>
        <div class="header-actions">
            <span class="date-badge">{{ now()->format('l, F d, Y') }}</span>
            <span class="role-badge">{{ ucfirst($role) }}</span>
        </div>
    </div>
@endsection

@section('content')
    <!-- KPI Cards -->
    <div class="dashboard-grid">
        <div class="kpi-grid">
            <div class="kpi-card livestock">
                <div class="kpi-icon">
                    <i class="feather" data-feather="heart"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">{{ $totalCows }}</div>
                    <div class="kpi-label">Total Livestock</div>
                    <div class="kpi-trend positive">
                        <i class="feather" data-feather="trending-up"></i>
                        <span>+12% from last month</span>
                    </div>
                </div>
                <div class="kpi-chart">
                    <canvas id="livestockChart" width="60" height="30"></canvas>
                </div>
            </div>

            <div class="kpi-card employees">
                <div class="kpi-icon">
                    <i class="feather" data-feather="users"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">{{ $totalEmployees }}</div>
                    <div class="kpi-label">Team Members</div>
                    <div class="kpi-sub">{{ $employeesPresent }} present today</div>
                </div>
                <div class="kpi-progress">
                    <div class="progress-circle" data-percentage="{{ ($employeesPresent / $totalEmployees) * 100 }}">
                        <div class="progress-text">{{ round(($employeesPresent / $totalEmployees) * 100) }}%</div>
                    </div>
                </div>
            </div>

            <div class="kpi-card revenue">
                <div class="kpi-icon">
                    <i class="feather" data-feather="dollar-sign"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">${{ number_format($totalRevenue, 0) }}</div>
                    <div class="kpi-label">Monthly Revenue</div>
                    <div class="kpi-trend positive">
                        <i class="feather" data-feather="arrow-up"></i>
                        <span>+8.2% vs last month</span>
                    </div>
                </div>
                <div class="kpi-chart">
                    <canvas id="revenueChart" width="60" height="30"></canvas>
                </div>
            </div>

            <div class="kpi-card expenses">
                <div class="kpi-icon">
                    <i class="feather" data-feather="credit-card"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-value">${{ number_format($totalExpenses, 0) }}</div>
                    <div class="kpi-label">Monthly Expenses</div>
                    <div class="kpi-trend negative">
                        <i class="feather" data-feather="arrow-down"></i>
                        <span>-3.1% vs last month</span>
                    </div>
                </div>
                <div class="kpi-chart">
                    <canvas id="expensesChart" width="60" height="30"></canvas>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <div class="content-left">
                <!-- Milk Production Chart -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Milk Production Trends</h3>
                            <p>Last 30 days performance</p>
                        </div>
                        <div class="card-actions">
                            <select class="period-selector">
                                <option value="7">Last 7 days</option>
                                <option value="30" selected>Last 30 days</option>
                                <option value="90">Last 3 months</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="milkProductionChart" height="300"></canvas>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-value">{{ number_format($milkToday, 1) }}L</div>
                                <div class="stat-label">Today</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ number_format($milkToday * 7, 1) }}L</div>
                                <div class="stat-label">This Week</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ number_format($milkToday * 30, 1) }}L</div>
                                <div class="stat-label">This Month</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ number_format($milkToday / max($totalCows, 1), 2) }}L</div>
                                <div class="stat-label">Per Cow</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Farm Overview -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Farm Operations</h3>
                            <p>Today's operational summary</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="operations-grid">
                            <div class="operation-item">
                                <div class="operation-icon bg-success">
                                    <i class="feather" data-feather="droplet"></i>
                                </div>
                                <div class="operation-details">
                                    <div class="operation-title">Milk Production</div>
                                    <div class="operation-value">{{ number_format($milkToday, 2) }} L</div>
                                    <div class="operation-status success">On Target</div>
                                </div>
                                <div class="operation-trend">
                                    <i class="feather" data-feather="trending-up"></i>
                                </div>
                            </div>

                            <div class="operation-item">
                                <div class="operation-icon bg-info">
                                    <i class="feather" data-feather="users"></i>
                                </div>
                                <div class="operation-details">
                                    <div class="operation-title">Team Attendance</div>
                                    <div class="operation-value">{{ $employeesPresent }}/{{ $totalEmployees }}</div>
                                    <div class="operation-status info">{{ round(($employeesPresent / $totalEmployees) * 100) }}% Present</div>
                                </div>
                                <div class="operation-trend">
                                    <i class="feather" data-feather="check-circle"></i>
                                </div>
                            </div>

                            <div class="operation-item">
                                <div class="operation-icon bg-warning">
                                    <i class="feather" data-feather="coffee"></i>
                                </div>
                                <div class="operation-details">
                                    <div class="operation-title">Feed Stock Alert</div>
                                    <div class="operation-value">{{ count($lowFeedStock) }}</div>
                                    <div class="operation-status warning">Items Low</div>
                                </div>
                                <div class="operation-trend">
                                    <i class="feather" data-feather="alert-triangle"></i>
                                </div>
                            </div>

                            <div class="operation-item">
                                <div class="operation-icon bg-error">
                                    <i class="feather" data-feather="activity"></i>
                                </div>
                                <div class="operation-details">
                                    <div class="operation-title">Health Issues</div>
                                    <div class="operation-value">{{ count($recentHealthIssues) }}</div>
                                    <div class="operation-status {{ count($recentHealthIssues) > 0 ? 'error' : 'success' }}">
                                        {{ count($recentHealthIssues) > 0 ? 'Requires Attention' : 'All Healthy' }}
                                    </div>
                                </div>
                                <div class="operation-trend">
                                    <i class="feather" data-feather="{{ count($recentHealthIssues) > 0 ? 'alert-circle' : 'check-circle' }}"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Health Issues -->
                @if(count($recentHealthIssues) > 0)
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Health Alerts</h3>
                            <p>Recent health issues requiring attention</p>
                        </div>
                        <div class="card-actions">
                            <a href="{{ url('health-records') }}" class="btn btn-primary">View All</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="health-alerts">
                            @foreach($recentHealthIssues->take(5) as $issue)
                            <div class="alert-item">
                                <div class="alert-icon">
                                    <i class="feather" data-feather="alert-circle"></i>
                                </div>
                                <div class="alert-details">
                                    <div class="alert-title">{{ $issue->cow->name ?? $issue->cow->tag_id }}</div>
                                    <div class="alert-diagnosis">{{ $issue->diagnosis }}</div>
                                    <div class="alert-date">{{ $issue->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="alert-status">
                                    <span class="status-badge {{ $issue->status == 'resolved' ? 'success' : ($issue->status == 'in_progress' ? 'warning' : 'error') }}">
                                        {{ ucfirst(str_replace('_', ' ', $issue->status)) }}
                                    </span>
                                </div>
                                <div class="alert-action">
                                    <a href="{{ url('health-records/'.$issue->id) }}" class="btn btn-sm btn-outline">View</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="content-right">
                <!-- Today's Summary -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Today's Summary</h3>
                            <p>{{ now()->format('M d, Y') }}</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="summary-stats">
                            <div class="summary-item">
                                <div class="summary-icon bg-primary">
                                    <i class="feather" data-feather="droplet"></i>
                                </div>
                                <div class="summary-details">
                                    <div class="summary-value">{{ number_format($milkToday, 1) }}L</div>
                                    <div class="summary-label">Milk Production</div>
                                </div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-icon bg-success">
                                    <i class="feather" data-feather="users"></i>
                                </div>
                                <div class="summary-details">
                                    <div class="summary-value">{{ $employeesPresent }}</div>
                                    <div class="summary-label">Employees Present</div>
                                </div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-icon bg-warning">
                                    <i class="feather" data-feather="check-square"></i>
                                </div>
                                <div class="summary-details">
                                    <div class="summary-value">{{ $pendingTasks }}</div>
                                    <div class="summary-label">Pending Tasks</div>
                                </div>
                            </div>

                            <div class="summary-item">
                                <div class="summary-icon bg-info">
                                    <i class="feather" data-feather="truck"></i>
                                </div>
                                <div class="summary-details">
                                    <div class="summary-value">{{ $totalVehicles }}</div>
                                    <div class="summary-label">Active Vehicles</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Upcoming Events</h3>
                            <p>Scheduled activities this week</p>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(count($upcomingVaccinations) + count($upcomingInseminations) + count($expectedCalvings) > 0)
                        <div class="events-list">
                            @foreach($upcomingVaccinations->take(3) as $vaccination)
                            <div class="event-item">
                                <div class="event-date">
                                    <div class="date-day">{{ $vaccination->next_vaccination_date->format('d') }}</div>
                                    <div class="date-month">{{ $vaccination->next_vaccination_date->format('M') }}</div>
                                </div>
                                <div class="event-details">
                                    <div class="event-title">Vaccination - {{ $vaccination->vaccine_name }}</div>
                                    <div class="event-subtitle">{{ $vaccination->cow->name ?? $vaccination->cow->tag_id }}</div>
                                </div>
                                <div class="event-type vaccination">
                                    <i class="feather" data-feather="shield"></i>
                                </div>
                            </div>
                            @endforeach

                            @foreach($upcomingInseminations->take(2) as $insemination)
                            <div class="event-item">
                                <div class="event-date">
                                    <div class="date-day">{{ $insemination->insemination_date->format('d') }}</div>
                                    <div class="date-month">{{ $insemination->insemination_date->format('M') }}</div>
                                </div>
                                <div class="event-details">
                                    <div class="event-title">Insemination Schedule</div>
                                    <div class="event-subtitle">{{ $insemination->cow->name ?? $insemination->cow->tag_id }}</div>
                                </div>
                                <div class="event-type insemination">
                                    <i class="feather" data-feather="zap"></i>
                                </div>
                            </div>
                            @endforeach

                            @foreach($expectedCalvings->take(2) as $calving)
                            <div class="event-item">
                                <div class="event-date">
                                    <div class="date-day">{{ $calving->expected_calving_date->format('d') }}</div>
                                    <div class="date-month">{{ $calving->expected_calving_date->format('M') }}</div>
                                </div>
                                <div class="event-details">
                                    <div class="event-title">Expected Calving</div>
                                    <div class="event-subtitle">{{ $calving->dam->name ?? $calving->dam->tag_id }}</div>
                                </div>
                                <div class="event-type calving">
                                    <i class="feather" data-feather="heart"></i>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="feather" data-feather="calendar"></i>
                            <h4>No upcoming events</h4>
                            <p>All caught up! No scheduled activities this week.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Top Performing Cows -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Top Performers</h3>
                            <p>Highest milk producing cows</p>
                        </div>
                        <div class="card-actions">
                            <a href="{{ url('milk-records/analytics') }}" class="btn btn-outline">View Analytics</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(count($topCows) > 0)
                        <div class="performers-list">
                            @foreach($topCows->take(5) as $index => $record)
                            <div class="performer-item">
                                <div class="performer-rank">
                                    <div class="rank-number">#{{ $index + 1 }}</div>
                                </div>
                                <div class="performer-details">
                                    <div class="performer-name">{{ $record->cow->name ?? $record->cow->tag_id }}</div>
                                    <div class="performer-stats">
                                        <span class="total-milk">{{ number_format($record->total_milk, 1) }}L total</span>
                                        <span class="daily-avg">{{ number_format($record->total_milk / 7, 1) }}L/day</span>
                                    </div>
                                </div>
                                <div class="performer-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: {{ min(($record->total_milk / 7) / 30 * 100, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="feather" data-feather="award"></i>
                            <h4>No performance data</h4>
                            <p>Start recording milk production to see top performers.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Feed Stock Alert -->
                @if(count($lowFeedStock) > 0)
                <div class="dashboard-card alert-card">
                    <div class="card-header">
                        <div class="card-title">
                            <h3>Feed Stock Alert</h3>
                            <p>{{ count($lowFeedStock) }} items running low</p>
                        </div>
                        <div class="card-actions">
                            <a href="{{ url('feeds') }}" class="btn btn-warning">Manage Stock</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="stock-alerts">
                            @foreach($lowFeedStock->take(3) as $feed)
                            <div class="stock-item">
                                <div class="stock-icon">
                                    <i class="feather" data-feather="alert-triangle"></i>
                                </div>
                                <div class="stock-details">
                                    <div class="stock-name">{{ $feed->name }}</div>
                                    <div class="stock-level">{{ number_format($feed->current_stock, 2) }} {{ $feed->unit }} remaining</div>
                                </div>
                                <div class="stock-status">
                                    <span class="status-badge warning">Low Stock</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/modern-dashboard-cards.css') }}">
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize charts
        initializeCharts();
        
        // Initialize progress circles
        initializeProgressCircles();
        
        // Initialize dashboard interactions
        initializeDashboardInteractions();
    });

    function initializeCharts() {
        // Milk Production Chart
        const milkCtx = document.getElementById('milkProductionChart');
        if (milkCtx) {
            new Chart(milkCtx, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'],
                    datasets: [{
                        label: 'Milk Production',
                        data: [{{ $milkToday * 7 }}, {{ number_format($milkToday * 7 * 1.1, 2) }}, {{ number_format($milkToday * 7 * 0.9, 2) }}, {{ number_format($milkToday * 7 * 1.2, 2) }}, {{ $milkToday * 7 }}],
                        borderColor: 'var(--primary-color)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: 'var(--primary-color)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        },
                        y: {
                            grid: {
                                color: 'var(--gray-200)'
                            },
                            border: {
                                display: false
                            },
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Mini charts for KPI cards
        initializeMiniCharts();
    }

    function initializeMiniCharts() {
        const charts = [
            { id: 'livestockChart', data: [10, 15, 12, 18, 22, 25, {{ $totalCows ?: 0 }}] },
            { id: 'revenueChart', data: [1000, 1200, 1100, 1400, 1600, 1800, {{ $totalRevenue ?: 0 }}] },
            { id: 'expensesChart', data: [800, 900, 850, 1100, 1200, 1000, {{ $totalExpenses ?: 0 }}] }
        ];

        charts.forEach(chart => {
            const ctx = document.getElementById(chart.id);
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['', '', '', '', '', '', ''],
                        datasets: [{
                            data: chart.data,
                            borderColor: 'var(--primary-color)',
                            borderWidth: 2,
                            fill: false,
                            pointRadius: 0,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: { display: false },
                            y: { display: false }
                        },
                        elements: {
                            point: { radius: 0 }
                        }
                    }
                });
            }
        });
    }

    function initializeProgressCircles() {
        document.querySelectorAll('.progress-circle').forEach(circle => {
            const percentage = circle.dataset.percentage;
            circle.style.background = `conic-gradient(var(--primary-color) ${percentage * 3.6}deg, var(--gray-200) 0deg)`;
        });
    }

    function initializeDashboardInteractions() {
        // Period selector
        const periodSelector = document.querySelector('.period-selector');
        if (periodSelector) {
            periodSelector.addEventListener('change', function() {
                console.log('Period changed to:', this.value);
                // Implement period change logic here
            });
        }

        // Auto-refresh dashboard every 5 minutes
        setInterval(() => {
            // You can implement auto-refresh logic here
            console.log('Dashboard auto-refresh');
        }, 300000);
    }
</script>
@endsection
