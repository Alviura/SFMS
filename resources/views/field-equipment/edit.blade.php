@extends('layouts.responsive-dashboard')

@section('title', 'Edit Equipment')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Edit Equipment</h2>
            <p class="text-muted mb-0">Update machinery and equipment information</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('field-equipment.show', $equipment) }}" class="btn btn-outline-info">
                <i class="fas fa-eye me-2"></i>View Details
            </a>
            <a href="{{ route('field-equipment.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Equipment
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('field-equipment.update', $equipment) }}" method="POST" id="equipmentForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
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
                                               id="name" name="name" value="{{ old('name', $equipment->name) }}" required 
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
                                            <option value="tractor" {{ old('type', $equipment->type) == 'tractor' ? 'selected' : '' }}>Tractor</option>
                                            <option value="harvester" {{ old('type', $equipment->type) == 'harvester' ? 'selected' : '' }}>Harvester</option>
                                            <option value="planter" {{ old('type', $equipment->type) == 'planter' ? 'selected' : '' }}>Planter</option>
                                            <option value="cultivator" {{ old('type', $equipment->type) == 'cultivator' ? 'selected' : '' }}>Cultivator</option>
                                            <option value="sprayer" {{ old('type', $equipment->type) == 'sprayer' ? 'selected' : '' }}>Sprayer</option>
                                            <option value="mower" {{ old('type', $equipment->type) == 'mower' ? 'selected' : '' }}>Mower</option>
                                            <option value="disc" {{ old('type', $equipment->type) == 'disc' ? 'selected' : '' }}>Disc</option>
                                            <option value="plow" {{ old('type', $equipment->type) == 'plow' ? 'selected' : '' }}>Plow</option>
                                            <option value="seeder" {{ old('type', $equipment->type) == 'seeder' ? 'selected' : '' }}>Seeder</option>
                                            <option value="spreader" {{ old('type', $equipment->type) == 'spreader' ? 'selected' : '' }}>Spreader</option>
                                            <option value="other" {{ old('type', $equipment->type) == 'other' ? 'selected' : '' }}>Other</option>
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
                                               id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $equipment->manufacturer) }}" 
                                               placeholder="e.g., John Deere, Massey Ferguson">
                                        @error('manufacturer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="model" class="form-label">Model</label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                               id="model" name="model" value="{{ old('model', $equipment->model) }}" 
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
                                               id="serial_number" name="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}" 
                                               placeholder="Equipment serial number">
                                        @error('serial_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="year" class="form-label">Year of Manufacture</label>
                                        <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                               id="year" name="year" value="{{ old('year', $equipment->year) }}" 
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
                                            <option value="operational" {{ old('status', $equipment->status) == 'operational' ? 'selected' : '' }}>Operational</option>
                                            <option value="maintenance" {{ old('status', $equipment->status) == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                            <option value="broken" {{ old('status', $equipment->status) == 'broken' ? 'selected' : '' }}>Broken</option>
                                            <option value="retired" {{ old('status', $equipment->status) == 'retired' ? 'selected' : '' }}>Retired</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="usage_hours" class="form-label">Current Usage Hours</label>
                                        <input type="number" step="0.1" class="form-control @error('usage_hours') is-invalid @enderror" 
                                               id="usage_hours" name="usage_hours" value="{{ old('usage_hours', $equipment->usage_hours) }}" 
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
                                            <option value="diesel" {{ old('fuel_type', $equipment->fuel_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                            <option value="petrol" {{ old('fuel_type', $equipment->fuel_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                            <option value="electric" {{ old('fuel_type', $equipment->fuel_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                                            <option value="hybrid" {{ old('fuel_type', $equipment->fuel_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                            <option value="none" {{ old('fuel_type', $equipment->fuel_type) == 'none' ? 'selected' : '' }}>No Fuel (Manual)</option>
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
                                                   id="power_rating" name="power_rating" value="{{ old('power_rating', $equipment->power_rating) }}" 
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
                                                   id="engine_capacity" name="engine_capacity" value="{{ old('engine_capacity', $equipment->engine_capacity) }}" 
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
                                                   id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $equipment->purchase_price) }}" 
                                                   placeholder="0.00">
                                        </div>
                                        @error('purchase_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="purchase_date" class="form-label">Purchase Date</label>
                                        <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                               id="purchase_date" name="purchase_date" 
                                               value="{{ old('purchase_date', $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '') }}">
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
                                                   id="current_value" name="current_value" value="{{ old('current_value', $equipment->current_value) }}" 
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
                                                   id="depreciation_rate" name="depreciation_rate" value="{{ old('depreciation_rate', $equipment->depreciation_rate) }}" 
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
                                               id="last_maintenance_date" name="last_maintenance_date" 
                                               value="{{ old('last_maintenance_date', $equipment->last_maintenance_date ? $equipment->last_maintenance_date->format('Y-m-d') : '') }}">
                                        @error('last_maintenance_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="next_maintenance_date" class="form-label">Next Maintenance Due</label>
                                        <input type="date" class="form-control @error('next_maintenance_date') is-invalid @enderror" 
                                               id="next_maintenance_date" name="next_maintenance_date" 
                                               value="{{ old('next_maintenance_date', $equipment->next_maintenance_date ? $equipment->next_maintenance_date->format('Y-m-d') : '') }}">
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
                                               value="{{ old('maintenance_interval_hours', $equipment->maintenance_interval_hours) }}" 
                                               min="1" placeholder="100">
                                        @error('maintenance_interval_hours')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="warranty_expiry" class="form-label">Warranty Expiry Date</label>
                                        <input type="date" class="form-control @error('warranty_expiry') is-invalid @enderror" 
                                               id="warranty_expiry" name="warranty_expiry" 
                                               value="{{ old('warranty_expiry', $equipment->warranty_expiry ? $equipment->warranty_expiry->format('Y-m-d') : '') }}">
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
                                               id="current_location" name="current_location" value="{{ old('current_location', $equipment->current_location) }}" 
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
                                                    <option value="{{ $employee->id }}" {{ old('assigned_operator', $equipment->assigned_operator) == $employee->id ? 'selected' : '' }}>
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
                                      placeholder="Additional details about the equipment, special instructions, or notes...">{{ old('description', $equipment->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Equipment Photo -->
                        <div class="mb-4">
                            <label for="photo" class="form-label">Equipment Photo</label>
                            @if($equipment->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $equipment->photo) }}" alt="{{ $equipment->name }}" 
                                         class="img-thumbnail" style="max-width: 200px;">
                                    <div class="small text-muted">Current photo</div>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept="image/*" onchange="previewImage()">
                            <div class="form-text">Upload a new photo to replace the current one (Max: 2MB, Formats: JPG, PNG, GIF)</div>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="photoPreview" class="mt-2" style="display: none;">
                                <img id="previewImg" src="" alt="New Photo Preview" 
                                     class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Equipment
                            </button>
                            <a href="{{ route('field-equipment.show', $equipment) }}" class="btn btn-outline-info">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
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
                            @php
                                $iconMap = [
                                    'tractor' => 'fas fa-tractor',
                                    'harvester' => 'fas fa-cut',
                                    'planter' => 'fas fa-seedling',
                                    'cultivator' => 'fas fa-tools',
                                    'sprayer' => 'fas fa-spray-can',
                                    'mower' => 'fas fa-cut',
                                    'disc' => 'fas fa-compact-disc',
                                    'plow' => 'fas fa-tools',
                                    'seeder' => 'fas fa-seedling',
                                    'spreader' => 'fas fa-fan',
                                    'other' => 'fas fa-cogs'
                                ];
                                $icon = $iconMap[$equipment->type ?? 'other'] ?? 'fas fa-tools';
                            @endphp
                            <i class="{{ $icon }} text-primary fa-3x" id="typeIcon"></i>
                        </div>
                    </div>
                    <h5 id="previewName">{{ $equipment->name ?? 'Equipment Name' }}</h5>
                    <p id="previewType" class="text-muted small">{{ ucfirst($equipment->type ?? 'Select equipment type') }}</p>
                </div>
            </div>

            <!-- Equipment Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success bg-opacity-10">
                    <h6 class="mb-0 text-success">
                        <i class="fas fa-chart-bar me-2"></i>Current Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="h5 text-primary mb-1">{{ number_format($equipment->usage_hours ?? 0) }}</div>
                            <div class="small text-muted">Current Hours</div>
                        </div>
                        <div class="col-6">
                            <div class="h5 text-success mb-1">
                                @if($equipment->last_maintenance_date)
                                    {{ $equipment->last_maintenance_date->diffInDays(now()) }}
                                @else
                                    ∞
                                @endif
                            </div>
                            <div class="small text-muted">Days Since Maintenance</div>
                        </div>
                    </div>

                    @if($equipment->purchase_date)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Equipment Age</span>
                            <span class="fw-medium">{{ $equipment->purchase_date->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endif

                    @if($equipment->current_value && $equipment->purchase_price)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Current Value</span>
                            <span class="fw-medium">KSh {{ number_format($equipment->current_value, 2) }}</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Change History -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning bg-opacity-10">
                    <h6 class="mb-0 text-warning">
                        <i class="fas fa-history me-2"></i>Edit Notes
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Update equipment status after maintenance</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Record accurate usage hours for tracking</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Keep maintenance schedules up to date</small>
                        </li>
                        <li class="mb-0">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Update photos and documentation as needed</small>
                        </li>
                    </ul>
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
    }
    
    // Hide/show power specs based on equipment type
    const powerRow = document.getElementById('powerSpecsRow');
    const manualTypes = ['disc', 'plow', 'spreader'];
    const fuelSelect = document.getElementById('fuel_type');
    
    if (manualTypes.includes(selectedType)) {
        powerRow.style.display = 'none';
        if (!fuelSelect.value) {
            fuelSelect.value = 'none';
        }
    } else {
        powerRow.style.display = 'flex';
        if (fuelSelect.value === 'none' && selectedType) {
            fuelSelect.value = 'diesel'; // Default for powered equipment
        }
    }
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
    
    // Initialize type icon on page load
    updateTypeIcon();
});
</script>
@endpush

@push('styles')
<style>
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

.img-thumbnail {
    max-width: 100%;
    height: auto;
}

@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>
@endpush
@endsection
