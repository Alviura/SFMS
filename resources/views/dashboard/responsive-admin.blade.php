@extends('layouts.responsive-dashboard')

@section('title', 'Dashboard')

@section('breadcrumbs')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
</nav>
@endsection

@section('page_header')
<div class="page-title">
    <h1 class="page-title-text">Farm Overview</h1>
    <p class="page-subtitle">Monitor and manage your farm operations</p>
</div>
<div class="page-actions">
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-download"></i> Export Report
        </button>
        <button type="button" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Quick Add
        </button>
    </div>
</div>
@endsection

@section('content')
<!-- Dashboard Stats Cards -->
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-card-icon">
            <i class="fas fa-cow"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $totalCows ?? 245 }}</div>
            <div class="stat-card-label">Total Cattle</div>
            <div class="stat-card-change positive">
                <i class="fas fa-arrow-up"></i> +12 this month
            </div>
        </div>
    </div>

    <div class="stat-card success">
        <div class="stat-card-icon">
            <i class="fas fa-fill-drip"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $todayMilk ?? '1,247L' }}</div>
            <div class="stat-card-label">Today's Milk</div>
            <div class="stat-card-change positive">
                <i class="fas fa-arrow-up"></i> +5.2% from yesterday
            </div>
        </div>
    </div>

    <div class="stat-card warning">
        <div class="stat-card-icon">
            <i class="fas fa-heartbeat"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $healthAlerts ?? 8 }}</div>
            <div class="stat-card-label">Health Alerts</div>
            <div class="stat-card-change negative">
                <i class="fas fa-arrow-down"></i> -3 from last week
            </div>
        </div>
    </div>

    <div class="stat-card info">
        <div class="stat-card-icon">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $feedStock ?? '85%' }}</div>
            <div class="stat-card-label">Feed Stock</div>
            <div class="stat-card-change neutral">
                <i class="fas fa-minus"></i> Stable
            </div>
        </div>
    </div>

    <div class="stat-card danger">
        <div class="stat-card-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $criticalTasks ?? 5 }}</div>
            <div class="stat-card-label">Critical Tasks</div>
            <div class="stat-card-change negative">
                <i class="fas fa-arrow-up"></i> +2 urgent
            </div>
        </div>
    </div>

    <div class="stat-card secondary">
        <div class="stat-card-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-card-content">
            <div class="stat-card-value">{{ $activeEmployees ?? 24 }}</div>
            <div class="stat-card-label">Active Staff</div>
            <div class="stat-card-change positive">
                <i class="fas fa-check"></i> All present
            </div>
        </div>
    </div>
</div>

