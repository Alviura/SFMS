@extends('layouts.dashboard')

@section('title', 'Add New Vehicle')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-plus mr-2"></i>Add New Vehicle</h1>
            <p class="text-muted mb-0">Register new vehicles for farm operations and comprehensive fleet management</p>
        </div>
        <div>
            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Vehicles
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
                    <span class="info-box-text">Fleet Size</span>
                    <span class="info-box-number">{{ $totalVehicles ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-car"></i> Active vehicles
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
                    <span class="info-box-text">Operational</span>
                    <span class="info-box-number">{{ $operationalVehicles ?? 7 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Ready for use
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-wrench"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Maintenance</span>
                    <span class="info-box-number">{{ $maintenanceVehicles ?? 1 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 12%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-tools"></i> Under service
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
                    <span class="info-box-text">Registration Date</span>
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
                    <form action="{{ route('vehicles.store') }}" method="POST" id="vehicleForm">
                        @csrf
                        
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
                                               id="registration_number" name="registration_number" value="{{ old('registration_number') }}" required 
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
                                            <option value="car" {{ old('type') == 'car' ? 'selected' : '' }}>Car</option>
                                            <option value="motorbike" {{ old('type') == 'motorbike' ? 'selected' : '' }}>Motorbike</option>
                                            <option value="truck" {{ old('type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                            <option value="van" {{ old('type') == 'van' ? 'selected' : '' }}>Van</option>
                                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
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
                                               id="make" name="make" value="{{ old('make') }}" required 
                                               placeholder="e.g., Toyota, Isuzu, Mercedes">
                                        @error('make')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                               id="model" name="model" value="{{ old('model') }}" required 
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
                                               id="year" name="year" value="{{ old('year') }}" required
                                               min="1950" max="{{ date('Y') + 1 }}" 
                                               placeholder="e.g., {{ date('Y') }}">
                                        @error('year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="capacity" class="form-label">Load Capacity (kg)</label>
                                        <input type="number" step="0.1" class="form-control @error('capacity') is-invalid @enderror" 
                                               id="capacity" name="capacity" value="{{ old('capacity') }}" 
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
                                                   id="purchase_cost" name="purchase_cost" value="{{ old('purchase_cost') }}" 
                                                   placeholder="0.00" min="0">
                                        </div>
                                        @error('purchase_cost')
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
                                                    <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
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
                                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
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
                                               id="insurance_expiry" name="insurance_expiry" value="{{ old('insurance_expiry') }}">
                                        @error('insurance_expiry')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inspection_expiry" class="form-label">Inspection Certificate Expiry</label>
                                        <input type="date" class="form-control @error('inspection_expiry') is-invalid @enderror" 
                                               id="inspection_expiry" name="inspection_expiry" value="{{ old('inspection_expiry') }}">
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
                                      placeholder="Additional details about the vehicle, special features, or notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>Register Vehicle
                            </button>
                            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-lg">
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
                            <i class="fas fa-car text-primary fa-3x" id="typeIcon"></i>
                        </div>
                    </div>
                    <h5 id="previewRegistration">Vehicle Registration</h5>
                    <p id="previewDetails" class="text-muted small">Make Model • Type</p>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Registration Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="tips-info">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Accurate Registration</div>
                                <small class="text-muted">Ensure registration number is correct and valid</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Documentation</div>
                                <small class="text-muted">Keep insurance and inspection dates updated</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Driver Assignment</div>
                                <small class="text-muted">Assign vehicles to responsible drivers</small>
                            </div>
                        </div>
                    </div>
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
    const registration = document.getElementById('registration_number').value || 'Vehicle Registration';
    document.getElementById('previewRegistration').textContent = registration;
}

function updatePreviewDetails() {
    const make = document.getElementById('make').value || 'Make';
    const model = document.getElementById('model').value || 'Model';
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
