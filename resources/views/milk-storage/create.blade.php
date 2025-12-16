@extends('layouts.dashboard')

@section('title', 'Add Milk Storage Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-warehouse mr-2"></i>Add Milk Storage Record</h1>
            <p class="text-muted mb-0">Store and track milk collection from production records</p>
        </div>
        <div>
            <a href="{{ route('milk-storage.storage.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Storage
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
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Available</span>
                    <span class="info-box-number">{{ number_format($totalMilkAvailable, 1) }}L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-info-circle"></i> Ready for storage
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-list-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Milk Records</span>
                    <span class="info-box-number">{{ $milkRecords->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $milkRecords->count() > 0 ? '100' : '25' }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> Available records
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-thermometer-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Target Temp</span>
                    <span class="info-box-number">4.0°C</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-snowflake"></i> Optimal range
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Storage Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ date('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Storage Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-warehouse mr-1"></i>
                        Storage Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('milk-storage.storage.store') }}" method="POST" id="storageForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="storage_date"><i class="fas fa-calendar mr-1"></i>Storage Date <span class="text-danger">*</span></label>
                                    <input type="date" name="storage_date" id="storage_date" class="form-control @error('storage_date') is-invalid @enderror" value="{{ old('storage_date', date('Y-m-d')) }}" required>
                                    @error('storage_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_number"><i class="fas fa-barcode mr-1"></i>Batch Number <span class="text-danger">*</span></label>
                                    <input type="text" name="batch_number" id="batch_number" class="form-control @error('batch_number') is-invalid @enderror" value="{{ old('batch_number', 'BATCH-' . date('Ymd') . '-' . rand(1000, 9999)) }}" required>
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="storage_location"><i class="fas fa-map-marker-alt mr-1"></i>Storage Location <span class="text-danger">*</span></label>
                                    <select name="storage_location" id="storage_location" class="form-control @error('storage_location') is-invalid @enderror" required>
                                        <option value="">Select Storage Location</option>
                                        <option value="Main Storage Tank" {{ old('storage_location') == 'Main Storage Tank' ? 'selected' : '' }}>Main Storage Tank</option>
                                        <option value="Secondary Tank A" {{ old('storage_location') == 'Secondary Tank A' ? 'selected' : '' }}>Secondary Tank A</option>
                                        <option value="Secondary Tank B" {{ old('storage_location') == 'Secondary Tank B' ? 'selected' : '' }}>Secondary Tank B</option>
                                        <option value="Processing Tank" {{ old('storage_location') == 'Processing Tank' ? 'selected' : '' }}>Processing Tank</option>
                                        <option value="Cold Storage" {{ old('storage_location') == 'Cold Storage' ? 'selected' : '' }}>Cold Storage</option>
                                    </select>
                                    @error('storage_location')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="temperature"><i class="fas fa-thermometer-half mr-1"></i>Temperature (°C)</label>
                                    <input type="number" step="0.1" name="temperature" id="temperature" class="form-control @error('temperature') is-invalid @enderror" value="{{ old('temperature', 4.0) }}" min="0" max="10">
                                    <small class="text-muted">Optimal range: 2°C - 4°C</small>
                                    @error('temperature')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="current_volume"><i class="fas fa-fill-drip mr-1"></i>Volume (Liters) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" name="current_volume" id="current_volume" class="form-control @error('current_volume') is-invalid @enderror" value="{{ old('current_volume', $totalMilkAvailable) }}" required readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Liters</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Volume will auto-update based on selected records</small>
                                    @error('current_volume')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="quality_test_results"><i class="fas fa-vial mr-1"></i>Quality Test Results</label>
                                    <textarea name="quality_test_results" id="quality_test_results" class="form-control @error('quality_test_results') is-invalid @enderror" rows="3" placeholder="Enter quality test results, fat content, protein levels, etc.">{{ old('quality_test_results') }}</textarea>
                                    @error('quality_test_results')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any additional notes or observations">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Save Storage Record
                                        </button>
                                        <a href="{{ route('milk-storage.storage.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Milk Records Selection -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-square mr-1"></i>
                        Milk Records Selection
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($milkRecords->count() > 0)
                        <div class="p-3">
                            <div class="form-group mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="select-all">
                                    <label class="custom-control-label font-weight-bold" for="select-all">
                                        <i class="fas fa-list mr-1"></i>Select All Records
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive" style="max-height: 400px;">
                            <table class="table table-hover table-striped m-0">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th style="width: 10px">
                                            <i class="fas fa-check text-success"></i>
                                        </th>
                                        <th>Record Details</th>
                                        <th>Qty (L)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($milkRecords as $record)
                                        <tr>
                                            <td>
                                                <div class="icheck-primary">
                                                    <input type="checkbox" form="storageForm" name="milk_record_ids[]" id="record_{{ $record->id }}" value="{{ $record->id }}" {{ in_array($record->id, old('milk_record_ids', [])) ? 'checked' : '' }}>
                                                    <label for="record_{{ $record->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <div class="font-weight-bold text-sm">
                                                        {{ $record->cow->tag_id }}
                                                        @if($record->cow->name)
                                                            - {{ $record->cow->name }}
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar mr-1"></i>{{ $record->record_date->format('M d') }}
                                                        <span class="badge badge-{{ $record->session == 'morning' ? 'warning' : ($record->session == 'evening' ? 'info' : 'success') }} badge-sm ml-1">
                                                            {{ ucfirst($record->session) }}
                                                        </span>
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-primary">{{ number_format($record->quantity, 1) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <span id="selected-count">0</span> records selected
                                </small>
                                <small class="text-success font-weight-bold">
                                    Total: <span id="selected-volume">0.0</span>L
                                </small>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Milk Records Available</h5>
                            <p class="text-muted">No milk records are available for storage at this time.</p>
                            <a href="{{ route('milk-records.records.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus mr-2"></i>Add Milk Record
                            </a>
                        </div>
                    @endif
                    
                    @error('milk_record_ids')
                        <div class="alert alert-danger mx-3 mb-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
            <!-- /.card -->

            <!-- Storage Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Storage Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="storage-tips">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-thermometer-half text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Temperature Control</div>
                                <small class="text-muted">Maintain 2-4°C for optimal quality</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Storage Duration</div>
                                <small class="text-muted">Store for maximum 48 hours</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-vial text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Quality Testing</div>
                                <small class="text-muted">Test before and after storage</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Contamination Prevention</div>
                                <small class="text-muted">Sanitize all equipment properly</small>
                            </div>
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
.storage-tips {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
}

.badge-sm {
    font-size: 0.7em;
}

.table-responsive {
    border: none;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Select all records checkbox
    $('#select-all').change(function() {
        $('input[name="milk_record_ids[]"]').prop('checked', $(this).prop('checked'));
        updateTotalVolume();
        updateSelectionCount();
    });
    
    // Individual record checkboxes
    $('input[name="milk_record_ids[]"]').change(function() {
        updateTotalVolume();
        updateSelectionCount();
        
        // Update select all checkbox state
        var totalRecords = $('input[name="milk_record_ids[]"]').length;
        var checkedRecords = $('input[name="milk_record_ids[]"]:checked').length;
        
        $('#select-all').prop('indeterminate', checkedRecords > 0 && checkedRecords < totalRecords);
        $('#select-all').prop('checked', checkedRecords === totalRecords);
    });
    
    // Update total volume based on selected records
    function updateTotalVolume() {
        var totalVolume = 0;
        
        $('input[name="milk_record_ids[]"]:checked').each(function() {
            var recordId = $(this).val();
            var row = $(this).closest('tr');
            var quantityText = row.find('td:last .font-weight-bold').text();
            var quantity = parseFloat(quantityText.replace(/,/g, ''));
            
            if (!isNaN(quantity)) {
                totalVolume += quantity;
            }
        });
        
        $('#current_volume').val(totalVolume.toFixed(2));
        $('#selected-volume').text(totalVolume.toFixed(1));
    }
    
    // Update selection count
    function updateSelectionCount() {
        var count = $('input[name="milk_record_ids[]"]:checked').length;
        $('#selected-count').text(count);
    }
    
    // Temperature validation
    $('#temperature').on('input', function() {
        var temp = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        // Remove existing alerts
        $group.find('.temp-alert').remove();
        
        if (!isNaN(temp)) {
            var alertClass = '';
            var alertText = '';
            
            if (temp < 2) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Temperature too low - risk of freezing';
            } else if (temp > 6) {
                alertClass = 'alert-danger';
                alertText = '<i class="fas fa-thermometer-full"></i> Temperature too high - quality risk';
            } else if (temp > 4) {
                alertClass = 'alert-info';
                alertText = '<i class="fas fa-info-circle"></i> Above optimal range but acceptable';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 temp-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Form validation
    $('#storageForm').on('submit', function(e) {
        var selectedRecords = $('input[name="milk_record_ids[]"]:checked').length;
        
        if (selectedRecords === 0) {
            e.preventDefault();
            
            // Show error in the records card
            var $recordsCard = $('.card-success');
            $recordsCard.find('.selection-error').remove();
            
            $recordsCard.find('.card-body').prepend(
                '<div class="alert alert-danger selection-error">' +
                '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                'Please select at least one milk record to store.' +
                '</div>'
            );
            
            // Scroll to records section
            $recordsCard[0].scrollIntoView({ behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
    
    // Initialize with all records selected if there are records available
    if ($('input[name="milk_record_ids[]"]').length > 0) {
        $('#select-all').prop('checked', true).trigger('change');
    }
});
</script>
@stop
