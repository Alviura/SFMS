@extends('layouts.dashboard')

@section('title', 'Edit Harvest Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Edit Harvest Record</h1>
            <p class="text-muted mb-0">Update batch harvesting information</p>
        </div>
        <div>
            <a href="{{ route('poultry.harvests.show', $harvest) }}" class="btn btn-info">
                <i class="fas fa-eye mr-2"></i>View Details
            </a>
            <a href="{{ route('poultry.harvests.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.harvests.update', $harvest) }}" method="POST" id="harvestForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Main Information -->
            <div class="col-md-8">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Basic Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <input type="text" class="form-control bg-light" 
                                        value="{{ $harvest->batch->batch_number }} - {{ $harvest->batch->batch_type }}" readonly>
                                    <small class="form-text text-muted">Batch cannot be changed</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvest_date">Harvest Date <span class="text-danger">*</span></label>
                                    <input type="date" name="harvest_date" id="harvest_date" 
                                        class="form-control @error('harvest_date') is-invalid @enderror" 
                                        value="{{ old('harvest_date', $harvest->harvest_date->format('Y-m-d')) }}" 
                                        required max="{{ date('Y-m-d') }}">
                                    @error('harvest_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="birds_harvested">Birds Harvested <span class="text-danger">*</span></label>
                                    <input type="number" name="birds_harvested" id="birds_harvested" 
                                        class="form-control @error('birds_harvested') is-invalid @enderror" 
                                        value="{{ old('birds_harvested', $harvest->birds_harvested) }}" 
                                        required min="1" step="1">
                                    @error('birds_harvested')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_live_weight_kg">Total Live Weight (kg) <span class="text-danger">*</span></label>
                                    <input type="number" name="total_live_weight_kg" id="total_live_weight_kg" 
                                        class="form-control @error('total_live_weight_kg') is-invalid @enderror" 
                                        value="{{ old('total_live_weight_kg', $harvest->total_live_weight_kg) }}" 
                                        required min="0" step="0.01">
                                    @error('total_live_weight_kg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="average_weight_kg">Avg Weight per Bird (kg)</label>
                                    <input type="number" name="average_weight_kg" id="average_weight_kg" 
                                        class="form-control bg-light" 
                                        value="{{ old('average_weight_kg', $harvest->average_weight_kg) }}" 
                                        min="0" step="0.001" readonly>
                                    <small class="form-text text-muted">Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="processed_weight_kg">Processed Weight (kg)</label>
                                    <input type="number" name="processed_weight_kg" id="processed_weight_kg" 
                                        class="form-control @error('processed_weight_kg') is-invalid @enderror" 
                                        value="{{ old('processed_weight_kg', $harvest->processed_weight_kg) }}" 
                                        min="0" step="0.01">
                                    @error('processed_weight_kg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dressing_percentage">Dressing Percentage (%)</label>
                                    <input type="number" name="dressing_percentage" id="dressing_percentage" 
                                        class="form-control bg-light" 
                                        value="{{ old('dressing_percentage', $harvest->dressing_percentage) }}" 
                                        min="0" max="100" step="0.01" readonly>
                                    <small class="form-text text-muted">Auto-calculated</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quality Grading -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-award mr-1"></i>Quality Grading</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-success">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-star mr-1"></i>Grade A</h5>
                                        <div class="form-group mb-2">
                                            <label for="grade_a_count">Count</label>
                                            <input type="number" name="grade_a_count" id="grade_a_count" 
                                                class="form-control" 
                                                value="{{ old('grade_a_count', $harvest->grade_a_count) }}" 
                                                min="0" step="1">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="grade_a_weight_kg">Weight (kg)</label>
                                            <input type="number" name="grade_a_weight_kg" id="grade_a_weight_kg" 
                                                class="form-control" 
                                                value="{{ old('grade_a_weight_kg', $harvest->grade_a_weight_kg) }}" 
                                                min="0" step="0.01">
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-white">Percentage: <strong id="grade_a_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-primary">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-thumbs-up mr-1"></i>Grade B</h5>
                                        <div class="form-group mb-2">
                                            <label for="grade_b_count">Count</label>
                                            <input type="number" name="grade_b_count" id="grade_b_count" 
                                                class="form-control" 
                                                value="{{ old('grade_b_count', $harvest->grade_b_count) }}" 
                                                min="0" step="1">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="grade_b_weight_kg">Weight (kg)</label>
                                            <input type="number" name="grade_b_weight_kg" id="grade_b_weight_kg" 
                                                class="form-control" 
                                                value="{{ old('grade_b_weight_kg', $harvest->grade_b_weight_kg) }}" 
                                                min="0" step="0.01">
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-white">Percentage: <strong id="grade_b_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-warning">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-minus-circle mr-1"></i>Grade C</h5>
                                        <div class="form-group mb-2">
                                            <label for="grade_c_count">Count</label>
                                            <input type="number" name="grade_c_count" id="grade_c_count" 
                                                class="form-control" 
                                                value="{{ old('grade_c_count', $harvest->grade_c_count) }}" 
                                                min="0" step="1">
                                        </div>
                                        <div class="form-group mb-2">
                                            <label for="grade_c_weight_kg">Weight (kg)</label>
                                            <input type="number" name="grade_c_weight_kg" id="grade_c_weight_kg" 
                                                class="form-control" 
                                                value="{{ old('grade_c_weight_kg', $harvest->grade_c_weight_kg) }}" 
                                                min="0" step="0.01">
                                        </div>
                                        <div class="mt-2">
                                            <small>Percentage: <strong id="grade_c_percentage">0%</strong></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rejected_count">Rejected Count</label>
                                    <input type="number" name="rejected_count" id="rejected_count" 
                                        class="form-control @error('rejected_count') is-invalid @enderror" 
                                        value="{{ old('rejected_count', $harvest->rejected_count) }}" 
                                        min="0" step="1">
                                    @error('rejected_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-warning mt-4" id="grade_validation_alert" style="display:none;">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <strong>Warning:</strong> Total graded birds doesn't match harvested count!
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cost Information -->
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-dollar-sign mr-1"></i>Cost Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvest_cost">Harvest Cost (KES)</label>
                                    <input type="number" name="harvest_cost" id="harvest_cost" 
                                        class="form-control @error('harvest_cost') is-invalid @enderror" 
                                        value="{{ old('harvest_cost', $harvest->harvest_cost) }}" 
                                        min="0" step="0.01">
                                    @error('harvest_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="processing_cost">Processing Cost (KES)</label>
                                    <input type="number" name="processing_cost" id="processing_cost" 
                                        class="form-control @error('processing_cost') is-invalid @enderror" 
                                        value="{{ old('processing_cost', $harvest->processing_cost) }}" 
                                        min="0" step="0.01">
                                    @error('processing_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Total Cost:</strong>
                                            <h4 id="total_cost_display">KES 0.00</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Cost per Bird:</strong>
                                            <h4 id="cost_per_bird_display">KES 0.00</h4>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Cost per Kg:</strong>
                                            <h4 id="cost_per_kg_display">KES 0.00</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Panel -->
            <div class="col-md-4">
                <!-- Quality Rating -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-star mr-1"></i>Quality Rating</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="quality_rating">Overall Quality</label>
                            <select name="quality_rating" id="quality_rating" class="form-control @error('quality_rating') is-invalid @enderror">
                                <option value="">Select Rating</option>
                                <option value="excellent" {{ old('quality_rating', $harvest->quality_rating) == 'excellent' ? 'selected' : '' }}>
                                    Excellent (>80% Grade A)
                                </option>
                                <option value="good" {{ old('quality_rating', $harvest->quality_rating) == 'good' ? 'selected' : '' }}>
                                    Good (60-80% Grade A)
                                </option>
                                <option value="fair" {{ old('quality_rating', $harvest->quality_rating) == 'fair' ? 'selected' : '' }}>
                                    Fair (40-60% Grade A)
                                </option>
                                <option value="poor" {{ old('quality_rating', $harvest->quality_rating) == 'poor' ? 'selected' : '' }}>
                                    Poor (<40% Grade A)
                                </option>
                            </select>
                            @error('quality_rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="quality_notes">Quality Notes</label>
                            <textarea name="quality_notes" id="quality_notes" rows="4" 
                                class="form-control @error('quality_notes') is-invalid @enderror" 
                                placeholder="Note any quality issues...">{{ old('quality_notes', $harvest->quality_notes) }}</textarea>
                            @error('quality_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Personnel -->
                <div class="card card-secondary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-users mr-1"></i>Personnel</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="supervisor_id">Supervisor</label>
                            <select name="supervisor_id" id="supervisor_id" class="form-control @error('supervisor_id') is-invalid @enderror">
                                <option value="">Select Supervisor</option>
                                @foreach($supervisors ?? [] as $supervisor)
                                    <option value="{{ $supervisor->id }}" 
                                        {{ old('supervisor_id', $harvest->supervisor_id) == $supervisor->id ? 'selected' : '' }}>
                                        {{ $supervisor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supervisor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div class="card card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <textarea name="notes" id="notes" rows="5" 
                                class="form-control @error('notes') is-invalid @enderror" 
                                placeholder="Add any additional notes...">{{ old('notes', $harvest->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card card-outline elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-2"></i>Update Harvest Record
                        </button>
                        <a href="{{ route('poultry.harvests.show', $harvest) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('css')
<style>
.card-body label {
    font-weight: 600;
}
.bg-light {
    background-color: #f4f6f9 !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Same JavaScript as create form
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

    function calculateDressingPercentage() {
        const liveWeight = parseFloat($('#total_live_weight_kg').val()) || 0;
        const processedWeight = parseFloat($('#processed_weight_kg').val()) || 0;
        
        if (liveWeight > 0 && processedWeight > 0) {
            const dressingPct = (processedWeight / liveWeight) * 100;
            $('#dressing_percentage').val(dressingPct.toFixed(2));
        } else {
            $('#dressing_percentage').val('');
        }
    }

    function calculateGradePercentages() {
        const birds = parseFloat($('#birds_harvested').val()) || 0;
        const rejected = parseFloat($('#rejected_count').val()) || 0;
        const gradeablebirds = birds - rejected;
        
        const gradeA = parseFloat($('#grade_a_count').val()) || 0;
        const gradeB = parseFloat($('#grade_b_count').val()) || 0;
        const gradeC = parseFloat($('#grade_c_count').val()) || 0;
        
        if (gradeablebirds > 0) {
            const pctA = (gradeA / gradeablebirds) * 100;
            const pctB = (gradeB / gradeablebirds) * 100;
            const pctC = (gradeC / gradeablebirds) * 100;
            
            $('#grade_a_percentage').text(pctA.toFixed(1) + '%');
            $('#grade_b_percentage').text(pctB.toFixed(1) + '%');
            $('#grade_c_percentage').text(pctC.toFixed(1) + '%');
        }
        
        const totalGraded = gradeA + gradeB + gradeC + rejected;
        if (birds > 0 && totalGraded !== birds && totalGraded > 0) {
            $('#grade_validation_alert').show();
        } else {
            $('#grade_validation_alert').hide();
        }
    }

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

    // Initial calculations
    calculateAverageWeight();
    calculateDressingPercentage();
    calculateGradePercentages();
    calculateCosts();
});
</script>
@stop
