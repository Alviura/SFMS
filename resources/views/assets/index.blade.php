@extends('layouts.dashboard')

@section('title', 'Asset Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-boxes mr-2"></i>Asset Management</h1>
            <p class="text-muted mb-0">Track and manage company assets, depreciation, and maintenance</p>
        </div>
        <div>
            <a href="{{ route('assets.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Asset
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
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Assets</span>
                    <span class="info-box-number">{{ $totalAssets ?? '156' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 12 new
                        </span>
                        this month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KSh {{ $totalValue ?? '8.5' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Book value
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-chart-line-down"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Depreciation</span>
                    <span class="info-box-number">KSh {{ $totalDepreciation ?? '2.1' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-percentage"></i> 25% of value
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tools"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Maintenance</span>
                    <span class="info-box-number">{{ $pendingMaintenance ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-wrench"></i> Pending tasks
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
                        Asset Inventory
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="category_filter">
                                <option value="">All Categories</option>
                                <option value="equipment" {{ request('category') == 'equipment' ? 'selected' : '' }}>Equipment</option>
                                <option value="vehicles" {{ request('category') == 'vehicles' ? 'selected' : '' }}>Vehicles</option>
                                <option value="buildings" {{ request('category') == 'buildings' ? 'selected' : '' }}>Buildings</option>
                                <option value="technology" {{ request('category') == 'technology' ? 'selected' : '' }}>Technology</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search assets..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Asset Details</th>
                                    <th>Category</th>
                                    <th>Purchase Info</th>
                                    <th>Current Value</th>
                                    <th>Condition</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assets ?? [] as $asset)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-boxes text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $asset->asset_name ?? 'Dairy Milking Machine' }}</div>
                                                <small class="text-muted">{{ $asset->asset_tag ?? 'AST-001' }} - {{ $asset->serial_number ?? 'SN123456789' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $category = $asset->category->name ?? 'Equipment';
                                            $categoryColors = [
                                                'Equipment' => 'success',
                                                'Vehicles' => 'primary',
                                                'Buildings' => 'info',
                                                'Technology' => 'warning'
                                            ];
                                            $categoryColor = $categoryColors[$category] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $categoryColor }}">
                                            {{ $category }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">KSh {{ number_format($asset->purchase_cost ?? 450000) }}</div>
                                            <small class="text-muted">{{ $asset->purchase_date ? $asset->purchase_date->format('M d, Y') : 'Jan 15, 2023' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($asset->current_value ?? 380000) }}</div>
                                            <small class="text-muted">{{ $asset->depreciation_rate ?? '15' }}% depreciated</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $condition = $asset->condition ?? 'good';
                                            $conditionColors = [
                                                'excellent' => 'success',
                                                'good' => 'primary',
                                                'fair' => 'warning',
                                                'poor' => 'danger'
                                            ];
                                            $conditionColor = $conditionColors[$condition] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $conditionColor }}">
                                            {{ ucfirst($condition) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $asset->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'maintenance' => 'warning',
                                                'disposed' => 'danger',
                                                'inactive' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('assets.show', $asset->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('assets.edit', $asset->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-success" onclick="scheduleMaintenance({{ $asset->id ?? 1 }})">
                                                <i class="fas fa-tools"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Assets Found</h5>
                                            <p class="text-muted">Start by adding your first company asset to track its value and maintenance.</p>
                                            <a href="{{ route('assets.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Asset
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportAssets()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printAssets()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($assets ?? []) }} assets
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
                        Asset Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="assetChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Asset Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="asset-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Milking Equipment</div>
                                <div class="text-muted small">Maintenance due in 5 days</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Schedule soon</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Transport Truck</div>
                                <div class="text-muted small">High depreciation rate - 25% annually</div>
                                <small class="text-danger"><i class="fas fa-exclamation-circle"></i> Review value</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Server Equipment</div>
                                <div class="text-muted small">Warranty expires next month</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Renew warranty</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('assets.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Asset
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Asset Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">8.5M</h5>
                                <span class="description-text text-success">VALUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2.1M</h5>
                                <span class="description-text text-warning">DEPRECIATION</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">6.4M</h5>
                                <span class="description-text text-info">BOOK VALUE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">156</h5>
                                <span class="description-text text-primary">ASSETS</span>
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
    var ctx = document.getElementById('assetChart').getContext('2d');
    var assetChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Equipment', 'Vehicles', 'Buildings', 'Technology'],
            datasets: [{
                data: [45, 25, 20, 10],
                backgroundColor: ['#28a745', '#007bff', '#17a2b8', '#ffc107'],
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

function scheduleMaintenance(assetId) {
    if (confirm('Schedule maintenance for this asset?')) {
        window.location.href = '/assets/' + assetId + '/maintenance';
    }
}

function exportAssets() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printAssets() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const categoryFilter = document.querySelector('select[name="category_filter"]');
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('category', this.value);
            } else {
                params.delete('category');
            }
            window.location.search = params.toString();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('status', this.value);
            } else {
                params.delete('status');
            }
            window.location.search = params.toString();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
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
    }
});
</script>
@stop
