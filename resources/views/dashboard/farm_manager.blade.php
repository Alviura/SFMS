@extends('layouts.dashboard')

@section('title', 'Farm Manager Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tractor mr-2"></i>Farm Manager Control Center</h1>
            <p class="text-muted mb-0">Comprehensive farm operations management, analytics, and real-time monitoring</p>
        </div>
        <div>
            <span class="badge badge-{{ Auth::user()->getRoleColor() }} mr-2">
                <i class="fas fa-user-tie mr-1"></i>{{ Auth::user()->getRoleDisplayName() }}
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
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-fill-drip"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Milk</span>
                    <span class="info-box-number">{{ number_format($milkToday, 2) }} <small>Liters</small></span>
                </div>
            </div>
        </div>

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Employees</span>
                    <span class="info-box-number">{{ $totalEmployees }}</span>
                    <span class="text-muted">{{ $employeesPresent }} present today</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-tasks"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Tasks</span>
                    <span class="info-box-number">{{ $pendingTasks }}</span>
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

            <!-- Employee Tasks -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-1"></i>
                        Pending Tasks
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Task</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingTasksList ?? [] as $task)
                                <tr>
                                    <td>{{ $task->employee->name ?? 'N/A' }}</td>
                                    <td>{{ $task->title ?? 'N/A' }}</td>
                                    <td>{{ $task->due_date ? $task->due_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                            {{ ucfirst($task->priority ?? 'normal') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $task->status == 'pending' ? 'warning' : 'success' }}">
                                            {{ ucfirst($task->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('employee-tasks.show', $task) }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No pending tasks</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('employee-tasks.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Assign New Task
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Health Issues -->
            <div class="card">
                <div class="card-header bg-danger">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Recent Health Issues
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>Cow</th>
                                <th>Diagnosis</th>
                                <th>Treatment</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentHealthIssues ?? [] as $issue)
                                <tr>
                                    <td>{{ $issue->cow->name ?? $issue->cow->tag_id ?? 'N/A' }}</td>
                                    <td>{{ $issue->diagnosis ?? 'N/A' }}</td>
                                    <td>{{ $issue->treatment ?? 'N/A' }}</td>
                                    <td>{{ $issue->created_at ? $issue->created_at->format('M d, Y') : 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $issue->status == 'resolved' ? 'success' : 'warning' }}">
                                            {{ ucfirst($issue->status ?? 'unknown') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('health-records.show', $issue) }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No recent health issues</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('health-records.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Health Records
                    </a>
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentHarvests ?? [] as $harvest)
                                <tr>
                                    <td>{{ $harvest->field->name ?? 'N/A' }}</td>
                                    <td>{{ $harvest->crop->name ?? 'N/A' }}</td>
                                    <td>{{ $harvest->harvest_date ? $harvest->harvest_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ number_format($harvest->quantity ?? 0, 2) }} {{ $harvest->unit ?? '' }}</td>
                                    <td>
                                        <a href="{{ route('field-harvests.show', $harvest) }}" class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No recent harvests</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('field-harvests.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Harvests
                    </a>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('employee-attendances.create') }}" class="btn btn-info btn-block mb-3">
                        <i class="fas fa-clipboard-check mr-1"></i> Record Attendance
                    </a>
                    <a href="{{ route('milk-records.records.create') }}" class="btn btn-success btn-block mb-3">
                        <i class="fas fa-fill-drip mr-1"></i> Record Milk Production
                    </a>
                    <a href="{{ route('feeding-records.create') }}" class="btn btn-warning btn-block mb-3">
                        <i class="fas fa-utensils mr-1"></i> Record Feeding
                    </a>
                    <a href="{{ route('employee-tasks.create') }}" class="btn btn-danger btn-block mb-3">
                        <i class="fas fa-tasks mr-1"></i> Assign Task
                    </a>
                    <a href="{{ route('reports.farm') }}" class="btn btn-secondary btn-block mb-3">
                        <i class="fas fa-chart-bar mr-1"></i> Generate Farm Report
                    </a>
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
                                @forelse($topCows ?? [] as $record)
                                    <tr>
                                        <td>{{ $record->cow->name ?? $record->cow->tag_id ?? 'N/A' }}</td>
                                        <td>{{ number_format($record->total_milk ?? 0, 2) }} L</td>
                                        <td>{{ number_format(($record->total_milk ?? 0) / 7, 2) }} L/day</td>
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

            <!-- Feed Inventory -->
            <div class="card">
                <div class="card-header bg-danger">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Low Feed Stock
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Feed</th>
                                    <th>Current Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowFeedStock as $feed)
                                    <tr>
                                        <td>{{ $feed->name }}</td>
                                        <td>
                                            <span class="badge badge-danger">
                                                {{ number_format($feed->current_stock, 2) }} {{ $feed->unit }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('feeds.edit', $feed) }}" class="btn btn-xs btn-warning">
                                                <i class="fas fa-edit"></i> Update
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No feeds with low stock</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('feeds.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Feeds
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Upcoming Events -->
            <div class="card">
                <div class="card-header bg-info">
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
                                @foreach($upcomingVaccinations ?? [] as $vaccination)
                                    <tr>
                                        <td>
                                            <strong>Vaccination</strong><br>
                                            <small>{{ $vaccination->cow->name ?? $vaccination->cow->tag_id ?? 'N/A' }} - {{ $vaccination->vaccine_name ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $vaccination->next_vaccination_date ? $vaccination->next_vaccination_date->format('M d, Y') : 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                <!-- Inseminations -->
                                @foreach($upcomingInseminations ?? [] as $insemination)
                                    <tr>
                                        <td>
                                            <strong>Insemination</strong><br>
                                            <small>{{ $insemination->cow->name ?? $insemination->cow->tag_id ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                {{ $insemination->insemination_date ? $insemination->insemination_date->format('M d, Y') : 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                <!-- Expected Calvings -->
                                @foreach($expectedCalvings ?? [] as $calving)
                                    <tr>
                                        <td>
                                            <strong>Expected Calving</strong><br>
                                            <small>{{ $calving->dam->name ?? $calving->dam->tag_id ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-warning">
                                                {{ $calving->expected_calving_date ? $calving->expected_calving_date->format('M d, Y') : 'N/A' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach

                                @if(count($upcomingVaccinations ?? []) + count($upcomingInseminations ?? []) + count($expectedCalvings ?? []) == 0)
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
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->

    <!-- Second row -->
    <div class="row">
        <div class="col-md-6">
            <!-- Field Status -->
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        Field Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-gradient-success">
                                <span class="info-box-icon"><i class="fas fa-seedling"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Fields</span>
                                    <span class="info-box-number">{{ $activeFields }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-gradient-info">
                                <span class="info-box-icon"><i class="fas fa-leaf"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active Crops</span>
                                    <span class="info-box-number">{{ $activeCrops }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <canvas id="fieldStatusChart" height="200"></canvas>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('fields.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Fields
                    </a>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-6 -->

        <div class="col-md-6">
            <!-- Employee Attendance -->
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Today's Attendance
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-gradient-success">
                                <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Present</span>
                                    <span class="info-box-number">{{ $employeesPresent }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-gradient-danger">
                                <span class="info-box-icon"><i class="fas fa-user-times"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Absent</span>
                                    <span class="info-box-number">{{ $totalEmployees - $employeesPresent }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <canvas id="attendanceChart" height="200"></canvas>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('employee-attendances.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View Attendance Records
                    </a>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-6 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
    <style>
        .info-box-icon {
            font-size: 1.5rem;
        }
    </style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Milk Production Chart
        var ctx = document.getElementById('milkProductionChart').getContext('2d');
        
        // Create chart with sample data (will be replaced with real data)
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                datasets: [{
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

        // Field Status Chart
        var ctxField = document.getElementById('fieldStatusChart').getContext('2d');
        
        // Create chart with sample data
        new Chart(ctxField, {
            type: 'pie',
            data: {
                labels: ['Planted', 'Harvested', 'Fallow', 'In Preparation'],
                datasets: [{
                    data: [8, 3, 2, 4],
                    backgroundColor: [
                        '#28a745', // green - planted
                        '#ffc107', // yellow - harvested
                        '#6c757d', // gray - fallow
                        '#17a2b8'  // blue - in preparation
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Field Status Distribution'
                    }
                }
            }
        });

        // Attendance Chart
        var ctxAttendance = document.getElementById('attendanceChart').getContext('2d');
        
        // Create chart with sample data
        new Chart(ctxAttendance, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Late', 'On Leave'],
                datasets: [{
                    data: [15, 5, 3, 2],
                    backgroundColor: [
                        '#28a745', // green - present
                        '#dc3545', // red - absent
                        '#ffc107', // yellow - late
                        '#17a2b8'  // blue - on leave
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Today\'s Attendance'
                    }
                }
            }
        });
    });
</script>
@stop
