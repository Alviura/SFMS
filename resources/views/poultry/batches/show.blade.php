@extends('layouts.dashboard')

@section('title', 'Batch Details - ' . $batch->batch_code)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-layer-group mr-2"></i>Batch Details</h1>
            <p class="text-muted mb-0">{{ $batch->batch_code }} - {{ $batch->batch_type }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.batches.edit', $batch) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>Edit
            </a>
            <a href="{{ route('poultry.batches.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left mr-1"></i>Back to List
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Status Alert -->
    @if($batch->status === 'completed')
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-check-circle mr-2"></i>
            <strong>Completed:</strong> This batch has been harvested and completed.
        </div>
    @elseif($batch->status === 'active')
        <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Active:</strong> This batch is currently in production.
        </div>
    @endif

    <!-- Key Metrics Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info elevation-2">
                <div class="inner">
                    <h3>{{ $batch->current_age }} <small>days</small></h3>
                    <p>Batch Age</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success elevation-2">
                <div class="inner">
                    <h3>{{ number_format($batch->current_quantity) }}</h3>
                    <p>Current Birds ({{ number_format($batch->survival_rate, 1) }}% survival)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dove"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-{{ $batch->calculateMortalityRate() > 10 ? 'danger' : ($batch->calculateMortalityRate() > 5 ? 'warning' : 'success') }} elevation-2">
                <div class="inner">
                    <h3>{{ number_format($batch->calculateMortalityRate(), 2) }}%</h3>
                    <p>Mortality Rate</p>
                </div>
                <div class="icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary elevation-2">
                <div class="inner">
                    <h3>{{ $batch->getAverageFCR() ? number_format($batch->getAverageFCR(), 2) : 'N/A' }}</h3>
                    <p>Average FCR</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Batch Information -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Batch Information</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Batch Code:</dt>
                        <dd class="col-sm-7"><strong>{{ $batch->batch_code }}</strong></dd>

                        <dt class="col-sm-5">Batch Type:</dt>
                        <dd class="col-sm-7">
                            <span class="badge badge-{{ $batch->batch_type === 'broiler' ? 'success' : 'info' }}">
                                {{ ucfirst($batch->batch_type) }}
                            </span>
                        </dd>

                        <dt class="col-sm-5">Breed:</dt>
                        <dd class="col-sm-7">{{ $batch->breed ?? 'N/A' }}</dd>

                        <dt class="col-sm-5">Farm:</dt>
                        <dd class="col-sm-7">{{ $batch->farm->name }}</dd>

                        <dt class="col-sm-5">House:</dt>
                        <dd class="col-sm-7">{{ $batch->house->name }} ({{ $batch->house->house_type }})</dd>

                        <dt class="col-sm-5">Production Cycle:</dt>
                        <dd class="col-sm-7">{{ $batch->cycle->name ?? 'N/A' }}</dd>

                        <dt class="col-sm-5">Status:</dt>
                        <dd class="col-sm-7">
                            <span class="badge badge-{{ $batch->status === 'active' ? 'success' : ($batch->status === 'completed' ? 'secondary' : 'warning') }}">
                                {{ ucfirst($batch->status) }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-info elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Quantity & Dates</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-6">Initial Quantity:</dt>
                        <dd class="col-sm-6">{{ number_format($batch->initial_quantity) }} birds</dd>

                        <dt class="col-sm-6">Current Quantity:</dt>
                        <dd class="col-sm-6"><strong>{{ number_format($batch->current_quantity) }} birds</strong></dd>

                        <dt class="col-sm-6">Placement Date:</dt>
                        <dd class="col-sm-6">{{ \Carbon\Carbon::parse($batch->placement_date)->format('M d, Y') }}</dd>

                        <dt class="col-sm-6">Current Age:</dt>
                        <dd class="col-sm-6"><strong>{{ $batch->current_age }} days</strong></dd>

                        @if($batch->expected_harvest_date)
                            <dt class="col-sm-6">Expected Harvest:</dt>
                            <dd class="col-sm-6">{{ \Carbon\Carbon::parse($batch->expected_harvest_date)->format('M d, Y') }}</dd>
                        @endif

                        @if($batch->actual_harvest_date)
                            <dt class="col-sm-6">Actual Harvest:</dt>
                            <dd class="col-sm-6">{{ \Carbon\Carbon::parse($batch->actual_harvest_date)->format('M d, Y') }}</dd>
                        @endif

                        <dt class="col-sm-6">Chick Source:</dt>
                        <dd class="col-sm-6">{{ $batch->chick_source ?? 'N/A' }}</dd>

                        <dt class="col-sm-6">Cost Per Chick:</dt>
                        <dd class="col-sm-6">KES {{ number_format($batch->cost_per_chick ?? 0, 2) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Cost Summary -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-warning elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-money-bill-wave mr-1"></i>Cost Summary</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box bg-light elevation-1">
                                <span class="info-box-icon bg-info"><i class="fas fa-shopping-cart"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Chick Cost</span>
                                    <span class="info-box-number">KES {{ number_format(($batch->cost_per_chick ?? 0) * $batch->initial_quantity, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-light elevation-1">
                                <span class="info-box-icon bg-success"><i class="fas fa-seedling"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Feed Cost</span>
                                    <span class="info-box-number">KES {{ number_format($batch->getTotalFeedCost(), 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-light elevation-1">
                                <span class="info-box-icon bg-danger"><i class="fas fa-syringe"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Medication Cost</span>
                                    <span class="info-box-number">KES {{ number_format($batch->getTotalMedicationCost(), 2) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box bg-light elevation-1">
                                <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Cost</span>
                                    <span class="info-box-number">
                                        <strong>KES {{ number_format(($batch->cost_per_chick ?? 0) * $batch->initial_quantity + $batch->getTotalFeedCost() + $batch->getTotalMedicationCost(), 2) }}</strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-6">
            <div class="card card-success elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clipboard-list mr-1"></i>Recent Production Records (Last 7 Days)</h3>
                </div>
                <div class="card-body p-0">
                    @if($batch->dailyRecords()->orderBy('record_date', 'desc')->take(7)->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th class="text-center">Birds</th>
                                    <th class="text-center">Mortality</th>
                                    <th class="text-center">Feed (kg)</th>
                                    <th class="text-center">FCR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($batch->dailyRecords()->orderBy('record_date', 'desc')->take(7)->get() as $record)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($record->record_date)->format('M d') }}</td>
                                        <td class="text-center">{{ number_format($record->bird_count) }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-{{ $record->mortality_count > 0 ? 'danger' : 'success' }}">
                                                {{ $record->mortality_count }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ number_format($record->feed_consumed, 1) }}</td>
                                        <td class="text-center">{{ $record->fcr ? number_format($record->fcr, 2) : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <p>No production records yet</p>
                        </div>
                    @endif
                </div>
                @if($batch->dailyRecords()->count() > 0)
                    <div class="card-footer">
                        <a href="{{ route('poultry.production-records.by-batch', $batch) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-list mr-1"></i>View All Records
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-primary elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-notes-medical mr-1"></i>Recent Health Records</h3>
                </div>
                <div class="card-body p-0">
                    @if($batch->healthRecords()->orderBy('record_date', 'desc')->take(5)->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($batch->healthRecords()->orderBy('record_date', 'desc')->take(5)->get() as $health)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($health->record_date)->format('M d') }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst($health->record_type) }}</span>
                                        </td>
                                        <td>{{ Str::limit($health->description, 30) }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-{{ $health->status === 'resolved' ? 'success' : 'warning' }}">
                                                {{ ucfirst($health->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <p>No health records yet</p>
                        </div>
                    @endif
                </div>
                @if($batch->healthRecords()->count() > 0)
                    <div class="card-footer">
                        <a href="{{ route('poultry.health-records.by-batch', $batch) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list mr-1"></i>View All Health Records
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($batch->notes)
        <div class="row">
            <div class="col-md-12">
                <div class="card card-secondary elevation-2">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                    </div>
                    <div class="card-body">
                        {{ $batch->notes }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tasks mr-1"></i>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('poultry.production-records.create', ['batch_id' => $batch->id]) }}" class="btn btn-success mr-2">
                        <i class="fas fa-plus-circle mr-1"></i>Record Production
                    </a>
                    @if($batch->batch_type === 'layer')
                        <a href="{{ route('poultry.egg-collections.create', ['batch_id' => $batch->id]) }}" class="btn btn-info mr-2">
                            <i class="fas fa-egg mr-1"></i>Record Egg Collection
                        </a>
                    @endif
                    <a href="{{ route('poultry.health-records.create', ['batch_id' => $batch->id]) }}" class="btn btn-primary mr-2">
                        <i class="fas fa-notes-medical mr-1"></i>Record Health Event
                    </a>
                    <a href="{{ route('poultry.feed-issuances.create', ['batch_id' => $batch->id]) }}" class="btn btn-warning mr-2">
                        <i class="fas fa-seedling mr-1"></i>Issue Feed
                    </a>
                    @if($batch->status === 'active')
                        <a href="{{ route('poultry.harvests.create', ['batch_id' => $batch->id]) }}" class="btn btn-danger">
                            <i class="fas fa-check-circle mr-1"></i>Record Harvest
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    .info-box-number {
        font-size: 1.2rem;
        font-weight: bold;
    }
    .small-box h3 {
        font-size: 2rem;
    }
    dl dt {
        font-weight: 500;
    }
</style>
@stop
