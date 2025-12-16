@extends('layouts.professional-dashboard')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <div class="welcome-text">
                <h1>Welcome, {{ Auth::user()->name }}!</h1>
                <p>{{ now()->format('l, F d, Y') }} - KingSmart Farm Management System</p>
            </div>
            <div class="welcome-actions">
                <button class="btn btn-primary" id="refreshDataBtn">
                    <i class="fas fa-sync-alt me-2"></i>Refresh Data
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions-section mb-4">
        <h5 class="section-title">Quick Actions</h5>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-action-card">
                    <div class="action-icon bg-primary">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="action-content">
                        <h6>Add Employee</h6>
                        <a href="{{ url('employees/create') }}" class="btn btn-sm btn-outline-primary">Add Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-action-card">
                    <div class="action-icon bg-success">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="action-content">
                        <h6>Record Attendance</h6>
                        <a href="{{ url('employee-attendances/create') }}" class="btn btn-sm btn-outline-success">Record</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-action-card">
                    <div class="action-icon bg-warning">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="action-content">
                        <h6>Add Contribution</h6>
                        <a href="#" class="btn btn-sm btn-outline-warning">Add Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="quick-action-card">
                    <div class="action-icon bg-info">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div class="action-content">
                        <h6>Create Event</h6>
                        <a href="#" class="btn btn-sm btn-outline-info">Create</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-primary">
                <div class="stat-body">
                    <div class="stat-content">
                        <div class="stat-title">Total Livestock</div>
                        <div class="stat-number">{{ $totalCows ?? 138 }}</div>
                        <div class="stat-change">
                            <span class="change-indicator positive">+5%</span>
                            <span class="change-text">from last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-cow"></i>
                    </div>
                </div>
                <div class="stat-footer">
                    <a href="{{ url('cows') }}" class="view-all-link">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-success">
                <div class="stat-body">
                    <div class="stat-content">
                        <div class="stat-title">Total Employees</div>
                        <div class="stat-number">{{ $totalEmployees ?? 2 }}</div>
                        <div class="stat-change">
                            <span class="change-indicator positive">+3%</span>
                            <span class="change-text">from last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-footer">
                    <a href="{{ url('employees') }}" class="view-all-link">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-info">
                <div class="stat-body">
                    <div class="stat-content">
                        <div class="stat-title">Recent Visitors</div>
                        <div class="stat-number">0</div>
                        <div class="stat-change">
                            <span class="change-indicator neutral">+8%</span>
                            <span class="change-text">from last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                </div>
                <div class="stat-footer">
                    <a href="#" class="view-all-link">
                        View all <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-warning">
                <div class="stat-body">
                    <div class="stat-content">
                        <div class="stat-title">Current Balance</div>
                        <div class="stat-number">0</div>
                        <div class="stat-change">
                            <span class="change-indicator positive">+12%</span>
                            <span class="change-text">from last month</span>
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="stat-footer">
                    <a href="#" class="view-all-link">
                        View details <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="row">
        <!-- Financial Summary -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">Financial Summary</h5>
                    <div class="card-tools">
                        <select class="form-select form-select-sm" id="financialPeriod">
                            <option value="this_month">This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="this_year">This Year</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="financial-item">
                                <div class="financial-icon bg-success">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div class="financial-content">
                                    <h6>Contributions</h6>
                                    <h4>0</h4>
                                    <small class="text-success">+15% from last month</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="financial-item">
                                <div class="financial-icon bg-primary">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="financial-content">
                                    <h6>Payments</h6>
                                    <h4>0</h4>
                                    <small class="text-primary">+8% from last month</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="financial-item">
                                <div class="financial-icon bg-danger">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="financial-content">
                                    <h6>Expenses</h6>
                                    <h4>0</h4>
                                    <small class="text-danger">-2% from last month</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Production Chart -->
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Milk Production Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="productionChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Statistics -->
        <div class="col-lg-4">
            <!-- Membership Stats -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">Membership Stats</h5>
                    <div class="card-tools">
                        <a href="#" class="text-primary">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="membership-chart-container">
                        <canvas id="membershipChart" height="200"></canvas>
                    </div>
                    <div class="membership-legend mt-3">
                        <div class="legend-item">
                            <span class="legend-color bg-primary"></span>
                            <span class="legend-label">Active Cows</span>
                            <span class="legend-value">{{ $totalCows ?? 138 }}</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color bg-success"></span>
                            <span class="legend-label">Employees</span>
                            <span class="legend-value">{{ $totalEmployees ?? 2 }}</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color bg-warning"></span>
                            <span class="legend-label">Pending Tasks</span>
                            <span class="legend-value">{{ $pendingTasks ?? 0 }}</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color bg-info"></span>
                            <span class="legend-label">Health Issues</span>
                            <span class="legend-value">{{ count($recentHealthIssues ?? []) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Recent Activities</h5>
                </div>
                <div class="card-body">
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon bg-primary">
                                <i class="fas fa-cow"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New cow registered in the system</p>
                                <small class="activity-time">2 hours ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon bg-success">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Daily milk production recorded</p>
                                <small class="activity-time">4 hours ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon bg-warning">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New employee added to payroll</p>
                                <small class="activity-time">1 day ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon bg-info">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Vaccination schedule updated</p>
                                <small class="activity-time">2 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="card-title">Today's Overview</h5>
                </div>
                <div class="card-body">
                    <div class="quick-stats">
                        <div class="quick-stat-item">
                            <div class="stat-label">Milk Production</div>
                            <div class="stat-value">{{ number_format($milkToday ?? 0, 2) }}L</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="stat-label">Employees Present</div>
                            <div class="stat-value">{{ $employeesPresent ?? 0 }}/{{ $totalEmployees ?? 0 }}</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="stat-label">Health Alerts</div>
                            <div class="stat-value">{{ count($recentHealthIssues ?? []) }}</div>
                        </div>
                        <div class="quick-stat-item">
                            <div class="stat-label">Feed Stock Alerts</div>
                            <div class="stat-value">{{ count($lowFeedStock ?? []) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
    }
    
    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.1"><circle cx="30" cy="30" r="3"/><circle cx="10" cy="10" r="2"/><circle cx="50" cy="10" r="2"/><circle cx="10" cy="50" r="2"/><circle cx="50" cy="50" r="2"/></g></svg>');
        animation: float 8s ease-in-out infinite;
    }
    
    .welcome-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }
    
    .welcome-text h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .welcome-text p {
        margin: 0;
        opacity: 0.95;
        font-size: 1.1rem;
    }
    
    .welcome-actions .btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        color: white;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .welcome-actions .btn:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 2px;
    }
    
    .quick-action-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }
    
    .quick-action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, transparent 0%, rgba(102, 126, 234, 0.03) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .quick-action-card:hover::before {
        opacity: 1;
    }
    
    .quick-action-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-color: rgba(102, 126, 234, 0.2);
    }
    
    .action-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
    }
    
    .action-icon::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: inherit;
        border-radius: inherit;
        filter: blur(10px);
        opacity: 0.3;
        z-index: -1;
    }
    
    .action-icon i {
        font-size: 1.75rem;
        color: white;
    }
    
    .action-content h6 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: #2c3e50;
        font-size: 1.1rem;
    }
    
    .action-content .btn {
        font-weight: 600;
        border-radius: 10px;
        padding: 8px 20px;
        transition: all 0.3s ease;
        border-width: 2px;
    }
    
    .action-content .btn:hover {
        transform: translateY(-1px);
    }

    /* Enhanced responsive grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Loading skeleton animation */
    @keyframes skeleton-loading {
        0% { opacity: 1; }
        50% { opacity: 0.4; }
        100% { opacity: 1; }
    }
    
    .skeleton {
        animation: skeleton-loading 1.5s ease-in-out infinite;
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        border-radius: 8px;
    }

    /* Enhanced charts container */
    .chart-container {
        position: relative;
        background: rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 20px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Progress indicators */
    .progress-ring {
        transform: rotate(-90deg);
        width: 100px;
        height: 100px;
    }
    
    .progress-ring-circle {
        stroke: #e6e6e6;
        stroke-width: 8;
        fill: transparent;
        r: 40;
        cx: 50;
        cy: 50;
        stroke-dasharray: 251.2;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .progress-ring-circle.active {
        stroke: #667eea;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .welcome-banner {
            padding: 2rem;
            text-align: center;
        }
        
        .welcome-content {
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .welcome-text h1 {
            font-size: 1.75rem;
        }
        
        .quick-action-card {
            padding: 1.5rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .quick-actions-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
    }

    @media (max-width: 576px) {
        .welcome-banner {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .quick-action-card {
            padding: 1.25rem;
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
        }
        
        .action-icon i {
            font-size: 1.5rem;
        }
        
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Production Chart
        const productionCtx = document.getElementById('productionChart').getContext('2d');
        new Chart(productionCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Milk Production (L)',
                    data: [120, 135, 140, 125, 150, 145, 160],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6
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
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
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

        // Membership Donut Chart
        const membershipCtx = document.getElementById('membershipChart').getContext('2d');
        const totalCows = 138;
        const totalEmployees = 2;
        const pendingTasks = 0;
        const healthIssues = 0;
        
        new Chart(membershipCtx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [totalCows, totalEmployees, pendingTasks, healthIssues],
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Refresh Data Button
        document.getElementById('refreshDataBtn').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...';
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-sync-alt me-2"></i>Refresh Data';
                window.location.reload();
            }, 2000);
        });
    });
</script>
@endsection
