@extends('layouts.dashboard')

@section('title', 'Edit Health Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Health Record</h1>
            <p class="text-muted mb-0">Update health record for {{ $healthRecord->cow->tag_id }} - {{ $healthRecord->cow->name ?? 'No Name' }} with comprehensive medical details</p>
        </div>
        <div>
            <a href="{{ route('health-records.show', $healthRecord) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-notes-medical"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Cases</span>
                    <span class="info-box-number">{{ $activeCases ?? 12 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-exclamation-circle"></i> Require attention
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Resolved Cases</span>
                    <span class="info-box-number">{{ $resolvedCases ?? 48 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-thumbs-up"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-syringe"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Follow-ups</span>
                    <span class="info-box-number">{{ $pendingFollowUps ?? 8 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar-alt"></i> Due soon
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost</span>
                    <span class="info-box-number">KES {{ number_format($totalCost ?? 125000, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-chart-line"></i> This quarter
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Health Record Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-notes-medical mr-1"></i>
                        Health Record Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('health-records.update', $healthRecord) }}" method="POST" enctype="multipart/form-data" id="healthRecordForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cow_id"><i class="fas fa-cow mr-1"></i>Cow <span class="text-danger">*</span></label>
                                    <select name="cow_id" id="cow_id" class="form-control select2 @error('cow_id') is-invalid @enderror" required>
                                        <option value="">Select Cow</option>
                                        @foreach($cows as $cow)
                                            <option value="{{ $cow->id }}" {{ old('cow_id', $healthRecord->cow_id) == $cow->id ? 'selected' : '' }}>
                                                {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cow_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="record_date"><i class="fas fa-calendar-alt mr-1"></i>Record Date <span class="text-danger">*</span></label>
                                    <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" value="{{ old('record_date', $healthRecord->record_date->format('Y-m-d')) }}" placeholder="Select date" required>
                                    @error('record_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Medical Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-stethoscope mr-2"></i>Medical Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="symptoms"><i class="fas fa-diagnoses mr-1"></i>Symptoms <span class="text-danger">*</span></label>
                                    <textarea name="symptoms" id="symptoms" class="form-control @error('symptoms') is-invalid @enderror" rows="3" placeholder="Describe observed symptoms in detail" required>{{ old('symptoms', $healthRecord->symptoms) }}</textarea>
                                    @error('symptoms')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosis"><i class="fas fa-file-medical-alt mr-1"></i>Diagnosis <span class="text-danger">*</span></label>
                                    <input type="text" name="diagnosis" id="diagnosis" class="form-control @error('diagnosis') is-invalid @enderror" value="{{ old('diagnosis', $healthRecord->diagnosis) }}" placeholder="Medical diagnosis" required>
                                    @error('diagnosis')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="veterinarian"><i class="fas fa-user-md mr-1"></i>Veterinarian</label>
                                    <input type="text" name="veterinarian" id="veterinarian" class="form-control @error('veterinarian') is-invalid @enderror" value="{{ old('veterinarian', $healthRecord->veterinarian ?? '') }}" placeholder="Attending veterinarian">
                                    @error('veterinarian')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="treatment"><i class="fas fa-pills mr-1"></i>Treatment <span class="text-danger">*</span></label>
                                    <textarea name="treatment" id="treatment" class="form-control @error('treatment') is-invalid @enderror" rows="3" placeholder="Detailed treatment administered" required>{{ old('treatment', $healthRecord->treatment) }}</textarea>
                                    @error('treatment')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status and Follow-up -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-tasks mr-2"></i>Status and Follow-up</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="active" {{ old('status', $healthRecord->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="resolved" {{ old('status', $healthRecord->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="monitoring" {{ old('status', $healthRecord->status) == 'monitoring' ? 'selected' : '' }}>Under Monitoring</option>
                                        <option value="in_progress" {{ old('status', $healthRecord->status) == 'in_progress' ? 'selected' : '' }}>Treatment in Progress</option>
                                        <option value="completed" {{ old('status', $healthRecord->status) == 'completed' ? 'selected' : '' }}>Treatment Completed</option>
                                        <option value="pending" {{ old('status', $healthRecord->status) == 'pending' ? 'selected' : '' }}>Pending Assessment</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="follow_up_date"><i class="fas fa-calendar-check mr-1"></i>Follow-up Date</label>
                                    <input type="date" name="follow_up_date" id="follow_up_date" class="form-control @error('follow_up_date') is-invalid @enderror" value="{{ old('follow_up_date', $healthRecord->follow_up_date ? $healthRecord->follow_up_date->format('Y-m-d') : '') }}">
                                    @error('follow_up_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="severity"><i class="fas fa-exclamation-triangle mr-1"></i>Severity Level</label>
                                    <select name="severity" id="severity" class="form-control @error('severity') is-invalid @enderror">
                                        <option value="">Select Severity</option>
                                        <option value="low" {{ old('severity', $healthRecord->severity ?? '') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ old('severity', $healthRecord->severity ?? '') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ old('severity', $healthRecord->severity ?? '') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="critical" {{ old('severity', $healthRecord->severity ?? '') == 'critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                    @error('severity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Cost and Documentation -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-money-bill-wave mr-2"></i>Cost and Documentation</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost"><i class="fas fa-money-bill-wave mr-1"></i>Treatment Cost (KES)</label>
                                    <input type="number" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost', $healthRecord->cost) }}" step="0.01" min="0" placeholder="0.00">
                                    @error('cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="image"><i class="fas fa-image mr-1"></i>Medical Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">Choose image file</label>
                                    </div>
                                    <small class="form-text text-muted">Upload relevant medical images (optional)</small>
                                    @if($healthRecord->image_path)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $healthRecord->image_path) }}" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">
                                            <small class="text-muted d-block">Current image - upload new one to replace</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any additional observations or remarks">{{ old('notes', $healthRecord->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Health Record
                                        </button>
                                        <a href="{{ route('health-records.show', $healthRecord) }}" class="btn btn-secondary btn-lg">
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
            <!-- Animal Information Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cow mr-1"></i>
                        Animal Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="animal-info">
                        <div class="text-center mb-3">
                            @if($healthRecord->cow->photo)
                                <img src="{{ $healthRecord->cow->photo_url }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-cow.jpg') }}" alt="Animal Photo" 
                                     class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                            @endif
                            <h5 class="mt-2">{{ $healthRecord->cow->tag_id }}</h5>
                            @if($healthRecord->cow->name)
                                <p class="text-muted">{{ $healthRecord->cow->name }}</p>
                            @endif
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-dna text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Breed</div>
                                <small class="text-muted">{{ $healthRecord->cow->breed ?? 'Not specified' }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-birthday-cake text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Age</div>
                                <small class="text-muted">{{ $healthRecord->cow->age ?? 'Unknown' }} years old</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-venus-mars text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Gender</div>
                                <small class="text-muted">{{ ucfirst($healthRecord->cow->gender ?? 'Unknown') }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Status</div>
                                <small class="text-muted">{{ ucfirst($healthRecord->cow->status ?? 'Unknown') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Health Record Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Record Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="record-summary">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-clipboard-list mr-2"></i>Current Record</h6>
                            <ul class="mb-0 pl-3">
                                <li><strong>ID:</strong> #{{ $healthRecord->id }}</li>
                                <li><strong>Created:</strong> {{ $healthRecord->record_date->format('M d, Y') }}</li>
                                <li><strong>Days ago:</strong> {{ $healthRecord->record_date->diffInDays() }} days</li>
                                <li><strong>Status:</strong> <span class="badge badge-{{ $healthRecord->status == 'resolved' ? 'success' : ($healthRecord->status == 'active' ? 'warning' : 'info') }}">{{ ucfirst(str_replace('_', ' ', $healthRecord->status)) }}</span></li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Update all fields accurately</li>
                                <li>Record exact treatment changes</li>
                                <li>Note any new symptoms</li>
                                <li>Set appropriate follow-up dates</li>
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
@stop

@section('css')
<style>
.animal-info, .record-summary {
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
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Initialize custom file input
    bsCustomFileInput.init();
    
    // Date validation - prevent future dates for record date
    $('#record_date').on('change', function() {
        var recordDate = new Date($(this).val());
        var today = new Date();
        var $group = $(this).closest('.form-group');
        
        $group.find('.date-alert').remove();
        
        if (recordDate > today) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 date-alert"><i class="fas fa-exclamation-triangle"></i> Record date cannot be in the future</div>');
        }
    });
    
    // Follow-up date validation
    $('#follow_up_date').on('change', function() {
        var followUpDate = new Date($(this).val());
        var recordDate = new Date($('#record_date').val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.followup-alert').remove();
        
        if (followUpDate <= recordDate) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 followup-alert"><i class="fas fa-info-circle"></i> Follow-up date should be after record date</div>');
        }
    });
    
    // Status change handling
    $('#status').on('change', function() {
        var status = $(this).val();
        var $followUpGroup = $('#follow_up_date').closest('.form-group');
        
        if (status === 'resolved' || status === 'completed') {
            $followUpGroup.find('label').removeClass('text-danger').find('span').remove();
            $('#follow_up_date').prop('required', false);
        } else if (status === 'active' || status === 'monitoring' || status === 'in_progress') {
            if (!$followUpGroup.find('span.text-danger').length) {
                $followUpGroup.find('label').addClass('text-danger').append(' <span class="text-danger">*</span>');
            }
            $('#follow_up_date').prop('required', true);
        }
    });
    
    // Severity level color coding
    $('#severity').on('change', function() {
        var severity = $(this).val();
        var $select = $(this);
        
        $select.removeClass('border-success border-warning border-danger border-dark');
        
        switch(severity) {
            case 'low':
                $select.addClass('border-success');
                break;
            case 'medium':
                $select.addClass('border-warning');
                break;
            case 'high':
                $select.addClass('border-danger');
                break;
            case 'critical':
                $select.addClass('border-dark');
                break;
        }
    });
    
    // Cost validation
    $('#cost').on('input', function() {
        var cost = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.cost-alert').remove();
        
        if (!isNaN(cost)) {
            if (cost > 50000) {
                $group.append('<div class="alert alert-info alert-sm mt-2 cost-alert"><i class="fas fa-info-circle"></i> High treatment cost - verify if correct</div>');
            }
        }
    });
    
    // Auto-suggest follow-up date based on severity (only if follow-up date is empty)
    $('#severity').on('change', function() {
        var severity = $(this).val();
        var recordDate = new Date($('#record_date').val());
        var followUpDate = new Date(recordDate);
        
        if (recordDate && !$('#follow_up_date').val()) {
            switch(severity) {
                case 'low':
                    followUpDate.setDate(followUpDate.getDate() + 7);
                    break;
                case 'medium':
                    followUpDate.setDate(followUpDate.getDate() + 5);
                    break;
                case 'high':
                    followUpDate.setDate(followUpDate.getDate() + 3);
                    break;
                case 'critical':
                    followUpDate.setDate(followUpDate.getDate() + 1);
                    break;
                default:
                    followUpDate.setDate(followUpDate.getDate() + 7);
            }
            
            var formattedDate = followUpDate.toISOString().split('T')[0];
            $('#follow_up_date').val(formattedDate);
        }
    });
    
    // Form validation
    $('#healthRecordForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['cow_id', 'record_date', 'symptoms', 'diagnosis', 'treatment', 'status'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Check if follow-up date is required based on status
        var status = $('#status').val();
        if ((status === 'active' || status === 'monitoring' || status === 'in_progress') && !$('#follow_up_date').val()) {
            errorMessages.push('Follow-up date is required for active cases');
            $('#follow_up_date').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate dates
        var recordDate = new Date($('#record_date').val());
        var followUpDate = new Date($('#follow_up_date').val());
        var today = new Date();
        
        if (recordDate > today) {
            errorMessages.push('Record date cannot be in the future');
            $('#record_date').addClass('is-invalid');
            isValid = false;
        }
        
        if ($('#follow_up_date').val() && followUpDate <= recordDate) {
            errorMessages.push('Follow-up date must be after record date');
            $('#follow_up_date').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
                '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
                '<ul class="mb-0">';
            
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            
            errorHtml += '</ul>' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
});
</script>
@stop
