@extends('layouts.dashboard')

@section('title', 'Edit Milk Storage')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Milk Storage</h1>
            <p class="text-muted mb-0">Update storage information for batch {{ $storage->batch_number }}</p>
        </div>
        <div>
            <a href="{{ route('milk-storage.storage.show', $storage) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('milk-storage.storage.update', $storage) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')
    <div class="row">
        <!-- Main Storage Details -->
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database mr-2"></i>
                        Storage Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="storage_date">Storage Date <span class="text-danger">*</span></label>
                                <input type="date" name="storage_date" id="storage_date" class="form-control @error('storage_date') is-invalid @enderror" 
                                       value="{{ old('storage_date', $storage->storage_date->format('Y-m-d')) }}" required>
                                <div class="invalid-feedback">Please select a storage date.</div>
                                @error('storage_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="batch_number">Batch Number <span class="text-danger">*</span></label>
                                <input type="text" name="batch_number" id="batch_number" class="form-control @error('batch_number') is-invalid @enderror" 
                                       value="{{ old('batch_number', $storage->batch_number) }}" required
                                       placeholder="e.g. BATCH-2023-001">
                                <div class="invalid-feedback">Please enter a batch number.</div>
                                @error('batch_number')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="storage_location">Storage Location <span class="text-danger">*</span></label>
                                <input type="text" name="storage_location" id="storage_location" class="form-control @error('storage_location') is-invalid @enderror" 
                                       value="{{ old('storage_location', $storage->storage_location) }}" required
                                       placeholder="e.g. Tank A1, Cold Storage Room 2">
                                <div class="invalid-feedback">Please enter a storage location.</div>
                                @error('storage_location')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="current_volume">Volume (Liters) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="current_volume" id="current_volume" class="form-control @error('current_volume') is-invalid @enderror" 
                                       value="{{ old('current_volume', $storage->current_volume) }}" required
                                       placeholder="e.g. 500.00">
                                <div class="invalid-feedback">Please enter a valid volume.</div>
                                @error('current_volume')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="temperature">Temperature (°C)</label>
                                <input type="number" step="0.1" name="temperature" id="temperature" class="form-control @error('temperature') is-invalid @enderror" 
                                       value="{{ old('temperature', $storage->temperature) }}"
                                       placeholder="e.g. 4.2">
                                @error('temperature')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">Select Status</option>
                                    <option value="in_storage" {{ old('status', $storage->status) == 'in_storage' ? 'selected' : '' }}>In Storage</option>
                                    <option value="dispatched" {{ old('status', $storage->status) == 'dispatched' ? 'selected' : '' }}>Dispatched</option>
                                    <option value="expired" {{ old('status', $storage->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                </select>
                                <div class="invalid-feedback">Please select a status.</div>
                                @error('status')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Information -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-flask mr-2"></i>
                        Quality Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="quality_test_results">Quality Test Results</label>
                                <textarea name="quality_test_results" id="quality_test_results" class="form-control @error('quality_test_results') is-invalid @enderror" rows="4"
                                          placeholder="Enter detailed quality test results, fat content, protein levels, bacterial count, etc...">{{ old('quality_test_results', $storage->quality_test_results) }}</textarea>
                                @error('quality_test_results')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="notes">Additional Notes</label>
                                <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                          placeholder="Enter any additional notes about this storage batch...">{{ old('notes', $storage->notes) }}</textarea>
                                @error('notes')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Milk Records Selection -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-check mr-2"></i>
                        Milk Records Selection
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="select-all">
                            <label class="custom-control-label" for="select-all">Select All Available Records</label>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 50px">Select</th>
                                        <th>Date</th>
                                        <th>Cow</th>
                                        <th>Session</th>
                                        <th class="text-right">Quantity (L)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentRecordIds = $storage->milkRecords->pluck('id')->toArray();
                                        $oldRecordIds = old('milk_record_ids', $currentRecordIds);
                                    @endphp
                                    
                                    @forelse($milkRecords as $record)
                                        <tr>
                                            <td class="text-center">
                                                <div class="icheck-primary">
                                                    <input type="checkbox" name="milk_record_ids[]" id="record_{{ $record->id }}" value="{{ $record->id }}" 
                                                           {{ in_array($record->id, $oldRecordIds) ? 'checked' : '' }}>
                                                    <label for="record_{{ $record->id }}"></label>
                                                </div>
                                            </td>
                                            <td>{{ $record->record_date->format('M d, Y') }}</td>
                                            <td>
                                                <strong>{{ $record->cow->tag_id }}</strong>
                                                @if($record->cow->name)
                                                    <br><small class="text-muted">{{ $record->cow->name }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $record->session == 'morning' ? 'info' : ($record->session == 'afternoon' ? 'warning' : 'primary') }}">
                                                    {{ ucfirst($record->session) }}
                                                </span>
                                            </td>
                                            <td class="text-right">{{ number_format($record->quantity, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                <i class="fas fa-info-circle mr-2"></i>No milk records available for storage.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @error('milk_record_ids')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Storage Summary -->
        <div class="col-lg-4">
            <!-- Storage Information Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Storage Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Batch Number:</span>
                            <span class="font-weight-bold">{{ $storage->batch_number }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Location:</span>
                            <span class="font-weight-bold">{{ $storage->storage_location }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Current Volume:</span>
                            <span class="font-weight-bold">{{ number_format($storage->current_volume, 2) }}L</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $storage->status == 'in_storage' ? 'success' : ($storage->status == 'dispatched' ? 'warning' : 'danger') }}">
                                {{ ucfirst(str_replace('_', ' ', $storage->status)) }}
                            </span>
                        </div>
                        @if($storage->temperature)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Temperature:</span>
                            <span class="font-weight-bold">{{ $storage->temperature }}°C</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Warnings -->
            @if($storage->milkRecords->count() > 0 || (isset($milkDispatches) && $milkDispatches->count() > 0))
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Important Notices
                    </h3>
                </div>
                <div class="card-body">
                    @if($storage->milkRecords->count() > 0)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>This storage contains {{ $storage->milkRecords->count() }} milk record(s).
                        </div>
                    @endif
                    
                    @if(isset($milkDispatches) && $milkDispatches->count() > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-circle mr-2"></i>This storage has {{ $milkDispatches->count() }} associated dispatch(es). Changing the status may cause data inconsistencies.
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Form Actions -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('milk-storage.storage.show', $storage) }}" class="btn btn-default">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Milk Storage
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

.info-summary {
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

// Select all records checkbox
$('#select-all').change(function() {
    $('input[name="milk_record_ids[]"]').prop('checked', $(this).prop('checked'));
    updateTotalVolume();
});

// Individual record checkboxes
$('input[name="milk_record_ids[]"]').change(function() {
    updateTotalVolume();
});

// Update total volume based on selected records
function updateTotalVolume() {
    var totalVolume = 0;
    
    $('input[name="milk_record_ids[]"]:checked').each(function() {
        var recordId = $(this).val();
        var quantity = parseFloat($('tr:has(#record_' + recordId + ')').find('td:eq(4)').text().replace(/,/g, ''));
        totalVolume += quantity;
    });
    
    $('#current_volume').val(totalVolume.toFixed(2));
}

// Check if all records are selected
function checkAllSelected() {
    var allSelected = true;
    $('input[name="milk_record_ids[]"]').each(function() {
        if (!$(this).prop('checked')) {
            allSelected = false;
            return false;
        }
    });
    
    $('#select-all').prop('checked', allSelected);
}

// Initialize on page load
$(document).ready(function() {
    checkAllSelected();
    updateTotalVolume();
});
</script>
@stop
