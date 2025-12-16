@extends('layouts.dashboard')

@section('title', 'Asset Categories')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tags mr-2"></i>Asset Categories</h1>
            <p class="text-muted mb-0">Organize and categorize company assets for better management</p>
        </div>
        <div>
            <a href="{{ route('asset-categories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Category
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
                    <i class="fas fa-tags"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Categories</span>
                    <span class="info-box-number">{{ $totalCategories ?? '12' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 2 new
                        </span>
                        this quarter
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Categorized Assets</span>
                    <span class="info-box-number">{{ $categorizedAssets ?? '156' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> 95% organized
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Uncategorized</span>
                    <span class="info-box-number">{{ $uncategorizedAssets ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 5%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg. per Category</span>
                    <span class="info-box-number">{{ $avgAssetsPerCategory ?? '13' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-balance-scale"></i> Well distributed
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
                        Asset Categories
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="sort_filter">
                                <option value="">Default Sort</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>By Name</option>
                                <option value="assets" {{ request('sort') == 'assets' ? 'selected' : '' }}>By Asset Count</option>
                                <option value="value" {{ request('sort') == 'value' ? 'selected' : '' }}>By Value</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search categories..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Category Details</th>
                                    <th>Asset Count</th>
                                    <th>Total Value</th>
                                    <th>Depreciation Method</th>
                                    <th>Created</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories ?? [] as $category)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-tags text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $category->name ?? 'Farm Equipment' }}</div>
                                                <small class="text-muted">{{ $category->description ?? 'Machinery and equipment used for farming operations' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ $category->assets_count ?? 45 }}</div>
                                            <small class="text-muted">{{ round((($category->assets_count ?? 45) / ($totalAssets ?? 156)) * 100, 1) }}% of total</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($category->total_value ?? 3200000) }}</div>
                                            <small class="text-muted">Avg: KSh {{ number_format(($category->total_value ?? 3200000) / ($category->assets_count ?? 45)) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $method = $category->depreciation_method ?? 'straight_line';
                                            $methodColors = [
                                                'straight_line' => 'primary',
                                                'declining_balance' => 'info',
                                                'sum_of_years' => 'warning',
                                                'units_of_production' => 'success'
                                            ];
                                            $methodColor = $methodColors[$method] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $methodColor }}">
                                            {{ str_replace('_', ' ', ucfirst($method)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'Jan 15, 2023' }}</div>
                                            <small class="text-muted">{{ $category->created_at ? $category->created_at->diffForHumans() : '8 months ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $category->status ?? 'active';
                                            $statusColor = $status == 'active' ? 'success' : 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('asset-categories.show', $category->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('asset-categories.edit', $category->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $category->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Asset Categories Found</h5>
                                            <p class="text-muted">Create categories to organize your assets effectively.</p>
                                            <a href="{{ route('asset-categories.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Category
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportCategories()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printCategories()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($categories ?? []) }} categories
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
                        Category Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Top Categories
                    </h3>
                </div>
                <div class="card-body">
                    <div class="top-categories">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Farm Equipment</div>
                                <div class="text-muted small">45 assets - KSh 3.2M value</div>
                                <small class="text-success"><i class="fas fa-arrow-up"></i> Highest value</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Vehicles</div>
                                <div class="text-muted small">28 assets - KSh 2.8M value</div>
                                <small class="text-info"><i class="fas fa-truck"></i> Most depreciated</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Buildings</div>
                                <div class="text-muted small">12 assets - KSh 1.5M value</div>
                                <small class="text-warning"><i class="fas fa-building"></i> Stable value</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('assets.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-boxes mr-1"></i>View Assets
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Category Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">12</h5>
                                <span class="description-text text-primary">CATEGORIES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">156</h5>
                                <span class="description-text text-success">ASSETS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-warning">UNCATEGORIZED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">13</h5>
                                <span class="description-text text-info">AVG PER CAT</span>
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
    var ctx = document.getElementById('categoryChart').getContext('2d');
    var categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Equipment', 'Vehicles', 'Buildings', 'Technology', 'Furniture'],
            datasets: [{
                data: [45, 28, 12, 8, 7],
                backgroundColor: ['#28a745', '#007bff', '#17a2b8', '#ffc107', '#6c757d'],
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

function confirmDelete(categoryId) {
    if (confirm('Are you sure you want to delete this category? Assets in this category will become uncategorized.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/asset-categories/' + categoryId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportCategories() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printCategories() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const sortFilter = document.querySelector('select[name="sort_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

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

    if (sortFilter) {
        sortFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('sort', this.value);
            } else {
                params.delete('sort');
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
