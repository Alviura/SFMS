@extends('layouts.dashboard')

@section('title', 'Edit Poultry House')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Poultry House: {{ $house->name }}</h1>
            <p class="text-muted mb-0">Update house information</p>
        </div>
        <div>
            <a href="{{ route('poultry.houses.show', $house) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to House
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Alert for last updated -->
    @if($house->updated_at)
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        <strong>Last Updated:</strong> {{ $house->updated_at->format('M d, Y \a\t h:i A') }}
        @if($house->updated_by)
            by {{ $house->updatedBy->name ?? 'System' }}
        @endif
    </div>
    @endif

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">House Information</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('poultry.houses.update', $house) }}" method="POST" id="houseForm">
                @csrf
                @method('PUT')

                <!-- Section: Basic Information -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-info-circle"></i> Basic Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="farm_id">Farm <span class="text-danger">*</span></label>
                                <select name="farm_id" id="farm_id" class="form-control @error('farm_id') is-invalid @enderror" disabled>
                                    <option value="">Select Farm</option>
                                    @foreach($farms as $farm)
                                        <option value="{{ $farm->id }}" {{ (old('farm_id', $house->farm_id) == $farm->id) ? 'selected' : '' }}>
                                            {{ $farm->name }} ({{ $farm->location }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="farm_id" value="{{ $house->farm_id }}">
                                @error('farm_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Farm cannot be changed after creation</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">House Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $house->name) }}" 
                                       placeholder="e.g., Main Broiler House" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="house_number">House Number <span class="text-danger">*</span></label>
                                <input type="text" name="house_number" id="house_number" 
                                       class="form-control @error('house_number') is-invalid @enderror" 
                                       value="{{ old('house_number', $house->house_number) }}" 
                                       placeholder="e.g., H-001" required>
                                @error('house_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="house_type">House Type <span class="text-danger">*</span></label>
                                <select name="house_type" id="house_type" 
                                        class="form-control @error('house_type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    <option value="broiler" {{ old('house_type', $house->house_type) == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                    <option value="layer" {{ old('house_type', $house->house_type) == 'layer' ? 'selected' : '' }}>Layer</option>
                                    <option value="breeder" {{ old('house_type', $house->house_type) == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                    <option value="chick" {{ old('house_type', $house->house_type) == 'chick' ? 'selected' : '' }}>Chick/Brooding</option>
                                </select>
                                @error('house_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" 
                                        class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $house->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $house->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="maintenance" {{ old('status', $house->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="under_construction" {{ old('status', $house->status) == 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Capacity & Dimensions -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-ruler-combined"></i> Capacity & Dimensions
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="capacity">Bird Capacity <span class="text-danger">*</span></label>
                                <input type="number" name="capacity" id="capacity" 
                                       class="form-control @error('capacity') is-invalid @enderror" 
                                       value="{{ old('capacity', $house->capacity) }}" 
                                       min="1" step="1" required>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Maximum number of birds this house can accommodate</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="floor_area_display">Floor Area (m²)</label>
                                <input type="text" id="floor_area_display" 
                                       class="form-control bg-light" 
                                       readonly 
                                       value="{{ $house->area ? number_format($house->area, 2) . ' m²' : '' }}"
                                       placeholder="Auto-calculated">
                                <small class="form-text text-muted">Calculated from length × width</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="length">Length (meters)</label>
                                <input type="number" name="length" id="length" 
                                       class="form-control @error('length') is-invalid @enderror" 
                                       value="{{ old('length', $house->length) }}" 
                                       min="0" step="0.01">
                                @error('length')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="width">Width (meters)</label>
                                <input type="number" name="width" id="width" 
                                       class="form-control @error('width') is-invalid @enderror" 
                                       value="{{ old('width', $house->width) }}" 
                                       min="0" step="0.01">
                                @error('width')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="height">Height (meters)</label>
                                <input type="number" name="height" id="height" 
                                       class="form-control @error('height') is-invalid @enderror" 
                                       value="{{ old('height', $house->height) }}" 
                                       min="0" step="0.01">
                                @error('height')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Equipment & Features -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-cogs"></i> Equipment & Features
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ventilation_type">Ventilation Type</label>
                                <select name="ventilation_type" id="ventilation_type" 
                                        class="form-control @error('ventilation_type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="natural" {{ old('ventilation_type', $house->ventilation_type) == 'natural' ? 'selected' : '' }}>Natural</option>
                                    <option value="mechanical" {{ old('ventilation_type', $house->ventilation_type) == 'mechanical' ? 'selected' : '' }}>Mechanical</option>
                                    <option value="mixed" {{ old('ventilation_type', $house->ventilation_type) == 'mixed' ? 'selected' : '' }}>Mixed</option>
                                </select>
                                @error('ventilation_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lighting_system">Lighting System</label>
                                <select name="lighting_system" id="lighting_system" 
                                        class="form-control @error('lighting_system') is-invalid @enderror">
                                    <option value="">Select System</option>
                                    <option value="natural" {{ old('lighting_system', $house->lighting_system) == 'natural' ? 'selected' : '' }}>Natural</option>
                                    <option value="artificial" {{ old('lighting_system', $house->lighting_system) == 'artificial' ? 'selected' : '' }}>Artificial</option>
                                    <option value="mixed" {{ old('lighting_system', $house->lighting_system) == 'mixed' ? 'selected' : '' }}>Mixed</option>
                                </select>
                                @error('lighting_system')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="flooring_type">Flooring Type</label>
                                <select name="flooring_type" id="flooring_type" 
                                        class="form-control @error('flooring_type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="concrete" {{ old('flooring_type', $house->flooring_type) == 'concrete' ? 'selected' : '' }}>Concrete</option>
                                    <option value="deep_litter" {{ old('flooring_type', $house->flooring_type) == 'deep_litter' ? 'selected' : '' }}>Deep Litter</option>
                                    <option value="slatted" {{ old('flooring_type', $house->flooring_type) == 'slatted' ? 'selected' : '' }}>Slatted</option>
                                    <option value="cages" {{ old('flooring_type', $house->flooring_type) == 'cages' ? 'selected' : '' }}>Cages</option>
                                </select>
                                @error('flooring_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="water_system">Water System</label>
                                <select name="water_system" id="water_system" 
                                        class="form-control @error('water_system') is-invalid @enderror">
                                    <option value="">Select System</option>
                                    <option value="nipple" {{ old('water_system', $house->watering_system) == 'nipple' ? 'selected' : '' }}>Nipple Drinkers</option>
                                    <option value="bell" {{ old('water_system', $house->watering_system) == 'bell' ? 'selected' : '' }}>Bell Drinkers</option>
                                    <option value="trough" {{ old('water_system', $house->watering_system) == 'trough' ? 'selected' : '' }}>Trough</option>
                                </select>
                                @error('water_system')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="feeding_system">Feeding System</label>
                                <select name="feeding_system" id="feeding_system" 
                                        class="form-control @error('feeding_system') is-invalid @enderror">
                                    <option value="">Select System</option>
                                    <option value="manual" {{ old('feeding_system', $house->feeding_system) == 'manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="automatic" {{ old('feeding_system', $house->feeding_system) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                    <option value="semi_automatic" {{ old('feeding_system', $house->feeding_system) == 'semi_automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                                </select>
                                @error('feeding_system')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="climate_control">Climate Control</label>
                                <select name="climate_control" id="climate_control" 
                                        class="form-control @error('climate_control') is-invalid @enderror">
                                    <option value="">Select System</option>
                                    <option value="none" {{ old('climate_control', $house->climate_control) == 'none' ? 'selected' : '' }}>None</option>
                                    <option value="fans" {{ old('climate_control', $house->climate_control) == 'fans' ? 'selected' : '' }}>Fans Only</option>
                                    <option value="evaporative" {{ old('climate_control', $house->climate_control) == 'evaporative' ? 'selected' : '' }}>Evaporative Cooling</option>
                                    <option value="full_ac" {{ old('climate_control', $house->climate_control) == 'full_ac' ? 'selected' : '' }}>Full Air Conditioning</option>
                                </select>
                                @error('climate_control')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section: Additional Information -->
                <div class="form-section mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-clipboard"></i> Additional Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="construction_date">Construction Date</label>
                                <input type="date" name="construction_date" id="construction_date" 
                                       class="form-control @error('construction_date') is-invalid @enderror" 
                                       value="{{ old('construction_date', $house->construction_date ? $house->construction_date->format('Y-m-d') : '') }}">
                                @error('construction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_renovation_date">Last Renovation Date</label>
                                <input type="date" name="last_renovation_date" id="last_renovation_date" 
                                       class="form-control @error('last_renovation_date') is-invalid @enderror" 
                                       value="{{ old('last_renovation_date', $house->last_renovation_date ? $house->last_renovation_date->format('Y-m-d') : '') }}">
                                @error('last_renovation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes / Description</label>
                                <textarea name="notes" id="notes" rows="4" 
                                          class="form-control @error('notes') is-invalid @enderror" 
                                          placeholder="Additional information about this house...">{{ old('notes', $house->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update House
                        </button>
                        <a href="{{ route('poultry.houses.show', $house) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="{{ route('poultry.houses.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
<style>
.form-section {
    background-color: #f8f9fc;
    padding: 20px;
    border-radius: 5px;
}

.form-section h5 {
    border-bottom: 2px solid #4e73df;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #5a5c69;
}

.text-danger {
    color: #e74a3b !important;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

hr {
    border-top: 2px solid #e3e6f0;
    margin: 2rem 0;
}

.bg-light {
    background-color: #f8f9fc !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Auto-calculate floor area
    function calculateFloorArea() {
        var length = parseFloat($('#length').val()) || 0;
        var width = parseFloat($('#width').val()) || 0;
        
        if (length > 0 && width > 0) {
            var area = (length * width).toFixed(2);
            $('#floor_area_display').val(area + ' m²');
        } else if (length === 0 && width === 0) {
            $('#floor_area_display').val('');
        }
    }

    // Calculate on input change
    $('#length, #width').on('input', calculateFloorArea);

    // Calculate on page load
    calculateFloorArea();
});
</script>
@stop
