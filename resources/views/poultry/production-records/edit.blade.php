@extends('layouts.dashboard')

@section('title', 'Edit Production Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Production Record</h1>
            <p class="text-muted mb-0">{{ $productionRecord->record_date->format('F d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.production-records.show', $productionRecord) }}" class="btn btn-info mr-2">
                <i class="fas fa-eye mr-2"></i>View
            </a>
            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.production-records.update', $productionRecord) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i>Production Data</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <input type="text" class="form-control" value="{{ $productionRecord->batch->batch_number }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="record_date">Record Date <span class="text-danger">*</span></label>
                                    <input type="date" name="record_date" id="record_date" class="form-control @error('record_date') is-invalid @enderror" 
                                           value="{{ old('record_date', $productionRecord->record_date->format('Y-m-d')) }}" required>
                                    @error('record_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="birds_count">Birds Count <span class="text-danger">*</span></label>
                                    <input type="number" name="birds_count" id="birds_count" class="form-control @error('birds_count') is-invalid @enderror" 
                                           value="{{ old('birds_count', $productionRecord->birds_count) }}" required>
                                    @error('birds_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="mortality_count">Mortality <span class="text-danger">*</span></label>
                                    <input type="number" name="mortality_count" id="mortality_count" class="form-control @error('mortality_count') is-invalid @enderror" 
                                           value="{{ old('mortality_count', $productionRecord->mortality_count) }}" min="0" required>
                                    @error('mortality_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="culled_count">Culled</label>
                                    <input type="number" name="culled_count" id="culled_count" class="form-control @error('culled_count') is-invalid @enderror" 
                                           value="{{ old('culled_count', $productionRecord->culled_count) }}" min="0">
                                    @error('culled_count')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="eggs_collected">Eggs Collected</label>
                                    <input type="number" name="eggs_collected" id="eggs_collected" class="form-control @error('eggs_collected') is-invalid @enderror" 
                                           value="{{ old('eggs_collected', $productionRecord->eggs_collected) }}" min="0">
                                    @error('eggs_collected')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feed_consumed_kg">Feed Consumed (kg) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="feed_consumed_kg" id="feed_consumed_kg" class="form-control @error('feed_consumed_kg') is-invalid @enderror" 
                                           value="{{ old('feed_consumed_kg', $productionRecord->feed_consumed_kg) }}" required>
                                    @error('feed_consumed_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="water_consumed_liters">Water Consumed (liters)</label>
                                    <input type="number" step="0.01" name="water_consumed_liters" id="water_consumed_liters" class="form-control @error('water_consumed_liters') is-invalid @enderror" 
                                           value="{{ old('water_consumed_liters', $productionRecord->water_consumed_liters) }}">
                                    @error('water_consumed_liters')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="average_weight_grams">Average Weight (grams)</label>
                                    <input type="number" step="0.01" name="average_weight_grams" id="average_weight_grams" class="form-control @error('average_weight_grams') is-invalid @enderror" 
                                           value="{{ old('average_weight_grams', $productionRecord->average_weight_grams) }}">
                                    @error('average_weight_grams')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="temperature_celsius">Temperature (°C)</label>
                                    <input type="number" step="0.1" name="temperature_celsius" id="temperature_celsius" class="form-control @error('temperature_celsius') is-invalid @enderror" 
                                           value="{{ old('temperature_celsius', $productionRecord->temperature_celsius) }}">
                                    @error('temperature_celsius')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="humidity_percent">Humidity (%)</label>
                                    <input type="number" step="0.1" name="humidity_percent" id="humidity_percent" class="form-control @error('humidity_percent') is-invalid @enderror" 
                                           value="{{ old('humidity_percent', $productionRecord->humidity_percent) }}" min="0" max="100">
                                    @error('humidity_percent')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medication_given">Medication Given</label>
                                    <input type="text" name="medication_given" id="medication_given" class="form-control @error('medication_given') is-invalid @enderror" 
                                           value="{{ old('medication_given', $productionRecord->medication_given) }}">
                                    @error('medication_given')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medication_cost">Medication Cost (KES)</label>
                                    <input type="number" step="0.01" name="medication_cost" id="medication_cost" class="form-control @error('medication_cost') is-invalid @enderror" 
                                           value="{{ old('medication_cost', $productionRecord->medication_cost) }}" min="0">
                                    @error('medication_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $productionRecord->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Record
                        </button>
                        <a href="{{ route('poultry.production-records.show', $productionRecord) }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop
