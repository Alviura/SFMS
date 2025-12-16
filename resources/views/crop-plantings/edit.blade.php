@extends('layouts.dashboard')

@section('title', 'Edit Crop Planting')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Crop Planting</h1>
            <p class="text-muted mb-0">Update planting information for systematic field management and harvest planning</p>
        </div>
        <div>
            <a href="{{ route('crop-plantings.show', $cropPlanting) }}" class="btn btn-secondary">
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

    <!-- Current Planting Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-map"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Field</span>
                    <span class="info-box-number">{{ $cropPlanting->field->field_name ?? $cropPlanting->field->name ?? 'Field' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-map-marker-alt"></i> Current assignment
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-leaf"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Crop</span>
                    <span class="info-box-number">{{ $cropPlanting->crop->name ?? 'Crop' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-seedling"></i> Currently assigned
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $cropPlanting->status == 'active' ? 'warning' : ($cropPlanting->status == 'harvested' ? 'info' : 'secondary') }} elevation-1">
                    <i class="fas fa-flag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Status</span>
                    <span class="info-box-number">{{ ucfirst($cropPlanting->status ?? 'Planned') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $cropPlanting->status == 'active' ? 'warning' : ($cropPlanting->status == 'harvested' ? 'info' : 'secondary') }}" style="width: {{ $cropPlanting->status == 'harvested' ? 100 : ($cropPlanting->status == 'active' ? 75 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current stage
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Since Planted</span>
                    <span class="info-box-number">{{ $cropPlanting->planting_date ? $cropPlanting->planting_date->diffInDays(now()) : 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> Days growing
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <form action="{{ route('crop-plantings.update', $cropPlanting) }}" method="POST" id="plantingForm">
        @csrf
        @method('PUT')
    <div class="row">
        <!-- Main Planting Details -->
        <div class="col-lg-8">
            <!-- Basic Planting Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-2"></i>
                        Planting Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field_id">Field <span class="text-danger">*</span></label>
                                <select name="field_id" id="field_id" class="form-control @error('field_id') is-invalid @enderror" required>
                                    <option value="">Select Field</option>
                                    @if(isset($fields))
                                        @foreach($fields as $field)
                                            <option value="{{ $field->id }}" {{ old('field_id', $cropPlanting->field_id) == $field->id ? 'selected' : '' }}>
                                                {{ $field->field_name }}
                                                @if($field->area_hectares) ({{ $field->area_hectares }} ha) @endif
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a field.</div>
                                @error('field_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="crop_id">Crop <span class="text-danger">*</span></label>
                                <select name="crop_id" id="crop_id" class="form-control @error('crop_id') is-invalid @enderror" required>
                                    <option value="">Select Crop</option>
                                    @if(isset($crops))
                                        @foreach($crops as $crop)
                                            <option value="{{ $crop->id }}" {{ old('crop_id', $cropPlanting->crop_id) == $crop->id ? 'selected' : '' }}>
                                                {{ $crop->crop_name }}
                                                @if($crop->variety) - {{ $crop->variety }} @endif
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback">Please select a crop.</div>
                                @error('crop_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="planting_date">Planting Date <span class="text-danger">*</span></label>
                                <input type="date" name="planting_date" id="planting_date" class="form-control @error('planting_date') is-invalid @enderror" 
                                       value="{{ old('planting_date', $cropPlanting->planting_date ? $cropPlanting->planting_date->format('Y-m-d') : '') }}" required>
                                <div class="invalid-feedback">Please select planting date.</div>
                                @error('planting_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expected_harvest_date">Expected Harvest Date</label>
                                <input type="date" name="expected_harvest_date" id="expected_harvest_date" class="form-control @error('expected_harvest_date') is-invalid @enderror" 
                                       value="{{ old('expected_harvest_date', $cropPlanting->expected_harvest_date ? $cropPlanting->expected_harvest_date->format('Y-m-d') : '') }}">
                                @error('expected_harvest_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="area_planted">Area Planted (Hectares) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="area_planted" id="area_planted" class="form-control @error('area_planted') is-invalid @enderror" 
                                       value="{{ old('area_planted', $cropPlanting->area_planted) }}" required
                                       placeholder="e.g., 2.5">
                                <div class="invalid-feedback">Please enter area planted.</div>
                                @error('area_planted')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="planted" {{ old('status', $cropPlanting->status) == 'planted' ? 'selected' : '' }}>Planted</option>
                                    <option value="growing" {{ old('status', $cropPlanting->status) == 'growing' ? 'selected' : '' }}>Growing</option>
                                    <option value="ready" {{ old('status', $cropPlanting->status) == 'ready' ? 'selected' : '' }}>Ready for Harvest</option>
                                    <option value="harvested" {{ old('status', $cropPlanting->status) == 'harvested' ? 'selected' : '' }}>Harvested</option>
                                    <option value="failed" {{ old('status', $cropPlanting->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                                <div class="invalid-feedback">Please select status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Planting Details -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-leaf mr-2"></i>
                        Planting Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="seed_quantity">Seed Quantity</label>
                                <input type="text" name="seed_quantity" id="seed_quantity" class="form-control @error('seed_quantity') is-invalid @enderror" 
                                       value="{{ old('seed_quantity', $cropPlanting->seed_quantity) }}"
                                       placeholder="e.g., 50 kg, 100 bags">
                                @error('seed_quantity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="seed_source">Seed Source</label>
                                <input type="text" name="seed_source" id="seed_source" class="form-control @error('seed_source') is-invalid @enderror" 
                                       value="{{ old('seed_source', $cropPlanting->seed_source) }}"
                                       placeholder="Supplier or source name">
                                @error('seed_source')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="planting_method">Planting Method</label>
                                <select name="planting_method" id="planting_method" class="form-control @error('planting_method') is-invalid @enderror">
                                    <option value="">Select Method</option>
                                    <option value="direct_seeding" {{ old('planting_method', $cropPlanting->planting_method) == 'direct_seeding' ? 'selected' : '' }}>Direct Seeding</option>
                                    <option value="transplanting" {{ old('planting_method', $cropPlanting->planting_method) == 'transplanting' ? 'selected' : '' }}>Transplanting</option>
                                    <option value="broadcasting" {{ old('planting_method', $cropPlanting->planting_method) == 'broadcasting' ? 'selected' : '' }}>Broadcasting</option>
                                    <option value="drilling" {{ old('planting_method', $cropPlanting->planting_method) == 'drilling' ? 'selected' : '' }}>Drilling</option>
                                    <option value="dibbling" {{ old('planting_method', $cropPlanting->planting_method) == 'dibbling' ? 'selected' : '' }}>Dibbling</option>
                                </select>
                                @error('planting_method')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="growth_progress">Growth Progress (%)</label>
                                <input type="number" min="0" max="100" name="growth_progress" id="growth_progress" class="form-control @error('growth_progress') is-invalid @enderror" 
                                       value="{{ old('growth_progress', $cropPlanting->growth_progress) }}"
                                       placeholder="0-100">
                                @error('growth_progress')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="row_spacing">Row Spacing (cm)</label>
                                <input type="number" min="0" name="row_spacing" id="row_spacing" class="form-control @error('row_spacing') is-invalid @enderror" 
                                       value="{{ old('row_spacing', $cropPlanting->row_spacing) }}"
                                       placeholder="e.g., 30">
                                @error('row_spacing')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="plant_spacing">Plant Spacing (cm)</label>
                                <input type="number" min="0" name="plant_spacing" id="plant_spacing" class="form-control @error('plant_spacing') is-invalid @enderror" 
                                       value="{{ old('plant_spacing', $cropPlanting->plant_spacing) }}"
                                       placeholder="e.g., 20">
                                @error('plant_spacing')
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
                        <label for="notes">Planting Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4"
                                  placeholder="Enter planting notes, weather conditions, soil preparation details, fertilizer application, or any other relevant information...">{{ old('notes', $cropPlanting->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Planting Summary -->
        <div class="col-lg-4">
            <!-- Current Planting Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Planting</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Field:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->field->field_name ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Crop:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->crop->crop_name ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $cropPlanting->status == 'harvested' ? 'success' : ($cropPlanting->status == 'ready' ? 'primary' : ($cropPlanting->status == 'failed' ? 'danger' : 'info')) }}">
                                {{ ucfirst($cropPlanting->status ?? 'N/A') }}
                            </span>
                        </div>
                        @if($cropPlanting->area_planted)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Area:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->area_planted }} ha</span>
                        </div>
                        @endif
                        @if($cropPlanting->planting_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Planted:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->planting_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($cropPlanting->expected_harvest_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Expected Harvest:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->expected_harvest_date->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($cropPlanting->growth_progress)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->growth_progress }}%</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Planting Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Planting Statistics</h3>
                </div>
                <div class="card-body">
                    <div class="statistics-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->created_at ? $cropPlanting->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Updated:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->updated_at ? $cropPlanting->updated_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        @if($cropPlanting->creator)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created By:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->creator->name ?? 'N/A' }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days Since Planting:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->planting_date ? $cropPlanting->planting_date->diffInDays(now()) : 0 }} days</span>
                        </div>
                        @if($cropPlanting->expected_harvest_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days to Harvest:</span>
                            <span class="font-weight-bold">{{ $cropPlanting->expected_harvest_date->isPast() ? 'Overdue' : $cropPlanting->expected_harvest_date->diffInDays(now()) . ' days' }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Farming Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Farming Tips</h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-lightbulb mr-2"></i>Status Management</h6>
                            <small>
                                <strong>Planted:</strong> Just planted, monitoring germination<br>
                                <strong>Growing:</strong> Active growth phase<br>
                                <strong>Ready:</strong> Crop matured, ready for harvest<br>
                                <strong>Harvested:</strong> Harvest completed
                            </small>
                        </div>
                        
                        <div class="alert alert-success mb-3">
                            <h6><i class="fas fa-calendar mr-2"></i>Timing</h6>
                            <small>Track planting and harvest dates carefully for better planning of next season</small>
                        </div>
                        
                        <div class="alert alert-warning mb-0">
                            <h6><i class="fas fa-ruler mr-2"></i>Spacing</h6>
                            <small>Proper row and plant spacing ensures optimal growth and yield</small>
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
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="setGrowing()">
                            <i class="fas fa-leaf mr-2"></i>Set Growing
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setReady()">
                            <i class="fas fa-check mr-2"></i>Mark Ready
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setHarvested()">
                            <i class="fas fa-cut mr-2"></i>Mark Harvested
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="calculateHarvestDate()">
                            <i class="fas fa-calculator mr-2"></i>Auto Harvest Date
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
                            <i class="fas fa-trash mr-2"></i>Delete Planting
                        </button>
                        <div>
                            <a href="{{ route('crop-plantings.show', $cropPlanting) }}" class="btn btn-default mr-2">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Planting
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
                <p class="text-center">Are you sure you want to delete this crop planting?</p>
                <p class="text-center text-muted">
                    <strong>{{ $cropPlanting->crop->crop_name ?? 'Crop' }}</strong> in 
                    <strong>{{ $cropPlanting->field->field_name ?? 'Field' }}</strong>
                </p>
                <p class="text-center text-muted">This action cannot be undone and may affect harvest records.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('crop-plantings.destroy', $cropPlanting) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Planting</button>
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
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Auto-calculate harvest date based on crop growing period
$('#crop_id').on('change', function() {
    const plantingDate = $('#planting_date').val();
    if (plantingDate && $(this).val()) {
        calculateHarvestDate();
    }
});

$('#planting_date').on('change', function() {
    const cropId = $('#crop_id').val();
    if (cropId && $(this).val()) {
        calculateHarvestDate();
    }
});

// Quick actions
function setGrowing() {
    $('#status').val('growing');
    updateProgress(25);
}

function setReady() {
    $('#status').val('ready');
    updateProgress(100);
}

function setHarvested() {
    $('#status').val('harvested');
    updateProgress(100);
}

function updateProgress(progress) {
    $('#growth_progress').val(progress);
}

function calculateHarvestDate() {
    const plantingDate = $('#planting_date').val();
    const cropSelect = $('#crop_id option:selected');
    
    if (plantingDate) {
        // For demonstration, assume 90 days growing period
        // In real application, get this from crop data
        const growingPeriod = 90; // Default growing period in days
        
        const planting = new Date(plantingDate);
        const harvest = new Date(planting);
        harvest.setDate(planting.getDate() + growingPeriod);
        
        $('#expected_harvest_date').val(harvest.toISOString().substr(0, 10));
        toastr.info('Harvest date calculated based on ' + growingPeriod + ' days growing period');
    } else {
        toastr.warning('Please select planting date first');
    }
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}
</script>
@stop
