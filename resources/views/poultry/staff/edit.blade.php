@extends('layouts.dashboard')

@section('title', 'Edit Staff Assignment')

@section('content_header')
    <h1><i class="fas fa-user-edit"></i> Edit Staff Assignment</h1>
@stop

@section('content')
<div class="card">
    <form action="{{ route('poultry.staff.update', $staff) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="employee_id">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ (old('employee_id', $staff->employee_id) == $employee->id) ? 'selected' : '' }}>
                                {{ $employee->name }} - {{ $employee->position ?? 'N/A' }}
                            </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="farm_id">Farm</label>
                        <select name="farm_id" id="farm_id" class="form-control @error('farm_id') is-invalid @enderror">
                            <option value="">Select Farm (Optional)</option>
                            @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ (old('farm_id', $staff->farm_id) == $farm->id) ? 'selected' : '' }}>
                                {{ $farm->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('farm_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="house_id">House</label>
                        <select name="house_id" id="house_id" class="form-control @error('house_id') is-invalid @enderror">
                            <option value="">Select House (Optional)</option>
                            @foreach($houses as $house)
                            <option value="{{ $house->id }}" {{ (old('house_id', $staff->house_id) == $house->id) ? 'selected' : '' }}>
                                {{ $house->name }} - {{ $house->farm->name ?? '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('house_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="batch_id">Batch</label>
                        <select name="batch_id" id="batch_id" class="form-control @error('batch_id') is-invalid @enderror">
                            <option value="">Select Batch (Optional)</option>
                            @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ (old('batch_id', $staff->batch_id) == $batch->id) ? 'selected' : '' }}>
                                {{ $batch->batch_number }} - {{ $batch->poultry_type }}
                            </option>
                            @endforeach
                        </select>
                        @error('batch_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="role">Role <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="">Select Role</option>
                            <option value="supervisor" {{ (old('role', $staff->role) == 'supervisor') ? 'selected' : '' }}>Supervisor</option>
                            <option value="feeder" {{ (old('role', $staff->role) == 'feeder') ? 'selected' : '' }}>Feeder</option>
                            <option value="collector" {{ (old('role', $staff->role) == 'collector') ? 'selected' : '' }}>Egg Collector</option>
                            <option value="health_officer" {{ (old('role', $staff->role) == 'health_officer') ? 'selected' : '' }}>Health Officer</option>
                            <option value="cleaner" {{ (old('role', $staff->role) == 'cleaner') ? 'selected' : '' }}>Cleaner</option>
                            <option value="technician" {{ (old('role', $staff->role) == 'technician') ? 'selected' : '' }}>Technician</option>
                            <option value="guard" {{ (old('role', $staff->role) == 'guard') ? 'selected' : '' }}>Security Guard</option>
                            <option value="driver" {{ (old('role', $staff->role) == 'driver') ? 'selected' : '' }}>Driver</option>
                        </select>
                        @error('role')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="active" {{ (old('status', $staff->status) == 'active') ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ (old('status', $staff->status) == 'completed') ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="start_date">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $staff->start_date->format('Y-m-d')) }}" required>
                        @error('start_date')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="end_date">End Date (Optional)</label>
                        <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $staff->end_date ? $staff->end_date->format('Y-m-d') : '') }}">
                        @error('end_date')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Leave blank if assignment is ongoing</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $staff->notes) }}</textarea>
                        @error('notes')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Assignment
            </button>
            <a href="{{ route('poultry.staff.show', $staff) }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@stop
