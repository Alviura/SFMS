@extends('adminlte::page')

@section('title', 'Edit Warehouse')

@section('content_header')
    <h1>Edit Warehouse</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Warehouse Information</h3>
    </div>
    <form action="{{ route('poultry.warehouses.update', $warehouse) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Warehouse Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $warehouse->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="code">Warehouse Code</label>
                        <input type="text" name="code" id="code" 
                               class="form-control @error('code') is-invalid @enderror" 
                               value="{{ old('code', $warehouse->code) }}">
                        @error('code')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="location">Location</label>
                        <textarea name="location" id="location" rows="2" 
                                  class="form-control @error('location') is-invalid @enderror">{{ old('location', $warehouse->location) }}</textarea>
                        @error('location')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="capacity">Capacity</label>
                        <input type="number" name="capacity" id="capacity" 
                               class="form-control @error('capacity') is-invalid @enderror" 
                               value="{{ old('capacity', $warehouse->capacity) }}" step="0.01" min="0">
                        @error('capacity')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Storage capacity in cubic meters or tons</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="manager_name">Manager Name</label>
                        <input type="text" name="manager_name" id="manager_name" 
                               class="form-control @error('manager_name') is-invalid @enderror" 
                               value="{{ old('manager_name', $warehouse->manager_name) }}">
                        @error('manager_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               value="{{ old('phone', $warehouse->phone) }}">
                        @error('phone')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" 
                                class="form-control @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $warehouse->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $warehouse->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" rows="3" 
                                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $warehouse->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Warehouse
            </button>
            <a href="{{ route('poultry.warehouses.show', $warehouse) }}" class="btn btn-default">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@stop
