@extends('layouts.dashboard')

@section('title', 'Feed Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Feed Management</h1>
            <p class="text-muted mb-0">Monitor and manage feed inventory, quality, and distribution</p>
        </div>
        <div>
            <a href="{{ route('feeds.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Feed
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
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Types</span>
                    <span class="info-box-number">{{ $feedTypes ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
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
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Stock</span>
                    <span class="info-box-number">{{ $totalStock ?? '5,850' }}kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Good stock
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
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">Ksh {{ $totalValue ?? '125,400' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 82%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> High value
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
                    <span class="info-box-text">Low Stock</span>
                    <span class="info-box-number">{{ $lowStock ?? '6' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Need reorder
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Feeds Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Feed Inventory
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="concentrate" {{ request('type') == 'concentrate' ? 'selected' : '' }}>Concentrate</option>
                                <option value="roughage" {{ request('type') == 'roughage' ? 'selected' : '' }}>Roughage</option>
                                <option value="supplement" {{ request('type') == 'supplement' ? 'selected' : '' }}>Supplement</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search feeds..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Feed Details</th>
                                    <th>Type</th>
                                    <th>Stock Level</th>
                                    <th>Unit Price</th>
                                    <th>Nutritional Value</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feeds ?? [] as $feed)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-seedling text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $feed->name ?? 'Dairy Meal' }}</div>
                                                <small class="text-muted">SKU: {{ $feed->sku ?? 'DM-001' }} • {{ $feed->brand ?? 'Premium Brand' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-info">{{ ucfirst($feed->type ?? 'concentrate') }}</span>
                                            <div class="text-muted small mt-1">{{ $feed->category ?? 'Commercial Feed' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $feed->current_stock ?? '450' }}kg</div>
                                            <small class="text-muted">
                                                @php $stock = $feed->current_stock ?? 450; $reorder = $feed->reorder_level ?? 100; @endphp
                                                @if($stock > $reorder)
                                                    <span class="text-success">Good stock</span>
                                                @elseif($stock > 0)
                                                    <span class="text-warning">Low stock</span>
                                                @else
                                                    <span class="text-danger">Out of stock</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">Ksh {{ $feed->unit_price ?? '85' }}/kg</div>
                                            <small class="text-muted">Total: Ksh {{ ($feed->current_stock ?? 450) * ($feed->unit_price ?? 85) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="nutrition-info">
                                            <small class="d-block text-muted">Protein: {{ $feed->protein_content ?? '18' }}%</small>
                                            <small class="d-block text-muted">Energy: {{ $feed->energy_content ?? '2.8' }}ME</small>
                                            <small class="d-block text-muted">Fiber: {{ $feed->fiber_content ?? '12' }}%</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $stock = $feed->current_stock ?? 450;
                                            $reorder = $feed->reorder_level ?? 100;
                                        @endphp
                                        @if($stock > $reorder)
                                            <span class="badge badge-success">Available</span>
                                        @elseif($stock > 0)
                                            <span class="badge badge-warning">Low Stock</span>
                                        @else
                                            <span class="badge badge-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('feeds.show', $feed->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('feeds.edit', $feed->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $feed->id ?? 1 }})">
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
                                            <h5 class="text-muted">No Feeds Found</h5>
                                            <p class="text-muted">Start managing your feed inventory for optimal nutrition.</p>
                                            <a href="{{ route('feeds.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Feed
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportFeeds()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printFeeds()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($feeds ?? []) }} feed records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Feed Types Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Feed Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="feed-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="feedChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Low Stock Alerts -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Stock Alerts
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="stock-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Dairy Concentrate</div>
                                <div class="text-muted small">85kg remaining • Reorder: 100kg</div>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Critical level</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Mineral Supplement</div>
                                <div class="text-muted small">120kg remaining • Reorder: 150kg</div>
                                <small class="text-warning"><i class="fas fa-hourglass-half"></i> Low stock</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Hay Pellets</div>
                                <div class="text-muted small">180kg remaining • Reorder: 200kg</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Monitor level</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('feeds.create') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-cart-plus mr-1"></i>Reorder Stock
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feed Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Feed Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-primary">TYPES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">5,850kg</h5>
                                <span class="description-text text-success">TOTAL</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">Ksh 125K</h5>
                                <span class="description-text">VALUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">6</h5>
                                <span class="description-text text-warning">LOW STOCK</span>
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
.feed-chart {
    border: 2px dashed #dee2e6;
}
.nutrition-info small {
    line-height: 1.2;
}
</style>
@stop

@section('js')
<script>
// Feed Distribution Chart
$(function() {
    var ctx = document.getElementById('feedChart').getContext('2d');
    var feedChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Concentrate', 'Roughage', 'Supplements', 'Minerals'],
            datasets: [{
                data: [45, 30, 15, 10],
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
function confirmDelete(feedId) {
    if (confirm('Are you sure you want to delete this feed? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/feeds/' + feedId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportFeeds() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printFeeds() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="type_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('type', this.value);
    } else {
        params.delete('type');
    }
    window.location.search = params.toString();
});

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
