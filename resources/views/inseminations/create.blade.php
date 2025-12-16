@extends('layouts.dashboard')

@section('title', 'Add New Insemination')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>Add New Insemination</h1>
            <p class="text-muted mb-0">Record a new insemination event for a cow.</p>
        </div>
        <div>
            <a href="{{ route('inseminations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Inseminations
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

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-notes-medical mr-1"></i>
                        Insemination Details
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('inseminations.store') }}" method="POST" id="inseminationForm">
                        @csrf
                        
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle mr-2 text-info"></i>Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="cow_id"><i class="fas fa-cow mr-1"></i>Cow <span class="text-danger">*</span></label>
                                            <select name="cow_id" id="cow_id" class="form-control select2 @error('cow_id') is-invalid @enderror" required>
                                                <option value="">Select Cow</option>
                                                @foreach($cows as $cow)
                                                    <option value="{{ $cow->id }}" {{ (old('cow_id') == $cow->id || (isset($selectedCow) && $selectedCow->id == $cow->id)) ? 'selected' : '' }}>
                                                        {{ $cow->tag_id }} - {{ $cow->name }}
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
                                            <label for="insemination_date"><i class="fas fa-calendar-alt mr-1"></i>Insemination Date <span class="text-danger">*</span></label>
                                            <input type="date" name="insemination_date" id="insemination_date" class="form-control @error('insemination_date') is-invalid @enderror" value="{{ old('insemination_date', date('Y-m-d')) }}" required>
                                            @error('insemination_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-dna mr-2 text-success"></i>Semen Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="semen_type"><i class="fas fa-tag mr-1"></i>Semen Type <span class="text-danger">*</span></label>
                                            <input type="text" name="semen_type" id="semen_type" class="form-control @error('semen_type') is-invalid @enderror" value="{{ old('semen_type') }}" required>
                                            @error('semen_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bull_name"><i class="fas fa-user-md mr-1"></i>Bull Name</label>
                                            <input type="text" name="bull_name" id="bull_name" class="form-control @error('bull_name') is-invalid @enderror" value="{{ old('bull_name') }}">
                                            @error('bull_name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bull_breed"><i class="fas fa-dna mr-1"></i>Bull Breed</label>
                                            <input type="text" name="bull_breed" id="bull_breed" class="form-control @error('bull_breed') is-invalid @enderror" value="{{ old('bull_breed') }}">
                                            @error('bull_breed')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="straw_batch_number"><i class="fas fa-barcode mr-1"></i>Straw Batch Number</label>
                                            <input type="text" name="straw_batch_number" id="straw_batch_number" class="form-control @error('straw_batch_number') is-invalid @enderror" value="{{ old('straw_batch_number') }}">
                                            @error('straw_batch_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-tasks mr-2 text-warning"></i>Procedure and Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="inseminator"><i class="fas fa-user-md mr-1"></i>Inseminator</label>
                                            <input type="text" name="inseminator" id="inseminator" class="form-control @error('inseminator') is-invalid @enderror" value="{{ old('inseminator') }}">
                                            @error('inseminator')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="successful" {{ old('status') == 'successful' ? 'selected' : '' }}>Successful</option>
                                                <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                            </select>
                                            @error('status')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="insemination_cost"><i class="fas fa-money-bill-wave mr-1"></i>Insemination Cost</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">KSh</span>
                                        </div>
                                        <input type="number" name="insemination_cost" id="insemination_cost" class="form-control @error('insemination_cost') is-invalid @enderror" value="{{ old('insemination_cost') }}" step="0.01" min="0">
                                        @error('insemination_cost')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_pregnancy_check_date"><i class="fas fa-calendar-check mr-1"></i>Expected Pregnancy Check Date</label>
                                    <input type="date" name="expected_pregnancy_check_date" id="expected_pregnancy_check_date" class="form-control @error('expected_pregnancy_check_date') is-invalid @enderror" value="{{ old('expected_pregnancy_check_date') }}">
                                    @error('expected_pregnancy_check_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_calving_date"><i class="fas fa-calendar-day mr-1"></i>Expected Calving Date</label>
                                    <input type="date" name="expected_calving_date" id="expected_calving_date" class="form-control @error('expected_calving_date') is-invalid @enderror" value="{{ old('expected_calving_date') }}">
                                    @error('expected_calving_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save mr-2"></i>Save Insemination</button>
                            <a href="{{ route('inseminations.index') }}" class="btn btn-secondary btn-lg"><i class="fas fa-times mr-2"></i>Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Information</h3>
                </div>
                <div class="card-body">
                    <p>This form is used to record insemination events. Ensure all details are accurate for proper breeding management.</p>
                    <ul>
                        <li><strong>Cow:</strong> Select the cow that was inseminated.</li>
                        <li><strong>Insemination Date:</strong> The date the procedure was performed.</li>
                        <li><strong>Semen Type:</strong> Specify the type of semen used.</li>
                        <li><strong>Expected Dates:</strong> These are automatically calculated based on the insemination date.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
.card.border-success {
    border: 2px solid #28a745 !important;
}
.card.border-info {
    border: 2px solid #17a2b8 !important;
}
.card.border-warning {
    border: 2px solid #ffc107 !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('.select2').select2();

    $('#insemination_date').change(function() {
        var inseminationDate = new Date($(this).val());
        
        var pregnancyCheckDate = new Date(inseminationDate);
        pregnancyCheckDate.setDate(pregnancyCheckDate.getDate() + 21);
        $('#expected_pregnancy_check_date').val(pregnancyCheckDate.toISOString().split('T')[0]);
        
        var calvingDate = new Date(inseminationDate);
        calvingDate.setDate(calvingDate.getDate() + 283);
        $('#expected_calving_date').val(calvingDate.toISOString().split('T')[0]);
    });

    if ($('#insemination_date').val()) {
        $('#insemination_date').trigger('change');
    }
});
</script>
@stop
