@extends('layouts.dashboard')

@section('title', 'Staff Assignment Details')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1><i class="fas fa-user"></i> Staff Assignment Details</h1>
        <div>
            <a href="{{ route('poultry.staff.edit', $staff) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('poultry.staff.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Assignment Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 200px;">Assignment ID</th>
                            <td>{{ $staff->id }}</td>
                        </tr>
                        <tr>
                            <th>Employee</th>
                            <td>
                                @if($staff->employee)
                                <strong>{{ $staff->employee->name }}</strong><br>
                                <small class="text-muted">{{ $staff->employee->position ?? 'N/A' }}</small>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Farm</th>
                            <td>{{ $staff->farm->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>House</th>
                            <td>{{ $staff->house->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Batch</th>
                            <td>
                                @if($staff->batch)
                                {{ $staff->batch->batch_number }} - {{ $staff->batch->poultry_type }}
                                @else
                                N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td><span class="badge badge-info badge-lg">{{ ucwords(str_replace('_', ' ', $staff->role)) }}</span></td>
                        </tr>
                        <tr>
                            <th>Start Date</th>
                            <td>{{ $staff->start_date->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>End Date</th>
                            <td>
                                @if($staff->end_date)
                                {{ $staff->end_date->format('F d, Y') }}
                                @else
                                <span class="badge badge-success">Ongoing</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Duration</th>
                            <td>{{ $staff->duration }} days</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($staff->status == 'active')
                                <span class="badge badge-success badge-lg">Active</span>
                                @else
                                <span class="badge badge-secondary badge-lg">Completed</span>
                                @endif
                            </td>
                        </tr>
                        @if($staff->notes)
                        <tr>
                            <th>Notes</th>
                            <td>{{ $staff->notes }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Created At</th>
                            <td>{{ $staff->created_at->format('F d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $staff->updated_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Actions</h3>
            </div>
            <div class="card-body">
                @if($staff->status == 'active')
                <form action="{{ route('poultry.staff.complete', $staff) }}" method="POST" class="mb-2">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Mark this assignment as completed?')">
                        <i class="fas fa-check"></i> Mark as Completed
                    </button>
                </form>
                @endif

                <a href="{{ route('poultry.staff.edit', $staff) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit"></i> Edit Assignment
                </a>

                <form action="{{ route('poultry.staff.destroy', $staff) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to delete this assignment?')">
                        <i class="fas fa-trash"></i> Delete Assignment
                    </button>
                </form>
            </div>
        </div>

        @if($staff->employee)
        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title">Employee Info</h3>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $staff->employee->name }}</p>
                <p><strong>Position:</strong> {{ $staff->employee->position ?? 'N/A' }}</p>
                <p><strong>Contact:</strong> {{ $staff->employee->phone ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $staff->employee->email ?? 'N/A' }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@stop
