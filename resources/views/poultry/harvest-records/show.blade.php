@extends('layouts.dashboard')

@section('title', 'Harvest Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-truck-loading mr-2"></i>Harvest Record Details</h1>
            <p class="text-muted mb-0">View comprehensive harvest information</p>
        </div>
        <div>
            <a href="{{ route('poultry.harvests.edit', $harvest) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-2"></i>Edit Record
            </a>
            <a href="{{ route('poultry.harvests.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <!-- Main Details -->
        <div class="col-md-8">
            <!-- Basic Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Harvest Information</h3>
                    <div class="card-tools">
                        @if($harvest->quality_rating == 'excellent')
                            <span class="badge badge-success badge-lg">
                                <i class="fas fa-star mr-1"></i>Excellent Quality
                            </span>
                        @elseif($harvest->quality_rating == 'good')
                            <span class="badge badge-info badge-lg">
                                <i class="fas fa-thumbs-up mr-1"></i>Good Quality
                            </span>
                        @elseif($harvest->quality_rating == 'fair')
                            <span class="badge badge-warning badge-lg">
                                <i class="fas fa-minus-circle mr-1"></i>Fair Quality
                            </span>
                        @else
                            <span class="badge badge-danger badge-lg">
                                <i class="fas fa-times-circle mr-1"></i>Poor Quality
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-5">Harvest Date:</dt>
                                <dd class="col-sm-7">
                                    <strong>{{ $harvest->harvest_date->format('d M Y') }}</strong>
                                    <br><small class="text-muted">{{ $harvest->harvest_date->diffForHumans() }}</small>
                                </dd>

                                <dt class="col-sm-5">Batch:</dt>
                                <dd class="col-sm-7">
                                    <a href="{{ route('poultry.batches.show', $harvest->batch) }}">
                                        {{ $harvest->batch->batch_number }}
                                    </a>
                                    <br><small class="text-muted">{{ $harvest->batch->batch_type }}</small>
                                </dd>

                                <dt class="col-sm-5">Farm:</dt>
                                <dd class="col-sm-7">
                                    {{ $harvest->batch->farm->name }}
                                </dd>

                                <dt class="col-sm-5">House:</dt>
                                <dd class="col-sm-7">
                                    {{ $harvest->batch->house->name ?? 'N/A' }}
                                </dd>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-5">Birds Harvested:</dt>
                                <dd class="col-sm-7">
                                    <strong class="text-primary">{{ number_format($harvest->birds_harvested) }}</strong>
                                </dd>

                                <dt class="col-sm-5">Batch Age:</dt>
                                <dd class="col-sm-7">
                                    {{ $harvest->batch->age_in_weeks }} weeks
                                    ({{ $harvest->batch->age_in_days }} days)
                                </dd>

                                <dt class="col-sm-5">Recorded By:</dt>
                                <dd class="col-sm-7">
                                    {{ $harvest->recorder->name ?? 'System' }}
                                    <br><small class="text-muted">{{ $harvest->created_at->format('d M Y H:i') }}</small>
                                </dd>

                                @if($harvest->supervisor)
                                <dt class="col-sm-5">Supervisor:</dt>
                                <dd class="col-sm-7">
                                    {{ $harvest->supervisor->name }}
                                </dd>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weight & Processing Metrics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-weight mr-1"></i>Weight & Processing Metrics</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-info"><i class="fas fa-balance-scale"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Live Weight</span>
                                    <span class="info-box-number">{{ number_format($harvest->total_live_weight_kg, 2) }} kg</span>
                                    <small>Avg: {{ number_format($harvest->average_weight_kg, 3) }} kg/bird</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><i class="fas fa-drumstick-bite"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Processed Weight</span>
                                    <span class="info-box-number">{{ number_format($harvest->processed_weight_kg, 2) }} kg</span>
                                    <small>Dressing: 
                                        <span class="badge badge-{{ $harvest->dressing_percentage >= 70 ? 'success' : ($harvest->dressing_percentage >= 65 ? 'warning' : 'danger') }}">
                                            {{ number_format($harvest->dressing_percentage, 2) }}%
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <h5>{{ number_format($harvest->average_weight_kg, 3) }} kg</h5>
                                        <small>Average Live Weight per Bird</small>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <h5>{{ number_format($harvest->processed_weight_kg / max($harvest->birds_harvested, 1), 3) }} kg</h5>
                                        <small>Average Dressed Weight per Bird</small>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <h5 class="text-{{ $harvest->dressing_percentage >= 70 ? 'success' : 'warning' }}">
                                            {{ number_format($harvest->dressing_percentage, 2) }}%
                                        </h5>
                                        <small>Dressing Percentage (Target: 70%)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Grading -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-award mr-1"></i>Quality Grading Distribution</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-success">
                                <div class="card-body text-center">
                                    <h3 class="card-title text-white"><i class="fas fa-star"></i> Grade A</h3>
                                    <h2 class="text-white">{{ number_format($harvest->grade_a_count) }}</h2>
                                    <p class="text-white mb-0">
                                        {{ number_format($harvest->grade_a_weight_kg, 2) }} kg
                                    </p>
                                    <small class="text-white">
                                        @php
                                            $totalGraded = $harvest->grade_a_count + $harvest->grade_b_count + $harvest->grade_c_count;
                                        @endphp
                                        {{ $totalGraded > 0 ? number_format(($harvest->grade_a_count / $totalGraded) * 100, 1) : 0 }}%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-primary">
                                <div class="card-body text-center">
                                    <h3 class="card-title text-white"><i class="fas fa-thumbs-up"></i> Grade B</h3>
                                    <h2 class="text-white">{{ number_format($harvest->grade_b_count) }}</h2>
                                    <p class="text-white mb-0">
                                        {{ number_format($harvest->grade_b_weight_kg, 2) }} kg
                                    </p>
                                    <small class="text-white">
                                        {{ $totalGraded > 0 ? number_format(($harvest->grade_b_count / $totalGraded) * 100, 1) : 0 }}%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-warning">
                                <div class="card-body text-center">
                                    <h3 class="card-title"><i class="fas fa-minus-circle"></i> Grade C</h3>
                                    <h2>{{ number_format($harvest->grade_c_count) }}</h2>
                                    <p class="mb-0">
                                        {{ number_format($harvest->grade_c_weight_kg, 2) }} kg
                                    </p>
                                    <small>
                                        {{ $totalGraded > 0 ? number_format(($harvest->grade_c_count / $totalGraded) * 100, 1) : 0 }}%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card bg-danger">
                                <div class="card-body text-center">
                                    <h3 class="card-title text-white"><i class="fas fa-times"></i> Rejected</h3>
                                    <h2 class="text-white">{{ number_format($harvest->rejected_count) }}</h2>
                                    <p class="text-white mb-0">-</p>
                                    <small class="text-white">
                                        {{ number_format(($harvest->rejected_count / max($harvest->birds_harvested, 1)) * 100, 1) }}%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grade Chart -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="progress" style="height: 30px;">
                                @php
                                    $gradeAPct = $totalGraded > 0 ? ($harvest->grade_a_count / $totalGraded) * 100 : 0;
                                    $gradeBPct = $totalGraded > 0 ? ($harvest->grade_b_count / $totalGraded) * 100 : 0;
                                    $gradeCPct = $totalGraded > 0 ? ($harvest->grade_c_count / $totalGraded) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $gradeAPct }}%" 
                                    aria-valuenow="{{ $gradeAPct }}" aria-valuemin="0" aria-valuemax="100">
                                    @if($gradeAPct > 15)Grade A: {{ number_format($gradeAPct, 1) }}%@endif
                                </div>
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $gradeBPct }}%" 
                                    aria-valuenow="{{ $gradeBPct }}" aria-valuemin="0" aria-valuemax="100">
                                    @if($gradeBPct > 15)Grade B: {{ number_format($gradeBPct, 1) }}%@endif
                                </div>
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $gradeCPct }}%" 
                                    aria-valuenow="{{ $gradeCPct }}" aria-valuemin="0" aria-valuemax="100">
                                    @if($gradeCPct > 15)Grade C: {{ number_format($gradeCPct, 1) }}%@endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($harvest->quality_notes)
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="callout callout-info">
                                <h5><i class="fas fa-sticky-note mr-2"></i>Quality Notes</h5>
                                <p class="mb-0">{{ $harvest->quality_notes }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-dollar-sign mr-1"></i>Cost Breakdown</h3>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td><strong>Harvest Cost:</strong></td>
                                <td class="text-right">KES {{ number_format($harvest->harvest_cost, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Processing Cost:</strong></td>
                                <td class="text-right">KES {{ number_format($harvest->processing_cost, 2) }}</td>
                            </tr>
                            <tr class="bg-light">
                                <td><strong>Total Cost:</strong></td>
                                <td class="text-right">
                                    <strong class="text-primary">
                                        KES {{ number_format($harvest->harvest_cost + $harvest->processing_cost, 2) }}
                                    </strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h4>KES {{ number_format(($harvest->harvest_cost + $harvest->processing_cost) / max($harvest->birds_harvested, 1), 2) }}</h4>
                                    <p>Cost per Bird</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-bird"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h4>KES {{ number_format(($harvest->harvest_cost + $harvest->processing_cost) / max($harvest->processed_weight_kg, 1), 2) }}</h4>
                                    <p>Cost per Kg</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-weight"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h4>KES {{ number_format(($harvest->harvest_cost + $harvest->processing_cost) / max($harvest->total_live_weight_kg, 1), 2) }}</h4>
                                    <p>Cost per Live Kg</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($harvest->notes)
            <!-- Additional Notes -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Additional Notes</h3>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $harvest->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Quick Stats -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Quick Statistics</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-7">Harvest Efficiency:</dt>
                        <dd class="col-sm-5 text-right">
                            @php
                                $efficiency = ($harvest->grade_a_count / max($harvest->birds_harvested - $harvest->rejected_count, 1)) * 100;
                            @endphp
                            <span class="badge badge-{{ $efficiency >= 70 ? 'success' : ($efficiency >= 50 ? 'warning' : 'danger') }}">
                                {{ number_format($efficiency, 1) }}%
                            </span>
                        </dd>

                        <dt class="col-sm-7">Rejection Rate:</dt>
                        <dd class="col-sm-5 text-right">
                            @php
                                $rejectionRate = ($harvest->rejected_count / max($harvest->birds_harvested, 1)) * 100;
                            @endphp
                            <span class="badge badge-{{ $rejectionRate < 5 ? 'success' : ($rejectionRate < 10 ? 'warning' : 'danger') }}">
                                {{ number_format($rejectionRate, 1) }}%
                            </span>
                        </dd>

                        <dt class="col-sm-7">Weight Loss:</dt>
                        <dd class="col-sm-5 text-right">
                            @php
                                $weightLoss = 100 - $harvest->dressing_percentage;
                            @endphp
                            {{ number_format($weightLoss, 1) }}%
                        </dd>

                        <dt class="col-sm-7">Premium Birds:</dt>
                        <dd class="col-sm-5 text-right">
                            <strong>{{ number_format($harvest->grade_a_count) }}</strong>
                        </dd>

                        <dt class="col-sm-7">Standard Birds:</dt>
                        <dd class="col-sm-5 text-right">
                            {{ number_format($harvest->grade_b_count + $harvest->grade_c_count) }}
                        </dd>
                    </dl>
                </div>
            </div>

            <!-- Batch Information -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-1"></i>Batch Details</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-6">Batch Number:</dt>
                        <dd class="col-sm-6">
                            <a href="{{ route('poultry.batches.show', $harvest->batch) }}">
                                {{ $harvest->batch->batch_number }}
                            </a>
                        </dd>

                        <dt class="col-sm-6">Type:</dt>
                        <dd class="col-sm-6">{{ $harvest->batch->batch_type }}</dd>

                        <dt class="col-sm-6">Initial Count:</dt>
                        <dd class="col-sm-6">{{ number_format($harvest->batch->initial_count) }}</dd>

                        <dt class="col-sm-6">Placement Date:</dt>
                        <dd class="col-sm-6">{{ $harvest->batch->placement_date->format('d M Y') }}</dd>

                        <dt class="col-sm-6">Age:</dt>
                        <dd class="col-sm-6">{{ $harvest->batch->age_in_weeks }} weeks</dd>

                        <dt class="col-sm-6">Farm:</dt>
                        <dd class="col-sm-6">{{ $harvest->batch->farm->name }}</dd>
                    </dl>

                    <a href="{{ route('poultry.batches.show', $harvest->batch) }}" class="btn btn-sm btn-block btn-info mt-2">
                        <i class="fas fa-eye mr-2"></i>View Full Batch Details
                    </a>
                </div>
            </div>

            <!-- Actions -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cog mr-1"></i>Actions</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('poultry.harvests.edit', $harvest) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit mr-2"></i>Edit Record
                    </a>

                    <button type="button" class="btn btn-info btn-block" onclick="window.print()">
                        <i class="fas fa-print mr-2"></i>Print Record
                    </button>

                    <form action="{{ route('poultry.harvests.destroy', $harvest) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block" 
                            onclick="return confirm('Are you sure you want to delete this harvest record? This action cannot be undone.')">
                            <i class="fas fa-trash mr-2"></i>Delete Record
                        </button>
                    </form>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock mr-1"></i>Timeline</h3>
                </div>
                <div class="card-body">
                    <div class="timeline timeline-inverse">
                        <div class="time-label">
                            <span class="bg-success">{{ $harvest->harvest_date->format('d M Y') }}</span>
                        </div>
                        
                        <div>
                            <i class="fas fa-truck-loading bg-primary"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> {{ $harvest->created_at->format('H:i') }}</span>
                                <h3 class="timeline-header">Harvest Recorded</h3>
                                <div class="timeline-body">
                                    {{ number_format($harvest->birds_harvested) }} birds harvested
                                    by {{ $harvest->recorder->name ?? 'System' }}
                                </div>
                            </div>
                        </div>

                        @if($harvest->updated_at != $harvest->created_at)
                        <div>
                            <i class="fas fa-edit bg-warning"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-clock"></i> {{ $harvest->updated_at->format('d M Y H:i') }}</span>
                                <h3 class="timeline-header">Record Updated</h3>
                                <div class="timeline-body">
                                    Last modified {{ $harvest->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        @endif

                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.info-box {
    min-height: 90px;
}
.badge-lg {
    font-size: 0.95rem;
    padding: 0.5rem 0.75rem;
}
@media print {
    .btn, .card-tools, .timeline {
        display: none !important;
    }
}
</style>
@stop
