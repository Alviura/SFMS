@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Details</h3>
                    <div class="card-tools">
                        <a href="{{ route('supplier-payments.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <a href="{{ route('supplier-payments.edit', $supplierPayment) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <!-- Payment Status Card -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="info-box {{ $supplierPayment->status == 'completed' ? 'bg-success' : ($supplierPayment->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                <span class="info-box-icon">
                                    @if($supplierPayment->status == 'completed')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($supplierPayment->status == 'pending')
                                        <i class="fas fa-clock"></i>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                    @endif
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Payment Status</span>
                                    <span class="info-box-number">{{ ucfirst($supplierPayment->status) }}</span>
                                    <span class="info-box-text">
                                        KES {{ number_format($supplierPayment->amount, 2) }} via {{ $supplierPayment->payment_method }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Payment Information</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th style="width: 30%">Payment Date</th>
                                            <td>{{ $supplierPayment->payment_date->format('M d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Amount</th>
                                            <td>KES {{ number_format($supplierPayment->amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Payment Method</th>
                                            <td>{{ $supplierPayment->payment_method }}</td>
                                        </tr>
                                        <tr>
                                            <th>Reference Number</th>
                                            <td>{{ $supplierPayment->reference_number ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                @if($supplierPayment->status == 'completed')
                                                    <span class="badge badge-success">Completed</span>
                                                @elseif($supplierPayment->status == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($supplierPayment->status == 'failed')
                                                    <span class="badge badge-danger">Failed</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ ucfirst($supplierPayment->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Recorded By</th>
                                            <td>{{ $supplierPayment->user->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Created At</th>
                                            <td>{{ $supplierPayment->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated</th>
                                            <td>{{ $supplierPayment->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card card-info">
                                <div class="card-header">
                                    <h3 class="card-title">Supplier Information</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th style="width: 30%">Supplier</th>
                                            <td>
                                                <a href="{{ route('milk-suppliers.show', $supplierPayment->supplier) }}">
                                                    {{ $supplierPayment->supplier->name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Supplier ID</th>
                                            <td>{{ $supplierPayment->supplier->supplier_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Contact Person</th>
                                            <td>{{ $supplierPayment->supplier->contact_person ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Phone</th>
                                            <td>{{ $supplierPayment->supplier->phone }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $supplierPayment->supplier->email ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Payment Method</th>
                                            <td>{{ $supplierPayment->supplier->payment_method ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bank Details</th>
                                            <td>
                                                @if($supplierPayment->supplier->bank_name && $supplierPayment->supplier->bank_account_number)
                                                    {{ $supplierPayment->supplier->bank_name }} - {{ $supplierPayment->supplier->bank_account_number }}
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
                    
                    <!-- Milk Collection Details (if applicable) -->
                    @if($supplierPayment->milkCollection)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Linked Milk Collection</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th style="width: 20%">Collection Date</th>
                                            <td>{{ $supplierPayment->milkCollection->collection_date->format('M d, Y') }}</td>
                                            <th style="width: 20%">Quantity</th>
                                            <td>{{ number_format($supplierPayment->milkCollection->quantity, 2) }} Liters</td>
                                        </tr>
                                        <tr>
                                            <th>Quality Rating</th>
                                            <td>
                                                @if($supplierPayment->milkCollection->quality_rating)
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $supplierPayment->milkCollection->quality_rating)
                                                            <i class="fas fa-star text-warning"></i>
                                                        @else
                                                            <i class="far fa-star"></i>
                                                        @endif
                                                    @endfor
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <th>Rate per Liter</th>
                                            <td>KES {{ number_format($supplierPayment->milkCollection->rate_per_liter, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total Value</th>
                                            <td>KES {{ number_format($supplierPayment->milkCollection->total_value, 2) }}</td>
                                            <th>Payment Status</th>
                                            <td>
                                                @if($supplierPayment->milkCollection->payment_status == 'paid')
                                                    <span class="badge badge-success">Paid</span>
                                                @elseif($supplierPayment->milkCollection->payment_status == 'partial')
                                                    <span class="badge badge-warning">Partially Paid</span>
                                                @else
                                                    <span class="badge badge-danger">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>View Collection</th>
                                            <td colspan="3">
                                                <a href="{{ route('milk-collections.show', $supplierPayment->milkCollection) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View Collection Details
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Notes -->
                    @if($supplierPayment->notes)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-outline card-secondary">
                                <div class="card-header">
                                    <h3 class="card-title">Notes</h3>
                                </div>
                                <div class="card-body">
                                    {{ $supplierPayment->notes }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="card-footer">
                    <div class="btn-group">
                        <a href="{{ route('supplier-payments.edit', $supplierPayment) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('milk-suppliers.show', $supplierPayment->supplier) }}" class="btn btn-info">
                            <i class="fas fa-user"></i> View Supplier
                        </a>
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this payment?</p>
                <p><strong>Date:</strong> {{ $supplierPayment->payment_date->format('M d, Y') }}</p>
                <p><strong>Supplier:</strong> {{ $supplierPayment->supplier->name }}</p>
                <p><strong>Amount:</strong> KES {{ number_format($supplierPayment->amount, 2) }}</p>
                @if($supplierPayment->milkCollection)
                    <p class="text-warning">Warning: This will update the payment status of the linked milk collection.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('supplier-payments.destroy', $supplierPayment) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