<!-- Main Dashboard Grid -->
<div class="dashboard-grid">
    <!-- Milk Production Chart -->
    <div class="dashboard-card span-2">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-chart-line"></i>
                <span>Milk Production Trend</span>
            </div>
            <div class="card-actions">
                <select class="form-select form-select-sm">
                    <option>Last 7 days</option>
                    <option>Last 30 days</option>
                    <option>Last 3 months</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <canvas id="milkProductionChart" height="300"></canvas>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-clock"></i>
                <span>Recent Activities</span>
            </div>
            <a href="#" class="card-link">View All</a>
        </div>
        <div class="card-body p-0">
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon success">
                        <i class="fas fa-cow"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">New cow registered</div>
                        <div class="activity-meta">Holstein #247 • 2 minutes ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon info">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Vaccination completed</div>
                        <div class="activity-meta">5 cattle vaccinated • 1 hour ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon warning">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Temperature alert</div>
                        <div class="activity-meta">Cow #123 fever detected • 2 hours ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon primary">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Milk collection</div>
                        <div class="activity-meta">Morning batch: 1,247L • 3 hours ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Health Status Overview -->
    <div class="dashboard-card span-2">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-heart"></i>
                <span>Health Status Overview</span>
            </div>
            <div class="card-actions">
                <button class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-plus"></i> Add Record
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="health-overview">
                <div class="health-stat">
                    <div class="health-circle healthy">
                        <div class="health-number">92%</div>
                    </div>
                    <div class="health-label">Healthy</div>
                    <div class="health-count">225 cattle</div>
                </div>
                <div class="health-stat">
                    <div class="health-circle monitoring">
                        <div class="health-number">5%</div>
                    </div>
                    <div class="health-label">Monitoring</div>
                    <div class="health-count">12 cattle</div>
                </div>
                <div class="health-stat">
                    <div class="health-circle sick">
                        <div class="health-number">3%</div>
                    </div>
                    <div class="health-label">Sick</div>
                    <div class="health-count">8 cattle</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-bolt"></i>
                <span>Quick Actions</span>
            </div>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="{{ url('cows/create') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span>Add Cow</span>
                </a>
                <a href="{{ url('milk-records/create') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                    <span>Record Milk</span>
                </a>
                <a href="{{ url('health-records/create') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <span>Health Check</span>
                </a>
                <a href="{{ url('feeding-records/create') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <span>Feed Record</span>
                </a>
                <a href="{{ url('employees') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span>Manage Staff</span>
                </a>
                <a href="{{ url('reports/farm') }}" class="quick-action">
                    <div class="quick-action-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <span>Generate Report</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Weather Widget -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-cloud-sun"></i>
                <span>Weather Conditions</span>
            </div>
        </div>
        <div class="card-body text-center">
            <div class="weather-widget">
                <div class="weather-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <div class="weather-temp">28°C</div>
                <div class="weather-desc">Sunny</div>
                <div class="weather-details">
                    <div class="weather-detail">
                        <span class="label">Humidity:</span>
                        <span class="value">65%</span>
                    </div>
                    <div class="weather-detail">
                        <span class="label">Wind:</span>
                        <span class="value">12 km/h</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feed Inventory -->
    <div class="dashboard-card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-warehouse"></i>
                <span>Feed Inventory</span>
            </div>
            <a href="{{ url('feeds') }}" class="card-link">Manage</a>
        </div>
        <div class="card-body">
            <div class="inventory-list">
                <div class="inventory-item">
                    <div class="inventory-info">
                        <div class="inventory-name">Hay Silage</div>
                        <div class="inventory-status high">High Stock</div>
                    </div>
                    <div class="inventory-progress">
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                        <span class="progress-text">85%</span>
                    </div>
                </div>
                <div class="inventory-item">
                    <div class="inventory-info">
                        <div class="inventory-name">Corn Feed</div>
                        <div class="inventory-status medium">Medium Stock</div>
                    </div>
                    <div class="inventory-progress">
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 45%"></div>
                        </div>
                        <span class="progress-text">45%</span>
                    </div>
                </div>
                <div class="inventory-item">
                    <div class="inventory-info">
                        <div class="inventory-name">Protein Mix</div>
                        <div class="inventory-status low">Low Stock</div>
                    </div>
                    <div class="inventory-progress">
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: 15%"></div>
                        </div>
                        <span class="progress-text">15%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
/* Dashboard-specific styles */
.page-title-text {
    font-size: 2rem;
    font-weight: 700;
    color: var(--color-gray-800);
    margin: 0;
}

.page-subtitle {
    color: var(--color-gray-600);
    margin: var(--space-2) 0 0;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-4);
    margin-bottom: var(--space-6);
}

.stat-card {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    padding: var(--space-5);
    box-shadow: var(--shadow);
    border: 1px solid var(--color-gray-200);
    transition: var(--transition-fast);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.stat-card.primary::before { background: var(--color-primary); }
.stat-card.success::before { background: var(--color-success); }
.stat-card.warning::before { background: var(--color-warning); }
.stat-card.info::before { background: var(--color-info); }
.stat-card.danger::before { background: var(--color-danger); }
.stat-card.secondary::before { background: var(--color-secondary); }

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.stat-card-icon {
    font-size: 2rem;
    margin-bottom: var(--space-3);
    opacity: 0.8;
}

.stat-card.primary .stat-card-icon { color: var(--color-primary); }
.stat-card.success .stat-card-icon { color: var(--color-success); }
.stat-card.warning .stat-card-icon { color: var(--color-warning); }
.stat-card.info .stat-card-icon { color: var(--color-info); }
.stat-card.danger .stat-card-icon { color: var(--color-danger); }
.stat-card.secondary .stat-card-icon { color: var(--color-secondary); }

.stat-card-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--color-gray-800);
    margin-bottom: var(--space-1);
}

.stat-card-label {
    font-size: var(--font-size-sm);
    color: var(--color-gray-600);
    margin-bottom: var(--space-2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.stat-card-change {
    font-size: var(--font-size-xs);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: var(--space-1);
}

.stat-card-change.positive { color: var(--color-success); }
.stat-card-change.negative { color: var(--color-danger); }
.stat-card-change.neutral { color: var(--color-gray-500); }

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--space-4);
    margin-bottom: var(--space-6);
}

.dashboard-card {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow);
    border: 1px solid var(--color-gray-200);
    overflow: hidden;
    transition: var(--transition-fast);
}

.dashboard-card.span-2 {
    grid-column: span 2;
}

.dashboard-card:hover {
    box-shadow: var(--shadow-lg);
}

.card-header {
    padding: var(--space-4);
    border-bottom: 1px solid var(--color-gray-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--color-gray-50);
}

