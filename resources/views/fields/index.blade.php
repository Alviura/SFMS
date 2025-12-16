@extends('layouts.dashboard')

@section('title', 'Field Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Field Management</h1>
            <p class="text-muted mb-0">Manage farm fields, acreage, soil conditions, and agricultural planning</p>
        </div>
        <div>
            <a href="{{ route('fields.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Field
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
                    <i class="fas fa-map"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Fields</span>
                    <span class="info-box-number">{{ $totalFields ?? '15' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 12%
                        </span>
                        vs last season
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-ruler-combined"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Acreage</span>
                    <span class="info-box-number">{{ $totalAcreage ?? '485' }} ac</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-expand-arrows-alt"></i> 485 acres
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Fields</span>
                    <span class="info-box-number">{{ $activeFields ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-leaf"></i> 80% utilized
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-pause-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Fallow Fields</span>
                    <span class="info-box-number">{{ $fallowFields ?? '3' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 20%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Resting period
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Fields Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Field Directory
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="fallow" {{ request('status') == 'fallow' ? 'selected' : '' }}>Fallow</option>
                                <option value="prepared" {{ request('status') == 'prepared' ? 'selected' : '' }}>Prepared</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="soil_filter">
                                <option value="">All Soil Types</option>
                                <option value="loamy" {{ request('soil') == 'loamy' ? 'selected' : '' }}>Loamy</option>
                                <option value="clay" {{ request('soil') == 'clay' ? 'selected' : '' }}>Clay</option>
                                <option value="sandy" {{ request('soil') == 'sandy' ? 'selected' : '' }}>Sandy</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search fields..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Field Details</th>
                                    <th>Location</th>
                                    <th>Size</th>
                                    <th>Soil Type</th>
                                    <th>Current Crop</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fields ?? [] as $field)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-map text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $field->name ?? 'North Field A' }}</div>
                                                <small class="text-muted">{{ $field->field_number ?? 'F-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $field->location ?? 'North Section' }}</div>
                                            <small class="text-muted">{{ $field->coordinates ?? 'GPS: -1.2921, 36.8219' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $field->size ?? '25.5' }} acres</div>
                                            <small class="text-muted">{{ number_format(($field->size ?? 25.5) * 0.4047, 1) }} hectares</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $soilType = $field->soil_type ?? 'loamy';
                                            $soilColors = [
                                                'loamy' => 'success',
                                                'clay' => 'info',
                                                'sandy' => 'warning'
                                            ];
                                            $soilColor = $soilColors[$soilType] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $soilColor }}">
                                            {{ ucfirst($soilType) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $field->current_crop ?? 'Maize' }}</div>
                                            <small class="text-muted">{{ $field->planting_date ? $field->planting_date->format('M d') : 'Mar 15' }} - {{ $field->harvest_date ? $field->harvest_date->format('M d') : 'Jul 20' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $field->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'fallow' => 'warning',
                                                'prepared' => 'info',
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
                                            <a href="{{ route('fields.show', $field->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('fields.edit', $field->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $field->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-seedling fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Fields Found</h5>
                                            <p class="text-muted">Start managing your agricultural fields and crop planning.</p>
                                            <a href="{{ route('fields.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Field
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportFields()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printFields()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($fields ?? []) }} field records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Field Distribution Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Field Status Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="field-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="fieldChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Activities -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Field Activities
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="field-activities">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">North Field A</div>
                                <div class="text-muted small">Planting completed - Maize</div>
                                <small class="text-success"><i class="fas fa-seedling"></i> 3 days ago</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">South Field B</div>
                                <div class="text-muted small">Soil preparation underway</div>
                                <small class="text-info"><i class="fas fa-tractor"></i> 1 week ago</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">West Field C</div>
                                <div class="text-muted small">Harvest completed - Wheat</div>
                                <small class="text-warning"><i class="fas fa-cut"></i> 2 weeks ago</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('fields.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Field
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Field Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Field Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">15</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">485</h5>
                                <span class="description-text text-success">ACRES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">12</h5>
                                <span class="description-text text-info">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">3</h5>
                                <span class="description-text text-warning">FALLOW</span>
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
.field-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Field Distribution Chart
$(function() {
    var ctx = document.getElementById('fieldChart').getContext('2d');
    var fieldChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Fallow', 'Prepared', 'Harvested'],
            datasets: [{
                data: [12, 3, 2, 1],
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

// Quick actions
function confirmDelete(fieldId) {
    if (confirm('Are you sure you want to delete this field record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/fields/' + fieldId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportFields() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printFields() {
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

document.querySelector('select[name="soil_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('soil', this.value);
    } else {
        params.delete('soil');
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
