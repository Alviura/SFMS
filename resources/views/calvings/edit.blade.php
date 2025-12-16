@extends('layouts.dashboard')

@section('title', 'Edit Calving')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Calving</h1>
            <p class="text-muted mb-0">Update calving record for {{ $calving->dam->tag_id }} - {{ $calving->dam->name ?? 'No Name' }}</p>
        </div>
        <div>
            <a href="{{ route('calvings.show', $calving) }}" class="btn btn-secondary">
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
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-edit"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calving ID</span>
                    <span class="info-box-number">{{ $calving->id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-hashtag"></i> Editing record
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Dam</span>
                    <span class="info-box-number">{{ $calving->dam->tag_id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-female"></i> {{ $calving->dam->name ?? 'No Name' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-baby"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calf Status</span>
                    <span class="info-box-number">{{ ucfirst($calving->calf_status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $calving->calf_status == 'alive' ? '100' : '50' }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-{{ $calving->calf_status == 'alive' ? 'success' : 'warning' }}">
                            <i class="fas fa-heartbeat"></i> {{ $calving->calf_tag_id }}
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
                    <span class="info-box-text">Calving Date</span>
                    <span class="info-box-number">{{ $calving->calving_date->format('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ $calving->calving_date->format('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Calving Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-notes-medical mr-1"></i>
                        Calving Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('calvings.update', $calving) }}" method="POST" id="calvingForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dam_id"><i class="fas fa-cow mr-1"></i>Dam (Mother Cow) <span class="text-danger">*</span></label>
                                    <select name="dam_id" id="dam_id" class="form-control select2 @error('dam_id') is-invalid @enderror" required>
                                        <option value="">Select Dam</option>
                                        @foreach($cows as $cow)
                                            <option value="{{ $cow->id }}" {{ old('dam_id', $calving->dam_id) == $cow->id ? 'selected' : '' }}>
                                                {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dam_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="insemination_id"><i class="fas fa-syringe mr-1"></i>Related Insemination</label>
                                    <select name="insemination_id" id="insemination_id" class="form-control select2 @error('insemination_id') is-invalid @enderror">
                                        <option value="">None</option>
                                        @foreach($inseminations as $insemination)
                                            <option value="{{ $insemination->id }}" {{ old('insemination_id', $calving->insemination_id) == $insemination->id ? 'selected' : '' }}>
                                                {{ $insemination->insemination_date->format('M d, Y') }} - {{ $insemination->bull_name ?? 'Unknown Bull' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('insemination_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Insemination options will load after selecting a dam.</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="calving_date"><i class="fas fa-calendar-alt mr-1"></i>Calving Date <span class="text-danger">*</span></label>
                            <input type="date" name="calving_date" id="calving_date" class="form-control @error('calving_date') is-invalid @enderror" value="{{ old('calving_date', $calving->calving_date->format('Y-m-d')) }}" required>
                            @error('calving_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="calf_tag_id"><i class="fas fa-tag mr-1"></i>Calf Tag ID <span class="text-danger">*</span></label>
                                    <input type="text" name="calf_tag_id" id="calf_tag_id" class="form-control @error('calf_tag_id') is-invalid @enderror" value="{{ old('calf_tag_id', $calving->calf_tag_id) }}" placeholder="Enter calf tag identifier" required>
                                    @error('calf_tag_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="calf_gender"><i class="fas fa-venus-mars mr-1"></i>Calf Gender <span class="text-danger">*</span></label>
                                    <select name="calf_gender" id="calf_gender" class="form-control @error('calf_gender') is-invalid @enderror" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('calf_gender', $calving->calf_gender) == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('calf_gender', $calving->calf_gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('calf_gender')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="calf_weight"><i class="fas fa-weight mr-1"></i>Calf Weight (kg)</label>
                                    <input type="number" name="calf_weight" id="calf_weight" class="form-control @error('calf_weight') is-invalid @enderror" value="{{ old('calf_weight', $calving->calf_weight) }}" step="0.01" min="0" placeholder="Birth weight">
                                    @error('calf_weight')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="calf_status"><i class="fas fa-heartbeat mr-1"></i>Calf Status <span class="text-danger">*</span></label>
                                    <select name="calf_status" id="calf_status" class="form-control @error('calf_status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="alive" {{ old('calf_status', $calving->calf_status) == 'alive' ? 'selected' : '' }}>Alive</option>
                                        <option value="stillborn" {{ old('calf_status', $calving->calf_status) == 'stillborn' ? 'selected' : '' }}>Stillborn</option>
                                        <option value="died_after_birth" {{ old('calf_status', $calving->calf_status) == 'died_after_birth' ? 'selected' : '' }}>Died After Birth</option>
                                    </select>
                                    @error('calf_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="calving_status"><i class="fas fa-notes-medical mr-1"></i>Calving Status <span class="text-danger">*</span></label>
                                    <select name="calving_status" id="calving_status" class="form-control @error('calving_status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="normal" {{ old('calving_status', $calving->calving_status) == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="assisted" {{ old('calving_status', $calving->calving_status) == 'assisted' ? 'selected' : '' }}>Assisted</option>
                                        <option value="complicated" {{ old('calving_status', $calving->calving_status) == 'complicated' ? 'selected' : '' }}>Complicated</option>
                                    </select>
                                    @error('calving_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="assisted_by"><i class="fas fa-user-md mr-1"></i>Assisted By</label>
                                    <input type="text" name="assisted_by" id="assisted_by" class="form-control @error('assisted_by') is-invalid @enderror" value="{{ old('assisted_by', $calving->assisted_by) }}" placeholder="Veterinarian or assistant name">
                                    @error('assisted_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_cost"><i class="fas fa-calculator mr-1"></i>Estimated Cost (KES)</label>
                                    <div class="input-group">
                                        <input type="number" name="total_cost" id="total_cost" class="form-control @error('total_cost') is-invalid @enderror" value="{{ old('total_cost', $calving->total_cost ?? '') }}" step="0.01" min="0" placeholder="Veterinary costs">
                                        <div class="input-group-append">
                                            <span class="input-group-text">KES</span>
                                        </div>
                                    </div>
                                    @error('total_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="complications"><i class="fas fa-exclamation-triangle mr-1"></i>Complications</label>
                                    <textarea name="complications" id="complications" rows="3" class="form-control @error('complications') is-invalid @enderror" placeholder="Describe any complications during calving">{{ old('complications', $calving->complications) }}</textarea>
                                    @error('complications')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</label>
                                    <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Any additional observations or notes">{{ old('notes', $calving->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Calving
                                        </button>
                                        <a href="{{ route('calvings.show', $calving) }}" class="btn btn-secondary btn-lg">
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
            <!-- Calving Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-notes-medical mr-1"></i>
                        Calving Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="calving-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Normal Labor</div>
                                <small class="text-muted">Stage 1: 2-6 hours, Stage 2: 30 minutes - 4 hours</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-weight text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Birth Weight</div>
                                <small class="text-muted">Normal range: 35-45 kg for dairy breeds</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">When to Assist</div>
                                <small class="text-muted">No progress after 1 hour in stage 2</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-user-md text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Veterinary Care</div>
                                <small class="text-muted">Call vet if complications arise</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Post-Calving Care -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Post-Calving Care
                    </h3>
                </div>
                <div class="card-body">
                    <div class="post-calving-care">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-baby mr-2"></i>Calf Care (First 24 Hours)</h6>
                            <ul class="mb-0 pl-3">
                                <li>Ensure breathing and clear airways</li>
                                <li>Naval cord disinfection</li>
                                <li>Colostrum within 6 hours</li>
                                <li>Monitor body temperature</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-cow mr-2"></i>Dam Care</h6>
                            <ul class="mb-0 pl-3">
                                <li>Check for retained placenta</li>
                                <li>Monitor for postpartum complications</li>
                                <li>Provide fresh water and quality feed</li>
                                <li>Calcium and vitamin supplements</li>
                            </ul>
                        </div>

                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-clipboard-check mr-2"></i>Record Keeping</h6>
                            <ul class="mb-0 pl-3">
                                <li>Update breeding records</li>
                                <li>Add calf to inventory</li>
                                <li>Schedule health checks</li>
                                <li>Plan vaccination schedule</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Current Record Info -->
            <div class="card card-dark card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Record
                    </h3>
                </div>
                <div class="card-body">
                    <div class="current-record-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Created:</span>
                            <span class="font-weight-bold">{{ $calving->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Last Updated:</span>
                            <span class="font-weight-bold">{{ $calving->updated_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Days Since Calving:</span>
                            <span class="font-weight-bold">{{ $calving->calving_date->diffInDays() }} days</span>
                        </div>
                        @if($calving->calf_weight)
                        <div class="d-flex justify-content-between">
                            <span>Birth Weight:</span>
                            <span class="font-weight-bold">{{ $calving->calf_weight }} kg</span>
                        </div>
                        @endif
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
.calving-guidelines, .post-calving-care {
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

.custom-control-label::before {
    border-radius: 0.25rem;
}

.select2-container--default .select2-selection--single {
    height: 38px;
    line-height: 38px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px;
    padding-left: 12px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}

.current-record-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
    font-size: 0.9rem;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2();

    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Dam selection change handler
    $('#dam_id').change(function() {
        var damId = $(this).val();
        if (damId) {
            $.ajax({
                url: '/api/cows/' + damId + '/inseminations',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">None</option>';
                    $.each(data, function(key, insemination) {
                        var selected = '{{ old("insemination_id", $calving->insemination_id) }}' == insemination.id ? 'selected' : '';
                        options += '<option value="' + insemination.id + '" ' + selected + '>' + 
                                   insemination.insemination_date + ' - ' + 
                                   (insemination.bull_name || 'Unknown Bull') + '</option>';
                    });
                    $('#insemination_id').html(options);
                },
                error: function() {
                    var currentInsemination = '{{ old("insemination_id", $calving->insemination_id) }}';
                    var options = '<option value="">None</option>';
                    @if($calving->insemination)
                        options += '<option value="{{ $calving->insemination->id }}" selected>{{ $calving->insemination->insemination_date->format("M d, Y") }} - {{ $calving->insemination->bull_name ?? "Unknown Bull" }}</option>';
                    @endif
                    $('#insemination_id').html(options);
                }
            });
        } else {
            $('#insemination_id').html('<option value="">None</option>');
        }
    });

    // Calving status change handler for showing/hiding assistance fields
    $('#calving_status').change(function() {
        var status = $(this).val();
        var $assistedByGroup = $('#assisted_by').closest('.form-group');
        var $complicationsGroup = $('#complications').closest('.form-group');
        
        if (status === 'normal') {
            $assistedByGroup.find('label span.text-danger').remove();
            $complicationsGroup.find('label span.text-danger').remove();
        } else if (status === 'assisted' || status === 'complicated') {
            if (!$assistedByGroup.find('label span.text-danger').length) {
                $assistedByGroup.find('label').append(' <span class="text-danger">*</span>');
            }
        }
    });

    // Weight validation and feedback
    $('#calf_weight').on('input', function() {
        var weight = parseFloat($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.weight-alert').remove();
        
        if (!isNaN(weight)) {
            var alertClass = '';
            var alertText = '';
            
            if (weight < 25) {
                alertClass = 'alert-danger';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Below normal birth weight';
            } else if (weight >= 25 && weight <= 45) {
                alertClass = 'alert-success';
                alertText = '<i class="fas fa-check"></i> Normal birth weight range';
            } else if (weight > 45) {
                alertClass = 'alert-warning';
                alertText = '<i class="fas fa-info-circle"></i> Above normal birth weight';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 weight-alert">' + alertText + '</div>');
            }
        }
    });

    // Form validation
    $('#calvingForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['dam_id', 'calving_date', 'calf_tag_id', 'calf_gender', 'calf_status', 'calving_status'];
        
        requiredFields.forEach(function(field) {
            var fieldLabel = $('label[for="' + field + '"]').text().replace(' *', '');
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + fieldLabel);
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Additional validation for assisted/complicated calvings
        var calvingStatus = $('#calving_status').val();
        if ((calvingStatus === 'assisted' || calvingStatus === 'complicated') && !$('#assisted_by').val()) {
            errorMessages.push('Please specify who assisted with the calving');
            $('#assisted_by').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate calving date is not in the future
        var calvingDate = new Date($('#calving_date').val());
        var today = new Date();
        today.setHours(23, 59, 59, 999); // End of today
        
        if (calvingDate > today) {
            errorMessages.push('Calving date cannot be in the future');
            $('#calving_date').addClass('is-invalid');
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
