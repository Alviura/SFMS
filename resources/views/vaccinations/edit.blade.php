@extends('layouts.dashboard')

@section('title', 'Edit Vaccination')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Vaccination</h1>
            <p class="text-muted mb-0">Update vaccination record for {{ $vaccination->cow->tag_id }} - {{ $vaccination->cow->name ?? 'No Name' }}</p>
        </div>
        <div>
            <a href="{{ route('vaccinations.show', $vaccination) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('vaccinations.update', $vaccination) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Vaccination Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-syringe mr-2"></i>
                        Vaccination Details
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
                                        <option value="{{ $cow->id }}" {{ old('cow_id', $vaccination->cow_id) == $cow->id ? 'selected' : '' }}>
                                            {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select an animal.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vaccination_date">Vaccination Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="vaccination_date" name="vaccination_date" 
                                       value="{{ old('vaccination_date', $vaccination->vaccination_date->format('Y-m-d')) }}" 
                                       required max="{{ date('Y-m-d') }}">
                                <div class="invalid-feedback">Please select a valid vaccination date.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="vaccine_type">Vaccine Type <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="vaccine_type" name="vaccine_type" 
                                       value="{{ old('vaccine_type', $vaccination->vaccine_type) }}" required
                                       placeholder="e.g. FMD, Anthrax, Brucellosis">
                                <div class="invalid-feedback">Please enter the vaccine type.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dosage">Dosage <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="dosage" name="dosage" 
                                       value="{{ old('dosage', $vaccination->dosage) }}" required
                                       placeholder="e.g. 2ml, 5ml subcutaneous">
                                <div class="invalid-feedback">Please enter the dosage.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="next_vaccination_date">Next Vaccination Due</label>
                                <input type="date" class="form-control" id="next_vaccination_date" name="next_vaccination_date" 
                                       value="{{ old('next_vaccination_date', $vaccination->next_vaccination_date ? $vaccination->next_vaccination_date->format('Y-m-d') : '') }}"
                                       min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="administered_by">Administered By</label>
                                <input type="text" class="form-control" id="administered_by" name="administered_by" 
                                       value="{{ old('administered_by', $vaccination->administered_by) }}"
                                       placeholder="Veterinarian or Farm Staff">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vaccine Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-vial mr-2"></i>
                        Vaccine Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="manufacturer">Manufacturer</label>
                                <input type="text" class="form-control" id="manufacturer" name="manufacturer" 
                                       value="{{ old('manufacturer', $vaccination->manufacturer) }}"
                                       placeholder="e.g. Zoetis, Merck, Boehringer">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="batch_number">Batch Number</label>
                                <input type="text" class="form-control" id="batch_number" name="batch_number" 
                                       value="{{ old('batch_number', $vaccination->batch_number) }}"
                                       placeholder="Batch/Lot number">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expiry_date">Expiry Date</label>
                                <input type="date" class="form-control" id="expiry_date" name="expiry_date" 
                                       value="{{ old('expiry_date', $vaccination->expiry_date ? $vaccination->expiry_date->format('Y-m-d') : '') }}"
                                       min="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location">Injection Site</label>
                                <select class="form-control" id="location" name="location">
                                    <option value="">Select injection site</option>
                                    <option value="neck" {{ old('location', $vaccination->location) == 'neck' ? 'selected' : '' }}>Neck (Subcutaneous)</option>
                                    <option value="shoulder" {{ old('location', $vaccination->location) == 'shoulder' ? 'selected' : '' }}>Shoulder</option>
                                    <option value="rump" {{ old('location', $vaccination->location) == 'rump' ? 'selected' : '' }}>Rump</option>
                                    <option value="thigh" {{ old('location', $vaccination->location) == 'thigh' ? 'selected' : '' }}>Thigh (Intramuscular)</option>
                                    <option value="other" {{ old('location', $vaccination->location) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        Additional Notes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="notes">Notes & Observations</label>
                                <textarea name="notes" id="notes" class="form-control" rows="4"
                                          placeholder="Any reactions, side effects, special instructions, or additional observations...">{{ old('notes', $vaccination->notes) }}</textarea>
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
                            @if($vaccination->cow->photo)
                                <img src="{{ $vaccination->cow->photo_url }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-cow.jpg') }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                            <h5 class="mt-2">{{ $vaccination->cow->tag_id }}</h5>
                            @if($vaccination->cow->name)
                                <p class="text-muted">{{ $vaccination->cow->name }}</p>
                            @endif
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Breed:</span>
                            <span class="font-weight-bold">{{ $vaccination->cow->breed }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Age:</span>
                            <span class="font-weight-bold">{{ $vaccination->cow->age }} years old</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Gender:</span>
                            <span class="badge badge-info">{{ ucfirst($vaccination->cow->gender) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $vaccination->cow->status == 'active' ? 'success' : ($vaccination->cow->status == 'sold' ? 'warning' : 'danger') }}">
                                {{ ucfirst($vaccination->cow->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vaccination Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Vaccination Summary</h3>
                </div>
                <div class="card-body">
                    <div class="vaccination-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vaccination ID:</span>
                            <span class="badge badge-primary">{{ $vaccination->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vaccination Date:</span>
                            <span class="font-weight-bold">{{ $vaccination->vaccination_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days Ago:</span>
                            <span class="font-weight-bold">{{ $vaccination->vaccination_date->diffInDays() }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vaccine Type:</span>
                            <span class="font-weight-bold">{{ $vaccination->vaccine_type }}</span>
                        </div>
                        @if($vaccination->next_vaccination_date)
                        <div class="d-flex justify-content-between">
                            <span>Next Due:</span>
                            <span class="font-weight-bold text-{{ $vaccination->next_vaccination_date->isPast() ? 'danger' : ($vaccination->next_vaccination_date->diffInDays() <= 30 ? 'warning' : 'success') }}">
                                {{ $vaccination->next_vaccination_date->format('M d, Y') }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Vaccination Guidelines -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Vaccination Guidelines</h3>
                </div>
                <div class="card-body">
                    <div class="guidelines-list">
                        <div class="mb-3">
                            <strong class="text-success">Proper Storage</strong>
                            <br><small class="text-muted">Keep vaccines refrigerated at 2-8°C</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-info">Clean Injection</strong>
                            <br><small class="text-muted">Use sterile needles and clean injection site</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-warning">Monitor Animal</strong>
                            <br><small class="text-muted">Watch for adverse reactions post-vaccination</small>
                        </div>
                        <div class="mb-3">
                            <strong class="text-primary">Record Keeping</strong>
                            <br><small class="text-muted">Maintain accurate vaccination schedules</small>
                        </div>
                        <div class="mb-0">
                            <strong class="text-danger">Schedule Follow-up</strong>
                            <br><small class="text-muted">Plan next vaccination as recommended</small>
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
                        <a href="{{ route('vaccinations.show', $vaccination) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Vaccination Record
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

.vaccination-summary {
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

// Auto-calculate next vaccination date
document.getElementById('vaccination_date').addEventListener('change', function() {
    const vaccinationDate = new Date(this.value);
    const vaccineType = document.getElementById('vaccine_type').value.toLowerCase();
    
    if (vaccinationDate) {
        let nextVaccinationDate = new Date(vaccinationDate);
        
        // Set default intervals based on vaccine type
        if (vaccineType.includes('fmd') || vaccineType.includes('foot and mouth')) {
            nextVaccinationDate.setMonth(nextVaccinationDate.getMonth() + 6); // 6 months
        } else if (vaccineType.includes('anthrax')) {
            nextVaccinationDate.setFullYear(nextVaccinationDate.getFullYear() + 1); // 1 year
        } else if (vaccineType.includes('brucellosis')) {
            // Brucellosis is usually a one-time vaccination
        } else {
            nextVaccinationDate.setMonth(nextVaccinationDate.getMonth() + 6); // Default 6 months
        }
        
        // Only set if it's not a one-time vaccination
        if (!vaccineType.includes('brucellosis')) {
            document.getElementById('next_vaccination_date').value = nextVaccinationDate.toISOString().split('T')[0];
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
    
    // Trigger next vaccination calculation on page load if vaccine type and date are set
    const vaccinationDate = document.getElementById('vaccination_date').value;
    const vaccineType = document.getElementById('vaccine_type').value;
    
    if (vaccinationDate && vaccineType && !document.getElementById('next_vaccination_date').value) {
        document.getElementById('vaccination_date').dispatchEvent(new Event('change'));
    }
});
</script>
@stop
