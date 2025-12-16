@extends('layouts.dashboard')

@section('title', 'Feeding Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-utensils mr-2"></i>Feeding Record #{{ $feedingRecord->id }} <small class="text-muted">({{ ucfirst($feedingRecord->feeding_time) }})</small></h1>
            <p class="text-muted mb-0">Livestock feeding management and consumption tracking information</p>
        </div>
        <div>
            <a href="{{ route('feeding-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Records
            </a>
            <a href="{{ route('feeding-records.edit', $feedingRecord) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Record
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Feeding Record Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Cow</span>
                    <span class="info-box-number">{{ $feedingRecord->cow->tag_id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $feedingRecord->cow->name ?? 'No name' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Given</span>
                    <span class="info-box-number">{{ number_format($feedingRecord->quantity, 1) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $feedingRecord->unit }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php
                    $consumptionStatus = $feedingRecord->was_consumed ? 'success' : 'danger';
                    $consumptionText = $feedingRecord->was_consumed ? 'Consumed' : 'Not Consumed';
                @endphp
                <span class="info-box-icon bg-{{ $consumptionStatus }} elevation-1">
                    <i class="fas fa-{{ $feedingRecord->was_consumed ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ $consumptionText }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $consumptionStatus }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $feedingRecord->feeding_date->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php
                    $timeStatus = 'info';
                    if ($feedingRecord->feeding_time == 'morning') $timeStatus = 'primary';
                    elseif ($feedingRecord->feeding_time == 'afternoon') $timeStatus = 'warning';
                    elseif ($feedingRecord->feeding_time == 'evening') $timeStatus = 'info';
                @endphp
                <span class="info-box-icon bg-{{ $timeStatus }} elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feeding Time</span>
                    <span class="info-box-number">{{ ucfirst($feedingRecord->feeding_time) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $timeStatus }}" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        @if($feedingRecord->cost)
                            Cost: Kes {{ number_format($feedingRecord->cost, 2) }}
                        @else
                            No cost recorded
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feeding Record Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="feedingTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="feed-details-tab" data-toggle="tab" href="#feed-details" role="tab" aria-controls="feed-details" aria-selected="false">
                                <i class="fas fa-leaf mr-1"></i> Feed Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="cow-info-tab" data-toggle="tab" href="#cow-info" role="tab" aria-controls="cow-info" aria-selected="false">
                                <i class="fas fa-cow mr-1"></i> Cow Information
                            </a>
                        </li>
                        @if($feedingRecord->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="feedingTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Feeding Record Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><strong class="text-primary">#{{ $feedingRecord->id }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-info"></i>Feeding Date</th>
                                                <td><span class="badge badge-info">{{ $feedingRecord->feeding_date->format('F d, Y') }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-{{ $timeStatus }}"></i>Feeding Time</th>
                                                <td><strong class="text-{{ $timeStatus }}">{{ ucfirst($feedingRecord->feeding_time) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-weight mr-2 text-success"></i>Quantity Given</th>
                                                <td><strong class="text-success">{{ number_format($feedingRecord->quantity, 2) }} {{ $feedingRecord->unit }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-{{ $feedingRecord->was_consumed ? 'check-circle' : 'times-circle' }} mr-2 text-{{ $consumptionStatus }}"></i>Consumption Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $consumptionStatus }}">
                                                        {{ $feedingRecord->was_consumed ? 'Fully Consumed' : 'Not Consumed' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @if($feedingRecord->cost)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-primary"></i>Feeding Cost</th>
                                                <td>Kes {{ number_format($feedingRecord->cost, 2) }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-secondary"></i>Recorded By</th>
                                                <td>{{ $feedingRecord->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-plus mr-2 text-info"></i>Created At</th>
                                                <td>{{ $feedingRecord->created_at->format('F d, Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-warning"></i>Last Updated</th>
                                                <td>{{ $feedingRecord->updated_at->format('F d, Y H:i') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Feed Details Tab -->
                        <div class="tab-pane fade" id="feed-details" role="tabpanel" aria-labelledby="feed-details-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-leaf mr-2"></i>Feed Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-seedling mr-2 bg-success"></i>Feed Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Feed Name:</th>
                                                            <td>
                                                                <a href="{{ route('feeds.show', $feedingRecord->feed) }}" class="text-primary">
                                                                    <strong>{{ $feedingRecord->feed->name }}</strong>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Feed Type:</th>
                                                            <td><span class="badge badge-info">{{ ucfirst($feedingRecord->feed->type ?? 'N/A') }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Quantity Given:</th>
                                                            <td><strong class="text-success">{{ number_format($feedingRecord->quantity, 2) }} {{ $feedingRecord->unit }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Cost Per Unit:</th>
                                                            <td>Kes {{ number_format($feedingRecord->feed->cost_per_unit ?? 0, 2) }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-flask mr-2 bg-info"></i>Nutritional Content</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Protein Content</span>
                                                            <span class="float-right"><b>{{ number_format($feedingRecord->feed->protein_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-primary" style="width: {{ min($feedingRecord->feed->protein_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Fat Content</span>
                                                            <span class="float-right"><b>{{ number_format($feedingRecord->feed->fat_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-warning" style="width: {{ min($feedingRecord->feed->fat_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group mb-3">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Fiber Content</span>
                                                            <span class="float-right"><b>{{ number_format($feedingRecord->feed->fiber_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-success" style="width: {{ min($feedingRecord->feed->fiber_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="progress-group">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="progress-text">Moisture Content</span>
                                                            <span class="float-right"><b>{{ number_format($feedingRecord->feed->moisture_percentage ?? 0, 2) }}%</b></span>
                                                        </div>
                                                        <div class="progress progress-sm mt-1">
                                                            <div class="progress-bar bg-info" style="width: {{ min($feedingRecord->feed->moisture_percentage ?? 0, 100) }}%"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Cow Information Tab -->
                        <div class="tab-pane fade" id="cow-info" role="tabpanel" aria-labelledby="cow-info-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-cow mr-2"></i>Cow Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-cow mr-2 bg-primary"></i>Basic Information</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Tag ID:</th>
                                                            <td>
                                                                <a href="{{ route('cows.show', $feedingRecord->cow) }}" class="text-primary">
                                                                    <strong>{{ $feedingRecord->cow->tag_id }}</strong>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Cow Name:</th>
                                                            <td>{{ $feedingRecord->cow->name ?? 'Not named' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Breed:</th>
                                                            <td>{{ $feedingRecord->cow->breed ?? 'Not specified' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Age:</th>
                                                            <td>
                                                                @if($feedingRecord->cow->date_of_birth)
                                                                    {{ $feedingRecord->cow->date_of_birth->age }} years
                                                                @else
                                                                    Not specified
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-line mr-2 bg-success"></i>Production Status</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                @if($feedingRecord->cow->status)
                                                                    <span class="badge badge-{{ $feedingRecord->cow->status == 'active' ? 'success' : 'secondary' }}">
                                                                        {{ ucfirst($feedingRecord->cow->status) }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge badge-secondary">Unknown</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Production Stage:</th>
                                                            <td>{{ $feedingRecord->cow->production_stage ?? 'Not specified' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Weight:</th>
                                                            <td>{{ $feedingRecord->cow->weight ? $feedingRecord->cow->weight . ' kg' : 'Not recorded' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Health Status:</th>
                                                            <td>
                                                                @if($feedingRecord->cow->health_status)
                                                                    <span class="badge badge-{{ $feedingRecord->cow->health_status == 'healthy' ? 'success' : 'warning' }}">
                                                                        {{ ucfirst($feedingRecord->cow->health_status) }}
                                                                    </span>
                                                                @else
                                                                    <span class="badge badge-secondary">Unknown</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($feedingRecord->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Feeding Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-sticky-note mr-2"></i>Record Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $feedingRecord->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('feeding-records.destroy', $feedingRecord) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this feeding record? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Record
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Feeding Record Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-utensils mr-1"></i>
                        Record Summary
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Record ID:</th>
                                <td><span class="badge badge-primary">#{{ $feedingRecord->id }}</span></td>
                            </tr>
                            <tr>
                                <th>Cow:</th>
                                <td><span class="badge badge-info">{{ $feedingRecord->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Feed:</th>
                                <td><strong class="text-success">{{ $feedingRecord->feed->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Quantity:</th>
                                <td>{{ number_format($feedingRecord->quantity, 2) }} {{ $feedingRecord->unit }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge badge-{{ $feedingRecord->was_consumed ? 'success' : 'danger' }}">
                                        {{ $feedingRecord->was_consumed ? 'Consumed' : 'Not Consumed' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Consumption Analysis -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Feeding Analysis
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ number_format($feedingRecord->quantity, 1) }}</h5>
                                <span class="description-text">{{ strtoupper($feedingRecord->unit) }} GIVEN</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-{{ $feedingRecord->was_consumed ? 'success' : 'danger' }}">
                                    <i class="fas fa-{{ $feedingRecord->was_consumed ? 'check' : 'times' }}"></i>
                                </h5>
                                <span class="description-text">{{ $feedingRecord->was_consumed ? 'CONSUMED' : 'WASTED' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-info">
                                    {{ ucfirst($feedingRecord->feeding_time) }}
                                </h5>
                                <span class="description-text">FEEDING TIME</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($feedingRecord->cost)
                                    <h5 class="description-header text-success">Kes {{ number_format($feedingRecord->cost, 0) }}</h5>
                                    <span class="description-text">COST</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO COST</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('feeding-records.edit', $feedingRecord) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Record
                        </a>
                        <a href="{{ route('feeding-records.create') }}?cow_id={{ $feedingRecord->cow_id }}&feed_id={{ $feedingRecord->feed_id }}" class="btn btn-success btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Feeding
                        </a>
                        <a href="{{ route('cows.show', $feedingRecord->cow) }}" class="btn btn-info btn-block">
                            <i class="fas fa-cow mr-2"></i> View Cow Details
                        </a>
                        <a href="{{ route('feeds.show', $feedingRecord->feed) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-seedling mr-2"></i> View Feed Details
                        </a>
                        <a href="{{ route('feeding-records.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-list mr-2"></i> All Records
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Feeding Records -->
            @if(isset($recentFeedingRecords) && $recentFeedingRecords->count() > 0)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Recent Records
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 300px;">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentFeedingRecords->take(5) as $record)
                                    <tr class="{{ $record->id == $feedingRecord->id ? 'bg-light' : '' }}">
                                        <td>{{ $record->feeding_date->format('M d') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $record->feeding_time == 'morning' ? 'primary' : ($record->feeding_time == 'afternoon' ? 'warning' : 'info') }}">
                                                {{ ucfirst($record->feeding_time) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $record->was_consumed ? 'success' : 'danger' }}">
                                                {{ $record->was_consumed ? 'OK' : 'NO' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('feeding-records.index', ['cow_id' => $feedingRecord->cow_id]) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list"></i> View All Records for This Cow
                    </a>
                </div>
            </div>
            @endif
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
