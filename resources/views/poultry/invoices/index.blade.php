@extends('layouts.dashboard')

@section('title', 'Invoices Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-invoice mr-2"></i>Invoices Management</h1>
            <p class="text-muted mb-0">Track and manage customer invoices and billing</p>
        </div>
        <div>
            <a href="{{ route('poultry.invoices.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>New Invoice
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-file-invoice"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Invoices</span>
                    <span class="info-box-number">{{ $invoices->total() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width:100%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-caret-up"></i> Invoice</span> records</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Paid</span>
                    <span class="info-box-number">{{ $invoices->where('status', 'paid')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width:{{ $invoices->total() > 0 ? round(($invoices->where('status', 'paid')->count() / $invoices->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-money-check-alt"></i> Fully</span> settled</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Unpaid</span>
                    <span class="info-box-number">{{ $invoices->where('status', 'unpaid')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width:{{ $invoices->total() > 0 ? round(($invoices->where('status', 'unpaid')->count() / $invoices->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-exclamation-triangle"></i> Awaiting</span> payment</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Amount</span>
                    <span class="info-box-number">KES {{ number_format($invoices->sum('total_amount') ?? 0, 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width:90%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-chart-line"></i> Invoice</span> value</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Invoices</h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width:100px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                                <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr><th>Invoice Details</th><th>Customer</th><th>Order</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Due Date</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse($invoices as $invoice)
                                <tr class="{{ $invoice->status == 'overdue' ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                                <i class="fas fa-file-invoice text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $invoice->invoice_number }}</div>
                                                <small class="text-muted">{{ $invoice->invoice_date->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><a href="{{ route('poultry.customers.show', $invoice->customer) }}">{{ $invoice->customer->name }}</a></td>
                                    <td>@if($invoice->order)<a href="{{ route('poultry.orders.show', $invoice->order) }}">{{ $invoice->order->order_number }}</a>@else<span class="text-muted">-</span>@endif</td>
                                    <td><div class="font-weight-bold">KES {{ number_format($invoice->total_amount, 2) }}</div></td>
                                    <td><div class="text-success">KES {{ number_format($invoice->amount_paid ?? 0, 2) }}</div></td>
                                    <td>
                                        @php $balance = $invoice->total_amount - ($invoice->amount_paid ?? 0); @endphp
                                        <div class="font-weight-bold {{ $balance > 0 ? 'text-danger' : 'text-success' }}">KES {{ number_format($balance, 2) }}</div>
                                    </td>
                                    <td>@if($invoice->due_date){{ $invoice->due_date->format('M d, Y') }}@else<span class="text-muted">-</span>@endif</td>
                                    <td>
                                        <span class="badge badge-{{ $invoice->status == 'paid' ? 'success' : ($invoice->status == 'partial' ? 'info' : ($invoice->status == 'overdue' ? 'danger' : 'warning')) }}">
                                            <i class="fas fa-{{ $invoice->status == 'paid' ? 'check' : ($invoice->status == 'partial' ? 'adjust' : 'clock') }}"></i> {{ ucfirst($invoice->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.invoices.show', $invoice) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                            @if($invoice->status != 'paid')<a href="{{ route('poultry.payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-success"><i class="fas fa-money-bill"></i></a>@endif
                                            <a href="{{ route('poultry.invoices.edit', $invoice) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Invoices</h5>
                                        <p class="text-muted">Create your first invoice for billing.</p>
                                        <a href="{{ route('poultry.invoices.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Create Invoice</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">{{ $invoices->appends(request()->query())->links() }}</div>
                    <div class="float-right"><small class="text-muted">Showing {{ $invoices->firstItem() ?? 0 }} to {{ $invoices->lastItem() ?? 0 }} of {{ $invoices->total() }} entries</small></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Invoice Status</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-success">{{ $invoices->where('status', 'paid')->count() }}</h5><span class="description-text">PAID</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-warning">{{ $invoices->where('status', 'unpaid')->count() }}</h5><span class="description-text">UNPAID</span></div></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-info">{{ $invoices->where('status', 'partial')->count() }}</h5><span class="description-text">PARTIAL</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-danger">{{ $invoices->where('status', 'overdue')->count() }}</h5><span class="description-text">OVERDUE</span></div></div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Revenue Analysis</h3></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Invoiced</div>
                            <div class="text-muted small">KES {{ number_format($invoices->sum('total_amount') ?? 0) }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                            <small class="text-muted">All invoices</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Total Paid</div>
                            <div class="text-muted small">KES {{ number_format($invoices->sum('amount_paid') ?? 0) }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-info" style="width:{{ $invoices->sum('total_amount') > 0 ? round(($invoices->sum('amount_paid') / $invoices->sum('total_amount')) * 100) : 0 }}%"></div></div>
                            <small class="text-muted">Received payments</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center"><a href="{{ route('poultry.payments.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-money-bill mr-1"></i>Payments</a></div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Statistics</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header">{{ $invoices->total() }}</h5><span class="description-text text-primary">INVOICES</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header">{{ $invoices->pluck('customer_id')->unique()->count() }}</h5><span class="description-text">CUSTOMERS</span></div></div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6"><a href="{{ route('poultry.orders.index') }}" class="btn btn-sm btn-outline-primary btn-block"><i class="fas fa-shopping-cart mr-1"></i>Orders</a></div>
                        <div class="col-6"><a href="{{ route('poultry.customers.index') }}" class="btn btn-sm btn-outline-info btn-block"><i class="fas fa-users mr-1"></i>Customers</a></div>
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
                    <form action="{{ route('poultry.invoices.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Invoice Number</label><input type="text" class="form-control" name="invoice_number" value="{{ request('invoice_number') }}" placeholder="Enter invoice number"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Customer</label><select class="form-control" name="customer_id"><option value="">All Customers</option>@foreach($customers ?? [] as $customer)<option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>@endforeach</select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="">All Status</option><option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option><option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option><option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option><option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Start Date</label><input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>End Date</label><input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}"></div></div>
                        </div>
                        <div class="modal-footer"><a href="{{ route('poultry.invoices.index') }}" class="btn btn-secondary"><i class="fas fa-redo mr-1"></i>Reset</a><button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i>Search</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge{padding:0.35em 0.65em;font-size:0.85em}.table td{vertical-align:middle}.table-warning{background-color:#fff3cd !important}.info-box-number{font-size:1.8rem;font-weight:700}.progress{background-color:#f4f4f4}.description-header{margin:0;padding:0;font-weight:bold;font-size:1.5rem}.description-text{font-size:0.75rem;font-weight:600;color:#6c757d;text-transform:uppercase}
</style>
@stop

@section('js')
<script>
function filterByStatus(status){var url=new URL(window.location.href);if(status){url.searchParams.set('status',status)}else{url.searchParams.delete('status')}window.location.href=url.toString()}
$(function(){$('[data-toggle="tooltip"]').tooltip()});
</script>
@stop
