@extends('layouts.dashboard')

@section('title', isset($vaccinationSchedule) ? 'Edit Vaccination Schedule' : 'Create Vaccination Schedule')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>{{ isset($vaccinationSchedule) ? 'Edit' : 'Create' }} Vaccination Schedule</h1>
            <p class="text-muted mb-0">{{ isset($vaccinationSchedule) ? 'Update vaccination schedule details' : 'Plan and schedule vaccination for a poultry batch' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Schedules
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
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Schedules</span>
                    <span class="info-box-number">{{ \App\Models\VaccinationSchedule::count() }}</span>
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
                    <span class="info-box-text">Completed</span>
                    <span class="info-box-number">{{ \App\Models\VaccinationSchedule::where('status', 'completed')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-shield-virus"></i> Protected
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Scheduled</span>
                    <span class="info-box-number">{{ \App\Models\VaccinationSchedule::where('status', 'scheduled')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Upcoming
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
                    <span class="info-box-number">KES {{ number_format(\App\Models\VaccinationSchedule::sum('total_cost') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Vaccination spend
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Vaccination Schedule Form -->
            <form action="{{ isset($vaccinationSchedule) ? route('poultry.vaccination-schedules.update', $vaccinationSchedule) : route('poultry.vaccination-schedules.store') }}" 
                  method="POST" id="vaccinationForm">
                @csrf
                @if(isset($vaccinationSchedule))
                    @method('PUT')
                @endif
                
                <!-- Vaccination Details -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-1"></i>
                            Vaccination Details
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
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('batch_id') is-invalid @enderror" 
                                            id="batch_id" 
                                            name="batch_id" 
                                            required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-birds="{{ $batch->current_quantity }}"
                                                    data-placement-date="{{ $batch->placement_date->format('Y-m-d') }}"
                                                    {{ old('batch_id', $vaccinationSchedule->batch_id ?? '') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_code }} - {{ $batch->farm->name }} ({{ number_format($batch->current_quantity) }} birds)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="vaccination_date"><i class="fas fa-calendar-alt mr-1"></i>Vaccination Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('vaccination_date') is-invalid @enderror" 
                                           id="vaccination_date" 
                                           name="vaccination_date" 
                                           value="{{ old('vaccination_date', isset($vaccinationSchedule) && $vaccinationSchedule->vaccination_date ? $vaccinationSchedule->vaccination_date->format('Y-m-d') : '') }}" 
                                           required>
                                    @error('vaccination_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="bird_age_days"><i class="fas fa-birthday-cake mr-1"></i>Bird Age (days) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('bird_age_days') is-invalid @enderror" 
                                           id="bird_age_days" 
                                           name="bird_age_days" 
                                           value="{{ old('bird_age_days', $vaccinationSchedule->bird_age_days ?? '') }}" 
                                           min="0"
                                           required
                                           placeholder="Age in days">
                                    @error('bird_age_days')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="age-info"></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vaccine_name"><i class="fas fa-vial mr-1"></i>Vaccine Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('vaccine_name') is-invalid @enderror" 
                                           id="vaccine_name" 
                                           name="vaccine_name" 
                                           value="{{ old('vaccine_name', $vaccinationSchedule->vaccine_name ?? '') }}" 
                                           placeholder="e.g., Newcastle Disease Vaccine"
                                           required>
                                    @error('vaccine_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="disease_target"><i class="fas fa-virus-slash mr-1"></i>Disease Target <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('disease_target') is-invalid @enderror" 
                                           id="disease_target" 
                                           name="disease_target" 
                                           value="{{ old('disease_target', $vaccinationSchedule->disease_target ?? '') }}" 
                                           placeholder="e.g., Newcastle Disease, Gumboro"
                                           required>
                                    @error('disease_target')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="administration_method"><i class="fas fa-syringe mr-1"></i>Administration Method <span class="text-danger">*</span></label>
                                    <select class="form-control @error('administration_method') is-invalid @enderror" 
                                            id="administration_method" 
                                            name="administration_method" 
                                            required>
                                        <option value="">Select Method</option>
                                        <option value="injection" {{ old('administration_method', $vaccinationSchedule->administration_method ?? '') == 'injection' ? 'selected' : '' }}>Injection</option>
                                        <option value="oral" {{ old('administration_method', $vaccinationSchedule->administration_method ?? '') == 'oral' ? 'selected' : '' }}>Oral</option>
                                        <option value="spray" {{ old('administration_method', $vaccinationSchedule->administration_method ?? '') == 'spray' ? 'selected' : '' }}>Spray</option>
                                        <option value="water" {{ old('administration_method', $vaccinationSchedule->administration_method ?? '') == 'water' ? 'selected' : '' }}>In Water</option>
                                        <option value="eye_drop" {{ old('administration_method', $vaccinationSchedule->administration_method ?? '') == 'eye_drop' ? 'selected' : '' }}>Eye Drop</option>
                                    </select>
                                    @error('administration_method')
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
                                           value="{{ old('dosage', $vaccinationSchedule->dosage ?? '') }}" 
                                           placeholder="e.g., 0.5ml per bird">
                                    @error('dosage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="number_of_birds"><i class="fas fa-drumstick-bite mr-1"></i>Number of Birds</label>
                                    <input type="number" 
                                           class="form-control @error('number_of_birds') is-invalid @enderror" 
                                           id="number_of_birds" 
                                           name="number_of_birds" 
                                           value="{{ old('number_of_birds', $vaccinationSchedule->number_of_birds ?? '') }}" 
                                           min="0"
                                           placeholder="Birds to vaccinate">
                                    @error('number_of_birds')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vaccine Information -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box-open mr-1"></i>
                            Vaccine Information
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
                                    <label for="vaccine_manufacturer"><i class="fas fa-industry mr-1"></i>Manufacturer</label>
                                    <input type="text" 
                                           class="form-control @error('vaccine_manufacturer') is-invalid @enderror" 
                                           id="vaccine_manufacturer" 
                                           name="vaccine_manufacturer" 
                                           value="{{ old('vaccine_manufacturer', $vaccinationSchedule->vaccine_manufacturer ?? '') }}" 
                                           placeholder="Manufacturer name">
                                    @error('vaccine_manufacturer')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vaccine_batch_number"><i class="fas fa-hashtag mr-1"></i>Batch Number</label>
                                    <input type="text" 
                                           class="form-control @error('vaccine_batch_number') is-invalid @enderror" 
                                           id="vaccine_batch_number" 
                                           name="vaccine_batch_number" 
                                           value="{{ old('vaccine_batch_number', $vaccinationSchedule->vaccine_batch_number ?? '') }}" 
                                           placeholder="Batch/Lot number">
                                    @error('vaccine_batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vaccine_expiry_date"><i class="fas fa-calendar-times mr-1"></i>Expiry Date</label>
                                    <input type="date" 
                                           class="form-control @error('vaccine_expiry_date') is-invalid @enderror" 
                                           id="vaccine_expiry_date" 
                                           name="vaccine_expiry_date" 
                                           value="{{ old('vaccine_expiry_date', isset($vaccinationSchedule) && $vaccinationSchedule->vaccine_expiry_date ? $vaccinationSchedule->vaccine_expiry_date->format('Y-m-d') : '') }}">
                                    @error('vaccine_expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cost & Personnel -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-money-bill mr-1"></i>
                            Cost & Personnel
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
                                    <label for="cost_per_dose"><i class="fas fa-dollar-sign mr-1"></i>Cost Per Dose (KES)</label>
                                    <input type="number" 
                                           class="form-control @error('cost_per_dose') is-invalid @enderror" 
                                           id="cost_per_dose" 
                                           name="cost_per_dose" 
                                           value="{{ old('cost_per_dose', $vaccinationSchedule->cost_per_dose ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           placeholder="Cost per dose">
                                    @error('cost_per_dose')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_cost"><i class="fas fa-calculator mr-1"></i>Total Cost (KES)</label>
                                    <input type="number" 
                                           class="form-control @error('total_cost') is-invalid @enderror" 
                                           id="total_cost" 
                                           name="total_cost" 
                                           value="{{ old('total_cost', $vaccinationSchedule->total_cost ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           readonly
                                           placeholder="Auto-calculated">
                                    @error('total_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Calculated automatically</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="veterinarian_name"><i class="fas fa-user-md mr-1"></i>Veterinarian</label>
                                    <input type="text" 
                                           class="form-control @error('veterinarian_name') is-invalid @enderror" 
                                           id="veterinarian_name" 
                                           name="veterinarian_name" 
                                           value="{{ old('veterinarian_name', $vaccinationSchedule->veterinarian_name ?? '') }}" 
                                           placeholder="Veterinarian's name">
                                    @error('veterinarian_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-info-circle mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="scheduled" {{ old('status', $vaccinationSchedule->status ?? 'scheduled') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="completed" {{ old('status', $vaccinationSchedule->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status', $vaccinationSchedule->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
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
                                              placeholder="Additional notes...">{{ old('notes', $vaccinationSchedule->notes ?? '') }}</textarea>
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
                                <i class="fas fa-save mr-2"></i>{{ isset($vaccinationSchedule) ? 'Update Schedule' : 'Create Schedule' }}
                            </button>
                            <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Vaccination Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book-medical mr-1"></i>
                        Vaccination Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="vaccination-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Follow Schedule</div>
                                <small class="text-muted">Administer vaccines at recommended ages</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-thermometer-half text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Storage</div>
                                <small class="text-muted">Keep vaccines refrigerated at 2-8°C</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timing</div>
                                <small class="text-muted">Vaccinate healthy birds in cool hours</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Record Keeping</div>
                                <small class="text-muted">Document all vaccination details</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Common Vaccination Schedule -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-check mr-1"></i>
                        Common Schedule
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info alert-sm mb-2">
                        <h6><i class="fas fa-drumstick-bite mr-2"></i>Broiler</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Day 1: Marek's Disease</li>
                            <li>Day 7-10: Newcastle + IB</li>
                            <li>Day 14: Gumboro</li>
                            <li>Day 21: ND + IB Booster</li>
                            <li>Day 24: Gumboro Booster</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning alert-sm">
                        <h6><i class="fas fa-egg mr-2"></i>Layer</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Day 1: Marek's Disease</li>
                            <li>Week 6: Fowl Pox</li>
                            <li>Week 8: Newcastle Disease</li>
                            <li>Week 12: IB + ND Booster</li>
                            <li>Week 16: Fowl Pox, EDS</li>
                            <li>Week 18: ND + IB Final</li>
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
                        <li>Use certified vaccines only</li>
                        <li>Check expiry dates before use</li>
                        <li>Maintain cold chain</li>
                        <li>Use sterile equipment</li>
                        <li>Vaccinate healthy birds only</li>
                        <li>Record batch numbers</li>
                        <li>Monitor post-vaccination reactions</li>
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
.vaccination-guidelines {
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
    
    // Calculate bird age when batch or date changes
    $('#batch_id, #vaccination_date').on('change', function() {
        calculateBirdAge();
    });
    
    function calculateBirdAge() {
        var $selected = $('#batch_id option:selected');
        var placementDate = $selected.data('placement-date');
        var vaccinationDate = $('#vaccination_date').val();
        
        if (placementDate && vaccinationDate) {
            var placement = new Date(placementDate);
            var vaccination = new Date(vaccinationDate);
            var diffDays = Math.floor((vaccination - placement) / (1000 * 60 * 60 * 24));
            
            if (diffDays >= 0) {
                $('#bird_age_days').val(diffDays);
                $('#age-info').html('<i class="fas fa-info-circle"></i> Birds will be ' + diffDays + ' days old');
            } else {
                $('#age-info').html('<i class="fas fa-exclamation-triangle text-danger"></i> Vaccination date before placement');
            }
        }
    }
    
    // Auto-calculate total cost
    function calculateTotalCost() {
        var birds = parseFloat($('#number_of_birds').val()) || 0;
        var costPerDose = parseFloat($('#cost_per_dose').val()) || 0;
        var total = birds * costPerDose;
        $('#total_cost').val(total.toFixed(2));
    }
    
    $('#number_of_birds, #cost_per_dose').on('input', calculateTotalCost);
    
    // Set number of birds when batch is selected
    $('#batch_id').on('change', function() {
        var $selected = $(this).find(':selected');
        var birds = $selected.data('birds');
        
        if (birds && !$('#number_of_birds').val()) {
            $('#number_of_birds').val(birds);
            calculateTotalCost();
        }
    });
    
    // Form validation
    $('#vaccinationForm').on('submit', function(e) {
        var vaccinationDate = new Date($('#vaccination_date').val());
        var expiryDate = $('#vaccine_expiry_date').val();
        
        if (expiryDate && new Date(expiryDate) < vaccinationDate) {
            e.preventDefault();
            alert('Error: Vaccine will be expired by vaccination date!');
            return false;
        }
        
        return true;
    });
    
    // Initialize calculations
    calculateBirdAge();
    calculateTotalCost();
});
</script>
@stop
