@extends('layouts.dashboard')

@section('title', 'Veterinarian Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>Veterinary Medical Center</h1>
            <p class="text-muted mb-0">Animal health management, medical records, and veterinary care oversight</p>
        </div>
        <div>
            <span class="badge badge-{{ Auth::user()->getRoleColor() }} mr-2">
                <i class="fas fa-user-md mr-1"></i>{{ Auth::user()->getRoleDisplayName() }}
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
        <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cow"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Livestock</span>
                    <span class="info-box-number">{{ $totalCows }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-stethoscope"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Health Issues</span>
                    <span class="info-box-number">{{ $activeHealthIssues }}</span>
                </div>
            </div>
        </div>

        <!-- fix for small devices only -->
        <div class="clearfix hidden-md-up"></div>

        <div class="col-12 col-sm-6 col-md-4">
            <div class="info-box mb-3">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-plus-square"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">New Health Issues Today</span>
                    <span class="info-box-number">{{ $newHealthIssues }}</span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Health Record Form -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle mr-1"></i>
                        Record Health Issue
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ url('livestock/health-records') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cow_id">Cow</label>
                                    <select class="form-control" id="cow_id" name="cow_id" required>
                                        <option value="">Select Cow</option>
                                        @foreach($cows as $cow)
                                            <option value="{{ $cow->id }}">{{ $cow->name ?? $cow->tag_id }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosis">Diagnosis</label>
                                    <input type="text" class="form-control" id="diagnosis" name="diagnosis" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="symptoms">Symptoms</label>
                                    <textarea class="form-control" id="symptoms" name="symptoms" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="treatment">Treatment</label>
                                    <textarea class="form-control" id="treatment" name="treatment" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medication">Medication</label>
                                    <input type="text" class="form-control" id="medication" name="medication">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="active">Active</option>
                                        <option value="monitoring">Monitoring</option>
                                        <option value="resolved">Resolved</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Save Record
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->

            <!-- Health Statistics Chart -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Health Statistics (Last 6 Months)
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="healthStatisticsChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Health Issues -->
            <div class="card">
                <div class="card-header bg-danger">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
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
                            @forelse($recentHealthIssues as $issue)
                                <tr>
                                    <td>{{ $issue->cow->name ?? $issue->cow->tag_id }}</td>
                                    <td>{{ $issue->diagnosis }}</td>
                                    <td>{{ $issue->treatment }}</td>
                                    <td>{{ $issue->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $issue->status == 'resolved' ? 'success' : ($issue->status == 'monitoring' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($issue->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ url('livestock/health-records/' . $issue->id) }}" class="btn btn-xs btn-info">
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
                    <a href="{{ url('livestock/health-records') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Health Records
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
                    <a href="{{ url('livestock/health-records/create') }}" class="btn btn-danger btn-block mb-3">
                        <i class="fas fa-plus-circle mr-1"></i> Record Health Issue
                    </a>
                    <a href="{{ url('livestock/vaccinations/create') }}" class="btn btn-success btn-block mb-3">
                        <i class="fas fa-syringe mr-1"></i> Record Vaccination
                    </a>
                    <a href="{{ url('livestock/inseminations/create') }}" class="btn btn-info btn-block mb-3">
                        <i class="fas fa-venus-mars mr-1"></i> Record Insemination
                    </a>
                    <a href="{{ url('livestock/calvings/create') }}" class="btn btn-warning btn-block mb-3">
                        <i class="fas fa-baby mr-1"></i> Record Calving
                    </a>
                    <a href="{{ url('reports/health') }}" class="btn btn-secondary btn-block mb-3">
                        <i class="fas fa-chart-bar mr-1"></i> Generate Health Report
                    </a>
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

            <!-- Medications Inventory -->
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-pills mr-1"></i>
                        Medications Inventory
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Medication</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($medications as $medication)
                                    <tr>
                                        <td>{{ $medication->name }}</td>
                                        <td>{{ number_format($medication->current_stock, 1) }} {{ $medication->unit }}</td>
                                        <td>
                                            @if($medication->current_stock <= $medication->reorder_level)
                                                <span class="badge badge-danger">Low Stock</span>
                                            @else
                                                <span class="badge badge-success">In Stock</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No medications in inventory</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ url('medications') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> View All Medications
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Breeding Status -->
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">
                        <i class="fas fa-venus-mars mr-1"></i>
                        Breeding Status
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="breedingStatusChart" height="200"></canvas>
                </div>
            </div>
            <!-- /.card -->

            <!-- Common Health Issues -->
            <div class="card">
                <div class="card-header bg-danger">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Common Health Issues
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="commonHealthIssuesChart" height="200"></canvas>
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
    </style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Health Statistics Chart
        var ctx = document.getElementById('healthStatisticsChart').getContext('2d');
        
        // Sample data for health statistics
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Health Issues',
                        data: [12, 8, 15, 10, 7, 9],
                        backgroundColor: 'rgba(220, 53, 69, 0.2)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(220, 53, 69, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 2,
                        fill: true
                    },
                    {
                        label: 'Vaccinations',
                        data: [25, 18, 22, 20, 24, 28],
                        backgroundColor: 'rgba(40, 167, 69, 0.2)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(40, 167, 69, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(40, 167, 69, 1)',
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
                            text: 'Count'
                        }
                    }
                }
            }
        });

        // Breeding Status Chart
        var ctxBreeding = document.getElementById('breedingStatusChart').getContext('2d');
        
        // Sample data for breeding status
        new Chart(ctxBreeding, {
            type: 'doughnut',
            data: {
                labels: ['Open', 'Pregnant', 'Inseminated', 'Lactating', 'Dry'],
                datasets: [{
                    data: [15, 25, 8, 30, 12],
                    backgroundColor: [
                        '#17a2b8', // blue - open
                        '#28a745', // green - pregnant
                        '#ffc107', // yellow - inseminated
                        '#fd7e14', // orange - lactating
                        '#6c757d'  // gray - dry
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Common Health Issues Chart
        var ctxHealth = document.getElementById('commonHealthIssuesChart').getContext('2d');
        
        // Sample data for common health issues
        new Chart(ctxHealth, {
            type: 'pie',
            data: {
                labels: ['Mastitis', 'Lameness', 'Respiratory', 'Digestive', 'Reproductive', 'Others'],
                datasets: [{
                    data: [30, 20, 15, 12, 18, 5],
                    backgroundColor: [
                        '#dc3545', // red - mastitis
                        '#fd7e14', // orange - lameness
                        '#ffc107', // yellow - respiratory
                        '#28a745', // green - digestive
                        '#17a2b8', // blue - reproductive
                        '#6c757d'  // gray - others
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@stop
