@extends('layouts.dashboard')

@section('title', 'Edit Health Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Health Record</h1>
            <p class="text-muted mb-0">{{ $healthRecord->record_date->format('F d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.health-records.show', $healthRecord) }}" class="btn btn-info mr-2">
                <i class="fas fa-eye mr-2"></i>View
            </a>
            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.health-records.update', $healthRecord) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Basic Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <input type="text" class="form-control" value="{{ $healthRecord->batch->batch_number }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="record_date">Record Date <span class="text-danger">*</span></label>
                                    <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" 
                                           value="{{ old('record_date', $healthRecord->record_date->format('Y-m-d')) }}" required>
                                    @error('record_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="record_type">Record Type <span class="text-danger">*</span></label>
                                    <select name="record_type" id="record_type" class="form-control @error('record_type') is-invalid @enderror" required>
                                        <option value="vaccination" {{ old('record_type', $healthRecord->record_type) == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                        <option value="treatment" {{ old('record_type', $healthRecord->record_type) == 'treatment' ? 'selected' : '' }}>Treatment</option>
                                        <option value="diagnosis" {{ old('record_type', $healthRecord->record_type) == 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                                        <option value="checkup" {{ old('record_type', $healthRecord->record_type) == 'checkup' ? 'selected' : '' }}>Routine Checkup</option>
                                        <option value="mortality_investigation" {{ old('record_type', $healthRecord->record_type) == 'mortality_investigation' ? 'selected' : '' }}>Mortality Investigation</option>
                                    </select>
                                    @error('record_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="disease_condition">Disease/Condition</label>
                                    <input type="text" name="disease_condition" id="disease_condition" class="form-control @error('disease_condition') is-invalid @enderror" 
                                           value="{{ old('disease_condition', $healthRecord->disease_condition) }}">
                                    @error('disease_condition')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="birds_affected">Birds Affected</label>
                                    <input type="number" name="birds_affected" id="birds_affected" class="form-control @error('birds_affected') is-invalid @enderror" 
                                           value="{{ old('birds_affected', $healthRecord->birds_affected) }}" min="0">
                                    @error('birds_affected')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="mortality_count">Mortality</label>
                                    <input type="number" name="mortality_count" id="mortality_count" class="form-control @error('mortality_count') is-invalid @enderror" 
                                           value="{{ old('mortality_count', $healthRecord->mortality_count) }}" min="0">
                                    @error('mortality_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="symptoms">Symptoms</label>
                                    <textarea name="symptoms" id="symptoms" rows="3" class="form-control @error('symptoms') is-invalid @enderror">{{ old('symptoms', $healthRecord->symptoms) }}</textarea>
                                    @error('symptoms')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosis">Diagnosis</label>
                                    <textarea name="diagnosis" id="diagnosis" rows="3" class="form-control @error('diagnosis') is-invalid @enderror">{{ old('diagnosis', $healthRecord->diagnosis) }}</textarea>
                                    @error('diagnosis')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="treatment_given">Treatment Given</label>
                            <textarea name="treatment_given" id="treatment_given" rows="2" class="form-control @error('treatment_given') is-invalid @enderror">{{ old('treatment_given', $healthRecord->treatment_given) }}</textarea>
                            @error('treatment_given')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="medication_name">Medication</label>
                                    <input type="text" name="medication_name" id="medication_name" class="form-control @error('medication_name') is-invalid @enderror" 
                                           value="{{ old('medication_name', $healthRecord->medication_name) }}">
                                    @error('medication_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dosage">Dosage</label>
                                    <input type="text" name="dosage" id="dosage" class="form-control @error('dosage') is-invalid @enderror" 
                                           value="{{ old('dosage', $healthRecord->dosage) }}">
                                    @error('dosage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="administration_route">Route</label>
                                    <select name="administration_route" id="administration_route" class="form-control @error('administration_route') is-invalid @enderror">
                                        <option value="">Select</option>
                                        <option value="oral" {{ old('administration_route', $healthRecord->administration_route) == 'oral' ? 'selected' : '' }}>Oral</option>
                                        <option value="injection" {{ old('administration_route', $healthRecord->administration_route) == 'injection' ? 'selected' : '' }}>Injection</option>
                                        <option value="spray" {{ old('administration_route', $healthRecord->administration_route) == 'spray' ? 'selected' : '' }}>Spray</option>
                                        <option value="water" {{ old('administration_route', $healthRecord->administration_route) == 'water' ? 'selected' : '' }}>Water</option>
                                        <option value="feed" {{ old('administration_route', $healthRecord->administration_route) == 'feed' ? 'selected' : '' }}>Feed</option>
                                    </select>
                                    @error('administration_route')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="treatment_duration_days">Duration (days)</label>
                                    <input type="number" name="treatment_duration_days" id="treatment_duration_days" class="form-control @error('treatment_duration_days') is-invalid @enderror" 
                                           value="{{ old('treatment_duration_days', $healthRecord->treatment_duration_days) }}" min="1">
                                    @error('treatment_duration_days')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="birds_treated">Birds Treated</label>
                                    <input type="number" name="birds_treated" id="birds_treated" class="form-control @error('birds_treated') is-invalid @enderror" 
                                           value="{{ old('birds_treated', $healthRecord->birds_treated) }}" min="0">
                                    @error('birds_treated')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="cost">Cost (KES)</label>
                                    <input type="number" step="0.01" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" 
                                           value="{{ old('cost', $healthRecord->cost) }}" min="0">
                                    @error('cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="veterinarian_name">Veterinarian</label>
                                    <input type="text" name="veterinarian_name" id="veterinarian_name" class="form-control @error('veterinarian_name') is-invalid @enderror" 
                                           value="{{ old('veterinarian_name', $healthRecord->veterinarian_name) }}">
                                    @error('veterinarian_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="next_followup_date">Follow-up Date</label>
                                    <input type="date" name="next_followup_date" id="next_followup_date" class="form-control @error('next_followup_date') is-invalid @enderror" 
                                           value="{{ old('next_followup_date', $healthRecord->next_followup_date ? $healthRecord->next_followup_date->format('Y-m-d') : '') }}">
                                    @error('next_followup_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="outcome">Outcome</label>
                                    <select name="outcome" id="outcome" class="form-control @error('outcome') is-invalid @enderror">
                                        <option value="">Select</option>
                                        <option value="recovered" {{ old('outcome', $healthRecord->outcome) == 'recovered' ? 'selected' : '' }}>Recovered</option>
                                        <option value="recovering" {{ old('outcome', $healthRecord->outcome) == 'recovering' ? 'selected' : '' }}>Recovering</option>
                                        <option value="died" {{ old('outcome', $healthRecord->outcome) == 'died' ? 'selected' : '' }}>Died</option>
                                        <option value="ongoing" {{ old('outcome', $healthRecord->outcome) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    </select>
                                    @error('outcome')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea name="notes" id="notes" rows="2" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $healthRecord->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Record
                        </button>
                        <a href="{{ route('poultry.health-records.show', $healthRecord) }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop
