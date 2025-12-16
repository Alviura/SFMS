@extends('layouts.dashboard')

@section('title', 'Milk Suppliers')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users mr-2"></i>Milk Suppliers</h1>
            <p class="text-muted mb-0">Manage and track milk supplier partnerships and agreements</p>
        </div>
        <div>
            <a href="{{ route('milk-suppliers.suppliers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Supplier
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
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Suppliers</span>
                    <span class="info-box-number">{{ $totalSuppliers ?? '84' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 95%"></div>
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
                    <i class="fas fa-handshake"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Contracts</span>
                    <span class="info-box-number">{{ $activeContracts ?? '67' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> 80% active
                        </span>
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
                    <span class="info-box-text">Monthly Volume</span>
                    <span class="info-box-number">{{ $monthlyVolume ?? '125,400' }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> High volume
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Rating</span>
                    <span class="info-box-number">{{ $averageRating ?? '4.6' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-award"></i> Excellent
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Milk Suppliers Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Supplier Directory
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="region_filter">
                                <option value="">All Regions</option>
                                <option value="central" {{ request('region') == 'central' ? 'selected' : '' }}>Central</option>
                                <option value="western" {{ request('region') == 'western' ? 'selected' : '' }}>Western</option>
                                <option value="eastern" {{ request('region') == 'eastern' ? 'selected' : '' }}>Eastern</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search suppliers..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Supplier Info</th>
                                    <th>Contact</th>
                                    <th>Monthly Volume</th>
                                    <th>Quality Rating</th>
                                    <th>Contract Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($suppliers ?? [] as $supplier)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $supplier->name ?? 'John Mwangi' }}</div>
                                                <small class="text-muted">{{ $supplier->location ?? 'Nakuru County' }} • ID: {{ $supplier->supplier_id ?? 'SUP-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $supplier->phone ?? '+254 712 345 678' }}</div>
                                            <small class="text-muted">{{ $supplier->email ?? 'john@email.com' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $supplier->monthly_volume ?? '1,850' }}L</div>
                                            <small class="text-muted">
                                                @php $volume = $supplier->monthly_volume ?? 1850; @endphp
                                                @if($volume >= 2000)
                                                    <span class="text-success">High producer</span>
                                                @elseif($volume >= 1000)
                                                    <span class="text-info">Medium producer</span>
                                                @else
                                                    <span class="text-warning">Small producer</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @php $rating = $supplier->rating ?? 4.5; @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $rating)
                                                    <i class="fas fa-star text-warning mr-1"></i>
                                                @else
                                                    <i class="far fa-star text-muted mr-1"></i>
                                                @endif
                                            @endfor
                                            <div class="ml-2">
                                                <div class="font-weight-bold">{{ $rating }}</div>
                                                <small class="text-muted">Quality</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $supplier->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'inactive' => 'secondary',
                                                'pending' => 'warning',
                                                'suspended' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('milk-suppliers.suppliers.show', $supplier->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('milk-suppliers.suppliers.edit', $supplier->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $supplier->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Suppliers Found</h5>
                                            <p class="text-muted">Start adding suppliers to manage your milk supply chain.</p>
                                            <a href="{{ route('milk-suppliers.suppliers.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Supplier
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportSuppliers()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printSuppliers()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($suppliers ?? []) }} supplier records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Supplier Performance Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Supplier Performance
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="supplier-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="supplierChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Top Suppliers -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trophy mr-1"></i>
                        Top Suppliers
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="top-suppliers">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">John Mwangi</div>
                                <div class="text-muted small">2,850L monthly • 4.9★</div>
                                <small class="text-success"><i class="fas fa-award"></i> Top performer</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Mary Wanjiku</div>
                                <div class="text-muted small">2,650L monthly • 4.7★</div>
                                <small class="text-info"><i class="fas fa-star"></i> Excellent</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Peter Kimani</div>
                                <div class="text-muted small">2,450L monthly • 4.5★</div>
                                <small class="text-warning"><i class="fas fa-thumbs-up"></i> Very good</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('milk-suppliers.suppliers.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Supplier
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Supplier Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Supplier Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">84</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">67</h5>
                                <span class="description-text text-success">ACTIVE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">125.4K</h5>
                                <span class="description-text">MONTHLY (L)</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">4.6★</h5>
                                <span class="description-text">AVG RATING</span>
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
.supplier-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Supplier Performance Chart
$(function() {
    var ctx = document.getElementById('supplierChart').getContext('2d');
    var supplierChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Pending', 'Inactive'],
            datasets: [{
                data: [67, 12, 5],
                backgroundColor: ['#28a745', '#ffc107', '#6c757d'],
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
function confirmDelete(supplierId) {
    if (confirm('Are you sure you want to delete this supplier? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/milk/suppliers/' + supplierId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportSuppliers() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printSuppliers() {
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

document.querySelector('select[name="region_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('region', this.value);
    } else {
        params.delete('region');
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
