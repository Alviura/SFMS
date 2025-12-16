@extends('layouts.dashboard')

@section('title', 'Health Reports')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>Health Reports</h1>
            <p class="text-muted mb-0">Comprehensive health analytics and livestock wellness reports</p>
        </div>
        <div>
            <button class="btn btn-info mr-2" onclick="exportHealthReport()">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
            <button class="btn btn-primary" onclick="generateHealthReport()">
                <i class="fas fa-chart-bar mr-2"></i>Generate Report
            </button>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Livestock</span>
                    <span class="info-box-number">{{ $totalLivestock ?? '245' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 15
                        </span>
                        new arrivals
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-heart"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Healthy Animals</span>
                    <span class="info-box-number">{{ $healthyAnimals ?? '232' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-percentage"></i> 94.7%
                        </span>
                        health rate
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Under Treatment</span>
                    <span class="info-box-number">{{ $underTreatment ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 33%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-stethoscope"></i> 5
                        </span>
                        critical cases
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-syringe"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vaccinations This Month</span>
                    <span class="info-box-number">{{ $monthlyVaccinations ?? '67' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> 85%
                        </span>
                        target achieved
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Health Trends Chart -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-1"></i>
                        Health Trends Overview
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="period_filter">
                                <option value="monthly">Monthly</option>
                                <option value="quarterly" selected>Quarterly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="category_filter">
                                <option value="">All Categories</option>
                                <option value="cattle">Cattle</option>
                                <option value="sheep">Sheep</option>
                                <option value="poultry">Poultry</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Chart Container -->
                    <canvas id="healthTrendsChart" style="height: 300px;"></canvas>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-success">
                                    <i class="fas fa-caret-up"></i> 5%
                                </span>
                                <h5 class="description-header">94.7%</h5>
                                <span class="description-text">HEALTH RATE</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-info">
                                    <i class="fas fa-caret-up"></i> 12%
                                </span>
                                <h5 class="description-header">67</h5>
                                <span class="description-text">VACCINATIONS</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block border-right">
                                <span class="description-percentage text-warning">
                                    <i class="fas fa-caret-down"></i> 8%
                                </span>
                                <h5 class="description-header">8</h5>
                                <span class="description-text">TREATMENTS</span>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="description-block">
                                <span class="description-percentage text-danger">
                                    <i class="fas fa-caret-down"></i> 3%
                                </span>
                                <h5 class="description-header">5</h5>
                                <span class="description-text">CRITICAL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Records Table -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Recent Health Records
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Animal Details</th>
                                    <th>Health Issue</th>
                                    <th>Treatment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Veterinarian</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cow text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Daisy - #001</div>
                                                <small class="text-muted">Holstein Friesian</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">Mastitis</div>
                                            <small class="text-muted">Udder inflammation</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-info">Antibiotics</td>
                                    <td><span class="badge badge-warning">Under Treatment</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 15, 2024</div>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Dr. Smith</div>
                                            <small class="text-muted">Large Animal Vet</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cow text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Bella - #025</div>
                                                <small class="text-muted">Jersey</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">Routine Checkup</div>
                                            <small class="text-muted">Preventive care</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-success">Vaccination</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 14, 2024</div>
                                            <small class="text-muted">3 days ago</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Dr. Johnson</div>
                                            <small class="text-muted">Veterinarian</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary">
                                                <i class="fas fa-print"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cow text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">Luna - #067</div>
                                                <small class="text-muted">Angus</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-danger">Lameness</div>
                                            <small class="text-muted">Hoof problem</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-danger">Hoof Treatment</td>
                                    <td><span class="badge badge-danger">Critical</span></td>
                                    <td>
                                        <div>
                                            <div>Sep 16, 2024</div>
                                            <small class="text-muted">1 day ago</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Dr. Williams</div>
                                            <small class="text-muted">Specialist</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Health Overview -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Health Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="health-overview">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Overall Health Rate</div>
                                <div class="text-muted small">232 of 245 animals healthy</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 94.7%"></div>
                                </div>
                                <small class="text-success"><i class="fas fa-check"></i> Excellent</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Vaccination Coverage</div>
                                <div class="text-muted small">85% target achieved</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 85%"></div>
                                </div>
                                <small class="text-warning"><i class="fas fa-syringe"></i> Good progress</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Treatment Success Rate</div>
                                <div class="text-muted small">92% recovery rate</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 92%"></div>
                                </div>
                                <small class="text-info"><i class="fas fa-stethoscope"></i> High success</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Issues Distribution -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Common Health Issues
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="healthIssuesChart" style="height: 200px;"></canvas>
                </div>
            </div>

            <!-- Upcoming Treatments -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Upcoming Treatments
                    </h3>
                </div>
                <div class="card-body">
                    <div class="upcoming-treatments">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-primary">Routine Vaccinations</div>
                                <div class="text-muted small">Tomorrow - 15 animals</div>
                                <small class="text-primary"><i class="fas fa-syringe"></i> Dr. Smith</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Follow-up Checkups</div>
                                <div class="text-muted small">Sep 20 - 5 animals</div>
                                <small class="text-warning"><i class="fas fa-stethoscope"></i> Dr. Johnson</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Pregnancy Checks</div>
                                <div class="text-muted small">Sep 25 - 12 animals</div>
                                <small class="text-info"><i class="fas fa-heartbeat"></i> Dr. Williams</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-calendar-plus mr-1"></i>Schedule Treatment
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    // Health Trends Chart
    var ctx = document.getElementById('healthTrendsChart').getContext('2d');
    var healthChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            datasets: [{
                label: 'Healthy Animals',
                data: [220, 228, 235, 230, 232, 238, 235, 232, 232],
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true
            }, {
                label: 'Under Treatment',
                data: [15, 12, 8, 10, 8, 5, 8, 10, 8],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                fill: true
            }, {
                label: 'Critical Cases',
                data: [8, 6, 4, 5, 5, 2, 4, 3, 5],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 250
                }
            }
        }
    });

    // Health Issues Chart
    var ctx2 = document.getElementById('healthIssuesChart').getContext('2d');
    var issuesChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Mastitis', 'Lameness', 'Respiratory', 'Digestive', 'Other'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
                backgroundColor: ['#dc3545', '#fd7e14', '#17a2b8', '#28a745', '#6c757d'],
                borderWidth: 2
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

function exportHealthReport() {
    alert('Exporting health report...');
    // Implement export functionality
}

function generateHealthReport() {
    alert('Generating detailed health report...');
    // Implement report generation
}
</script>
@stop
