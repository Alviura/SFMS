@extends('adminlte::page')

@section('title', 'Edit Vaccination Schedule')

@section('content_header')
    <h1>Edit Vaccination Schedule</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Schedule Information</h3>
    </div>
    <form action="{{ route('poultry.vaccination-schedules.update', $schedule) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="batch_id">Batch <span class="text-danger">*</span></label>
                        <select name="batch_id" id="batch_id" 
                                class="form-control @error('batch_id') is-invalid @enderror" required>
                            <option value="">Select Batch</option>
                            @foreach(\App\Models\PoultryBatch::where('status', 'active')->get() as $batch)
                                <option value="{{ $batch->id }}" {{ old('batch_id', $schedule->batch_id) == $batch->id ? 'selected' : '' }}>
                                    {{ $batch->batch_number }} - {{ $batch->bird_type }}
                                </option>
                            @endforeach
                        </select>
                        @error('batch_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="vaccine_name">Vaccine Name <span class="text-danger">*</span></label>
                        <input type="text" name="vaccine_name" id="vaccine_name" 
                               class="form-control @error('vaccine_name') is-invalid @enderror" 
                               value="{{ old('vaccine_name', $schedule->vaccine_name) }}" required>
                        @error('vaccine_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="2" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $schedule->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="scheduled_date">Scheduled Date <span class="text-danger">*</span></label>
                        <input type="date" name="scheduled_date" id="scheduled_date" 
                               class="form-control @error('scheduled_date') is-invalid @enderror" 
                               value="{{ old('scheduled_date', $schedule->scheduled_date->format('Y-m-d')) }}" required>
                        @error('scheduled_date')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="bird_age_days">Bird Age (Days) <span class="text-danger">*</span></label>
                        <input type="number" name="bird_age_days" id="bird_age_days" 
                               class="form-control @error('bird_age_days') is-invalid @enderror" 
                               value="{{ old('bird_age_days', $schedule->bird_age_days) }}" min="0" required>
                        @error('bird_age_days')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="administration_method">Method <span class="text-danger">*</span></label>
                        <select name="administration_method" id="administration_method" 
                                class="form-control @error('administration_method') is-invalid @enderror" required>
                            <option value="">Select Method</option>
                            <option value="injection" {{ old('administration_method', $schedule->administration_method) == 'injection' ? 'selected' : '' }}>Injection</option>
                            <option value="drinking_water" {{ old('administration_method', $schedule->administration_method) == 'drinking_water' ? 'selected' : '' }}>Drinking Water</option>
                            <option value="spray" {{ old('administration_method', $schedule->administration_method) == 'spray' ? 'selected' : '' }}>Spray</option>
                            <option value="eye_drop" {{ old('administration_method', $schedule->administration_method) == 'eye_drop' ? 'selected' : '' }}>Eye Drop</option>
                        </select>
                        @error('administration_method')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="dosage">Dosage</label>
                        <input type="text" name="dosage" id="dosage" 
                               class="form-control @error('dosage') is-invalid @enderror" 
                               value="{{ old('dosage', $schedule->dosage) }}">
                        @error('dosage')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" 
                                class="form-control @error('status') is-invalid @enderror" required>
                            <option value="pending" {{ old('status', $schedule->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status', $schedule->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $schedule->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div id="completion-fields" style="display: {{ old('status', $schedule->status) == 'completed' ? 'block' : 'none' }};">
                <hr>
                <h5>Completion Details</h5>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="administered_date">Administered Date</label>
                            <input type="date" name="administered_date" id="administered_date" 
                                   class="form-control @error('administered_date') is-invalid @enderror" 
                                   value="{{ old('administered_date', $schedule->administered_date ? $schedule->administered_date->format('Y-m-d') : '') }}">
                            @error('administered_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="administered_by">Administered By</label>
                            <input type="text" name="administered_by" id="administered_by" 
                                   class="form-control @error('administered_by') is-invalid @enderror" 
                                   value="{{ old('administered_by', $schedule->administered_by) }}">
                            @error('administered_by')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="birds_vaccinated">Birds Vaccinated</label>
                            <input type="number" name="birds_vaccinated" id="birds_vaccinated" 
                                   class="form-control @error('birds_vaccinated') is-invalid @enderror" 
                                   value="{{ old('birds_vaccinated', $schedule->birds_vaccinated) }}" min="0">
                            @error('birds_vaccinated')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="cost">Cost</label>
                            <input type="number" name="cost" id="cost" 
                                   class="form-control @error('cost') is-invalid @enderror" 
                                   value="{{ old('cost', $schedule->cost) }}" step="0.01" min="0">
                            @error('cost')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" rows="3" 
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $schedule->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Schedule
            </button>
            <a href="{{ route('poultry.vaccination-schedules.show', $schedule) }}" class="btn btn-default">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    $('#status').on('change', function() {
        if ($(this).val() == 'completed') {
            $('#completion-fields').slideDown();
            $('#administered_date').val('{{ now()->format("Y-m-d") }}');
        } else {
            $('#completion-fields').slideUp();
        }
    });
});
</script>
@stop
