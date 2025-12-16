@extends('layouts.modern-admin')

@section('content')
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Integrated Dashboard</h1>
        <p class="text-muted">Comprehensive overview of farming operations</p>
    </div>
    <div>
        <button class="btn btn-outline-primary me-2">
            <i class="fas fa-download me-2"></i>Export Report
        </button>
        <button class="btn btn-primary">
            <i class="fas fa-sync-alt me-2"></i>Refresh Data
        </button>
    </div>
</div>

<!-- Statistics Cards Row -->
<div class="row mb-4">
    <!-- Poultry Statistics -->
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-card-icon bg-blue">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="stat-card-title">Total Farms</div>
            <div class="stat-card-value">{{ $poultryFarms }}</div>
            <div class="stat-card-footer">
                <i class="fas fa-arrow-up text-success"></i>
                Poultry Operations
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-card-icon bg-green">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-card-title">Active Batches</div>
            <div class="stat-card-value">{{ $activeBatches }}</div>
            <div class="stat-card-footer">
                {{ number_format($totalBirds) }} Total Birds
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-card-icon bg-orange">
                <i class="fas fa-egg"></i>
            </div>
            <div class="stat-card-title">Eggs Today</div>
            <div class="stat-card-value">{{ number_format($eggsToday) }}</div>
            <div class="stat-card-footer">
                <i class="fas fa-arrow-up text-success"></i>
                Daily Production
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-card-icon bg-purple">
                <i class="fas fa-cow"></i>
            </div>
            <div class="stat-card-title">Dairy Cows</div>
            <div class="stat-card-value">{{ $totalCows }}</div>
            <div class="stat-card-footer">
                {{ number_format($milkToday) }}L Milk Today
            </div>
        </div>
    </div>
</div>

<!-- Financial Overview Section -->
<div class="section-card">
    <div class="section-title">
        <i class="fas fa-chart-line me-2"></i>
        Financial Overview - Current Month
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="text-center p-3" style="border-right: 1px solid #e2e8f0;">
                <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem;">DAIRY REVENUE</div>
                <div style="color: #48bb78; font-size: 1.75rem; font-weight: 700;">
                    KSh {{ number_format($dairyRevenue, 2) }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-3" style="border-right: 1px solid #e2e8f0;">
                <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem;">POULTRY REVENUE</div>
                <div style="color: #667eea; font-size: 1.75rem; font-weight: 700;">
                    KSh {{ number_format($poultryRevenue, 2) }}
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-3">
                <div style="color: #718096; font-size: 0.875rem; margin-bottom: 0.5rem;">NET PROFIT</div>
                <div style="color: {{ $netProfit >= 0 ? '#48bb78' : '#f56565' }}; font-size: 1.75rem; font-weight: 700;">
                    KSh {{ number_format($netProfit, 2) }}
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="text-center p-3">
                <div style="color: #718096; font-size: 0.875rem;">Total Revenue: <strong>KSh {{ number_format($totalRevenue, 2) }}</strong></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-3">
                <div style="color: #718096; font-size: 0.875rem;">Total Expenses: <strong>KSh {{ number_format($totalExpenses, 2) }}</strong></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="text-center p-3">
                <div style="color: #718096; font-size: 0.875rem;">Profit Margin: <strong>{{ $totalRevenue > 0 ? number_format(($netProfit / $totalRevenue) * 100, 1) : 0 }}%</strong></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Production Chart -->
    <div class="col-md-8 mb-4">
        <div class="chart-container">
            <h5 class="mb-3">Production Trends (Last 7 Days)</h5>
            <canvas id="productionChart" height="80"></canvas>
        </div>
    </div>
    
    <!-- System Alerts -->
    <div class="col-md-4 mb-4">
        <div class="section-card">
            <div class="section-title">System Alerts</div>
            @forelse($systemAlerts as $alert)
                <div class="alert-item alert-{{ $alert['type'] }}">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-{{ $alert['icon'] }} me-3 mt-1"></i>
                        <div class="flex-grow-1">
                            <strong>{{ ucfirst($alert['system']) }}</strong>
                            <p class="mb-0">{{ $alert['message'] }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-check-circle fa-3x mb-3"></i>
                    <p>No alerts at this time</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="section-card">
            <div class="section-title">Employee Status</div>
            <div class="row text-center">
                <div class="col-6">
                    <div class="mb-2" style="font-size: 2rem; color: #48bb78;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div style="color: #718096; font-size: 0.875rem;">Total Employees</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ $totalEmployees }}</div>
                </div>
                <div class="col-6">
                    <div class="mb-2" style="font-size: 2rem; color: #4299e1;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div style="color: #718096; font-size: 0.875rem;">Present Today</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ $employeesPresent }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="section-card">
            <div class="section-title">Asset Status</div>
            <div class="row text-center">
                <div class="col-6">
                    <div class="mb-2" style="font-size: 2rem; color: #667eea;">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div style="color: #718096; font-size: 0.875rem;">Total Vehicles</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ $totalVehicles }}</div>
                </div>
                <div class="col-6">
                    <div class="mb-2" style="font-size: 2rem; color: #48bb78;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div style="color: #718096; font-size: 0.875rem;">Active Vehicles</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ $activeVehicles }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="section-card">
    <div class="section-title">Recent Activity</div>
    <table class="modern-table">
        <thead>
            <tr>
                <th>Action</th>
                <th>System</th>
                <th>Details</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><i class="fas fa-egg text-warning me-2"></i>Egg Collection</td>
                <td><span class="badge bg-info">Poultry</span></td>
                <td>Batch #P2024-001: 1,250 eggs collected</td>
                <td>2 hours ago</td>
            </tr>
            <tr>
                <td><i class="fas fa-glass-whiskey text-primary me-2"></i>Milk Production</td>
                <td><span class="badge bg-success">Dairy</span></td>
                <td>Morning session: 450L recorded</td>
                <td>3 hours ago</td>
            </tr>
            <tr>
                <td><i class="fas fa-file-invoice-dollar text-success me-2"></i>Invoice Created</td>
                <td><span class="badge bg-info">Poultry</span></td>
                <td>Invoice #INV-2024-0089: KSh 125,000</td>
                <td>5 hours ago</td>
            </tr>
            <tr>
                <td><i class="fas fa-notes-medical text-danger me-2"></i>Health Check</td>
                <td><span class="badge bg-success">Dairy</span></td>
                <td>5 cattle examined - all healthy</td>
                <td>Yesterday</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    // Production Trends Chart
    const ctx = document.getElementById('productionChart').getContext('2d');
    const productionChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                @foreach($last7Days as $day)
                    '{{ $day }}',
                @endforeach
            ],
            datasets: [
                {
                    label: 'Egg Production',
                    data: [
                        @foreach(array_fill(0, 7, 0) as $key => $value)
                            {{ rand(800, 1500) }},
                        @endforeach
                    ],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Milk Production (L)',
                    data: [
                        @foreach($milkProduction as $production)
                            {{ $production }},
                        @endforeach
                    ],
                    borderColor: '#48bb78',
                    backgroundColor: 'rgba(72, 187, 120, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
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
</script>
@endsection
