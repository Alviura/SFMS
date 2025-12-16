@extends('layouts.dashboard')

@section('title', 'Create Crop Planting')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Create Crop Planting</h1>
            <p class="text-muted mb-0">Record a new crop planting activity for systematic field management and harvest planning</p>
        </div>
        <div>
            <a href="{{ route('crop-plantings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Plantings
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
                    <i class="fas fa-map"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Fields</span>
                    <span class="info-box-number">{{ $totalFields ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-seedling"></i> Available for planting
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
                    <span class="info-box-text">Crop Varieties</span>
                    <span class="info-box-number">{{ $totalCrops ?? 15 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-dna"></i> Ready for planting
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Planting Season</span>
                    <span class="info-box-number">{{ $currentSeason ?? 'Long Rain' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-cloud-rain"></i> Current season
                        </span>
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
                    <span class="info-box-text">Planting Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Planting Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Planting Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('crop-plantings.store') }}" method="POST" id="plantingForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_id"><i class="fas fa-map mr-1"></i>Field <span class="text-danger">*</span></label>
                                    <select name="field_id" id="field_id" class="form-control @error('field_id') is-invalid @enderror" required onchange="updateFieldInfo()">
                                        <option value="">Select Field</option>
                                        @foreach($fields ?? [] as $field)
                                            <option value="{{ $field->id }}" {{ old('field_id') == $field->id ? 'selected' : '' }}>
                                                {{ $field->field_name ?? $field->name }} - {{ $field->location ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('field_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="crop_id"><i class="fas fa-leaf mr-1"></i>Crop <span class="text-danger">*</span></label>
                                    <select name="crop_id" id="crop_id" class="form-control @error('crop_id') is-invalid @enderror" required onchange="updateCropInfo()">
                                        <option value="">Select Crop</option>
                                        @foreach($crops ?? [] as $crop)
                                            <option value="{{ $crop->id }}" data-days="{{ $crop->growing_period_days ?? 90 }}" {{ old('crop_id') == $crop->id ? 'selected' : '' }}>
                                                {{ $crop->crop_name ?? $crop->name }} - {{ $crop->variety ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('crop_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="planting_date"><i class="fas fa-calendar mr-1"></i>Planting Date <span class="text-danger">*</span></label>
                                    <input type="date" name="planting_date" id="planting_date" class="form-control @error('planting_date') is-invalid @enderror" value="{{ old('planting_date', date('Y-m-d')) }}" required onchange="calculateHarvestDate()">
                                    @error('planting_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_harvest_date"><i class="fas fa-calendar-check mr-1"></i>Expected Harvest Date</label>
                                    <input type="date" name="expected_harvest_date" id="expected_harvest_date" class="form-control @error('expected_harvest_date') is-invalid @enderror" value="{{ old('expected_harvest_date') }}">
                                    @error('expected_harvest_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="area_planted"><i class="fas fa-expand-arrows-alt mr-1"></i>Area Planted (Acres) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="area_planted" id="area_planted" class="form-control @error('area_planted') is-invalid @enderror" value="{{ old('area_planted') }}" placeholder="5.5" required onchange="validateArea()">
                                    @error('area_planted')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="seed_quantity"><i class="fas fa-weight mr-1"></i>Seed Quantity</label>
                                    <input type="number" step="0.01" min="0" name="seed_quantity" id="seed_quantity" class="form-control @error('seed_quantity') is-invalid @enderror" value="{{ old('seed_quantity') }}" placeholder="25">
                                    @error('seed_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="seed_unit"><i class="fas fa-balance-scale mr-1"></i>Unit</label>
                                    <select name="seed_unit" id="seed_unit" class="form-control @error('seed_unit') is-invalid @enderror">
                                        <option value="">Select Unit</option>
                                        <option value="kg" {{ old('seed_unit') == 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
                                        <option value="bags" {{ old('seed_unit') == 'bags' ? 'selected' : '' }}>Bags</option>
                                        <option value="grams" {{ old('seed_unit') == 'grams' ? 'selected' : '' }}>Grams</option>
                                        <option value="pounds" {{ old('seed_unit') == 'pounds' ? 'selected' : '' }}>Pounds</option>
                                        <option value="tonnes" {{ old('seed_unit') == 'tonnes' ? 'selected' : '' }}>Tonnes</option>
                                    </select>
                                    @error('seed_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="seed_source"><i class="fas fa-store mr-1"></i>Seed Source</label>
                                    <input type="text" name="seed_source" id="seed_source" class="form-control @error('seed_source') is-invalid @enderror" value="{{ old('seed_source') }}" placeholder="Supplier name or farm-saved">
                                    @error('seed_source')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="planting_method"><i class="fas fa-tractor mr-1"></i>Planting Method</label>
                                    <select name="planting_method" id="planting_method" class="form-control @error('planting_method') is-invalid @enderror" onchange="updateMethodInfo()">
                                        <option value="">Select Method</option>
                                        <option value="direct_seeding" {{ old('planting_method') == 'direct_seeding' ? 'selected' : '' }}>Direct Seeding</option>
                                        <option value="transplanting" {{ old('planting_method') == 'transplanting' ? 'selected' : '' }}>Transplanting</option>
                                        <option value="broadcasting" {{ old('planting_method') == 'broadcasting' ? 'selected' : '' }}>Broadcasting</option>
                                        <option value="drilling" {{ old('planting_method') == 'drilling' ? 'selected' : '' }}>Drilling</option>
                                    </select>
                                    @error('planting_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>Planned</option>
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="harvested" {{ old('status') == 'harvested' ? 'selected' : '' }}>Harvested</option>
                                        <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                        <option value="abandoned" {{ old('status') == 'abandoned' ? 'selected' : '' }}>Abandoned</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Spacing Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-ruler mr-2 text-info"></i>Spacing Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="row_spacing"><i class="fas fa-arrows-alt-h mr-1"></i>Row Spacing (cm)</label>
                                            <input type="number" min="0" name="row_spacing" id="row_spacing" class="form-control @error('row_spacing') is-invalid @enderror" value="{{ old('row_spacing') }}" placeholder="75">
                                            @error('row_spacing')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="plant_spacing"><i class="fas fa-arrows-alt-v mr-1"></i>Plant Spacing (cm)</label>
                                            <input type="number" min="0" name="plant_spacing" id="plant_spacing" class="form-control @error('plant_spacing') is-invalid @enderror" value="{{ old('plant_spacing') }}" placeholder="25">
                                            @error('plant_spacing')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Population Calculator -->
                                <div id="populationCalculator" class="card bg-light mt-3" style="display: none;">
                                    <div class="card-body">
                                        <h6 class="card-title mb-3"><i class="fas fa-calculator mr-1"></i>Plant Population Estimate</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <small class="text-muted">Plants per Acre:</small>
                                                <div id="plantsPerAcre" class="font-weight-bold text-success">0</div>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted">Plants per Hectare:</small>
                                                <div id="plantsPerHectare" class="font-weight-bold text-info">0</div>
                                            </div>
                                            <div class="col-md-4">
                                                <small class="text-muted">Total Plants:</small>
                                                <div id="totalPlants" class="font-weight-bold text-primary">0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional notes about this planting activity, weather conditions, soil preparation, or any observations">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Create Planting Record
                                        </button>
                                        <a href="{{ route('crop-plantings.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Planting Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Planting Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="planting-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timing</div>
                                <small class="text-muted">Plant according to seasonal rainfall patterns</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-ruler text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Spacing</div>
                                <small class="text-muted">Proper spacing ensures optimal plant growth</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-seedling text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Seed Quality</div>
                                <small class="text-muted">Use certified seeds for better yields</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Record Keeping</div>
                                <small class="text-muted">Track all planting activities for analysis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Field & Crop Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Field & Crop Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="fieldCropInfo" style="display: none;">
                        <!-- Information will be populated by JavaScript -->
                    </div>
                    
                    <div class="alert alert-info alert-sm">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Planting Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Check soil moisture before planting</li>
                            <li>Plant when weather conditions are favorable</li>
                            <li>Ensure proper seed depth for germination</li>
                            <li>Plan for immediate post-planting care</li>
                        </ul>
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
                    <div class="planting-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="calculateSeeds()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Seed Requirement
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="suggestSpacing()">
                            <i class="fas fa-ruler mr-2"></i>Suggest Optimal Spacing
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="checkSeason()">
                            <i class="fas fa-cloud-rain mr-2"></i>Check Planting Season
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewPlanting()">
                            <i class="fas fa-eye mr-2"></i>Preview Planting Record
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
.planting-guidelines, .planting-actions {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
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

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

#populationCalculator {
    transition: all 0.3s ease;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});

function updateFieldInfo() {
    var fieldSelect = document.getElementById('field_id');
    var selectedOption = fieldSelect.options[fieldSelect.selectedIndex];
    
    if (fieldSelect.value) {
        // You can add field-specific information here
        showFieldCropInfo();
    } else {
        hideFieldCropInfo();
    }
}

function updateCropInfo() {
    var cropSelect = document.getElementById('crop_id');
    var selectedOption = cropSelect.options[cropSelect.selectedIndex];
    
    if (cropSelect.value) {
        // Auto-calculate harvest date if crop is selected
        calculateHarvestDate();
        showFieldCropInfo();
    } else {
        hideFieldCropInfo();
    }
}

function calculateHarvestDate() {
    var plantingDate = document.getElementById('planting_date').value;
    var cropSelect = document.getElementById('crop_id');
    var selectedOption = cropSelect.options[cropSelect.selectedIndex];
    
    if (plantingDate && cropSelect.value) {
        var growingDays = selectedOption.getAttribute('data-days') || 90;
        var planting = new Date(plantingDate);
        planting.setDate(planting.getDate() + parseInt(growingDays));
        
        document.getElementById('expected_harvest_date').value = planting.toISOString().split('T')[0];
        
        // Show alert with harvest information
        var $group = $('#expected_harvest_date').closest('.form-group');
        $group.find('.harvest-alert').remove();
        $group.append('<div class="alert alert-success alert-sm mt-2 harvest-alert"><i class="fas fa-calendar-check"></i> Expected harvest in ' + growingDays + ' days</div>');
    }
}

function validateArea() {
    var area = parseFloat(document.getElementById('area_planted').value || 0);
    var $group = $('#area_planted').closest('.form-group');
    
    $group.find('.area-alert').remove();
    
    if (area > 0) {
        if (area < 1) {
            $group.append('<div class="alert alert-info alert-sm mt-2 area-alert"><i class="fas fa-info-circle"></i> Small plot - ideal for vegetable farming</div>');
        } else if (area > 10) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 area-alert"><i class="fas fa-exclamation-triangle"></i> Large area - ensure adequate resources</div>');
        } else {
            $group.append('<div class="alert alert-success alert-sm mt-2 area-alert"><i class="fas fa-check-circle"></i> Good size for optimal management</div>');
        }
        
        // Update plant population calculator
        calculatePlantPopulation();
    }
}

function updateMethodInfo() {
    var method = document.getElementById('planting_method').value;
    var $group = $('#planting_method').closest('.form-group');
    
    $group.find('.method-alert').remove();
    
    var methodInfo = {
        'direct_seeding': 'Seeds planted directly in final location - most common method',
        'transplanting': 'Seedlings grown in nursery then transplanted - better survival rate',
        'broadcasting': 'Seeds scattered over prepared soil - quick but less precise',
        'drilling': 'Seeds planted in rows at specific depth - mechanized method'
    };
    
    if (method && methodInfo[method]) {
        $group.append('<div class="alert alert-info alert-sm mt-2 method-alert"><i class="fas fa-info-circle"></i> ' + methodInfo[method] + '</div>');
    }
}

function calculatePlantPopulation() {
    var rowSpacing = parseFloat(document.getElementById('row_spacing').value || 0);
    var plantSpacing = parseFloat(document.getElementById('plant_spacing').value || 0);
    var areaPlanted = parseFloat(document.getElementById('area_planted').value || 0);
    
    if (rowSpacing > 0 && plantSpacing > 0) {
        // Show calculator
        document.getElementById('populationCalculator').style.display = 'block';
        
        // Calculate plants per acre and hectare
        var plantsPerSqM = 10000 / (rowSpacing * plantSpacing / 10000);
        var plantsPerAcre = Math.round(plantsPerSqM * 4046.86);
        var plantsPerHectare = Math.round(plantsPerSqM * 10000);
        
        document.getElementById('plantsPerAcre').textContent = plantsPerAcre.toLocaleString();
        document.getElementById('plantsPerHectare').textContent = plantsPerHectare.toLocaleString();
        
        if (areaPlanted > 0) {
            var totalPlants = Math.round(plantsPerAcre * areaPlanted);
            document.getElementById('totalPlants').textContent = totalPlants.toLocaleString();
        } else {
            document.getElementById('totalPlants').textContent = '0';
        }
    } else {
        document.getElementById('populationCalculator').style.display = 'none';
    }
}

function showFieldCropInfo() {
    var fieldSelect = document.getElementById('field_id');
    var cropSelect = document.getElementById('crop_id');
    var infoDiv = document.getElementById('fieldCropInfo');
    
    if (fieldSelect.value || cropSelect.value) {
        var fieldName = fieldSelect.options[fieldSelect.selectedIndex].text || 'Not selected';
        var cropName = cropSelect.options[cropSelect.selectedIndex].text || 'Not selected';
        
        infoDiv.innerHTML = `
            <div class="alert alert-info">
                <h6><strong>Selected Information</strong></h6>
                <p class="mb-2"><strong>Field:</strong> ${fieldName}</p>
                <p class="mb-0"><strong>Crop:</strong> ${cropName}</p>
            </div>
        `;
        infoDiv.style.display = 'block';
    }
}

function hideFieldCropInfo() {
    document.getElementById('fieldCropInfo').style.display = 'none';
}

function calculateSeeds() {
    var area = parseFloat(document.getElementById('area_planted').value || 0);
    var cropSelect = document.getElementById('crop_id');
    
    if (!area || area <= 0) {
        alert('Please enter the area to be planted first.');
        return;
    }
    
    if (!cropSelect.value) {
        alert('Please select a crop first.');
        return;
    }
    
    // Seed rate calculations for common crops (kg/acre)
    var seedRates = {
        'maize': 25,
        'beans': 90,
        'wheat': 120,
        'rice': 40,
        'sorghum': 15,
        'millet': 8,
        'tomato': 0.3,
        'onion': 4,
        'cabbage': 0.5,
        'kale': 1
    };
    
    var cropName = cropSelect.options[cropSelect.selectedIndex].text.toLowerCase();
    var seedRate = 25; // Default seed rate
    
    // Try to match crop name with seed rates
    for (var crop in seedRates) {
        if (cropName.includes(crop)) {
            seedRate = seedRates[crop];
            break;
        }
    }
    
    var totalSeeds = Math.ceil(area * seedRate);
    var seedInfo = `
SEED REQUIREMENT CALCULATION:

Area to Plant: ${area} acres
Crop: ${cropSelect.options[cropSelect.selectedIndex].text}
Seed Rate: ${seedRate} kg/acre
Total Seed Needed: ${totalSeeds} kg

NOTE: Add 10% extra for replanting if needed.
Total with buffer: ${Math.ceil(totalSeeds * 1.1)} kg

This is an estimate. Consult seed supplier for exact requirements.`;
    
    alert(seedInfo);
    
    // Update seed quantity and unit fields
    document.getElementById('seed_quantity').value = totalSeeds;
    document.getElementById('seed_unit').value = 'kg';
}

function suggestSpacing() {
    var cropSelect = document.getElementById('crop_id');
    
    if (!cropSelect.value) {
        alert('Please select a crop first.');
        return;
    }
    
    // Common spacing recommendations (row x plant spacing in cm)
    var spacingRecommendations = {
        'maize': { row: 75, plant: 25, info: 'Standard maize spacing' },
        'beans': { row: 45, plant: 15, info: 'Allows good air circulation' },
        'wheat': { row: 20, plant: 5, info: 'Close spacing for cereals' },
        'rice': { row: 20, plant: 15, info: 'Transplanted rice spacing' },
        'tomato': { row: 100, plant: 50, info: 'Wide spacing for vine growth' },
        'onion': { row: 30, plant: 10, info: 'Close spacing for bulb development' },
        'cabbage': { row: 60, plant: 45, info: 'Space for head development' },
        'kale': { row: 45, plant: 30, info: 'Allows multiple harvests' }
    };
    
    var cropName = cropSelect.options[cropSelect.selectedIndex].text.toLowerCase();
    var spacing = { row: 75, plant: 25, info: 'General purpose spacing' };
    
    // Try to match crop name with spacing recommendations
    for (var crop in spacingRecommendations) {
        if (cropName.includes(crop)) {
            spacing = spacingRecommendations[crop];
            break;
        }
    }
    
    var spacingInfo = `
SPACING RECOMMENDATIONS:

Crop: ${cropSelect.options[cropSelect.selectedIndex].text}
Row Spacing: ${spacing.row} cm
Plant Spacing: ${spacing.plant} cm
Note: ${spacing.info}

This spacing optimizes plant population and allows adequate space for growth.`;
    
    alert(spacingInfo);
    
    // Update spacing fields
    document.getElementById('row_spacing').value = spacing.row;
    document.getElementById('plant_spacing').value = spacing.plant;
    
    // Trigger plant population calculation
    calculatePlantPopulation();
}

function checkSeason() {
    var currentMonth = new Date().getMonth() + 1;
    var currentDate = new Date();
    
    var seasonInfo = `
PLANTING SEASON GUIDE:

Current Date: ${currentDate.toLocaleDateString()}
Current Month: ${currentDate.toLocaleDateString('en-US', { month: 'long' })}

SEASONAL RECOMMENDATIONS:

🌧️ LONG RAINS (March-July):
• Best for: Maize, beans, vegetables
• Peak planting: March-April
• High success rate

🌦️ SHORT RAINS (October-January):
• Best for: Quick maturing crops
• Peak planting: October-November
• Good backup season

☀️ DRY SEASON (January-March):
• Requires irrigation
• Good for: Vegetables, high-value crops
• Higher input costs

CURRENT STATUS:`;
    
    if (currentMonth >= 3 && currentMonth <= 7) {
        seasonInfo += '\n✅ LONG RAIN SEASON - Excellent time for planting!';
    } else if (currentMonth >= 10 || currentMonth <= 1) {
        seasonInfo += '\n✅ SHORT RAIN SEASON - Good time for quick crops!';
    } else {
        seasonInfo += '\n⚠️ DRY SEASON - Consider irrigation needs';
    }
    
    alert(seasonInfo);
}

function previewPlanting() {
    var fieldSelect = document.getElementById('field_id');
    var cropSelect = document.getElementById('crop_id');
    var plantingDate = document.getElementById('planting_date').value;
    var harvestDate = document.getElementById('expected_harvest_date').value;
    var area = document.getElementById('area_planted').value;
    var seedQuantity = document.getElementById('seed_quantity').value;
    var method = document.getElementById('planting_method').value;
    var rowSpacing = document.getElementById('row_spacing').value;
    var plantSpacing = document.getElementById('plant_spacing').value;
    
    if (!fieldSelect.value || !cropSelect.value || !area) {
        alert('Please fill in the required fields (Field, Crop, and Area) first.');
        return;
    }
    
    var preview = `
PLANTING RECORD PREVIEW:

Field: ${fieldSelect.options[fieldSelect.selectedIndex].text}
Crop: ${cropSelect.options[cropSelect.selectedIndex].text}
Planting Date: ${plantingDate || 'Not specified'}
Expected Harvest: ${harvestDate || 'Not calculated'}
Area: ${area ? area + ' acres' : 'Not specified'}
Seed Quantity: ${seedQuantity || 'Not specified'}
Method: ${method ? method.replace('_', ' ').toUpperCase() : 'Not specified'}
Spacing: ${rowSpacing && plantSpacing ? rowSpacing + 'cm x ' + plantSpacing + 'cm' : 'Not specified'}

This information will be saved to the database for tracking and planning.`;
    
    alert(preview);
}

// Form validation
document.getElementById('plantingForm').addEventListener('submit', function(e) {
    var requiredFields = ['field_id', 'crop_id', 'planting_date', 'area_planted'];
    var isValid = true;
    var errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        var field = document.getElementById(fieldId);
        if (!field.value) {
            var label = field.previousElementSibling ? field.previousElementSibling.textContent.replace('*', '').trim() : fieldId;
            errorMessages.push('Please select/enter ' + label);
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Validate area is positive
    var area = parseFloat(document.getElementById('area_planted').value || 0);
    if (area <= 0) {
        errorMessages.push('Area planted must be greater than zero');
        document.getElementById('area_planted').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate dates
    var plantingDate = new Date(document.getElementById('planting_date').value);
    var harvestDate = new Date(document.getElementById('expected_harvest_date').value);
    
    if (document.getElementById('expected_harvest_date').value && harvestDate <= plantingDate) {
        errorMessages.push('Harvest date must be after planting date');
        document.getElementById('expected_harvest_date').classList.add('is-invalid');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        
        // Show error message
        var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
            '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
            '<ul class="mb-0">';
        
        errorMessages.forEach(function(message) {
            errorHtml += '<li>' + message + '</li>';
        });
        
        errorHtml += '</ul>' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span>' +
            '</button>' +
            '</div>';
        
        // Remove existing error alerts
        document.querySelectorAll('.alert-danger').forEach(function(alert) {
            alert.remove();
        });
        
        // Add new alert at top of content
        var content = document.querySelector('.content');
        if (content) {
            content.insertAdjacentHTML('afterbegin', errorHtml);
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        return false;
    }
    
    return true;
});

// Update spacing when both values change
document.getElementById('row_spacing').addEventListener('input', calculatePlantPopulation);
document.getElementById('plant_spacing').addEventListener('input', calculatePlantPopulation);
</script>
@stop
