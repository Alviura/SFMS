@extends('layouts.dashboard')

@section('title', 'Weight Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-weight mr-2"></i>Weight Record #{{ $weightRecord->id }} <small class="text-muted">({{ $weightRecord->record_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Animal weight tracking and growth monitoring information</p>
        </div>
        <div>
            <a href="{{ route('weight-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Weight Records
            </a>
            <a href="{{ route('weight-records.edit', $weightRecord) }}" class="btn btn-primary">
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

    <!-- Weight Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Weight</span>
                    <span class="info-box-number">{{ number_format($weightRecord->weight) }} kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Recorded weight
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Record Date</span>
                    <span class="info-box-number">{{ $weightRecord->record_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $weightRecord->record_date->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-chart-line"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Weight Change</span>
                    <span class="info-box-number">
                        @php
                            $previousWeight = $weightRecord->cow->weightRecords()
                                ->where('record_date', '<', $weightRecord->record_date)
                                ->orderBy('record_date', 'desc')
                                ->first();
                            $weightChange = $previousWeight ? $weightRecord->weight - $previousWeight->weight : 0;
                        @endphp
                        @if($weightChange > 0)
                            +{{ number_format($weightChange) }}
                        @elseif($weightChange < 0)
                            {{ number_format($weightChange) }}
                        @else
                            0
                        @endif
                        kg
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $weightChange > 0 ? 'success' : ($weightChange < 0 ? 'danger' : 'secondary') }}" style="width: {{ abs($weightChange) > 0 ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($weightChange > 0)
                            <span class="text-success"><i class="fas fa-arrow-up"></i> Weight gain</span>
                        @elseif($weightChange < 0)
                            <span class="text-danger"><i class="fas fa-arrow-down"></i> Weight loss</span>
                        @else
                            <span class="text-muted">No comparison</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-user"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Recorded By</span>
                    <span class="info-box-number">{{ Str::limit($weightRecord->user->name ?? 'Unknown', 8) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Farm staff
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Weight Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="weightTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Weight History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="analysis-tab" data-toggle="tab" href="#analysis" role="tab" aria-controls="analysis" aria-selected="false">
                                <i class="fas fa-calculator mr-1"></i> Analysis
                            </a>
                        </li>
                        @if($weightRecord->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="weightTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Weight Record Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $weightRecord->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Animal</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $weightRecord->cow) }}" class="text-decoration-none">
                                                        <strong>{{ $weightRecord->cow->tag_id }}</strong>
                                                        @if($weightRecord->cow->name)
                                                            - {{ $weightRecord->cow->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-weight mr-2 text-success"></i>Weight</th>
                                                <td><strong class="text-success">{{ $weightRecord->weight }} kg</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Record Date</th>
                                                <td>{{ $weightRecord->record_date->format('F d, Y') }} ({{ $weightRecord->record_date->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-chart-line mr-2 text-info"></i>Weight Change</th>
                                                <td>
                                                    @if($weightChange > 0)
                                                        <span class="text-success">
                                                            <i class="fas fa-arrow-up"></i> +{{ $weightChange }} kg gain
                                                        </span>
                                                    @elseif($weightChange < 0)
                                                        <span class="text-danger">
                                                            <i class="fas fa-arrow-down"></i> {{ $weightChange }} kg loss
                                                        </span>
                                                    @else
                                                        <span class="text-muted">No previous record for comparison</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-warning"></i>Recorded By</th>
                                                <td>{{ $weightRecord->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $weightRecord->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $weightRecord->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Weight History Tab -->
                        <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-chart-line mr-2"></i>Recent Weight History</h5>
                                    
                                    @php
                                        $recentWeights = $weightRecord->cow->weightRecords()
                                            ->orderBy('record_date', 'desc')
                                            ->limit(10)
                                            ->get();
                                    @endphp
                                    
                                    @if($recentWeights->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Weight (kg)</th>
                                                        <th>Change</th>
                                                        <th>Days Between</th>
                                                        <th>Recorded By</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($recentWeights as $index => $record)
                                                        @php
                                                            $prevRecord = $recentWeights->get($index + 1);
                                                            $change = $prevRecord ? $record->weight - $prevRecord->weight : null;
                                                            $daysBetween = $prevRecord ? $prevRecord->record_date->diffInDays($record->record_date) : null;
                                                        @endphp
                                                        <tr class="{{ $record->id == $weightRecord->id ? 'table-info' : '' }}">
                                                            <td>
                                                                {{ $record->record_date->format('M d, Y') }}
                                                                @if($record->id == $weightRecord->id)
                                                                    <span class="badge badge-info ml-2">Current</span>
                                                                @endif
                                                            </td>
                                                            <td><strong>{{ $record->weight }} kg</strong></td>
                                                            <td>
                                                                @if($change !== null)
                                                                    @if($change > 0)
                                                                        <span class="text-success">+{{ $change }} kg</span>
                                                                    @elseif($change < 0)
                                                                        <span class="text-danger">{{ $change }} kg</span>
                                                                    @else
                                                                        <span class="text-muted">0 kg</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($daysBetween !== null)
                                                                    {{ $daysBetween }} days
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $record->user->name ?? 'N/A' }}</td>
                                                            <td>
                                                                @if($record->id != $weightRecord->id)
                                                                    <a href="{{ route('weight-records.show', $record) }}" class="btn btn-sm btn-outline-primary">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i> No weight history available for this animal.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Analysis Tab -->
                        <div class="tab-pane fade" id="analysis" role="tabpanel" aria-labelledby="analysis-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calculator mr-2"></i>Weight Analysis</h5>
                                    
                                    @php
                                        $allWeights = $weightRecord->cow->weightRecords()->orderBy('record_date')->get();
                                        $minWeight = $allWeights->min('weight');
                                        $maxWeight = $allWeights->max('weight');
                                        $avgWeight = $allWeights->avg('weight');
                                        $firstWeight = $allWeights->first();
                                        $latestWeight = $allWeights->last();
                                        $totalGrowth = $firstWeight && $latestWeight ? $latestWeight->weight - $firstWeight->weight : 0;
                                        $cow = $weightRecord->cow;
                                        
                                        // Calculate ideal weight range based on breed and age
                                        $idealMinWeight = $cow->age * 25; // Rough estimate
                                        $idealMaxWeight = $cow->age * 35; // Rough estimate
                                    @endphp
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header bg-primary text-white">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Weight Statistics</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Current Weight:</th>
                                                            <td><strong class="text-primary">{{ $weightRecord->weight }} kg</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Minimum Weight:</th>
                                                            <td>{{ $minWeight }} kg</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Maximum Weight:</th>
                                                            <td>{{ $maxWeight }} kg</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Average Weight:</th>
                                                            <td>{{ number_format($avgWeight, 1) }} kg</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Growth:</th>
                                                            <td>
                                                                @if($totalGrowth > 0)
                                                                    <span class="text-success">+{{ $totalGrowth }} kg</span>
                                                                @elseif($totalGrowth < 0)
                                                                    <span class="text-danger">{{ $totalGrowth }} kg</span>
                                                                @else
                                                                    <span class="text-muted">0 kg</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-bullseye mr-2"></i>Weight Assessment</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Animal Age:</th>
                                                            <td>{{ $cow->age }} years</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Breed:</th>
                                                            <td><span class="badge badge-info">{{ $cow->breed }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Est. Ideal Range:</th>
                                                            <td>{{ $idealMinWeight }}-{{ $idealMaxWeight }} kg</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Weight Status:</th>
                                                            <td>
                                                                @if($weightRecord->weight >= $idealMinWeight && $weightRecord->weight <= $idealMaxWeight)
                                                                    <span class="badge badge-success">Optimal</span>
                                                                @elseif($weightRecord->weight < $idealMinWeight)
                                                                    <span class="badge badge-warning">Below Ideal</span>
                                                                @else
                                                                    <span class="badge badge-info">Above Ideal</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Growth Trend:</th>
                                                            <td>
                                                                @if($weightChange > 5)
                                                                    <span class="text-success"><i class="fas fa-trending-up"></i> Rapid Growth</span>
                                                                @elseif($weightChange > 0)
                                                                    <span class="text-success"><i class="fas fa-arrow-up"></i> Growing</span>
                                                                @elseif($weightChange < -5)
                                                                    <span class="text-danger"><i class="fas fa-trending-down"></i> Significant Loss</span>
                                                                @elseif($weightChange < 0)
                                                                    <span class="text-warning"><i class="fas fa-arrow-down"></i> Losing</span>
                                                                @else
                                                                    <span class="text-muted"><i class="fas fa-minus"></i> Stable</span>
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

                        @if($weightRecord->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Record Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Weight Record Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $weightRecord->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('weight-records.destroy', $weightRecord) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this weight record? This action cannot be undone.')">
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
            <!-- Animal Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cow mr-1"></i>
                        Animal Information
                    </h3>
                </div>
                <div class="card-body">
                    @if($weightRecord->cow->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $weightRecord->cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $weightRecord->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $weightRecord->cow->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $weightRecord->cow->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $weightRecord->cow->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($weightRecord->cow->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif ($weightRecord->cow->status == 'sold')
                                        <span class="badge badge-warning">Sold</span>
                                    @elseif ($weightRecord->cow->status == 'deceased')
                                        <span class="badge badge-danger">Deceased</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($weightRecord->cow->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $weightRecord->cow) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Animal Details
                    </a>
                </div>
            </div>

            <!-- Weight Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Weight Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $weightRecord->weight }}</h5>
                                <span class="description-text">KG CURRENT</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $weightRecord->record_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $weightChange > 0 ? 'success' : ($weightChange < 0 ? 'danger' : 'muted') }}">
                                    @if($weightChange > 0)
                                        +{{ $weightChange }}
                                    @elseif($weightChange < 0)
                                        {{ $weightChange }}
                                    @else
                                        0
                                    @endif
                                </h5>
                                <span class="description-text">KG CHANGE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ $recentWeights->count() }}</h5>
                                <span class="description-text">TOTAL RECORDS</span>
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
                        <a href="{{ route('weight-records.create', ['cow_id' => $weightRecord->cow->id]) }}" class="btn btn-success btn-block">
                            <i class="fas fa-plus mr-2"></i> Add New Weight Record
                        </a>
                        <a href="{{ route('weight-records.index', ['cow_id' => $weightRecord->cow->id]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-list mr-2"></i> View All Records for This Animal
                        </a>
                        <a href="{{ route('cows.show', $weightRecord->cow) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-cow mr-2"></i> View Animal Profile
                        </a>
                    </div>
                </div>
            </div>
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
