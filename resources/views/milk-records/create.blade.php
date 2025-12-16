@extends('layouts.dashboard')

@section('title', 'Add New Milk Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-plus mr-2"></i>Add New Milk Record</h1>
            <p class="text-muted mb-0">Record milk production data for your livestock</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Milk Records
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-records.records.store') }}" method="POST" class="needs-validation" novalidate>
    @csrf
    <div class="row">
        <!-- Main Milk Record Details -->
        <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tint mr-2"></i>
                        Basic Information
                    </h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cow_id">Cow <span class="text-danger">*</span></label>
                                <select name="cow_id" id="cow_id" class="form-control @error('cow_id') is-invalid @enderror" required>
                                    <option value="">Select Cow</option>
                                    @foreach ($cows as $cow)
                                        <option value="{{ $cow->id }}" {{ (old('cow_id') == $cow->id || (isset($selectedCow) && $selectedCow->id == $cow->id)) ? 'selected' : '' }}>
                                            {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }} ({{ ucfirst($cow->gender) }}, {{ $cow->breed }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select a cow.</div>
                                @error('cow_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session">Session <span class="text-danger">*</span></label>
                                <select name="session" id="session" class="form-control @error('session') is-invalid @enderror" required>
                                    <option value="">Select Session</option>
                                    <option value="morning" {{ old('session') == 'morning' ? 'selected' : '' }}>Morning</option>
                                    <option value="afternoon" {{ old('session') == 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                                    <option value="evening" {{ old('session') == 'evening' ? 'selected' : '' }}>Evening</option>
                                </select>
                                <div class="invalid-feedback">Please select a session.</div>
                                @error('session')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quantity">Quantity (Liters) <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity') }}" step="0.01" min="0" required placeholder="e.g. 12.5">
                                <div class="invalid-feedback">Please enter the quantity.</div>
                                @error('quantity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="milker_name">Milker Name</label>
                                <input type="text" name="milker_name" id="milker_name" class="form-control @error('milker_name') is-invalid @enderror" value="{{ old('milker_name') }}" placeholder="e.g. John Smith">
                                @error('milker_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="record_date">Date <span class="text-danger">*</span></label>
                                <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" value="{{ old('record_date', date('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select the date.</div>
                                @error('record_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="record_time">Time <span class="text-danger">*</span></label>
                                <input type="time" name="record_time" id="record_time" class="form-control @error('record_time') is-invalid @enderror" value="{{ old('record_time', date('H:i')) }}" required>
                                <div class="invalid-feedback">Please select the time.</div>
                                @error('record_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Enter any additional notes about this milk record...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Analysis -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-vial mr-2"></i>
                        Quality Analysis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fat_percentage">Fat Percentage (%)</label>
                                <input type="number" name="fat_percentage" id="fat_percentage" class="form-control @error('fat_percentage') is-invalid @enderror" value="{{ old('fat_percentage') }}" step="0.01" min="0" max="100" placeholder="e.g. 3.5">
                                @error('fat_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="snf_percentage">SNF Percentage (%)</label>
                                <input type="number" name="snf_percentage" id="snf_percentage" class="form-control @error('snf_percentage') is-invalid @enderror" value="{{ old('snf_percentage') }}" step="0.01" min="0" max="100" placeholder="e.g. 8.5">
                                @error('snf_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="protein_percentage">Protein Percentage (%)</label>
                                <input type="number" name="protein_percentage" id="protein_percentage" class="form-control @error('protein_percentage') is-invalid @enderror" value="{{ old('protein_percentage') }}" step="0.01" min="0" max="100" placeholder="e.g. 3.2">
                                @error('protein_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="somatic_cell_count">Somatic Cell Count</label>
                                <input type="number" name="somatic_cell_count" id="somatic_cell_count" class="form-control @error('somatic_cell_count') is-invalid @enderror" value="{{ old('somatic_cell_count') }}" min="0" placeholder="e.g. 200000">
                                @error('somatic_cell_count')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="temperature">Temperature (°C)</label>
                                <input type="number" name="temperature" id="temperature" class="form-control @error('temperature') is-invalid @enderror" value="{{ old('temperature') }}" step="0.1" placeholder="e.g. 4.0">
                                @error('temperature')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group d-flex align-items-end">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_contaminated" name="is_contaminated" value="1" {{ old('is_contaminated') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_contaminated">Is Contaminated</label>
                                </div>
                                @error('is_contaminated')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="col-lg-4">
            <!-- Production Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Production Summary</h3>
                </div>
                <div class="card-body">
                    <div class="production-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Expected Quantity:</span>
                            <span class="font-weight-bold" id="expectedQuantity">-</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Actual Quantity:</span>
                            <span class="font-weight-bold" id="actualQuantity">0.0 L</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Variance:</span>
                            <span class="font-weight-bold" id="variance">0.0 L</span>
                        </div>
                    </div>
                    <small class="text-muted">Based on animal's historical production</small>
                </div>
            </div>

            <!-- Quality Status -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quality Status</h3>
                </div>
                <div class="card-body">
                    <div class="quality-indicators">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Fat Content:</span>
                            <span class="badge badge-secondary" id="fatStatus">Not Tested</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Protein:</span>
                            <span class="badge badge-secondary" id="proteinStatus">Not Tested</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>SNF:</span>
                            <span class="badge badge-secondary" id="snfStatus">Not Tested</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>SCC:</span>
                            <span class="badge badge-secondary" id="sccStatus">Not Tested</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="font-weight-bold">Overall Quality:</span>
                            <span class="badge badge-secondary" id="overallQuality">Not Available</span>
                        </div>
                    </div>
                    <small class="text-muted">Quality assessment based on entered values</small>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="add_to_storage" name="add_to_storage">
                            <label class="form-check-label" for="add_to_storage">
                                Add milk to storage immediately
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="schedule_quality_test" name="schedule_quality_test">
                            <label class="form-check-label" for="schedule_quality_test">
                                Schedule quality test reminder
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="create_dispatch_entry" name="create_dispatch_entry">
                            <label class="form-check-label" for="create_dispatch_entry">
                                Create dispatch entry
                            </label>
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
                        <a href="{{ route('milk-records.records.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Save Milk Record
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

.production-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
}

.quality-indicators {
    background: #f8f9fa;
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

// Production summary calculation
function updateProductionSummary() {
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const cowId = document.getElementById('cow_id').value;
    
    // Update actual quantity
    document.getElementById('actualQuantity').textContent = quantity.toFixed(1) + ' L';
    
    // For demonstration, we'll use a simple expected value
    // In a real application, this would be fetched from the server based on the selected cow
    let expectedQuantity = 15.0; // Default expected quantity
    
    if (cowId) {
        // This would typically be an AJAX call to get the cow's average production
        expectedQuantity = 15.0; // Placeholder
    }
    
    document.getElementById('expectedQuantity').textContent = expectedQuantity.toFixed(1) + ' L';
    
    const variance = quantity - expectedQuantity;
    const varianceElement = document.getElementById('variance');
    varianceElement.textContent = (variance >= 0 ? '+' : '') + variance.toFixed(1) + ' L';
    varianceElement.className = 'font-weight-bold ' + (variance >= 0 ? 'text-success' : 'text-danger');
}

// Quality status updates
function updateQualityStatus() {
    const fatPercentage = parseFloat(document.getElementById('fat_percentage').value);
    const proteinPercentage = parseFloat(document.getElementById('protein_percentage').value);
    const snfPercentage = parseFloat(document.getElementById('snf_percentage').value);
    const somaticCellCount = parseFloat(document.getElementById('somatic_cell_count').value);
    const isContaminated = document.getElementById('is_contaminated').checked;
    
    // Fat status
    const fatStatus = document.getElementById('fatStatus');
    if (!isNaN(fatPercentage)) {
        if (fatPercentage >= 3.5) {
            fatStatus.textContent = 'Excellent';
            fatStatus.className = 'badge badge-success';
        } else if (fatPercentage >= 3.0) {
            fatStatus.textContent = 'Good';
            fatStatus.className = 'badge badge-info';
        } else {
            fatStatus.textContent = 'Low';
            fatStatus.className = 'badge badge-warning';
        }
    } else {
        fatStatus.textContent = 'Not Tested';
        fatStatus.className = 'badge badge-secondary';
    }
    
    // Protein status
    const proteinStatus = document.getElementById('proteinStatus');
    if (!isNaN(proteinPercentage)) {
        if (proteinPercentage >= 3.2) {
            proteinStatus.textContent = 'High';
            proteinStatus.className = 'badge badge-success';
        } else if (proteinPercentage >= 2.8) {
            proteinStatus.textContent = 'Normal';
            proteinStatus.className = 'badge badge-info';
        } else {
            proteinStatus.textContent = 'Low';
            proteinStatus.className = 'badge badge-warning';
        }
    } else {
        proteinStatus.textContent = 'Not Tested';
        proteinStatus.className = 'badge badge-secondary';
    }
    
    // SNF status
    const snfStatus = document.getElementById('snfStatus');
    if (!isNaN(snfPercentage)) {
        if (snfPercentage >= 8.5) {
            snfStatus.textContent = 'Excellent';
            snfStatus.className = 'badge badge-success';
        } else if (snfPercentage >= 8.0) {
            snfStatus.textContent = 'Good';
            snfStatus.className = 'badge badge-info';
        } else {
            snfStatus.textContent = 'Low';
            snfStatus.className = 'badge badge-warning';
        }
    } else {
        snfStatus.textContent = 'Not Tested';
        snfStatus.className = 'badge badge-secondary';
    }
    
    // SCC status
    const sccStatus = document.getElementById('sccStatus');
    if (!isNaN(somaticCellCount)) {
        if (somaticCellCount < 200000) {
            sccStatus.textContent = 'Excellent';
            sccStatus.className = 'badge badge-success';
        } else if (somaticCellCount < 400000) {
            sccStatus.textContent = 'Good';
            sccStatus.className = 'badge badge-info';
        } else {
            sccStatus.textContent = 'High';
            sccStatus.className = 'badge badge-warning';
        }
    } else {
        sccStatus.textContent = 'Not Tested';
        sccStatus.className = 'badge badge-secondary';
    }
    
    // Overall quality
    const overallQuality = document.getElementById('overallQuality');
    if (isContaminated) {
        overallQuality.textContent = 'Poor Quality';
        overallQuality.className = 'badge badge-danger';
    } else if (!isNaN(fatPercentage) || !isNaN(proteinPercentage) || !isNaN(snfPercentage) || !isNaN(somaticCellCount)) {
        let qualityScore = 0;
        let factors = 0;
        
        if (!isNaN(fatPercentage)) {
            qualityScore += fatPercentage >= 3.5 ? 3 : (fatPercentage >= 3.0 ? 2 : 1);
            factors++;
        }
        if (!isNaN(proteinPercentage)) {
            qualityScore += proteinPercentage >= 3.2 ? 3 : (proteinPercentage >= 2.8 ? 2 : 1);
            factors++;
        }
        if (!isNaN(snfPercentage)) {
            qualityScore += snfPercentage >= 8.5 ? 3 : (snfPercentage >= 8.0 ? 2 : 1);
            factors++;
        }
        if (!isNaN(somaticCellCount)) {
            qualityScore += somaticCellCount < 200000 ? 3 : (somaticCellCount < 400000 ? 2 : 1);
            factors++;
        }
        
        const averageScore = factors > 0 ? qualityScore / factors : 0;
        
        if (averageScore >= 2.5) {
            overallQuality.textContent = 'High Quality';
            overallQuality.className = 'badge badge-success';
        } else if (averageScore >= 2.0) {
            overallQuality.textContent = 'Good Quality';
            overallQuality.className = 'badge badge-info';
        } else if (averageScore >= 1.5) {
            overallQuality.textContent = 'Fair Quality';
            overallQuality.className = 'badge badge-warning';
        } else {
            overallQuality.textContent = 'Poor Quality';
            overallQuality.className = 'badge badge-danger';
        }
    } else {
        overallQuality.textContent = 'Not Available';
        overallQuality.className = 'badge badge-secondary';
    }
}

// Event listeners for dynamic updates
document.getElementById('quantity').addEventListener('input', updateProductionSummary);
document.getElementById('cow_id').addEventListener('change', updateProductionSummary);
document.getElementById('fat_percentage').addEventListener('input', updateQualityStatus);
document.getElementById('protein_percentage').addEventListener('input', updateQualityStatus);
document.getElementById('snf_percentage').addEventListener('input', updateQualityStatus);
document.getElementById('somatic_cell_count').addEventListener('input', updateQualityStatus);
document.getElementById('is_contaminated').addEventListener('change', updateQualityStatus);

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateProductionSummary();
    updateQualityStatus();
});
</script>
@stop
