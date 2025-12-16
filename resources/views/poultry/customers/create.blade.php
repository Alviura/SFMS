@extends('layouts.dashboard')

@section('title', isset($customer) ? 'Edit Customer' : 'Add Customer')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users mr-2"></i>{{ isset($customer) ? 'Edit' : 'Add' }} Customer</h1>
            <p class="text-muted mb-0">{{ isset($customer) ? 'Update customer information' : 'Add new customer with complete details' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.customers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Customers
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Customers</span>
                    <span class="info-box-number">{{ \App\Models\PoultryCustomer::count() }}</span>
                    <div class="progress"><div class="progress-bar bg-primary" style="width: 70%"></div></div>
                    <span class="progress-description"><span class="text-primary"><i class="fas fa-user-plus"></i> Registered</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ \App\Models\PoultryCustomer::where('status', 'active')->count() }}</span>
                    <div class="progress"><div class="progress-bar bg-success" style="width: 85%"></div></div>
                    <span class="progress-description"><span class="text-success"><i class="fas fa-handshake"></i> Doing business</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-credit-card"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Credit</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryCustomer::sum('credit_limit') ?? 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-warning" style="width: 60%"></div></div>
                    <span class="progress-description"><span class="text-warning"><i class="fas fa-money-bill-wave"></i> Credit facility</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1"><i class="fas fa-file-invoice-dollar"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Outstanding</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryInvoice::where('payment_status', '!=', 'paid')->sum('balance_due') ?? 0) }}</span>
                    <div class="progress"><div class="progress-bar bg-info" style="width: 40%"></div></div>
                    <span class="progress-description"><span class="text-info"><i class="fas fa-hourglass-half"></i> Receivables</span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ isset($customer) ? route('poultry.customers.update', $customer) : route('poultry.customers.store') }}" method="POST">
                @csrf
                @if(isset($customer)) @method('PUT') @endif
                
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Customer Information</h3>
                        <div class="card-tools"><button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-user mr-1"></i>Customer Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                           value="{{ old('name') }}" required>
                                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="customer_code"><i class="fas fa-hashtag mr-1"></i>Customer Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('customer_code') is-invalid @enderror" id="customer_code" name="customer_code"
                                           value="{{ old('customer_code', $customerCode) }}" required placeholder="CUST-2025-0001">
                                    @error('customer_code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    <small class="form-text text-muted">Auto-suggested format: CUST-YYYY-XXXX (editable)</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="customer_type"><i class="fas fa-tag mr-1"></i>Customer Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('customer_type') is-invalid @enderror" id="customer_type" name="customer_type" required>
                                        <option value="">Select Type</option>
                                        <option value="wholesale" {{ old('customer_type', $customer->customer_type ?? '') == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                                        <option value="retail" {{ old('customer_type', $customer->customer_type ?? '') == 'retail' ? 'selected' : '' }}>Retail</option>
                                        <option value="contract" {{ old('customer_type', $customer->customer_type ?? '') == 'contract' ? 'selected' : '' }}>Contract</option>
                                        <option value="individual" {{ old('customer_type', $customer->customer_type ?? '') == 'individual' ? 'selected' : '' }}>Individual</option>
                                    </select>
                                    @error('customer_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone mr-1"></i>Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" 
                                           value="{{ old('phone', $customer->phone ?? '') }}" required>
                                    @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope mr-1"></i>Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                                           value="{{ old('email', $customer->email ?? '') }}">
                                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address"><i class="fas fa-map-marker-alt mr-1"></i>Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $customer->address ?? '') }}</textarea>
                            @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-credit-card mr-1"></i>Credit & Payment Terms</h3>
                        <div class="card-tools"><button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="credit_limit"><i class="fas fa-money-bill-wave mr-1"></i>Credit Limit (KES)</label>
                                    <input type="number" class="form-control @error('credit_limit') is-invalid @enderror" id="credit_limit" name="credit_limit" 
                                           value="{{ old('credit_limit', $customer->credit_limit ?? 0) }}" step="0.01" min="0">
                                    @error('credit_limit')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    <small class="form-text text-muted">Maximum credit allowed</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_terms"><i class="fas fa-calendar-alt mr-1"></i>Payment Terms</label>
                                    <select class="form-control @error('payment_terms') is-invalid @enderror" id="payment_terms" name="payment_terms">
                                        <option value="cash" {{ old('payment_terms', $customer->payment_terms ?? 'cash') == 'cash' ? 'selected' : '' }}>Cash on Delivery</option>
                                        <option value="credit_7" {{ old('payment_terms', $customer->payment_terms ?? '') == 'credit_7' ? 'selected' : '' }}>Net 7 Days</option>
                                        <option value="credit_14" {{ old('payment_terms', $customer->payment_terms ?? '') == 'credit_14' ? 'selected' : '' }}>Net 14 Days</option>
                                        <option value="credit_30" {{ old('payment_terms', $customer->payment_terms ?? '') == 'credit_30' ? 'selected' : '' }}>Net 30 Days</option>
                                        <option value="credit_60" {{ old('payment_terms', $customer->payment_terms ?? '') == 'credit_60' ? 'selected' : '' }}>Net 60 Days</option>
                                    </select>
                                    @error('payment_terms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_id"><i class="fas fa-id-card mr-1"></i>Tax ID / PIN</label>
                                    <input type="text" class="form-control @error('tax_id') is-invalid @enderror" id="tax_id" name="tax_id" 
                                           value="{{ old('tax_id', $customer->tax_id ?? '') }}">
                                    @error('tax_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', $customer->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $customer->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ old('status', $customer->status ?? '') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>{{ isset($customer) ? 'Update Customer' : 'Add Customer' }}
                            </button>
                            <a href="{{ route('poultry.customers.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card card-success card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-book mr-1"></i>Customer Management</h3></div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3"><i class="fas fa-user-check text-white"></i></div>
                        <div><div class="font-weight-bold">Verification</div><small class="text-muted">Verify customer details before credit</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3"><i class="fas fa-chart-line text-white"></i></div>
                        <div><div class="font-weight-bold">Credit Assessment</div><small class="text-muted">Evaluate creditworthiness regularly</small></div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3"><i class="fas fa-file-contract text-white"></i></div>
                        <div><div class="font-weight-bold">Agreements</div><small class="text-muted">Use written contracts for credit terms</small></div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3"><i class="fas fa-bell text-white"></i></div>
                        <div><div class="font-weight-bold">Follow-up</div><small class="text-muted">Regular communication on dues</small></div>
                    </div>
                </div>
            </div>

            <div class="card card-info card-outline elevation-3">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i>Best Practices</h3></div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Maintain accurate records</li>
                        <li>Set clear payment terms</li>
                        <li>Monitor payment history</li>
                        <li>Build strong relationships</li>
                        <li>Regular account reviews</li>
                        <li>Prompt invoicing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.info-box-number { font-weight: bold; }
.form-control:focus { border-color: #007bff; box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }
.btn-lg { padding: 0.75rem 1.5rem; font-size: 1.1rem; }
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Add any custom JS here
});
</script>
@stop
