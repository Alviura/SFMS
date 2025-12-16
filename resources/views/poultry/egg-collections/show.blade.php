@extends('layouts.dashboard')

@section('title', 'Egg Collection Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-egg mr-2"></i>Egg Collection</h1>
            <p class="text-muted mb-0">{{ $eggCollection->collection_date->format('F d, Y') }} - {{ $eggCollection->batch->batch_number }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.egg-collections.edit', $eggCollection) }}" class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('poultry.egg-collections.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Collection Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Collection Summary</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Good Eggs</span>
                                    <span class="info-box-number">{{ number_format($eggCollection->good_eggs) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-egg"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Eggs</span>
                                    <span class="info-box-number">{{ number_format($eggCollection->total_eggs) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Broken Eggs:</strong> <span class="badge badge-danger">{{ $eggCollection->broken_eggs ?? 0 }}</span></p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Dirty Eggs:</strong> <span class="badge badge-warning">{{ $eggCollection->dirty_eggs ?? 0 }}</span></p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Small Eggs:</strong> {{ $eggCollection->small_eggs ?? 0 }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Double Yolk:</strong> {{ $eggCollection->double_yolk_eggs ?? 0 }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Soft Shell:</strong> {{ $eggCollection->soft_shell_eggs ?? 0 }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Avg Weight:</strong> {{ $eggCollection->average_weight_grams ? number_format($eggCollection->average_weight_grams) . 'g' : 'N/A' }}</p>
                        </div>
                    </div>

                    @if($eggCollection->production_rate)
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-{{ $eggCollection->production_rate >= 80 ? 'success' : ($eggCollection->production_rate >= 60 ? 'info' : 'warning') }}" 
                             style="width: {{ $eggCollection->production_rate }}%">
                            Production Rate: {{ number_format($eggCollection->production_rate, 1) }}%
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Environmental Conditions -->
            @if($eggCollection->temperature_celsius || $eggCollection->humidity_percent)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-thermometer-half mr-1"></i>Environmental Conditions</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Temperature</h5>
                            <p class="lead">{{ $eggCollection->temperature_celsius ? $eggCollection->temperature_celsius . '°C' : 'Not recorded' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Humidity</h5>
                            <p class="lead">{{ $eggCollection->humidity_percent ? $eggCollection->humidity_percent . '%' : 'Not recorded' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($eggCollection->notes)
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                </div>
                <div class="card-body">
                    <p>{{ $eggCollection->notes }}</p>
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
                    <p><strong>Batch:</strong> {{ $eggCollection->batch->batch_number }}</p>
                    <p><strong>Farm:</strong> {{ $eggCollection->batch->farm->name }}</p>
                    <p><strong>House:</strong> {{ $eggCollection->batch->house->name }}</p>
                    <p><strong>Birds:</strong> {{ number_format($eggCollection->batch->current_quantity) }}</p>
                    <a href="{{ route('poultry.batches.show', $eggCollection->batch) }}" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-eye mr-1"></i>View Batch
                    </a>
                </div>
            </div>

            <!-- Collection Info -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Collection Info</h3>
                </div>
                <div class="card-body">
                    <p><strong>Date:</strong> {{ $eggCollection->collection_date->format('M d, Y') }}</p>
                    @if($eggCollection->collection_time)
                    <p><strong>Time:</strong> {{ $eggCollection->collection_time }}</p>
                    @endif
                    @if($eggCollection->collected_by)
                    <p><strong>Collected by:</strong> {{ $eggCollection->collected_by }}</p>
                    @endif
                    <p><strong>Recorded by:</strong> {{ $eggCollection->recorder->name ?? 'System' }}</p>
                    <p><strong>Created:</strong> {{ $eggCollection->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>

            <!-- Quality Analysis -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-star mr-1"></i>Quality Analysis</h3>
                </div>
                <div class="card-body">
                    @php
                        $qualityPercent = $eggCollection->total_eggs > 0 ? ($eggCollection->good_eggs / $eggCollection->total_eggs) * 100 : 0;
                        $defectPercent = $eggCollection->total_eggs > 0 ? (($eggCollection->broken_eggs + $eggCollection->dirty_eggs) / $eggCollection->total_eggs) * 100 : 0;
                    @endphp
                    <p><strong>Quality Rate:</strong></p>
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" style="width: {{ $qualityPercent }}%">
                            {{ number_format($qualityPercent, 1) }}%
                        </div>
                    </div>
                    <p><strong>Defect Rate:</strong></p>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: {{ $defectPercent }}%">
                            {{ number_format($defectPercent, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
