@extends('layouts.dashboard')

@section('title', 'Record Harvest')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Record New Harvest</h1>
            <p class="text-muted mb-0">Track batch harvesting with quality grading and comprehensive processing details</p>
        </div>
        <div>
            <a href="{{ route('poultry.harvests.index') }}" class="btn btn-secondary">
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
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-truck-loading"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Harvested</span>
                    <span class="info-box-number">{{ number_format(\App\Models\HarvestRecord::sum('birds_harvested') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-drumstick-bite"></i> All time
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Weight</span>
                    <span class="info-box-number">{{ number_format(\App\Models\HarvestRecord::avg('average_weight_kg') ?? 2.5, 2) }} KG</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-balance-scale"></i> Per bird
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Grade A Rate</span>
                    <span class="info-box-number">{{ number_format((\App\Models\HarvestRecord::sum('grade_a_count') / max(\App\Models\HarvestRecord::sum('birds_harvested'), 1)) * 100, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-award"></i> Quality
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-percent"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dressing %</span>
                    <span class="info-box-number">{{ number_format(\App\Models\HarvestRecord::avg('dressing_percentage') ?? 72, 1) }}%</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-pie"></i> Average
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <form action="{{ route('poultry.harvests.store') }}" method="POST" id="harvestForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-1"></i>
                            Harvest Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-clipboard mr-2"></i>Basic Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select name="batch_id" id="batch_id" class="form-control select2 @error('batch_id') is-invalid @enderror" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                data-birds="{{ $batch->current_quantity }}"
                                                data-age="{{ $batch->current_age }}"
                                                {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_code }} - {{ ucfirst($batch->batch_type) }} 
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
                                    <label for="harvest_date"><i class="fas fa-calendar-alt mr-1"></i>Harvest Date <span class="text-danger">*</span></label>
                                    <input type="date" name="harvest_date" id="harvest_date" 
                                        class="form-control @error('harvest_date') is-invalid @enderror" 
                                        value="{{ old('harvest_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                                    @error('harvest_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Weight Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-weight mr-2"></i>Weight Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="birds_harvested"><i class="fas fa-drumstick-bite mr-1"></i>Birds Harvested <span class="text-danger">*</span></label>
                                    <input type="number" name="birds_harvested" id="birds_harvested" 
                                        class="form-control @error('birds_harvested') is-invalid @enderror" 
                                        value="{{ old('birds_harvested') }}" required min="1" step="1" placeholder="Number of birds">
                                    @error('birds_harvested')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_live_weight_kg"><i class="fas fa-balance-scale mr-1"></i>Total Live Weight (KG) <span class="text-danger">*</span></label>
                                    <input type="number" name="total_live_weight_kg" id="total_live_weight_kg" 
                                        class="form-control @error('total_live_weight_kg') is-invalid @enderror" 
                                        value="{{ old('total_live_weight_kg') }}" required min="0" step="0.01" placeholder="Before processing">
                                    @error('total_live_weight_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="average_weight_kg"><i class="fas fa-calculator mr-1"></i>Avg Weight/Bird (KG)</label>
                                    <input type="number" name="average_weight_kg" id="average_weight_kg" 
                                        class="form-control bg-light" value="{{ old('average_weight_kg') }}" 
                                        min="0" step="0.001" readonly>
                                    <small class="form-text text-muted">Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="processed_weight_kg"><i class="fas fa-cut mr-1"></i>Processed Weight (KG)</label>
                                    <input type="number" name="processed_weight_kg" id="processed_weight_kg" 
                                        class="form-control @error('processed_weight_kg') is-invalid @enderror" 
                                        value="{{ old('processed_weight_kg') }}" min="0" step="0.01" placeholder="After dressing/processing">
                                    @error('processed_weight_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dressing_percentage"><i class="fas fa-percent mr-1"></i>Dressing Percentage (%)</label>
                                    <input type="number" name="dressing_percentage" id="dressing_percentage" 
                                        class="form-control bg-light" value="{{ old('dressing_percentage') }}" 
                                        min="0" max="100" step="0.01" readonly>
                                    <small class="form-text text-muted">Auto-calculated (Target: 70-75%)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Quality Grading -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-award mr-2"></i>Quality Grading</h5>
                            <hr>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Grading Standards:</strong> Grade A (Premium quality), Grade B (Standard quality), Grade C (Below standard)
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-success">
                                    <div class="card-body text-white">
                                        <h6 class="card-title"><i class="fas fa-star mr-1"></i>Grade A (Premium)</h6>
                                        <div class="form-group mb-2">
                                            <label for="grade_a_count" class="text-white">Count</label>
                                            <input type="number" name="grade_a_count" id="grade_a_count" 
                                                class="form-control" value="{{ old('grade_a_count', 0) }}" 
                                                min="0" step="1" placeholder="Birds">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="grade_a_weight_kg" class="text-white">Weight (KG)</label>
                                            <input type="number" name="grade_a_weight_kg" id="grade_a_weight_kg" 
                                                class="form-control" value="{{ old('grade_a_weight_kg', 0) }}" 
                                                min="0" step="0.01" placeholder="0.00">
                                        </div>
                                        <div class="mt-2">
                                            <small>Percentage: <strong id="grade_a_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-primary">
                                    <div class="card-body text-white">
                                        <h6 class="card-title"><i class="fas fa-thumbs-up mr-1"></i>Grade B (Standard)</h6>
                                        <div class="form-group mb-2">
                                            <label for="grade_b_count" class="text-white">Count</label>
                                            <input type="number" name="grade_b_count" id="grade_b_count" 
                                                class="form-control" value="{{ old('grade_b_count', 0) }}" 
                                                min="0" step="1" placeholder="Birds">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="grade_b_weight_kg" class="text-white">Weight (KG)</label>
                                            <input type="number" name="grade_b_weight_kg" id="grade_b_weight_kg" 
                                                class="form-control" value="{{ old('grade_b_weight_kg', 0) }}" 
                                                min="0" step="0.01" placeholder="0.00">
                                        </div>
                                        <div class="mt-2">
                                            <small>Percentage: <strong id="grade_b_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-warning">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-minus-circle mr-1"></i>Grade C (Below Std)</h6>
                                        <div class="form-group mb-2">
                                            <label for="grade_c_count">Count</label>
                                            <input type="number" name="grade_c_count" id="grade_c_count" 
                                                class="form-control" value="{{ old('grade_c_count', 0) }}" 
                                                min="0" step="1" placeholder="Birds">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label for="grade_c_weight_kg">Weight (KG)</label>
                                            <input type="number" name="grade_c_weight_kg" id="grade_c_weight_kg" 
                                                class="form-control" value="{{ old('grade_c_weight_kg', 0) }}" 
                                                min="0" step="0.01" placeholder="0.00">
                                        </div>
                                        <div class="mt-2">
                                            <small>Percentage: <strong id="grade_c_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejected_count"><i class="fas fa-ban mr-1"></i>Rejected Count</label>
                                    <input type="number" name="rejected_count" id="rejected_count" 
                                        class="form-control @error('rejected_count') is-invalid @enderror" 
                                        value="{{ old('rejected_count', 0) }}" min="0" step="1" placeholder="Birds rejected">
                                    @error('rejected_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Birds rejected for quality issues</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-warning mt-4" id="grade_validation_alert" style="display:none;">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    Total graded doesn't match harvested count!
                                </div>
                            </div>
                        </div>

                        <!-- Cost Information -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-money-bill-wave mr-2"></i>Cost Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvest_cost"><i class="fas fa-truck mr-1"></i>Harvest Cost (KES)</label>
                                    <input type="number" name="harvest_cost" id="harvest_cost" 
                                        class="form-control @error('harvest_cost') is-invalid @enderror" 
                                        value="{{ old('harvest_cost', 0) }}" min="0" step="0.01" placeholder="Labor, transportation">
                                    @error('harvest_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="processing_cost"><i class="fas fa-cogs mr-1"></i>Processing Cost (KES)</label>
                                    <input type="number" name="processing_cost" id="processing_cost" 
                                        class="form-control @error('processing_cost') is-invalid @enderror" 
                                        value="{{ old('processing_cost', 0) }}" min="0" step="0.01" placeholder="Slaughter, dressing, packaging">
                                    @error('processing_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <strong>Total Cost</strong>
                                            <h4 id="total_cost_display" class="mb-0">KES 0.00</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Cost per Bird</strong>
                                            <h4 id="cost_per_bird_display" class="mb-0">KES 0.00</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Cost per KG</strong>
                                            <h4 id="cost_per_kg_display" class="mb-0">KES 0.00</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" rows="3" 
                                        class="form-control @error('notes') is-invalid @enderror" 
                                        placeholder="Any harvest observations, quality issues, or special notes...">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Harvest Record
                                        </button>
                                        <a href="{{ route('poultry.harvests.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col-lg-8 -->

            <div class="col-lg-4">
                <!-- Quality Rating -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-star mr-1"></i>
                            Quality Assessment
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="quality_rating">Overall Quality Rating</label>
                            <select name="quality_rating" id="quality_rating" class="form-control @error('quality_rating') is-invalid @enderror">
                                <option value="">Select Rating</option>
                                <option value="excellent" {{ old('quality_rating') == 'excellent' ? 'selected' : '' }}>
                                    <i class="fas fa-star"></i> Excellent (>80% Grade A)
                                </option>
                                <option value="good" {{ old('quality_rating') == 'good' ? 'selected' : '' }}>
                                    Good (60-80% Grade A)
                                </option>
                                <option value="fair" {{ old('quality_rating') == 'fair' ? 'selected' : '' }}>
                                    Fair (40-60% Grade A)
                                </option>
                                <option value="poor" {{ old('quality_rating') == 'poor' ? 'selected' : '' }}>
                                    Poor (<40% Grade A)
                                </option>
                            </select>
                            @error('quality_rating')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="quality_notes">Quality Notes</label>
                            <textarea name="quality_notes" id="quality_notes" rows="4" 
                                class="form-control @error('quality_notes') is-invalid @enderror" 
                                placeholder="Describe any quality issues, defects, or observations...">{{ old('quality_notes') }}</textarea>
                            @error('quality_notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="supervisor_id">Supervisor</label>
                            <select name="supervisor_id" id="supervisor_id" class="form-control @error('supervisor_id') is-invalid @enderror">
                                <option value="">Select Supervisor</option>
                                @foreach($supervisors ?? [] as $supervisor)
                                    <option value="{{ $supervisor->id }}" {{ old('supervisor_id') == $supervisor->id ? 'selected' : '' }}>
                                        {{ $supervisor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supervisor_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- /.card -->

                <!-- Harvest Guidelines -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-lightbulb mr-1"></i>
                            Harvest Guidelines
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="harvest-guidelines">
                            <div class="alert alert-info alert-sm">
                                <h6><i class="fas fa-check-circle mr-2"></i>Best Practices</h6>
                                <ul class="mb-0 pl-3">
                                    <li>Harvest during cool hours (early morning)</li>
                                    <li>Withhold feed 8-12 hours before</li>
                                    <li>Handle birds gently to minimize stress</li>
                                    <li>Grade immediately after processing</li>
                                </ul>
                            </div>
                            
                            <div class="alert alert-warning alert-sm">
                                <h6><i class="fas fa-exclamation-triangle mr-2"></i>Quality Standards</h6>
                                <ul class="mb-0 pl-3">
                                    <li>Grade A: Well-finished, no defects</li>
                                    <li>Grade B: Acceptable quality, minor defects</li>
                                    <li>Grade C: Below standard, processing only</li>
                                    <li>Target dressing %: 70-75%</li>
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
    </form>
@stop

@section('css')
<style>
.harvest-guidelines {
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

.bg-light {
    background-color: #f8f9fa !important;
}

.card.bg-success .form-control,
.card.bg-primary .form-control,
.card.bg-warning .form-control {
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
    
    // Calculate average weight
    function calculateAverageWeight() {
        const birds = parseFloat($('#birds_harvested').val()) || 0;
        const totalWeight = parseFloat($('#total_live_weight_kg').val()) || 0;
        
        if (birds > 0 && totalWeight > 0) {
            const avgWeight = totalWeight / birds;
            $('#average_weight_kg').val(avgWeight.toFixed(3));
        } else {
            $('#average_weight_kg').val('');
        }
    }

    // Calculate dressing percentage
    function calculateDressingPercentage() {
        const liveWeight = parseFloat($('#total_live_weight_kg').val()) || 0;
        const processedWeight = parseFloat($('#processed_weight_kg').val()) || 0;
        
        if (liveWeight > 0 && processedWeight > 0) {
            const dressingPct = (processedWeight / liveWeight) * 100;
            $('#dressing_percentage').val(dressingPct.toFixed(2));
            
            // Alert if below target
            var $group = $('#dressing_percentage').closest('.form-group');
            $group.find('.dressing-alert').remove();
            
            if (dressingPct < 70) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 dressing-alert"><i class="fas fa-exclamation-triangle"></i> Below target dressing percentage</div>');
            } else if (dressingPct > 75) {
                $group.append('<div class="alert alert-info alert-sm mt-2 dressing-alert"><i class="fas fa-info-circle"></i> Above average dressing percentage</div>');
            }
        } else {
            $('#dressing_percentage').val('');
        }
    }

    // Calculate grade percentages
    function calculateGradePercentages() {
        const birds = parseFloat($('#birds_harvested').val()) || 0;
        const rejected = parseFloat($('#rejected_count').val()) || 0;
        const gradeableBirds = birds - rejected;
        
        const gradeA = parseFloat($('#grade_a_count').val()) || 0;
        const gradeB = parseFloat($('#grade_b_count').val()) || 0;
        const gradeC = parseFloat($('#grade_c_count').val()) || 0;
        
        if (gradeableBirds > 0) {
            const pctA = (gradeA / gradeableBirds) * 100;
            const pctB = (gradeB / gradeableBirds) * 100;
            const pctC = (gradeC / gradeableBirds) * 100;
            
            $('#grade_a_percentage').text(pctA.toFixed(1) + '%');
            $('#grade_b_percentage').text(pctB.toFixed(1) + '%');
            $('#grade_c_percentage').text(pctC.toFixed(1) + '%');
            
            // Auto-suggest quality rating
            if (pctA > 80) {
                $('#quality_rating').val('excellent');
            } else if (pctA >= 60) {
                $('#quality_rating').val('good');
            } else if (pctA >= 40) {
                $('#quality_rating').val('fair');
            } else if (pctA < 40 && gradeA > 0) {
                $('#quality_rating').val('poor');
            }
        }
        
        // Validate totals
        const totalGraded = gradeA + gradeB + gradeC + rejected;
        if (birds > 0 && totalGraded !== birds && totalGraded > 0) {
            $('#grade_validation_alert').show();
        } else {
            $('#grade_validation_alert').hide();
        }
    }

    // Calculate costs
    function calculateCosts() {
        const harvestCost = parseFloat($('#harvest_cost').val()) || 0;
        const processingCost = parseFloat($('#processing_cost').val()) || 0;
        const totalCost = harvestCost + processingCost;
        
        const birds = parseFloat($('#birds_harvested').val()) || 0;
        const processedWeight = parseFloat($('#processed_weight_kg').val()) || 0;
        
        $('#total_cost_display').text('KES ' + totalCost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        
        if (birds > 0) {
            const costPerBird = totalCost / birds;
            $('#cost_per_bird_display').text('KES ' + costPerBird.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        } else {
            $('#cost_per_bird_display').text('KES 0.00');
        }
        
        if (processedWeight > 0) {
            const costPerKg = totalCost / processedWeight;
            $('#cost_per_kg_display').text('KES ' + costPerKg.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        } else {
            $('#cost_per_kg_display').text('KES 0.00');
        }
    }

    // Event listeners
    $('#birds_harvested, #total_live_weight_kg').on('input', function() {
        calculateAverageWeight();
        calculateGradePercentages();
        calculateCosts();
    });

    $('#processed_weight_kg').on('input', function() {
        calculateDressingPercentage();
        calculateCosts();
    });

    $('#grade_a_count, #grade_b_count, #grade_c_count, #rejected_count').on('input', function() {
        calculateGradePercentages();
    });

    $('#harvest_cost, #processing_cost').on('input', function() {
        calculateCosts();
    });

    // Batch selection
    $('#batch_id').on('change', function() {
        const selected = $(this).find(':selected');
        const birds = selected.data('birds');
        
        if (birds) {
            // Optionally pre-fill birds to harvest
            // $('#birds_harvested').val(birds);
            // calculateAverageWeight();
        }
    });

    // Form validation
    $('#harvestForm').on('submit', function(e) {
        const birds = parseFloat($('#birds_harvested').val()) || 0;
        const gradeA = parseFloat($('#grade_a_count').val()) || 0;
        const gradeB = parseFloat($('#grade_b_count').val()) || 0;
        const gradeC = parseFloat($('#grade_c_count').val()) || 0;
        const rejected = parseFloat($('#rejected_count').val()) || 0;
        const totalGraded = gradeA + gradeB + gradeC + rejected;
        
        if (totalGraded > 0 && totalGraded !== birds) {
            if (!confirm('Total graded birds (' + totalGraded + ') does not match birds harvested (' + birds + '). Continue anyway?')) {
                e.preventDefault();
                return false;
            }
        }
    });

    // Initial calculations
    calculateAverageWeight();
    calculateDressingPercentage();
    calculateGradePercentages();
    calculateCosts();
});
</script>
@stop
