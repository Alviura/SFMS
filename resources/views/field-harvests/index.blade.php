@extends('layouts.dashboard')

@section('title', 'Field Harvests')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-cut mr-2"></i>Field Harvests</h1>
            <p class="text-muted mb-0">Track harvest activities, crop yields, and post-harvest processing</p>
        </div>
        <div>
            <a href="{{ route('field-harvests.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record Harvest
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
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Harvests</span>
                    <span class="info-box-number">{{ $totalHarvests ?? '48' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 15%
                        </span>
                        vs last season
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight-hanging"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Yield</span>
                    <span class="info-box-number">{{ $totalYield ?? '2,845' }} tons</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Above target
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Estimated Value</span>
                    <span class="info-box-number">KSh {{ $estimatedValue ?? '8.5' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Market value
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-chart-bar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg. Yield/Acre</span>
                    <span class="info-box-number">{{ $avgYieldPerAcre ?? '28.5' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-trophy"></i> Excellent
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Harvest Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="crop_filter">
                                <option value="">All Crops</option>
                                <option value="maize" {{ request('crop') == 'maize' ? 'selected' : '' }}>Maize</option>
                                <option value="beans" {{ request('crop') == 'beans' ? 'selected' : '' }}>Beans</option>
                                <option value="wheat" {{ request('crop') == 'wheat' ? 'selected' : '' }}>Wheat</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search harvests..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Harvest Details</th>
                                    <th>Field</th>
                                    <th>Crop</th>
                                    <th>Harvest Date</th>
                                    <th>Yield</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($harvests ?? [] as $harvest)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-cut text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $harvest->harvest_id ?? 'H-2024-001' }}</div>
                                                <small class="text-muted">{{ $harvest->area_harvested ?? '15.2' }} acres harvested</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $harvest->field->name ?? 'North Field A' }}</div>
                                            <small class="text-muted">{{ $harvest->field->location ?? 'North Section' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $harvest->crop->name ?? 'Maize' }}</div>
                                            <small class="text-muted">{{ $harvest->crop->variety ?? 'KH500-10A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $harvest->harvest_date ? $harvest->harvest_date->format('M d, Y') : 'Sep 10, 2024' }}</div>
                                            <small class="text-muted">{{ $harvest->harvest_date ? $harvest->harvest_date->diffForHumans() : '7 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $harvest->total_yield ?? '425' }} tons</div>
                                            <small class="text-muted">{{ number_format(($harvest->total_yield ?? 425) / ($harvest->area_harvested ?? 15.2), 1) }} tons/acre</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $harvest->status ?? 'completed';
                                            $statusColors = [
                                                'completed' => 'success',
                                                'in_progress' => 'info',
                                                'scheduled' => 'warning',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('field-harvests.show', $harvest->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('field-harvests.edit', $harvest->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $harvest->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-cut fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Harvest Records Found</h5>
                                            <p class="text-muted">Start recording your harvest activities and crop yields.</p>
                                            <a href="{{ route('field-harvests.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Record First Harvest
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportHarvests()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printHarvests()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($harvests ?? []) }} harvest records
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Harvest Status
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="harvestChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Performing Fields
                    </h3>
                </div>
                <div class="card-body">
                    <div class="top-fields">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">North Field A</div>
                                <div class="text-muted small">Maize - 32.5 tons/acre</div>
                                <small class="text-success"><i class="fas fa-trophy"></i> Highest yield</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">South Field B</div>
                                <div class="text-muted small">Beans - 28.8 tons/acre</div>
                                <small class="text-info"><i class="fas fa-medal"></i> Second best</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">East Field C</div>
                                <div class="text-muted small">Wheat - 25.2 tons/acre</div>
                                <small class="text-warning"><i class="fas fa-award"></i> Good performance</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('field-harvests.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Harvest
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Harvest Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">48</h5>
                                <span class="description-text text-primary">HARVESTS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2,845</h5>
                                <span class="description-text text-success">TONS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">28.5</h5>
                                <span class="description-text text-info">AVG/ACRE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">8.5M</h5>
                                <span class="description-text text-warning">VALUE</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    var ctx = document.getElementById('harvestChart').getContext('2d');
    var harvestChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Scheduled', 'Cancelled'],
            datasets: [{
                data: [42, 4, 2, 0],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545'],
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

function confirmDelete(harvestId) {
    if (confirm('Are you sure you want to delete this harvest record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/field-harvests/' + harvestId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportHarvests() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printHarvests() {
    window.print();
}

document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="crop_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('crop', this.value);
    } else {
        params.delete('crop');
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
