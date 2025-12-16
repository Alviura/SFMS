@extends('layouts.dashboard')

@section('title', 'Create New Poultry Farm')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>Create New Poultry Farm</h1>
            <p class="text-muted mb-0">Register a new poultry farm facility with comprehensive details for effective farm management</p>
        </div>
        <div>
            <a href="{{ route('poultry.farms.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Farms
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
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Farms</span>
                    <span class="info-box-number">{{ $totalFarms ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Active operations
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-home"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Houses</span>
                    <span class="info-box-number">{{ $totalHouses ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-building"></i> Across all farms
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Capacity</span>
                    <span class="info-box-number">{{ number_format($totalCapacity ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-chart-pie"></i> Birds capacity
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-percentage"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Utilization</span>
                    <span class="info-box-number">{{ number_format($avgUtilization ?? 0, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $avgUtilization ?? 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Current rate
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Farm Registration Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Farm Registration Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.farms.store') }}" method="POST" enctype="multipart/form-data" id="farmForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-warehouse mr-1"></i>Farm Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g., Main Poultry Farm" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Descriptive name for the farm</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="code"><i class="fas fa-barcode mr-1"></i>Farm Code <span class="text-danger">*</span></label>
                                    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="e.g., FARM-001" required>
                                    @error('code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Unique identifier for this farm</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_type"><i class="fas fa-tag mr-1"></i>Farm Type <span class="text-danger">*</span></label>
                                    <select name="farm_type" id="farm_type" class="form-control select2 @error('farm_type') is-invalid @enderror" required>
                                        <option value="">Select Farm Type</option>
                                        <option value="broiler" {{ old('farm_type') == 'broiler' ? 'selected' : '' }}>Broiler (Meat Production)</option>
                                        <option value="layer" {{ old('farm_type') == 'layer' ? 'selected' : '' }}>Layer (Egg Production)</option>
                                        <option value="mixed" {{ old('farm_type') == 'mixed' ? 'selected' : '' }}>Mixed (Broiler & Layer)</option>
                                    </select>
                                    @error('farm_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="established_date"><i class="fas fa-calendar-alt mr-1"></i>Established Date</label>
                                    <input type="date" name="established_date" id="established_date" class="form-control @error('established_date') is-invalid @enderror" value="{{ old('established_date') }}">
                                    @error('established_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">When was the farm established</small>
                                </div>
                            </div>
                        </div>

                        <!-- Location Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-map-marked-alt mr-2"></i>Location Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Location Address <span class="text-danger">*</span></label>
                                    <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="e.g., Kiambu, Kenya" required>
                                    @error('location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Physical address of the farm</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="latitude"><i class="fas fa-globe mr-1"></i>Latitude</label>
                                    <input type="number" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude') }}" step="0.000001" min="-90" max="90" placeholder="e.g., -1.2921">
                                    @error('latitude')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">GPS latitude coordinate</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="longitude"><i class="fas fa-globe mr-1"></i>Longitude</label>
                                    <input type="number" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude') }}" step="0.000001" min="-180" max="180" placeholder="e.g., 36.8219">
                                    @error('longitude')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">GPS longitude coordinate</small>
                                </div>
                            </div>
                        </div>

                        <!-- Capacity and Operations -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-chart-bar mr-2"></i>Capacity and Operations</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_capacity"><i class="fas fa-layer-group mr-1"></i>Total Capacity (Birds) <span class="text-danger">*</span></label>
                                    <input type="number" name="total_capacity" id="total_capacity" class="form-control @error('total_capacity') is-invalid @enderror" value="{{ old('total_capacity') }}" min="1" placeholder="e.g., 10000" required>
                                    @error('total_capacity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Maximum number of birds the farm can hold</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Operational Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Management Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-users-cog mr-2"></i>Management Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="manager_id"><i class="fas fa-user-tie mr-1"></i>Farm Manager</label>
                                    <select name="manager_id" id="manager_id" class="form-control select2 @error('manager_id') is-invalid @enderror">
                                        <option value="">Select Manager</option>
                                        @foreach($managers ?? [] as $manager)
                                            <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                                {{ $manager->name }} - {{ $manager->position ?? 'Employee' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('manager_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Assign an employee as farm manager</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_person"><i class="fas fa-user mr-1"></i>Contact Person</label>
                                    <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person') }}" placeholder="e.g., John Doe">
                                    @error('contact_person')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Primary contact person name</small>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-address-book mr-2"></i>Contact Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone"><i class="fas fa-phone mr-1"></i>Phone Number</label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="e.g., +254712345678">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Farm contact phone number</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope mr-1"></i>Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="e.g., farm@example.com">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Farm contact email address</small>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-file-alt mr-2"></i>Additional Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-sticky-note mr-1"></i>Farm Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Detailed description of the farm, its facilities, and operations">{{ old('description') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Provide additional details about the farm</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Create Farm
                                        </button>
                                        <a href="{{ route('poultry.farms.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Farm Setup Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Farm Setup Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="farm-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-map-marked-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Location Selection</div>
                                <small class="text-muted">Choose accessible location with good infrastructure</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-warehouse text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Facility Planning</div>
                                <small class="text-muted">Ensure adequate space and proper ventilation</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Biosecurity</div>
                                <small class="text-muted">Implement strict biosecurity measures</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Staffing</div>
                                <small class="text-muted">Hire experienced and trained personnel</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-file-contract text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Compliance</div>
                                <small class="text-muted">Obtain necessary permits and licenses</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Farm Management Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Farm Management Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="farm-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Best Practices</h6>
                            <ul class="mb-0 pl-3">
                                <li>Maintain detailed records of all operations</li>
                                <li>Implement regular health monitoring programs</li>
                                <li>Ensure proper feed storage and management</li>
                                <li>Schedule routine maintenance of facilities</li>
                                <li>Monitor environmental conditions daily</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-star mr-2"></i>Success Factors</h6>
                            <ul class="mb-0 pl-3">
                                <li>Proper farm location and layout design</li>
                                <li>Quality chicks from reliable sources</li>
                                <li>Nutritious feed and clean water supply</li>
                                <li>Effective disease prevention strategies</li>
                                <li>Trained and motivated workforce</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Common Challenges</h6>
                            <ul class="mb-0 pl-3">
                                <li>Disease outbreaks and mortality</li>
                                <li>Feed cost fluctuations</li>
                                <li>Market price volatility</li>
                                <li>Climate and weather variations</li>
                                <li>Labor management issues</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Farm Type Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Farm Type Info
                    </h3>
                </div>
                <div class="card-body">
                    <div class="farm-type-info">
                        <div class="mb-3 p-2 border-left border-primary" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-primary mb-1">
                                <i class="fas fa-drumstick-bite mr-1"></i>Broiler Farms
                            </div>
                            <small class="text-muted">
                                Focused on meat production. Typical cycle: 35-42 days. High growth rate birds.
                            </small>
                        </div>

                        <div class="mb-3 p-2 border-left border-warning" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-warning mb-1">
                                <i class="fas fa-egg mr-1"></i>Layer Farms
                            </div>
                            <small class="text-muted">
                                Focused on egg production. Production period: 72-80 weeks. Requires specialized management.
                            </small>
                        </div>

                        <div class="p-2 border-left border-success" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-success mb-1">
                                <i class="fas fa-sync-alt mr-1"></i>Mixed Farms
                            </div>
                            <small class="text-muted">
                                Both broiler and layer operations. Diversified income streams. Requires separate facilities.
                            </small>
                        </div>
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
.farm-guidelines, .farm-tips, .farm-type-info {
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

.select2-container {
    width: 100% !important;
}

h5 {
    color: #495057;
    font-weight: 600;
}

.border-left {
    background-color: #f8f9fa;
}

.info-box {
    min-height: 90px;
}

.progress {
    height: 3px;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Auto-generate farm code based on name if empty
    $('#name').on('blur', function() {
        let farmCode = $('#code').val();
        if (!farmCode) {
            let name = $(this).val();
            if (name) {
                // Generate code from first 3 letters + random 3 digits
                let prefix = name.substring(0, 3).toUpperCase().replace(/[^A-Z]/g, '');
                if (prefix.length < 3) prefix = 'FAR';
                let code = 'FARM-' + prefix + '-' + Math.floor(100 + Math.random() * 900);
                $('#code').val(code);
            }
        }
    });
    
    // Farm type change - provide suggestions
    $('#farm_type').on('change', function() {
        var farmType = $(this).val();
        var $capacityInput = $('#total_capacity');
        var $capacityGroup = $capacityInput.closest('.form-group');
        
        // Remove existing suggestions
        $capacityGroup.find('.capacity-suggestion').remove();
        
        if (farmType) {
            var suggestion = '';
            switch(farmType) {
                case 'broiler':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 capacity-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical broiler farm capacity: 5,000 - 50,000 birds</div>';
                    break;
                case 'layer':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 capacity-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical layer farm capacity: 3,000 - 30,000 birds</div>';
                    break;
                case 'mixed':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 capacity-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Mixed farms require separate facilities for each type</div>';
                    break;
            }
            $capacityGroup.append(suggestion);
        }
    });
    
    // Capacity validation
    $('#total_capacity').on('input', function() {
        var capacity = parseInt($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.capacity-alert').remove();
        
        if (!isNaN(capacity)) {
            if (capacity < 1000) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 capacity-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Small farm - consider economies of scale</div>');
            } else if (capacity > 100000) {
                $group.append('<div class="alert alert-info alert-sm mt-2 capacity-alert">' +
                    '<i class="fas fa-info-circle"></i> Large farm - ensure proper management structure</div>');
            }
        }
    });
    
    // Status change handling
    $('#status').on('change', function() {
        var status = $(this).val();
        var $select = $(this);
        
        $select.removeClass('border-success border-warning border-danger');
        
        switch(status) {
            case 'active':
                $select.addClass('border-success');
                break;
            case 'maintenance':
                $select.addClass('border-warning');
                break;
            case 'inactive':
                $select.addClass('border-danger');
                break;
        }
    });
    
    // GPS coordinates validation
    function validateCoordinates() {
        var lat = parseFloat($('#latitude').val());
        var lng = parseFloat($('#longitude').val());
        var $latGroup = $('#latitude').closest('.form-group');
        var $lngGroup = $('#longitude').closest('.form-group');
        
        $latGroup.find('.coord-alert').remove();
        $lngGroup.find('.coord-alert').remove();
        
        if (!isNaN(lat) && (lat < -90 || lat > 90)) {
            $latGroup.append('<div class="alert alert-danger alert-sm mt-2 coord-alert">' +
                '<i class="fas fa-times-circle"></i> Latitude must be between -90 and 90</div>');
        }
        
        if (!isNaN(lng) && (lng < -180 || lng > 180)) {
            $lngGroup.append('<div class="alert alert-danger alert-sm mt-2 coord-alert">' +
                '<i class="fas fa-times-circle"></i> Longitude must be between -180 and 180</div>');
        }
        
        // Kenya specific validation (optional warning)
        if (!isNaN(lat) && !isNaN(lng)) {
            if (lat < -5 || lat > 5 || lng < 33.5 || lng > 42) {
                $latGroup.append('<div class="alert alert-warning alert-sm mt-2 coord-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Coordinates appear to be outside Kenya</div>');
            }
        }
    }
    
    $('#latitude, #longitude').on('blur', validateCoordinates);
    
    // Phone number formatting
    $('#phone').on('blur', function() {
        var phone = $(this).val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.phone-alert').remove();
        
        if (phone && !phone.match(/^\+?[0-9]{10,15}$/)) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 phone-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Please enter a valid phone number</div>');
        }
    });
    
    // Email validation
    $('#email').on('blur', function() {
        var email = $(this).val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.email-alert').remove();
        
        if (email && !email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 email-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Please enter a valid email address</div>');
        }
    });
    
    // Established date validation
    $('#established_date').on('change', function() {
        var estDate = new Date($(this).val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.date-alert').remove();
        
        if (estDate > today) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 date-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Established date cannot be in the future</div>');
        }
        
        var yearAgo = new Date();
        yearAgo.setFullYear(yearAgo.getFullYear() - 100);
        
        if (estDate < yearAgo) {
            $group.append('<div class="alert alert-info alert-sm mt-2 date-alert">' +
                '<i class="fas fa-info-circle"></i> Please verify this date is correct</div>');
        }
    });
    
    // Form validation
    $('#farmForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = {
            'name': 'Farm Name',
            'code': 'Farm Code',
            'location': 'Location',
            'total_capacity': 'Total Capacity',
            'farm_type': 'Farm Type',
            'status': 'Status'
        };
        
        $.each(requiredFields, function(field, label) {
            if (!$('#' + field).val()) {
                errorMessages.push(label + ' is required');
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate capacity
        var capacity = parseInt($('#total_capacity').val());
        if (!isNaN(capacity) && capacity < 1) {
            errorMessages.push('Total capacity must be at least 1');
            $('#total_capacity').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate coordinates if provided
        var lat = $('#latitude').val();
        var lng = $('#longitude').val();
        
        if (lat && (parseFloat(lat) < -90 || parseFloat(lat) > 90)) {
            errorMessages.push('Invalid latitude value');
            $('#latitude').addClass('is-invalid');
            isValid = false;
        }
        
        if (lng && (parseFloat(lng) < -180 || parseFloat(lng) > 180)) {
            errorMessages.push('Invalid longitude value');
            $('#longitude').addClass('is-invalid');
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
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
    
    // Initialize status color on page load
    $('#status').trigger('change');
});
</script>
@stop
