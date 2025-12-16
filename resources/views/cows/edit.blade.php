@extends('layouts.dashboard')

@section('title', 'Edit Livestock')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Livestock</h1>
            <p class="text-muted mb-0">Update information for {{ $cow->name ?? $cow->tag_id }}</p>
        </div>
        <div>
            <a href="{{ route('cows.show', $cow) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('cows.update', $cow) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Animal Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cow mr-2"></i>
                        Animal Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tag_id">Tag ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tag_id" name="tag_id" 
                                       value="{{ old('tag_id', $cow->tag_id) }}" required
                                       placeholder="e.g. COW001">
                                <div class="invalid-feedback">Please enter a unique tag ID.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $cow->name) }}"
                                       placeholder="e.g. Bessie">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="breed">Breed <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="breed" name="breed" 
                                       value="{{ old('breed', $cow->breed) }}" required
                                       placeholder="e.g. Holstein">
                                <div class="invalid-feedback">Please enter the breed.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gender">Gender <span class="text-danger">*</span></label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="female" {{ old('gender', $cow->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="male" {{ old('gender', $cow->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                </select>
                                <div class="invalid-feedback">Please select a gender.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                       value="{{ old('date_of_birth', $cow->date_of_birth->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select date of birth.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color">Color</label>
                                <input type="text" class="form-control" id="color" name="color" 
                                       value="{{ old('color', $cow->color) }}"
                                       placeholder="e.g. Black & White">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="active" {{ old('status', $cow->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="sold" {{ old('status', $cow->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                                    <option value="deceased" {{ old('status', $cow->status) == 'deceased' ? 'selected' : '' }}>Deceased</option>
                                </select>
                                <div class="invalid-feedback">Please select a status.</div>
                            </div>
                        </div>

                        <div class="col-md-6 reproductive-status-group" style="display: {{ $cow->gender == 'female' ? 'block' : 'none' }}">
                            <div class="form-group">
                                <label for="reproductive_status">Reproductive Status</label>
                                <select class="form-control" id="reproductive_status" name="reproductive_status">
                                    <option value="open" {{ old('reproductive_status', $cow->reproductive_status) == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="pregnant" {{ old('reproductive_status', $cow->reproductive_status) == 'pregnant' ? 'selected' : '' }}>Pregnant</option>
                                    <option value="lactating" {{ old('reproductive_status', $cow->reproductive_status) == 'lactating' ? 'selected' : '' }}>Lactating</option>
                                    <option value="dry" {{ old('reproductive_status', $cow->reproductive_status) == 'dry' ? 'selected' : '' }}>Dry</option>
                                    <option value="heifer" {{ old('reproductive_status', $cow->reproductive_status) == 'heifer' ? 'selected' : '' }}>Heifer</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dam_id">Dam (Mother)</label>
                                <select class="form-control" id="dam_id" name="dam_id">
                                    <option value="">None</option>
                                    @foreach($females as $female)
                                        <option value="{{ $female->id }}" {{ old('dam_id', $cow->dam_id) == $female->id ? 'selected' : '' }}>
                                            {{ $female->tag_id }} {{ $female->name ? '- ' . $female->name : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sire_id">Sire (Father)</label>
                                <select class="form-control" id="sire_id" name="sire_id">
                                    <option value="">None</option>
                                    @foreach($males as $male)
                                        <option value="{{ $male->id }}" {{ old('sire_id', $cow->sire_id) == $male->id ? 'selected' : '' }}>
                                            {{ $male->tag_id }} {{ $male->name ? '- ' . $male->name : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Enter any additional notes about this animal...">{{ old('notes', $cow->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weight & Physical Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-weight mr-2"></i>
                        Physical Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="weight_at_birth">Weight at Birth (kg)</label>
                                <input type="number" step="0.01" class="form-control" id="weight_at_birth" name="weight_at_birth" 
                                       value="{{ old('weight_at_birth', $cow->weight_at_birth) }}"
                                       placeholder="e.g. 35.5">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="current_weight">Current Weight (kg)</label>
                                <input type="number" step="0.01" class="form-control" id="current_weight" name="current_weight" 
                                       value="{{ old('current_weight', $cow->current_weight) }}"
                                       placeholder="e.g. 450.0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchase Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dollar-sign mr-2"></i>
                        Purchase Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_date">Purchase Date</label>
                                <input type="date" class="form-control" id="purchase_date" name="purchase_date" 
                                       value="{{ old('purchase_date', $cow->purchase_date ? $cow->purchase_date->format('Y-m-d') : '') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="purchase_price" name="purchase_price" 
                                       value="{{ old('purchase_price', $cow->purchase_price) }}"
                                       placeholder="e.g. 1500.00">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="purchase_from">Purchased From</label>
                                <input type="text" class="form-control" id="purchase_from" name="purchase_from" 
                                       value="{{ old('purchase_from', $cow->purchase_from) }}"
                                       placeholder="e.g. Smith Farm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="col-lg-4">
            <!-- Photo Upload -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Animal Photo</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="photo">Photo Upload</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg">
                        <small class="form-text text-muted">Upload a clear photo of the animal (JPEG, JPG or PNG only, max 2MB). Leave empty to keep current photo.</small>
                    </div>
                    
                    <div class="photo-preview mt-3">
                        <div class="text-center">
                            @if($cow->photo)
                                <img id="photo-preview" src="{{ $cow->photo_url }}" alt="Animal Photo Preview" 
                                     class="img-fluid rounded" style="max-height: 200px; border: 2px solid #28a745; padding: 10px;">
                                <p class="text-muted mt-2"><small>Current photo - upload new one to replace</small></p>
                            @else
                                <img id="photo-preview" src="{{ asset('images/default-cow.jpg') }}" alt="Animal Photo Preview" 
                                     class="img-fluid rounded" style="max-height: 200px; border: 2px dashed #dee2e6; padding: 10px;">
                                <p class="text-muted mt-2"><small>Default photo - upload a photo to replace</small></p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Animal Value Estimation -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Value Estimation</h3>
                </div>
                <div class="card-body">
                    <div class="value-estimation">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Estimated Current Value:</span>
                            <span class="font-weight-bold" id="estimatedValue">${{ number_format($cow->estimated_value ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Purchase Investment:</span>
                            <span class="font-weight-bold" id="purchaseInvestment">${{ number_format($cow->purchase_price ?? 0, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Potential Gain/Loss:</span>
                            <span class="font-weight-bold text-success" id="potentialGain">
                                ${{ number_format(($cow->estimated_value ?? 0) - ($cow->purchase_price ?? 0), 2) }}
                            </span>
                        </div>
                    </div>
                    <small class="text-muted">Based on breed, age, and weight estimates</small>
                </div>
            </div>

            <!-- Animal Information Summary -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Current Status</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Age:</span>
                            <span class="font-weight-bold">{{ $cow->age }} years old</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days in Herd:</span>
                            <span class="font-weight-bold">{{ $cow->purchase_date ? $cow->purchase_date->diffInDays(now()) : $cow->date_of_birth->diffInDays(now()) }}</span>
                        </div>
                        @if($cow->gender == 'female')
                        <div class="d-flex justify-content-between mb-2">
                            <span>Reproductive Status:</span>
                            <span class="badge badge-info">{{ ucfirst($cow->reproductive_status) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Status:</span>
                            <span class="badge badge-{{ $cow->status == 'active' ? 'success' : ($cow->status == 'sold' ? 'warning' : 'danger') }}">
                                {{ ucfirst($cow->status) }}
                            </span>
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
                        <a href="{{ route('cows.show', $cow) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Animal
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

.photo-preview img {
    transition: all 0.3s ease;
}

.value-estimation {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.info-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.reproductive-status-group {
    transition: all 0.3s ease;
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

// Show/hide reproductive status based on gender
document.getElementById('gender').addEventListener('change', function() {
    const reproductiveGroup = document.querySelector('.reproductive-status-group');
    if (this.value === 'female') {
        reproductiveGroup.style.display = 'block';
        if (!document.getElementById('reproductive_status').value) {
            document.getElementById('reproductive_status').value = 'open'; // Default for females
        }
    } else {
        reproductiveGroup.style.display = 'none';
        document.getElementById('reproductive_status').value = '';
    }
});

// Photo preview functionality
document.getElementById('photo').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('photo-preview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.border = '2px solid #28a745';
        }
        reader.readAsDataURL(file);
    }
});

// Value estimation calculation
function updateValueEstimation() {
    const breed = document.getElementById('breed').value.toLowerCase();
    const birthDate = document.getElementById('date_of_birth').value;
    const currentWeight = parseFloat(document.getElementById('current_weight').value) || 0;
    const purchasePrice = parseFloat(document.getElementById('purchase_price').value) || 0;
    
    if (birthDate && currentWeight > 0) {
        const ageInMonths = Math.floor((new Date() - new Date(birthDate)) / (1000 * 60 * 60 * 24 * 30.44));
        
        // Simple estimation based on breed, age, and weight
        let baseValue = 800; // Base value
        
        // Breed multipliers
        if (breed.includes('holstein') || breed.includes('friesian')) {
            baseValue *= 1.2;
        } else if (breed.includes('jersey')) {
            baseValue *= 1.1;
        } else if (breed.includes('angus') || breed.includes('wagyu')) {
            baseValue *= 1.3;
        }
        
        // Age factor (peak value around 36-60 months)
        if (ageInMonths >= 24 && ageInMonths <= 72) {
            baseValue *= 1.1;
        } else if (ageInMonths > 72) {
            baseValue *= 0.9;
        }
        
        // Weight factor
        if (currentWeight >= 400) {
            baseValue *= 1.15;
        } else if (currentWeight >= 300) {
            baseValue *= 1.05;
        }
        
        const estimatedValue = Math.round(baseValue);
        const gainLoss = estimatedValue - purchasePrice;
        
        document.getElementById('estimatedValue').textContent = '$' + estimatedValue.toLocaleString();
        document.getElementById('purchaseInvestment').textContent = '$' + purchasePrice.toLocaleString();
        document.getElementById('potentialGain').textContent = (gainLoss >= 0 ? '+' : '') + '$' + gainLoss.toLocaleString();
        document.getElementById('potentialGain').className = 'font-weight-bold ' + (gainLoss >= 0 ? 'text-success' : 'text-danger');
    }
}

// Update value estimation on input changes
document.getElementById('breed').addEventListener('input', updateValueEstimation);
document.getElementById('date_of_birth').addEventListener('change', updateValueEstimation);
document.getElementById('current_weight').addEventListener('input', updateValueEstimation);
document.getElementById('purchase_price').addEventListener('input', updateValueEstimation);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize value estimation with current values
    updateValueEstimation();
});
</script>
@stop
