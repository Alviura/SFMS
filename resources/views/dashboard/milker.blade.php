@extends('layouts.dashboard')

@section('title', 'Milker Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tint mr-2"></i>Milker Dashboard</h1>
            <p class="text-muted mb-0">Milk production monitoring and cow management</p>
        </div>
        <div>
            <span class="badge badge-{{ Auth::user()->getRoleColor() }} mr-2">
                <i class="fas fa-user-check mr-1"></i>{{ Auth::user()->getRoleDisplayName() }}
            </span>
            <span class="badge badge-info">
                <i class="fas fa-clock mr-1"></i>{{ now()->format('H:i A') }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Production</span>
                    <span class="info-box-number">{{ number_format($milkToday, 1) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 
                            {{ $milkPercentChange > 0 ? '+' : '' }}{{ number_format($milkPercentChange, 1) }}%
                        </span>
                        vs Yesterday
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Lactating Cows</span>
                    <span class="info-box-number">{{ $lactatingCows }}/{{ $totalCows }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ ($lactatingCows / max($totalCows, 1)) * 100 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i>
                        </span>
                        Active Producers
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Cows To Milk</span>
                    <span class="info-box-number">{{ count($cowsToMilk) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ count($cowsToMilk) > 0 ? min((count($cowsToMilk) / $lactatingCows) * 100, 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                        Pending Today
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Production</span>
                    <span class="info-box-number">{{ $lactatingCows > 0 ? number_format($milkToday / $lactatingCows, 1) : '0.0' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calculator"></i>
                        </span>
                        Per Cow Today
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Milk Production Chart -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Weekly Milk Production
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="milkProductionChart" style="height: 300px;"></canvas>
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
                                <h5 class="description-header text-info">{{ max($milkProduction) }}L</h5>
                                <span class="description-text">Best Day</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Milk Records -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-alt mr-1"></i>
                        Recent Milk Records
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Cow ID</th>
                                    <th>Quantity</th>
                                    <th>Quality</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMilkRecords->take(8) as $record)
                                    <tr>
                                        <td>{{ $record->created_at->format('H:i') }}</td>
                                        <td>
                                            <span class="font-weight-bold">{{ $record->cow->name ?? $record->cow->tag_id }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">{{ number_format($record->quantity, 1) }}L</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $record->quality == 'excellent' ? 'success' : ($record->quality == 'good' ? 'primary' : 'warning') }}">
                                                {{ ucfirst($record->quality ?? 'good') }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('milk-records.records.show', $record) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">
                                            <i class="fas fa-tint fa-2x mb-2"></i><br>
                                            No milk records found for today
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-records.records.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list mr-1"></i>View All Records
                    </a>
                    <a href="{{ route('milk-records.records.create') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-plus mr-1"></i>Add New Record
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Top Performing Cows -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Producers (7 Days)
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                @forelse($topCows->take(5) as $index => $record)
                                    <tr>
                                        <td class="text-center" style="width: 40px;">
                                            <span class="badge badge-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'info') }}">
                                                #{{ $index + 1 }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">{{ $record->cow->name ?? $record->cow->tag_id }}</div>
                                            <small class="text-muted">Tag: {{ $record->cow->tag_id }}</small>
                                        </td>
                                        <td class="text-right">
                                            <div class="font-weight-bold">{{ number_format($record->total_milk, 1) }}L</div>
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" 
                                                     style="width: {{ min(($record->total_milk / 150) * 100, 100) }}%">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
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
                    <a href="{{ route('milk-records.analytics') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-chart-line mr-1"></i>View Analytics
                    </a>
                </div>
            </div>

            <!-- Cows Pending Milking -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Pending Milking
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-warning">{{ count($cowsToMilk) }}</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($cowsToMilk->take(6) as $cow)
                        <div class="d-flex justify-content-between align-items-center border-bottom mb-2 pb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle mr-3 d-flex align-items-center justify-content-center" 
                                     style="width: 35px; height: 35px;">
                                    <i class="fas fa-cow text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $cow->name ?? $cow->tag_id }}</h6>
                                    <small class="text-muted">{{ $cow->breed ?? 'Holstein' }}</small>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="{{ route('milk-records.records.create', ['cow_id' => $cow->id]) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> Milk
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-success py-3">
                            <i class="fas fa-check-circle fa-3x mb-2"></i>
                            <p class="mb-0">All cows have been milked today!</p>
                        </div>
                    @endforelse
                </div>
                @if(count($cowsToMilk) > 0)
                <div class="card-footer text-center">
                    <a href="{{ route('milk-records.records.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Milk Record
                    </a>
                </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('milk-records.records.create') }}" class="btn btn-success mb-2">
                            <i class="fas fa-plus mr-2"></i>Record Milk Production
                        </a>
                        <a href="{{ route('cows.index') }}" class="btn btn-outline-primary mb-2">
                            <i class="fas fa-cow mr-2"></i>View All Cows
                        </a>
                        <a href="{{ route('milk-records.records.index') }}" class="btn btn-outline-info mb-2">
                            <i class="fas fa-list mr-2"></i>View Milk Records
                        </a>
                        <a href="{{ route('milk-records.analytics') }}" class="btn btn-outline-warning mb-2">
                            <i class="fas fa-chart-bar mr-2"></i>Production Analytics
                        </a>
                        <a href="{{ route('reports.milk') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-alt mr-2"></i>Generate Report
                        </a>
                    </div>
                </div>
            </div>

            <!-- Today's Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Today's Summary
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center mb-3">
                            <div class="description-block">
                                <h4 class="description-header text-success">{{ number_format($milkToday, 2) }} L</h4>
                                <span class="description-text">Total Production</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $lactatingCows - count($cowsToMilk) }}</h5>
                                <span class="description-text">Cows Milked</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ count($cowsToMilk) }}</h5>
                                <span class="description-text">Remaining</span>
                            </div>
                        </div>
                    </div>
                    <div class="progress mt-3">
                        <div class="progress-bar bg-success" 
                             style="width: {{ $lactatingCows > 0 ? (($lactatingCows - count($cowsToMilk)) / $lactatingCows) * 100 : 0 }}%">
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <small class="text-muted">
                            {{ $lactatingCows > 0 ? round((($lactatingCows - count($cowsToMilk)) / $lactatingCows) * 100, 1) : 0 }}% Complete
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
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
        .badge-excellent { background-color: #28a745; }
        .badge-good { background-color: #007bff; }
        .badge-fair { background-color: #ffc107; }
        .badge-poor { background-color: #dc3545; }
        
        .cow-item {
            transition: all 0.2s ease-in-out;
        }
        .cow-item:hover {
            background-color: rgba(0,0,0,.02);
            border-radius: 0.25rem;
        }
    </style>
@stop

@section('js')
<script>
$(function() {
    // Milk Production Chart
    var ctx = document.getElementById('milkProductionChart').getContext('2d');
    var milkChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($last7Days) !!},
            datasets: [{
                label: 'Milk Production (L)',
                data: {!! json_encode($milkProduction) !!},
                backgroundColor: 'rgba(40, 167, 69, 0.2)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(40, 167, 69, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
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
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }
            },
            elements: {
                line: {
                    borderJoinStyle: 'round'
                }
            }
        }
    });
    
    // Auto-refresh every 5 minutes for real-time updates
    setInterval(function() {
        location.reload();
    }, 300000); // 5 minutes
});
</script>
@stop
