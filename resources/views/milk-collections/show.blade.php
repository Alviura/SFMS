@extends('layouts.dashboard')

@section('title', 'Milk Collection Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tint mr-2"></i>Collection #{{ $collection->collection_id ?? $collection->id }} <small class="text-muted">({{ $collection->collection_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Detailed collection information and quality assessment data</p>
        </div>
        <div>
            <a href="{{ route('milk-collections.collections.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Collections
            </a>
            <a href="{{ route('milk-collections.collections.edit', $collection->id) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Collection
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

    <!-- Collection Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Quantity</span>
                    <span class="info-box-number">{{ number_format($collection->quantity, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($collection->quantity / 500) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Milk collected
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $collection->rejected_quantity > 0 ? 'danger' : 'success' }} elevation-1">
                    <i class="fas fa-{{ $collection->rejected_quantity > 0 ? 'times-circle' : 'check-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Accepted</span>
                    <span class="info-box-number">{{ number_format($collection->accepted_quantity, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $collection->rejected_quantity > 0 ? 'danger' : 'success' }}" style="width: {{ ($collection->accepted_quantity / $collection->quantity) * 100 }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $collection->rejected_quantity > 0 ? number_format($collection->rejected_quantity, 1) . 'L rejected' : 'All accepted' }}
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
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KES {{ number_format($collection->total_value, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $collection->amount_paid > 0 ? (($collection->amount_paid / $collection->total_value) * 100) : 25 }}%"></div>
                    </div>
                    <span class="progress-description">
                        @ KES {{ number_format($collection->price_per_liter, 2) }}/L
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $collection->payment_status == 'paid' ? 'success' : ($collection->payment_status == 'partial' ? 'warning' : 'danger') }} elevation-1">
                    <i class="fas fa-{{ $collection->payment_status == 'paid' ? 'check-circle' : ($collection->payment_status == 'partial' ? 'exclamation-circle' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Payment</span>
                    <span class="info-box-number">{{ ucfirst($collection->payment_status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $collection->payment_status == 'paid' ? 'success' : ($collection->payment_status == 'partial' ? 'warning' : 'danger') }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        KES {{ number_format($collection->amount_due, 0) }} due
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Collection Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="collectionTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">
                                <i class="fas fa-flask mr-1"></i> Quality Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payment-tab" data-toggle="tab" href="#payment" role="tab" aria-controls="payment" aria-selected="false">
                                <i class="fas fa-money-bill-wave mr-1"></i> Payment Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="supplier-tab" data-toggle="tab" href="#supplier" role="tab" aria-controls="supplier" aria-selected="false">
                                <i class="fas fa-user mr-1"></i> Supplier Details
                            </a>
                        </li>
                        @if($collection->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="collectionTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-clipboard-list mr-2"></i>Collection Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-barcode mr-2 text-primary"></i>Collection ID</th>
                                                <td><span class="badge badge-primary">{{ $collection->collection_id ?? 'N/A' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-info"></i>Collection Date</th>
                                                <td><strong>{{ $collection->collection_date->format('F d, Y') }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-secondary"></i>Collection Time</th>
                                                <td>{{ $collection->collection_time ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-building mr-2 text-success"></i>Collection Center</th>
                                                <td>{{ $collection->collection_center ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-route mr-2 text-info"></i>Collection Route</th>
                                                <td>{{ $collection->collection_route ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-tie mr-2 text-danger"></i>Collector Name</th>
                                                <td>{{ $collection->collector_name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tint mr-2 text-primary"></i>Total Quantity</th>
                                                <td><strong class="text-primary">{{ number_format($collection->quantity, 2) }} Liters</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-check-circle mr-2 text-success"></i>Accepted Quantity</th>
                                                <td><strong class="text-success">{{ number_format($collection->accepted_quantity, 2) }} Liters</strong></td>
                                            </tr>
                                            @if($collection->rejected_quantity > 0)
                                            <tr>
                                                <th><i class="fas fa-times-circle mr-2 text-danger"></i>Rejected Quantity</th>
                                                <td><strong class="text-danger">{{ number_format($collection->rejected_quantity, 2) }} Liters</strong></td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $collection->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Recorded On</th>
                                                <td>{{ $collection->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Quality Details Tab -->
                        <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-flask mr-2"></i>Quality Assessment</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-vial mr-2"></i>Composition Analysis</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Fat Percentage:</th>
                                                            <td>{{ $collection->fat_percentage ? number_format($collection->fat_percentage, 2) . '%' : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>SNF Percentage:</th>
                                                            <td>{{ $collection->snf_percentage ? number_format($collection->snf_percentage, 2) . '%' : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Density:</th>
                                                            <td>{{ $collection->density ? number_format($collection->density, 3) : 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-{{ $collection->rejected_quantity > 0 ? 'danger' : 'success' }}">
                                                <div class="card-header bg-{{ $collection->rejected_quantity > 0 ? 'danger' : 'success' }} text-white">
                                                    <h6 class="mb-0"><i class="fas fa-{{ $collection->rejected_quantity > 0 ? 'times' : 'check' }} mr-2"></i>Quality Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                @if($collection->rejected_quantity > 0)
                                                                    <span class="badge badge-danger">Partially Rejected</span>
                                                                @else
                                                                    <span class="badge badge-success">Fully Accepted</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Rejection Reason:</th>
                                                            <td>{{ $collection->rejection_reason ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Storage Tank:</th>
                                                            <td>
                                                                @if($collection->storage)
                                                                    <a href="{{ route('milk-storage.show', $collection->storage) }}">
                                                                        <span class="badge badge-info">Tank #{{ $collection->storage->tank_number ?? $collection->storage->id }}</span>
                                                                    </a>
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Info Tab -->
                        <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-money-bill-wave mr-2"></i>Payment Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-calculator mr-2"></i>Payment Calculation</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Price Per Liter:</th>
                                                            <td><strong class="text-success">KES {{ number_format($collection->price_per_liter, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Accepted Quantity:</th>
                                                            <td>{{ number_format($collection->accepted_quantity, 2) }} L</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Value:</th>
                                                            <td><strong class="text-success">KES {{ number_format($collection->total_value, 2) }}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-{{ $collection->payment_status == 'paid' ? 'success' : ($collection->payment_status == 'partial' ? 'warning' : 'danger') }}">
                                                <div class="card-header bg-{{ $collection->payment_status == 'paid' ? 'success' : ($collection->payment_status == 'partial' ? 'warning' : 'danger') }} text-white">
                                                    <h6 class="mb-0"><i class="fas fa-credit-card mr-2"></i>Payment Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Payment Status:</th>
                                                            <td>
                                                                @if($collection->payment_status == 'paid')
                                                                    <span class="badge badge-success">Paid</span>
                                                                @elseif($collection->payment_status == 'partial')
                                                                    <span class="badge badge-warning">Partial</span>
                                                                @else
                                                                    <span class="badge badge-danger">Pending</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Amount Paid:</th>
                                                            <td><strong class="text-success">KES {{ number_format($collection->amount_paid, 2) }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Amount Due:</th>
                                                            <td>
                                                                <strong class="text-{{ $collection->amount_due > 0 ? 'warning' : 'success' }}">
                                                                    KES {{ number_format($collection->amount_due, 2) }}
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($collection->payments->count() > 0)
                                    <!-- Payment History -->
                                    <div class="card border-primary mt-3">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-history mr-2"></i>Payment History</h6>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-striped mb-0">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Amount</th>
                                                            <th>Method</th>
                                                            <th>Reference</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($collection->payments as $payment)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <strong>{{ $payment->payment_date->format('M d, Y') }}</strong>
                                                                        <small class="d-block text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
                                                                    </div>
                                                                </td>
                                                                <td><strong class="text-success">KES {{ number_format($payment->amount, 2) }}</strong></td>
                                                                <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                                                                <td><span class="badge badge-info">{{ $payment->reference_number ?? 'N/A' }}</span></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Supplier Details Tab -->
                        <div class="tab-pane fade" id="supplier" role="tabpanel" aria-labelledby="supplier-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-user mr-2"></i>Supplier Information</h5>
                                        <a href="{{ route('milk-suppliers.suppliers.show', $collection->supplier) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye mr-1"></i> View Full Profile
                                        </a>
                                    </div>
                                    
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-user mr-2 text-info"></i>Supplier Name</th>
                                                <td>
                                                    <strong>{{ $collection->supplier->name }}</strong>
                                                    <a href="{{ route('milk-suppliers.suppliers.show', $collection->supplier) }}" class="btn btn-sm btn-outline-primary ml-2">
                                                        <i class="fas fa-external-link-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-barcode mr-2 text-primary"></i>Supplier ID</th>
                                                <td><span class="badge badge-primary">{{ $collection->supplier->supplier_id ?? 'N/A' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-tie mr-2 text-secondary"></i>Contact Person</th>
                                                <td>{{ $collection->supplier->contact_person ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                <td><strong class="text-success">{{ $collection->supplier->phone ?? 'N/A' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-danger"></i>Location</th>
                                                <td>{{ $collection->supplier->location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-{{ $collection->supplier->is_active ? 'check-circle' : 'times-circle' }} mr-2 text-{{ $collection->supplier->is_active ? 'success' : 'danger' }}"></i>Status</th>
                                                <td>
                                                    @if($collection->supplier->is_active)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        @if($collection->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Collection Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Notes & Comments</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $collection->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('milk-collections.collections.destroy', $collection->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this collection? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" {{ $collection->payments->count() > 0 ? 'disabled' : '' }}>
                            <i class="fas fa-trash mr-2"></i> Delete Collection
                        </button>
                    </form>
                    @if($collection->payments->count() > 0)
                        <small class="text-muted ml-2">Collections with payments cannot be deleted.</small>
                    @endif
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
                        <a href="{{ route('milk-collections.collections.edit', $collection->id) }}" class="btn btn-primary btn-block mb-2">
                            <i class="fas fa-edit mr-2"></i>Edit Collection
                        </a>
                        <a href="{{ route('supplier-payments.create', ['collection_id' => $collection->id]) }}" class="btn btn-success btn-block mb-2">
                            <i class="fas fa-money-bill-wave mr-2"></i>Record Payment
                        </a>
                        <a href="{{ route('milk-suppliers.suppliers.show', $collection->supplier) }}" class="btn btn-info btn-block mb-2">
                            <i class="fas fa-user mr-2"></i>View Supplier
                        </a>
                        <div class="btn-group btn-block">
                            <button class="btn btn-warning dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-file-export mr-2"></i>Reports
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#"><i class="fas fa-file-pdf mr-2"></i>Collection Receipt</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-chart-bar mr-2"></i>Quality Report</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-file-invoice mr-2"></i>Payment Statement</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Collection Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Collection Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ number_format($collection->quantity, 0) }}</h5>
                                <span class="description-text">LITERS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-success">{{ number_format($collection->price_per_liter, 0) }}</h5>
                                <span class="description-text">KES/LITER</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $collection->amount_due > 0 ? 'warning' : 'success' }}">
                                    {{ number_format($collection->amount_due, 0) }}
                                </h5>
                                <span class="description-text">OUTSTANDING</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-{{ $collection->payment_status == 'paid' ? 'success' : 'danger' }}">
                                    <i class="fas fa-{{ $collection->payment_status == 'paid' ? 'check' : 'clock' }}"></i>
                                </h5>
                                <span class="description-text">PAYMENT</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Collection Details -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Key Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Collection Date:</span>
                        <span class="font-weight-bold">{{ $collection->collection_date->format('M d, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Collector:</span>
                        <span>{{ Str::limit($collection->collector_name ?? 'N/A', 15) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Quality Status:</span>
                        <span>
                            @if($collection->rejected_quantity > 0)
                                <span class="badge badge-warning">Partial</span>
                            @else
                                <span class="badge badge-success">Accepted</span>
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Collection Center:</span>
                        <span>{{ Str::limit($collection->collection_center ?? 'N/A', 15) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Recorded On:</span>
                        <span>{{ $collection->created_at->format('M d') }}</span>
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
