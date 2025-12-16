@extends('layouts.dashboard')

@section('title', 'Add Field')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-map-marked-alt mr-2"></i>Add Field</h1>
            <p class="text-muted mb-0">Register and manage agricultural field information for optimal farming operations</p>
        </div>
        <div>
            <a href="{{ route('fields.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Fields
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
                    <span class="info-box-text">Total Fields</span>
                    <span class="info-box-number">{{ $totalFields ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-seedling"></i> Active fields
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-expand-arrows-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Acreage</span>
                    <span class="info-box-number">{{ $totalAcreage ?? '245' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 92%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-ruler-combined"></i> Acres
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-mountain"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Soil Types</span>
                    <span class="info-box-number">{{ $soilTypes ?? 4 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-layer-group"></i> Varieties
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
                    <span class="info-box-text">Register Date</span>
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
            <!-- Field Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-map-marked-alt mr-1"></i>
                        Field Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('fields.store') }}" method="POST" id="fieldForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_number"><i class="fas fa-hashtag mr-1"></i>Field Number <span class="text-danger">*</span></label>
                                    <input type="text" name="field_number" id="field_number" class="form-control @error('field_number') is-invalid @enderror" value="{{ old('field_number') }}" placeholder="F001" required>
                                    @error('field_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_name"><i class="fas fa-tag mr-1"></i>Field Name <span class="text-danger">*</span></label>
                                    <input type="text" name="field_name" id="field_name" class="form-control @error('field_name') is-invalid @enderror" value="{{ old('field_name') }}" placeholder="e.g., North Field" required>
                                    @error('field_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="size_acres"><i class="fas fa-expand-arrows-alt mr-1"></i>Size (Acres) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="size_acres" id="size_acres" class="form-control @error('size_acres') is-invalid @enderror" value="{{ old('size_acres') }}" placeholder="10.50" required onchange="calculateArea()">
                                    @error('size_acres')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="soil_type"><i class="fas fa-mountain mr-1"></i>Soil Type</label>
                                    <select name="soil_type" id="soil_type" class="form-control @error('soil_type') is-invalid @enderror" onchange="showSoilInfo()">
                                        <option value="">Select Soil Type</option>
                                        <option value="clay" {{ old('soil_type') == 'clay' ? 'selected' : '' }}>Clay</option>
                                        <option value="loam" {{ old('soil_type') == 'loam' ? 'selected' : '' }}>Loam</option>
                                        <option value="sandy" {{ old('soil_type') == 'sandy' ? 'selected' : '' }}>Sandy</option>
                                        <option value="silty" {{ old('soil_type') == 'silty' ? 'selected' : '' }}>Silty</option>
                                        <option value="peat" {{ old('soil_type') == 'peat' ? 'selected' : '' }}>Peat</option>
                                        <option value="chalk" {{ old('soil_type') == 'chalk' ? 'selected' : '' }}>Chalk</option>
                                        <option value="rocky" {{ old('soil_type') == 'rocky' ? 'selected' : '' }}>Rocky</option>
                                    </select>
                                    @error('soil_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Area Conversion Display -->
                        <div id="areaConversion" class="card bg-light mb-4" style="display: none;">
                            <div class="card-body">
                                <h6 class="card-title mb-3"><i class="fas fa-calculator mr-1"></i>Area Conversions</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small class="text-muted">Square Feet:</small>
                                        <div id="sqFeet" class="font-weight-bold">0</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Square Meters:</small>
                                        <div id="sqMeters" class="font-weight-bold">0</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Hectares:</small>
                                        <div id="hectares" class="font-weight-bold">0</div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Square Km:</small>
                                        <div id="sqKm" class="font-weight-bold">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Location</label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="GPS coordinates or description">
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_status"><i class="fas fa-flag mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="field_status" id="field_status" class="form-control @error('field_status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="active" {{ old('field_status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="fallow" {{ old('field_status') == 'fallow' ? 'selected' : '' }}>Fallow</option>
                                        <option value="under_preparation" {{ old('field_status') == 'under_preparation' ? 'selected' : '' }}>Under Preparation</option>
                                        <option value="inactive" {{ old('field_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('field_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ph_level"><i class="fas fa-vial mr-1"></i>pH Level</label>
                                    <input type="number" step="0.1" min="0" max="14" name="ph_level" id="ph_level" class="form-control @error('ph_level') is-invalid @enderror" value="{{ old('ph_level') }}" placeholder="6.5" onchange="validatePH()">
                                    @error('ph_level')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="irrigation_type"><i class="fas fa-tint mr-1"></i>Irrigation Type</label>
                                    <select name="irrigation_type" id="irrigation_type" class="form-control @error('irrigation_type') is-invalid @enderror">
                                        <option value="">Select Irrigation Type</option>
                                        <option value="drip" {{ old('irrigation_type') == 'drip' ? 'selected' : '' }}>Drip Irrigation</option>
                                        <option value="sprinkler" {{ old('irrigation_type') == 'sprinkler' ? 'selected' : '' }}>Sprinkler</option>
                                        <option value="flood" {{ old('irrigation_type') == 'flood' ? 'selected' : '' }}>Flood/Furrow</option>
                                        <option value="center_pivot" {{ old('irrigation_type') == 'center_pivot' ? 'selected' : '' }}>Center Pivot</option>
                                        <option value="rain_fed" {{ old('irrigation_type') == 'rain_fed' ? 'selected' : '' }}>Rain Fed</option>
                                        <option value="manual" {{ old('irrigation_type') == 'manual' ? 'selected' : '' }}>Manual Watering</option>
                                        <option value="none" {{ old('irrigation_type') == 'none' ? 'selected' : '' }}>No Irrigation</option>
                                    </select>
                                    @error('irrigation_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="elevation"><i class="fas fa-mountain mr-1"></i>Elevation (meters)</label>
                                    <input type="number" min="0" name="elevation" id="elevation" class="form-control @error('elevation') is-invalid @enderror" value="{{ old('elevation') }}" placeholder="1500">
                                    @error('elevation')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Empty column for spacing -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-align-left mr-1"></i>Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Describe the field's characteristics, topography, drainage, and any special features">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any additional notes, observations, or special considerations">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Register Field
                                        </button>
                                        <a href="{{ route('fields.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Field Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Field Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="field-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-map text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Field Mapping</div>
                                <small class="text-muted">Use GPS coordinates for accurate location tracking</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-vial text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Soil Testing</div>
                                <small class="text-muted">Regular soil analysis improves crop yields</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-tint text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Drainage</div>
                                <small class="text-muted">Ensure proper water management systems</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Monitoring</div>
                                <small class="text-muted">Track field performance and productivity</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Soil Type Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-mountain mr-1"></i>
                        Soil Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="soilInfo" style="display: none;">
                        <!-- Soil information will be populated by JavaScript -->
                    </div>
                    
                    <div class="alert alert-info alert-sm">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Soil Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Optimal pH range is 6.0-7.0 for most crops</li>
                            <li>Test soil every 2-3 years</li>
                            <li>Consider organic matter content</li>
                            <li>Monitor drainage and compaction</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="field-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="generateFieldNumber()">
                            <i class="fas fa-hashtag mr-2"></i>Generate Field Number
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="calculateOptimalSize()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Optimal Size
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="showSoilGuide()">
                            <i class="fas fa-book mr-2"></i>Soil Type Guide
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewField()">
                            <i class="fas fa-eye mr-2"></i>Preview Field Info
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

<!-- Optimal Size Calculation Modal -->
<div class="modal fade" id="optimalSizeModal" tabindex="-1" role="dialog" aria-labelledby="optimalSizeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="optimalSizeModalLabel">
                    <i class="fas fa-calculator mr-2"></i>Field Size Optimization Calculator
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">
                            <i class="fas fa-seedling mr-2"></i>Calculation Parameters
                        </h6>
                        
                        <div class="form-group">
                            <label for="cropType">Crop Type</label>
                            <select id="cropType" class="form-control" onchange="updateOptimalSize()">
                                <option value="">Select Crop Type</option>
                                <option value="maize">Maize/Corn</option>
                                <option value="wheat">Wheat</option>
                                <option value="rice">Rice</option>
                                <option value="beans">Beans</option>
                                <option value="vegetables">Vegetables</option>
                                <option value="fruits">Fruits</option>
                                <option value="coffee">Coffee</option>
                                <option value="tea">Tea</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="equipmentSize">Equipment Size</label>
                            <select id="equipmentSize" class="form-control" onchange="updateOptimalSize()">
                                <option value="small">Small (Hand tools, small tractors)</option>
                                <option value="medium">Medium (Mid-size tractors, implements)</option>
                                <option value="large">Large (Heavy machinery)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="laborForce">Available Labor</label>
                            <select id="laborForce" class="form-control" onchange="updateOptimalSize()">
                                <option value="1-2">1-2 Workers</option>
                                <option value="3-5">3-5 Workers</option>
                                <option value="6-10">6-10 Workers</option>
                                <option value="10+">10+ Workers</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="managementLevel">Management Capacity</label>
                            <select id="managementLevel" class="form-control" onchange="updateOptimalSize()">
                                <option value="basic">Basic (New farmer)</option>
                                <option value="intermediate">Intermediate (Some experience)</option>
                                <option value="advanced">Advanced (Experienced)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-chart-line mr-2"></i>Optimization Results
                        </h6>
                        
                        <div id="calculationResults">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Select parameters to see optimization recommendations
                            </div>
                        </div>

                        <div class="mt-4">
                            <h6 class="text-warning mb-3">
                                <i class="fas fa-lightbulb mr-2"></i>Key Considerations
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-tractor text-primary mr-2"></i>
                                    <strong>Equipment Efficiency:</strong> Field size should match equipment capacity
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-users text-success mr-2"></i>
                                    <strong>Labor Resources:</strong> Consider available workforce for field operations
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-chart-bar text-info mr-2"></i>
                                    <strong>Market Demand:</strong> Size production to match market requirements
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-dollar-sign text-warning mr-2"></i>
                                    <strong>Economic Viability:</strong> Balance costs with expected returns
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-leaf text-success mr-2"></i>
                                    <strong>Sustainability:</strong> Consider environmental impact and soil health
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Recommendations are estimates. Consult with agricultural extension services for detailed analysis.
                    </small>
                    <div>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-2"></i>Close
                        </button>
                        <button type="button" class="btn btn-success" onclick="applyRecommendation()">
                            <i class="fas fa-check mr-2"></i>Apply Recommendation
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('css')
<style>
.field-guidelines, .field-actions {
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

#areaConversion {
    transition: all 0.3s ease;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-generate field name based on field number
    $('#field_number').on('input', function() {
        var fieldNumber = $(this).val().trim();
        var fieldName = $('#field_name').val().trim();
        
        if (fieldNumber && !fieldName) {
            $('#field_name').val('Field ' + fieldNumber);
        }
    });
});

function generateFieldNumber() {
    // Generate next field number
    var nextNumber = String(Math.floor(Math.random() * 900) + 100).padStart(3, '0');
    document.getElementById('field_number').value = 'F' + nextNumber;
    
    // Trigger field name generation
    if (!document.getElementById('field_name').value) {
        document.getElementById('field_name').value = 'Field F' + nextNumber;
    }
}

function calculateArea() {
    var acres = parseFloat(document.getElementById('size_acres').value || 0);
    
    if (acres > 0) {
        // Show conversion card
        document.getElementById('areaConversion').style.display = 'block';
        
        // Calculate conversions
        var sqFeet = acres * 43560;
        var sqMeters = acres * 4046.86;
        var hectares = acres * 0.404686;
        var sqKm = acres * 0.00404686;
        
        // Update displays
        document.getElementById('sqFeet').textContent = sqFeet.toLocaleString();
        document.getElementById('sqMeters').textContent = sqMeters.toLocaleString(undefined, {maximumFractionDigits: 0});
        document.getElementById('hectares').textContent = hectares.toFixed(2);
        document.getElementById('sqKm').textContent = sqKm.toFixed(4);
        
        // Add size alerts
        var $group = $('#size_acres').closest('.form-group');
        $group.find('.size-alert').remove();
        
        if (acres < 1) {
            $group.append('<div class="alert alert-info alert-sm mt-2 size-alert"><i class="fas fa-info-circle"></i> Small field - ideal for specialized crops</div>');
        } else if (acres > 50) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 size-alert"><i class="fas fa-exclamation-triangle"></i> Large field - consider subdivision for management</div>');
        } else if (acres > 10) {
            $group.append('<div class="alert alert-success alert-sm mt-2 size-alert"><i class="fas fa-check-circle"></i> Good size for efficient farming operations</div>');
        }
    } else {
        document.getElementById('areaConversion').style.display = 'none';
    }
}

function showSoilInfo() {
    var soilType = document.getElementById('soil_type').value;
    var soilInfoDiv = document.getElementById('soilInfo');
    
    var soilData = {
        'clay': {
            title: 'Clay Soil',
            characteristics: 'Heavy, nutrient-rich, poor drainage',
            crops: 'Rice, wheat, vegetables',
            ph: '6.0-8.0',
            color: '#8B4513'
        },
        'loam': {
            title: 'Loam Soil',
            characteristics: 'Well-balanced, good drainage, fertile',
            crops: 'Most crops thrive',
            ph: '6.0-7.0',
            color: '#8FBC8F'
        },
        'sandy': {
            title: 'Sandy Soil',
            characteristics: 'Light, well-drained, low nutrients',
            crops: 'Root vegetables, melons',
            ph: '5.5-7.0',
            color: '#F4A460'
        },
        'silty': {
            title: 'Silty Soil',
            characteristics: 'Smooth, fertile, retains moisture',
            crops: 'Grasses, bamboo',
            ph: '6.0-7.5',
            color: '#DEB887'
        },
        'peat': {
            title: 'Peat Soil',
            characteristics: 'Acidic, high organic matter',
            crops: 'Blueberries, cranberries',
            ph: '3.5-5.0',
            color: '#2F4F4F'
        },
        'chalk': {
            title: 'Chalk Soil',
            characteristics: 'Alkaline, free-draining',
            crops: 'Cereals, brassicas',
            ph: '7.1-8.5',
            color: '#F5F5DC'
        },
        'rocky': {
            title: 'Rocky Soil',
            characteristics: 'Poor soil, needs improvement',
            crops: 'Hardy crops, terracing needed',
            ph: 'Variable',
            color: '#708090'
        }
    };
    
    if (soilType && soilData[soilType]) {
        var data = soilData[soilType];
        soilInfoDiv.innerHTML = `
            <div class="alert alert-info" style="border-left: 4px solid ${data.color};">
                <h6><strong>${data.title}</strong></h6>
                <p class="mb-2"><strong>Characteristics:</strong> ${data.characteristics}</p>
                <p class="mb-2"><strong>Suitable Crops:</strong> ${data.crops}</p>
                <p class="mb-0"><strong>Optimal pH:</strong> ${data.ph}</p>
            </div>
        `;
        soilInfoDiv.style.display = 'block';
    } else {
        soilInfoDiv.style.display = 'none';
    }
}

function validatePH() {
    var ph = parseFloat(document.getElementById('ph_level').value || 0);
    var $group = $('#ph_level').closest('.form-group');
    
    $group.find('.ph-alert').remove();
    
    if (ph > 0) {
        if (ph < 5.5) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 ph-alert"><i class="fas fa-exclamation-triangle"></i> Very acidic - may need lime treatment</div>');
        } else if (ph < 6.0) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 ph-alert"><i class="fas fa-exclamation-triangle"></i> Acidic - monitor crop suitability</div>');
        } else if (ph <= 7.0) {
            $group.append('<div class="alert alert-success alert-sm mt-2 ph-alert"><i class="fas fa-check-circle"></i> Optimal pH range for most crops</div>');
        } else if (ph <= 8.0) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 ph-alert"><i class="fas fa-exclamation-triangle"></i> Alkaline - may affect nutrient availability</div>');
        } else {
            $group.append('<div class="alert alert-danger alert-sm mt-2 ph-alert"><i class="fas fa-exclamation-triangle"></i> Very alkaline - needs soil amendment</div>');
        }
    }
}

function calculateOptimalSize() {
    $('#optimalSizeModal').modal('show');
}

function updateOptimalSize() {
    const cropType = document.getElementById('cropType').value;
    const equipmentSize = document.getElementById('equipmentSize').value;
    const laborForce = document.getElementById('laborForce').value;
    const managementLevel = document.getElementById('managementLevel').value;
    
    const resultsDiv = document.getElementById('calculationResults');
    
    if (!cropType || !equipmentSize || !laborForce || !managementLevel) {
        resultsDiv.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-2"></i>
                Please select all parameters to see optimization recommendations
            </div>
        `;
        return;
    }
    
    // Calculate optimal size based on parameters
    let baseSize = 0;
    let recommendations = [];
    let efficiency = 100;
    
    // Base size by crop type
    const cropSizes = {
        'maize': { base: 5, range: '3-10 acres', intensity: 'Medium' },
        'wheat': { base: 8, range: '5-15 acres', intensity: 'Low' },
        'rice': { base: 3, range: '2-6 acres', intensity: 'High' },
        'beans': { base: 4, range: '2-8 acres', intensity: 'Medium' },
        'vegetables': { base: 2, range: '1-4 acres', intensity: 'Very High' },
        'fruits': { base: 6, range: '3-12 acres', intensity: 'Medium' },
        'coffee': { base: 4, range: '2-8 acres', intensity: 'High' },
        'tea': { base: 5, range: '3-10 acres', intensity: 'High' }
    };
    
    if (cropSizes[cropType]) {
        baseSize = cropSizes[cropType].base;
    }
    
    // Adjust for equipment
    const equipmentMultipliers = {
        'small': 0.7,
        'medium': 1.0,
        'large': 1.5
    };
    baseSize *= equipmentMultipliers[equipmentSize] || 1.0;
    
    // Adjust for labor
    const laborMultipliers = {
        '1-2': 0.6,
        '3-5': 1.0,
        '6-10': 1.4,
        '10+': 1.8
    };
    baseSize *= laborMultipliers[laborForce] || 1.0;
    
    // Adjust for management level
    const managementMultipliers = {
        'basic': 0.7,
        'intermediate': 1.0,
        'advanced': 1.3
    };
    baseSize *= managementMultipliers[managementLevel] || 1.0;
    
    // Generate recommendations
    const minSize = Math.round(baseSize * 0.7 * 10) / 10;
    const maxSize = Math.round(baseSize * 1.3 * 10) / 10;
    const optimalSize = Math.round(baseSize * 10) / 10;
    
    // Calculate efficiency factors
    if (equipmentSize === 'large' && baseSize < 8) efficiency -= 20;
    if (equipmentSize === 'small' && baseSize > 12) efficiency -= 15;
    if (managementLevel === 'basic' && baseSize > 10) efficiency -= 25;
    
    resultsDiv.innerHTML = `
        <div class="card border-success">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-pie mr-2 text-success"></i>Optimization Results</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <div class="bg-success text-white rounded p-2">
                            <h4 class="mb-0">${optimalSize}</h4>
                            <small>Optimal Size (acres)</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="bg-info text-white rounded p-2">
                            <h6 class="mb-0">${minSize} - ${maxSize}</h6>
                            <small>Recommended Range</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="bg-${efficiency >= 80 ? 'success' : efficiency >= 60 ? 'warning' : 'danger'} text-white rounded p-2">
                            <h6 class="mb-0">${efficiency}%</h6>
                            <small>Efficiency Score</small>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-${efficiency >= 80 ? 'success' : efficiency >= 60 ? 'warning' : 'danger'} mb-3">
                    <i class="fas fa-${efficiency >= 80 ? 'check-circle' : efficiency >= 60 ? 'exclamation-triangle' : 'times-circle'} mr-2"></i>
                    <strong>${cropSizes[cropType].intensity} Management Intensity</strong> - ${cropSizes[cropType].range} typical range for ${cropType}
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-2"><i class="fas fa-thumbs-up mr-1"></i>Advantages</h6>
                        <ul class="small mb-0">
                            ${efficiency >= 80 ? '<li>Optimal resource utilization</li>' : ''}
                            ${equipmentSize === 'medium' ? '<li>Good equipment efficiency</li>' : ''}
                            ${laborForce !== '1-2' ? '<li>Adequate labor coverage</li>' : ''}
                            <li>Manageable field size</li>
                            <li>Cost-effective operations</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-warning mb-2"><i class="fas fa-exclamation-triangle mr-1"></i>Considerations</h6>
                        <ul class="small mb-0">
                            ${efficiency < 80 ? '<li>Review equipment-field size match</li>' : ''}
                            ${managementLevel === 'basic' ? '<li>Consider gradual expansion</li>' : ''}
                            <li>Monitor soil fertility</li>
                            <li>Plan for market access</li>
                            <li>Consider weather patterns</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Store calculated value for apply function
    window.calculatedOptimalSize = optimalSize;
}

function applyRecommendation() {
    if (window.calculatedOptimalSize) {
        document.getElementById('size_acres').value = window.calculatedOptimalSize;
        calculateArea(); // Trigger area calculations
        $('#optimalSizeModal').modal('hide');
        
        // Scroll to the size field and highlight it
        document.getElementById('size_acres').scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.getElementById('size_acres').focus();
        
        // Show success message
        setTimeout(() => {
            const $group = $('#size_acres').closest('.form-group');
            $group.find('.success-alert').remove();
            $group.append(`
                <div class="alert alert-success alert-sm mt-2 success-alert">
                    <i class="fas fa-check mr-2"></i>Optimal size recommendation applied: ${window.calculatedOptimalSize} acres
                </div>
            `);
            
            // Remove alert after 3 seconds
            setTimeout(() => {
                $group.find('.success-alert').fadeOut();
            }, 3000);
        }, 500);
    }
}

function showSoilGuide() {
    var guide = `
SOIL TYPE SELECTION GUIDE:

🏺 CLAY SOIL
• Heavy and nutrient-rich
• Good for rice, wheat
• Needs drainage improvement

🌱 LOAM SOIL (BEST CHOICE)
• Perfect balance of sand, silt, clay
• Most versatile for crops
• Easy to work with

🏜️ SANDY SOIL
• Fast draining, low nutrients
• Good for root vegetables
• Needs frequent fertilization

🌊 SILTY SOIL
• Smooth texture, fertile
• Retains moisture well
• Good for grasses

🌿 PEAT SOIL
• Acidic, high organic matter
• Good for acid-loving crops
• Needs pH adjustment

🗻 CHALK/ROCKY SOIL
• Alkaline, well-drained
• May need improvement
• Good for hardy crops`;
    
    alert(guide);
}

function previewField() {
    var fieldNumber = document.getElementById('field_number').value;
    var fieldName = document.getElementById('field_name').value;
    var sizeAcres = document.getElementById('size_acres').value;
    var soilType = document.getElementById('soil_type').value;
    var fieldStatus = document.getElementById('field_status').value;
    
    if (!fieldNumber || !fieldName) {
        alert('Please fill in field number and name first.');
        return;
    }
    
    var preview = `
FIELD PREVIEW:

Field Number: ${fieldNumber}
Field Name: ${fieldName}
Size: ${sizeAcres ? sizeAcres + ' acres' : 'Not specified'}
Soil Type: ${soilType ? soilType.charAt(0).toUpperCase() + soilType.slice(1) : 'Not specified'}
Status: ${fieldStatus ? fieldStatus.charAt(0).toUpperCase() + fieldStatus.slice(1).replace('_', ' ') : 'Not specified'}

This field information will be saved to the database.`;
    
    alert(preview);
}

// Form validation
document.getElementById('fieldForm').addEventListener('submit', function(e) {
    var requiredFields = ['field_number', 'field_name', 'size_acres', 'field_status'];
    var isValid = true;
    var errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        var field = document.getElementById(fieldId);
        if (!field.value) {
            errorMessages.push('Please fill in the ' + fieldId.replace('_', ' '));
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Validate size is positive
    var sizeAcres = parseFloat(document.getElementById('size_acres').value || 0);
    if (sizeAcres <= 0) {
        errorMessages.push('Field size must be greater than zero');
        document.getElementById('size_acres').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate pH level if provided
    var phLevel = parseFloat(document.getElementById('ph_level').value || 0);
    if (phLevel > 0 && (phLevel < 0 || phLevel > 14)) {
        errorMessages.push('pH level must be between 0 and 14');
        document.getElementById('ph_level').classList.add('is-invalid');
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
</script>
@stop
