@extends('layouts.enhanced-responsive-dashboard')

@section('title', 'Enhanced Dashboard')

@section('page_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title mb-2">Enhanced Farm Dashboard</h1>
            <p class="page-subtitle">Advanced responsive design with modern components and animations</p>
        </div>
        <div class="page-actions">
            <button class="btn-modern primary" onclick="dashboard.showToast('success', 'Welcome to the enhanced dashboard!')">
                <i class="fas fa-rocket"></i>
                Test Toast
            </button>
            <button class="btn-modern outline" data-bs-toggle="modal" data-bs-target="#demoModal">
                <i class="fas fa-cog"></i>
                Settings
            </button>
        </div>
    </div>
@endsection

@section('breadcrumbs')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Enhanced Dashboard</li>
        </ol>
    </nav>
@endsection

@section('content')
<div class="dashboard-grid">
    <!-- Enhanced Metrics Row -->
    <div class="row g-4 mb-6" data-animate="slideUp">
        <div class="col-lg-3 col-md-6">
            <div class="metric-card variant-primary">
                <div class="metric-header">
                    <div class="metric-icon">
                        <i class="fas fa-cow"></i>
                    </div>
                </div>
                <div class="metric-value">{{ $totalCows ?? 152 }}</div>
                <div class="metric-label">Total Cattle</div>
                <div class="metric-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+8.3%</span>
                    <small>vs last month</small>
                </div>
                <div class="progress-bar-modern mt-3">
                    <div class="progress-fill" data-progress="75" style="width: 75%;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="metric-card variant-success">
                <div class="metric-header">
                    <div class="metric-icon success">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                </div>
                <div class="metric-value">{{ $dailyMilkProduction ?? '1,248' }}L</div>
                <div class="metric-label">Daily Milk Production</div>
                <div class="metric-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+12.5%</span>
                    <small>vs yesterday</small>
                </div>
                <div class="progress-bar-modern mt-3">
                    <div class="progress-fill success" data-progress="88" style="width: 88%;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="metric-card variant-warning">
                <div class="metric-header">
                    <div class="metric-icon warning">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                </div>
                <div class="metric-value">{{ $healthAlerts ?? 7 }}</div>
                <div class="metric-label">Health Alerts</div>
                <div class="metric-change negative">
                    <i class="fas fa-arrow-down"></i>
                    <span>-15.2%</span>
                    <small>vs last week</small>
                </div>
                <div class="progress-bar-modern mt-3">
                    <div class="progress-fill warning" data-progress="35" style="width: 35%;"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="metric-card variant-info">
                <div class="metric-header">
                    <div class="metric-icon info">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="metric-value">${{ number_format($monthlyRevenue ?? 45620) }}</div>
                <div class="metric-label">Monthly Revenue</div>
                <div class="metric-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>+22.1%</span>
                    <small>vs last month</small>
                </div>
                <div class="progress-bar-modern mt-3">
                    <div class="progress-fill info" data-progress="92" style="width: 92%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics Row -->
    <div class="row g-4 mb-6" data-animate="fadeIn">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Milk Production Trends
                    </h5>
                    <div class="card-actions">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary active">7D</button>
                            <button type="button" class="btn btn-outline-secondary">30D</button>
                            <button type="button" class="btn btn-outline-secondary">90D</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="milkProductionChart" data-chart="chartjs" 
                            data-chart-type="line" 
                            data-chart-data='{
                                "labels": ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
                                "datasets": [{
                                    "label": "Milk Production (L)",
                                    "data": [1200, 1350, 1180, 1420, 1380, 1250, 1320],
                                    "borderColor": "rgb(37, 99, 235)",
                                    "backgroundColor": "rgba(37, 99, 235, 0.1)",
                                    "tension": 0.4,
                                    "fill": true
                                }]
                            }' 
                            height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dashboard-card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Cattle Distribution
                    </h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="cattleDistribution" data-chart="chartjs" 
                            data-chart-type="doughnut"
                            data-chart-data='{
                                "labels": ["Dairy Cows", "Bulls", "Calves", "Heifers"],
                                "datasets": [{
                                    "data": [85, 12, 28, 27],
                                    "backgroundColor": [
                                        "rgb(16, 185, 129)",
                                        "rgb(59, 130, 246)", 
                                        "rgb(245, 158, 11)",
                                        "rgb(139, 92, 246)"
                                    ],
                                    "borderWidth": 3,
                                    "borderColor": "#fff"
                                }]
                            }'
                            height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Table and Quick Actions -->
    <div class="row g-4 mb-6" data-animate="slideLeft">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list text-info me-2"></i>
                        Recent Activities
                    </h5>
                    <div class="card-actions">
                        <input type="text" class="form-control-modern form-control-sm" placeholder="Search activities..." style="width: 200px;">
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th data-sortable>Activity</th>
                                <th data-sortable>Animal ID</th>
                                <th data-sortable>Status</th>
                                <th data-sortable>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon text-success me-3">
                                            <i class="fas fa-syringe"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Vaccination</div>
                                            <small class="text-muted">Annual vaccination completed</small>
                                        </div>
                                    </div>
                                </td>
                                <td>COW-001</td>
                                <td><span class="status-badge success">Completed</span></td>
                                <td>2 hours ago</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye"></i> View</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon text-primary me-3">
                                            <i class="fas fa-weight"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Weight Recording</div>
                                            <small class="text-muted">Monthly weight check</small>
                                        </div>
                                    </div>
                                </td>
                                <td>COW-045</td>
                                <td><span class="status-badge info">In Progress</span></td>
                                <td>1 day ago</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye"></i> View</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon text-warning me-3">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Health Alert</div>
                                            <small class="text-muted">Temperature abnormality detected</small>
                                        </div>
                                    </div>
                                </td>
                                <td>COW-023</td>
                                <td><span class="status-badge warning">Pending</span></td>
                                <td>2 days ago</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye"></i> View</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dashboard-card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="quick-actions-list">
                        <a href="{{ url('cows/create') }}" class="quick-action-item-vertical" data-clickable="true">
                            <div class="quick-action-icon text-primary">
                                <i class="fas fa-cow"></i>
                            </div>
                            <div class="quick-action-content">
                                <div class="quick-action-title">Add New Cow</div>
                                <div class="quick-action-description">Register a new animal</div>
                            </div>
                            <i class="fas fa-chevron-right quick-action-arrow"></i>
                        </a>

                        <a href="{{ url('milk-records/create') }}" class="quick-action-item-vertical" data-clickable="true">
                            <div class="quick-action-icon text-success">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            <div class="quick-action-content">
                                <div class="quick-action-title">Record Milk Production</div>
                                <div class="quick-action-description">Add daily milk records</div>
                            </div>
                            <i class="fas fa-chevron-right quick-action-arrow"></i>
                        </a>

                        <a href="{{ url('health-records/create') }}" class="quick-action-item-vertical" data-clickable="true">
                            <div class="quick-action-icon text-danger">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="quick-action-content">
                                <div class="quick-action-title">Health Check</div>
                                <div class="quick-action-description">Schedule health examination</div>
                            </div>
                            <i class="fas fa-chevron-right quick-action-arrow"></i>
                        </a>

                        <a href="{{ url('reports/farm') }}" class="quick-action-item-vertical" data-clickable="true">
                            <div class="quick-action-icon text-info">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div class="quick-action-content">
                                <div class="quick-action-title">Generate Report</div>
                                <div class="quick-action-description">View analytics and reports</div>
                            </div>
                            <i class="fas fa-chevron-right quick-action-arrow"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Component Showcase Row -->
    <div class="row g-4 mb-6" data-animate="slideRight">
        <div class="col-lg-6">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-palette text-purple me-2"></i>
                        Component Showcase
                    </h5>
                </div>
                <div class="card-body">
                    <div class="component-demo">
                        <!-- Button Showcase -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Enhanced Buttons</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn-modern primary">Primary</button>
                                <button class="btn-modern success">Success</button>
                                <button class="btn-modern warning">Warning</button>
                                <button class="btn-modern danger">Danger</button>
                                <button class="btn-modern outline">Outline</button>
                                <button class="btn-modern ghost">Ghost</button>
                            </div>
                        </div>

                        <!-- Form Showcase -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3">Enhanced Forms</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="input-group-modern">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" class="form-control-modern" placeholder="Enter name..." required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group-modern">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" class="form-control-modern" placeholder="Enter email..." required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badges -->
                        <div>
                            <h6 class="fw-semibold mb-3">Status Badges</h6>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="status-badge success">Active</span>
                                <span class="status-badge warning">Pending</span>
                                <span class="status-badge danger">Critical</span>
                                <span class="status-badge info">Processing</span>
                                <span class="status-badge neutral">Inactive</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card card-glass">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-magic text-cyan me-2"></i>
                        Glass Morphism Card
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">This card demonstrates the glass morphism effect with backdrop blur and transparency.</p>
                    
                    <div class="skeleton-demo mb-4">
                        <h6 class="fw-semibold mb-3">Loading States</h6>
                        <div class="skeleton text mb-2"></div>
                        <div class="skeleton text mb-2" style="width: 80%;"></div>
                        <div class="skeleton text mb-3" style="width: 60%;"></div>
                        <div class="skeleton button"></div>
                    </div>

                    <div class="tooltip-demo">
                        <h6 class="fw-semibold mb-3">Interactive Elements</h6>
                        <button class="btn-modern primary" data-tooltip="This is a tooltip!" onclick="dashboard.showToast('info', 'Button clicked!')">
                            <i class="fas fa-info-circle"></i>
                            Hover for Tooltip
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Demo Modal -->
<div class="modal fade" id="demoModal" tabindex="-1" aria-labelledby="demoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="demoModalLabel">
                    <i class="fas fa-cog me-2"></i>
                    Dashboard Settings
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="settings-grid">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h6 class="setting-title">Dark Mode</h6>
                            <p class="setting-description">Toggle between light and dark themes</p>
                        </div>
                        <div class="setting-control">
                            <button class="btn-modern outline" onclick="dashboard.toggleTheme()">
                                <i class="fas fa-moon"></i>
                                Toggle Theme
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6 class="setting-title">Notifications</h6>
                            <p class="setting-description">Manage your notification preferences</p>
                        </div>
                        <div class="setting-control">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="notificationSwitch" checked>
                                <label class="form-check-label" for="notificationSwitch">
                                    Enable notifications
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6 class="setting-title">Auto-save</h6>
                            <p class="setting-description">Automatically save your work</p>
                        </div>
                        <div class="setting-control">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="autosaveSwitch" checked>
                                <label class="form-check-label" for="autosaveSwitch">
                                    Enable auto-save
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modern ghost" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-modern primary" onclick="dashboard.showToast('success', 'Settings saved successfully!')">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
/* Additional styles for the demo dashboard */
.dashboard-grid {
    animation: dashboardLoad 0.8s ease-out;
}

