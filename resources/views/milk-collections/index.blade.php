@extends('layouts.dashboard')

@section('title', 'Milk Collections')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Milk Collections</h1>
            <p class="text-muted mb-0">Track and manage milk collection schedules and operations</p>
        </div>
        <div>
            <a href="{{ route('milk-collections.collections.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Schedule Collection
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
                    <i class="fas fa-truck-loading"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Collections</span>
                    <span class="info-box-number">{{ $totalCollections ?? '156' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 18%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Volume Collected</span>
                    <span class="info-box-number">{{ $totalVolume ?? '85,450' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> High volume
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">On Schedule</span>
                    <span class="info-box-number">{{ $onSchedule ?? '142' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 91%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-check-circle"></i> 91% on time
                        </span>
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
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pendingCollections ?? '14' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 22%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Milk Collections Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Collection Schedule
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="route_filter">
                                <option value="">All Routes</option>
                                <option value="route-1" {{ request('route') == 'route-1' ? 'selected' : '' }}>Route 1</option>
                                <option value="route-2" {{ request('route') == 'route-2' ? 'selected' : '' }}>Route 2</option>
                                <option value="route-3" {{ request('route') == 'route-3' ? 'selected' : '' }}>Route 3</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search collections..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Collection Details</th>
                                    <th>Supplier</th>
                                    <th>Volume</th>
                                    <th>Schedule</th>
                                    <th>Collector</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($milkCollections ?? [] as $collection)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-truck-loading text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">COL-{{ $collection->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $collection->collection_route ?? 'Route 1' }} • {{ $collection->collection_id ?? 'MC-2024-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $collection->supplier->name ?? 'John Mwangi' }}</div>
                                            <small class="text-muted">{{ $collection->supplier->location ?? 'Nakuru Farm' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $collection->quantity ?? '550' }}L</div>
                                            <small class="text-muted">
                                                @php $volume = $collection->quantity ?? 550; @endphp
                                                @if($volume >= 800)
                                                    <span class="text-success">High volume</span>
                                                @elseif($volume >= 400)
                                                    <span class="text-info">Medium volume</span>
                                                @else
                                                    <span class="text-warning">Low volume</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $collection->collection_date ? $collection->collection_date->format('M d, Y') : 'Sep 16, 2024' }}</div>
                                            <small class="text-muted">{{ $collection->collection_time ?? '06:30 AM' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $collection->collector_name ?? 'Peter Njoroge' }}</div>
                                            <small class="text-muted">{{ $collection->collection_center ?? 'Main Center' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $collection->status ?? 'scheduled';
                                            $statusColors = [
                                                'scheduled' => 'warning',
                                                'in_progress' => 'info',
                                                'completed' => 'success',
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
                                            <a href="{{ route('milk-collections.collections.show', $collection->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-collections.collections.edit', $collection->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $collection->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-truck-loading fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Collections Found</h5>
                                            <p class="text-muted">Start scheduling collection routes to optimize milk gathering.</p>
                                            <a href="{{ route('milk-collections.collections.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Schedule First Collection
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportCollections()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printCollections()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($milkCollections ?? []) }} collection records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Collection Routes Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Collection Routes
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="collection-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="collectionChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Today's Schedule -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Today's Schedule
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="todays-schedule">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">06:30 AM - Route 1</div>
                                <div class="text-muted small">John Mwangi • 550L</div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Completed</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">07:15 AM - Route 2</div>
                                <div class="text-muted small">Mary Wanjiku • 720L</div>
                                <small class="text-info"><i class="fas fa-truck"></i> In progress</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">08:00 AM - Route 3</div>
                                <div class="text-muted small">Peter Kimani • 630L</div>
                                <small class="text-warning"><i class="fas fa-clock"></i> Scheduled</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-collections.collections.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>New Collection
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Collection Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Collection Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">156</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">91%</h5>
                                <span class="description-text text-success">ON TIME</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">85,450L</h5>
                                <span class="description-text">VOLUME</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">14</h5>
                                <span class="description-text">PENDING</span>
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
.collection-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Collection Routes Chart
$(function() {
    var ctx = document.getElementById('collectionChart').getContext('2d');
    var collectionChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Route 1', 'Route 2', 'Route 3', 'Route 4'],
            datasets: [{
                data: [45, 38, 42, 31],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#fd7e14'],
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
function confirmDelete(collectionId) {
    if (confirm('Are you sure you want to delete this collection record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk/collections/' + collectionId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportCollections() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printCollections() {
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

document.querySelector('select[name="route_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('route', this.value);
    } else {
        params.delete('route');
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
