@extends('layouts.dashboard')

@section('title', 'Crop Plantings')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-sprout mr-2"></i>Crop Plantings</h1>
            <p class="text-muted mb-0">Track crop planting schedules, field assignments, and cultivation progress</p>
        </div>
        <div>
            <a href="{{ route('crop-plantings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record Planting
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
                    <i class="fas fa-sprout"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Plantings</span>
                    <span class="info-box-number">{{ $totalPlantings ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 18%
                        </span>
                        vs last season
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Plantings</span>
                    <span class="info-box-number">{{ $activePlantings ?? '16' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 67%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-leaf"></i> Growing well
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-map-marked-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Acres Planted</span>
                    <span class="info-box-number">{{ $acresPlanted ?? '285' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-expand-arrows-alt"></i> 75% of total
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Harvest Due</span>
                    <span class="info-box-number">{{ $harvestDue ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 33%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Next 30 days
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
                        Planting Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="planted" {{ request('status') == 'planted' ? 'selected' : '' }}>Planted</option>
                                <option value="growing" {{ request('status') == 'growing' ? 'selected' : '' }}>Growing</option>
                                <option value="mature" {{ request('status') == 'mature' ? 'selected' : '' }}>Mature</option>
                                <option value="harvested" {{ request('status') == 'harvested' ? 'selected' : '' }}>Harvested</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search plantings..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Planting Details</th>
                                    <th>Field</th>
                                    <th>Crop</th>
                                    <th>Planting Date</th>
                                    <th>Expected Harvest</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plantings ?? [] as $planting)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-sprout text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $planting->planting_id ?? 'PL-2024-001' }}</div>
                                                <small class="text-muted">{{ $planting->area ?? '12.5' }} acres</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $planting->field->name ?? 'North Field A' }}</div>
                                            <small class="text-muted">{{ $planting->field->location ?? 'North Section' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $planting->crop->name ?? 'Maize' }}</div>
                                            <small class="text-muted">{{ $planting->crop->variety ?? 'KH500-10A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $planting->planting_date ? $planting->planting_date->format('M d, Y') : 'Mar 15, 2024' }}</div>
                                            <small class="text-muted">{{ $planting->planting_date ? $planting->planting_date->diffForHumans() : '5 months ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $planting->expected_harvest ? $planting->expected_harvest->format('M d, Y') : 'Jul 30, 2024' }}</div>
                                            <small class="text-muted">
                                                @php
                                                    $harvestDate = $planting->expected_harvest ?? now()->addDays(15);
                                                    $daysLeft = now()->diffInDays($harvestDate, false);
                                                @endphp
                                                @if($daysLeft > 0)
                                                    <span class="text-info">{{ $daysLeft }} days left</span>
                                                @else
                                                    <span class="text-success">Ready to harvest</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $planting->status ?? 'growing';
                                            $statusColors = [
                                                'planted' => 'info',
                                                'growing' => 'success',
                                                'mature' => 'warning',
                                                'harvested' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('crop-plantings.show', $planting->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('crop-plantings.edit', $planting->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $planting->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-sprout fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Planting Records Found</h5>
                                            <p class="text-muted">Start recording your crop plantings and cultivation activities.</p>
                                            <a href="{{ route('crop-plantings.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Record First Planting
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportPlantings()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printPlantings()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($plantings ?? []) }} planting records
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
                        Planting Status
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="plantingChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Upcoming Harvests
                    </h3>
                </div>
                <div class="card-body">
                    <div class="upcoming-harvests">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Maize - North Field A</div>
                                <div class="text-muted small">12.5 acres planted</div>
                                <small class="text-success"><i class="fas fa-calendar-check"></i> Due in 15 days</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Beans - South Field B</div>
                                <div class="text-muted small">8.2 acres planted</div>
                                <small class="text-warning"><i class="fas fa-calendar-check"></i> Due in 25 days</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Wheat - East Field C</div>
                                <div class="text-muted small">15.3 acres planted</div>
                                <small class="text-info"><i class="fas fa-calendar-check"></i> Due in 35 days</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('crop-plantings.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Planting
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Planting Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">285</h5>
                                <span class="description-text text-success">ACRES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">16</h5>
                                <span class="description-text text-info">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-warning">HARVEST DUE</span>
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
    var ctx = document.getElementById('plantingChart').getContext('2d');
    var plantingChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Growing', 'Mature', 'Planted', 'Harvested'],
            datasets: [{
                data: [16, 5, 3, 2],
                backgroundColor: ['#28a745', '#ffc107', '#17a2b8', '#6c757d'],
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

function confirmDelete(plantingId) {
    if (confirm('Are you sure you want to delete this planting record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/crop-plantings/' + plantingId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportPlantings() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printPlantings() {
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
