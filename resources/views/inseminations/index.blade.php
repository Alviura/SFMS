@extends('layouts.dashboard')

@section('title', 'Inseminations')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heart mr-2"></i>Inseminations</h1>
            <p class="text-muted mb-0">Track and manage artificial insemination records and breeding activities</p>
        </div>
        <div>
            <a href="{{ route('inseminations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Record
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
                    <i class="fas fa-heart"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Inseminations</span>
                    <span class="info-box-number">{{ $totalInseminations ?? '89' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 8%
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
                    <span class="info-box-text">Successful</span>
                    <span class="info-box-number">{{ $successful ?? '67' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 75%
                        </span>
                        success rate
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
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pending ?? '15' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Awaiting results
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-times-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Failed</span>
                    <span class="info-box-number">{{ $failed ?? '7' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-caret-down"></i> 8%
                        </span>
                        failure rate
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Inseminations Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Insemination Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="successful" {{ request('status') == 'successful' ? 'selected' : '' }}>Successful</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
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
                                    <th>Record Details</th>
                                    <th>Cow</th>
                                    <th>Sire</th>
                                    <th>Technician</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inseminations ?? [] as $insemination)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-heart text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">AI-{{ $insemination->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $insemination->insemination_date ? $insemination->insemination_date->format('M d, Y') : 'Sep 10, 2024' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $insemination->cow->tag_id ?? 'COW-001' }}</div>
                                            <small class="text-muted">{{ $insemination->cow->name ?? 'Bessie' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $insemination->sire_id ?? 'BULL-025' }}</div>
                                            <small class="text-muted">{{ $insemination->sire_breed ?? 'Holstein' }}</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">{{ $insemination->technician ?? 'John Doe' }}</td>
                                    <td>
                                        @php 
                                            $dueDate = $insemination->expected_calving_date ?? now()->addDays(280);
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold">{{ $dueDate->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $dueDate->diffInDays(now()) }} days left</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $insemination->status ?? 'pending';
                                            $statusColors = [
                                                'successful' => 'success',
                                                'pending' => 'warning', 
                                                'failed' => 'danger',
                                                'confirmed' => 'success'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('inseminations.show', $insemination->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('inseminations.edit', $insemination->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $insemination->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Insemination Records Found</h5>
                                            <p class="text-muted">Start recording inseminations to track breeding activities.</p>
                                            <a href="{{ route('inseminations.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Record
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportInseminations()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printInseminations()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($inseminations ?? []) }} insemination records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Success Rate Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Success Rate Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="insemination-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="inseminationChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Upcoming Due Dates -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Upcoming Due Dates
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="upcoming-due-dates">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">COW-025</div>
                                <div class="text-muted small">Expected: Dec 15, 2024</div>
                                <small class="text-success"><i class="fas fa-calendar"></i> 85 days left</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">COW-032</div>
                                <div class="text-muted small">Expected: Dec 22, 2024</div>
                                <small class="text-info"><i class="fas fa-clock"></i> 92 days left</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">COW-018</div>
                                <div class="text-muted small">Expected: Jan 5, 2025</div>
                                <small class="text-warning"><i class="fas fa-calendar-plus"></i> 106 days left</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('calvings.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-baby mr-1"></i>View Calvings
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Breeding Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Breeding Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">75%</h5>
                                <span class="description-text text-success">SUCCESS RATE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-info">THIS MONTH</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">280</h5>
                                <span class="description-text">DAYS AVG</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">89</h5>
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
.insemination-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Insemination Success Rate Chart
$(function() {
    var ctx = document.getElementById('inseminationChart').getContext('2d');
    var inseminationChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Successful', 'Pending', 'Failed'],
            datasets: [{
                data: [67, 15, 7],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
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

// Quick actions
function confirmDelete(inseminationId) {
    if (confirm('Are you sure you want to delete this insemination record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/livestock/inseminations/' + inseminationId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportInseminations() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printInseminations() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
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
