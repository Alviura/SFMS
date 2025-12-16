@extends('layouts.dashboard')

@section('title', 'Record Daily Production')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-chart-line mr-2"></i>Daily Production Record</h1>
            <p class="text-muted mb-0">Track daily production metrics, feed consumption, mortality, and environmental conditions</p>
        </div>
        <div>
            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Records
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
                    <i class="fas fa-clipboard-list"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Records</span>
                    <span class="info-box-number">{{ \App\Models\DailyProductionRecord::whereDate('record_date', today())->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-calendar-day"></i> Created today
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-skull-crossbones"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today Mortality</span>
                    <span class="info-box-number">{{ \App\Models\DailyProductionRecord::whereDate('record_date', today())->sum('mortality_count') ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-exclamation-triangle"></i> Birds lost
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Consumed</span>
                    <span class="info-box-number">{{ number_format(\App\Models\DailyProductionRecord::whereDate('record_date', today())->sum('feed_consumed_kg') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-weight"></i> KG today
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Water Consumed</span>
                    <span class="info-box-number">{{ number_format(\App\Models\DailyProductionRecord::whereDate('record_date', today())->sum('water_consumed_liters') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-tint"></i> Liters today
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Production Record Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Production Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.production-records.store') }}" method="POST" id="productionForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('batch_id') is-invalid @enderror" 
                                            id="batch_id" 
                                            name="batch_id" 
                                            required>
                                        <option value="">Select Active Batch</option>
                                        @foreach(\App\Models\PoultryBatch::where('status', 'active')->with('farm', 'house')->get() as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-birds="{{ $batch->current_quantity }}"
                                                    data-age="{{ $batch->current_age }}"
                                                    {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_code }} - {{ $batch->farm->name }} - {{ $batch->house->house_name }} 
                                                ({{ number_format($batch->current_quantity) }} birds, Age: {{ $batch->current_age }} days)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="record_date"><i class="fas fa-calendar-alt mr-1"></i>Record Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('record_date') is-invalid @enderror" 
                                           id="record_date" 
                                           name="record_date" 
                                           value="{{ old('record_date', date('Y-m-d')) }}" 
                                           required>
                                    @error('record_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="bird_count"><i class="fas fa-sort-numeric-up mr-1"></i>Current Bird Count <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('bird_count') is-invalid @enderror" 
                                           id="bird_count" 
                                           name="bird_count" 
                                           value="{{ old('bird_count') }}" 
                                           min="0"
                                           placeholder="Total birds present"
                                           required>
                                    @error('bird_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="batch-info"></small>
                                </div>
                            </div>
                        </div>

                        <!-- Mortality Tracking -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-skull-crossbones mr-2"></i>Mortality Tracking</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mortality_count"><i class="fas fa-exclamation-triangle mr-1"></i>Mortality Count (Today)</label>
                                    <input type="number" 
                                           class="form-control @error('mortality_count') is-invalid @enderror" 
                                           id="mortality_count" 
                                           name="mortality_count" 
                                           value="{{ old('mortality_count', 0) }}" 
                                           min="0"
                                           placeholder="Number of birds lost today">
                                    @error('mortality_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mortality_reason"><i class="fas fa-notes-medical mr-1"></i>Mortality Reason</label>
                                    <input type="text" 
                                           class="form-control @error('mortality_reason') is-invalid @enderror" 
                                           id="mortality_reason" 
                                           name="mortality_reason" 
                                           value="{{ old('mortality_reason') }}" 
                                           placeholder="e.g., Disease, Heat stress, Unknown">
                                    @error('mortality_reason')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Feed & Water Consumption -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-utensils mr-2"></i>Feed & Water Consumption</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_consumed_kg"><i class="fas fa-weight mr-1"></i>Feed Consumed (KG) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('feed_consumed_kg') is-invalid @enderror" 
                                           id="feed_consumed_kg" 
                                           name="feed_consumed_kg" 
                                           value="{{ old('feed_consumed_kg') }}" 
                                           step="0.1"
                                           min="0"
                                           placeholder="0.0"
                                           required>
                                    @error('feed_consumed_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="feed-per-bird"></small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="water_consumed_liters"><i class="fas fa-tint mr-1"></i>Water Consumed (Liters)</label>
                                    <input type="number" 
                                           class="form-control @error('water_consumed_liters') is-invalid @enderror" 
                                           id="water_consumed_liters" 
                                           name="water_consumed_liters" 
                                           value="{{ old('water_consumed_liters') }}" 
                                           step="0.1"
                                           min="0"
                                           placeholder="0.0">
                                    @error('water_consumed_liters')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="water-per-bird"></small>
                                </div>
                            </div>
                        </div>

                        <!-- Weight Tracking -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-balance-scale mr-2"></i>Weight Tracking (Optional)</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="average_weight_grams"><i class="fas fa-weight-hanging mr-1"></i>Average Weight per Bird (Grams)</label>
                                    <input type="number"
                                           class="form-control @error('average_weight_grams') is-invalid @enderror"
                                           id="average_weight_grams"
                                           name="average_weight_grams"
                                           value="{{ old('average_weight_grams') }}"
                                           step="0.01"
                                           min="0"
                                           placeholder="0.00">
                                    @error('average_weight_grams')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Based on sample weighing</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sample_size"><i class="fas fa-users mr-1"></i>Sample Size (Birds Weighed)</label>
                                    <input type="number" 
                                           class="form-control @error('sample_size') is-invalid @enderror" 
                                           id="sample_size" 
                                           name="sample_size" 
                                           value="{{ old('sample_size') }}" 
                                           min="0"
                                           placeholder="Number of birds in sample">
                                    @error('sample_size')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Environmental Conditions -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-cloud-sun mr-2"></i>Environmental Conditions (Optional)</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="temperature_celsius"><i class="fas fa-temperature-high mr-1"></i>Temperature (°C)</label>
                                    <input type="number" 
                                           class="form-control @error('temperature_celsius') is-invalid @enderror" 
                                           id="temperature_celsius" 
                                           name="temperature_celsius" 
                                           value="{{ old('temperature_celsius') }}" 
                                           step="0.1"
                                           placeholder="e.g., 25.5">
                                    @error('temperature_celsius')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="humidity_percent"><i class="fas fa-water mr-1"></i>Humidity (%)</label>
                                    <input type="number" 
                                           class="form-control @error('humidity_percent') is-invalid @enderror" 
                                           id="humidity_percent" 
                                           name="humidity_percent" 
                                           value="{{ old('humidity_percent') }}" 
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 65">
                                    @error('humidity_percent')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes & Observations</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" 
                                              name="notes" 
                                              rows="3" 
                                              placeholder="Any observations about bird behavior, health, feeding patterns, environmental issues, etc.">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Production Record
                                        </button>
                                        <a href="{{ route('poultry.production-records.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Production Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Recording Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="production-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Consistency</div>
                                <small class="text-muted">Record at same time daily for accuracy</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-balance-scale text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Weighing</div>
                                <small class="text-muted">Weigh sample birds weekly for growth tracking</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-eye text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Observation</div>
                                <small class="text-muted">Note any unusual behavior or conditions</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Tracking</div>
                                <small class="text-muted">Monitor trends for early problem detection</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <div class="production-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Daily Routine</h6>
                            <ul class="mb-0 pl-3">
                                <li>Count birds accurately</li>
                                <li>Measure feed and water precisely</li>
                                <li>Record environmental conditions</li>
                                <li>Document any unusual observations</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Alert Thresholds</h6>
                            <ul class="mb-0 pl-3">
                                <li>Mortality rate > 2% - investigate</li>
                                <li>Temperature outside 20-30°C - adjust</li>
                                <li>Feed consumption drop > 10% - check health</li>
                                <li>Water:Feed ratio should be 1.8:1 to 2:1</li>
                            </ul>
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
.production-guidelines, .production-tips {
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
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Auto-fill bird count when batch is selected
    $('#batch_id').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var birds = selectedOption.data('birds');
        var age = selectedOption.data('age');
        
        if (birds) {
            $('#bird_count').val(birds);
            $('#batch-info').html('<i class="fas fa-info-circle"></i> Batch has ' + Number(birds).toLocaleString() + ' birds, Age: ' + age + ' days');
        }
    });

    // Calculate feed per bird
    $('#feed_consumed_kg, #bird_count').on('input', function() {
        var feed = parseFloat($('#feed_consumed_kg').val()) || 0;
        var birds = parseInt($('#bird_count').val()) || 0;
        
        if (birds > 0 && feed > 0) {
            var perBird = (feed / birds * 1000).toFixed(1); // grams per bird
            $('#feed-per-bird').html('<i class="fas fa-calculator"></i> ' + perBird + ' grams per bird');
        } else {
            $('#feed-per-bird').html('');
        }
    });

    // Calculate water per bird
    $('#water_consumed_liters, #bird_count').on('input', function() {
        var water = parseFloat($('#water_consumed_liters').val()) || 0;
        var birds = parseInt($('#bird_count').val()) || 0;
        
        if (birds > 0 && water > 0) {
            var perBird = (water / birds * 1000).toFixed(0); // ml per bird
            $('#water-per-bird').html('<i class="fas fa-calculator"></i> ' + perBird + ' ml per bird');
        } else {
            $('#water-per-bird').html('');
        }
    });

    // Calculate and alert on mortality rate
    $('#mortality_count, #bird_count').on('input', function() {
        var mortality = parseInt($('#mortality_count').val()) || 0;
        var birdCount = parseInt($('#bird_count').val()) || 0;
        var $group = $('#mortality_count').closest('.form-group');
        
        $group.find('.mortality-alert').remove();
        
        if (birdCount > 0 && mortality > 0) {
            var rate = (mortality / birdCount * 100).toFixed(2);
            
            if (rate > 5) {
                $group.append('<div class="alert alert-danger alert-sm mt-2 mortality-alert"><i class="fas fa-exclamation-triangle"></i> Critical mortality rate: ' + rate + '%! Immediate investigation required.</div>');
            } else if (rate > 2) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 mortality-alert"><i class="fas fa-info-circle"></i> Elevated mortality rate: ' + rate + '%. Monitor closely.</div>');
            } else {
                $group.append('<div class="alert alert-info alert-sm mt-2 mortality-alert"><i class="fas fa-check-circle"></i> Normal mortality rate: ' + rate + '%</div>');
            }
        }
    });
    
    // Temperature validation
    $('#temperature_celsius').on('input', function() {
        var temp = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.temp-alert').remove();
        
        if (!isNaN(temp)) {
            if (temp < 20 || temp > 30) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 temp-alert"><i class="fas fa-exclamation-triangle"></i> Temperature outside optimal range (20-30°C)</div>');
            }
        }
    });
    
    // Humidity validation
    $('#humidity_percent').on('input', function() {
        var humidity = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.humidity-alert').remove();
        
        if (!isNaN(humidity)) {
            if (humidity < 50 || humidity > 70) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 humidity-alert"><i class="fas fa-info-circle"></i> Humidity outside optimal range (50-70%)</div>');
            }
        }
    });
});
</script>
@stop
