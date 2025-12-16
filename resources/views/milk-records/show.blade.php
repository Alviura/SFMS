@extends('layouts.dashboard')

@section('title', 'Milk Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-tint mr-2"></i>Milk Record #{{ $milkRecord->id }} <small class="text-muted">({{ $milkRecord->record_date ? $milkRecord->record_date->format('M d, Y') : 'No Date' }})</small></h1>
            <p class="text-muted mb-0">Milk production tracking and quality analysis information</p>
        </div>
        <div>
            <a href="{{ route('milk-records.records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Milk Records
            </a>
            <a href="{{ route('milk-records.records.edit', ['record' => $milkRecord->id]) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Record
            </a>
            <a href="{{ route('production-targets.create', ['cow_id' => $milkRecord->cow->id]) }}" class="btn btn-success">
                <i class="fas fa-bullseye mr-2"></i>Set Target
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

    <!-- Milk Production Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Quantity</span>
                    <span class="info-box-number">{{ number_format($milkRecord->total_amount, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(($milkRecord->total_amount / 30) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total milk produced
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-sun"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Morning</span>
                    <span class="info-box-number">{{ number_format($milkRecord->morning_amount, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Morning session
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Afternoon</span>
                    <span class="info-box-number">{{ number_format($milkRecord->afternoon_amount, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Afternoon session
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-moon"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Evening</span>
                    <span class="info-box-number">{{ number_format($milkRecord->evening_amount, 1) }} L</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Evening session
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Milk Record Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="milkTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="quality-tab" data-toggle="tab" href="#quality" role="tab" aria-controls="quality" aria-selected="false">
                                <i class="fas fa-vial mr-1"></i> Quality Analysis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="targets-tab" data-toggle="tab" href="#targets" role="tab" aria-controls="targets" aria-selected="false">
                                <i class="fas fa-bullseye mr-1"></i> Production Targets
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="trends-tab" data-toggle="tab" href="#trends" role="tab" aria-controls="trends" aria-selected="false">
                                <i class="fas fa-chart-line mr-1"></i> Production Trends
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="storage-tab" data-toggle="tab" href="#storage" role="tab" aria-controls="storage" aria-selected="false">
                                <i class="fas fa-warehouse mr-1"></i> Storage & Handling
                            </a>
                        </li>
                        @if($milkRecord->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="milkTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Production Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $milkRecord->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Animal</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $milkRecord->cow) }}" class="text-decoration-none">
                                                        <strong>{{ $milkRecord->cow->tag_id }}</strong>
                                                        @if($milkRecord->cow->name)
                                                            - {{ $milkRecord->cow->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tint mr-2 text-primary"></i>Total Quantity</th>
                                                <td><strong class="text-primary">{{ number_format($milkRecord->total_amount, 2) }} Liters</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Record Date</th>
                                                <td>{{ $milkRecord->record_date ? $milkRecord->record_date->format('F d, Y') . ' (' . $milkRecord->record_date->diffForHumans() . ')' : 'No date recorded' }}</td>
                                            </tr>
                                            @foreach($milkRecord->records as $sessionRecord)
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-warning"></i>{{ ucfirst($sessionRecord->session) }} Time</th>
                                                <td>{{ $sessionRecord->record_time ? \Carbon\Carbon::parse($sessionRecord->record_time)->format('g:i A') : 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-{{ $sessionRecord->session == 'morning' ? 'sun' : ($sessionRecord->session == 'evening' ? 'moon' : 'clock') }} mr-2 text-info"></i>{{ ucfirst($sessionRecord->session) }} Quantity</th>
                                                <td>
                                                    <span class="badge badge-{{ $sessionRecord->session == 'morning' ? 'warning' : ($sessionRecord->session == 'evening' ? 'info' : 'success') }}">
                                                        {{ number_format($sessionRecord->quantity, 2) }} L
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-secondary"></i>Milker</th>
                                                <td>{{ $milkRecord->milker_name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $milkRecord->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $milkRecord->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $milkRecord->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Quality Analysis Tab -->
                        <div class="tab-pane fade" id="quality" role="tabpanel" aria-labelledby="quality-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-vial mr-2"></i>Milk Quality Analysis</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-2 text-success"></i>Composition Analysis</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Fat Percentage:</th>
                                                            <td>
                                                                @if($milkRecord->fat_percentage)
                                                                    <strong class="text-success">{{ $milkRecord->fat_percentage }}%</strong>
                                                                    @if($milkRecord->fat_percentage >= 3.5)
                                                                        <span class="badge badge-success ml-2">Excellent</span>
                                                                    @elseif($milkRecord->fat_percentage >= 3.0)
                                                                        <span class="badge badge-info ml-2">Good</span>
                                                                    @else
                                                                        <span class="badge badge-warning ml-2">Low</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not tested</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>SNF Percentage:</th>
                                                            <td>
                                                                @if($milkRecord->snf_percentage)
                                                                    <strong class="text-primary">{{ $milkRecord->snf_percentage }}%</strong>
                                                                    @if($milkRecord->snf_percentage >= 8.5)
                                                                        <span class="badge badge-success ml-2">Excellent</span>
                                                                    @elseif($milkRecord->snf_percentage >= 8.0)
                                                                        <span class="badge badge-info ml-2">Good</span>
                                                                    @else
                                                                        <span class="badge badge-warning ml-2">Low</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not tested</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Protein Percentage:</th>
                                                            <td>
                                                                @if($milkRecord->protein_percentage)
                                                                    <strong class="text-info">{{ $milkRecord->protein_percentage }}%</strong>
                                                                    @if($milkRecord->protein_percentage >= 3.2)
                                                                        <span class="badge badge-success ml-2">High</span>
                                                                    @elseif($milkRecord->protein_percentage >= 2.8)
                                                                        <span class="badge badge-info ml-2">Normal</span>
                                                                    @else
                                                                        <span class="badge badge-warning ml-2">Low</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not tested</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Somatic Cell Count:</th>
                                                            <td>
                                                                @if($milkRecord->somatic_cell_count)
                                                                    <strong>{{ number_format($milkRecord->somatic_cell_count) }}</strong>
                                                                    @if($milkRecord->somatic_cell_count < 200000)
                                                                        <span class="badge badge-success ml-2">Excellent</span>
                                                                    @elseif($milkRecord->somatic_cell_count < 400000)
                                                                        <span class="badge badge-info ml-2">Good</span>
                                                                    @else
                                                                        <span class="badge badge-warning ml-2">High</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not tested</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-shield-alt mr-2 text-info"></i>Quality Assessment</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Contamination Status:</th>
                                                            <td>
                                                                @if($milkRecord->is_contaminated)
                                                                    <span class="badge badge-danger">Contaminated</span>
                                                                @else
                                                                    <span class="badge badge-success">Clean</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Temperature:</th>
                                                            <td>
                                                                @if($milkRecord->temperature)
                                                                    <strong>{{ $milkRecord->temperature }}°C</strong>
                                                                    @if($milkRecord->temperature <= 4)
                                                                        <span class="badge badge-success ml-2">Optimal</span>
                                                                    @elseif($milkRecord->temperature <= 8)
                                                                        <span class="badge badge-warning ml-2">Acceptable</span>
                                                                    @else
                                                                        <span class="badge badge-danger ml-2">Too Warm</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not recorded</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Overall Quality:</th>
                                                            <td>
                                                                @php
                                                                    $qualityScore = 0;
                                                                    $factors = 0;
                                                                    
                                                                    if ($milkRecord->fat_percentage) {
                                                                        $qualityScore += $milkRecord->fat_percentage >= 3.5 ? 3 : ($milkRecord->fat_percentage >= 3.0 ? 2 : 1);
                                                                        $factors++;
                                                                    }
                                                                    if ($milkRecord->protein_percentage) {
                                                                        $qualityScore += $milkRecord->protein_percentage >= 3.2 ? 3 : ($milkRecord->protein_percentage >= 2.8 ? 2 : 1);
                                                                        $factors++;
                                                                    }
                                                                    if ($milkRecord->somatic_cell_count) {
                                                                        $qualityScore += $milkRecord->somatic_cell_count < 200000 ? 3 : ($milkRecord->somatic_cell_count < 400000 ? 2 : 1);
                                                                        $factors++;
                                                                    }
                                                                    
                                                                    $qualityScore += $milkRecord->is_contaminated ? 0 : 3;
                                                                    $factors++;
                                                                    
                                                                    $averageScore = $factors > 0 ? $qualityScore / $factors : 0;
                                                                @endphp
                                                                
                                                                @if($averageScore >= 2.5)
                                                                    <span class="badge badge-success">High Quality</span>
                                                                @elseif($averageScore >= 2.0)
                                                                    <span class="badge badge-info">Good Quality</span>
                                                                @elseif($averageScore >= 1.5)
                                                                    <span class="badge badge-warning">Fair Quality</span>
                                                                @else
                                                                    <span class="badge badge-danger">Poor Quality</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Test Date:</th>
                                                            <td>{{ $milkRecord->record_date ? $milkRecord->record_date->format('M d, Y') : 'No date recorded' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Production Targets Tab -->
                        <div class="tab-pane fade" id="targets" role="tabpanel" aria-labelledby="targets-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-bullseye mr-2"></i>Daily Production Targets</h5>
                                    @if($milkRecord->production_target)
                                        <table class="table table-hover">
                                            <tbody>
                                                <tr>
                                                    <th style="width: 25%"><i class="fas fa-sun mr-2 text-warning"></i>Morning Target</th>
                                                    <td>{{ number_format($milkRecord->production_target->morning_target, 2) }} L</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-clock mr-2 text-success"></i>Afternoon Target</th>
                                                    <td>{{ number_format($milkRecord->production_target->afternoon_target, 2) }} L</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-moon mr-2 text-info"></i>Evening Target</th>
                                                    <td>{{ number_format($milkRecord->production_target->evening_target, 2) }} L</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-bullseye mr-2 text-primary"></i>Total Daily Target</th>
                                                    <td><strong class="text-primary">{{ number_format($milkRecord->production_target->total_daily_target, 2) }} L</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            No production targets set for this period.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Production Trends Tab -->
                        <div class="tab-pane fade" id="trends" role="tabpanel" aria-labelledby="trends-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-chart-line mr-2"></i>Last 30 Days Production Trend</h5>
                            </div>
                            <div class="chart-container" style="position: relative; height:300px;">
                                <canvas id="productionTrendChart"></canvas>
                            </div>
                        </div>

                        <!-- Storage & Handling Tab -->
                        <div class="tab-pane fade" id="storage" role="tabpanel" aria-labelledby="storage-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-warehouse mr-2"></i>Storage & Handling Information</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-thermometer-half mr-2 text-warning"></i>Storage Conditions</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Storage Status:</th>
                                                            <td>
                                                                @if($milkRecord->storage_status)
                                                                    <span class="badge badge-info">{{ ucfirst($milkRecord->storage_status) }}</span>
                                                                @else
                                                                    <span class="text-muted">Not specified</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Temperature:</th>
                                                            <td>
                                                                @if($milkRecord->temperature)
                                                                    <strong>{{ $milkRecord->temperature }}°C</strong>
                                                                    @if($milkRecord->temperature <= 4)
                                                                        <span class="text-success ml-2">(Optimal)</span>
                                                                    @elseif($milkRecord->temperature <= 8)
                                                                        <span class="text-warning ml-2">(Acceptable)</span>
                                                                    @else
                                                                        <span class="text-danger ml-2">(Too Warm)</span>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Not recorded</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Collection Time:</th>
                                                            <td>{{ $milkRecord->record_time ? \Carbon\Carbon::parse($milkRecord->record_time)->format('g:i A') : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Session:</th>
                                                            <td>
                                                                <span class="badge badge-{{ $milkRecord->session == 'morning' ? 'warning' : 'info' }}">
                                                                    {{ ucfirst($milkRecord->session) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="alert alert-info">
                                                        <h6><i class="fas fa-info-circle mr-2"></i>Storage Guidelines</h6>
                                                        <ul class="mb-0 pl-3">
                                                            <li>Optimal storage temperature: 0-4°C</li>
                                                            <li>Cool milk immediately after collection</li>
                                                            <li>Maintain cold chain during transport</li>
                                                            <li>Use within 24-48 hours for best quality</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($milkRecord->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Record Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Milk Record Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $milkRecord->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('milk-records.records.destroy', ['record' => $milkRecord->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this milk record? This action cannot be undone.')">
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
                    @if($milkRecord->cow->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $milkRecord->cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $milkRecord->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $milkRecord->cow->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $milkRecord->cow->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $milkRecord->cow->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($milkRecord->cow->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif ($milkRecord->cow->status == 'sold')
                                        <span class="badge badge-warning">Sold</span>
                                    @elseif ($milkRecord->cow->status == 'deceased')
                                        <span class="badge badge-danger">Deceased</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($milkRecord->cow->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $milkRecord->cow) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Animal Details
                    </a>
                </div>
            </div>

            <!-- Milk Production Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Production Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ number_format($milkRecord->total_amount, 2) }}</h5>
                                <span class="description-text">LITERS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $milkRecord->record_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $milkRecord->is_contaminated ? 'danger' : 'success' }}">
                                    <i class="fas fa-{{ $milkRecord->is_contaminated ? 'times' : 'check' }}"></i>
                                </h5>
                                <span class="description-text">QUALITY</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">
                                    {{ $milkRecord->records->count() }}
                                </h5>
                                <span class="description-text">SESSIONS</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Overview -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-vial mr-1"></i>
                        Quality Overview
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Fat Content:</span>
                        <span class="font-weight-bold">{{ $milkRecord->fat_percentage ? $milkRecord->fat_percentage . '%' : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Protein:</span>
                        <span>{{ $milkRecord->protein_percentage ? $milkRecord->protein_percentage . '%' : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>SNF:</span>
                        <span>{{ $milkRecord->snf_percentage ? $milkRecord->snf_percentage . '%' : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Temperature:</span>
                        <span>{{ $milkRecord->temperature ? $milkRecord->temperature . '°C' : 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Contaminated:</span>
                        <span>
                            @if($milkRecord->is_contaminated)
                                <span class="badge badge-danger">Yes</span>
                            @else
                                <span class="badge badge-success">No</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

document.addEventListener('DOMContentLoaded', function() {
    // --- New Production Trend Chart ---
    const trendCtx = document.getElementById('productionTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: @json($productionTrendData['labels']),
                datasets: [
                    {
                        label: 'Actual Production (L)',
                        data: @json($productionTrendData['production']),
                        borderColor: 'rgba(0, 123, 255, 1)',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: 'rgba(0, 123, 255, 1)',
                        pointRadius: 4,
                    },
                    {
                        label: 'Production Target (L)',
                        data: @json($productionTrendData['target']),
                        borderColor: 'rgba(255, 193, 7, 1)',
                        backgroundColor: 'transparent',
                        borderDash: [5, 5],
                        tension: 0.3,
                        pointRadius: 0,
                        spanGaps: true, // Connect lines over null values
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Milk Production (Liters)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    },
                    legend: {
                        position: 'top',
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false,
                }
            }
        });
    }
});
</script>
@stop
