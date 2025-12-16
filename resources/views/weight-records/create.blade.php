@extends('layouts.dashboard')

@section('title', 'Add Weight Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-weight mr-2"></i>Add Weight Record</h1>
            <p class="text-muted mb-0">Record a new weight measurement for a cow.</p>
        </div>
        <div>
            <a href="{{ route('weight-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Weight Records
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
                        Weight Record Details
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('weight-records.store') }}" method="POST" id="weightRecordForm">
                        @csrf
                        
                        <div class="card border-info mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle mr-2 text-info"></i>Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="cow_id"><i class="fas fa-cow mr-1"></i>Cow <span class="text-danger">*</span></label>
                                    <select name="cow_id" id="cow_id" class="form-control select2 @error('cow_id') is-invalid @enderror" required>
                                        <option value="">Select Cow</option>
                                        @foreach ($cows as $cow)
                                            <option value="{{ $cow->id }}" {{ (old('cow_id') == $cow->id || (isset($selectedCow) && $selectedCow->id == $cow->id)) ? 'selected' : '' }}>
                                                {{ $cow->tag_id }} - {{ $cow->name ?? 'No Name' }} ({{ ucfirst($cow->gender) }}, {{ $cow->breed }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cow_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="weight"><i class="fas fa-weight mr-1"></i>Weight (kg) <span class="text-danger">*</span></label>
                                            <input type="number" name="weight" id="weight" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight') }}" step="0.01" min="0" required>
                                            @error('weight')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="record_date"><i class="fas fa-calendar-alt mr-1"></i>Date <span class="text-danger">*</span></label>
                                            <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" value="{{ old('record_date', date('Y-m-d')) }}" required>
                                            @error('record_date')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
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
                            <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save mr-2"></i>Save Weight Record</button>
                            <a href="{{ route('weight-records.index') }}" class="btn btn-secondary btn-lg"><i class="fas fa-times mr-2"></i>Cancel</a>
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
                    <p>This form is used to record the weight of a cow on a specific date. Accurate weight records are essential for monitoring growth and health.</p>
                    <ul>
                        <li><strong>Cow:</strong> Select the cow from the list.</li>
                        <li><strong>Weight:</strong> Enter the weight in kilograms (kg).</li>
                        <li><strong>Date:</strong> The date the weight was recorded.</li>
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
.card.border-info {
    border: 2px solid #17a2b8 !important;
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
