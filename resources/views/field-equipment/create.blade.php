@extends('layouts.responsive-dashboard')

@section('title', 'Add New Field Equipment')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Add New Field Equipment</h2>
            <p class="text-muted mb-0">Register new machinery and equipment for your farm operations</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('field-equipment.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Equipment
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('field-equipment.store') }}" method="POST" id="equipmentForm" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-header bg-primary bg-opacity-10 border-0">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-info-circle me-2"></i>Basic Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label for="name" class="form-label">Equipment Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required 
                                               placeholder="e.g., John Deere Tractor 5055E">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="type" class="form-label">Equipment Type <span class="text-danger">*</span></label>
                                        <select class="form-select @error('type') is-invalid @enderror" 
                                                id="type" name="type" required onchange="updateTypeIcon()">
                                            <option value="">Select Type</option>
                                            <option value="tractor" {{ old('type') == 'tractor' ? 'selected' : '' }}>Tractor</option>
                                            <option value="harvester" {{ old('type') == 'harvester' ? 'selected' : '' }}>Harvester</option>
                                            <option value="planter" {{ old('type') == 'planter' ? 'selected' : '' }}>Planter</option>
                                            <option value="cultivator" {{ old('type') == 'cultivator' ? 'selected' : '' }}>Cultivator</option>
                                            <option value="sprayer" {{ old('type') == 'sprayer' ? 'selected' : '' }}>Sprayer</option>
                                            <option value="mower" {{ old('type') == 'mower' ? 'selected' : '' }}>Mower</option>
                                            <option value="disc" {{ old('type') == 'disc' ? 'selected' : '' }}>Disc</option>
                                            <option value="plow" {{ old('type') == 'plow' ? 'selected' : '' }}>Plow</option>
                                            <option value="seeder" {{ old('type') == 'seeder' ? 'selected' : '' }}>Seeder</option>
                                            <option value="spreader" {{ old('type') == 'spreader' ? 'selected' : '' }}>Spreader</option>
                                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="manufacturer" class="form-label">Manufacturer</label>
                                        <input type="text" class="form-control @error('manufacturer') is-invalid @enderror" 
                                               id="manufacturer" name="manufacturer" value="{{ old('manufacturer') }}" 
                                               placeholder="e.g., John Deere, Massey Ferguson">
                                        @error('manufacturer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="model" class="form-label">Model</label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                               id="model" name="model" value="{{ old('model') }}" 
                                               placeholder="e.g., 5055E, MF 240">
                                        @error('model')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="serial_number" class="form-label">Serial Number</label>
                                        <input type="text" class="form-control @error('serial_number') is-invalid @enderror" 
                                               id="serial_number" name="serial_number" value="{{ old('serial_number') }}" 
                                               placeholder="Equipment serial number">
                                        @error('serial_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="year" class="form-label">Year of Manufacture</label>
                                        <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                               id="year" name="year" value="{{ old('year') }}" 
                                               min="1950" max="{{ date('Y') + 1 }}" 
                                               placeholder="e.g., {{ date('Y') }}">
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status and Operation -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-header bg-success bg-opacity-10 border-0">
                                <h6 class="mb-0 text-success">
                                    <i class="fas fa-cogs me-2"></i>Status & Operation
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="status" class="form-label">Current Status</label>
                                        <select class="form-select @error('status') is-invalid @enderror" 
                                                id="status" name="status">
                                            <option value="operational" {{ old('status', 'operational') == 'operational' ? 'selected' : '' }}>Operational</option>
                                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                            <option value="broken" {{ old('status') == 'broken' ? 'selected' : '' }}>Broken</option>
                                            <option value="retired" {{ old('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="usage_hours" class="form-label">Current Usage Hours</label>
                                        <input type="number" step="0.1" class="form-control @error('usage_hours') is-invalid @enderror" 
                                               id="usage_hours" name="usage_hours" value="{{ old('usage_hours', 0) }}" 
                                               min="0" placeholder="0">
                                        @error('usage_hours')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="fuel_type" class="form-label">Fuel Type</label>
                                        <select class="form-select @error('fuel_type') is-invalid @enderror" 
                                                id="fuel_type" name="fuel_type">
                                            <option value="">Select Fuel Type</option>
                                            <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                            <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                            <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                            <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                            <option value="none" {{ old('fuel_type') == 'none' ? 'selected' : '' }}>No Fuel (Manual)</option>
                                        </select>
                                        @error('fuel_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3" id="powerSpecsRow">
                                    <div class="col-md-6">
                                        <label for="power_rating" class="form-label">Power Rating</label>
                                        <div class="input-group">
                                            <input type="number" step="0.1" class="form-control @error('power_rating') is-invalid @enderror" 
                                                   id="power_rating" name="power_rating" value="{{ old('power_rating') }}" 
                                                   placeholder="e.g., 55">
                                            <span class="input-group-text">HP</span>
                                        </div>
                                        @error('power_rating')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="engine_capacity" class="form-label">Engine Capacity</label>
                                        <div class="input-group">
                                            <input type="number" step="0.1" class="form-control @error('engine_capacity') is-invalid @enderror" 
                                                   id="engine_capacity" name="engine_capacity" value="{{ old('engine_capacity') }}" 
                                                   placeholder="e.g., 2.9">
                                            <span class="input-group-text">L</span>
                                        </div>
                                        @error('engine_capacity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Information -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-header bg-warning bg-opacity-10 border-0">
                                <h6 class="mb-0 text-warning">
                                    <i class="fas fa-money-bill me-2"></i>Financial Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="purchase_price" class="form-label">Purchase Price</label>
                                        <div class="input-group">
                                            <span class="input-group-text">KSh</span>
                                            <input type="number" step="0.01" class="form-control @error('purchase_price') is-invalid @enderror" 
                                                   id="purchase_price" name="purchase_price" value="{{ old('purchase_price') }}" 
                                                   placeholder="0.00">
                                        </div>
                                        @error('purchase_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="purchase_date" class="form-label">Purchase Date</label>
                                        <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                               id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}">
                                        @error('purchase_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="current_value" class="form-label">Current Market Value</label>
                                        <div class="input-group">
                                            <span class="input-group-text">KSh</span>
                                            <input type="number" step="0.01" class="form-control @error('current_value') is-invalid @enderror" 
                                                   id="current_value" name="current_value" value="{{ old('current_value') }}" 
                                                   placeholder="0.00">
                                        </div>
                                        @error('current_value')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="depreciation_rate" class="form-label">Annual Depreciation Rate</label>
                                        <div class="input-group">
                                            <input type="number" step="0.1" class="form-control @error('depreciation_rate') is-invalid @enderror" 
                                                   id="depreciation_rate" name="depreciation_rate" value="{{ old('depreciation_rate') }}" 
                                                   placeholder="10" min="0" max="100">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        @error('depreciation_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Information -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-header bg-info bg-opacity-10 border-0">
                                <h6 class="mb-0 text-info">
                                    <i class="fas fa-wrench me-2"></i>Maintenance Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="last_maintenance_date" class="form-label">Last Maintenance Date</label>
                                        <input type="date" class="form-control @error('last_maintenance_date') is-invalid @enderror" 
                                               id="last_maintenance_date" name="last_maintenance_date" value="{{ old('last_maintenance_date') }}">
                                        @error('last_maintenance_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="next_maintenance_date" class="form-label">Next Maintenance Due</label>
                                        <input type="date" class="form-control @error('next_maintenance_date') is-invalid @enderror" 
                                               id="next_maintenance_date" name="next_maintenance_date" value="{{ old('next_maintenance_date') }}">
                                        @error('next_maintenance_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="maintenance_interval_hours" class="form-label">Maintenance Interval (Hours)</label>
                                        <input type="number" class="form-control @error('maintenance_interval_hours') is-invalid @enderror" 
                                               id="maintenance_interval_hours" name="maintenance_interval_hours" 
                                               value="{{ old('maintenance_interval_hours', 100) }}" min="1" placeholder="100">
                                        @error('maintenance_interval_hours')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="warranty_expiry" class="form-label">Warranty Expiry Date</label>
                                        <input type="date" class="form-control @error('warranty_expiry') is-invalid @enderror" 
                                               id="warranty_expiry" name="warranty_expiry" value="{{ old('warranty_expiry') }}">
                                        @error('warranty_expiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Location & Assignment -->
                        <div class="card border-0 bg-light mb-4">
                            <div class="card-header bg-secondary bg-opacity-10 border-0">
                                <h6 class="mb-0 text-secondary">
                                    <i class="fas fa-map-marker-alt me-2"></i>Location & Assignment
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="current_location" class="form-label">Current Location</label>
                                        <input type="text" class="form-control @error('current_location') is-invalid @enderror" 
                                               id="current_location" name="current_location" value="{{ old('current_location') }}" 
                                               placeholder="e.g., Main Barn, Field A, Workshop">
                                        @error('current_location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="assigned_operator" class="form-label">Assigned Operator</label>
                                        <select class="form-select @error('assigned_operator') is-invalid @enderror" 
                                                id="assigned_operator" name="assigned_operator">
                                            <option value="">Select Operator</option>
                                            @if(isset($employees))
                                                @foreach($employees as $employee)
                                                    <option value="{{ $employee->id }}" {{ old('assigned_operator') == $employee->id ? 'selected' : '' }}>
                                                        {{ $employee->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('assigned_operator')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description & Notes</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Additional details about the equipment, special instructions, or notes...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Equipment Photo -->
                        <div class="mb-4">
                            <label for="photo" class="form-label">Equipment Photo</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept="image/*" onchange="previewImage()">
                            <div class="form-text">Upload a photo of the equipment (Max: 2MB, Formats: JPG, PNG, GIF)</div>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Equipment
                            </button>
                            <button type="submit" name="save_and_add_another" value="1" class="btn btn-outline-primary">
                                <i class="fas fa-plus me-2"></i>Save & Add Another
                            </button>
                            <a href="{{ route('field-equipment.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Equipment Preview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-eye me-2"></i>Equipment Preview
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div id="equipmentIcon" class="mb-3">
                        <div class="bg-primary bg-opacity-10 p-4 rounded d-inline-block">
                            <i class="fas fa-tools text-primary fa-3x" id="typeIcon"></i>
                        </div>
                    </div>
                    <h5 id="previewName" class="text-muted">Equipment Name</h5>
                    <p id="previewType" class="text-muted small">Select equipment type</p>
                    
                    <div id="photoPreview" class="mt-3" style="display: none;">
                        <img id="previewImg" src="" alt="Equipment Photo" 
                             class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>
            </div>

            <!-- Quick Guide -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info bg-opacity-10">
                    <h6 class="mb-0 text-info">
                        <i class="fas fa-lightbulb me-2"></i>Quick Tips
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Use descriptive names for easy identification</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Record serial numbers for warranty claims</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Set maintenance intervals to prevent breakdowns</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Upload photos for visual identification</small>
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Assign operators for accountability</small>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Equipment Categories -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-list me-2"></i>Equipment Categories
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('tractor')">
                                <i class="fas fa-tractor fa-2x text-primary mb-2"></i>
                                <div class="small">Tractors</div>
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('harvester')">
                                <i class="fas fa-cut fa-2x text-success mb-2"></i>
                                <div class="small">Harvesters</div>
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('planter')">
                                <i class="fas fa-seedling fa-2x text-warning mb-2"></i>
                                <div class="small">Planters</div>
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('cultivator')">
                                <i class="fas fa-tools fa-2x text-info mb-2"></i>
                                <div class="small">Cultivators</div>
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('sprayer')">
                                <i class="fas fa-spray-can fa-2x text-danger mb-2"></i>
                                <div class="small">Sprayers</div>
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="equipment-type-btn" onclick="selectType('mower')">
                                <i class="fas fa-cut fa-2x text-secondary mb-2"></i>
                                <div class="small">Mowers</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateTypeIcon() {
    const typeSelect = document.getElementById('type');
    const selectedType = typeSelect.value;
    const typeIcon = document.getElementById('typeIcon');
    const previewType = document.getElementById('previewType');
    
    const iconMap = {
        'tractor': 'fas fa-tractor',
        'harvester': 'fas fa-cut',
        'planter': 'fas fa-seedling',
        'cultivator': 'fas fa-tools',
        'sprayer': 'fas fa-spray-can',
        'mower': 'fas fa-cut',
        'disc': 'fas fa-compact-disc',
        'plow': 'fas fa-tools',
        'seeder': 'fas fa-seedling',
        'spreader': 'fas fa-fan',
        'other': 'fas fa-cogs'
    };
    
    if (selectedType && iconMap[selectedType]) {
        typeIcon.className = iconMap[selectedType] + ' text-primary fa-3x';
        previewType.textContent = typeSelect.options[typeSelect.selectedIndex].text;
    } else {
        typeIcon.className = 'fas fa-tools text-primary fa-3x';
        previewType.textContent = 'Select equipment type';
    }
    
    // Hide/show power specs based on equipment type
    const powerRow = document.getElementById('powerSpecsRow');
    const manualTypes = ['disc', 'plow', 'spreader'];
    const fuelSelect = document.getElementById('fuel_type');
    
    if (manualTypes.includes(selectedType)) {
        powerRow.style.display = 'none';
        fuelSelect.value = 'none';
    } else {
        powerRow.style.display = 'flex';
        if (fuelSelect.value === 'none' && selectedType) {
            fuelSelect.value = 'diesel'; // Default for powered equipment
        }
    }
}

function selectType(type) {
    document.getElementById('type').value = type;
    updateTypeIcon();
}

function previewImage() {
    const input = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    const previewImg = document.getElementById('previewImg');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Update preview as user types
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const previewName = document.getElementById('previewName');
    
    nameInput.addEventListener('input', function() {
        previewName.textContent = this.value || 'Equipment Name';
    });
    
    // Auto-calculate next maintenance date
    const lastMaintenanceInput = document.getElementById('last_maintenance_date');
    const nextMaintenanceInput = document.getElementById('next_maintenance_date');
    const intervalInput = document.getElementById('maintenance_interval_hours');
    
    function calculateNextMaintenance() {
        if (lastMaintenanceInput.value && intervalInput.value) {
            const lastDate = new Date(lastMaintenanceInput.value);
            const intervalDays = Math.ceil(parseInt(intervalInput.value) / 8); // Assuming 8 hours per day
            const nextDate = new Date(lastDate.getTime() + (intervalDays * 24 * 60 * 60 * 1000));
            nextMaintenanceInput.value = nextDate.toISOString().split('T')[0];
        }
    }
    
    lastMaintenanceInput.addEventListener('change', calculateNextMaintenance);
    intervalInput.addEventListener('input', calculateNextMaintenance);
    
    // Auto-populate current value based on purchase price if empty
    const purchasePriceInput = document.getElementById('purchase_price');
    const currentValueInput = document.getElementById('current_value');
    const depreciationRateInput = document.getElementById('depreciation_rate');
    const purchaseDateInput = document.getElementById('purchase_date');
    
    function calculateCurrentValue() {
        if (purchasePriceInput.value && depreciationRateInput.value && purchaseDateInput.value && !currentValueInput.value) {
            const purchasePrice = parseFloat(purchasePriceInput.value);
            const depreciationRate = parseFloat(depreciationRateInput.value) / 100;
            const purchaseDate = new Date(purchaseDateInput.value);
            const currentDate = new Date();
            const yearsOld = (currentDate - purchaseDate) / (365.25 * 24 * 60 * 60 * 1000);
            
            const currentValue = purchasePrice * Math.pow(1 - depreciationRate, yearsOld);
            currentValueInput.value = Math.max(0, currentValue).toFixed(2);
        }
    }
    
    purchasePriceInput.addEventListener('input', calculateCurrentValue);
    depreciationRateInput.addEventListener('input', calculateCurrentValue);
    purchaseDateInput.addEventListener('change', calculateCurrentValue);
});
</script>
@endpush

@push('styles')
<style>
.equipment-type-btn {
    cursor: pointer;
    padding: 1rem;
    border-radius: 8px;
    transition: all 0.2s ease;
    border: 2px solid transparent;
}

.equipment-type-btn:hover {
    background-color: rgba(0, 123, 255, 0.1);
    border-color: #007bff;
    transform: translateY(-2px);
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.input-group .form-control {
    border-radius: 0.375rem 0 0 0.375rem;
}

.input-group-text {
    border-radius: 0 0.375rem 0.375rem 0;
}

@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .equipment-type-btn {
        padding: 0.5rem;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush
@endsection
