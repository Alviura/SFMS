@extends('layouts.dashboard')

@section('title', 'Edit Insurance Provider')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Insurance Provider</h1>
            <p class="text-muted mb-0">Update insurance provider information for comprehensive coverage management and policy tracking</p>
        </div>
        <div>
            <a href="{{ route('insurance-providers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Insurance Providers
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
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Provider</span>
                    <span class="info-box-number">{{ $provider->name ?? $provider->provider_name ?? 'Provider' }}</span>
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
                    <i class="fas fa-file-contract"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Policies</span>
                    <span class="info-box-number">{{ $provider->insurancePolicies ? $provider->insurancePolicies->count() : 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-arrow-up"></i> Current coverage
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $provider->status ?? 'active';
                    $statusColor = $status == 'active' ? 'success' : ($status == 'suspended' ? 'warning' : 'danger');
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
                            <i class="fas fa-info-circle"></i> Provider status
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Last Updated</span>
                    <span class="info-box-number">{{ $provider->updated_at ? $provider->updated_at->diffForHumans() : 'Never' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clock"></i> Last change
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Provider Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Provider Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('insurance-providers.update', $provider) }}" method="POST" id="providerForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Provider Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Provider Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name"><i class="fas fa-building mr-1"></i>Provider Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $provider->name ?? $provider->provider_name) }}" required placeholder="e.g., ABC Insurance Ltd">
                                            @error('name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="license_number"><i class="fas fa-certificate mr-1"></i>License Number</label>
                                            <input type="text" name="license_number" id="license_number" class="form-control @error('license_number') is-invalid @enderror" value="{{ old('license_number', $provider->license_number) }}" placeholder="Insurance license number">
                                            @error('license_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="registration_number"><i class="fas fa-hashtag mr-1"></i>Registration Number</label>
                                            <input type="text" name="registration_number" id="registration_number" class="form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $provider->registration_number) }}" placeholder="Company registration number">
                                            @error('registration_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-address-book mr-2 text-success"></i>Contact Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone"><i class="fas fa-phone mr-1"></i>Phone Number</label>
                                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $provider->phone) }}" placeholder="+254 700 000 000">
                                            @error('phone')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email"><i class="fas fa-envelope mr-1"></i>Email Address</label>
                                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $provider->email) }}" placeholder="contact@insurer.com">
                                            @error('email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="address"><i class="fas fa-map-marker-alt mr-1"></i>Address</label>
                                            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="Provider's physical address">{{ old('address', $provider->address) }}</textarea>
                                            @error('address')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Provider Details -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-cog mr-2 text-warning"></i>Provider Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="coverage_types"><i class="fas fa-list mr-1"></i>Coverage Types</label>
                                            <select name="coverage_types[]" id="coverage_types" class="form-control @error('coverage_types') is-invalid @enderror" multiple>
                                                @php
                                                    $selectedCoverageTypes = old('coverage_types', is_array($provider->coverage_types ?? null) ? $provider->coverage_types : (is_string($provider->coverage_types ?? null) ? json_decode($provider->coverage_types, true) : []));
                                                    if (!is_array($selectedCoverageTypes)) $selectedCoverageTypes = [];
                                                @endphp
                                                <option value="livestock" {{ in_array('livestock', $selectedCoverageTypes) ? 'selected' : '' }}>Livestock</option>
                                                <option value="crop" {{ in_array('crop', $selectedCoverageTypes) ? 'selected' : '' }}>Crop Insurance</option>
                                                <option value="equipment" {{ in_array('equipment', $selectedCoverageTypes) ? 'selected' : '' }}>Equipment</option>
                                                <option value="property" {{ in_array('property', $selectedCoverageTypes) ? 'selected' : '' }}>Property</option>
                                                <option value="liability" {{ in_array('liability', $selectedCoverageTypes) ? 'selected' : '' }}>Liability</option>
                                                <option value="health" {{ in_array('health', $selectedCoverageTypes) ? 'selected' : '' }}>Health</option>
                                            </select>
                                            @error('coverage_types')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Hold Ctrl to select multiple types</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="rating"><i class="fas fa-star mr-1"></i>Provider Rating</label>
                                            <select name="rating" id="rating" class="form-control @error('rating') is-invalid @enderror">
                                                <option value="">Select Rating</option>
                                                <option value="5" {{ old('rating', $provider->rating) == '5' ? 'selected' : '' }}>5 Stars - Excellent</option>
                                                <option value="4" {{ old('rating', $provider->rating) == '4' ? 'selected' : '' }}>4 Stars - Very Good</option>
                                                <option value="3" {{ old('rating', $provider->rating) == '3' ? 'selected' : '' }}>3 Stars - Good</option>
                                                <option value="2" {{ old('rating', $provider->rating) == '2' ? 'selected' : '' }}>2 Stars - Fair</option>
                                                <option value="1" {{ old('rating', $provider->rating) == '1' ? 'selected' : '' }}>1 Star - Poor</option>
                                            </select>
                                            @error('rating')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="website"><i class="fas fa-globe mr-1"></i>Website</label>
                                            <input type="url" name="website" id="website" class="form-control @error('website') is-invalid @enderror" value="{{ old('website', $provider->website) }}" placeholder="https://insurer.com">
                                            @error('website')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="is_active"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                            <select name="is_active" id="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                                @php
                                                    $currentStatus = old('is_active', $provider->is_active ?? $provider->status);
                                                    if ($currentStatus === 'active') $currentStatus = '1';
                                                    if ($currentStatus === 'inactive') $currentStatus = '0';
                                                @endphp
                                                <option value="1" {{ $currentStatus == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ $currentStatus == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('is_active')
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
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional notes about this insurance provider">{{ old('notes', $provider->notes ?? $provider->description) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Provider
                                        </button>
                                        <a href="{{ route('insurance-providers.index') }}" class="btn btn-secondary btn-lg">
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
                            <p class="text-sm mb-1">Insurance for cattle, goats, sheep</p>
                            <small class="text-muted">Covers death, theft, disease outbreaks</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-warning mr-2">CROP</span>
                                <small class="text-muted">Harvest Protection</small>
                            </div>
                            <p class="text-sm mb-1">Insurance for crop yields</p>
                            <small class="text-muted">Weather, pest, disease protection</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-info mr-2">EQUIPMENT</span>
                                <small class="text-muted">Machinery Coverage</small>
                            </div>
                            <p class="text-sm mb-1">Farm equipment and machinery</p>
                            <small class="text-muted">Tractors, milking machines, tools</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-primary mr-2">PROPERTY</span>
                                <small class="text-muted">Building Protection</small>
                            </div>
                            <p class="text-sm mb-1">Farm buildings and structures</p>
                            <small class="text-muted">Barns, storage, farmhouse</small>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-danger mr-2">LIABILITY</span>
                                <small class="text-muted">Legal Protection</small>
                            </div>
                            <p class="text-sm mb-1">Third-party liability coverage</p>
                            <small class="text-muted">Accidents, injuries, property damage</small>
                        </div>
                        
                        <div class="mb-0">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge badge-secondary mr-2">HEALTH</span>
                                <small class="text-muted">Medical Coverage</small>
                            </div>
                            <p class="text-sm mb-1">Health insurance for workers</p>
                            <small class="text-muted">Medical, dental, emergency care</small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Provider Rating Guide -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Rating Guide
                    </h3>
                </div>
                <div class="card-body">
                    <div class="rating-guide">
                        <div class="mb-3">
                            <strong class="text-success">5 Stars - Excellent</strong>
                            <br><small class="text-muted">Outstanding service, fast claims, competitive rates</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">4 Stars - Very Good</strong>
                            <br><small class="text-muted">Reliable service, reasonable processing times</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">3 Stars - Good</strong>
                            <br><small class="text-muted">Adequate service, standard rates</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">2 Stars - Fair</strong>
                            <br><small class="text-muted">Below average service, slow claims</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">1 Star - Poor</strong>
                            <br><small class="text-muted">Poor service, difficult claims process</small>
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
                    <div class="provider-actions">
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="resetToOriginal()">
                            <i class="fas fa-undo mr-2"></i>Reset to Original
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="validateProvider()">
                            <i class="fas fa-check mr-2"></i>Validate Information
                        </button>
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="previewChanges()">
                            <i class="fas fa-eye mr-2"></i>Preview Changes
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-block" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Provider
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
                    <p class="text-center">Are you sure you want to delete this insurance provider?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $provider->name ?? $provider->provider_name ?? 'Insurance Provider' }}</strong>
                    </p>
                    <p class="text-center text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('insurance-providers.destroy', $provider) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Provider</button>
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

.rating-guide {
    font-size: 0.9rem;
}

.provider-actions {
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
    name: '{{ $provider->name ?? $provider->provider_name ?? "" }}',
    license_number: '{{ $provider->license_number ?? "" }}',
    registration_number: '{{ $provider->registration_number ?? "" }}',
    phone: '{{ $provider->phone ?? "" }}',
    email: '{{ $provider->email ?? "" }}',
    address: '{{ $provider->address ?? "" }}',
    website: '{{ $provider->website ?? "" }}',
    rating: '{{ $provider->rating ?? "" }}',
    notes: '{{ $provider->notes ?? $provider->description ?? "" }}'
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
        
        // Reset coverage types
        $('#coverage_types option').prop('selected', false);
        @php
            $originalCoverageTypes = is_array($provider->coverage_types ?? null) ? $provider->coverage_types : (is_string($provider->coverage_types ?? null) ? json_decode($provider->coverage_types, true) : []);
            if (!is_array($originalCoverageTypes)) $originalCoverageTypes = [];
        @endphp
        @foreach($originalCoverageTypes as $type)
            $('#coverage_types option[value="{{ $type }}"]').prop('selected', true);
        @endforeach
        
        // Reset status
        $('#is_active').val('{{ $provider->is_active ?? ($provider->status == "active" ? "1" : "0") }}');
        
        alert('Form has been reset to original values.');
    }
}

