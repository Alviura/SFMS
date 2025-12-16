@extends('layouts.dashboard')

@section('title', 'Calvings')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-baby mr-2"></i>Calvings</h1>
            <p class="text-muted mb-0">Track and manage calving records and birth monitoring activities</p>
        </div>
        <div>
            <a href="{{ route('calvings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Calving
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
                    <i class="fas fa-baby"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Calvings</span>
                    <span class="info-box-number">{{ $totalCalvings ?? '156' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
                        </span>
                        vs last year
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
                    <span class="info-box-number">{{ $successfulCalvings ?? '142' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> 91%
                        </span>
                        success rate
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-venus-mars"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Male/Female</span>
                    <span class="info-box-number">{{ $maleCount ?? '78' }}/{{ $femaleCount ?? '78' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 50%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-balance-scale"></i> Balanced
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">This Month</span>
                    <span class="info-box-number">{{ $thisMonth ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar"></i> Recent births
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Calvings Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Calving Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="successful" {{ request('status') == 'successful' ? 'selected' : '' }}>Successful</option>
                                <option value="assisted" {{ request('status') == 'assisted' ? 'selected' : '' }}>Assisted</option>
                                <option value="complicated" {{ request('status') == 'complicated' ? 'selected' : '' }}>Complicated</option>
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
                                    <th>Calving Details</th>
                                    <th>Mother</th>
                                    <th>Calf Info</th>
                                    <th>Birth Weight</th>
                                    <th>Difficulty</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($calvings ?? [] as $calving)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-baby text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">CALV-{{ $calving->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $calving->calving_date ? $calving->calving_date->format('M d, Y') : 'Sep 08, 2024' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $calving->cow->tag_id ?? 'COW-001' }}</div>
                                            <small class="text-muted">{{ $calving->cow->name ?? 'Bessie' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">
                                                @if(($calving->calf_gender ?? 'male') == 'male')
                                                    <i class="fas fa-mars text-primary"></i> Male
                                                @else
                                                    <i class="fas fa-venus text-pink"></i> Female
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ $calving->calf_tag_id ?? 'CALF-001' }}</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold">{{ $calving->birth_weight ?? '35' }} kg</td>
                                    <td>
                                        @php 
                                            $difficulty = $calving->calving_difficulty ?? 'easy';
                                            $difficultyColors = [
                                                'easy' => 'success',
                                                'moderate' => 'warning', 
                                                'difficult' => 'danger',
                                                'assisted' => 'info'
                                            ];
                                            $difficultyColor = $difficultyColors[$difficulty] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $difficultyColor }}">
                                            {{ ucfirst($difficulty) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $calving->status ?? 'successful';
                                            $statusColors = [
                                                'successful' => 'success',
                                                'assisted' => 'warning', 
                                                'complicated' => 'danger',
                                                'ongoing' => 'info'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('calvings.show', $calving->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('calvings.edit', $calving->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $calving->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-baby fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Calving Records Found</h5>
                                            <p class="text-muted">Start recording calvings to track birth activities.</p>
                                            <a href="{{ route('calvings.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Calving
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportCalvings()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printCalvings()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($calvings ?? []) }} calving records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Birth Statistics Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Birth Statistics
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="calving-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="calvingChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Calvings -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Recent Calvings
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="recent-calvings">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">COW-032 - Female Calf</div>
                                <div class="text-muted small">Born 2 days ago - 38kg</div>
                                <small class="text-success"><i class="fas fa-check"></i> Successful birth</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">COW-018 - Male Calf</div>
                                <div class="text-muted small">Born 5 days ago - 42kg</div>
                                <small class="text-warning"><i class="fas fa-hand-paper"></i> Assisted birth</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-primary">COW-025 - Female Calf</div>
                                <div class="text-muted small">Born 1 week ago - 36kg</div>
                                <small class="text-success"><i class="fas fa-heart"></i> Healthy calf</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('calvings.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Record New Birth
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Calving Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Calving Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">91%</h5>
                                <span class="description-text text-success">SUCCESS RATE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">37kg</h5>
                                <span class="description-text text-info">AVG WEIGHT</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">8</h5>
                                <span class="description-text">THIS MONTH</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">156</h5>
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
.calving-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Calving Statistics Chart
$(function() {
    var ctx = document.getElementById('calvingChart').getContext('2d');
    var calvingChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [78, 78],
                backgroundColor: ['#007bff', '#e91e63'],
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
function confirmDelete(calvingId) {
    if (confirm('Are you sure you want to delete this calving record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/livestock/calvings/' + calvingId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportCalvings() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printCalvings() {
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
