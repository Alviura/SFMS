@extends('layouts.dashboard')

@section('title', 'Health Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>Health Record</h1>
            <p class="text-muted mb-0">{{ $healthRecord->record_date->format('F d, Y') }} - {{ $healthRecord->batch->batch_number }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.health-records.edit', $healthRecord) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Record Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Record Information</h3>
                    <div class="card-tools">
                        <span class="badge badge-{{ $healthRecord->record_type == 'vaccination' ? 'success' : ($healthRecord->record_type == 'treatment' ? 'warning' : 'info') }}">
                            {{ ucfirst(str_replace('_', ' ', $healthRecord->record_type)) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date:</strong> {{ $healthRecord->record_date->format('M d, Y') }}</p>
                            <p><strong>Batch:</strong> {{ $healthRecord->batch->batch_number }}</p>
                            <p><strong>Farm:</strong> {{ $healthRecord->batch->farm->name }}</p>
                            @if($healthRecord->disease_condition)
                            <p><strong>Disease/Condition:</strong> {{ $healthRecord->disease_condition }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($healthRecord->birds_affected)
                            <p><strong>Birds Affected:</strong> <span class="badge badge-{{ $healthRecord->birds_affected > 50 ? 'danger' : 'warning' }}">{{ number_format($healthRecord->birds_affected) }}</span></p>
                            @endif
                            @if($healthRecord->birds_treated)
                            <p><strong>Birds Treated:</strong> {{ number_format($healthRecord->birds_treated) }}</p>
                            @endif
                            @if($healthRecord->mortality_count)
                            <p><strong>Mortality:</strong> <span class="badge badge-danger">{{ $healthRecord->mortality_count }}</span></p>
                            @endif
                            @if($healthRecord->outcome)
                            <p><strong>Outcome:</strong> 
                                <span class="badge badge-{{ $healthRecord->outcome == 'recovered' ? 'success' : ($healthRecord->outcome == 'recovering' ? 'info' : ($healthRecord->outcome == 'died' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($healthRecord->outcome) }}
                                </span>
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Symptoms & Diagnosis -->
            @if($healthRecord->symptoms || $healthRecord->diagnosis)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-stethoscope mr-1"></i>Symptoms & Diagnosis</h3>
                </div>
                <div class="card-body">
                    @if($healthRecord->symptoms)
                    <h5>Symptoms:</h5>
                    <p>{{ $healthRecord->symptoms }}</p>
                    @endif
                    @if($healthRecord->diagnosis)
                    <h5 class="mt-3">Diagnosis:</h5>
                    <p>{{ $healthRecord->diagnosis }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Treatment Information -->
            @if($healthRecord->treatment_given || $healthRecord->medication_name)
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-pills mr-1"></i>Treatment Details</h3>
                </div>
                <div class="card-body">
                    @if($healthRecord->treatment_given)
                    <p><strong>Treatment Given:</strong><br>{{ $healthRecord->treatment_given }}</p>
                    @endif
                    @if($healthRecord->medication_name)
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p><strong>Medication:</strong> {{ $healthRecord->medication_name }}</p>
                            @if($healthRecord->dosage)
                            <p><strong>Dosage:</strong> {{ $healthRecord->dosage }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($healthRecord->administration_route)
                            <p><strong>Route:</strong> {{ ucfirst($healthRecord->administration_route) }}</p>
                            @endif
                            @if($healthRecord->treatment_duration_days)
                            <p><strong>Duration:</strong> {{ $healthRecord->treatment_duration_days }} days</p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($healthRecord->notes)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                </div>
                <div class="card-body">
                    <p>{{ $healthRecord->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Batch Info -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-1"></i>Batch Info</h3>
                </div>
                <div class="card-body">
                    <p><strong>Batch:</strong> {{ $healthRecord->batch->batch_number }}</p>
                    <p><strong>Farm:</strong> {{ $healthRecord->batch->farm->name }}</p>
                    <p><strong>House:</strong> {{ $healthRecord->batch->house->name }}</p>
                    <p><strong>Current Birds:</strong> {{ number_format($healthRecord->batch->current_quantity) }}</p>
                    <a href="{{ route('poultry.batches.show', $healthRecord->batch) }}" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-eye mr-1"></i>View Batch
                    </a>
                </div>
            </div>

            <!-- Veterinarian Info -->
            @if($healthRecord->veterinarian_name || $healthRecord->cost)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-md mr-1"></i>Professional Details</h3>
                </div>
                <div class="card-body">
                    @if($healthRecord->veterinarian_name)
                    <p><strong>Veterinarian:</strong> {{ $healthRecord->veterinarian_name }}</p>
                    @endif
                    @if($healthRecord->cost)
                    <p><strong>Cost:</strong> KES {{ number_format($healthRecord->cost, 2) }}</p>
                    @endif
                    @if($healthRecord->next_followup_date)
                    <p><strong>Follow-up:</strong> {{ $healthRecord->next_followup_date->format('M d, Y') }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Record Metadata -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock mr-1"></i>Record Details</h3>
                </div>
                <div class="card-body">
                    <p><strong>Recorded by:</strong> {{ $healthRecord->recorder->name ?? 'System' }}</p>
                    <p><strong>Created:</strong> {{ $healthRecord->created_at->format('M d, Y H:i') }}</p>
                    @if($healthRecord->updated_at != $healthRecord->created_at)
                    <p><strong>Updated:</strong> {{ $healthRecord->updated_at->format('M d, Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
