@extends('layouts.dashboard')

@section('title', 'File New Insurance Claim')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-medical mr-2"></i>File New Insurance Claim</h1>
            <p class="text-muted mb-0">Submit new insurance claim entries for comprehensive claim processing and settlement tracking</p>
        </div>
        <div>
            <a href="{{ route('insurance-claims.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Insurance Claims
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
                    <span class="info-box-text">Total Claims</span>
                    <span class="info-box-number">{{ $totalClaims ?? 47 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All submissions
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Approved</span>
                    <span class="info-box-number">{{ $approvedClaims ?? 32 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 68%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Successful claims
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-hourglass-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending</span>
                    <span class="info-box-number">{{ $pendingClaims ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 26%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> Under review
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KSh {{ number_format($totalClaimValue ?? 1800000, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Claimed amount
                        </span>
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
                        <i class="fas fa-file-medical mr-1"></i>
                        Claim Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('insurance-claims.store') }}" method="POST" enctype="multipart/form-data" id="claimForm">
                        @csrf
                        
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
                                                        <option value="{{ $policy->id }}" {{ old('policy_id') == $policy->id ? 'selected' : '' }}>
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
                                                        <option value="{{ $provider->id }}" {{ old('provider_id') == $provider->id ? 'selected' : '' }}>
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
                                                        <option value="{{ $cow->id }}" {{ old('cow_id') == $cow->id ? 'selected' : '' }}>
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
                                            <input type="text" name="claim_number" id="claim_number" class="form-control @error('claim_number') is-invalid @enderror" value="{{ old('claim_number', 'CLM-' . date('Y') . '-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT)) }}" required placeholder="e.g., CLM-2023-001">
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
                                                <option value="death" {{ old('claim_type') == 'death' ? 'selected' : '' }}>Death</option>
                                                <option value="theft" {{ old('claim_type') == 'theft' ? 'selected' : '' }}>Theft</option>
                                                <option value="disease" {{ old('claim_type') == 'disease' ? 'selected' : '' }}>Disease</option>
                                                <option value="calving" {{ old('claim_type') == 'calving' ? 'selected' : '' }}>Calving</option>
                                                <option value="other" {{ old('claim_type') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('claim_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="incident_date"><i class="fas fa-calendar mr-1"></i>Incident Date <span class="text-danger">*</span></label>
                                            <input type="date" name="incident_date" id="incident_date" class="form-control @error('incident_date') is-invalid @enderror" value="{{ old('incident_date') }}" required max="{{ date('Y-m-d') }}">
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
                                                <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="filed" {{ old('status') == 'filed' ? 'selected' : '' }}>Filed</option>
                                                <option value="under_review" {{ old('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                <option value="settled" {{ old('status') == 'settled' ? 'selected' : '' }}>Settled</option>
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
                                            <label for="incident_location"><i class="fas fa-map-marker-alt mr-1"></i>Incident Location <span class="text-danger">*</span></label>
                                            <input type="text" name="incident_location" id="incident_location" class="form-control @error('incident_location') is-invalid @enderror" value="{{ old('incident_location') }}" required placeholder="Location where incident occurred">
                                            @error('incident_location')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="claimed_amount"><i class="fas fa-money-bill-wave mr-1"></i>Claimed Amount (KSh) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="claimed_amount" id="claimed_amount" class="form-control @error('claimed_amount') is-invalid @enderror" value="{{ old('claimed_amount') }}" required min="1" placeholder="0.00">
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
                                            <textarea name="incident_description" id="incident_description" class="form-control @error('incident_description') is-invalid @enderror" rows="4" required placeholder="Provide detailed description of the incident">{{ old('incident_description') }}</textarea>
                                            @error('incident_description')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documentation -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-paperclip mr-2 text-warning"></i>Supporting Documentation
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="police_report_number"><i class="fas fa-shield-alt mr-1"></i>Police Report Number</label>
                                            <input type="text" name="police_report_number" id="police_report_number" class="form-control @error('police_report_number') is-invalid @enderror" value="{{ old('police_report_number') }}" placeholder="If applicable">
                                            @error('police_report_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="witness_info"><i class="fas fa-users mr-1"></i>Witness Information</label>
                                            <input type="text" name="witness_info" id="witness_info" class="form-control @error('witness_info') is-invalid @enderror" value="{{ old('witness_info') }}" placeholder="Names and contact details">
                                            @error('witness_info')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="estimated_cost"><i class="fas fa-calculator mr-1"></i>Estimated Repair/Replacement Cost (KSh)</label>
                                            <input type="number" step="0.01" name="estimated_cost" id="estimated_cost" class="form-control @error('estimated_cost') is-invalid @enderror" value="{{ old('estimated_cost') }}" min="0" placeholder="0.00">
                                            @error('estimated_cost')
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
                                    <label for="additional_notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="additional_notes" id="additional_notes" class="form-control @error('additional_notes') is-invalid @enderror" rows="4" placeholder="Any additional information that might be relevant to this claim">{{ old('additional_notes') }}</textarea>
                                    @error('additional_notes')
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
                                            <i class="fas fa-paper-plane mr-2"></i>Submit Claim
                                        </button>
                                        <a href="{{ route('insurance-claims.index') }}" class="btn btn-secondary btn-lg">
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
                                <span class="badge badge-success mr-2">LIVESTOCK</span>
                                <small class="text-muted">Animal Loss</small>
                            </div>
                            <p class="text-sm mb-1">Death, injury, or theft of livestock</p>
                            <small class="text-muted">Cattle, goats, sheep, pigs, poultry</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning mr-2">CROP DAMAGE</span>
                                <small class="text-muted">Harvest Loss</small>
                            </div>
                            <p class="text-sm mb-1">Weather, pest, or disease damage</p>
                            <small class="text-muted">Drought, flood, hail, pests</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info mr-2">EQUIPMENT</span>
                                <small class="text-muted">Machinery Damage</small>
                            </div>
                            <p class="text-sm mb-1">Damage or theft of farm equipment</p>
                            <small class="text-muted">Tractors, tools, machinery</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary mr-2">PROPERTY</span>
                                <small class="text-muted">Structure Damage</small>
                            </div>
                            <p class="text-sm mb-1">Damage to buildings or structures</p>
                            <small class="text-muted">Barns, storage, fencing</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-danger mr-2">FIRE</span>
                                <small class="text-muted">Fire Damage</small>
                            </div>
                            <p class="text-sm mb-1">Fire damage to property or crops</p>
                            <small class="text-muted">Structural fires, crop fires</small>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-secondary mr-2">OTHER</span>
                                <small class="text-muted">Miscellaneous</small>
                            </div>
                            <p class="text-sm mb-1">Other types of covered incidents</p>
                            <small class="text-muted">Natural disasters, vandalism</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Claim Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Claim Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="guidelines-list">
                        <div class="mb-3">
                            <strong class="text-success">Report Quickly</strong>
                            <br><small class="text-muted">Submit claims within 48 hours of incident</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Provide Details</strong>
                            <br><small class="text-muted">Include accurate and complete information</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Document Everything</strong>
                            <br><small class="text-muted">Upload clear photos and relevant documents</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Keep Records</strong>
                            <br><small class="text-muted">Maintain all receipts and documentation</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">Follow Up</strong>
                            <br><small class="text-muted">Monitor claim status and respond promptly</small>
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
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="calculateDamage()">
                            <i class="fas fa-calculator mr-2"></i>Estimate Damage
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="validateClaim()">
                            <i class="fas fa-check mr-2"></i>Validate Claim
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="previewClaim()">
                            <i class="fas fa-eye mr-2"></i>Preview Claim
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-block" onclick="clearForm()">
                            <i class="fas fa-eraser mr-2"></i>Clear Form
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.claim-types-guide {
    font-size: 0.9rem;
}

.guidelines-list {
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
    
    // Auto-generate claim number if empty
    if (!$('#claim_number').val()) {
        var date = new Date();
        var year = date.getFullYear();
        var randomNum = Math.floor(Math.random() * 999) + 1;
        var claimNumber = 'CLM-' + year + '-' + randomNum.toString().padStart(3, '0');
        $('#claim_number').val(claimNumber);
    }
});

function calculateDamage() {
    var claimType = $('#claim_type').val();
    var description = $('#description').val();
    
    if (!claimType) {
        alert('Please select a claim type first.');
        return;
    }
    
    // Simplified damage estimation based on claim type
    var estimatedRanges = {
        'livestock_mortality': { min: 5000, max: 50000 },
        'crop_damage': { min: 2000, max: 30000 },
        'equipment_damage': { min: 3000, max: 100000 },
        'property_damage': { min: 10000, max: 200000 },
        'theft': { min: 1000, max: 50000 },
        'fire': { min: 20000, max: 500000 },
        'natural_disaster': { min: 15000, max: 300000 },
        'other': { min: 1000, max: 100000 }
    };
    
    var range = estimatedRanges[claimType];
    var estimatedAmount = Math.floor(Math.random() * (range.max - range.min + 1)) + range.min;
    
    $('#claim_amount').val(estimatedAmount);
    $('#estimated_cost').val(estimatedAmount);
    
    alert(`Estimated damage for ${claimType.replace('_', ' ')} claim:\nKSh ${estimatedAmount.toLocaleString()}\n\nThis is an estimate. Please adjust based on actual damage assessment.`);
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
        alert('All claim information looks good! Ready to submit claim.');
    }
}

function previewClaim() {
    var policyId = $('#policy_id option:selected').text();
    var claimNumber = $('#claim_number').val();
    var claimType = $('#claim_type option:selected').text();
    var incidentDate = $('#incident_date').val();
    var claimedAmount = $('#claimed_amount').val();
    var description = $('#incident_description').val();
    var status = $('#status option:selected').text();
    var notes = $('#additional_notes').val();
    
    if (!claimNumber || !claimType) {
        alert('Please enter claim number and select claim type first.');
        return;
    }
    
    var preview = `
INSURANCE CLAIM PREVIEW:

Policy: ${policyId || 'Not selected'}
Claim Number: ${claimNumber}
Claim Type: ${claimType || 'Not selected'}
Incident Date: ${incidentDate || 'Not specified'}
Claimed Amount: KSh ${claimedAmount ? parseFloat(claimedAmount).toLocaleString() : '0'}
Status: ${status}

Description:
${description || 'No description provided'}

Additional Notes:
${notes || 'No additional notes'}

This claim will be submitted to your insurance provider for processing.`;
    
    alert(preview);
}

function clearForm() {
    if (confirm('Are you sure you want to clear all form data?')) {
        $('#claimForm')[0].reset();
        // Regenerate claim number
        var date = new Date();
        var year = date.getFullYear();
        var randomNum = Math.floor(Math.random() * 999) + 1;
        var claimNumber = 'CLM-' + year + '-' + randomNum.toString().padStart(3, '0');
        $('#claim_number').val(claimNumber);
    }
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