@keyframes dashboardLoad {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.quick-actions-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.quick-action-item-vertical {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 1px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    text-decoration: none;
    color: var(--color-gray-800);
    transition: var(--transition-all);
    background: var(--color-white);
}

.quick-action-item-vertical:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--color-primary-300);
    color: var(--color-gray-800);
    text-decoration: none;
}

.quick-action-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: var(--radius-lg);
    background: var(--color-gray-50);
    margin-right: 1rem;
    font-size: 1.25rem;
}

.quick-action-content {
    flex: 1;
    min-width: 0;
}

.quick-action-title {
    font-weight: 600;
    font-size: var(--font-size-sm);
    color: var(--color-gray-900);
    margin-bottom: 0.25rem;
}

.quick-action-description {
    font-size: var(--font-size-xs);
    color: var(--color-gray-600);
}

.quick-action-arrow {
    color: var(--color-gray-400);
    font-size: var(--font-size-sm);
    margin-left: 1rem;
    transition: var(--transition-transform);
}

.quick-action-item-vertical:hover .quick-action-arrow {
    transform: translateX(4px);
    color: var(--color-primary-600);
}

.activity-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: var(--radius-md);
    background: var(--color-gray-50);
}

.component-demo > div {
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--color-gray-100);
}

.component-demo > div:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.skeleton-demo .skeleton {
    margin-bottom: 0.5rem;
}

