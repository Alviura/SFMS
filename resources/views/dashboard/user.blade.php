@extends('layouts.dashboard')

@section('title', 'User Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-home mr-2"></i>Farm Information Center</h1>
            <p class="text-muted mb-0">General farm overview and information dashboard</p>
        </div>
        <div>
            <span class="badge badge-{{ Auth::user()->getRoleColor() }} mr-2">
                <i class="fas fa-user mr-1"></i>{{ Auth::user()->getRoleDisplayName() }}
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
    <!-- Info boxes -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cow"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Livestock</span>
                    <span class="info-box-number">{{ $totalCows }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Employees</span>
                    <span class="info-box-number">{{ $totalEmployees }}</span>
                </div>
            </div>
        </div>

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-fill-drip"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Milk</span>
                    <span class="info-box-number">{{ number_format($milkToday, 2) }} <small>Liters</small></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-seedling"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Fields</span>
                    <span class="info-box-number">{{ $activeFields }}</span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Milk Production Chart -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Milk Production (Last 7 Days)
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="milkProductionChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Farm Overview -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Farm Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h3 class="card-title">Livestock Summary</h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-success">
                                            <i class="fas fa-cow mr-2"></i>Total Cows
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $totalCows }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-info">
                                            <i class="fas fa-tint mr-2"></i>Lactating Cows
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $lactatingCows }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-warning">
                                            <i class="fas fa-venus-mars mr-2"></i>Pregnant Cows
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $pregnantCows }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="text-danger">
                                            <i class="fas fa-heartbeat mr-2"></i>Health Issues
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ count($recentHealthIssues) }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h3 class="card-title">Farm Activities</h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-success">
                                            <i class="fas fa-seedling mr-2"></i>Active Fields
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $activeFields }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-info">
                                            <i class="fas fa-users mr-2"></i>Employees
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $totalEmployees }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center border-bottom mb-2">
                                        <p class="text-warning">
                                            <i class="fas fa-truck mr-2"></i>Vehicles
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $totalVehicles }}</span>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="text-danger">
                                            <i class="fas fa-tasks mr-2"></i>Pending Tasks
                                        </p>
                                        <p class="d-flex flex-column text-right">
                                            <span class="font-weight-bold">{{ $pendingTasks }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Harvests -->
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Recent Harvests
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Field</th>
                                <th>Crop</th>
                                <th>Harvest Date</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentHarvests as $harvest)
                                <tr>
                                    <td>{{ $harvest->field->name }}</td>
                                    <td>{{ $harvest->crop->name }}</td>
                                    <td>{{ $harvest->harvest_date->format('M d, Y') }}</td>
                                    <td>{{ number_format($harvest->quantity, 2) }} {{ $harvest->unit }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent harvests</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Weather Widget -->
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">
                        <i class="fas fa-cloud-sun mr-1"></i>
                        Weather Forecast
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="weather-icon mb-3">
                        <i class="fas fa-sun fa-4x text-warning"></i>
                    </div>
                    <h3>{{ $weatherData['temperature'] ?? '25°C' }}</h3>
                    <p>{{ $weatherData['condition'] ?? 'Sunny' }}</p>
                    <div class="row mt-4">
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header">{{ $weatherData['humidity'] ?? '65%' }}</h5>
                                <span class="description-text">HUMIDITY</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header">{{ $weatherData['wind'] ?? '5 km/h' }}</h5>
                                <span class="description-text">WIND</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header">{{ $weatherData['rainfall'] ?? '0 mm' }}</h5>
                                <span class="description-text">RAINFALL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Upcoming Events -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Upcoming Events
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Vaccinations -->
                                @foreach($upcomingVaccinations as $vaccination)
                                    <tr>
                                        <td>
                                            <strong>Vaccination</strong><br>
                                            <small>{{ $vaccination->cow->name ?? $vaccination->cow->tag_id }} - {{ $vaccination->vaccine_name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $vaccination->next_vaccination_date->format('M d, Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                <!-- Inseminations -->
                                @foreach($upcomingInseminations as $insemination)
                                    <tr>
                                        <td>
                                            <strong>Insemination</strong><br>
                                            <small>{{ $insemination->cow->name ?? $insemination->cow->tag_id }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                {{ $insemination->insemination_date->format('M d, Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                <!-- Expected Calvings -->
                                @foreach($expectedCalvings as $calving)
                                    <tr>
                                        <td>
                                            <strong>Expected Calving</strong><br>
                                            <small>{{ $calving->dam->name ?? $calving->dam->tag_id }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-warning">
                                                {{ $calving->expected_calving_date->format('M d, Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                @if(count($upcomingVaccinations) + count($upcomingInseminations) + count($expectedCalvings) == 0)
                                    <tr>
                                        <td colspan="2" class="text-center">No upcoming events</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Top Producing Cows -->
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Producing Cows
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Cow</th>
                                    <th>Total Milk</th>
                                    <th>Average</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topCows as $record)
                                    <tr>
                                        <td>{{ $record->cow->name ?? $record->cow->tag_id }}</td>
                                        <td>{{ number_format($record->total_milk, 2) }} L</td>
                                        <td>{{ number_format($record->total_milk / 7, 2) }} L/day</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Farm News -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title">
                        <i class="fas fa-newspaper mr-1"></i>
                        Farm News
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="list-group">
                        @forelse($farmNews as $news)
                            <a href="#" class="list-group-item list-group-item-action flex-column align-items-start">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">{{ $news->title }}</h5>
                                    <small>{{ $news->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ Str::limit($news->content, 100) }}</p>
                                <small>Posted by: {{ $news->user->name }}</small>
                            </a>
                        @empty
                            <div class="list-group-item">
                                <p class="mb-0 text-center">No recent news</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
    <style>
        .info-box-icon {
            font-size: 1.5rem;
        }
        .weather-icon {
            margin-top: 10px;
        }
    </style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Milk Production Chart
        var ctx = document.getElementById('milkProductionChart').getContext('2d');
        
        // Sample data for milk production
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                datasets: [
                    {
                        label: 'Milk Production (Liters)',
                        data: [120, 150, 140, 160, 145, 155, 170],
                        backgroundColor: 'rgba(60, 141, 188, 0.2)',
                        borderColor: 'rgba(60, 141, 188, 1)',
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(60, 141, 188, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(60, 141, 188, 1)',
                        borderWidth: 2,
                        fill: true
                    }
                ]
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
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw + ' Liters';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@stop
