@extends('layouts.dashboard')

@section('title', 'Milk Supplier Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users mr-2"></i>Supplier #{{ $supplier->supplier_id }} <small class="text-muted">({{ $supplier->name }})</small></h1>
            <p class="text-muted mb-0">Comprehensive supplier management and partnership tracking information</p>
        </div>
        <div>
            <a href="{{ route('milk-suppliers.suppliers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Suppliers
            </a>
            <a href="{{ route('milk-suppliers.suppliers.edit', $supplier) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Supplier
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Supplier Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Supply</span>
                    <span class="info-box-number">{{ number_format($totalMilkSupplied, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($totalMilkSupplied / 10000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Milk supplied to date
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Amount Paid</span>
                    <span class="info-box-number">KES {{ number_format($totalAmountPaid, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $totalAmountPaid > 0 ? '100' : '25' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total payments received
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $totalAmountDue > 0 ? 'warning' : 'success' }} elevation-1">
                    <i class="fas fa-balance-scale"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Outstanding</span>
                    <span class="info-box-number">KES {{ number_format($totalAmountDue, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $totalAmountDue > 0 ? 'warning' : 'success' }}" style="width: {{ $totalAmountDue > 0 ? '100' : '25' }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $totalAmountDue > 0 ? 'Payment pending' : 'Account cleared' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $supplier->is_active ? 'info' : 'secondary' }} elevation-1">
                    <i class="fas fa-{{ $supplier->is_active ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $supplier->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $supplier->is_active ? 'info' : 'secondary' }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Account status
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Supplier Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="supplierTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Financial Summary
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="collections-tab" data-toggle="tab" href="#collections" role="tab" aria-controls="collections" aria-selected="false">
                                <i class="fas fa-tint mr-1"></i> Collections
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payments-tab" data-toggle="tab" href="#payments" role="tab" aria-controls="payments" aria-selected="false">
                                <i class="fas fa-money-bill-wave mr-1"></i> Payments
                            </a>
                        </li>
                        @if($supplier->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="supplierTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-user mr-2"></i>Supplier Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-barcode mr-2 text-primary"></i>Supplier ID</th>
                                                <td><span class="badge badge-primary">{{ $supplier->supplier_id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-info"></i>Name</th>
                                                <td><strong>{{ $supplier->name }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-tie mr-2 text-secondary"></i>Contact Person</th>
                                                <td>{{ $supplier->contact_person ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                <td><strong class="text-success">{{ $supplier->phone }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-envelope mr-2 text-info"></i>Email</th>
                                                <td>{{ $supplier->email ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Location</th>
                                                <td>{{ $supplier->location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map mr-2 text-warning"></i>Address</th>
                                                <td>{{ $supplier->address ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tint mr-2 text-primary"></i>Daily Capacity</th>
                                                <td>{{ $supplier->daily_capacity ? number_format($supplier->daily_capacity, 2) . ' Liters' : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-money-bill-wave mr-2 text-success"></i>Rate per Liter</th>
                                                <td><strong class="text-success">KES {{ number_format($supplier->rate_per_liter, 2) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-{{ $supplier->is_active ? 'check-circle' : 'times-circle' }} mr-2 text-{{ $supplier->is_active ? 'success' : 'danger' }}"></i>Status</th>
                                                <td>
                                                    @if($supplier->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $supplier->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $supplier->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Summary Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Financial Summary</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-credit-card mr-2"></i>Payment Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Payment Method:</th>
                                                            <td>{{ $supplier->payment_method ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bank Name:</th>
                                                            <td>{{ $supplier->bank_name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Account Number:</th>
                                                            <td>{{ $supplier->bank_account_number ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Rate per Liter:</th>
                                                            <td><strong class="text-success">KES {{ number_format($supplier->rate_per_liter, 2) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Financial Summary</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Total Milk Supplied:</th>
                                                            <td><strong>{{ number_format($totalMilkSupplied, 2) }} L</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Value:</th>
                                                            <td><strong>KES {{ number_format($totalMilkSupplied * $supplier->rate_per_liter, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Amount Paid:</th>
                                                            <td><strong class="text-success">KES {{ number_format($totalAmountPaid, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Outstanding Balance:</th>
                                                            <td>
                                                                <strong class="text-{{ $totalAmountDue > 0 ? 'warning' : 'success' }}">
                                                                    KES {{ number_format($totalAmountDue, 2) }}
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Monthly Data -->
                                    <div class="card border-primary mt-3">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-calendar mr-2"></i>Monthly Collection Summary</h6>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-striped mb-0">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Month</th>
                                                            <th>Quantity (Liters)</th>
                                                            <th>Value (KES)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($monthlyData as $data)
                                                            @php
                                                                $monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                                                $monthLabel = $monthNames[$data->month - 1] . ' ' . $data->year;
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $monthLabel }}</td>
                                                                <td>{{ number_format($data->total_quantity, 2) }}</td>
                                                                <td>KES {{ number_format($data->total_value, 2) }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center py-4">No monthly data available.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                    @if($monthlyData->count() > 0)
                                                    <tfoot class="bg-light">
                                                        <tr>
                                                            <th>Total</th>
                                                            <th>{{ number_format($monthlyData->sum('total_quantity'), 2) }} L</th>
                                                            <th>KES {{ number_format($monthlyData->sum('total_value'), 2) }}</th>
                                                        </tr>
                                                    </tfoot>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Collections Tab -->
                        <div class="tab-pane fade" id="collections" role="tabpanel" aria-labelledby="collections-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-tint mr-2"></i>Recent Milk Collections</h5>
                                        <a href="{{ route('milk-collections.collections.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Add Collection
                                        </a>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Quantity (L)</th>
                                                    <th>Quality Rating</th>
                                                    <th>Rate (KES/L)</th>
                                                    <th>Total Value (KES)</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($milkCollections as $collection)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $collection->collection_date->format('M d, Y') }}</strong>
                                                                <small class="d-block text-muted">{{ $collection->collection_date->diffForHumans() }}</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <strong class="text-primary">{{ number_format($collection->quantity, 2) }}</strong>
                                                        </td>
                                                        <td>
                                                            @if($collection->quality_rating)
                                                                <div class="d-flex align-items-center">
                                                                    @for($i = 1; $i <= 5; $i++)
                                                                        @if($i <= $collection->quality_rating)
                                                                            <i class="fas fa-star text-warning"></i>
                                                                        @else
                                                                            <i class="far fa-star text-muted"></i>
                                                                        @endif
                                                                    @endfor
                                                                    <span class="ml-2 text-sm">{{ $collection->quality_rating }}/5</span>
                                                                </div>
                                                            @else
                                                                <span class="text-muted">Not rated</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ number_format($collection->rate_per_liter, 2) }}</td>
                                                        <td><strong class="text-success">{{ number_format($collection->total_value, 2) }}</strong></td>
                                                        <td>
                                                            <a href="{{ route('milk-collections.collections.show', $collection) }}" class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <div>
                                                                <i class="fas fa-tint fa-3x text-muted mb-3"></i>
                                                                <h5 class="text-muted">No collections found</h5>
                                                                <p class="text-muted">No milk collections have been recorded for this supplier.</p>
                                                                <a href="{{ route('milk-collections.collections.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary">
                                                                    <i class="fas fa-plus mr-2"></i>Add First Collection
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    @if($milkCollections->count() > 0)
                                    <div class="card-footer text-center">
                                        <a href="{{ route('milk-collections.collections.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-primary">
                                            View All Collections
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Payments Tab -->
                        <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-money-bill-wave mr-2"></i>Recent Payments</h5>
                                        <a href="{{ route('supplier-payments.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Add Payment
                                        </a>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped">
                                            <thead class="bg-success text-white">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Reference</th>
                                                    <th>Amount (KES)</th>
                                                    <th>Method</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($payments as $payment)
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $payment->payment_date->format('M d, Y') }}</strong>
                                                                <small class="d-block text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-info">{{ $payment->reference_number }}</span>
                                                        </td>
                                                        <td>
                                                            <strong class="text-success">{{ number_format($payment->amount, 2) }}</strong>
                                                        </td>
                                                        <td>{{ $payment->payment_method }}</td>
                                                        <td>
                                                            @if($payment->status == 'completed')
                                                                <span class="badge badge-success">Completed</span>
                                                            @elseif($payment->status == 'pending')
                                                                <span class="badge badge-warning">Pending</span>
                                                            @elseif($payment->status == 'failed')
                                                                <span class="badge badge-danger">Failed</span>
                                                            @else
                                                                <span class="badge badge-secondary">{{ ucfirst($payment->status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('supplier-payments.show', $payment) }}" class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <div>
                                                                <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                                                <h5 class="text-muted">No payments found</h5>
                                                                <p class="text-muted">No payments have been recorded for this supplier.</p>
                                                                <a href="{{ route('supplier-payments.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-success">
                                                                    <i class="fas fa-plus mr-2"></i>Add First Payment
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    @if($payments->count() > 0)
                                    <div class="card-footer text-center">
                                        <a href="{{ route('supplier-payments.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-outline-success">
                                            View All Payments
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($supplier->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Supplier Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Notes & Comments</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $supplier->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('milk-suppliers.suppliers.destroy', $supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this supplier? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Supplier
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('milk-collections.collections.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-plus mr-2"></i>Add Collection
                        </a>
                        <a href="{{ route('supplier-payments.create', ['supplier_id' => $supplier->id]) }}" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-money-bill-wave mr-2"></i>Record Payment
                        </a>
                        <a href="{{ route('milk-suppliers.suppliers.edit', $supplier) }}" class="btn btn-warning btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Supplier
                        </a>
                        <div class="btn-group btn-block">
                            <button class="btn btn-info dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-file-export mr-2"></i>Reports
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#"><i class="fas fa-chart-line mr-2"></i>Performance Report</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-file-invoice mr-2"></i>Payment Statement</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-tint mr-2"></i>Collection Summary</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supplier Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Performance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ number_format($totalMilkSupplied, 0) }}</h5>
                                <span class="description-text">LITERS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ number_format($supplier->rate_per_liter, 0) }}</h5>
                                <span class="description-text">KES/LITER</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $totalAmountDue > 0 ? 'warning' : 'success' }}">
                                    {{ number_format($totalAmountDue, 0) }}
                                </h5>
                                <span class="description-text">OUTSTANDING</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-{{ $supplier->is_active ? 'success' : 'danger' }}">
                                    <i class="fas fa-{{ $supplier->is_active ? 'check' : 'times' }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supplier Details -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Key Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Daily Capacity:</span>
                        <span class="font-weight-bold">{{ $supplier->daily_capacity ? number_format($supplier->daily_capacity, 0) . 'L' : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Location:</span>
                        <span>{{ Str::limit($supplier->location ?? 'N/A', 15) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Payment Method:</span>
                        <span>{{ $supplier->payment_method ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Member Since:</span>
                        <span>{{ $supplier->created_at->format('M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Last Updated:</span>
                        <span>{{ $supplier->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
