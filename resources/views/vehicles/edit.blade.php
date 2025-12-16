@extends('layouts.dashboard')

@section('title', 'Edit Vehicle')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Vehicle</h1>
            <p class="text-muted mb-0">Update vehicle information and maintain comprehensive fleet management records</p>
        </div>
        <div>
            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-secondary">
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

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-car"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vehicle Age</span>
                    <span class="info-box-number">{{ $vehicle->year ? date('Y') - $vehicle->year : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(((date('Y') - ($vehicle->year ?? date('Y'))) / 20) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $vehicle->year ? 'years old' : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $vehicle->is_active ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $vehicle->is_active ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $vehicle->is_active ? 'Active' : 'Inactive' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $vehicle->is_active ? 'success' : 'danger' }}" style="width: {{ $vehicle->is_active ? 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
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
                    <span class="info-box-text">Purchase Cost</span>
                    <span class="info-box-number">{{ $vehicle->purchase_cost ? number_format($vehicle->purchase_cost, 0) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($vehicle->purchase_cost ?? 0) / 1000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        KSh
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Load Capacity</span>
                    <span class="info-box-number">{{ $vehicle->capacity ? number_format($vehicle->capacity, 1) : '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($vehicle->capacity ?? 0) / 5000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $vehicle->capacity ? 'kg' : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Vehicle Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-car mr-1"></i>
                        Vehicle Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" id="vehicleForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle mr-2 text-info"></i>Basic Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="registration_number" class="form-label">Registration Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                                               id="registration_number" name="registration_number" value="{{ old('registration_number', $vehicle->registration_number) }}" required 
                                               placeholder="e.g., KAA 123B" style="text-transform: uppercase;">
                                        @error('registration_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                                        <select class="form-control @error('type') is-invalid @enderror" 
                                                id="type" name="type" required onchange="updateVehicleIcon()">
                                            <option value="">Select Vehicle Type</option>
                                            <option value="car" {{ old('type', $vehicle->type) == 'car' ? 'selected' : '' }}>Car</option>
                                            <option value="motorbike" {{ old('type', $vehicle->type) == 'motorbike' ? 'selected' : '' }}>Motorbike</option>
                                            <option value="truck" {{ old('type', $vehicle->type) == 'truck' ? 'selected' : '' }}>Truck</option>
                                            <option value="van" {{ old('type', $vehicle->type) == 'van' ? 'selected' : '' }}>Van</option>
                                            <option value="other" {{ old('type', $vehicle->type) == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="make" class="form-label">Make/Brand <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('make') is-invalid @enderror" 
                                               id="make" name="make" value="{{ old('make', $vehicle->make) }}" required 
                                               placeholder="e.g., Toyota, Isuzu, Mercedes">
                                        @error('make')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                               id="model" name="model" value="{{ old('model', $vehicle->model) }}" required 
                                               placeholder="e.g., Hilux, NQR, Sprinter">
                                        @error('model')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="year" class="form-label">Year of Manufacture <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                               id="year" name="year" value="{{ old('year', $vehicle->year) }}" required
                                               min="1950" max="{{ date('Y') + 1 }}" 
                                               placeholder="e.g., {{ date('Y') }}">
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="capacity" class="form-label">Load Capacity (kg)</label>
                                        <input type="number" step="0.1" class="form-control @error('capacity') is-invalid @enderror" 
                                               id="capacity" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" 
                                               placeholder="e.g., 1000" min="0">
                                        @error('capacity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Information -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-money-bill mr-2 text-warning"></i>Financial Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="purchase_cost" class="form-label">Purchase Cost</label>
                                        <div class="input-group">
                                            <span class="input-group-text">KSh</span>
                                            <input type="number" step="0.01" class="form-control @error('purchase_cost') is-invalid @enderror" 
                                                   id="purchase_cost" name="purchase_cost" value="{{ old('purchase_cost', $vehicle->purchase_cost) }}" 
                                                   placeholder="0.00" min="0">
                                        </div>
                                        @error('purchase_cost')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="purchase_date" class="form-label">Purchase Date</label>
                                        <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                               id="purchase_date" name="purchase_date" value="{{ old('purchase_date', $vehicle->purchase_date ? $vehicle->purchase_date->format('Y-m-d') : '') }}">
                                        @error('purchase_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assignment & Documentation -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-user mr-2 text-success"></i>Assignment & Documentation
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="employee_id" class="form-label">Assigned Driver</label>
                                        <select class="form-control @error('employee_id') is-invalid @enderror" 
                                                id="employee_id" name="employee_id">
                                            <option value="">Select Driver</option>
                                            @if(isset($employees))
                                                @foreach($employees as $employee)
                                                    <option value="{{ $employee->id }}" {{ old('employee_id', $vehicle->employee_id) == $employee->id ? 'selected' : '' }}>
                                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="is_active" class="form-label">Status</label>
                                        <select class="form-control @error('is_active') is-invalid @enderror" 
                                                id="is_active" name="is_active">
                                            <option value="1" {{ old('is_active', $vehicle->is_active) == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active', $vehicle->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="insurance_expiry" class="form-label">Insurance Expiry Date</label>
                                        <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                               id="insurance_expiry" name="insurance_expiry" value="{{ old('insurance_expiry', $vehicle->insurance_expiry ? $vehicle->insurance_expiry->format('Y-m-d') : '') }}">
                                        @error('insurance_expiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inspection_expiry" class="form-label">Inspection Certificate Expiry</label>
                                        <input type="date" class="form-control @error('inspection_expiry') is-invalid @enderror" 
                                               id="inspection_expiry" name="inspection_expiry" value="{{ old('inspection_expiry', $vehicle->inspection_expiry ? $vehicle->inspection_expiry->format('Y-m-d') : '') }}">
                                        @error('inspection_expiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">Notes & Additional Information</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="4" 
                                      placeholder="Additional details about the vehicle, special features, or notes...">{{ old('notes', $vehicle->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save mr-2"></i>Update Vehicle
                            </button>
                            <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Vehicle Preview -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-eye mr-1"></i>
                        Vehicle Preview
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div id="vehicleIcon" class="mb-3">
                        <div class="bg-primary bg-opacity-10 p-4 rounded d-inline-block">
                            @php
                                $iconMap = [
                                    'truck' => 'fas fa-truck',
                                    'car' => 'fas fa-car',
                                    'van' => 'fas fa-shuttle-van',
                                    'motorbike' => 'fas fa-motorcycle',
                                    'other' => 'fas fa-car-side'
                                ];
                                $icon = $iconMap[$vehicle->type] ?? 'fas fa-car';
                            @endphp
                            <i class="{{ $icon }} text-primary fa-3x" id="typeIcon"></i>
                        </div>
                    </div>
                    <h5 id="previewRegistration">{{ $vehicle->registration_number }}</h5>
                    <p id="previewDetails" class="text-muted small">{{ $vehicle->make }} {{ $vehicle->model }} • {{ ucfirst($vehicle->type) }}</p>
                </div>
            </div>

            <!-- Current Vehicle Info -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Current Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Make & Model:</span>
                        <span class="font-weight-bold">{{ $vehicle->make }} {{ $vehicle->model }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Vehicle Type:</span>
                        <span class="font-weight-bold">{{ ucfirst($vehicle->type) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            @if($vehicle->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </span>
                    </div>
                    @if($vehicle->year)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Year:</span>
                        <span>{{ $vehicle->year }}</span>
                    </div>
                    @endif
                    @if($vehicle->capacity)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Load Capacity:</span>
                        <span class="text-info font-weight-bold">{{ $vehicle->capacity }} kg</span>
                    </div>
                    @endif
                    @if($vehicle->purchase_cost)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Cost:</span>
                        <span>KSh {{ number_format($vehicle->purchase_cost, 2) }}</span>
                    </div>
                    @endif
                    @if($vehicle->employee)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Driver:</span>
                        <span class="text-primary font-weight-bold">{{ $vehicle->employee->first_name }} {{ $vehicle->employee->last_name }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Update Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Update Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Keep Information Updated</div>
                                <small class="text-muted">Regular updates ensure accurate fleet management</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Document Expiry</div>
                                <small class="text-muted">Monitor insurance and inspection dates</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Status Management</div>
                                <small class="text-muted">Update status based on current condition</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Danger Zone
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this vehicle? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-trash mr-2"></i>Delete Vehicle
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.card.border-success {
    border: 2px solid #28a745 !important;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

#registration_number {
    text-transform: uppercase;
}

.tips-info {
    font-size: 0.9rem;
}

#previewRegistration {
    font-size: 1.2rem;
    font-weight: bold;
}

#previewDetails {
    color: #6c757d;
}

.info-box-number {
    font-weight: bold;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-format registration number
    $('#registration_number').on('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9\s]/g, '');
        updatePreviewRegistration();
    });
    
    // Update preview as user types
    $('#make, #model').on('input', updatePreviewDetails);
    
    // Initialize vehicle icon
    updateVehicleIcon();
});

function updateVehicleIcon() {
    const typeSelect = document.getElementById('type');
    const selectedType = typeSelect.value;
    const typeIcon = document.getElementById('typeIcon');
    
    const iconMap = {
        'truck': 'fas fa-truck',
        'car': 'fas fa-car',
        'van': 'fas fa-shuttle-van',
        'motorbike': 'fas fa-motorcycle',
        'other': 'fas fa-car-side'
    };
    
    if (selectedType && iconMap[selectedType]) {
        typeIcon.className = iconMap[selectedType] + ' text-primary fa-3x';
    }
    
    updatePreviewDetails();
}

function updatePreviewRegistration() {
    const registration = document.getElementById('registration_number').value || '{{ $vehicle->registration_number }}';
    document.getElementById('previewRegistration').textContent = registration;
}

function updatePreviewDetails() {
    const make = document.getElementById('make').value || '{{ $vehicle->make }}';
    const model = document.getElementById('model').value || '{{ $vehicle->model }}';
    const type = document.getElementById('type');
    const typeText = type.options[type.selectedIndex].text || 'Type';
    
    document.getElementById('previewDetails').textContent = `${make} ${model} • ${typeText}`;
}

// Form validation
document.getElementById('vehicleForm').addEventListener('submit', function(e) {
    var requiredFields = ['registration_number', 'type', 'make', 'model', 'year'];
    var isValid = true;
    var errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        var field = document.getElementById(fieldId);
        if (!field.value) {
            var label = field.previousElementSibling ? field.previousElementSibling.textContent.replace('*', '').trim() : fieldId;
            errorMessages.push('Please fill in ' + label);
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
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
