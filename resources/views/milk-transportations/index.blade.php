@extends('layouts.dashboard')

@section('title', 'Milk Transportation')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck mr-2"></i>Milk Transportation</h1>
            <p class="text-muted mb-0">Track milk deliveries and transportation routes</p>
        </div>
        <div>
            <a href="{{ route('milk-transportations.transportations.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Schedule Transportation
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
                    <i class="fas fa-truck"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Transportations</span>
                    <span class="info-box-number">{{ $totalTransportations ?? '18' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 12%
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
                    <span class="info-box-text">Successfully Delivered</span>
                    <span class="info-box-number">{{ $deliveredTransportations ?? '15' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 83%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 5%
                        </span>
                        vs last month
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
                    <span class="info-box-text">In Transit</span>
                    <span class="info-box-number">{{ $pendingTransportations ?? '2' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 11%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-caret-down"></i> 3
                        </span>
                        from yesterday
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Volume This Week</span>
                    <span class="info-box-number">{{ number_format($totalVolume ?? 2450) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 8%
                        </span>
                        vs last week
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Transportation Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Transportation Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;">
                                <option value="">All Vehicles</option>
                                <option value="truck1">Truck 001</option>
                                <option value="truck2">Truck 002</option>
                                <option value="van1">Van 001</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;">
                                <option value="">All Status</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="in_transit">In Transit</option>
                                <option value="delivered">Delivered</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Transport ID</th>
                                    <th>Vehicle</th>
                                    <th>Route</th>
                                    <th>Volume</th>
                                    <th>Departure</th>
                                    <th>Status</th>
                                    <th>Driver</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transportations ?? [] as $transport)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-truck text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">#MT{{ str_pad($transport->id ?? 1, 4, '0', STR_PAD_LEFT) }}</div>
                                                <small class="text-muted">{{ $transport->created_at ? $transport->created_at->format('M d, Y') : date('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $transport->vehicle->make ?? 'Toyota' }} {{ $transport->vehicle->model ?? 'Truck' }}</div>
                                            <small class="text-muted">{{ $transport->vehicle->license_plate ?? 'TRK-001' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $transport->destination ?? 'Dairy Processing Plant' }}</div>
                                            <small class="text-muted">{{ number_format($transport->distance ?? 45, 1) }} km</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-primary">{{ number_format($transport->volume ?? 150) }}L</td>
                                    <td>
                                        <div>
                                            <div>{{ $transport->departure_date ? $transport->departure_date->format('M d, Y') : date('M d, Y') }}</div>
                                            <small class="text-muted">{{ $transport->departure_time ?? '06:00 AM' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php $status = $transport->status ?? 'scheduled'; @endphp
                                        <span class="badge badge-{{ $status == 'delivered' ? 'success' : ($status == 'in_transit' ? 'info' : ($status == 'delayed' ? 'warning' : 'secondary')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $transport->driver_name ?? 'John Smith' }}</div>
                                            <small class="text-muted">{{ $transport->driver_phone ?? '+1 234-567-8900' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('milk-transportations.transportations.show', $transport->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-transportations.transportations.edit', $transport->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($status == 'scheduled')
                                            <button class="btn btn-sm btn-success" onclick="startTransportation({{ $transport->id ?? 1 }})">
                                                <i class="fas fa-play"></i>
                                            </button>
                                            @endif
                                            @if($status == 'in_transit')
                                            <button class="btn btn-sm btn-primary" onclick="markDelivered({{ $transport->id ?? 1 }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            @endif
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $transport->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Transportation Records</h5>
                                            <p class="text-muted">Start by scheduling your first milk transportation.</p>
                                            <a href="{{ route('milk-transportations.transportations.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Schedule Transportation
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
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($transportations ?? []) }} transportation records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Live Transportation Map -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map-marked-alt mr-1"></i>
                        Live Transportation Map
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="transportation-map bg-light rounded p-4 text-center" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                        <div>
                            <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                            <h6>Live Transportation Map</h6>
                            <p class="text-muted mb-3">Real-time tracking of milk transportation vehicles</p>
                            <div class="d-flex justify-content-center">
                                <div class="mr-3">
                                    <span class="badge badge-info">2</span>
                                    <small class="text-muted ml-1">In Transit</small>
                                </div>
                                <div>
                                    <span class="badge badge-success">15</span>
                                    <small class="text-muted ml-1">Delivered</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Active Routes -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-route mr-1"></i>
                        Active Routes
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="active-routes">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">Route A - Processing Plant</div>
                                <div class="text-muted small">Toyota Truck (TRK-001)</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 75%"></div>
                                </div>
                                <small class="text-muted">ETA: 45 minutes</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">Route B - Retail Center</div>
                                <div class="text-muted small">Isuzu Van (VAN-002)</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 30%"></div>
                                </div>
                                <small class="text-muted">ETA: 1.5 hours</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-eye mr-1"></i>View All Routes
                    </button>
                </div>
            </div>
            <!-- /.card -->

            <!-- Transportation Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Today's Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $pendingTransportations ?? '2' }}</h5>
                                <span class="description-text text-info">IN TRANSIT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $deliveredTransportations ?? '15' }}</h5>
                                <span class="description-text text-success">DELIVERED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ number_format($totalVolume ?? 2450) }}L</h5>
                                <span class="description-text">TOTAL VOLUME</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $totalTransportations ?? '18' }}</h5>
                                <span class="description-text">TOTAL TRIPS</span>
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
        .transportation-map {
            border: 2px dashed #dee2e6;
        }
    </style>
@stop

@section('js')
<script>
// Quick actions
function startTransportation(id) {
    if (confirm('Start this transportation journey?')) {
        // Update status to in_transit
        fetch('/milk-transportations/' + id + '/start', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(() => location.reload());
    }
}

function markDelivered(id) {
    if (confirm('Mark this transportation as delivered?')) {
        fetch('/milk-transportations/' + id + '/delivered', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(() => location.reload());
    }
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this transportation record?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk-transportations/' + id;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@stop
