@extends('layouts.dashboard')

@section('title', 'Edit Insurance Policy')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Insurance Policy</h1>
            <p class="text-muted mb-0">Update insurance policy information for comprehensive coverage tracking and premium management</p>
        </div>
        <div>
            <a href="{{ route('insurance-policies.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Insurance Policies
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-file-contract"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Policy</span>
                    <span class="info-box-number">{{ $policy->policy_name ?? 'Policy' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-edit"></i> Being updated
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Coverage Amount</span>
                    <span class="info-box-number">KSh {{ number_format($policy->insured_value ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-shield-alt"></i> Protection value
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $policy->status ?? 'active';
                    $statusColor = $status == 'active' ? 'success' : ($status == 'expired' ? 'warning' : 'danger');
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'active' ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Status</span>
                    <span class="info-box-number">{{ ucfirst($status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'active' ? 100 : 50 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $statusColor }}">
                            <i class="fas fa-info-circle"></i> Policy status
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-credit-card"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Premium Amount</span>
                    <span class="info-box-number">KSh {{ number_format($policy->premium_amount ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-dollar-sign"></i> Premium cost
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Policy Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract mr-1"></i>
                        Policy Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('insurance-policies.update', $policy) }}" method="POST" id="policyForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Policy Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Policy Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="insurance_provider_id"><i class="fas fa-building mr-1"></i>Insurance Provider <span class="text-danger">*</span></label>
                                            <select name="insurance_provider_id" id="insurance_provider_id" class="form-control @error('insurance_provider_id') is-invalid @enderror" required>
                                                <option value="">Select Provider</option>
                                                @if(isset($providers))
                                                    @foreach($providers as $provider)
                                                        <option value="{{ $provider->id }}" {{ old('insurance_provider_id', $policy->insurance_provider_id ?? $policy->provider_id) == $provider->id ? 'selected' : '' }}>
                                                            {{ $provider->name ?? $provider->provider_name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('insurance_provider_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="cow_id"><i class="fas fa-cow mr-1"></i>Select Cow</label>
                                            <select name="cow_id" id="cow_id" class="form-control @error('cow_id') is-invalid @enderror">
                                                <option value="">Select Cow (Optional)</option>
                                                @if(isset($cows))
                                                    @foreach($cows as $cow)
                                                        <option value="{{ $cow->id }}" {{ old('cow_id', $policy->cow_id) == $cow->id ? 'selected' : '' }}>
                                                            {{ $cow->ear_tag }} - {{ $cow->name ?? 'No Name' }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('cow_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="policy_number"><i class="fas fa-hashtag mr-1"></i>Policy Number <span class="text-danger">*</span></label>
                                            <input type="text" name="policy_number" id="policy_number" class="form-control @error('policy_number') is-invalid @enderror" value="{{ old('policy_number', $policy->policy_number) }}" required placeholder="e.g., POL-2023-001">
                                            @error('policy_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="policy_name"><i class="fas fa-tag mr-1"></i>Policy Name <span class="text-danger">*</span></label>
                                            <input type="text" name="policy_name" id="policy_name" class="form-control @error('policy_name') is-invalid @enderror" value="{{ old('policy_name', $policy->policy_name) }}" required placeholder="e.g., Livestock Comprehensive Coverage">
                                            @error('policy_name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Coverage Details -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-shield-alt mr-2 text-success"></i>Coverage Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="coverage_type"><i class="fas fa-list mr-1"></i>Coverage Type <span class="text-danger">*</span></label>
                                            <select name="coverage_type" id="coverage_type" class="form-control @error('coverage_type') is-invalid @enderror" required>
                                                <option value="">Select Coverage Type</option>
                                                <option value="death" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'death' ? 'selected' : '' }}>Death Coverage</option>
                                                <option value="theft" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'theft' ? 'selected' : '' }}>Theft Protection</option>
                                                <option value="disease" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'disease' ? 'selected' : '' }}>Disease Coverage</option>
                                                <option value="calving" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'calving' ? 'selected' : '' }}>Calving Complications</option>
                                                <option value="comprehensive" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'comprehensive' ? 'selected' : '' }}>Comprehensive Coverage</option>
                                                <option value="livestock" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'livestock' ? 'selected' : '' }}>Livestock Insurance</option>
                                                <option value="motor" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'motor' ? 'selected' : '' }}>Motor Insurance</option>
                                                <option value="property" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'property' ? 'selected' : '' }}>Property Insurance</option>
                                                <option value="crop" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'crop' ? 'selected' : '' }}>Crop Insurance</option>
                                                <option value="equipment" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'equipment' ? 'selected' : '' }}>Equipment Insurance</option>
                                                <option value="liability" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'liability' ? 'selected' : '' }}>Liability Insurance</option>
                                                <option value="health" {{ old('coverage_type', $policy->coverage_type ?? $policy->policy_type) == 'health' ? 'selected' : '' }}>Health Insurance</option>
                                            </select>
                                            @error('coverage_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="coverage_amount"><i class="fas fa-money-bill-wave mr-1"></i>Coverage Amount (KSh) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="coverage_amount" id="coverage_amount" class="form-control @error('coverage_amount') is-invalid @enderror" value="{{ old('coverage_amount', $policy->insured_value) }}" required placeholder="500000.00">
                                            @error('coverage_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="premium_amount"><i class="fas fa-credit-card mr-1"></i>Premium Amount (KSh) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="premium_amount" id="premium_amount" class="form-control @error('premium_amount') is-invalid @enderror" value="{{ old('premium_amount', $policy->premium_amount) }}" required placeholder="5000.00">
                                            @error('premium_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deductible"><i class="fas fa-minus-circle mr-1"></i>Deductible (KSh)</label>
                                            <input type="number" step="0.01" name="deductible" id="deductible" class="form-control @error('deductible') is-invalid @enderror" value="{{ old('deductible', $policy->deductible ?? '0.00') }}" placeholder="10000.00">
                                            @error('deductible')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Policy Dates -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-calendar mr-2 text-warning"></i>Policy Dates
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="start_date"><i class="fas fa-calendar-plus mr-1"></i>Start Date <span class="text-danger">*</span></label>
                                            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $policy->start_date ? $policy->start_date->format('Y-m-d') : '') }}" required>
                                            @error('start_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="end_date"><i class="fas fa-calendar-times mr-1"></i>End Date <span class="text-danger">*</span></label>
                                            <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $policy->end_date ? $policy->end_date->format('Y-m-d') : '') }}" required>
                                            @error('end_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="renewal_date"><i class="fas fa-redo mr-1"></i>Renewal Date</label>
                                            <input type="date" name="renewal_date" id="renewal_date" class="form-control @error('renewal_date') is-invalid @enderror" value="{{ old('renewal_date', $policy->renewal_date ? $policy->renewal_date->format('Y-m-d') : '') }}">
                                            @error('renewal_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_frequency"><i class="fas fa-clock mr-1"></i>Payment Frequency <span class="text-danger">*</span></label>
                                            <select name="payment_frequency" id="payment_frequency" class="form-control @error('payment_frequency') is-invalid @enderror" required>
                                                <option value="">Select Frequency</option>
                                                <option value="monthly" {{ old('payment_frequency', $policy->payment_frequency) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                <option value="quarterly" {{ old('payment_frequency', $policy->payment_frequency) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                <option value="semi_annual" {{ old('payment_frequency', $policy->payment_frequency) == 'semi_annual' ? 'selected' : '' }}>Semi-Annual</option>
                                                <option value="annual" {{ old('payment_frequency', $policy->payment_frequency) == 'annual' ? 'selected' : '' }}>Annual</option>
                                            </select>
                                            @error('payment_frequency')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                                <option value="active" {{ old('status', $policy->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="pending" {{ old('status', $policy->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="expired" {{ old('status', $policy->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                                <option value="cancelled" {{ old('status', $policy->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Policy Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional notes about this insurance policy">{{ old('notes', $policy->notes ?? $policy->description) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Update Policy
                                        </button>
                                        <a href="{{ route('insurance-policies.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Coverage Types Guide -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Coverage Types Guide
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="coverage-types-guide">
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-success mr-2">LIVESTOCK</span>
                                <small class="text-muted">Animal Protection</small>
                            </div>
                            <p class="text-sm mb-1">Coverage for cattle, goats, sheep</p>
                            <small class="text-muted">Death, theft, disease, accidents</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning mr-2">CROP</span>
                                <small class="text-muted">Harvest Protection</small>
                            </div>
                            <p class="text-sm mb-1">Coverage for crop yields</p>
                            <small class="text-muted">Weather, pest, disease damage</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info mr-2">EQUIPMENT</span>
                                <small class="text-muted">Machinery Coverage</small>
                            </div>
                            <p class="text-sm mb-1">Farm equipment protection</p>
                            <small class="text-muted">Tractors, milking machines, tools</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary mr-2">PROPERTY</span>
                                <small class="text-muted">Building Protection</small>
                            </div>
                            <p class="text-sm mb-1">Structures and buildings</p>
                            <small class="text-muted">Barns, storage, farmhouse</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-danger mr-2">LIABILITY</span>
                                <small class="text-muted">Legal Protection</small>
                            </div>
                            <p class="text-sm mb-1">Third-party liability</p>
                            <small class="text-muted">Accidents, injuries, damages</small>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-secondary mr-2">COMPREHENSIVE</span>
                                <small class="text-muted">All-in-One</small>
                            </div>
                            <p class="text-sm mb-1">Multiple coverage types</p>
                            <small class="text-muted">Combined protection package</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Payment Frequency Guide -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar mr-1"></i>
                        Payment Frequency
                    </h3>
                </div>
                <div class="card-body">
                    <div class="payment-guide">
                        <div class="mb-3">
                            <strong class="text-success">Monthly</strong>
                            <br><small class="text-muted">12 payments per year - Lower individual amounts</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Quarterly</strong>
                            <br><small class="text-muted">4 payments per year - Moderate amounts</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Semi-Annual</strong>
                            <br><small class="text-muted">2 payments per year - Higher amounts</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-primary">Annual</strong>
                            <br><small class="text-muted">1 payment per year - Highest amount, often discounted</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="policy-actions">
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="resetToOriginal()">
                            <i class="fas fa-undo mr-2"></i>Reset to Original
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="validatePolicy()">
                            <i class="fas fa-check mr-2"></i>Validate Policy
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="previewChanges()">
                            <i class="fas fa-eye mr-2"></i>Preview Changes
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-block" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Policy
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                    </div>
                    <p class="text-center">Are you sure you want to delete this insurance policy?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $policy->policy_name ?? 'Insurance Policy' }}</strong>
                        ({{ $policy->policy_number ?? 'No Number' }})
                    </p>
                    <p class="text-center text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('insurance-policies.destroy', $policy) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Policy</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.coverage-types-guide {
    font-size: 0.9rem;
}

.payment-guide {
    font-size: 0.9rem;
}

.policy-actions {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.card.border-success {
    border: 2px solid #28a745 !important;
}

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.badge {
    font-size: 0.7rem;
    min-width: 80px;
}

.text-sm {
    font-size: 0.875rem;
}
</style>
@stop

@section('js')
<script>
// Store original values for reset functionality
const originalValues = {
    insurance_provider_id: '{{ $policy->insurance_provider_id ?? $policy->provider_id ?? "" }}',
    cow_id: '{{ $policy->cow_id ?? "" }}',
    policy_number: '{{ $policy->policy_number ?? "" }}',
    policy_name: '{{ $policy->policy_name ?? "" }}',
    coverage_type: '{{ $policy->coverage_type ?? $policy->policy_type ?? "" }}',
    coverage_amount: '{{ $policy->coverage_amount ?? "" }}',
    premium_amount: '{{ $policy->premium_amount ?? "" }}',
    deductible: '{{ $policy->deductible ?? "" }}',
    start_date: '{{ $policy->start_date ? $policy->start_date->format("Y-m-d") : "" }}',
    end_date: '{{ $policy->end_date ? $policy->end_date->format("Y-m-d") : "" }}',
    renewal_date: '{{ $policy->renewal_date ? $policy->renewal_date->format("Y-m-d") : "" }}',
    payment_frequency: '{{ $policy->payment_frequency ?? "" }}',
    status: '{{ $policy->status ?? "" }}',
    notes: '{{ $policy->notes ?? $policy->description ?? "" }}'
};

$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});

function resetToOriginal() {
    if (confirm('Are you sure you want to reset all fields to their original values?')) {
        Object.keys(originalValues).forEach(function(key) {
            const field = document.getElementById(key);
            if (field) {
                field.value = originalValues[key];
            }
        });
        alert('Form has been reset to original values.');
    }
}

function validatePolicy() {
    var errors = [];
    var provider = $('#insurance_provider_id').val();
    var policyNumber = $('#policy_number').val();
    var policyName = $('#policy_name').val();
    var coverageType = $('#coverage_type').val();
    var coverageAmount = $('#coverage_amount').val();
    var premiumAmount = $('#premium_amount').val();
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();
    var paymentFrequency = $('#payment_frequency').val();
    
    if (!provider) errors.push('Insurance provider is required');
    if (!policyNumber) errors.push('Policy number is required');
    if (!policyName) errors.push('Policy name is required');
    if (!coverageType) errors.push('Coverage type is required');
    if (!coverageAmount) errors.push('Coverage amount is required');
    if (!premiumAmount) errors.push('Premium amount is required');
    if (!startDate) errors.push('Start date is required');
    if (!endDate) errors.push('End date is required');
    if (!paymentFrequency) errors.push('Payment frequency is required');
    
    if (startDate && endDate && new Date(startDate) >= new Date(endDate)) {
        errors.push('End date must be after start date');
    }
    
    if (errors.length > 0) {
        alert('Validation Errors:\n- ' + errors.join('\n- '));
    } else {
        alert('All policy information looks good! Ready to update policy.');
    }
}

function previewChanges() {
    var provider = $('#insurance_provider_id option:selected').text();
    var policyNumber = $('#policy_number').val();
    var policyName = $('#policy_name').val();
    var coverageType = $('#coverage_type option:selected').text();
    var coverageAmount = $('#coverage_amount').val();
    var premiumAmount = $('#premium_amount').val();
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();
    var paymentFrequency = $('#payment_frequency option:selected').text();
    var status = $('#status option:selected').text();
    var notes = $('#notes').val();
    
    if (!policyNumber || !policyName) {
        alert('Please enter policy number and name first.');
        return;
    }
    
    var preview = `
INSURANCE POLICY UPDATE PREVIEW:

Provider: ${provider || 'Not selected'}
Policy Number: ${policyNumber}
Policy Name: ${policyName}
Coverage Type: ${coverageType || 'Not selected'}
Coverage Amount: KSh ${coverageAmount ? parseFloat(coverageAmount).toLocaleString() : '0'}
Premium Amount: KSh ${premiumAmount ? parseFloat(premiumAmount).toLocaleString() : '0'}
Start Date: ${startDate || 'Not specified'}
End Date: ${endDate || 'Not specified'}
Payment Frequency: ${paymentFrequency || 'Not selected'}
Status: ${status}

Notes:
${notes || 'No additional notes'}

These changes will be saved to your insurance management system.`;
    
    alert(preview);
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Form validation
$('#policyForm').on('submit', function(e) {
    var provider = $('#insurance_provider_id').val();
    var policyNumber = $('#policy_number').val();
    var policyName = $('#policy_name').val();
    var coverageType = $('#coverage_type').val();
    var coverageAmount = $('#coverage_amount').val();
    var premiumAmount = $('#premium_amount').val();
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();
    var paymentFrequency = $('#payment_frequency').val();
    
    if (!provider || !policyNumber || !policyName || !coverageType || !coverageAmount || !premiumAmount || !startDate || !endDate || !paymentFrequency) {
        e.preventDefault();
        alert('Please fill in all required fields');
        return false;
    }
    
    if (new Date(startDate) >= new Date(endDate)) {
        e.preventDefault();
        alert('End date must be after start date');
        $('#end_date').focus();
        return false;
    }
    
    return true;
});
</script>
@stop
