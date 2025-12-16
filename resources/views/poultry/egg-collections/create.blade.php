@extends('layouts.dashboard')

@section('title', 'Record Egg Collection')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-egg mr-2"></i>Record Egg Collection</h1>
            <p class="text-muted mb-0">Track daily egg production with comprehensive grading and quality assessment</p>
        </div>
        <div>
            <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Collections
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
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-egg"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Collection</span>
                    <span class="info-box-number">{{ number_format(\App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar-day"></i> Eggs collected
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Grade A Rate</span>
                    <span class="info-box-number">{{ number_format((\App\Models\EggCollection::whereDate('collection_date', today())->sum('grade_a_count') / max(\App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected'), 1)) * 100, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-award"></i> Quality eggs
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
                    <span class="info-box-text">Avg Production</span>
                    <span class="info-box-number">{{ number_format(\App\Models\EggCollection::whereDate('collection_date', '>=', now()->subDays(7))->avg('production_rate_percent') ?? 85, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> Last 7 days
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Damaged Rate</span>
                    <span class="info-box-number">{{ number_format((\App\Models\EggCollection::whereDate('collection_date', today())->sum('cracked_count') / max(\App\Models\EggCollection::whereDate('collection_date', today())->sum('total_eggs_collected'), 1)) * 100, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-times-circle"></i> Today
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Egg Collection Form -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Collection Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.egg-collections.store') }}" method="POST" id="eggCollectionForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Layer Batch <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('batch_id') is-invalid @enderror" 
                                            id="batch_id" 
                                            name="batch_id" 
                                            required>
                                        <option value="">Select Layer Batch</option>
                                        @foreach(\App\Models\PoultryBatch::where('status', 'active')->where('batch_type', 'layer')->with('farm', 'house')->get() as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-bird-count="{{ $batch->current_quantity }}"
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
                                    <label for="collection_date"><i class="fas fa-calendar-alt mr-1"></i>Collection Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('collection_date') is-invalid @enderror" 
                                           id="collection_date" 
                                           name="collection_date" 
                                           value="{{ old('collection_date', date('Y-m-d')) }}" 
                                           required>
                                    @error('collection_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="collection_time"><i class="fas fa-clock mr-1"></i>Collection Time</label>
                                    <select class="form-control @error('collection_time') is-invalid @enderror" 
                                            id="collection_time" 
                                            name="collection_time">
                                        <option value="morning" {{ old('collection_time') == 'morning' ? 'selected' : 'selected' }}>Morning</option>
                                        <option value="afternoon" {{ old('collection_time') == 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                                        <option value="evening" {{ old('collection_time') == 'evening' ? 'selected' : '' }}>Evening</option>
                                    </select>
                                    @error('collection_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="warehouse_id"><i class="fas fa-warehouse mr-1"></i>Storage Warehouse</label>
                                    <select class="form-control select2 @error('warehouse_id') is-invalid @enderror" 
                                            id="warehouse_id" 
                                            name="warehouse_id">
                                        <option value="">Select Warehouse</option>
                                        @foreach(\App\Models\PoultryWarehouse::where('status', 'active')->get() as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->warehouse_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Egg Grading & Quality -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-award mr-2"></i>Egg Grading & Quality</h5>
                            <hr>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Grading Standards:</strong> Grade A (Large, clean, perfect), Grade B (Medium, minor defects), Grade C (Small, irregular)
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-success">
                                    <div class="card-body text-white">
                                        <h6 class="card-title"><i class="fas fa-star mr-1"></i>Grade A</h6>
                                        <div class="form-group mb-0">
                                            <label for="grade_a_count" class="text-white">Count <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   class="form-control form-control-lg font-weight-bold" 
                                                   id="grade_a_count" 
                                                   name="grade_a_count" 
                                                   value="{{ old('grade_a_count', 0) }}" 
                                                   min="0"
                                                   placeholder="0"
                                                   required>
                                        </div>
                                        <small class="mt-1 d-block">Excellent quality</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-primary">
                                    <div class="card-body text-white">
                                        <h6 class="card-title"><i class="fas fa-thumbs-up mr-1"></i>Grade B</h6>
                                        <div class="form-group mb-0">
                                            <label for="grade_b_count" class="text-white">Count</label>
                                            <input type="number" 
                                                   class="form-control form-control-lg font-weight-bold" 
                                                   id="grade_b_count" 
                                                   name="grade_b_count" 
                                                   value="{{ old('grade_b_count', 0) }}" 
                                                   min="0"
                                                   placeholder="0">
                                        </div>
                                        <small class="mt-1 d-block">Good quality</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-warning">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-circle mr-1"></i>Grade C</h6>
                                        <div class="form-group mb-0">
                                            <label for="grade_c_count">Count</label>
                                            <input type="number" 
                                                   class="form-control form-control-lg font-weight-bold" 
                                                   id="grade_c_count" 
                                                   name="grade_c_count" 
                                                   value="{{ old('grade_c_count', 0) }}" 
                                                   min="0"
                                                   placeholder="0">
                                        </div>
                                        <small class="mt-1 d-block">Small eggs</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card bg-danger">
                                    <div class="card-body text-white">
                                        <h6 class="card-title"><i class="fas fa-times-circle mr-1"></i>Cracked</h6>
                                        <div class="form-group mb-0">
                                            <label for="cracked_count" class="text-white">Count</label>
                                            <input type="number" 
                                                   class="form-control form-control-lg font-weight-bold" 
                                                   id="cracked_count" 
                                                   name="cracked_count" 
                                                   value="{{ old('cracked_count', 0) }}" 
                                                   min="0"
                                                   placeholder="0">
                                        </div>
                                        <small class="mt-1 d-block">Damaged eggs</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dirty_count"><i class="fas fa-broom mr-1"></i>Dirty Eggs</label>
                                    <input type="number" 
                                           class="form-control @error('dirty_count') is-invalid @enderror" 
                                           id="dirty_count" 
                                           name="dirty_count" 
                                           value="{{ old('dirty_count', 0) }}" 
                                           min="0"
                                           placeholder="0">
                                    @error('dirty_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Need cleaning</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_eggs"><i class="fas fa-calculator mr-1"></i>Total Eggs <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control form-control-lg bg-light font-weight-bold @error('total_eggs') is-invalid @enderror" 
                                           id="total_eggs" 
                                           name="total_eggs" 
                                           value="{{ old('total_eggs', 0) }}" 
                                           min="0"
                                           readonly
                                           required>
                                    @error('total_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Auto-calculated sum</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="number_of_trays"><i class="fas fa-boxes mr-1"></i>Trays</label>
                                    <input type="number" 
                                           class="form-control form-control-lg bg-light font-weight-bold" 
                                           id="number_of_trays" 
                                           name="number_of_trays" 
                                           value="{{ old('number_of_trays', 0) }}" 
                                           min="0"
                                           readonly>
                                    <small class="form-text text-muted">30 eggs/tray</small>
                                </div>
                            </div>
                        </div>

                        <!-- Production Rate -->
                        <div class="alert alert-info">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-percentage mr-2"></i>Production Rate</h6>
                                    <p class="mb-0" id="production-rate-text">Enter data to calculate</p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h2 class="mb-0" id="production-rate-value">--%</h2>
                                    <small class="text-muted">Hen-Day Production</small>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-info mr-2"></i>Additional Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="average_weight_grams"><i class="fas fa-weight mr-1"></i>Average Weight (grams)</label>
                                    <input type="number" 
                                           class="form-control @error('average_weight_grams') is-invalid @enderror" 
                                           id="average_weight_grams" 
                                           name="average_weight_grams" 
                                           value="{{ old('average_weight_grams') }}" 
                                           step="0.1"
                                           min="0"
                                           placeholder="e.g., 55.5">
                                    @error('average_weight_grams')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Sample weight per egg</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="temperature"><i class="fas fa-temperature-high mr-1"></i>Storage Temperature (°C)</label>
                                    <input type="number" 
                                           class="form-control @error('temperature') is-invalid @enderror" 
                                           id="temperature" 
                                           name="temperature" 
                                           value="{{ old('temperature') }}" 
                                           step="0.1"
                                           placeholder="e.g., 12">
                                    @error('temperature')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Recommended: 10-15°C</small>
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
                                              placeholder="Any observations about egg quality, shell strength, color variations, collection issues, etc.">{{ old('notes') }}</textarea>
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
                                        <button type="submit" class="btn btn-warning btn-lg">
                                            <i class="fas fa-save mr-2"></i>Save Collection Record
                                        </button>
                                        <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Collection Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Collection Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="collection-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timing</div>
                                <small class="text-muted">Collect 2-3 times daily for freshness</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-hands text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Handling</div>
                                <small class="text-muted">Handle gently to prevent cracks</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-award text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Grading</div>
                                <small class="text-muted">Grade immediately after collection</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-snowflake text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Storage</div>
                                <small class="text-muted">Store in cool (10-15°C), dry place</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quality Standards -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Quality Standards
                    </h3>
                </div>
                <div class="card-body">
                    <div class="quality-standards">
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Grade A - Excellent</h6>
                            <ul class="mb-0 pl-3">
                                <li>Large size (58-63g)</li>
                                <li>Clean shell, no stains</li>
                                <li>Perfect oval shape</li>
                                <li>No defects or cracks</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-info-circle mr-2"></i>Grade B - Good</h6>
                            <ul class="mb-0 pl-3">
                                <li>Medium size (50-58g)</li>
                                <li>Minor shell imperfections</li>
                                <li>Slightly irregular shape</li>
                                <li>Clean or easily cleanable</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Grade C - Small</h6>
                            <ul class="mb-0 pl-3">
                                <li>Small size (<50g)</li>
                                <li>Irregular shape</li>
                                <li>May have minor defects</li>
                                <li>Suitable for processing</li>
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
.collection-guidelines, .quality-standards {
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

.card.bg-success .form-control,
.card.bg-primary .form-control,
.card.bg-warning .form-control,
.card.bg-danger .form-control {
    background-color: rgba(255, 255, 255, 0.9);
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
    
    // Auto-calculate total eggs and production rate
    function calculateTotals() {
        var gradeA = parseInt($('#grade_a_count').val()) || 0;
        var gradeB = parseInt($('#grade_b_count').val()) || 0;
        var gradeC = parseInt($('#grade_c_count').val()) || 0;
        var cracked = parseInt($('#cracked_count').val()) || 0;
        var dirty = parseInt($('#dirty_count').val()) || 0;
        
        // Total eggs
        var total = gradeA + gradeB + gradeC + cracked + dirty;
        $('#total_eggs').val(total);
        
        // Calculate trays (30 eggs per tray)
        var trays = Math.ceil(total / 30);
        $('#number_of_trays').val(trays);
        
        // Calculate production rate
        var birdCount = parseInt($('#batch_id').find(':selected').data('bird-count')) || 0;
        if (birdCount > 0 && total > 0) {
            var productionRate = ((total / birdCount) * 100).toFixed(2);
            $('#production-rate-value').text(productionRate + '%');
            
            // Color coding
            var rateClass = 'text-success';
            var status = 'Excellent!';
            
            if (productionRate >= 90) {
                rateClass = 'text-success';
                status = 'Excellent!';
            } else if (productionRate >= 80) {
                rateClass = 'text-info';
                status = 'Good';
            } else if (productionRate >= 70) {
                rateClass = 'text-warning';
                status = 'Fair';
            } else {
                rateClass = 'text-danger';
                status = 'Needs Improvement';
            }
            
            $('#production-rate-value').attr('class', 'mb-0 ' + rateClass);
            $('#production-rate-text').html('<strong>' + status + '</strong> - ' + productionRate + '% hen-day production rate');
        } else {
            $('#production-rate-value').text('--%');
            $('#production-rate-value').attr('class', 'mb-0');
            $('#production-rate-text').text('Select batch and enter egg counts');
        }
        
        // Quality analysis
        if (total > 0) {
            var gradeAPercent = (gradeA / total * 100).toFixed(1);
            var crackedPercent = (cracked / total * 100).toFixed(1);
            
            var $gradeAGroup = $('#grade_a_count').closest('.card-body');
            $gradeAGroup.find('.quality-alert').remove();
            
            if (gradeAPercent >= 85) {
                $gradeAGroup.append('<div class="alert alert-success alert-sm mt-2 quality-alert"><i class="fas fa-check-circle"></i> Excellent quality: ' + gradeAPercent + '% Grade A</div>');
            } else if (gradeAPercent < 70) {
                $gradeAGroup.append('<div class="alert alert-warning alert-sm mt-2 quality-alert"><i class="fas fa-exclamation-triangle"></i> Low Grade A rate: ' + gradeAPercent + '%</div>');
            }
            
            if (crackedPercent > 5) {
                var $crackedGroup = $('#cracked_count').closest('.card-body');
                $crackedGroup.find('.cracked-alert').remove();
                $crackedGroup.append('<div class="alert alert-danger alert-sm mt-2 cracked-alert"><i class="fas fa-exclamation-circle"></i> High damage rate: ' + crackedPercent + '%! Check handling.</div>');
            }
        }
    }
    
    // Temperature validation
    $('#temperature').on('input', function() {
        var temp = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.temp-alert').remove();
        
        if (!isNaN(temp)) {
            if (temp < 10 || temp > 15) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 temp-alert"><i class="fas fa-exclamation-triangle"></i> Temperature outside optimal range (10-15°C)</div>');
            }
        }
    });
    
    // Bind calculation to all egg count inputs
    $('#grade_a_count, #grade_b_count, #grade_c_count, #cracked_count, #dirty_count, #batch_id').on('input change', calculateTotals);
    
    // Initialize on page load
    calculateTotals();
});
</script>
@stop
