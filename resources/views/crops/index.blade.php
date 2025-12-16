@extends('layouts.dashboard')

@section('title', 'Crop Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-leaf mr-2"></i>Crop Management</h1>
            <p class="text-muted mb-0">Manage crop varieties, planting schedules, and agricultural production planning</p>
        </div>
        <div>
            <a href="{{ route('crops.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Crop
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
                    <i class="fas fa-leaf"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Crops</span>
                    <span class="info-box-number">{{ $totalCrops ?? '18' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 22%
                        </span>
                        vs last year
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
                    <span class="info-box-text">Currently Growing</span>
                    <span class="info-box-number">{{ $activeCrops ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 67%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-sprout"></i> Growing season
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-cut"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Ready to Harvest</span>
                    <span class="info-box-number">{{ $harvestReady ?? '5' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 28%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar-check"></i> This week
                        </span>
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
                    <span class="info-box-text">Planning Stage</span>
                    <span class="info-box-number">{{ $planningCrops ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 44%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar-alt"></i> Next season
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Crops Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Crop Directory
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="growing" {{ request('status') == 'growing' ? 'selected' : '' }}>Growing</option>
                                <option value="harvest_ready" {{ request('status') == 'harvest_ready' ? 'selected' : '' }}>Harvest Ready</option>
                                <option value="harvested" {{ request('status') == 'harvested' ? 'selected' : '' }}>Harvested</option>
                                <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>Planning</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="cereal" {{ request('type') == 'cereal' ? 'selected' : '' }}>Cereal</option>
                                <option value="legume" {{ request('type') == 'legume' ? 'selected' : '' }}>Legume</option>
                                <option value="vegetable" {{ request('type') == 'vegetable' ? 'selected' : '' }}>Vegetable</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search crops..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Crop Details</th>
                                    <th>Type</th>
                                    <th>Season</th>
                                    <th>Growth Stage</th>
                                    <th>Expected Yield</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($crops ?? [] as $crop)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-leaf text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $crop->name ?? 'Maize' }}</div>
                                                <small class="text-muted">{{ $crop->variety ?? 'KH500-10A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $type = $crop->type ?? 'cereal';
                                            $typeColors = [
                                                'cereal' => 'primary',
                                                'legume' => 'success',
                                                'vegetable' => 'info',
                                                'fruit' => 'warning'
                                            ];
                                            $typeColor = $typeColors[$type] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $typeColor }}">
                                            {{ ucfirst($type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $crop->season ?? 'Long Rains' }}</div>
                                            <small class="text-muted">{{ $crop->planting_date ? $crop->planting_date->format('M d') : 'Mar 15' }} - {{ $crop->harvest_date ? $crop->harvest_date->format('M d') : 'Jul 30' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $growthStage = $crop->growth_stage ?? 'vegetative';
                                            $stageColors = [
                                                'germination' => 'info',
                                                'vegetative' => 'success',
                                                'flowering' => 'warning',
                                                'maturity' => 'primary'
                                            ];
                                            $stageColor = $stageColors[$growthStage] ?? 'secondary';
                                            $stageProgress = [
                                                'germination' => 25,
                                                'vegetative' => 50,
                                                'flowering' => 75,
                                                'maturity' => 100
                                            ][$growthStage] ?? 50;
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $growthStage)) }}</div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-{{ $stageColor }}" style="width: {{ $stageProgress }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $crop->expected_yield ?? '85' }} bags/acre</div>
                                            <small class="text-muted">Est. {{ number_format(($crop->expected_yield ?? 85) * 2.4) }} kg/ha</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $crop->status ?? 'growing';
                                            $statusColors = [
                                                'growing' => 'success',
                                                'harvest_ready' => 'info',
                                                'harvested' => 'secondary',
                                                'planning' => 'warning'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('crops.show', $crop->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('crops.edit', $crop->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $crop->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-leaf fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Crops Found</h5>
                                            <p class="text-muted">Start managing your crop varieties and agricultural planning.</p>
                                            <a href="{{ route('crops.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Crop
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportCrops()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printCrops()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($crops ?? []) }} crop records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Crop Distribution Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Crop Status Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="crop-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="cropChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Seasonal Activities -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Seasonal Activities
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="seasonal-activities">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Maize Harvest</div>
                                <div class="text-muted small">Ready in North Field A</div>
                                <small class="text-success"><i class="fas fa-cut"></i> Due this week</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Bean Planting</div>
                                <div class="text-muted small">Short rains preparation</div>
                                <small class="text-info"><i class="fas fa-seedling"></i> Next month</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Wheat Monitoring</div>
                                <div class="text-muted small">Flowering stage active</div>
                                <small class="text-warning"><i class="fas fa-eye"></i> Ongoing</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('crops.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Crop
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Crop Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Crop Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">18</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">12</h5>
                                <span class="description-text text-success">GROWING</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">5</h5>
                                <span class="description-text text-info">HARVEST</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-warning">PLANNING</span>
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
.crop-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Crop Distribution Chart
$(function() {
    var ctx = document.getElementById('cropChart').getContext('2d');
    var cropChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Growing', 'Harvest Ready', 'Planning', 'Harvested'],
            datasets: [{
                data: [12, 5, 8, 3],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#6c757d'],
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
function confirmDelete(cropId) {
    if (confirm('Are you sure you want to delete this crop record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/crops/' + cropId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportCrops() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printCrops() {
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

document.querySelector('select[name="type_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('type', this.value);
    } else {
        params.delete('type');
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
