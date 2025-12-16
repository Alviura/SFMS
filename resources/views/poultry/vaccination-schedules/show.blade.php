@extends('layouts.dashboard')

@section('title', 'Vaccination Schedule Details')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Vaccination Schedule Details</h1>
        <div>
            <a href="{{ route('poultry.vaccination-schedules.edit', $schedule) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Schedule Information</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Batch:</th>
                        <td><a href="{{ route('poultry.batches.show', $schedule->batch) }}">{{ $schedule->batch->batch_number }}</a></td>
                    </tr>
                    <tr>
                        <th>Vaccine Name:</th>
                        <td>{{ $schedule->vaccine_name }}</td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{{ $schedule->description ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Vaccination Date:</th>
                        <td>{{ $schedule->vaccination_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Bird Age (Days):</th>
                        <td>{{ $schedule->age_in_days ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Administration Method:</th>
                        <td>
                            <span class="badge badge-info">
                                {{ ucfirst($schedule->administration_method) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Dosage:</th>
                        <td>{{ $schedule->dosage ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Completion Status</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Status:</th>
                        <td>
                            <span class="badge badge-{{ $schedule->status == 'completed' ? 'success' : ($schedule->status == 'scheduled' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>
                    </tr>
                    @if($schedule->administered_by)
                    <tr>
                        <th>Administered By:</th>
                        <td>{{ $schedule->administered_by }}</td>
                    </tr>
                    @endif
                    @if($schedule->number_of_birds)
                    <tr>
                        <th>Birds Vaccinated:</th>
                        <td>{{ number_format($schedule->number_of_birds) }}</td>
                    </tr>
                    @endif
                    @if($schedule->total_cost)
                    <tr>
                        <th>Total Cost:</th>
                        <td>KES {{ number_format($schedule->total_cost, 2) }}</td>
                    </tr>
                    @endif
                    @if($schedule->notes)
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $schedule->notes }}</td>
                    </tr>
                    @endif
                </table>

                @if($schedule->status == 'scheduled')
                <div class="mt-3">
                    <form action="{{ route('poultry.vaccination-schedules.complete', $schedule) }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="actual_date" value="{{ now()->format('Y-m-d') }}">
                        <input type="hidden" name="number_of_birds" value="{{ $schedule->batch->current_quantity ?? 0 }}">
                        <input type="hidden" name="total_cost" value="{{ $schedule->total_cost ?? 0 }}">
                        <input type="hidden" name="administered_by" value="{{ auth()->user()->name ?? 'System' }}">
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Mark this vaccination as completed?')">
                            <i class="fas fa-check"></i> Mark as Completed
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Timeline</h3>
            </div>
            <div class="card-body">
                <p><strong>Created:</strong> {{ $schedule->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Last Updated:</strong> {{ $schedule->updated_at->diffForHumans() }}</p>
                @if($schedule->status == 'scheduled' && $schedule->vaccination_date < now())
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> This vaccination is overdue!
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop
