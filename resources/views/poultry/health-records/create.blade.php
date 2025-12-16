@extends('layouts.dashboard')

@section('title', isset($healthRecord) ? 'Edit Health Record' : 'Create Health Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>{{ isset($healthRecord) ? 'Edit' : 'Create' }} Health Record</h1>
            <p class="text-muted mb-0">{{ isset($healthRecord) ? 'Update health event, treatment, or diagnosis' : 'Record health event, treatment, or diagnosis for poultry batch' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Records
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
                    <i class="fas fa-file-medical"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ \App\Models\PoultryHealthRecord::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All time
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
                    <span class="info-box-text">Recovered</span>
                    <span class="info-box-number">{{ \App\Models\PoultryHealthRecord::where('outcome', 'recovered')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-heart"></i> Successful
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
                    <span class="info-box-text">Active Treatments</span>
                    <span class="info-box-number">{{ \App\Models\PoultryHealthRecord::whereIn('outcome', ['recovering', 'ongoing'])->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-pills"></i> Ongoing
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryHealthRecord::sum('cost') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Healthcare spend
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
            <form action="{{ isset($healthRecord) ? route('poultry.health-records.update', $healthRecord) : route('poultry.health-records.store') }}" 
                  method="POST" id="healthRecordForm">
                @csrf
                @if(isset($healthRecord))
                    @method('PUT')
                @endif
                
                <!-- Basic Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-1"></i>
                            Basic Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('batch_id') is-invalid @enderror" 
                                            id="batch_id" 
                                            name="batch_id" 
                                            required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-birds="{{ $batch->current_quantity }}"
                                                    {{ old('batch_id', $healthRecord->batch_id ?? '') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_code }} - {{ $batch->farm->name }} ({{ number_format($batch->current_quantity) }} birds)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="record_date"><i class="fas fa-calendar-alt mr-1"></i>Record Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('record_date') is-invalid @enderror" 
                                           id="record_date" 
                                           name="record_date" 
                                           value="{{ old('record_date', isset($healthRecord) && $healthRecord->record_date ? $healthRecord->record_date->format('Y-m-d') : date('Y-m-d')) }}" 
                                           required>
                                    @error('record_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="record_type"><i class="fas fa-tag mr-1"></i>Record Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('record_type') is-invalid @enderror" 
                                            id="record_type" 
                                            name="record_type" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="vaccination" {{ old('record_type', $healthRecord->record_type ?? '') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                        <option value="treatment" {{ old('record_type', $healthRecord->record_type ?? '') == 'treatment' ? 'selected' : '' }}>Treatment</option>
                                        <option value="diagnosis" {{ old('record_type', $healthRecord->record_type ?? '') == 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                                        <option value="checkup" {{ old('record_type', $healthRecord->record_type ?? '') == 'checkup' ? 'selected' : '' }}>Routine Checkup</option>
                                        <option value="mortality_investigation" {{ old('record_type', $healthRecord->record_type ?? '') == 'mortality_investigation' ? 'selected' : '' }}>Mortality Investigation</option>
                                    </select>
                                    @error('record_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Disease/Condition Information -->
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-disease mr-1"></i>
                            Disease/Condition Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="disease_condition"><i class="fas fa-virus mr-1"></i>Disease/Condition</label>
                                    <input type="text" 
                                           class="form-control @error('disease_condition') is-invalid @enderror" 
                                           id="disease_condition" 
                                           name="disease_condition" 
                                           value="{{ old('disease_condition', $healthRecord->disease_condition ?? '') }}" 
                                           placeholder="e.g., Newcastle Disease, Coccidiosis">
                                    @error('disease_condition')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="birds_affected"><i class="fas fa-drumstick-bite mr-1"></i>Birds Affected</label>
                                    <input type="number" 
                                           class="form-control @error('birds_affected') is-invalid @enderror" 
                                           id="birds_affected" 
                                           name="birds_affected" 
                                           value="{{ old('birds_affected', $healthRecord->birds_affected ?? '') }}" 
                                           min="0">
                                    @error('birds_affected')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="batch-size-info"></small>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="mortality_count"><i class="fas fa-skull-crossbones mr-1"></i>Mortality Count</label>
                                    <input type="number" 
                                           class="form-control @error('mortality_count') is-invalid @enderror" 
                                           id="mortality_count" 
                                           name="mortality_count" 
                                           value="{{ old('mortality_count', $healthRecord->mortality_count ?? '') }}" 
                                           min="0">
                                    @error('mortality_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="symptoms"><i class="fas fa-notes-medical mr-1"></i>Symptoms</label>
                                    <textarea class="form-control @error('symptoms') is-invalid @enderror" 
                                              id="symptoms" 
                                              name="symptoms" 
                                              rows="3" 
                                              placeholder="Describe observed symptoms...">{{ old('symptoms', $healthRecord->symptoms ?? '') }}</textarea>
                                    @error('symptoms')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diagnosis"><i class="fas fa-stethoscope mr-1"></i>Diagnosis</label>
                                    <textarea class="form-control @error('diagnosis') is-invalid @enderror" 
                                              id="diagnosis" 
                                              name="diagnosis" 
                                              rows="3" 
                                              placeholder="Veterinarian's diagnosis...">{{ old('diagnosis', $healthRecord->diagnosis ?? '') }}</textarea>
                                    @error('diagnosis')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Treatment Information -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-pills mr-1"></i>
                            Treatment Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="treatment_given"><i class="fas fa-prescription mr-1"></i>Treatment Given</label>
                                    <textarea class="form-control @error('treatment_given') is-invalid @enderror" 
                                              id="treatment_given" 
                                              name="treatment_given" 
                                              rows="3" 
                                              placeholder="Describe treatment administered...">{{ old('treatment_given', $healthRecord->treatment_given ?? '') }}</textarea>
                                    @error('treatment_given')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="medication_name"><i class="fas fa-capsules mr-1"></i>Medication Name</label>
                                    <input type="text" 
                                           class="form-control @error('medication_name') is-invalid @enderror" 
                                           id="medication_name" 
                                           name="medication_name" 
                                           value="{{ old('medication_name', $healthRecord->medication_name ?? '') }}" 
                                           placeholder="e.g., Amoxicillin">
                                    @error('medication_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="dosage"><i class="fas fa-prescription-bottle mr-1"></i>Dosage</label>
                                    <input type="text" 
                                           class="form-control @error('dosage') is-invalid @enderror" 
                                           id="dosage" 
                                           name="dosage" 
                                           value="{{ old('dosage', $healthRecord->dosage ?? '') }}" 
                                           placeholder="e.g., 10mg/kg">
                                    @error('dosage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="administration_route"><i class="fas fa-syringe mr-1"></i>Administration Route</label>
                                    <select class="form-control @error('administration_route') is-invalid @enderror" 
                                            id="administration_route" 
                                            name="administration_route">
                                        <option value="">Select Route</option>
                                        <option value="oral" {{ old('administration_route', $healthRecord->administration_route ?? '') == 'oral' ? 'selected' : '' }}>Oral</option>
                                        <option value="injection" {{ old('administration_route', $healthRecord->administration_route ?? '') == 'injection' ? 'selected' : '' }}>Injection</option>
                                        <option value="spray" {{ old('administration_route', $healthRecord->administration_route ?? '') == 'spray' ? 'selected' : '' }}>Spray</option>
                                        <option value="water" {{ old('administration_route', $healthRecord->administration_route ?? '') == 'water' ? 'selected' : '' }}>In Water</option>
                                        <option value="feed" {{ old('administration_route', $healthRecord->administration_route ?? '') == 'feed' ? 'selected' : '' }}>In Feed</option>
                                    </select>
                                    @error('administration_route')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="treatment_duration_days"><i class="fas fa-calendar-day mr-1"></i>Treatment Duration (days)</label>
                                    <input type="number" 
                                           class="form-control @error('treatment_duration_days') is-invalid @enderror" 
                                           id="treatment_duration_days" 
                                           name="treatment_duration_days" 
                                           value="{{ old('treatment_duration_days', $healthRecord->treatment_duration_days ?? '') }}" 
                                           min="1"
                                           placeholder="Number of days">
                                    @error('treatment_duration_days')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="birds_treated"><i class="fas fa-band-aid mr-1"></i>Birds Treated</label>
                                    <input type="number" 
                                           class="form-control @error('birds_treated') is-invalid @enderror" 
                                           id="birds_treated" 
                                           name="birds_treated" 
                                           value="{{ old('birds_treated', $healthRecord->birds_treated ?? '') }}" 
                                           min="0"
                                           placeholder="Number of birds">
                                    @error('birds_treated')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Follow-up & Additional Information -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-check mr-1"></i>
                            Follow-up & Additional Info
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cost"><i class="fas fa-dollar-sign mr-1"></i>Cost (KES)</label>
                                    <input type="number" 
                                           class="form-control @error('cost') is-invalid @enderror" 
                                           id="cost" 
                                           name="cost" 
                                           value="{{ old('cost', $healthRecord->cost ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           placeholder="Treatment cost">
                                    @error('cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="veterinarian_name"><i class="fas fa-user-md mr-1"></i>Veterinarian Name</label>
                                    <input type="text" 
                                           class="form-control @error('veterinarian_name') is-invalid @enderror" 
                                           id="veterinarian_name" 
                                           name="veterinarian_name" 
                                           value="{{ old('veterinarian_name', $healthRecord->veterinarian_name ?? '') }}" 
                                           placeholder="Veterinarian's name">
                                    @error('veterinarian_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="next_followup_date"><i class="fas fa-calendar-plus mr-1"></i>Next Follow-up Date</label>
                                    <input type="date" 
                                           class="form-control @error('next_followup_date') is-invalid @enderror" 
                                           id="next_followup_date" 
                                           name="next_followup_date" 
                                           value="{{ old('next_followup_date', isset($healthRecord) && $healthRecord->next_followup_date ? $healthRecord->next_followup_date->format('Y-m-d') : '') }}">
                                    @error('next_followup_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="outcome"><i class="fas fa-heartbeat mr-1"></i>Outcome</label>
                                    <select class="form-control @error('outcome') is-invalid @enderror" 
                                            id="outcome" 
                                            name="outcome">
                                        <option value="">Select Outcome</option>
                                        <option value="recovered" {{ old('outcome', $healthRecord->outcome ?? '') == 'recovered' ? 'selected' : '' }}>Recovered</option>
                                        <option value="recovering" {{ old('outcome', $healthRecord->outcome ?? '') == 'recovering' ? 'selected' : '' }}>Recovering</option>
                                        <option value="died" {{ old('outcome', $healthRecord->outcome ?? '') == 'died' ? 'selected' : '' }}>Died</option>
                                        <option value="ongoing" {{ old('outcome', $healthRecord->outcome ?? '') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                    </select>
                                    @error('outcome')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" 
                                              name="notes" 
                                              rows="2" 
                                              placeholder="Additional notes...">{{ old('notes', $healthRecord->notes ?? '') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>{{ isset($healthRecord) ? 'Update Health Record' : 'Create Health Record' }}
                            </button>
                            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Health Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book-medical mr-1"></i>
                        Health Management Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="health-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Early Detection</div>
                                <small class="text-muted">Monitor birds daily for signs of illness</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-user-md text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Veterinary Care</div>
                                <small class="text-muted">Consult licensed veterinarian for diagnosis</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-list text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Record Keeping</div>
                                <small class="text-muted">Document all treatments and outcomes</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-virus text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Biosecurity</div>
                                <small class="text-muted">Implement strict biosecurity measures</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Common Poultry Diseases -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-disease mr-1"></i>
                        Common Poultry Diseases
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger alert-sm mb-2">
                        <h6><i class="fas fa-exclamation-triangle mr-2"></i>Viral Diseases</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Newcastle Disease - High mortality</li>
                            <li>Infectious Bronchitis - Respiratory</li>
                            <li>Avian Influenza - Highly contagious</li>
                            <li>Fowl Pox - Skin lesions</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning alert-sm mb-2">
                        <h6><i class="fas fa-bacteria mr-2"></i>Bacterial Diseases</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Salmonellosis - Digestive system</li>
                            <li>Fowl Cholera - Acute septicemia</li>
                            <li>Chronic Respiratory Disease</li>
                        </ul>
                    </div>

                    <div class="alert alert-info alert-sm">
                        <h6><i class="fas fa-bug mr-2"></i>Parasitic Diseases</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Coccidiosis - Intestinal parasites</li>
                            <li>Worms - Roundworms, tapeworms</li>
                            <li>External parasites - Lice, mites</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Follow vaccination schedules</li>
                        <li>Maintain clean housing conditions</li>
                        <li>Provide proper nutrition</li>
                        <li>Isolate sick birds immediately</li>
                        <li>Complete full treatment courses</li>
                        <li>Observe withdrawal periods</li>
                        <li>Keep detailed health records</li>
                    </ul>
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
.health-guidelines {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 0.5rem;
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
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Show batch size info
    $('#batch_id').on('change', function() {
        var $selected = $(this).find(':selected');
        var birds = $selected.data('birds');
        
        if (birds) {
            $('#batch-size-info').html('<i class="fas fa-info-circle"></i> Batch size: ' + Number(birds).toLocaleString() + ' birds');
        } else {
            $('#batch-size-info').html('');
        }
    });
    
    // Validate birds affected against batch size
    $('#healthRecordForm').on('submit', function(e) {
        var $selected = $('#batch_id option:selected');
        var batchSize = parseInt($selected.data('birds')) || 0;
        var birdsAffected = parseInt($('#birds_affected').val()) || 0;
        var mortality = parseInt($('#mortality_count').val()) || 0;
        
        if (birdsAffected > batchSize) {
            e.preventDefault();
            alert('Error: Birds affected (' + birdsAffected + ') cannot exceed batch size (' + batchSize + ').');
            return false;
        }
        
        if (mortality > birdsAffected) {
            if (!confirm('Warning: Mortality count (' + mortality + ') exceeds birds affected (' + birdsAffected + '). Continue?')) {
                e.preventDefault();
                return false;
            }
        }
        
        return true;
    });
    
    // Trigger batch info on page load if batch is selected
    if ($('#batch_id').val()) {
        $('#batch_id').trigger('change');
    }
});
</script>
@stop
