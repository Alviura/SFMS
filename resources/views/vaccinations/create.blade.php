@extends('layouts.dashboard')

@section('title', 'Add New Vaccination')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>Add New Vaccination</h1>
            <p class="text-muted mb-0">Record a new vaccination event for a cow.</p>
        </div>
        <div>
            <a href="{{ route('vaccinations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Vaccinations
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
                        Vaccination Details
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('vaccinations.store') }}" method="POST" id="vaccinationForm">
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
                                            <label for="vaccination_date"><i class="fas fa-calendar-alt mr-1"></i>Vaccination Date <span class="text-danger">*</span></label>
                                            <input type="date" name="vaccination_date" id="vaccination_date" class="form-control @error('vaccination_date') is-invalid @enderror" value="{{ old('vaccination_date', date('Y-m-d')) }}" required>
                                            @error('vaccination_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-success mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-syringe mr-2 text-success"></i>Vaccine Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vaccine_type"><i class="fas fa-tag mr-1"></i>Vaccine Type <span class="text-danger">*</span></label>
                                            <input type="text" name="vaccine_type" id="vaccine_type" class="form-control @error('vaccine_type') is-invalid @enderror" value="{{ old('vaccine_type') }}" required>
                                            @error('vaccine_type')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="dosage"><i class="fas fa-ruler-vertical mr-1"></i>Dosage <span class="text-danger">*</span></label>
                                            <input type="text" name="dosage" id="dosage" class="form-control @error('dosage') is-invalid @enderror" value="{{ old('dosage') }}" required>
                                            @error('dosage')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="manufacturer"><i class="fas fa-industry mr-1"></i>Manufacturer</label>
                                            <input type="text" name="manufacturer" id="manufacturer" class="form-control @error('manufacturer') is-invalid @enderror" value="{{ old('manufacturer') }}">
                                            @error('manufacturer')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="batch_number"><i class="fas fa-barcode mr-1"></i>Batch Number</label>
                                            <input type="text" name="batch_number" id="batch_number" class="form-control @error('batch_number') is-invalid @enderror" value="{{ old('batch_number') }}">
                                            @error('batch_number')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="expiry_date"><i class="fas fa-calendar-times mr-1"></i>Expiry Date</label>
                                    <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" value="{{ old('expiry_date') }}">
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="card border-warning mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-tasks mr-2 text-warning"></i>Administration Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="administered_by"><i class="fas fa-user-md mr-1"></i>Administered By</label>
                                            <input type="text" name="administered_by" id="administered_by" class="form-control @error('administered_by') is-invalid @enderror" value="{{ old('administered_by') }}">
                                            @error('administered_by')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="location"><i class="fas fa-map-marker-alt mr-1"></i>Location</label>
                                            <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}">
                                            @error('location')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="next_vaccination_date"><i class="fas fa-calendar-check mr-1"></i>Next Vaccination Date</label>
                                    <input type="date" name="next_vaccination_date" id="next_vaccination_date" class="form-control @error('next_vaccination_date') is-invalid @enderror" value="{{ old('next_vaccination_date') }}">
                                    @error('next_vaccination_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                            <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save mr-2"></i>Save Vaccination Record</button>
                            <a href="{{ route('vaccinations.index') }}" class="btn btn-secondary btn-lg"><i class="fas fa-times mr-2"></i>Cancel</a>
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
                    <p>This form is used to record vaccination events. Ensure all details are accurate for proper health management.</p>
                    <ul>
                        <li><strong>Cow:</strong> Select the cow that was vaccinated.</li>
                        <li><strong>Vaccination Date:</strong> The date the procedure was performed.</li>
                        <li><strong>Vaccine Type:</strong> Specify the type of vaccine used.</li>
                        <li><strong>Next Vaccination Date:</strong> Optional, but recommended for scheduling.</li>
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
});
</script>
@stop
