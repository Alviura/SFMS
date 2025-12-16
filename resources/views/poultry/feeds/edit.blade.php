@extends('layouts.dashboard')

@section('title', 'Edit Feed')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Feed</h1>
            <p class="text-muted mb-0">{{ $feed->code }} - {{ $feed->name }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.feeds.show', $feed) }}" class="btn btn-info mr-2">
                <i class="fas fa-eye mr-2"></i>View
            </a>
            <a href="{{ route('poultry.feeds.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.feeds.update', $feed) }}" method="POST">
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
                                    <label for="code">Feed Code <span class="text-danger">*</span></label>
                                    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" 
                                           value="{{ old('code', $feed->code) }}" required>
                                    @error('code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">Feed Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $feed->name) }}" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feed_type">Feed Type <span class="text-danger">*</span></label>
                                    <select name="feed_type" id="feed_type" class="form-control @error('feed_type') is-invalid @enderror" required>
                                        <option value="starter" {{ old('feed_type', $feed->feed_type) == 'starter' ? 'selected' : '' }}>Starter</option>
                                        <option value="grower" {{ old('feed_type', $feed->feed_type) == 'grower' ? 'selected' : '' }}>Grower</option>
                                        <option value="finisher" {{ old('feed_type', $feed->feed_type) == 'finisher' ? 'selected' : '' }}>Finisher</option>
                                        <option value="layer" {{ old('feed_type', $feed->feed_type) == 'layer' ? 'selected' : '' }}>Layer</option>
                                        <option value="breeder" {{ old('feed_type', $feed->feed_type) == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                    </select>
                                    @error('feed_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="protein_percentage">Protein (%)</label>
                                    <input type="number" step="0.1" name="protein_percentage" id="protein_percentage" class="form-control @error('protein_percentage') is-invalid @enderror" 
                                           value="{{ old('protein_percentage', $feed->protein_percentage) }}" min="0" max="100">
                                    @error('protein_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="energy_kcal_per_kg">Energy (kcal/kg)</label>
                                    <input type="number" step="1" name="energy_kcal_per_kg" id="energy_kcal_per_kg" class="form-control @error('energy_kcal_per_kg') is-invalid @enderror" 
                                           value="{{ old('energy_kcal_per_kg', $feed->energy_kcal_per_kg) }}" min="0">
                                    @error('energy_kcal_per_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="calcium_percentage">Calcium (%)</label>
                                    <input type="number" step="0.1" name="calcium_percentage" id="calcium_percentage" class="form-control @error('calcium_percentage') is-invalid @enderror" 
                                           value="{{ old('calcium_percentage', $feed->calcium_percentage) }}" min="0" max="100">
                                    @error('calcium_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="phosphorus_percentage">Phosphorus (%)</label>
                                    <input type="number" step="0.1" name="phosphorus_percentage" id="phosphorus_percentage" class="form-control @error('phosphorus_percentage') is-invalid @enderror" 
                                           value="{{ old('phosphorus_percentage', $feed->phosphorus_percentage) }}" min="0" max="100">
                                    @error('phosphorus_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="warehouse_id">Warehouse <span class="text-danger">*</span></label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control @error('warehouse_id') is-invalid @enderror" required>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id', $feed->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="unit_of_measure">Unit <span class="text-danger">*</span></label>
                                    <select name="unit_of_measure" id="unit_of_measure" class="form-control @error('unit_of_measure') is-invalid @enderror" required>
                                        <option value="kg" {{ old('unit_of_measure', $feed->unit_of_measure) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                        <option value="bag" {{ old('unit_of_measure', $feed->unit_of_measure) == 'bag' ? 'selected' : '' }}>Bag</option>
                                        <option value="ton" {{ old('unit_of_measure', $feed->unit_of_measure) == 'ton' ? 'selected' : '' }}>Ton</option>
                                    </select>
                                    @error('unit_of_measure')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="cost_per_unit">Cost Per Unit (KES) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="cost_per_unit" id="cost_per_unit" class="form-control @error('cost_per_unit') is-invalid @enderror" 
                                           value="{{ old('cost_per_unit', $feed->cost_per_unit) }}" min="0" required>
                                    @error('cost_per_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="reorder_level">Reorder Level</label>
                                    <input type="number" step="0.01" name="reorder_level" id="reorder_level" class="form-control @error('reorder_level') is-invalid @enderror" 
                                           value="{{ old('reorder_level', $feed->reorder_level) }}" min="0">
                                    @error('reorder_level')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="supplier">Supplier</label>
                                    <input type="text" name="supplier" id="supplier" class="form-control @error('supplier') is-invalid @enderror" 
                                           value="{{ old('supplier', $feed->supplier) }}">
                                    @error('supplier')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="manufacturer">Manufacturer</label>
                                    <input type="text" name="manufacturer" id="manufacturer" class="form-control @error('manufacturer') is-invalid @enderror" 
                                           value="{{ old('manufacturer', $feed->manufacturer) }}">
                                    @error('manufacturer')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="batch_number">Batch Number</label>
                                    <input type="text" name="batch_number" id="batch_number" class="form-control @error('batch_number') is-invalid @enderror" 
                                           value="{{ old('batch_number', $feed->batch_number) }}">
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="manufacturing_date">Manufacturing Date</label>
                                    <input type="date" name="manufacturing_date" id="manufacturing_date" class="form-control @error('manufacturing_date') is-invalid @enderror" 
                                           value="{{ old('manufacturing_date', $feed->manufacturing_date ? $feed->manufacturing_date->format('Y-m-d') : '') }}">
                                    @error('manufacturing_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expiry_date">Expiry Date</label>
                                    <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                           value="{{ old('expiry_date', $feed->expiry_date ? $feed->expiry_date->format('Y-m-d') : '') }}">
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $feed->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Update Feed
                        </button>
                        <a href="{{ route('poultry.feeds.show', $feed) }}" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop
