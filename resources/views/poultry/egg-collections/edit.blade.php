@extends('layouts.dashboard')

@section('title', 'Edit Egg Collection')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Egg Collection</h1>
            <p class="text-muted mb-0">{{ $eggCollection->collection_date->format('F d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.egg-collections.show', $eggCollection) }}" class="btn btn-info mr-2">
                <i class="fas fa-eye mr-2"></i>View
            </a>
            <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.egg-collections.update', $eggCollection) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-egg mr-1"></i>Collection Data</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <input type="text" class="form-control" value="{{ $eggCollection->batch->batch_number }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_date">Collection Date <span class="text-danger">*</span></label>
                                    <input type="date" name="collection_date" id="collection_date" class="form-control @error('collection_date') is-invalid @enderror" 
                                           value="{{ old('collection_date', $eggCollection->collection_date->format('Y-m-d')) }}" required>
                                    @error('collection_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collection_time">Collection Time</label>
                                    <input type="time" name="collection_time" id="collection_time" class="form-control @error('collection_time') is-invalid @enderror" 
                                           value="{{ old('collection_time', $eggCollection->collection_time) }}">
                                    @error('collection_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="good_eggs">Good Eggs <span class="text-danger">*</span></label>
                                    <input type="number" name="good_eggs" id="good_eggs" class="form-control @error('good_eggs') is-invalid @enderror" 
                                           value="{{ old('good_eggs', $eggCollection->good_eggs) }}" min="0" required>
                                    @error('good_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="broken_eggs">Broken Eggs</label>
                                    <input type="number" name="broken_eggs" id="broken_eggs" class="form-control @error('broken_eggs') is-invalid @enderror" 
                                           value="{{ old('broken_eggs', $eggCollection->broken_eggs) }}" min="0">
                                    @error('broken_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="dirty_eggs">Dirty Eggs</label>
                                    <input type="number" name="dirty_eggs" id="dirty_eggs" class="form-control @error('dirty_eggs') is-invalid @enderror" 
                                           value="{{ old('dirty_eggs', $eggCollection->dirty_eggs) }}" min="0">
                                    @error('dirty_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="small_eggs">Small Eggs</label>
                                    <input type="number" name="small_eggs" id="small_eggs" class="form-control @error('small_eggs') is-invalid @enderror" 
                                           value="{{ old('small_eggs', $eggCollection->small_eggs) }}" min="0">
                                    @error('small_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="double_yolk_eggs">Double Yolk Eggs</label>
                                    <input type="number" name="double_yolk_eggs" id="double_yolk_eggs" class="form-control @error('double_yolk_eggs') is-invalid @enderror" 
                                           value="{{ old('double_yolk_eggs', $eggCollection->double_yolk_eggs) }}" min="0">
                                    @error('double_yolk_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="soft_shell_eggs">Soft Shell Eggs</label>
                                    <input type="number" name="soft_shell_eggs" id="soft_shell_eggs" class="form-control @error('soft_shell_eggs') is-invalid @enderror" 
                                           value="{{ old('soft_shell_eggs', $eggCollection->soft_shell_eggs) }}" min="0">
                                    @error('soft_shell_eggs')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="average_weight_grams">Average Weight (grams)</label>
                                    <input type="number" step="0.01" name="average_weight_grams" id="average_weight_grams" class="form-control @error('average_weight_grams') is-invalid @enderror" 
                                           value="{{ old('average_weight_grams', $eggCollection->average_weight_grams) }}" min="0">
                                    @error('average_weight_grams')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="temperature_celsius">Temperature (°C)</label>
                                    <input type="number" step="0.1" name="temperature_celsius" id="temperature_celsius" class="form-control @error('temperature_celsius') is-invalid @enderror" 
                                           value="{{ old('temperature_celsius', $eggCollection->temperature_celsius) }}">
                                    @error('temperature_celsius')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="humidity_percent">Humidity (%)</label>
                                    <input type="number" step="0.1" name="humidity_percent" id="humidity_percent" class="form-control @error('humidity_percent') is-invalid @enderror" 
                                           value="{{ old('humidity_percent', $eggCollection->humidity_percent) }}" min="0" max="100">
                                    @error('humidity_percent')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collected_by">Collected By</label>
                                    <input type="text" name="collected_by" id="collected_by" class="form-control @error('collected_by') is-invalid @enderror" 
                                           value="{{ old('collected_by', $eggCollection->collected_by) }}">
                                    @error('collected_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $eggCollection->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Quick Reference -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Quick Reference</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h6><strong>Egg Quality Standards</strong></h6>
                                <ul class="small">
                                    <li>Good: Clean, intact shell</li>
                                    <li>Broken: Cracked or damaged</li>
                                    <li>Dirty: Soiled eggs</li>
                                    <li>Small: Below standard size</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6><strong>Optimal Conditions</strong></h6>
                                <ul class="small">
                                    <li>Temperature: 18-24°C</li>
                                    <li>Humidity: 50-70%</li>
                                    <li>Collection: 2-3 times daily</li>
                                    <li>Storage: Cool, dry place</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6><strong>Production Benchmarks</strong></h6>
                                <ul class="small">
                                    <li>Excellent: >80% rate</li>
                                    <li>Good: 60-80% rate</li>
                                    <li>Average: 40-60% rate</li>
                                    <li>Weight: 55-65g average</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Collection
                        </button>
                        <a href="{{ route('poultry.egg-collections.show', $eggCollection) }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Calculate total automatically
    function calculateTotal() {
        var good = parseInt($('#good_eggs').val()) || 0;
        var broken = parseInt($('#broken_eggs').val()) || 0;
        var dirty = parseInt($('#dirty_eggs').val()) || 0;
        var total = good + broken + dirty;
        
        // Show total in a badge (you can add a display element if needed)
        console.log('Total eggs: ' + total);
    }
    
    $('#good_eggs, #broken_eggs, #dirty_eggs').on('input', calculateTotal);
});
</script>
@stop
