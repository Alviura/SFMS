@extends('layouts.dashboard')

@section('title', 'Production Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-clipboard-list mr-2"></i>Production Record</h1>
            <p class="text-muted mb-0">{{ $productionRecord->record_date->format('F d, Y') }} - {{ $productionRecord->batch->batch_number }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.production-records.edit', $productionRecord) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Production Metrics -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i>Production Metrics</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold">Birds Count:</td>
                                    <td>{{ number_format($productionRecord->birds_count) }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Mortality:</td>
                                    <td>
                                        <span class="badge badge-{{ $productionRecord->mortality_count > 0 ? 'danger' : 'success' }}">
                                            {{ $productionRecord->mortality_count }}
                                        </span>
                                        @if($productionRecord->mortality_rate)
                                            ({{ number_format($productionRecord->mortality_rate, 2) }}%)
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Culled:</td>
                                    <td>{{ $productionRecord->culled_count ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Eggs Collected:</td>
                                    <td>{{ $productionRecord->eggs_collected ? number_format($productionRecord->eggs_collected) : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="font-weight-bold">Feed Consumed:</td>
                                    <td>{{ number_format($productionRecord->feed_consumed_kg, 2) }} kg</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Water Consumed:</td>
                                    <td>{{ $productionRecord->water_consumed_liters ? number_format($productionRecord->water_consumed_liters, 2) . ' L' : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">FCR:</td>
                                    <td>
                                        @if($productionRecord->fcr)
                                            <span class="badge badge-{{ $productionRecord->fcr <= 1.8 ? 'success' : ($productionRecord->fcr <= 2.1 ? 'info' : 'warning') }}">
                                                {{ number_format($productionRecord->fcr, 2) }}
                                            </span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold">Avg Weight:</td>
                                    <td>{{ $productionRecord->average_weight_grams ? number_format($productionRecord->average_weight_grams) . 'g' : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Environmental Conditions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-thermometer-half mr-1"></i>Environmental Conditions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Temperature</h5>
                            <p class="lead">
                                {{ $productionRecord->temperature_celsius ? $productionRecord->temperature_celsius . '°C' : 'Not recorded' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Humidity</h5>
                            <p class="lead">
                                {{ $productionRecord->humidity_percent ? $productionRecord->humidity_percent . '%' : '
Not recorded' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Medication & Health -->
            @if($productionRecord->medication_given || $productionRecord->medication_cost)
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-pills mr-1"></i>Medication & Health</h3>
                </div>
                <div class="card-body">
                    @if($productionRecord->medication_given)
                    <p><strong>Medication:</strong> {{ $productionRecord->medication_given }}</p>
                    @endif
                    @if($productionRecord->medication_cost)
                    <p><strong>Cost:</strong> KES {{ number_format($productionRecord->medication_cost, 2) }}</p>
                    @endif
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($productionRecord->notes)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                </div>
                <div class="card-body">
                    <p>{{ $productionRecord->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Batch Info -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-1"></i>Batch Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Batch:</strong> {{ $productionRecord->batch->batch_number }}</p>
                    <p><strong>Farm:</strong> {{ $productionRecord->batch->farm->name }}</p>
                    <p><strong>House:</strong> {{ $productionRecord->batch->house->name }}</p>
                    <p><strong>Age:</strong> {{ $productionRecord->age_in_days }} days</p>
                    <a href="{{ route('poultry.batches.show', $productionRecord->batch) }}" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-eye mr-1"></i>View Batch
                    </a>
                </div>
            </div>

            <!-- Record Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Record Information</h3>
                </div>
                <div class="card-body">
                    <p><strong>Date:</strong> {{ $productionRecord->record_date->format('M d, Y') }}</p>
                    <p><strong>Recorded by:</strong> {{ $productionRecord->recorder->name ?? 'System' }}</p>
                    <p><strong>Created:</strong> {{ $productionRecord->created_at->format('M d, Y H:i') }}</p>
                    @if($productionRecord->updated_at != $productionRecord->created_at)
                    <p><strong>Updated:</strong> {{ $productionRecord->updated_at->format('M d, Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