.settings-grid {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.setting-item {
    display: flex;
    justify-content: between;
    align-items: flex-start;
    padding: 1rem;
    border: 1px solid var(--color-gray-200);
    border-radius: var(--radius-lg);
    background: var(--color-gray-25);
}

.setting-info {
    flex: 1;
    margin-right: 1rem;
}

.setting-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: var(--color-gray-900);
}

.setting-description {
    font-size: var(--font-size-sm);
    color: var(--color-gray-600);
    margin: 0;
}

.setting-control {
    flex-shrink: 0;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--color-gray-900);
}

.page-subtitle {
    font-size: 1.125rem;
    color: var(--color-gray-600);
    margin: 0;
}

.page-actions {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.card-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

@media (max-width: 768px) {
    .page-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
    }
    
    .quick-action-item-vertical {
        padding: 0.75rem;
    }
    
    .quick-action-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .setting-item {
        flex-direction: column;
        gap: 1rem;
    }
    
    .setting-info {
        margin-right: 0;
    }
}
</style>
@endsection

@section('js')
<script>
// Enhanced dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize global dashboard reference
    window.dashboard = new EnhancedResponsiveDashboard();
    
    // Demo interactions
    const notificationSwitch = document.getElementById('notificationSwitch');
    const autosaveSwitch = document.getElementById('autosaveSwitch');
    
    if (notificationSwitch) {
        notificationSwitch.addEventListener('change', function() {
            const message = this.checked ? 
                'Notifications enabled successfully!' : 
                'Notifications disabled';
            dashboard.showToast('info', message);
        });
    }
    
    if (autosaveSwitch) {
        autosaveSwitch.addEventListener('change', function() {
            const message = this.checked ? 
                'Auto-save enabled' : 
                'Auto-save disabled';
            dashboard.showToast('info', message);
        });
    }
    
    // Demo chart interactions
    const chartButtons = document.querySelectorAll('.btn-group .btn');
    chartButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from siblings
            this.parentElement.querySelectorAll('.btn').forEach(btn => {
                btn.classList.remove('active');
            });
            // Add active class to clicked button
            this.classList.add('active');
            
            // Show toast with selected time period
            const period = this.textContent;
            dashboard.showToast('info', `Chart updated to show ${period} data`);
        });
    });
    
    // Create scroll to top button
    dashboard.createScrollToTop();
    
    console.log('Enhanced dashboard loaded successfully!');
});
</script>
@endsection
