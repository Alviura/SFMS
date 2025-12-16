@extends('layouts.dashboard')

@section('title', 'Edit Milk Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Record</h1>
            <p class="text-muted mb-0">Update milk record for {{ $milkRecord->cow->tag_id }} - {{ $milkRecord->record_date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.show', $milkRecord) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-records.records.update', $milkRecord) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Record Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tint mr-2"></i>
                        Milk Record Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cow_id">Cow <span class="text-danger">*</span></label>
                                <select name="cow_id" id="cow_id" class="form-control @error('cow_id') is-invalid @enderror" required>
                                    <option value="">Select Cow</option>
                                    @foreach ($cows as $cow)
                                        <option value="{{ $cow->id }}" {{ (old('cow_id', $milkRecord->cow_id) == $cow->id) ? 'selected' : '' }}>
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
                                    <option value="morning" {{ old('session', $milkRecord->session) == 'morning' ? 'selected' : '' }}>Morning</option>
                                    <option value="afternoon" {{ old('session', $milkRecord->session) == 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                                    <option value="evening" {{ old('session', $milkRecord->session) == 'evening' ? 'selected' : '' }}>Evening</option>
                                </select>
                                <div class="invalid-feedback">Please select a session.</div>
                                @error('session')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity">Quantity (Liters) <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       value="{{ old('quantity', $milkRecord->quantity) }}" step="0.01" min="0" required
                                       placeholder="e.g. 15.5">
                                <div class="invalid-feedback">Please enter a valid quantity.</div>
                                @error('quantity')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="record_date">Date <span class="text-danger">*</span></label>
                                <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" 
                                       value="{{ old('record_date', $milkRecord->record_date->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select a date.</div>
                                @error('record_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="record_time">Time <span class="text-danger">*</span></label>
                                <input type="time" name="record_time" id="record_time" class="form-control @error('record_time') is-invalid @enderror" 
                                       value="{{ old('record_time', $milkRecord->record_time) }}" required>
                                <div class="invalid-feedback">Please select a time.</div>
                                @error('record_time')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="milker_name">Milker Name</label>
                                <input type="text" name="milker_name" id="milker_name" class="form-control @error('milker_name') is-invalid @enderror" 
                                       value="{{ old('milker_name', $milkRecord->milker_name) }}"
                                       placeholder="e.g. John Smith">
                                @error('milker_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="temperature">Temperature (°C)</label>
                                <input type="number" name="temperature" id="temperature" class="form-control @error('temperature') is-invalid @enderror" 
                                       value="{{ old('temperature', $milkRecord->temperature) }}" step="0.1"
                                       placeholder="e.g. 37.2">
                                @error('temperature')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_contaminated" name="is_contaminated" value="1" 
                                           {{ old('is_contaminated', $milkRecord->is_contaminated) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_contaminated">Mark as Contaminated</label>
                                </div>
                                @error('is_contaminated')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Enter any additional notes about this milk record...">{{ old('notes', $milkRecord->notes) }}</textarea>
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
                        <i class="fas fa-microscope mr-2"></i>
                        Quality Analysis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fat_percentage">Fat Percentage (%)</label>
                                <input type="number" name="fat_percentage" id="fat_percentage" class="form-control @error('fat_percentage') is-invalid @enderror" 
                                       value="{{ old('fat_percentage', $milkRecord->fat_percentage) }}" step="0.01" min="0" max="100"
                                       placeholder="e.g. 3.5">
                                @error('fat_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="snf_percentage">SNF Percentage (%)</label>
                                <input type="number" name="snf_percentage" id="snf_percentage" class="form-control @error('snf_percentage') is-invalid @enderror" 
                                       value="{{ old('snf_percentage', $milkRecord->snf_percentage) }}" step="0.01" min="0" max="100"
                                       placeholder="e.g. 8.5">
                                @error('snf_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="protein_percentage">Protein Percentage (%)</label>
                                <input type="number" name="protein_percentage" id="protein_percentage" class="form-control @error('protein_percentage') is-invalid @enderror" 
                                       value="{{ old('protein_percentage', $milkRecord->protein_percentage) }}" step="0.01" min="0" max="100"
                                       placeholder="e.g. 3.2">
                                @error('protein_percentage')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="somatic_cell_count">Somatic Cell Count</label>
                                <input type="number" name="somatic_cell_count" id="somatic_cell_count" class="form-control @error('somatic_cell_count') is-invalid @enderror" 
                                       value="{{ old('somatic_cell_count', $milkRecord->somatic_cell_count) }}" min="0"
                                       placeholder="e.g. 200000">
                                @error('somatic_cell_count')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Record Summary -->
        <div class="col-lg-4">
            <!-- Record Information Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Record Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cow:</span>
                            <span class="font-weight-bold">{{ $milkRecord->cow->tag_id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Session:</span>
                            <span class="badge badge-primary">{{ ucfirst($milkRecord->session) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Date:</span>
                            <span class="font-weight-bold">{{ $milkRecord->record_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Time:</span>
                            <span class="font-weight-bold">{{ $milkRecord->record_time }}</span>
                        </div>
                        @if($milkRecord->is_contaminated)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-danger">Contaminated</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quality Status -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Quality Status</h3>
                </div>
                <div class="card-body">
                    <div class="quality-summary">
                        @if($milkRecord->fat_percentage)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Fat Content:</span>
                            <span class="font-weight-bold">{{ $milkRecord->fat_percentage }}%</span>
                        </div>
                        @endif
                        @if($milkRecord->protein_percentage)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Protein:</span>
                            <span class="font-weight-bold">{{ $milkRecord->protein_percentage }}%</span>
                        </div>
                        @endif
                        @if($milkRecord->snf_percentage)
                        <div class="d-flex justify-content-between mb-2">
                            <span>SNF:</span>
                            <span class="font-weight-bold">{{ $milkRecord->snf_percentage }}%</span>
                        </div>
                        @endif
                        @if($milkRecord->temperature)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Temperature:</span>
                            <span class="font-weight-bold">{{ $milkRecord->temperature }}°C</span>
                        </div>
                        @endif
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
                        <a href="{{ route('milk-records.records.show', $milkRecord) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Milk Record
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

.info-summary, .quality-summary {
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
</script>
@stop
