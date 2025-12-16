@extends('layouts.dashboard')

@section('title', 'Vaccinations')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>Vaccinations</h1>
            <p class="text-muted mb-0">Track and manage livestock vaccination schedules and immunization records</p>
        </div>
        <div>
            <a href="{{ route('vaccinations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Vaccination
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-syringe"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Vaccinations</span>
                    <span class="info-box-number">{{ $totalVaccinations ?? '234' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 15%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Up-to-date</span>
                    <span class="info-box-number">{{ $upToDate ?? '45' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 90%
                        </span>
                        compliance rate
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
                    <span class="info-box-text">Due Soon</span>
                    <span class="info-box-number">{{ $dueSoon ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Next 7 days
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Overdue</span>
                    <span class="info-box-number">{{ $overdue ?? '3' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-exclamation"></i> Needs attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Vaccinations Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Vaccination Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="vaccine_filter">
                                <option value="">All Vaccines</option>
                                <option value="FMD" {{ request('vaccine_type') == 'FMD' ? 'selected' : '' }}>FMD</option>
                                <option value="LSD" {{ request('vaccine_type') == 'LSD' ? 'selected' : '' }}>LSD</option>
                                <option value="Anthrax" {{ request('vaccine_type') == 'Anthrax' ? 'selected' : '' }}>Anthrax</option>
                                <option value="Blackleg" {{ request('vaccine_type') == 'Blackleg' ? 'selected' : '' }}>Blackleg</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="cow_filter">
                                <option value="">All Cows</option>
                                @foreach($cows ?? [] as $cow)
                                    <option value="{{ $cow->id }}" {{ request('cow_id') == $cow->id ? 'selected' : '' }}>
                                        {{ $cow->tag_id }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search records..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Vaccination Details</th>
                                    <th>Cow</th>
                                    <th>Vaccine Type</th>
                                    <th>Administrator</th>
                                    <th>Next Due</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vaccinations ?? [] as $vaccination)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-syringe text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">VAC-{{ $vaccination->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $vaccination->vaccination_date ? $vaccination->vaccination_date->format('M d, Y') : 'Sep 12, 2024' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $vaccination->cow->tag_id ?? 'COW-001' }}</div>
                                            <small class="text-muted">{{ $vaccination->cow->name ?? 'Bessie' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $vaccination->vaccine_type ?? 'FMD' }}</div>
                                            <small class="text-muted">Batch: {{ $vaccination->batch_number ?? 'B2024-09' }}</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">{{ $vaccination->administered_by ?? 'Dr. Smith' }}</td>
                                    <td>
                                        @php 
                                            $nextDate = $vaccination->next_vaccination_date ?? now()->addMonths(6);
                                            $daysUntil = now()->diffInDays($nextDate, false);
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold">{{ $nextDate->format('M d, Y') }}</div>
                                            <small class="text-muted">
                                                @if($daysUntil < 0)
                                                    {{ abs($daysUntil) }} days overdue
                                                @elseif($daysUntil <= 7)
                                                    {{ $daysUntil }} days left
                                                @else
                                                    {{ $daysUntil }} days left
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            if($daysUntil < 0) {
                                                $status = 'overdue';
                                                $statusColor = 'danger';
                                            } elseif($daysUntil <= 7) {
                                                $status = 'due soon';
                                                $statusColor = 'warning';
                                            } else {
                                                $status = 'current';
                                                $statusColor = 'success';
                                            }
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('vaccinations.show', $vaccination->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('vaccinations.edit', $vaccination->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $vaccination->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-syringe fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Vaccination Records Found</h5>
                                            <p class="text-muted">Start recording vaccinations to track livestock immunization.</p>
                                            <a href="{{ route('vaccinations.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Vaccination
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportVaccinations()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printVaccinations()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($vaccinations ?? []) }} vaccination records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Vaccination Schedule -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Vaccination Schedule
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="vaccination-calendar" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="vaccinationChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Upcoming Vaccinations -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Upcoming Vaccinations
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="upcoming-vaccinations">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">COW-032 - FMD</div>
                                <div class="text-muted small">Due 2 days ago</div>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">COW-018 - LSD</div>
                                <div class="text-muted small">Due in 3 days</div>
                                <small class="text-warning"><i class="fas fa-clock"></i> Due soon</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">COW-025 - Anthrax</div>
                                <div class="text-muted small">Due in 10 days</div>
                                <small class="text-info"><i class="fas fa-calendar"></i> Scheduled</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('vaccinations.create') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-plus mr-1"></i>Schedule Vaccination
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Vaccination Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Vaccination Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">90%</h5>
                                <span class="description-text text-success">COMPLIANCE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">15</h5>
                                <span class="description-text text-info">THIS MONTH</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">8</h5>
                                <span class="description-text">VACCINE TYPES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">234</h5>
                                <span class="description-text">TOTAL</span>
                            </div>
                        </div>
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
.vaccination-calendar {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Vaccination Chart
$(function() {
    var ctx = document.getElementById('vaccinationChart').getContext('2d');
    var vaccinationChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['FMD', 'LSD', 'Anthrax', 'Blackleg', 'Rabies'],
            datasets: [{
                label: 'Vaccinations',
                data: [45, 32, 28, 24, 15],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d'],
                borderWidth: 2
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
                        text: 'Number of Vaccinations'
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

// Quick actions
function confirmDelete(vaccinationId) {
    if (confirm('Are you sure you want to delete this vaccination record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/livestock/vaccinations/' + vaccinationId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportVaccinations() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printVaccinations() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="vaccine_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('vaccine_type', this.value);
    } else {
        params.delete('vaccine_type');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="cow_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('cow_id', this.value);
    } else {
        params.delete('cow_id');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('search', this.value);
        } else {
            params.delete('search');
        }
        window.location.search = params.toString();
    }
});
</script>
@stop
