@extends('layouts.dashboard')

@section('title', 'Edit Insemination')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Insemination</h1>
            <p class="text-muted mb-0">Update insemination record for {{ $insemination->cow->tag_id }} - {{ $insemination->cow->name ?? 'No Name' }}</p>
        </div>
        <div>
            <a href="{{ route('inseminations.show', $insemination) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('inseminations.update', $insemination) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Insemination Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dna mr-2"></i>
                        Insemination Details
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
                                        <option value="{{ $cow->id }}" {{ old('cow_id', $insemination->cow_id) == $cow->id ? 'selected' : '' }}>
                                            {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select an animal.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="insemination_date">Insemination Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="insemination_date" name="insemination_date" 
                                       value="{{ old('insemination_date', $insemination->insemination_date->format('Y-m-d')) }}" 
                                       required max="{{ date('Y-m-d') }}">
                                <div class="invalid-feedback">Please select a valid insemination date.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="semen_type">Semen Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="semen_type" name="semen_type" required>
                                    <option value="">Select Semen Type</option>
                                    <option value="fresh" {{ old('semen_type', $insemination->semen_type) == 'fresh' ? 'selected' : '' }}>Fresh Semen</option>
                                    <option value="frozen" {{ old('semen_type', $insemination->semen_type) == 'frozen' ? 'selected' : '' }}>Frozen Semen</option>
                                    <option value="sexed" {{ old('semen_type', $insemination->semen_type) == 'sexed' ? 'selected' : '' }}>Sexed Semen</option>
                                    <option value="conventional" {{ old('semen_type', $insemination->semen_type) == 'conventional' ? 'selected' : '' }}>Conventional</option>
                                </select>
                                <div class="invalid-feedback">Please select the semen type.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="pending" {{ old('status', $insemination->status) == 'pending' ? 'selected' : '' }}>Pending Confirmation</option>
                                    <option value="successful" {{ old('status', $insemination->status) == 'successful' ? 'selected' : '' }}>Successful/Pregnant</option>
                                    <option value="failed" {{ old('status', $insemination->status) == 'failed' ? 'selected' : '' }}>Failed/Not Pregnant</option>
                                </select>
                                <div class="invalid-feedback">Please select the status.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="inseminator">Performed By</label>
                                <input type="text" class="form-control" id="inseminator" name="inseminator" 
                                       value="{{ old('inseminator', $insemination->inseminator) }}"
                                       placeholder="Veterinarian or AI Technician">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="insemination_cost">Service Cost (KSh)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">KSh</span>
                                    </div>
                                    <input type="number" class="form-control" id="insemination_cost" name="insemination_cost" 
                                           value="{{ old('insemination_cost', $insemination->insemination_cost) }}" 
                                           step="0.01" min="0" placeholder="0.00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bull & Semen Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-male mr-2"></i>
                        Bull & Semen Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bull_name">Bull Name</label>
                                <input type="text" class="form-control" id="bull_name" name="bull_name" 
                                       value="{{ old('bull_name', $insemination->bull_name) }}"
                                       placeholder="e.g. HOSTEIN-123, JERSEY-456">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bull_breed">Bull Breed</label>
                                <input type="text" class="form-control" id="bull_breed" name="bull_breed" 
                                       value="{{ old('bull_breed', $insemination->bull_breed) }}"
                                       placeholder="e.g. Holstein, Jersey, Angus">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="straw_batch_number">Straw/Batch Number</label>
                                <input type="text" class="form-control" id="straw_batch_number" name="straw_batch_number" 
                                       value="{{ old('straw_batch_number', $insemination->straw_batch_number) }}"
                                       placeholder="Semen straw batch identification">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="semen_supplier">Semen Supplier</label>
                                <input type="text" class="form-control" id="semen_supplier" name="semen_supplier" 
                                       value="{{ old('semen_supplier', $insemination->semen_supplier ?? '') }}"
                                       placeholder="AI Company or Supplier">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedule & Follow-up -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Schedule & Follow-up
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expected_pregnancy_check_date">Expected Pregnancy Check</label>
                                <input type="date" class="form-control" id="expected_pregnancy_check_date" name="expected_pregnancy_check_date" 
                                       value="{{ old('expected_pregnancy_check_date', $insemination->expected_pregnancy_check_date ? $insemination->expected_pregnancy_check_date->format('Y-m-d') : '') }}"
                                       min="{{ date('Y-m-d') }}">
                                <small class="form-text text-muted">Usually 21-30 days after insemination</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expected_calving_date">Expected Calving Date</label>
                                <input type="date" class="form-control" id="expected_calving_date" name="expected_calving_date" 
                                       value="{{ old('expected_calving_date', $insemination->expected_calving_date ? $insemination->expected_calving_date->format('Y-m-d') : '') }}"
                                       min="{{ date('Y-m-d') }}">
                                <small class="form-text text-muted">Usually 283 days after insemination</small>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes & Observations</label>
                                <textarea name="notes" id="notes" class="form-control" rows="4"
                                          placeholder="Any observations about the insemination, animal behavior, or special instructions...">{{ old('notes', $insemination->notes) }}</textarea>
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
                            @if($insemination->cow->photo)
                                <img src="{{ $insemination->cow->photo_url }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-cow.jpg') }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                            <h5 class="mt-2">{{ $insemination->cow->tag_id }}</h5>
                            @if($insemination->cow->name)
                                <p class="text-muted">{{ $insemination->cow->name }}</p>
                            @endif
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Breed:</span>
                            <span class="font-weight-bold">{{ $insemination->cow->breed }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Age:</span>
                            <span class="font-weight-bold">{{ $insemination->cow->age }} years old</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Gender:</span>
                            <span class="badge badge-info">{{ ucfirst($insemination->cow->gender) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Reproductive Status:</span>
                            <span class="badge badge-primary">{{ ucfirst(str_replace('_', ' ', $insemination->cow->reproductive_status ?? 'N/A')) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $insemination->cow->status == 'active' ? 'success' : ($insemination->cow->status == 'sold' ? 'warning' : 'danger') }}">
                                {{ ucfirst($insemination->cow->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insemination Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Insemination Summary</h3>
                </div>
                <div class="card-body">
                    <div class="insemination-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Insemination ID:</span>
                            <span class="badge badge-primary">{{ $insemination->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Service Date:</span>
                            <span class="font-weight-bold">{{ $insemination->insemination_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days Ago:</span>
                            <span class="font-weight-bold">{{ $insemination->insemination_date->diffInDays() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Status:</span>
                            <span class="badge badge-{{ $insemination->status == 'successful' ? 'success' : ($insemination->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($insemination->status) }}
                            </span>
                        </div>
                        @if($insemination->expected_pregnancy_check_date)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pregnancy Check:</span>
                            <span class="font-weight-bold text-{{ $insemination->expected_pregnancy_check_date->isPast() ? 'warning' : 'info' }}">
                                {{ $insemination->expected_pregnancy_check_date->format('M d, Y') }}
                            </span>
                        </div>
                        @endif
                        @if($insemination->expected_calving_date)
                        <div class="d-flex justify-content-between">
                            <span>Expected Calving:</span>
                            <span class="font-weight-bold text-success">
                                {{ $insemination->expected_calving_date->format('M d, Y') }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Breeding Guidelines -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Breeding Guidelines</h3>
                </div>
                <div class="card-body">
                    <div class="guidelines-list">
                        <div class="mb-3">
                            <strong class="text-success">Optimal Timing</strong>
                            <br><small class="text-muted">Inseminate during standing heat for best results</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Pregnancy Check</strong>
                            <br><small class="text-muted">Check pregnancy 21-30 days post-insemination</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Heat Detection</strong>
                            <br><small class="text-muted">Monitor for return to estrus if not pregnant</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Record Keeping</strong>
                            <br><small class="text-muted">Maintain accurate breeding records</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">Health Check</strong>
                            <br><small class="text-muted">Ensure animal is healthy before breeding</small>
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
                        <a href="{{ route('inseminations.show', $insemination) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Insemination Record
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

.insemination-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.guidelines-list {
    font-size: 0.9rem;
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

// Auto-calculate expected dates when insemination date changes
document.getElementById('insemination_date').addEventListener('change', function() {
    const inseminationDate = new Date(this.value);
    
    if (inseminationDate) {
        // Only recalculate if fields are empty or user confirms
        const pregnancyCheckField = document.getElementById('expected_pregnancy_check_date');
        const calvingDateField = document.getElementById('expected_calving_date');
        
        let shouldCalculate = true;
        if (pregnancyCheckField.value || calvingDateField.value) {
            shouldCalculate = confirm('Do you want to recalculate the expected pregnancy check and calving dates based on the new insemination date?');
        }
        
        if (shouldCalculate) {
            // Set expected pregnancy check date (25 days after insemination)
            const pregnancyCheckDate = new Date(inseminationDate);
            pregnancyCheckDate.setDate(pregnancyCheckDate.getDate() + 25);
            pregnancyCheckField.value = pregnancyCheckDate.toISOString().split('T')[0];
            
            // Set expected calving date (283 days after insemination - average gestation period)
            const calvingDate = new Date(inseminationDate);
            calvingDate.setDate(calvingDate.getDate() + 283);
            calvingDateField.value = calvingDate.toISOString().split('T')[0];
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
    
    // Auto-calculate dates on page load if they're empty
    const inseminationDate = document.getElementById('insemination_date').value;
    const pregnancyCheckDate = document.getElementById('expected_pregnancy_check_date').value;
    const calvingDate = document.getElementById('expected_calving_date').value;
    
    if (inseminationDate && (!pregnancyCheckDate || !calvingDate)) {
        document.getElementById('insemination_date').dispatchEvent(new Event('change'));
    }
});
</script>
@stop
