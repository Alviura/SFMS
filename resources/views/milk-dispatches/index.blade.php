@extends('layouts.dashboard')

@section('title', 'Milk Dispatches')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shipping-fast mr-2"></i>Milk Dispatches</h1>
            <p class="text-muted mb-0">Track and manage milk dispatch records and deliveries</p>
        </div>
        <div>
            <a href="{{ route('milk-dispatches.dispatches.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Create Dispatch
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
                    <i class="fas fa-shipping-fast"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Dispatches</span>
                    <span class="info-box-number">{{ $totalDispatches ?? '245' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 92%"></div>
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
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Volume Dispatched</span>
                    <span class="info-box-number">{{ $totalVolume ?? '42,850' }}L</span>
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
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Delivered</span>
                    <span class="info-box-number">{{ $deliveredCount ?? '218' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 89%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-thumbs-up"></i> 89% success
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
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pendingCount ?? '27' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 22%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> In transit
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Milk Dispatches Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Dispatch Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="customer_filter">
                                <option value="">All Customers</option>
                                <option value="dairy-co" {{ request('customer') == 'dairy-co' ? 'selected' : '' }}>Dairy Co-op</option>
                                <option value="milk-plus" {{ request('customer') == 'milk-plus' ? 'selected' : '' }}>Milk Plus</option>
                                <option value="fresh-dairy" {{ request('customer') == 'fresh-dairy' ? 'selected' : '' }}>Fresh Dairy</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search dispatches..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Dispatch Details</th>
                                    <th>Customer</th>
                                    <th>Volume</th>
                                    <th>Dispatch Date</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($milkDispatches ?? [] as $dispatch)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-shipping-fast text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">MD-{{ $dispatch->id ?? '001' }}</div>
                                                <small class="text-muted">Dispatch #{{ $dispatch->dispatch_number ?? 'DSP-2024-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $dispatch->customer->name ?? 'Dairy Co-operative' }}</div>
                                            <small class="text-muted">{{ $dispatch->customer->location ?? 'Nairobi, Kenya' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $dispatch->quantity ?? '1,850' }}L</div>
                                            <small class="text-muted">
                                                @php $volume = $dispatch->quantity ?? 1850; @endphp
                                                @if($volume >= 2000)
                                                    <span class="text-success">Large batch</span>
                                                @elseif($volume >= 1000)
                                                    <span class="text-info">Medium batch</span>
                                                @else
                                                    <span class="text-warning">Small batch</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $dispatch->dispatch_date ? $dispatch->dispatch_date->format('M d, Y') : 'Sep 16, 2024' }}</div>
                                            <small class="text-muted">{{ $dispatch->dispatch_time ?? '06:30 AM' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $dispatch->driver->name ?? 'John Doe' }}</div>
                                            <small class="text-muted">{{ $dispatch->vehicle->plate_number ?? 'KCB 123X' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $dispatch->status ?? 'pending';
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'in_transit' => 'info',
                                                'delivered' => 'success',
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
                                            <a href="{{ route('milk-dispatches.dispatches.show', $dispatch->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-dispatches.dispatches.edit', $dispatch->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $dispatch->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-shipping-fast fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Dispatches Found</h5>
                                            <p class="text-muted">Start creating dispatch records to track deliveries.</p>
                                            <a href="{{ route('milk-dispatches.dispatches.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Create First Dispatch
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportDispatches()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printDispatches()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($milkDispatches ?? []) }} dispatch records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Dispatch Status Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Dispatch Status
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dispatch-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="dispatchChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Recent Activities -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Recent Activities
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="recent-activities">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">DSP-2024-045 Delivered</div>
                                <div class="text-muted small">1,850L to Dairy Co-op</div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> 2 minutes ago</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">DSP-2024-046 In Transit</div>
                                <div class="text-muted small">2,200L to Fresh Dairy</div>
                                <small class="text-info"><i class="fas fa-truck"></i> 15 minutes ago</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">DSP-2024-047 Created</div>
                                <div class="text-muted small">1,650L to Milk Plus</div>
                                <small class="text-warning"><i class="fas fa-plus"></i> 30 minutes ago</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-dispatches.dispatches.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>New Dispatch
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Dispatch Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Dispatch Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">245</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">89%</h5>
                                <span class="description-text text-success">SUCCESS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">42,850L</h5>
                                <span class="description-text">VOLUME</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">27</h5>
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
.dispatch-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Dispatch Status Chart
$(function() {
    var ctx = document.getElementById('dispatchChart').getContext('2d');
    var dispatchChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Delivered', 'In Transit', 'Pending', 'Cancelled'],
            datasets: [{
                data: [218, 15, 27, 5],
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

// Quick actions
function confirmDelete(dispatchId) {
    if (confirm('Are you sure you want to delete this dispatch record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk/dispatches/' + dispatchId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportDispatches() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printDispatches() {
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

document.querySelector('select[name="customer_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('customer', this.value);
    } else {
        params.delete('customer');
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
