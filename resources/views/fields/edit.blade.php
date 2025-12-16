@extends('layouts.dashboard')

@section('title', 'Edit Field')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Field</h1>
            <p class="text-muted mb-0">Update field information for {{ $field->field_name ?? 'Field' }}</p>
        </div>
        <div>
            <a href="{{ route('fields.show', $field) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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

<form action="{{ url('farming/fields/' . $field->id) }}" method="POST" class="needs-validation" novalidate id="fieldUpdateForm">
    @csrf
    @method('PUT')
    <!-- Debug: Print actual form action for troubleshooting -->
    <input type="hidden" name="debug_info" value="Field ID: {{ $field->id }}, Action URL: {{ url('farming/fields/' . $field->id) }}">
    <div class="alert alert-warning">
        <strong>DEBUG INFO:</strong><br>
        Field ID: {{ $field->id }}<br>
        Form Action URL: {{ url('farming/fields/' . $field->id) }}<br>
        Expected: /farming/fields/{{ $field->id }}
    </div>
    <div class="row">
        <!-- Main Field Details -->
        <div class="col-lg-8">
            <!-- Basic Field Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map mr-2"></i>
                        Field Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field_name">Field Name <span class="text-danger">*</span></label>
                                <input type="text" name="field_name" id="field_name" class="form-control @error('field_name') is-invalid @enderror" 
                                       value="{{ old('field_name', $field->field_name) }}" required
                                       placeholder="Enter field name">
                                <div class="invalid-feedback">Please enter field name.</div>
                                @error('field_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field_code">Field Code</label>
                                <input type="text" name="field_code" id="field_code" class="form-control @error('field_code') is-invalid @enderror" 
                                       value="{{ old('field_code', $field->field_code) }}"
                                       placeholder="e.g., F001, NORTH-1">
                                @error('field_code')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="area_hectares">Area (Hectares)</label>
                                <input type="number" step="0.01" min="0" name="area_hectares" id="area_hectares" class="form-control @error('area_hectares') is-invalid @enderror" 
                                       value="{{ old('area_hectares', $field->area_hectares) }}"
                                       placeholder="e.g., 2.5">
                                @error('area_hectares')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Field Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="active" {{ old('status', $field->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="fallow" {{ old('status', $field->status) == 'fallow' ? 'selected' : '' }}>Fallow</option>
                                    <option value="inactive" {{ old('status', $field->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="under_preparation" {{ old('status', $field->status) == 'under_preparation' ? 'selected' : '' }}>Under Preparation</option>
                                </select>
                                <div class="invalid-feedback">Please select field status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Field Characteristics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-2"></i>
                        Field Characteristics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="soil_type">Soil Type</label>
                                <select name="soil_type" id="soil_type" class="form-control @error('soil_type') is-invalid @enderror">
                                    <option value="">Select Soil Type</option>
                                    <option value="clay" {{ old('soil_type', $field->soil_type) == 'clay' ? 'selected' : '' }}>Clay</option>
                                    <option value="loam" {{ old('soil_type', $field->soil_type) == 'loam' ? 'selected' : '' }}>Loam</option>
                                    <option value="sandy" {{ old('soil_type', $field->soil_type) == 'sandy' ? 'selected' : '' }}>Sandy</option>
                                    <option value="sandy_loam" {{ old('soil_type', $field->soil_type) == 'sandy_loam' ? 'selected' : '' }}>Sandy Loam</option>
                                    <option value="clay_loam" {{ old('soil_type', $field->soil_type) == 'clay_loam' ? 'selected' : '' }}>Clay Loam</option>
                                    <option value="silt" {{ old('soil_type', $field->soil_type) == 'silt' ? 'selected' : '' }}>Silt</option>
                                </select>
                                @error('soil_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="water_source">Water Source</label>
                                <select name="water_source" id="water_source" class="form-control @error('water_source') is-invalid @enderror">
                                    <option value="">Select Water Source</option>
                                    <option value="rain_fed" {{ old('water_source', $field->water_source) == 'rain_fed' ? 'selected' : '' }}>Rain Fed</option>
                                    <option value="irrigation" {{ old('water_source', $field->water_source) == 'irrigation' ? 'selected' : '' }}>Irrigation</option>
                                    <option value="borehole" {{ old('water_source', $field->water_source) == 'borehole' ? 'selected' : '' }}>Borehole</option>
                                    <option value="river_stream" {{ old('water_source', $field->water_source) == 'river_stream' ? 'selected' : '' }}>River/Stream</option>
                                    <option value="dam_pond" {{ old('water_source', $field->water_source) == 'dam_pond' ? 'selected' : '' }}>Dam/Pond</option>
                                </select>
                                @error('water_source')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="gps_coordinates">GPS Coordinates</label>
                                <input type="text" name="gps_coordinates" id="gps_coordinates" class="form-control @error('gps_coordinates') is-invalid @enderror" 
                                       value="{{ old('gps_coordinates', $field->gps_coordinates) }}"
                                       placeholder="e.g., -1.2345, 36.7890">
                                <small class="form-text text-muted">Format: latitude, longitude</small>
                                @error('gps_coordinates')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-sticky-note mr-2"></i>
                        Additional Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="notes">Field Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4"
                                  placeholder="Enter field characteristics, special conditions, history, drainage information, or any other relevant details...">{{ old('notes', $field->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Field Summary -->
        <div class="col-lg-4">
            <!-- Current Field Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Field</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Field Name:</span>
                            <span class="font-weight-bold">{{ $field->field_name ?? 'N/A' }}</span>
                        </div>
                        @if($field->field_code)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Code:</span>
                            <span class="font-weight-bold">{{ $field->field_code }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $field->status == 'active' ? 'success' : ($field->status == 'fallow' ? 'warning' : ($field->status == 'under_preparation' ? 'info' : 'secondary')) }}">
                                {{ ucfirst(str_replace('_', ' ', $field->status ?? 'N/A')) }}
                            </span>
                        </div>
                        @if($field->area_hectares)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Area:</span>
                            <span class="font-weight-bold">{{ $field->area_hectares }} ha</span>
                        </div>
                        @endif
                        @if($field->soil_type)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Soil Type:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $field->soil_type)) }}</span>
                        </div>
                        @endif
                        @if($field->water_source)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Water Source:</span>
                            <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $field->water_source)) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Field Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Field Statistics</h3>
                </div>
                <div class="card-body">
                    <div class="statistics-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <span class="font-weight-bold">{{ $field->created_at ? $field->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Updated:</span>
                            <span class="font-weight-bold">{{ $field->updated_at ? $field->updated_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        @if($field->creator)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created By:</span>
                            <span class="font-weight-bold">{{ $field->creator->name ?? 'N/A' }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Active Crops:</span>
                            <span class="font-weight-bold">{{ $field->cropPlantings ? $field->cropPlantings->count() : 0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Activities:</span>
                            <span class="font-weight-bold">{{ $field->fieldActivities ? $field->fieldActivities->count() : 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Field Management Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Management Tips</h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Status Guide</h6>
                            <small>
                                <strong>Active:</strong> Field is currently planted or in use<br>
                                <strong>Fallow:</strong> Field is resting to restore fertility<br>
                                <strong>Under Preparation:</strong> Field is being prepared for planting
                            </small>
                        </div>
                        
                        <div class="alert alert-success mb-3">
                            <h6><i class="fas fa-map-marker-alt mr-2"></i>GPS Coordinates</h6>
                            <small>Essential for precision agriculture, mapping, and field equipment navigation. Format: latitude, longitude</small>
                        </div>
                        
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-tint mr-2"></i>Water Management</h6>
                            <small>Select appropriate water source to help plan irrigation schedules and crop selection</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setActive()">
                            <i class="fas fa-check mr-2"></i>Set Active
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="setFallow()">
                            <i class="fas fa-pause mr-2"></i>Set Fallow
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="setPreparation()">
                            <i class="fas fa-tools mr-2"></i>Under Preparation
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Field
                        </button>
                        <div>
                            <a href="{{ route('fields.show', $field) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="updateBtn">
                                <i class="fas fa-save mr-2"></i>Update Field
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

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
                <p class="text-center">Are you sure you want to delete this field?</p>
                <p class="text-center text-muted">
                    <strong>{{ $field->field_name ?? 'Field' }}</strong><br>
                    @if($field->area_hectares) {{ $field->area_hectares }} hectares @endif
                </p>
                <p class="text-center text-muted">This action cannot be undone and may affect existing crop records and field activities.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('fields.destroy', $field) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Field</button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.info-summary, .statistics-info, .tips-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.gap-2 .btn + .btn {
    margin-top: 0.5rem;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    console.log('Page loaded, initializing field edit functionality...');
    
    // Show session messages as toastr notifications
    @if (session('success'))
        toastr.success('{{ addslashes(session('success')) }}');
    @endif
    
    @if (session('error'))
        toastr.error('{{ addslashes(session('error')) }}');
    @endif
    
    // Show validation errors
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error('{{ addslashes($error) }}');
        @endforeach
    @endif
    
    // TEMPORARILY DISABLE AJAX FOR DEBUGGING - Let form submit normally
    $('#fieldUpdateForm').on('submit', function(e) {
        // e.preventDefault(); // COMMENTED OUT TO ALLOW NORMAL FORM SUBMISSION
        console.log('Form submission - ALLOWING NORMAL SUBMIT FOR DEBUGGING');
        
        const form = this;
        const formData = new FormData(form);
        const submitBtn = $('#updateBtn');
        
        // Debug: Log the exact form action URL
        console.log('Form action URL:', form.action);
        console.log('Form method:', form.method);
        console.log('Expected URL should be: /farming/fields/{{ $field->id }}');
        
        // Disable submit button and show loading
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Updating...');
        
        // Clear previous validation errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();
        
        // Log form data for debugging
        console.log('Form data:');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        $.ajax({
            url: form.action,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                console.log('Success response:', response);
                toastr.success('Field updated successfully!');
                
                // Redirect to field show page after a short delay
                setTimeout(function() {
                    if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                    } else {
                        window.location.href = '{{ route("fields.show", $field) }}';
                    }
                }, 1500);
            },
            error: function(xhr, status, error) {
                console.log('Error response:', xhr);
                console.log('Status:', status);
                console.log('Error:', error);
                console.log('Response JSON:', xhr.responseJSON);
                
                if (xhr.status === 422) {
                    // Validation errors
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        for (const field in errors) {
                            const fieldErrors = errors[field];
                            fieldErrors.forEach(function(err) {
                                toastr.error(err);
                            });
                            
                            // Mark field as invalid
                            $('[name="' + field + '"]').addClass('is-invalid');
                        }
                    } else {
                        toastr.error('Validation failed. Please check your input.');
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message);
                } else {
                    toastr.error('An error occurred while updating the field. Status: ' + xhr.status);
                }
            },
            complete: function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i>Update Field');
            }
        });
    });
});

// GPS coordinates validation
$('#gps_coordinates').on('blur', function() {
    const value = $(this).val().trim();
    if (value && !isValidGPSCoordinates(value)) {
        $(this).addClass('is-invalid');
        toastr.warning('GPS coordinates should be in format: latitude, longitude (e.g., -1.2345, 36.7890)');
    } else {
        $(this).removeClass('is-invalid');
    }
});

function isValidGPSCoordinates(coords) {
    const pattern = /^-?\d+\.?\d*,\s*-?\d+\.?\d*$/;
    return pattern.test(coords);
}

// Quick actions
function setActive() {
    $('#status').val('active');
    toastr.info('Status set to Active');
}

function setFallow() {
    $('#status').val('fallow');
    toastr.info('Status set to Fallow');
}

function setPreparation() {
    $('#status').val('under_preparation');
    toastr.info('Status set to Under Preparation');
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}
</script>
@stop
