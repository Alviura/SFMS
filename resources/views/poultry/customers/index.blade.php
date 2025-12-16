@extends('layouts.dashboard')

@section('title', 'Customer Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users mr-2"></i>Customer Management</h1>
            <p class="text-muted mb-0">Manage poultry product customers and track relationships</p>
        </div>
        <div>
            <a href="{{ route('poultry.customers.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus mr-2"></i>Add Customer
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Customers</span>
                    <span class="info-box-number">{{ $customers->total() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width: 100%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-caret-up"></i> Customer</span> base</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ $customers->where('status', 'active')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width: {{ $customers->total() > 0 ? round(($customers->where('status', 'active')->count() / $customers->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-user-check"></i> Active</span> customers</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Orders</span>
                    <span class="info-box-number">{{ \App\Models\PoultryOrder::count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width: 85%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-receipt"></i> Sales</span> transactions</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryInvoice::sum('total_amount') ?? 0, 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width: 90%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-chart-line"></i> Invoice</span> value</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Customers</h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width:110px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="wholesale" {{ request('customer_type') == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                                <option value="retail" {{ request('customer_type') == 'retail' ? 'selected' : '' }}>Retail</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr><th>Customer Details</th><th>Contact</th><th>Type</th><th>Credit Limit</th><th>Outstanding</th><th>Orders</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $customer->customer_name }}</div>
                                                <small class="text-muted">Code: {{ $customer->customer_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><div><i class="fas fa-phone text-muted mr-1"></i>{{ $customer->phone }}</div>@if($customer->email)<small class="text-muted"><i class="fas fa-envelope mr-1"></i>{{ $customer->email }}</small>@endif</td>
                                    <td><span class="badge badge-{{ $customer->customer_type == 'wholesale' ? 'primary' : 'info' }}">{{ ucfirst($customer->customer_type) }}</span></td>
                                    <td>@if($customer->credit_limit)<div class="font-weight-bold">KES {{ number_format($customer->credit_limit) }}</div>@else<span class="text-muted">Cash Only</span>@endif</td>
                                    <td>
                                        @php $outstanding = $customer->invoices()->sum('total_amount'); @endphp
                                        <span class="badge badge-{{ $outstanding > 0 ? 'warning' : 'success' }}">KES {{ number_format($outstanding) }}</span>
                                    </td>
                                    <td><span class="badge badge-secondary">{{ $customer->orders()->count() }}</span></td>
                                    <td><span class="badge badge-{{ $customer->status == 'active' ? 'success' : 'secondary' }}"><i class="fas fa-{{ $customer->status == 'active' ? 'check' : 'times' }}"></i> {{ ucfirst($customer->status) }}</span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.customers.show', $customer) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                            <a href="{{ route('poultry.orders.create', ['customer_id' => $customer->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-shopping-cart"></i></a>
                                            <a href="{{ route('poultry.customers.edit', $customer) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Customers</h5>
                                        <p class="text-muted">Add your first customer to start selling.</p>
                                        <a href="{{ route('poultry.customers.create') }}" class="btn btn-primary"><i class="fas fa-user-plus mr-2"></i>Add Customer</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">{{ $customers->appends(request()->query())->links() }}</div>
                    <div class="float-right"><small class="text-muted">Showing {{ $customers->firstItem() ?? 0 }} to {{ $customers->lastItem() ?? 0 }} of {{ $customers->total() }} entries</small></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Customer Types</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-primary">{{ $customers->where('customer_type', 'wholesale')->count() }}</h5><span class="description-text">WHOLESALE</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-info">{{ $customers->where('customer_type', 'retail')->count() }}</h5><span class="description-text">RETAIL</span></div></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-success">{{ $customers->where('status', 'active')->count() }}</h5><span class="description-text">ACTIVE</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-secondary">{{ $customers->where('status', 'inactive')->count() }}</h5><span class="description-text">INACTIVE</span></div></div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Sales Overview</h3></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Revenue</div>
                            <div class="text-muted small">KES {{ number_format(\App\Models\PoultryInvoice::sum('total_amount') ?? 0) }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                            <small class="text-muted">All invoices</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Total Orders</div>
                            <div class="text-muted small">{{ \App\Models\PoultryOrder::count() }} orders</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-info" style="width:75%"></div></div>
                            <small class="text-muted">Sales transactions</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center"><a href="{{ route('poultry.orders.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-shopping-cart mr-1"></i>Orders</a></div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Statistics</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header">{{ $customers->total() }}</h5><span class="description-text text-primary">CUSTOMERS</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header">{{ $customers->where('status', 'active')->count() }}</h5><span class="description-text text-success">ACTIVE</span></div></div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6"><a href="{{ route('poultry.orders.index') }}" class="btn btn-sm btn-outline-primary btn-block"><i class="fas fa-shopping-cart mr-1"></i>Orders</a></div>
                        <div class="col-6"><a href="{{ route('poultry.invoices.index') }}" class="btn btn-sm btn-outline-info btn-block"><i class="fas fa-file-invoice mr-1"></i>Invoices</a></div>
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
                    <form action="{{ route('poultry.customers.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Search</label><input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Name, phone, email..."></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Customer Type</label><select class="form-control" name="customer_type"><option value="">All Types</option><option value="wholesale" {{ request('customer_type') == 'wholesale' ? 'selected' : '' }}>Wholesale</option><option value="retail" {{ request('customer_type') == 'retail' ? 'selected' : '' }}>Retail</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="">All Status</option><option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option></select></div></div>
                        </div>
                        <div class="modal-footer"><a href="{{ route('poultry.customers.index') }}" class="btn btn-secondary"><i class="fas fa-redo mr-1"></i>Reset</a><button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i>Search</button></div>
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
function filterByType(type){var url=new URL(window.location.href);if(type){url.searchParams.set('customer_type',type)}else{url.searchParams.delete('customer_type')}window.location.href=url.toString()}
$(function(){$('[data-toggle="tooltip"]').tooltip()});
</script>
@stop
