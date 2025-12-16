@extends('layouts.dashboard')

@section('title', 'Edit Weight Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Weight Record</h1>
            <p class="text-muted mb-0">Update weight record for {{ $weightRecord->cow->tag_id }} - {{ $weightRecord->cow->name ?? 'No Name' }}</p>
        </div>
        <div>
            <a href="{{ route('weight-records.show', $weightRecord) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('weight-records.update', $weightRecord) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Weight Record Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-weight mr-2"></i>
                        Weight Record Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cow_id">Animal <span class="text-danger">*</span></label>
                                <select name="cow_id" id="cow_id" class="form-control select2" required>
                                    <option value="">Select Animal</option>
                                    @foreach($cows as $cow)
                                        <option value="{{ $cow->id }}" {{ old('cow_id', $weightRecord->cow_id) == $cow->id ? 'selected' : '' }}>
                                            {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select an animal.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="record_date">Record Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="record_date" name="record_date" 
                                       value="{{ old('record_date', $weightRecord->record_date->format('Y-m-d')) }}" 
                                       required max="{{ date('Y-m-d') }}">
                                <div class="invalid-feedback">Please select a valid record date.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="weight">Weight <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="weight" name="weight" 
                                           value="{{ old('weight', $weightRecord->weight) }}" required
                                           step="0.1" min="0" max="2000" placeholder="0.0">
                                    <div class="input-group-append">
                                        <span class="input-group-text">kg</span>
                                    </div>
                                </div>
                                <div class="invalid-feedback">Please enter a valid weight.</div>
                                <small class="form-text text-muted">Enter weight in kilograms (kg)</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="measurement_method">Measurement Method</label>
                                <select class="form-control" id="measurement_method" name="measurement_method">
                                    <option value="">Select method</option>
                                    <option value="scale" {{ old('measurement_method', $weightRecord->measurement_method ?? '') == 'scale' ? 'selected' : '' }}>Digital Scale</option>
                                    <option value="tape" {{ old('measurement_method', $weightRecord->measurement_method ?? '') == 'tape' ? 'selected' : '' }}>Weight Tape</option>
                                    <option value="visual" {{ old('measurement_method', $weightRecord->measurement_method ?? '') == 'visual' ? 'selected' : '' }}>Visual Estimate</option>
                                    <option value="other" {{ old('measurement_method', $weightRecord->measurement_method ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        Additional Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes & Observations</label>
                                <textarea name="notes" id="notes" class="form-control" rows="4"
                                          placeholder="Any observations about the animal's condition, measurement conditions, or special notes...">{{ old('notes', $weightRecord->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Information -->
        <div class="col-lg-4">
            <!-- Animal Information Summary -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Animal Information</h3>
                </div>
                <div class="card-body">
                    <div class="animal-info">
                        <div class="text-center mb-3">
                            @if($weightRecord->cow->photo)
                                <img src="{{ $weightRecord->cow->photo_url }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-cow.jpg') }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                            <h5 class="mt-2">{{ $weightRecord->cow->tag_id }}</h5>
                            @if($weightRecord->cow->name)
                                <p class="text-muted">{{ $weightRecord->cow->name }}</p>
                            @endif
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Breed:</span>
                            <span class="font-weight-bold">{{ $weightRecord->cow->breed }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Age:</span>
                            <span class="font-weight-bold">{{ $weightRecord->cow->age }} years old</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Gender:</span>
                            <span class="badge badge-info">{{ ucfirst($weightRecord->cow->gender) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $weightRecord->cow->status == 'active' ? 'success' : ($weightRecord->cow->status == 'sold' ? 'warning' : 'danger') }}">
                                {{ ucfirst($weightRecord->cow->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weight Record Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Weight Record Summary</h3>
                </div>
                <div class="card-body">
                    <div class="weight-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Record ID:</span>
                            <span class="badge badge-primary">{{ $weightRecord->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Record Date:</span>
                            <span class="font-weight-bold">{{ $weightRecord->record_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days Ago:</span>
                            <span class="font-weight-bold">{{ $weightRecord->record_date->diffInDays() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Weight:</span>
                            <span class="font-weight-bold text-primary">{{ $weightRecord->weight }} kg</span>
                        </div>
                        @if($weightRecord->cow->birth_date)
                        <div class="d-flex justify-content-between">
                            <span>Age at Record:</span>
                            <span class="font-weight-bold">{{ $weightRecord->record_date->diffInMonths($weightRecord->cow->birth_date) }} months</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Weight Guidelines -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Weight Guidelines</h3>
                </div>
                <div class="card-body">
                    <div class="guidelines-list">
                        <div class="mb-3">
                            <strong class="text-success">Regular Monitoring</strong>
                            <br><small class="text-muted">Weigh animals monthly for optimal management</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Growth Tracking</strong>
                            <br><small class="text-muted">Monitor weight gain patterns over time</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Feeding Adjustments</strong>
                            <br><small class="text-muted">Adjust feed based on weight performance</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Health Indicator</strong>
                            <br><small class="text-muted">Weight changes indicate health status</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">Accuracy Important</strong>
                            <br><small class="text-muted">Use consistent measurement methods</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weight Ranges -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Typical Weight Ranges</h3>
                </div>
                <div class="card-body">
                    <div class="weight-ranges">
                        <div class="mb-2">
                            <strong>Birth Weight:</strong>
                            <br><small class="text-muted">25-45 kg</small>
                        </div>
                        <div class="mb-2">
                            <strong>3 Months:</strong>
                            <br><small class="text-muted">80-120 kg</small>
                        </div>
                        <div class="mb-2">
                            <strong>6 Months:</strong>
                            <br><small class="text-muted">150-200 kg</small>
                        </div>
                        <div class="mb-2">
                            <strong>12 Months:</strong>
                            <br><small class="text-muted">250-350 kg</small>
                        </div>
                        <div class="mb-0">
                            <strong>Adult (24+ months):</strong>
                            <br><small class="text-muted">400-600+ kg</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('weight-records.show', $weightRecord) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Weight Record
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@stop

@section('css')
<style>
.invalid-feedback {
    display: none;
}

.form-control:invalid ~ .invalid-feedback,
.was-validated .form-control:invalid ~ .invalid-feedback {
    display: block;
}

.was-validated .form-control:valid {
    border-color: #28a745;
}

.was-validated .form-control:invalid {
    border-color: #dc3545;
}

.animal-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.weight-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.guidelines-list {
    font-size: 0.9rem;
}

.weight-ranges {
    font-size: 0.9rem;
    background: #fff3cd;
    padding: 1rem;
    border-radius: 0.25rem;
}
</style>
@stop

@section('js')
<script>
// Form validation
(function() {
    'use strict';
    const form = document.querySelector('.needs-validation');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                toastr.error('Please fill in all required fields correctly.');
            }
            form.classList.add('was-validated');
        }, false);
    }
})();

// Weight input validation and suggestions
document.getElementById('weight').addEventListener('input', function() {
    const weight = parseFloat(this.value);
    const cowAge = {!! json_encode($weightRecord->cow->age ?? 0) !!};
    
    if (weight && cowAge) {
        let message = '';
        let className = '';
        
        if (cowAge < 1) { // Less than 1 year
            if (weight < 50) {
                message = 'Weight seems low for this age group';
                className = 'text-warning';
            } else if (weight > 300) {
                message = 'Weight seems high for this age group';
                className = 'text-warning';
            }
        } else if (cowAge >= 1 && cowAge < 2) { // 1-2 years
            if (weight < 200) {
                message = 'Weight seems low for this age group';
                className = 'text-warning';
            } else if (weight > 500) {
                message = 'Weight seems high for this age group';
                className = 'text-warning';
            }
        } else { // Adult (2+ years)
            if (weight < 350) {
                message = 'Weight seems low for an adult animal';
                className = 'text-warning';
            } else if (weight > 800) {
                message = 'Weight seems very high - please verify';
                className = 'text-danger';
            }
        }
        
        // Show/hide message
        let existingMessage = document.getElementById('weight-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        if (message) {
            const messageElement = document.createElement('small');
            messageElement.id = 'weight-message';
            messageElement.className = `form-text ${className}`;
            messageElement.textContent = message;
            this.parentNode.parentNode.appendChild(messageElement);
        }
    }
});

// Initialize select2
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: 'Select an animal',
        allowClear: true
    });
});
</script>
@stop
