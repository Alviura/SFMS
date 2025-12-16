@extends('layouts.dashboard')

@section('title', 'Add New Poultry House')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-home mr-2"></i>Add New Poultry House</h1>
            <p class="text-muted mb-0">Create a new poultry house facility with comprehensive infrastructure and equipment details</p>
        </div>
        <div>
            <a href="{{ route('poultry.houses.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Houses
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
                    <i class="fas fa-home"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Houses</span>
                    <span class="info-box-number">{{ $totalHouses ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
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
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Houses</span>
                    <span class="info-box-number">{{ $activeHouses ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-play-circle"></i> Operational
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
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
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
                    <span class="info-box-text">Avg Occupancy</span>
                    <span class="info-box-number">{{ number_format($avgOccupancy ?? 0, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $avgOccupancy ?? 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Utilization rate
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- House Registration Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        House Registration Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.houses.store') }}" method="POST" enctype="multipart/form-data" id="houseForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_id"><i class="fas fa-warehouse mr-1"></i>Farm <span class="text-danger">*</span></label>
                                    <select name="farm_id" id="farm_id" class="form-control select2 @error('farm_id') is-invalid @enderror" required>
                                        <option value="">Select Farm</option>
                                        @foreach($farms as $farm)
                                            <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->name }} - {{ $farm->location }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('farm_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Select the farm where this house is located</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-tag mr-1"></i>House Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g., Main Broiler House" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Descriptive name for the house</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="house_number"><i class="fas fa-barcode mr-1"></i>House Number <span class="text-danger">*</span></label>
                                    <input type="text" name="house_number" id="house_number" class="form-control @error('house_number') is-invalid @enderror" value="{{ old('house_number') }}" placeholder="e.g., H-001" required>
                                    @error('house_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Unique identifier within the farm</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="house_type"><i class="fas fa-feather-alt mr-1"></i>House Type <span class="text-danger">*</span></label>
                                    <select name="house_type" id="house_type" class="form-control select2 @error('house_type') is-invalid @enderror" required>
                                        <option value="">Select Type</option>
                                        <option value="broiler" {{ old('house_type') == 'broiler' ? 'selected' : '' }}>Broiler (Meat Production)</option>
                                        <option value="layer" {{ old('house_type') == 'layer' ? 'selected' : '' }}>Layer (Egg Production)</option>
                                        <option value="breeder" {{ old('house_type') == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                        <option value="chick" {{ old('house_type') == 'chick' ? 'selected' : '' }}>Chick/Brooding</option>
                                    </select>
                                    @error('house_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Operational Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                        <option value="under_construction" {{ old('status') == 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="capacity"><i class="fas fa-layer-group mr-1"></i>Bird Capacity <span class="text-danger">*</span></label>
                                    <input type="number" name="capacity" id="capacity" class="form-control @error('capacity') is-invalid @enderror" value="{{ old('capacity') }}" min="1" placeholder="e.g., 5000" required>
                                    @error('capacity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Maximum number of birds</small>
                                </div>
                            </div>
                        </div>

                        <!-- Dimensions -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-ruler-combined mr-2"></i>Dimensions & Area</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="length"><i class="fas fa-arrows-alt-h mr-1"></i>Length (meters)</label>
                                    <input type="number" name="length" id="length" class="form-control @error('length') is-invalid @enderror" value="{{ old('length') }}" step="0.01" min="0" placeholder="e.g., 100">
                                    @error('length')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">House length in meters</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="width"><i class="fas fa-arrows-alt-v mr-1"></i>Width (meters)</label>
                                    <input type="number" name="width" id="width" class="form-control @error('width') is-invalid @enderror" value="{{ old('width') }}" step="0.01" min="0" placeholder="e.g., 12">
                                    @error('width')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">House width in meters</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="height"><i class="fas fa-sort-amount-up mr-1"></i>Height (meters)</label>
                                    <input type="number" name="height" id="height" class="form-control @error('height') is-invalid @enderror" value="{{ old('height') }}" step="0.01" min="0" placeholder="e.g., 3">
                                    @error('height')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">House height in meters</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="floor_area_display"><i class="fas fa-square mr-1"></i>Floor Area</label>
                                    <input type="text" id="floor_area_display" class="form-control bg-light" readonly placeholder="Auto-calculated">
                                    <small class="form-text text-muted">Calculated from length × width</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="density_display"><i class="fas fa-percentage mr-1"></i>Stocking Density</label>
                                    <input type="text" id="density_display" class="form-control bg-light" readonly placeholder="Auto-calculated">
                                    <small class="form-text text-muted">Birds per square meter</small>
                                </div>
                            </div>
                        </div>

                        <!-- Equipment & Systems -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-cogs mr-2"></i>Equipment & Systems</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ventilation_type"><i class="fas fa-wind mr-1"></i>Ventilation Type</label>
                                    <select name="ventilation_type" id="ventilation_type" class="form-control @error('ventilation_type') is-invalid @enderror">
                                        <option value="">Select Type</option>
                                        <option value="natural" {{ old('ventilation_type') == 'natural' ? 'selected' : '' }}>Natural Ventilation</option>
                                        <option value="mechanical" {{ old('ventilation_type') == 'mechanical' ? 'selected' : '' }}>Mechanical Ventilation</option>
                                        <option value="mixed" {{ old('ventilation_type') == 'mixed' ? 'selected' : '' }}>Mixed (Natural & Mechanical)</option>
                                    </select>
                                    @error('ventilation_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lighting_system"><i class="fas fa-lightbulb mr-1"></i>Lighting System</label>
                                    <select name="lighting_system" id="lighting_system" class="form-control @error('lighting_system') is-invalid @enderror">
                                        <option value="">Select System</option>
                                        <option value="natural" {{ old('lighting_system') == 'natural' ? 'selected' : '' }}>Natural Light</option>
                                        <option value="artificial" {{ old('lighting_system') == 'artificial' ? 'selected' : '' }}>Artificial Light</option>
                                        <option value="mixed" {{ old('lighting_system') == 'mixed' ? 'selected' : '' }}>Mixed (Natural & Artificial)</option>
                                    </select>
                                    @error('lighting_system')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="flooring_type"><i class="fas fa-th-large mr-1"></i>Flooring Type</label>
                                    <select name="flooring_type" id="flooring_type" class="form-control @error('flooring_type') is-invalid @enderror">
                                        <option value="">Select Type</option>
                                        <option value="concrete" {{ old('flooring_type') == 'concrete' ? 'selected' : '' }}>Concrete Floor</option>
                                        <option value="deep_litter" {{ old('flooring_type') == 'deep_litter' ? 'selected' : '' }}>Deep Litter System</option>
                                        <option value="slatted" {{ old('flooring_type') == 'slatted' ? 'selected' : '' }}>Slatted Floor</option>
                                        <option value="cages" {{ old('flooring_type') == 'cages' ? 'selected' : '' }}>Cage System</option>
                                    </select>
                                    @error('flooring_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="water_system"><i class="fas fa-tint mr-1"></i>Water System</label>
                                    <select name="water_system" id="water_system" class="form-control @error('water_system') is-invalid @enderror">
                                        <option value="">Select System</option>
                                        <option value="nipple" {{ old('water_system') == 'nipple' ? 'selected' : '' }}>Nipple Drinkers</option>
                                        <option value="bell" {{ old('water_system') == 'bell' ? 'selected' : '' }}>Bell Drinkers</option>
                                        <option value="trough" {{ old('water_system') == 'trough' ? 'selected' : '' }}>Trough System</option>
                                    </select>
                                    @error('water_system')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feeding_system"><i class="fas fa-utensils mr-1"></i>Feeding System</label>
                                    <select name="feeding_system" id="feeding_system" class="form-control @error('feeding_system') is-invalid @enderror">
                                        <option value="">Select System</option>
                                        <option value="manual" {{ old('feeding_system') == 'manual' ? 'selected' : '' }}>Manual Feeding</option>
                                        <option value="semi_automatic" {{ old('feeding_system') == 'semi_automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                                        <option value="automatic" {{ old('feeding_system') == 'automatic' ? 'selected' : '' }}>Fully Automatic</option>
                                    </select>
                                    @error('feeding_system')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="climate_control"><i class="fas fa-thermometer-half mr-1"></i>Climate Control</label>
                                    <select name="climate_control" id="climate_control" class="form-control @error('climate_control') is-invalid @enderror">
                                        <option value="">Select System</option>
                                        <option value="none" {{ old('climate_control') == 'none' ? 'selected' : '' }}>None</option>
                                        <option value="fans" {{ old('climate_control') == 'fans' ? 'selected' : '' }}>Fans Only</option>
                                        <option value="evaporative" {{ old('climate_control') == 'evaporative' ? 'selected' : '' }}>Evaporative Cooling</option>
                                        <option value="full_ac" {{ old('climate_control') == 'full_ac' ? 'selected' : '' }}>Full Air Conditioning</option>
                                    </select>
                                    @error('climate_control')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-calendar-alt mr-2"></i>Construction & Maintenance</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="construction_date"><i class="fas fa-hammer mr-1"></i>Construction Date</label>
                                    <input type="date" name="construction_date" id="construction_date" class="form-control @error('construction_date') is-invalid @enderror" value="{{ old('construction_date') }}">
                                    @error('construction_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">When was the house built</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_renovation_date"><i class="fas fa-wrench mr-1"></i>Last Renovation Date</label>
                                    <input type="date" name="last_renovation_date" id="last_renovation_date" class="form-control @error('last_renovation_date') is-invalid @enderror" value="{{ old('last_renovation_date') }}">
                                    @error('last_renovation_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Most recent renovation/upgrade</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Additional information about this house, special features, or important notes">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save House
                                        </button>
                                        <a href="{{ route('poultry.houses.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- House Design Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-drafting-compass mr-1"></i>
                        House Design Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="house-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-compass-drafting text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Proper Orientation</div>
                                <small class="text-muted">East-west orientation for optimal ventilation</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-wind text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Good Ventilation</div>
                                <small class="text-muted">Ensure adequate air circulation throughout</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-lightbulb text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Proper Lighting</div>
                                <small class="text-muted">Balance natural and artificial light sources</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-tint text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Water Access</div>
                                <small class="text-muted">Clean water easily accessible to all birds</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Biosecurity</div>
                                <small class="text-muted">Design with disease prevention in mind</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- House Management Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Management Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <div class="house-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Space Requirements</h6>
                            <ul class="mb-0 pl-3">
                                <li>Broilers: 8-10 birds per m²</li>
                                <li>Layers (floor): 4-5 birds per m²</li>
                                <li>Layers (cages): 450 cm² per bird</li>
                                <li>Chicks: 15-20 birds per m²</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-star mr-2"></i>Essential Features</h6>
                            <ul class="mb-0 pl-3">
                                <li>Adequate ceiling height (2.5-3m)</li>
                                <li>Proper drainage system</li>
                                <li>Easy cleaning and disinfection</li>
                                <li>Rodent and predator protection</li>
                                <li>Emergency backup systems</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Critical Factors</h6>
                            <ul class="mb-0 pl-3">
                                <li>Temperature control (18-24°C ideal)</li>
                                <li>Humidity levels (40-70%)</li>
                                <li>Ammonia levels monitoring</li>
                                <li>Regular equipment maintenance</li>
                                <li>Cleaning between batches</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- House Type Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        House Type Specifications
                    </h3>
                </div>
                <div class="card-body">
                    <div class="house-type-info">
                        <div class="mb-3 p-2 border-left border-primary" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-primary mb-1">
                                <i class="fas fa-drumstick-bite mr-1"></i>Broiler Houses
                            </div>
                            <small class="text-muted">
                                Floor or deep litter system. 35-42 day cycle. High ventilation needs. Automated feeding recommended.
                            </small>
                        </div>

                        <div class="mb-3 p-2 border-left border-warning" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-warning mb-1">
                                <i class="fas fa-egg mr-1"></i>Layer Houses
                            </div>
                            <small class="text-muted">
                                Cage or floor system. Long production period. Egg collection system. Controlled lighting crucial.
                            </small>
                        </div>

                        <div class="mb-3 p-2 border-left border-success" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-success mb-1">
                                <i class="fas fa-heartbeat mr-1"></i>Breeder Houses
                            </div>
                            <small class="text-muted">
                                Specialized design. Nesting boxes required. More space per bird. Separate male/female sections.
                            </small>
                        </div>

                        <div class="p-2 border-left border-info" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-info mb-1">
                                <i class="fas fa-baby-carriage mr-1"></i>Brooding Houses
                            </div>
                            <small class="text-muted">
                                High heat requirements. Small hover areas. Close monitoring. 1-3 weeks accommodation.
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
.house-guidelines, .house-tips, .house-type-info {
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

.bg-light {
    background-color: #f8f9fc !important;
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
    
    // Auto-calculate floor area and stocking density
    function calculateMetrics() {
        var length = parseFloat($('#length').val()) || 0;
        var width = parseFloat($('#width').val()) || 0;
        var capacity = parseInt($('#capacity').val()) || 0;
        
        if (length > 0 && width > 0) {
            var area = (length * width).toFixed(2);
            $('#floor_area_display').val(area + ' m²');
            
            // Calculate stocking density
            if (capacity > 0) {
                var density = (capacity / (length * width)).toFixed(2);
                $('#density_display').val(density + ' birds/m²');
                
                // Show warning if density is too high
                checkStockingDensity(density);
            }
        } else {
            $('#floor_area_display').val('');
            $('#density_display').val('');
        }
    }
    
    // Check stocking density and show warnings
    function checkStockingDensity(density) {
        var houseType = $('#house_type').val();
        var $densityGroup = $('#density_display').closest('.form-group');
        
        $densityGroup.find('.density-alert').remove();
        
        var alert = '';
        if (houseType === 'broiler' && density > 10) {
            alert = '<div class="alert alert-warning alert-sm mt-2 density-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> High density for broilers (recommended: 8-10 birds/m²)</div>';
        } else if (houseType === 'layer' && density > 5) {
            alert = '<div class="alert alert-warning alert-sm mt-2 density-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> High density for layers (recommended: 4-5 birds/m²)</div>';
        } else if (houseType === 'chick' && density > 20) {
            alert = '<div class="alert alert-warning alert-sm mt-2 density-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> High density for chicks (recommended: 15-20 birds/m²)</div>';
        } else if (density > 0 && density <= 3) {
            alert = '<div class="alert alert-info alert-sm mt-2 density-alert">' +
                '<i class="fas fa-info-circle"></i> Low density - good for bird welfare</div>';
        }
        
        if (alert) {
            $densityGroup.append(alert);
        }
    }
    
    // Calculate metrics on input change
    $('#length, #width, #capacity').on('input', calculateMetrics);
    
    // Calculate on page load if values exist
    calculateMetrics();
    
    // Auto-generate house number when farm is selected
    $('#farm_id').on('change', function() {
        var farmId = $(this).val();
        var houseNumber = $('#house_number').val();
        
        if (farmId && !houseNumber) {
            var farmName = $(this).find('option:selected').text().substring(0, 3).toUpperCase();
            var randomNum = Math.floor(100 + Math.random() * 900);
            $('#house_number').val('H-' + randomNum);
        }
    });
    
    // House type change - provide suggestions
    $('#house_type').on('change', function() {
        var houseType = $(this).val();
        var $capacityGroup = $('#capacity').closest('.form-group');
        
        // Remove existing suggestions
        $capacityGroup.find('.type-suggestion').remove();
        
        if (houseType) {
            var suggestion = '';
            switch(houseType) {
                case 'broiler':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical broiler house: 3,000 - 10,000 birds</div>';
                    break;
                case 'layer':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical layer house: 2,000 - 8,000 birds</div>';
                    break;
                case 'breeder':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Breeder houses need more space per bird</div>';
                    break;
                case 'chick':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Brooding houses: higher density possible for 1-3 weeks</div>';
                    break;
            }
            $capacityGroup.append(suggestion);
            
            // Recalculate density warnings
            calculateMetrics();
        }
    });
    
    // Status change handling
    $('#status').on('change', function() {
        var status = $(this).val();
        var $select = $(this);
        
        $select.removeClass('border-success border-warning border-danger border-info');
        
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
            case 'under_construction':
                $select.addClass('border-info');
                break;
        }
    });
    
    // Construction date validation
    $('#construction_date').on('change', function() {
        var constDate = new Date($(this).val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.date-alert').remove();
        
        if (constDate > today) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 date-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Construction date cannot be in the future</div>');
        }
    });
    
    // Renovation date validation
    $('#last_renovation_date').on('change', function() {
        var renovDate = new Date($(this).val());
        var constDate = new Date($('#construction_date').val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.renov-alert').remove();
        
        if (renovDate > today) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 renov-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Renovation date cannot be in the future</div>');
        } else if ($('#construction_date').val() && renovDate < constDate) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 renov-alert">' +
                '<i class="fas fa-info-circle"></i> Renovation date is before construction date</div>');
        }
    });
    
    // Capacity validation
    $('#capacity').on('input', function() {
        var capacity = parseInt($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.capacity-alert').remove();
        
        if (!isNaN(capacity)) {
            if (capacity < 100) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 capacity-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Very small house - consider if economically viable</div>');
            } else if (capacity > 20000) {
                $group.append('<div class="alert alert-info alert-sm mt-2 capacity-alert">' +
                    '<i class="fas fa-info-circle"></i> Large house - ensure adequate management and systems</div>');
            }
        }
    });
    
    // Flooring type recommendations based on house type
    $('#flooring_type').on('change', function() {
        var floorType = $(this).val();
        var houseType = $('#house_type').val();
        var $group = $(this).closest('.form-group');
        
        $group.find('.floor-tip').remove();
        
        if (houseType === 'layer' && floorType !== 'cages') {
            $group.append('<div class="alert alert-info alert-sm mt-2 floor-tip">' +
                '<i class="fas fa-info-circle"></i> Cage systems are most common for commercial layers</div>');
        } else if (houseType === 'broiler' && floorType === 'cages') {
            $group.append('<div class="alert alert-warning alert-sm mt-2 floor-tip">' +
                '<i class="fas fa-exclamation-triangle"></i> Cages are unusual for broilers - consider floor or litter</div>');
        }
    });
    
    // Form validation
    $('#houseForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = {
            'farm_id': 'Farm',
            'name': 'House Name',
            'house_number': 'House Number',
            'house_type': 'House Type',
            'capacity': 'Bird Capacity',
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
        var capacity = parseInt($('#capacity').val());
        if (!isNaN(capacity) && capacity < 1) {
            errorMessages.push('Capacity must be at least 1 bird');
            $('#capacity').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate dimensions if provided
        var length = $('#length').val();
        var width = $('#width').val();
        var height = $('#height').val();
        
        if ((length && parseFloat(length) <= 0) || (width && parseFloat(width) <= 0) || (height && parseFloat(height) <= 0)) {
            errorMessages.push('Dimensions must be positive numbers if provided');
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