.card-title {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    font-weight: 600;
    color: var(--color-gray-800);
}

.card-body {
    padding: var(--space-4);
}

/* Activity List */
.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: var(--space-3);
    padding: var(--space-3);
    border-bottom: 1px solid var(--color-gray-100);
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.activity-icon.success { background: var(--color-success-lighter); color: var(--color-success); }
.activity-icon.info { background: var(--color-info-lighter); color: var(--color-info); }
.activity-icon.warning { background: var(--color-warning-lighter); color: var(--color-warning); }
.activity-icon.primary { background: var(--color-primary-lighter); color: var(--color-primary); }

.activity-title {
    font-weight: 600;
    color: var(--color-gray-800);
    margin-bottom: var(--space-1);
}

.activity-meta {
    font-size: var(--font-size-xs);
    color: var(--color-gray-500);
}

/* Health Overview */
.health-overview {
    display: flex;
    justify-content: space-around;
    text-align: center;
}

.health-circle {
    width: 80px;
    height: 80px;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: var(--space-2);
    border: 4px solid;
}

.health-circle.healthy { 
    border-color: var(--color-success);
    background: var(--color-success-lighter);
}

.health-circle.monitoring { 
    border-color: var(--color-warning);
    background: var(--color-warning-lighter);
}

.health-circle.sick { 
    border-color: var(--color-danger);
    background: var(--color-danger-lighter);
}

.health-number {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--color-gray-800);
}

.health-label {
    font-weight: 600;
    margin-bottom: var(--space-1);
}

.health-count {
    font-size: var(--font-size-xs);
    color: var(--color-gray-500);
}

/* Quick Actions */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: var(--space-3);
}

.quick-action {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: var(--space-3);
    border-radius: var(--radius-lg);
    text-decoration: none;
    color: var(--color-gray-600);
    transition: var(--transition-fast);
    border: 2px solid var(--color-gray-100);
}

.quick-action:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    transform: translateY(-2px);
}

.quick-action-icon {
    font-size: 1.5rem;
    margin-bottom: var(--space-2);
}

/* Weather Widget */
.weather-widget {
    text-align: center;
}

.weather-icon {
    font-size: 3rem;
    color: var(--color-warning);
    margin-bottom: var(--space-2);
}

.weather-temp {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: var(--space-1);
}

.weather-desc {
    color: var(--color-gray-600);
    margin-bottom: var(--space-3);
}

.weather-details {
    display: flex;
    justify-content: space-between;
}

.weather-detail {
    display: flex;
    flex-direction: column;
    gap: var(--space-1);
}

.weather-detail .label {
    font-size: var(--font-size-xs);
    color: var(--color-gray-500);
}

.weather-detail .value {
    font-weight: 600;
}

/* Inventory */
.inventory-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: var(--space-3);
}

.inventory-info {
    flex: 1;
}

.inventory-name {
    font-weight: 600;
    margin-bottom: var(--space-1);
}

.inventory-status {
    font-size: var(--font-size-xs);
    padding: var(--space-1) var(--space-2);
    border-radius: var(--radius-sm);
    text-transform: uppercase;
    font-weight: 600;
}

.inventory-status.high {
    background: var(--color-success-lighter);
    color: var(--color-success);
}

.inventory-status.medium {
    background: var(--color-warning-lighter);
    color: var(--color-warning);
}

.inventory-status.low {
    background: var(--color-danger-lighter);
    color: var(--color-danger);
}

.inventory-progress {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    min-width: 120px;
}

.progress {
    flex: 1;
    height: 6px;
    background: var(--color-gray-200);
    border-radius: var(--radius-full);
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    transition: width 0.3s ease;
}

.progress-text {
    font-size: var(--font-size-xs);
    font-weight: 600;
    min-width: 30px;
    text-align: right;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: var(--space-3);
    }
    
    .dashboard-grid {
        grid-template-columns: 1fr;
        gap: var(--space-3);
    }
    
    .dashboard-card.span-2 {
        grid-column: span 1;
    }
    
    .page-title-text {
        font-size: 1.5rem;
    }
    
    .health-overview {
        flex-direction: column;
        gap: var(--space-4);
    }
    
    .quick-actions {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endsection

@section('js')
<script>
// Initialize dashboard charts and interactions
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Milk Production Chart
    const ctx = document.getElementById('milkProductionChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Milk Production (L)',
                    data: [1200, 1350, 1180, 1420, 1380, 1247, 1290],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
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
                        beginAtZero: false,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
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
    
    // Auto-refresh stats every 5 minutes
    setInterval(() => {
        if (window.refreshStats) {
            window.refreshStats();
        }
    }, 300000);
});
</script>
@endsection
