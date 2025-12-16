@extends('layouts.dashboard')

@section('title', 'Warehouse Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>Warehouse Management</h1>
            <p class="text-muted mb-0">Manage storage facilities and track capacity utilization</p>
        </div>
        <div>
            <a href="{{ route('poultry.warehouses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Warehouse
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-warehouse"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Warehouses</span>
                    <span class="info-box-number">{{ $warehouses->total() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width: 100%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-caret-up"></i> Storage</span> facilities</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ $warehouses->where('status', 'active')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width: {{ $warehouses->total() > 0 ? round(($warehouses->where('status', 'active')->count() / $warehouses->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-check"></i> Operational</span> warehouses</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-tools"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Maintenance</span>
                    <span class="info-box-number">{{ $warehouses->where('status', 'maintenance')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width: 60%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-wrench"></i> Under</span> maintenance</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-chart-bar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Utilization</span>
                    <span class="info-box-number">{{ $warehouses->count() > 0 ? number_format($warehouses->avg('utilization_rate'), 1) : 0 }}%</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width: {{ $warehouses->count() > 0 ? $warehouses->avg('utilization_rate') : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-percentage"></i> Capacity</span> usage</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Warehouses</h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr><th>Warehouse Details</th><th>Farm</th><th>Type</th><th>Capacity</th><th>Utilization</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse($warehouses as $warehouse)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-warehouse text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $warehouse->warehouse_name }}</div>
                                                <small class="text-muted">Code: {{ $warehouse->warehouse_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><div>{{ $warehouse->farm->name }}</div><small class="text-muted">{{ $warehouse->location }}</small></td>
                                    <td><span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $warehouse->warehouse_type)) }}</span></td>
                                    <td><div class="font-weight-bold">{{ number_format($warehouse->total_capacity) }}</div><small class="text-muted">UNITS</small></td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar {{ $warehouse->utilization_rate > 80 ? 'bg-danger' : ($warehouse->utilization_rate > 60 ? 'bg-warning' : 'bg-success') }}" style="width: {{ $warehouse->utilization_rate }}%;">
                                                {{ number_format($warehouse->utilization_rate, 1) }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $warehouse->status == 'active' ? 'success' : ($warehouse->status == 'maintenance' ? 'warning' : 'secondary') }}">
                                            <i class="fas fa-{{ $warehouse->status == 'active' ? 'check' : ($warehouse->status == 'maintenance' ? 'tools' : 'times') }}"></i> {{ ucfirst($warehouse->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.warehouses.show', $warehouse) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('poultry.warehouses.edit', $warehouse) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-warehouse fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Warehouses</h5>
                                        <p class="text-muted">Create your first warehouse facility.</p>
                                        <a href="{{ route('poultry.warehouses.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Add First Warehouse</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">{{ $warehouses->appends(request()->query())->links() }}</div>
                    <div class="float-right"><small class="text-muted">Showing {{ $warehouses->firstItem() ?? 0 }} to {{ $warehouses->lastItem() ?? 0 }} of {{ $warehouses->total() }} entries</small></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Status Distribution</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-success">{{ $warehouses->where('status', 'active')->count() }}</h5><span class="description-text">ACTIVE</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-warning">{{ $warehouses->where('status', 'maintenance')->count() }}</h5><span class="description-text">MAINTENANCE</span></div></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-secondary">{{ $warehouses->where('status', 'inactive')->count() }}</h5><span class="description-text">INACTIVE</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-primary">{{ $warehouses->total() }}</h5><span class="description-text">TOTAL</span></div></div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Capacity Analysis</h3></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Capacity</div>
                            <div class="text-muted small">{{ number_format($warehouses->sum('total_capacity')) }} units</div>
                            <div class="progress mt-2" style="height: 6px;"><div class="progress-bar bg-success" style="width: 100%"></div></div>
                            <small class="text-muted">All warehouses</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Current Stock</div>
                            <div class="text-muted small">{{ number_format($warehouses->sum('total_capacity') * $warehouses->avg('utilization_rate') / 100) }} units</div>
                            <div class="progress mt-2" style="height: 6px;"><div class="progress-bar bg-info" style="width: {{ $warehouses->avg('utilization_rate') }}%"></div></div>
                            <small class="text-muted">Total utilized</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center"><a href="{{ route('poultry.inventory.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-boxes mr-1"></i>Inventory</a></div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Statistics</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header">{{ $warehouses->total() }}</h5><span class="description-text text-primary">WAREHOUSES</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header">{{ $warehouses->pluck('farm_id')->unique()->count() }}</h5><span class="description-text">FARMS</span></div></div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6"><a href="{{ route('poultry.farms.index') }}" class="btn btn-sm btn-outline-primary btn-block"><i class="fas fa-home mr-1"></i>Farms</a></div>
                        <div class="col-6"><a href="{{ route('poultry.inventory.index') }}" class="btn btn-sm btn-outline-info btn-block"><i class="fas fa-boxes mr-1"></i>Inventory</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="advancedSearchModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary"><h5 class="modal-title text-white"><i class="fas fa-search mr-2"></i>Advanced Search</h5><button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button></div>
                <div class="modal-body">
                    <form action="{{ route('poultry.warehouses.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Search</label><input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Name or code..."></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Farm</label><select class="form-control" name="farm_id"><option value="">All Farms</option>@foreach($farms ?? [] as $farm)<option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->name }}</option>@endforeach</select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="">All Status</option><option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option><option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option><option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option></select></div></div>
                        </div>
                        <div class="modal-footer"><a href="{{ route('poultry.warehouses.index') }}" class="btn btn-secondary"><i class="fas fa-redo mr-1"></i>Reset</a><button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i>Search</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge{padding:0.35em 0.65em;font-size:0.85em}.table td{vertical-align:middle}.info-box-number{font-size:1.8rem;font-weight:700}.progress{background-color:#f4f4f4}.description-header{margin:0;padding:0;font-weight:bold;font-size:1.5rem}.description-text{font-size:0.75rem;font-weight:600;color:#6c757d;text-transform:uppercase}
</style>
@stop

@section('js')
<script>
function filterByStatus(status){var url=new URL(window.location.href);if(status){url.searchParams.set('status',status)}else{url.searchParams.delete('status')}window.location.href=url.toString()}
$(function(){$('[data-toggle="tooltip"]').tooltip()});
</script>
@stop
