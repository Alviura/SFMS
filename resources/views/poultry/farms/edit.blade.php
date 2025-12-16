@extends('layouts.dashboard')

@section('title', 'Edit Farm')

@section('content_header')
    <h1><i class="fas fa-warehouse mr-2"></i>Edit Poultry Farm</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card card-warning elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit mr-1"></i>Farm Information</h3>
                </div>
                <form action="{{ route('poultry.farms.update', $farm) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Farm Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $farm->name) }}" 
                                           required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_code">Farm Code <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('farm_code') is-invalid @enderror" 
                                           id="farm_code" 
                                           name="farm_code" 
                                           value="{{ old('farm_code', $farm->farm_code) }}" 
                                           required>
                                    @error('farm_code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_type">Farm Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('farm_type') is-invalid @enderror" 
                                            id="farm_type" 
                                            name="farm_type" 
                                            required>
                                        <option value="broiler" {{ old('farm_type', $farm->farm_type) === 'broiler' ? 'selected' : '' }}>Broiler</option>
                                        <option value="layer" {{ old('farm_type', $farm->farm_type) === 'layer' ? 'selected' : '' }}>Layer</option>
                                        <option value="mixed" {{ old('farm_type', $farm->farm_type) === 'mixed' ? 'selected' : '' }}>Mixed</option>
                                    </select>
                                    @error('farm_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_capacity">Total Capacity <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('total_capacity') is-invalid @enderror" 
                                           id="total_capacity" 
                                           name="total_capacity" 
                                           value="{{ old('total_capacity', $farm->total_capacity) }}" 
                                           min="1" 
                                           required>
                                    @error('total_capacity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="location">Location <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $farm->location) }}" 
                                   required>
                            @error('location')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="manager_name">Manager Name</label>
                                    <input type="text" 
                                           class="form-control @error('manager_name') is-invalid @enderror" 
                                           id="manager_name" 
                                           name="manager_name" 
                                           value="{{ old('manager_name', $farm->manager_name) }}">
                                    @error('manager_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="manager_phone">Manager Phone</label>
                                    <input type="text" 
                                           class="form-control @error('manager_phone') is-invalid @enderror" 
                                           id="manager_phone" 
                                           name="manager_phone" 
                                           value="{{ old('manager_phone', $farm->manager_phone) }}">
                                    @error('manager_phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" {{ old('status', $farm->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $farm->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="maintenance" {{ old('status', $farm->status) === 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3">{{ old('notes', $farm->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save mr-1"></i>Update Farm
                        </button>
                        <a href="{{ route('poultry.farms.index') }}" class="btn btn-default">
                            <i class="fas fa-times mr-1"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
