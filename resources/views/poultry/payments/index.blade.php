@extends('layouts.dashboard')

@section('title', 'Payments Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Payments Management</h1>
            <p class="text-muted mb-0">Track and manage customer payments and transactions</p>
        </div>
        <div>
            <a href="{{ route('poultry.payments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record Payment
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-receipt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Payments</span>
                    <span class="info-box-number">{{ $payments->total() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width:100%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-caret-up"></i> Payment</span> transactions</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Amount</span>
                    <span class="info-box-number">KES {{ number_format($payments->sum('amount') ?? 0, 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width:95%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-check-circle"></i> Received</span> payments</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-mobile-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">M-Pesa</span>
                    <span class="info-box-number">{{ $payments->where('payment_method', 'mpesa')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width:{{ $payments->total() > 0 ? round(($payments->where('payment_method', 'mpesa')->count() / $payments->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-phone"></i> Mobile</span> payments</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-money-bill"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Cash</span>
                    <span class="info-box-number">{{ $payments->where('payment_method', 'cash')->count() ?? '0' }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width:{{ $payments->total() > 0 ? round(($payments->where('payment_method', 'cash')->count() / $payments->total()) * 100) : 0 }}%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-hand-holding-usd"></i> Cash</span> transactions</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i>Payments</h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width:110px;" onchange="filterByMethod(this.value)">
                                <option value="">All Methods</option>
                                <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="mpesa" {{ request('payment_method') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option>
                                <option value="bank" {{ request('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="cheque" {{ request('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr><th>Payment Details</th><th>Customer</th><th>Invoice</th><th>Amount</th><th>Method</th><th>Reference</th><th>Date</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px;">
                                                <i class="fas fa-money-bill text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $payment->payment_number }}</div>
                                                <small class="text-muted">{{ $payment->payment_date->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><a href="{{ route('poultry.customers.show', $payment->customer) }}">{{ $payment->customer->name }}</a></td>
                                    <td>@if($payment->invoice)<a href="{{ route('poultry.invoices.show', $payment->invoice) }}">{{ $payment->invoice->invoice_number }}</a>@else<span class="text-muted">-</span>@endif</td>
                                    <td><div class="font-weight-bold text-success">KES {{ number_format($payment->amount, 2) }}</div></td>
                                    <td>
                                        <span class="badge badge-{{ $payment->payment_method == 'cash' ? 'success' : ($payment->payment_method == 'mpesa' ? 'info' : ($payment->payment_method == 'bank' ? 'primary' : 'warning')) }}">
                                            <i class="fas fa-{{ $payment->payment_method == 'cash' ? 'money-bill' : ($payment->payment_method == 'mpesa' ? 'mobile' : ($payment->payment_method == 'bank' ? 'university' : 'file-invoice')) }}"></i> {{ ucfirst($payment->payment_method) }}
                                        </span>
                                    </td>
                                    <td>@if($payment->reference_number)<small class="text-muted">{{ $payment->reference_number }}</small>@else<span class="text-muted">-</span>@endif</td>
                                    <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                            <i class="fas fa-{{ $payment->status == 'completed' ? 'check' : ($payment->status == 'pending' ? 'clock' : 'times') }}"></i> {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.payments.show', $payment) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                            @if($payment->status != 'completed')<a href="{{ route('poultry.payments.edit', $payment) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>@endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Payments</h5>
                                        <p class="text-muted">Record your first payment transaction.</p>
                                        <a href="{{ route('poultry.payments.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-2"></i>Record Payment</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">{{ $payments->appends(request()->query())->links() }}</div>
                    <div class="float-right"><small class="text-muted">Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} of {{ $payments->total() }} entries</small></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Payment Methods</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-success">{{ $payments->where('payment_method', 'cash')->count() }}</h5><span class="description-text">CASH</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-info">{{ $payments->where('payment_method', 'mpesa')->count() }}</h5><span class="description-text">M-PESA</span></div></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header text-primary">{{ $payments->where('payment_method', 'bank')->count() }}</h5><span class="description-text">BANK</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header text-warning">{{ $payments->where('payment_method', 'cheque')->count() }}</h5><span class="description-text">CHEQUE</span></div></div>
                    </div>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Payment Analysis</h3></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Total Received</div>
                            <div class="text-muted small">KES {{ number_format($payments->sum('amount') ?? 0) }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                            <small class="text-muted">All payments</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Average Payment</div>
                            <div class="text-muted small">KES {{ $payments->count() > 0 ? number_format($payments->sum('amount') / $payments->count()) : 0 }}</div>
                            <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-info" style="width:75%"></div></div>
                            <small class="text-muted">Per transaction</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center"><a href="{{ route('poultry.invoices.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-file-invoice mr-1"></i>Invoices</a></div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Statistics</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center"><div class="description-block border-right"><h5 class="description-header">{{ $payments->total() }}</h5><span class="description-text text-primary">PAYMENTS</span></div></div>
                        <div class="col-6 text-center"><div class="description-block"><h5 class="description-header">{{ $payments->where('status', 'completed')->count() }}</h5><span class="description-text text-success">COMPLETED</span></div></div>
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
                    <form action="{{ route('poultry.payments.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-6"><div class="form-group"><label>Payment Number</label><input type="text" class="form-control" name="payment_number" value="{{ request('payment_number') }}" placeholder="Enter payment number"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Customer</label><select class="form-control" name="customer_id"><option value="">All Customers</option>@foreach($customers ?? [] as $customer)<option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>@endforeach</select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Payment Method</label><select class="form-control" name="payment_method"><option value="">All Methods</option><option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option><option value="mpesa" {{ request('payment_method') == 'mpesa' ? 'selected' : '' }}>M-Pesa</option><option value="bank" {{ request('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option><option value="cheque" {{ request('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option><option value="credit_card" {{ request('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="">All Status</option><option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option><option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option><option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option></select></div></div>
                            <div class="col-md-6"><div class="form-group"><label>Start Date</label><input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}"></div></div>
                            <div class="col-md-6"><div class="form-group"><label>End Date</label><input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}"></div></div>
                        </div>
                        <div class="modal-footer"><a href="{{ route('poultry.payments.index') }}" class="btn btn-secondary"><i class="fas fa-redo mr-1"></i>Reset</a><button type="submit" class="btn btn-primary"><i class="fas fa-search mr-1"></i>Search</button></div>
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
function filterByMethod(method){var url=new URL(window.location.href);if(method){url.searchParams.set('payment_method',method)}else{url.searchParams.delete('payment_method')}window.location.href=url.toString()}
$(function(){$('[data-toggle="tooltip"]').tooltip()});
</script>
@stop
