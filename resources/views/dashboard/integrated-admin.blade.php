@extends('layouts.dashboard')

@section('title', 'Integrated Farm Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tachometer-alt mr-2"></i>Integrated Farm Management Dashboard</h1>
            <p class="text-muted mb-0">Unified overview of Dairy & Poultry Operations</p>
        </div>
        <div>
            <span class="badge badge-primary mr-2">
                <i class="fas fa-user-shield mr-1"></i>{{ ucfirst($role) }}
            </span>
            <span class="badge badge-info">
                <i class="fas fa-calendar-day mr-1"></i>{{ now()->format('M d, Y') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- System-Wide Alerts -->
    @if(count($systemAlerts) > 0)
    <div class="row">
        <div class="col-12">
            <div class="card card-outline elevation-2" style="border-left: 4px solid #dc3545;">
                <div class="card-header bg-light">
                    <h3 class="card-title">
                        <i class="fas fa-bell mr-2 text-danger"></i>
                        <strong>System Alerts & Notifications</strong>
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-danger">{{ count($systemAlerts) }} Active</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="row">
                        @foreach($systemAlerts as $alert)
                        <div class="col-md-6 col-lg-4">
                            <div class="alert alert-{{ $alert['type'] }} mb-2" style="border-left: 4px solid;">
                                <div class="d-flex align-items-center">
                                    <i class="fas {{ $alert['icon'] }} fa-2x mr-3"></i>
                                    <div class="flex-grow-1">
                                        <strong class="text-uppercase">[{{ $alert['system'] }}]</strong><br>
                                        {{ $alert['message'] }}
                                    </div>
                                    <a href="{{ $alert['link'] }}" class="btn btn-sm btn-{{ $alert['type'] }} ml-2">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Dairy Operations Section -->
        <div class="col-lg-6">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header bg-primary">
                    <h3 class="card-title text-white">
                        <i class="fas fa-cow mr-2"></i>Dairy Operations
                    </h3>
                    <div class="card-tools">
                        <a href="{{ url('/cows') }}" class="btn btn-tool text-white">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary"><i class="fas fa-cow"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Cows</span>
                                    <span class="info-box-number">{{ $totalCows }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><i class="fas fa-tint"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Milk Today</span>
                                    <span class="info-box-number">{{ number_format($milkToday, 1) }}L</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($dairyHealthIssues > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> {{ $dairyHealthIssues }} active health issues
                    </div>
                    @endif
                    <div class="text-center mt-2">
                        <a href="{{ url('/cows') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-right mr-1"></i>View Dairy Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Poultry Operations Section -->
        <div class="col-lg-6">
            <div class="card card-success card-outline elevation-3">
                <div class="card-header bg-success">
                    <h3 class="card-title text-white">
                        <i class="fas fa-egg mr-2"></i>Poultry Operations
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('poultry.dashboard') }}" class="btn btn-tool text-white">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><i class="fas fa-dove"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Batches</span>
                                    <span class="info-box-number">{{ $activeBatches }}</span>
                                    <small class="text-muted">{{ number_format($totalBirds) }} birds</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-warning"><i class="fas fa-egg"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Eggs Today</span>
                                    <span class="info-box-number">{{ number_format($eggsToday) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($poultryHealthIssues > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> {{ $poultryHealthIssues }} active health issues
                    </div>
                    @endif
                    <div class="text-center mt-2">
                        <a href="{{ route('poultry.dashboard') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-arrow-right mr-1"></i>View Poultry Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Financial Summary -->
        <div class="col-lg-6">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dollar-sign mr-2"></i>Financial Summary (Current Month)
                    </h3>
                    <div class="card-tools">
                        <a href="{{ url('/financial-statements') }}" class="btn btn-tool">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><i class="fas fa-cow text-primary mr-2"></i>Dairy Revenue:</td>
                            <td class="text-right text-success font-weight-bold">
                                KES {{ number_format($dairyRevenue, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-egg text-success mr-2"></i>Poultry Revenue:</td>
                            <td class="text-right text-success font-weight-bold">
                                KES {{ number_format($poultryRevenue, 2) }}
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold"><i class="fas fa-money-bill-wave text-info mr-2"></i>Total Revenue:</td>
                            <td class="text-right text-success font-weight-bold">
                                KES {{ number_format($totalRevenue, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold"><i class="fas fa-shopping-cart text-danger mr-2"></i>Total Expenses:</td>
                            <td class="text-right text-danger font-weight-bold">
                                KES {{ number_format($totalExpenses, 2) }}
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td class="font-weight-bold"><i class="fas fa-chart-line text-warning mr-2"></i>Net Profit:</td>
                            <td class="text-right font-weight-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                KES {{ number_format($netProfit, 2) }}
                            </td>
                        </tr>
                    </table>
                    <div class="progress mb-2" style="height: 25px;">
                        @if($totalRevenue > 0)
                        <div class="progress-bar bg-primary" style="width: {{ ($dairyRevenue / $totalRevenue) * 100 }}%">
                            Dairy {{ round(($dairyRevenue / $totalRevenue) * 100, 1) }}%
                        </div>
                        <div class="progress-bar bg-success" style="width: {{ ($poultryRevenue / $totalRevenue) * 100 }}%">
                            Poultry {{ round(($poultryRevenue / $totalRevenue) * 100, 1) }}%
                        </div>
                        @endif
                    </div>
                    <small class="text-muted">Revenue distribution by operation</small>
                </div>
                <div class="card-footer">
                    <a href="{{ url('/financial-statements') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-chart-bar mr-1"></i>View Financial Reports
                    </a>
                </div>
            </div>
        </div>

        <!-- Human Resources -->
        <div class="col-lg-6">
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i>Human Resources & Assets
                    </h3>
                    <div class="card-tools">
                        <a href="{{ url('/employees') }}" class="btn btn-tool">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header">{{ $totalEmployees }}</h5>
                                <span class="description-text">Total Employees</span>
                                <div class="progress mt-2">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ ($employeesPresent / max($totalEmployees, 1)) * 100 }}%">
                                    </div>
                                </div>
                                <small class="text-muted">{{ $employeesPresent }} Present Today</small>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $activeVehicles }}/{{ $totalVehicles }}</h5>
                                <span class="description-text">Active Vehicles</span>
                                <div class="progress mt-2">
                                    <div class="progress-bar bg-primary" 
                                         style="width: {{ ($activeVehicles / max($totalVehicles, 1)) * 100 }}%">
                                    </div>
                                </div>
                                <small class="text-muted">Fleet Status</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="info-box bg-light mb-0">
                                <span class="info-box-icon bg-warning"><i class="fas fa-tasks"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Pending Tasks</span>
                                    <span class="info-box-number">{{ $pendingTasks }}</span>
                                    <small class="text-muted">Across all operations</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ url('/employees') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-users mr-1"></i>Manage Team
                    </a>
                    <a href="{{ url('/vehicles') }}" class="btn btn-primary btn-sm ml-2">
                        <i class="fas fa-truck mr-1"></i>Fleet
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Milk Production Trend -->
        <div class="col-lg-6">
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-2"></i>Dairy Milk Production (7 Days)
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="milkProductionChart" style="height: 250px;"></canvas>
                </div>
                <div class="card-footer bg-light">
                    <div class="row">
                        <div class="col-6 text-center border-right">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ number_format(array_sum($milkProduction), 1) }}L</h5>
                                <span class="description-text">Weekly Total</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ number_format(array_sum($milkProduction) / 7, 1) }}L</h5>
                                <span class="description-text">Daily Average</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Dairy Performers -->
        <div class="col-lg-6">
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-2"></i>Top Dairy Performers (7 Days)
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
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
                                <td><strong>{{ optional($record->cow)->name ?? optional($record->cow)->tag_id }}</strong></td>
                                <td><span class="badge badge-success">{{ number_format($record->total_milk, 1) }}L</span></td>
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
                                <td colspan="4" class="text-center text-muted">No data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card card-outline elevation-2">
                <div class="card-header bg-gradient-primary">
                    <h3 class="card-title text-white">
                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ url('/cows') }}" class="btn btn-app btn-primary w-100">
                                <i class="fas fa-cow"></i> Dairy Livestock
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('poultry.dashboard') }}" class="btn btn-app btn-success w-100">
                                <i class="fas fa-egg"></i> Poultry Management
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ url('/employees') }}" class="btn btn-app btn-info w-100">
                                <i class="fas fa-users"></i> Staff Management
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ url('/financial-statements') }}" class="btn btn-app btn-warning w-100">
                                <i class="fas fa-chart-bar"></i> Financial Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .btn-app {
        padding: 20px 5px;
        margin: 5px;
        min-width: 100px;
        height: 80px;
        text-align: center;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .btn-app:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .btn-app i {
        font-size: 24px;
        display: block;
        margin-bottom: 5px;
    }
    .progress-sm {
        height: 8px;
    }
</style>
@stop

@section('js')
<script>
$(function() {
    // Milk Production Chart
    var ctx = document.getElementById('milkProductionChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($last7Days) !!},
            datasets: [{
                label: 'Daily Production (L)',
                data: {!! json_encode($milkProduction) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointRadius: 5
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
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@stop
