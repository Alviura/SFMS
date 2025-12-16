@extends('layouts.dashboard')

@section('title', 'Record New Harvest')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tractor mr-2"></i>Record New Harvest</h1>
            <p class="text-muted mb-0">Document crop harvest details and comprehensive yield information for accurate farm records</p>
        </div>
        <div>
            <a href="{{ route('field-harvests.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Harvests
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
                    <span class="info-box-number">{{ $totalFields ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-seedling"></i> Ready to harvest
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Yield/Acre</span>
                    <span class="info-box-number">{{ $avgYield ?? '1.2T' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-arrow-up"></i> Above target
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
                    <span class="info-box-text">Harvest Season</span>
                    <span class="info-box-number">{{ $currentSeason ?? 'Peak' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-sun"></i> Optimal conditions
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
                    <span class="info-box-text">Record Date</span>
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
            <!-- Harvest Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tractor mr-1"></i>
                        Harvest Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('field-harvests.store') }}" method="POST" id="harvestForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="field_id"><i class="fas fa-map mr-1"></i>Field <span class="text-danger">*</span></label>
                                    <select name="field_id" id="field_id" class="form-control @error('field_id') is-invalid @enderror" required onchange="updateFieldInfo()">
                                        <option value="">Select Field</option>
                                        @foreach($fields ?? [] as $field)
                                            <option value="{{ $field->id }}" {{ old('field_id') == $field->id ? 'selected' : '' }}>
                                                {{ $field->field_name ?? $field->name }} ({{ $field->size ?? 'Unknown' }} acres)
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
                                    <label for="crop_planting_id"><i class="fas fa-seedling mr-1"></i>Crop Planting <span class="text-danger">*</span></label>
                                    <select name="crop_planting_id" id="crop_planting_id" class="form-control @error('crop_planting_id') is-invalid @enderror" required onchange="updateCropInfo()">
                                        <option value="">Select Crop Planting</option>
                                        @foreach($cropPlantings ?? [] as $planting)
                                            <option value="{{ $planting->id }}" {{ old('crop_planting_id') == $planting->id ? 'selected' : '' }}>
                                                {{ $planting->crop->crop_name ?? 'Unknown Crop' }} - {{ $planting->planting_date ? date('M Y', strtotime($planting->planting_date)) : 'Unknown Date' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('crop_planting_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harvest_date"><i class="fas fa-calendar mr-1"></i>Harvest Date <span class="text-danger">*</span></label>
                                    <input type="date" name="harvest_date" id="harvest_date" class="form-control @error('harvest_date') is-invalid @enderror" value="{{ old('harvest_date', date('Y-m-d')) }}" required>
                                    @error('harvest_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harvest_start_time"><i class="fas fa-clock mr-1"></i>Start Time</label>
                                    <input type="time" name="harvest_start_time" id="harvest_start_time" class="form-control @error('harvest_start_time') is-invalid @enderror" value="{{ old('harvest_start_time', '06:00') }}" onchange="setDefaultEndTime()">
                                    @error('harvest_start_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="harvest_end_time"><i class="fas fa-clock mr-1"></i>End Time</label>
                                    <input type="time" name="harvest_end_time" id="harvest_end_time" class="form-control @error('harvest_end_time') is-invalid @enderror" value="{{ old('harvest_end_time', '18:00') }}">
                                    @error('harvest_end_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvested_area"><i class="fas fa-expand-arrows-alt mr-1"></i>Harvested Area (Acres) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="harvested_area" id="harvested_area" class="form-control @error('harvested_area') is-invalid @enderror" value="{{ old('harvested_area') }}" placeholder="5.5" required onchange="calculateYieldPerAcre()">
                                    @error('harvested_area')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="weather_conditions"><i class="fas fa-cloud-sun mr-1"></i>Weather Conditions</label>
                                    <select name="weather_conditions" id="weather_conditions" class="form-control @error('weather_conditions') is-invalid @enderror" onchange="showWeatherInfo()">
                                        <option value="sunny" {{ old('weather_conditions') == 'sunny' ? 'selected' : '' }}>Sunny</option>
                                        <option value="partly_cloudy" {{ old('weather_conditions') == 'partly_cloudy' ? 'selected' : '' }}>Partly Cloudy</option>
                                        <option value="cloudy" {{ old('weather_conditions') == 'cloudy' ? 'selected' : '' }}>Cloudy</option>
                                        <option value="light_rain" {{ old('weather_conditions') == 'light_rain' ? 'selected' : '' }}>Light Rain</option>
                                        <option value="heavy_rain" {{ old('weather_conditions') == 'heavy_rain' ? 'selected' : '' }}>Heavy Rain</option>
                                        <option value="windy" {{ old('weather_conditions') == 'windy' ? 'selected' : '' }}>Windy</option>
                                    </select>
                                    @error('weather_conditions')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Yield Information -->
                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-weight mr-2 text-success"></i>Yield Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="total_yield"><i class="fas fa-balance-scale mr-1"></i>Total Yield <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" name="total_yield" id="total_yield" class="form-control @error('total_yield') is-invalid @enderror" value="{{ old('total_yield') }}" placeholder="1250.50" required onchange="calculateYieldPerAcre()">
                                            @error('total_yield')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="yield_unit"><i class="fas fa-tags mr-1"></i>Unit <span class="text-danger">*</span></label>
                                            <select name="yield_unit" id="yield_unit" class="form-control @error('yield_unit') is-invalid @enderror" required onchange="calculateYieldPerAcre()">
                                                <option value="">Select Unit</option>
                                                <option value="kg" {{ old('yield_unit') == 'kg' ? 'selected' : '' }}>Kilograms (kg)</option>
                                                <option value="tons" {{ old('yield_unit') == 'tons' ? 'selected' : '' }}>Tons</option>
                                                <option value="pounds" {{ old('yield_unit') == 'pounds' ? 'selected' : '' }}>Pounds (lbs)</option>
                                                <option value="bushels" {{ old('yield_unit') == 'bushels' ? 'selected' : '' }}>Bushels</option>
                                                <option value="sacks" {{ old('yield_unit') == 'sacks' ? 'selected' : '' }}>Sacks</option>
                                            </select>
                                            @error('yield_unit')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="yield_per_acre"><i class="fas fa-chart-bar mr-1"></i>Yield per Acre</label>
                                            <input type="number" step="0.01" name="yield_per_acre" id="yield_per_acre" class="form-control @error('yield_per_acre') is-invalid @enderror" value="{{ old('yield_per_acre') }}" readonly placeholder="Auto-calculated">
                                            <small class="text-muted">Automatically calculated</small>
                                            @error('yield_per_acre')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="quality_grade"><i class="fas fa-star mr-1"></i>Quality Grade</label>
                                            <select name="quality_grade" id="quality_grade" class="form-control @error('quality_grade') is-invalid @enderror" onchange="showGradeInfo()">
                                                <option value="">Select Grade</option>
                                                <option value="A" {{ old('quality_grade') == 'A' ? 'selected' : '' }}>Grade A (Excellent)</option>
                                                <option value="B" {{ old('quality_grade') == 'B' ? 'selected' : '' }}>Grade B (Good)</option>
                                                <option value="C" {{ old('quality_grade') == 'C' ? 'selected' : '' }}>Grade C (Fair)</option>
                                                <option value="D" {{ old('quality_grade') == 'D' ? 'selected' : '' }}>Grade D (Poor)</option>
                                            </select>
                                            @error('quality_grade')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="moisture_content"><i class="fas fa-tint mr-1"></i>Moisture Content (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" name="moisture_content" id="moisture_content" class="form-control @error('moisture_content') is-invalid @enderror" value="{{ old('moisture_content') }}" placeholder="14.5" onchange="validateMoisture()">
                                            @error('moisture_content')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Labor & Equipment Information -->
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-users mr-2 text-info"></i>Labor & Equipment Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="workers_count"><i class="fas fa-user-friends mr-1"></i>Number of Workers</label>
                                            <input type="number" min="1" name="workers_count" id="workers_count" class="form-control @error('workers_count') is-invalid @enderror" value="{{ old('workers_count') }}" placeholder="8" onchange="calculateLaborCost()">
                                            @error('workers_count')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="labor_hours"><i class="fas fa-clock mr-1"></i>Total Labor Hours</label>
                                            <input type="number" step="0.5" name="labor_hours" id="labor_hours" class="form-control @error('labor_hours') is-invalid @enderror" value="{{ old('labor_hours') }}" placeholder="64" onchange="calculateLaborCost()">
                                            @error('labor_hours')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="labor_cost"><i class="fas fa-dollar-sign mr-1"></i>Labor Cost ($)</label>
                                            <input type="number" step="0.01" name="labor_cost" id="labor_cost" class="form-control @error('labor_cost') is-invalid @enderror" value="{{ old('labor_cost') }}" placeholder="960.00" readonly>
                                            <small class="text-muted">Auto-calculated at $15/hour</small>
                                            @error('labor_cost')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><i class="fas fa-tractor mr-1"></i>Equipment Used</label>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="combine_harvester" name="equipment_used[]" value="combine_harvester">
                                                        <label class="form-check-label" for="combine_harvester">Combine Harvester</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="tractor" name="equipment_used[]" value="tractor">
                                                        <label class="form-check-label" for="tractor">Tractor</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="trailer" name="equipment_used[]" value="trailer">
                                                        <label class="form-check-label" for="trailer">Trailer/Wagon</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="grain_cart" name="equipment_used[]" value="grain_cart">
                                                        <label class="form-check-label" for="grain_cart">Grain Cart</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="hand_tools" name="equipment_used[]" value="hand_tools">
                                                        <label class="form-check-label" for="hand_tools">Hand Tools</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Storage Information -->
                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-warehouse mr-2 text-warning"></i>Storage Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="storage_location"><i class="fas fa-map-marker-alt mr-1"></i>Storage Location</label>
                                            <input type="text" name="storage_location" id="storage_location" class="form-control @error('storage_location') is-invalid @enderror" value="{{ old('storage_location') }}" placeholder="Barn A, Silo 1">
                                            @error('storage_location')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="storage_method"><i class="fas fa-boxes mr-1"></i>Storage Method</label>
                                            <select name="storage_method" id="storage_method" class="form-control @error('storage_method') is-invalid @enderror">
                                                <option value="">Select Method</option>
                                                <option value="bulk" {{ old('storage_method') == 'bulk' ? 'selected' : '' }}>Bulk Storage</option>
                                                <option value="bags" {{ old('storage_method') == 'bags' ? 'selected' : '' }}>Bagged</option>
                                                <option value="bins" {{ old('storage_method') == 'bins' ? 'selected' : '' }}>Storage Bins</option>
                                                <option value="silo" {{ old('storage_method') == 'silo' ? 'selected' : '' }}>Silo</option>
                                            </select>
                                            @error('storage_method')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="temperature"><i class="fas fa-thermometer-half mr-1"></i>Storage Temperature (°F)</label>
                                            <input type="number" step="0.1" name="temperature" id="temperature" class="form-control @error('temperature') is-invalid @enderror" value="{{ old('temperature') }}" placeholder="65.0">
                                            @error('temperature')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Harvest Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Any additional observations about the harvest, crop condition, or other relevant information">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Record Harvest
                                        </button>
                                        <a href="{{ route('field-harvests.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Harvest Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Harvest Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="harvest-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Optimal Timing</div>
                                <small class="text-muted">Harvest at proper maturity for maximum yield</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-cloud-sun text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Weather Conditions</div>
                                <small class="text-muted">Choose dry weather for better quality</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-tractor text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Equipment Ready</div>
                                <small class="text-muted">Ensure all machinery is properly serviced</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-list text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Accurate Records</div>
                                <small class="text-muted">Document all details for future planning</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Yield Calculator -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Yield Calculator
                    </h3>
                </div>
                <div class="card-body">
                    <div id="yieldCalculator" class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-primary">Estimated Yield</h5>
                                <div id="calculatedYield" class="display-4 text-success">0.00</div>
                                <small class="text-muted">Units per acre</small>
                            </div>
                        </div>
                        <div class="progress mt-3">
                            <div id="yieldProgress" class="progress-bar bg-success" style="width: 0%"></div>
                        </div>
                        <small class="text-muted">vs. Average farm yield</small>
                    </div>
                    
                    <div class="alert alert-info alert-sm mt-3">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Harvest Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Check moisture content regularly</li>
                            <li>Harvest during optimal weather</li>
                            <li>Maintain equipment properly</li>
                            <li>Document all harvest data</li>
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
                    <div class="harvest-actions">
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="estimateYield()">
                            <i class="fas fa-calculator mr-2"></i>Estimate Yield
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="checkWeatherConditions()">
                            <i class="fas fa-cloud-sun mr-2"></i>Check Weather Impact
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="calculateStorageNeeds()">
                            <i class="fas fa-warehouse mr-2"></i>Calculate Storage Needs
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewHarvestRecord()">
                            <i class="fas fa-eye mr-2"></i>Preview Harvest Record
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
.harvest-guidelines, .harvest-actions {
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

.card.border-success {
    border: 2px solid #28a745 !important;
}

.card.border-info {
    border: 2px solid #17a2b8 !important;
}

.card.border-warning {
    border: 2px solid #ffc107 !important;
}

.form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}

.form-check {
    margin-bottom: 0.5rem;
}

#yieldCalculator .display-4 {
    font-size: 2.5rem;
    font-weight: 600;
}

.progress {
    height: 8px;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-calculate yield per acre on page load
    calculateYieldPerAcre();
});

function updateFieldInfo() {
    var fieldSelect = document.getElementById('field_id');
    
    if (fieldSelect.value) {
        // Load crop plantings for selected field
        loadCropPlantingsForField(fieldSelect.value);
    }
}

function updateCropInfo() {
    var cropSelect = document.getElementById('crop_planting_id');
    
    if (cropSelect.value) {
        // Update information based on selected crop planting
        console.log('Crop planting selected:', cropSelect.value);
    }
}

function calculateYieldPerAcre() {
    var totalYield = parseFloat(document.getElementById('total_yield').value) || 0;
    var harvestedArea = parseFloat(document.getElementById('harvested_area').value) || 0;
    
    if (harvestedArea > 0) {
        var yieldPerAcre = totalYield / harvestedArea;
        document.getElementById('yield_per_acre').value = yieldPerAcre.toFixed(2);
        
        // Update yield calculator display
        updateYieldCalculator(yieldPerAcre);
        
        // Show yield feedback
        var $group = $('#yield_per_acre').closest('.form-group');
        $group.find('.yield-alert').remove();
        
        if (yieldPerAcre > 0) {
            var unit = document.getElementById('yield_unit').value || 'units';
            $group.append('<div class="alert alert-success alert-sm mt-2 yield-alert"><i class="fas fa-check-circle"></i> Yield: ' + yieldPerAcre.toFixed(2) + ' ' + unit + ' per acre</div>');
        }
    } else {
        document.getElementById('yield_per_acre').value = '';
        updateYieldCalculator(0);
    }
}

function updateYieldCalculator(yieldPerAcre) {
    var calculatedYieldDiv = document.getElementById('calculatedYield');
    var progressBar = document.getElementById('yieldProgress');
    
    calculatedYieldDiv.textContent = yieldPerAcre.toFixed(2);
    
    // Assume average yield is 1000 units per acre for progress calculation
    var averageYield = 1000;
    var percentage = Math.min((yieldPerAcre / averageYield) * 100, 100);
    
    progressBar.style.width = percentage + '%';
    
    // Change color based on performance
    progressBar.className = 'progress-bar';
    if (percentage >= 80) {
        progressBar.classList.add('bg-success');
    } else if (percentage >= 60) {
        progressBar.classList.add('bg-warning');
    } else {
        progressBar.classList.add('bg-danger');
    }
}

function calculateLaborCost() {
    var laborHours = parseFloat(document.getElementById('labor_hours').value) || 0;
    var hourlyRate = 15; // $15 per hour
    
    if (laborHours > 0) {
        var totalCost = laborHours * hourlyRate;
        document.getElementById('labor_cost').value = totalCost.toFixed(2);
    } else {
        document.getElementById('labor_cost').value = '';
    }
}

function setDefaultEndTime() {
    var startTime = document.getElementById('harvest_start_time').value;
    var endTimeInput = document.getElementById('harvest_end_time');
    
    if (startTime && !endTimeInput.value) {
        var [hours, minutes] = startTime.split(':');
        var endHour = (parseInt(hours) + 8) % 24; // Add 8 hours
        endTimeInput.value = endHour.toString().padStart(2, '0') + ':' + minutes;
    }
}

function showWeatherInfo() {
    var weather = document.getElementById('weather_conditions').value;
    var $group = $('#weather_conditions').closest('.form-group');
    
    $group.find('.weather-alert').remove();
    
    var weatherInfo = {
        'sunny': { message: 'Excellent harvest conditions', class: 'alert-success', icon: 'fa-sun' },
        'partly_cloudy': { message: 'Good harvest conditions', class: 'alert-info', icon: 'fa-cloud-sun' },
        'cloudy': { message: 'Fair conditions, monitor closely', class: 'alert-warning', icon: 'fa-cloud' },
        'light_rain': { message: 'Proceed with caution', class: 'alert-warning', icon: 'fa-cloud-rain' },
        'heavy_rain': { message: 'Consider postponing harvest', class: 'alert-danger', icon: 'fa-cloud-showers-heavy' },
        'windy': { message: 'Watch for crop damage', class: 'alert-warning', icon: 'fa-wind' }
    };
    
    if (weather && weatherInfo[weather]) {
        var info = weatherInfo[weather];
        $group.append('<div class="alert ' + info.class + ' alert-sm mt-2 weather-alert"><i class="fas ' + info.icon + '"></i> ' + info.message + '</div>');
    }
}

function showGradeInfo() {
    var grade = document.getElementById('quality_grade').value;
    var $group = $('#quality_grade').closest('.form-group');
    
    $group.find('.grade-alert').remove();
    
    var gradeInfo = {
        'A': { message: 'Premium quality - highest market value', class: 'alert-success' },
        'B': { message: 'Good quality - standard market price', class: 'alert-info' },
        'C': { message: 'Fair quality - reduced market value', class: 'alert-warning' },
        'D': { message: 'Poor quality - significantly reduced value', class: 'alert-danger' }
    };
    
    if (grade && gradeInfo[grade]) {
        var info = gradeInfo[grade];
        $group.append('<div class="alert ' + info.class + ' alert-sm mt-2 grade-alert"><i class="fas fa-star"></i> ' + info.message + '</div>');
    }
}

function validateMoisture() {
    var moisture = parseFloat(document.getElementById('moisture_content').value) || 0;
    var $group = $('#moisture_content').closest('.form-group');
    
    $group.find('.moisture-alert').remove();
    
    if (moisture > 0) {
        if (moisture < 12) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 moisture-alert"><i class="fas fa-exclamation-triangle"></i> Very low moisture - check for over-drying</div>');
        } else if (moisture > 20) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 moisture-alert"><i class="fas fa-exclamation-triangle"></i> High moisture - drying required</div>');
        } else if (moisture >= 12 && moisture <= 15) {
            $group.append('<div class="alert alert-success alert-sm mt-2 moisture-alert"><i class="fas fa-check-circle"></i> Optimal moisture content for storage</div>');
        }
    }
}

function loadCropPlantingsForField(fieldId) {
    // In a real application, you would make an AJAX call here
    console.log('Loading crop plantings for field:', fieldId);
}

function estimateYield() {
    var area = parseFloat(document.getElementById('harvested_area').value) || 0;
    var cropSelect = document.getElementById('crop_planting_id');
    
    if (!area || area <= 0) {
        alert('Please enter the harvested area first.');
        return;
    }
    
    if (!cropSelect.value) {
        alert('Please select a crop planting first.');
        return;
    }
    
    // Simulate yield estimation based on area and crop type
    var estimatedYieldPerAcre = 850; // Base estimate
    var totalEstimatedYield = area * estimatedYieldPerAcre;
    
    var estimate = `
YIELD ESTIMATION:

Harvested Area: ${area} acres
Crop: ${cropSelect.options[cropSelect.selectedIndex].text}
Estimated Yield/Acre: ${estimatedYieldPerAcre} kg
Total Estimated Yield: ${totalEstimatedYield.toFixed(2)} kg

Note: This is an estimate based on average yields. 
Actual yield may vary based on conditions.`;
    
    alert(estimate);
    
    // Auto-fill the total yield field with estimate
    if (!document.getElementById('total_yield').value) {
        document.getElementById('total_yield').value = totalEstimatedYield.toFixed(2);
        document.getElementById('yield_unit').value = 'kg';
        calculateYieldPerAcre();
    }
}

function checkWeatherConditions() {
    var weather = document.getElementById('weather_conditions').value;
    
    var weatherImpact = `
WEATHER CONDITIONS IMPACT:

Current Condition: ${weather.replace('_', ' ').toUpperCase()}

HARVEST RECOMMENDATIONS:

☀️ SUNNY CONDITIONS:
• Ideal for harvesting
• Low moisture content
• Extended working hours possible

🌤️ PARTLY CLOUDY:
• Good harvest conditions
• Monitor for changes
• Normal operations

☁️ CLOUDY CONDITIONS:
• Fair harvest conditions
• Check moisture levels
• Plan shorter work periods

🌧️ LIGHT RAIN:
• Harvest with caution
• Check equipment traction
• Monitor crop moisture

⛈️ HEAVY RAIN:
• Consider postponing
• Equipment safety concerns
• Quality may be affected

💨 WINDY CONDITIONS:
• Watch for crop lodging
• Secure loose materials
• Adjust equipment settings`;
    
    alert(weatherImpact);
}

function calculateStorageNeeds() {
    var totalYield = parseFloat(document.getElementById('total_yield').value) || 0;
    var unit = document.getElementById('yield_unit').value;
    
    if (!totalYield || totalYield <= 0) {
        alert('Please enter the total yield first.');
        return;
    }
    
    var storageInfo = `
STORAGE REQUIREMENTS:

Total Yield: ${totalYield} ${unit}
Storage Method: ${document.getElementById('storage_method').value || 'Not selected'}

STORAGE RECOMMENDATIONS:

📦 BULK STORAGE:
• Requires ${Math.ceil(totalYield / 1000)} storage units
• Ensure proper ventilation
• Monitor temperature

🛍️ BAGGED STORAGE:
• Approximately ${Math.ceil(totalYield / 50)} bags needed
• Stack maximum 10 bags high
• Allow air circulation

🏗️ BIN STORAGE:
• Consider multiple bins
• Check capacity limits
• Maintain access routes

🏢 SILO STORAGE:
• Suitable for bulk quantities
• Automated handling systems
• Long-term storage option

STORAGE TIPS:
• Keep moisture below 14%
• Regular quality checks
• Pest control measures
• First-in-first-out rotation`;
    
    alert(storageInfo);
}

function previewHarvestRecord() {
    var fieldSelect = document.getElementById('field_id');
    var cropSelect = document.getElementById('crop_planting_id');
    var harvestDate = document.getElementById('harvest_date').value;
    var totalYield = document.getElementById('total_yield').value;
    var unit = document.getElementById('yield_unit').value;
    var area = document.getElementById('harvested_area').value;
    var yieldPerAcre = document.getElementById('yield_per_acre').value;
    var weather = document.getElementById('weather_conditions').value;
    
    if (!fieldSelect.value || !cropSelect.value || !harvestDate || !totalYield || !area) {
        alert('Please fill in the required fields (Field, Crop Planting, Date, Total Yield, and Area) first.');
        return;
    }
    
    var preview = `
HARVEST RECORD PREVIEW:

Field: ${fieldSelect.options[fieldSelect.selectedIndex].text}
Crop: ${cropSelect.options[cropSelect.selectedIndex].text}
Harvest Date: ${harvestDate}
Weather: ${weather ? weather.replace('_', ' ').toUpperCase() : 'Not specified'}

YIELD INFORMATION:
Total Yield: ${totalYield} ${unit || 'units'}
Harvested Area: ${area} acres
Yield per Acre: ${yieldPerAcre || 'Not calculated'} ${unit || 'units'}/acre

QUALITY:
Grade: ${document.getElementById('quality_grade').value || 'Not specified'}
Moisture: ${document.getElementById('moisture_content').value || 'Not specified'}%

LABOR:
Workers: ${document.getElementById('workers_count').value || 'Not specified'}
Hours: ${document.getElementById('labor_hours').value || 'Not specified'}
Cost: $${document.getElementById('labor_cost').value || 'Not specified'}

This harvest record will be saved to the database for analysis and reporting.`;
    
    alert(preview);
}

// Event listeners for auto-calculations
document.getElementById('total_yield').addEventListener('input', calculateYieldPerAcre);
document.getElementById('harvested_area').addEventListener('input', calculateYieldPerAcre);
document.getElementById('yield_unit').addEventListener('change', calculateYieldPerAcre);
document.getElementById('labor_hours').addEventListener('input', calculateLaborCost);
document.getElementById('workers_count').addEventListener('input', calculateLaborCost);

// Form validation
document.getElementById('harvestForm').addEventListener('submit', function(e) {
    var requiredFields = ['field_id', 'crop_planting_id', 'harvest_date', 'harvested_area', 'total_yield', 'yield_unit'];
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
    
    // Validate area is positive
    var area = parseFloat(document.getElementById('harvested_area').value || 0);
    if (area <= 0) {
        errorMessages.push('Harvested area must be greater than zero');
        document.getElementById('harvested_area').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate yield is positive
    var yield = parseFloat(document.getElementById('total_yield').value || 0);
    if (yield <= 0) {
        errorMessages.push('Total yield must be greater than zero');
        document.getElementById('total_yield').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate dates
    var harvestDate = new Date(document.getElementById('harvest_date').value);
    var today = new Date();
    
    if (harvestDate > today) {
        errorMessages.push('Harvest date cannot be in the future');
        document.getElementById('harvest_date').classList.add('is-invalid');
        isValid = false;
    }
    
    // Validate times if both are provided
    var startTime = document.getElementById('harvest_start_time').value;
    var endTime = document.getElementById('harvest_end_time').value;
    
    if (startTime && endTime && startTime >= endTime) {
        errorMessages.push('End time must be after start time');
        document.getElementById('harvest_end_time').classList.add('is-invalid');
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
