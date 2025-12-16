@extends('layouts.dashboard')

@section('title', 'Edit Insurance Claim')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Insurance Claim</h1>
            <p class="text-muted mb-0">Update insurance claim information and processing details</p>
        </div>
        <div>
            <a href="{{ route('insurance-claims.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Claims
            </a>
            <a href="{{ route('insurance-claims.show', $insuranceClaim->id ?? 1) }}" class="btn btn-info">
                <i class="fas fa-eye mr-2"></i>View Details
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
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-file-medical"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Claim</span>
                    <span class="info-box-number">{{ $insuranceClaim->claim_number ?? 'CLM-001' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-edit"></i> Editing mode
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $insuranceClaim->status ?? 'draft';
                    $statusColor = $status == 'settled' ? 'success' : ($status == 'approved' ? 'info' : ($status == 'rejected' ? 'danger' : 'warning'));
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'settled' ? 'check-circle' : ($status == 'approved' ? 'thumbs-up' : 'flag') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Status</span>
                    <span class="info-box-number">{{ ucfirst($status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'settled' ? 100 : ($status == 'approved' ? 80 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Claim progress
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
                    <span class="info-box-text">Claimed Amount</span>
                    <span class="info-box-number">KSh {{ number_format(($insuranceClaim->claimed_amount ?? 0) / 1000) }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($insuranceClaim->claimed_amount ?? 0) / 500000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total amount
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $daysElapsed = $insuranceClaim->incident_date ? now()->diffInDays($insuranceClaim->incident_date) : 0;
                    $daysColor = $daysElapsed < 7 ? 'info' : ($daysElapsed < 30 ? 'warning' : 'danger');
                @endphp
                <span class="info-box-icon bg-{{ $daysColor }} elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Since Incident</span>
                    <span class="info-box-number">{{ $daysElapsed }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $daysColor }}" style="width: {{ min(($daysElapsed / 60) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Time elapsed
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Claims Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Edit Claim Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('insurance-claims.update', $insuranceClaim->id ?? 1) }}" method="POST" enctype="multipart/form-data" id="claimForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Claim Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Claim Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="policy_id"><i class="fas fa-file-contract mr-1"></i>Insurance Policy <span class="text-danger">*</span></label>
                                            <select name="policy_id" id="policy_id" class="form-control @error('policy_id') is-invalid @enderror" required>
                                                <option value="">Select Policy</option>
                                                @if(isset($policies))
                                                    @foreach($policies as $policy)
                                                        <option value="{{ $policy->id }}" {{ old('policy_id', $insuranceClaim->policy_id) == $policy->id ? 'selected' : '' }}>
                                                            {{ $policy->policy_number }} - {{ $policy->policy_name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('policy_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="provider_id"><i class="fas fa-building mr-1"></i>Insurance Provider <span class="text-danger">*</span></label>
                                            <select name="provider_id" id="provider_id" class="form-control @error('provider_id') is-invalid @enderror" required>
                                                <option value="">Select Provider</option>
                                                @if(isset($providers))
                                                    @foreach($providers as $provider)
                                                        <option value="{{ $provider->id }}" {{ old('provider_id', $insuranceClaim->provider_id) == $provider->id ? 'selected' : '' }}>
                                                            {{ $provider->provider_name }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('provider_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="cow_id"><i class="fas fa-cow mr-1"></i>Cow <span class="text-danger">*</span></label>
                                            <select name="cow_id" id="cow_id" class="form-control @error('cow_id') is-invalid @enderror" required>
                                                <option value="">Select Cow</option>
                                                @if(isset($cows))
                                                    @foreach($cows as $cow)
                                                        <option value="{{ $cow->id }}" {{ old('cow_id', $insuranceClaim->cow_id) == $cow->id ? 'selected' : '' }}>
                                                            {{ $cow->ear_tag_number }} - {{ $cow->breed }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            @error('cow_id')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="claim_number"><i class="fas fa-hashtag mr-1"></i>Claim Number <span class="text-danger">*</span></label>
                                            <input type="text" name="claim_number" id="claim_number" class="form-control @error('claim_number') is-invalid @enderror" value="{{ old('claim_number', $insuranceClaim->claim_number) }}" required placeholder="e.g., CLM-2023-001">
                                            @error('claim_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="claim_type"><i class="fas fa-list mr-1"></i>Claim Type <span class="text-danger">*</span></label>
                                            <select name="claim_type" id="claim_type" class="form-control @error('claim_type') is-invalid @enderror" required>
                                                <option value="">Select Claim Type</option>
                                                <option value="death" {{ old('claim_type', $insuranceClaim->claim_type) == 'death' ? 'selected' : '' }}>Death</option>
                                                <option value="theft" {{ old('claim_type', $insuranceClaim->claim_type) == 'theft' ? 'selected' : '' }}>Theft</option>
                                                <option value="disease" {{ old('claim_type', $insuranceClaim->claim_type) == 'disease' ? 'selected' : '' }}>Disease</option>
                                                <option value="calving" {{ old('claim_type', $insuranceClaim->claim_type) == 'calving' ? 'selected' : '' }}>Calving</option>
                                                <option value="other" {{ old('claim_type', $insuranceClaim->claim_type) == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('claim_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="incident_date"><i class="fas fa-calendar mr-1"></i>Incident Date <span class="text-danger">*</span></label>
                                            <input type="date" name="incident_date" id="incident_date" class="form-control @error('incident_date') is-invalid @enderror" value="{{ old('incident_date', $insuranceClaim->incident_date ? $insuranceClaim->incident_date->format('Y-m-d') : '') }}" required max="{{ date('Y-m-d') }}">
                                            @error('incident_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                                <option value="draft" {{ old('status', $insuranceClaim->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="filed" {{ old('status', $insuranceClaim->status) == 'filed' ? 'selected' : '' }}>Filed</option>
                                                <option value="under_review" {{ old('status', $insuranceClaim->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                                <option value="approved" {{ old('status', $insuranceClaim->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ old('status', $insuranceClaim->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                <option value="settled" {{ old('status', $insuranceClaim->status) == 'settled' ? 'selected' : '' }}>Settled</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Incident Details -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-exclamation-triangle mr-2 text-success"></i>Incident Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="incident_location"><i class="fas fa-map-marker-alt mr-1"></i>Incident Location</label>
                                            <input type="text" name="incident_location" id="incident_location" class="form-control @error('incident_location') is-invalid @enderror" value="{{ old('incident_location', $insuranceClaim->incident_location ?? 'Farm Location') }}" placeholder="Location where incident occurred">
                                            @error('incident_location')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="claimed_amount"><i class="fas fa-money-bill-wave mr-1"></i>Claimed Amount (KSh) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="claimed_amount" id="claimed_amount" class="form-control @error('claimed_amount') is-invalid @enderror" value="{{ old('claimed_amount', $insuranceClaim->claimed_amount) }}" required min="1" placeholder="0.00">
                                            @error('claimed_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="incident_description"><i class="fas fa-file-alt mr-1"></i>Incident Description <span class="text-danger">*</span></label>
                                            <textarea name="incident_description" id="incident_description" class="form-control @error('incident_description') is-invalid @enderror" rows="4" required placeholder="Provide detailed description of the incident">{{ old('incident_description', $insuranceClaim->incident_description) }}</textarea>
                                            @error('incident_description')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Settlement Details -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-hand-holding-usd mr-2 text-warning"></i>Settlement Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="settlement_amount"><i class="fas fa-money-check-alt mr-1"></i>Settlement Amount (KSh)</label>
                                            <input type="number" step="0.01" name="settlement_amount" id="settlement_amount" class="form-control @error('settlement_amount') is-invalid @enderror" value="{{ old('settlement_amount', $insuranceClaim->settlement_amount) }}" min="0" placeholder="0.00">
                                            @error('settlement_amount')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="settlement_date"><i class="fas fa-calendar-check mr-1"></i>Settlement Date</label>
                                            <input type="date" name="settlement_date" id="settlement_date" class="form-control @error('settlement_date') is-invalid @enderror" value="{{ old('settlement_date', $insuranceClaim->settlement_date ? $insuranceClaim->settlement_date->format('Y-m-d') : '') }}">
                                            @error('settlement_date')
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
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Any additional information that might be relevant to this claim">{{ old('notes', $insuranceClaim->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Claim
                                        </button>
                                        <div>
                                            <a href="{{ route('insurance-claims.show', $insuranceClaim->id ?? 1) }}" class="btn btn-secondary btn-lg mr-2">
                                                <i class="fas fa-times mr-2"></i>Cancel
                                            </a>
                                            <button type="button" class="btn btn-danger btn-lg" onclick="confirmDelete()">
                                                <i class="fas fa-trash mr-2"></i>Delete Claim
                                            </button>
                                        </div>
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
            <!-- Claim Types Guide -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Claim Types Guide
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="claim-types-guide">
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-danger mr-2">DEATH</span>
                                <small class="text-muted">Natural Death</small>
                            </div>
                            <p class="text-sm mb-1">Death due to illness or natural causes</p>
                            <small class="text-muted">Requires veterinary certificate</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning mr-2">THEFT</span>
                                <small class="text-muted">Animal Theft</small>
                            </div>
                            <p class="text-sm mb-1">Stolen or missing livestock</p>
                            <small class="text-muted">Police report required</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info mr-2">DISEASE</span>
                                <small class="text-muted">Disease Outbreak</small>
                            </div>
                            <p class="text-sm mb-1">Death from infectious diseases</p>
                            <small class="text-muted">Laboratory confirmation needed</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary mr-2">CALVING</span>
                                <small class="text-muted">Calving Issues</small>
                            </div>
                            <p class="text-sm mb-1">Death during or after calving</p>
                            <small class="text-muted">Breeding records required</small>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-secondary mr-2">OTHER</span>
                                <small class="text-muted">Other Causes</small>
                            </div>
                            <p class="text-sm mb-1">Accidents or other incidents</p>
                            <small class="text-muted">Detailed documentation needed</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Current Claim Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Current Claim Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border border-4 border-success" style="width: 80px; height: 80px;">
                            <i class="fas fa-edit fa-2x text-success"></i>
                        </div>
                    </div>
                    
                    <div class="current-claim-info">
                        <div class="mb-3">
                            <strong class="text-primary">Claim Number:</strong>
                            <br><span class="text-muted">{{ $insuranceClaim->claim_number ?? 'CLM-001' }}</span>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Current Status:</strong>
                            <br><span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Claimed Amount:</strong>
                            <br><span class="text-success font-weight-bold">KSh {{ number_format($insuranceClaim->claimed_amount ?? 0) }}</span>
                        </div>
                        @if($insuranceClaim->settlement_amount)
                        <div class="mb-3">
                            <strong class="text-primary">Settlement Amount:</strong>
                            <br><span class="text-success font-weight-bold">KSh {{ number_format($insuranceClaim->settlement_amount) }}</span>
                        </div>
                        @endif
                        <div class="mb-0">
                            <strong class="text-danger">Last Updated:</strong>
                            <br><span class="text-muted">{{ $insuranceClaim->updated_at ? $insuranceClaim->updated_at->format('M d, Y') : 'Today' }}</span>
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
                    <div class="claim-actions">
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="calculateSettlement()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Settlement
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="validateClaim()">
                            <i class="fas fa-check mr-2"></i>Validate Claim
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="previewClaim()">
                            <i class="fas fa-eye mr-2"></i>Preview Changes
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block" onclick="resetForm()">
                            <i class="fas fa-undo mr-2"></i>Reset Form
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
                    <p class="text-center">Are you sure you want to delete this insurance claim?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $insuranceClaim->claim_number ?? 'Insurance Claim' }}</strong>
                    </p>
                    <p class="text-center text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('insurance-claims.destroy', $insuranceClaim->id ?? 1) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Claim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.claim-types-guide {
    font-size: 0.9rem;
}

.current-claim-info {
    font-size: 0.9rem;
}

.claim-actions {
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
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});

function calculateSettlement() {
    var claimedAmount = parseFloat($('#claimed_amount').val()) || 0;
    
    if (!claimedAmount) {
        alert('Please enter claimed amount first.');
        return;
    }
    
    // Simple calculation - in real scenario this would be more complex
    var estimatedSettlement = claimedAmount * 0.9; // 90% of claimed amount
    
    $('#settlement_amount').val(estimatedSettlement.toFixed(2));
    
    alert(`Estimated settlement: KSh ${estimatedSettlement.toLocaleString()}\n\nThis is based on 90% of claimed amount. Actual settlement may vary based on policy terms.`);
}

function validateClaim() {
    var errors = [];
    var policyId = $('#policy_id').val();
    var providerId = $('#provider_id').val();
    var cowId = $('#cow_id').val();
    var claimNumber = $('#claim_number').val();
    var claimType = $('#claim_type').val();
    var incidentDate = $('#incident_date').val();
    var claimedAmount = $('#claimed_amount').val();
    var description = $('#incident_description').val();
    
    if (!policyId) errors.push('Insurance policy is required');
    if (!providerId) errors.push('Insurance provider is required');
    if (!cowId) errors.push('Cow selection is required');
    if (!claimNumber) errors.push('Claim number is required');
    if (!claimType) errors.push('Claim type is required');
    if (!incidentDate) errors.push('Incident date is required');
    if (!claimedAmount) errors.push('Claimed amount is required');
    if (!description) errors.push('Incident description is required');
    
    if (incidentDate && new Date(incidentDate) > new Date()) {
        errors.push('Incident date cannot be in the future');
    }
    
    if (errors.length > 0) {
        alert('Validation Errors:\n- ' + errors.join('\n- '));
    } else {
        alert('All claim information looks good! Ready to update claim.');
    }
}

function previewClaim() {
    var policyId = $('#policy_id option:selected').text();
    var claimNumber = $('#claim_number').val();
    var claimType = $('#claim_type option:selected').text();
    var incidentDate = $('#incident_date').val();
    var claimedAmount = $('#claimed_amount').val();
    var settlementAmount = $('#settlement_amount').val();
    var description = $('#incident_description').val();
    var status = $('#status option:selected').text();
    var notes = $('#notes').val();
    
    if (!claimNumber || !claimType) {
        alert('Please enter claim number and select claim type first.');
        return;
    }
    
    var preview = `
UPDATED INSURANCE CLAIM PREVIEW:

Policy: ${policyId || 'Not selected'}
Claim Number: ${claimNumber}
Claim Type: ${claimType || 'Not selected'}
Incident Date: ${incidentDate || 'Not specified'}
Claimed Amount: KSh ${claimedAmount ? parseFloat(claimedAmount).toLocaleString() : '0'}
Settlement Amount: KSh ${settlementAmount ? parseFloat(settlementAmount).toLocaleString() : '0'}
Status: ${status}

Description:
${description || 'No description provided'}

Additional Notes:
${notes || 'No additional notes'}

This updated claim will be saved to the database.`;
    
    alert(preview);
}

function resetForm() {
    if (confirm('Are you sure you want to reset the form to original values? All unsaved changes will be lost.')) {
        location.reload();
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Form validation
$('#claimForm').on('submit', function(e) {
    var policyId = $('#policy_id').val();
    var providerId = $('#provider_id').val();
    var cowId = $('#cow_id').val();
    var claimNumber = $('#claim_number').val();
    var claimType = $('#claim_type').val();
    var incidentDate = $('#incident_date').val();
    var claimedAmount = $('#claimed_amount').val();
    var description = $('#incident_description').val();
    
    if (!policyId || !providerId || !cowId || !claimNumber || !claimType || !incidentDate || !claimedAmount || !description) {
        e.preventDefault();
        alert('Please fill in all required fields');
        return false;
    }
    
    if (new Date(incidentDate) > new Date()) {
        e.preventDefault();
        alert('Incident date cannot be in the future');
        $('#incident_date').focus();
        return false;
    }
    
    return true;
});
</script>
@stop