function validateProvider() {
    var name = $('#name').val();
    var errors = [];
    
    if (!name) {
        errors.push('Provider name is required');
    }
    
    var email = $('#email').val();
    if (email && !isValidEmail(email)) {
        errors.push('Invalid email format');
    }
    
    var website = $('#website').val();
    if (website && !isValidURL(website)) {
        errors.push('Invalid website URL format');
    }
    
    if (errors.length > 0) {
        alert('Validation Errors:\n- ' + errors.join('\n- '));
    } else {
        alert('All information looks good! Ready to update provider.');
    }
}

function previewChanges() {
    var name = $('#name').val();
    var licenseNumber = $('#license_number').val();
    var registrationNumber = $('#registration_number').val();
    var phone = $('#phone').val();
    var email = $('#email').val();
    var address = $('#address').val();
    var website = $('#website').val();
    var rating = $('#rating option:selected').text();
    var status = $('#is_active option:selected').text();
    var notes = $('#notes').val();
    
    var coverageTypes = [];
    $('#coverage_types option:selected').each(function() {
        coverageTypes.push($(this).text());
    });
    
    if (!name) {
        alert('Please enter provider name first.');
        return;
    }
    
    var preview = `
INSURANCE PROVIDER UPDATE PREVIEW:

Provider: ${name}
License: ${licenseNumber || 'Not provided'}
Registration: ${registrationNumber || 'Not provided'}
Phone: ${phone || 'Not provided'}
Email: ${email || 'Not provided'}
Website: ${website || 'Not provided'}
Rating: ${rating || 'Not selected'}
Status: ${status}

Address:
${address || 'Not provided'}

Coverage Types:
${coverageTypes.length > 0 ? coverageTypes.join(', ') : 'None selected'}

Notes:
${notes || 'No additional notes'}

These changes will be saved to your insurance management system.`;
    
    alert(preview);
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

function isValidEmail(email) {
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidURL(url) {
    var urlRegex = /^https?:\/\/(www\.)?[-a-zA-Z0-9@:%._\+~#=]{1,256}\.[a-zA-Z0-9()]{1,6}\b([-a-zA-Z0-9()@:%_\+.~#?&//=]*)$/;
    return urlRegex.test(url);
}

// Form validation
$('#providerForm').on('submit', function(e) {
    var name = $('#name').val();
    
    if (!name) {
        e.preventDefault();
        alert('Please enter the provider name');
        $('#name').focus();
        return false;
    }
    
    return true;
});
</script>
@stop
