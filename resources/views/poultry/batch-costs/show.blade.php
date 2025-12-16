@extends('layouts.dashboard')

@section('title', 'Batch Cost Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Batch Cost Details</h1>
            <p class="text-muted mb-0">Comprehensive cost breakdown and analysis</p>
        </div>
        <div>
            <a href="{{ route('poultry.batch-costs.edit', $batchCost) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-2"></i>Edit Record
            </a>
            <a href="{{ route('poultry.batch-costs.index') }}" class="btn btn-secondary">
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
                    <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Cost Information</h3>
                    <div class="card-tools">
                        <span class="badge badge-primary badge-lg">
                            KES {{ number_format($batchCost->total_cost, 2) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-5">Cost Date:</dt>
                                <dd class="col-sm-7">
                                    <strong>{{ $batchCost->cost_date->format('d M Y') }}</strong>
                                    <br><small class="text-muted">{{ $batchCost->cost_date->diffForHumans() }}</small>
                                </dd>

                                <dt class="col-sm-5">Batch:</dt>
                                <dd class="col-sm-7">
                                    <a href="{{ route('poultry.batches.show', $batchCost->batch) }}">
                                        {{ $batchCost->batch->batch_number }}
                                    </a>
                                    <br><small class="text-muted">{{ $batchCost->batch->batch_type }}</small>
                                </dd>

                                <dt class="col-sm-5">Farm:</dt>
                                <dd class="col-sm-7">
                                    {{ $batchCost->batch->farm->name }}
                                </dd>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <dl class="row">
                                <dt class="col-sm-5">Current Birds:</dt>
                                <dd class="col-sm-7">
                                    <strong class="text-primary">{{ number_format($batchCost->batch->current_count) }}</strong>
                                </dd>

                                <dt class="col-sm-5">Batch Age:</dt>
                                <dd class="col-sm-7">
                                    {{ $batchCost->batch->age_in_weeks }} weeks
                                    ({{ $batchCost->batch->age_in_days }} days)
                                </dd>

                                <dt class="col-sm-5">Recorded By:</dt>
                                <dd class="col-sm-7">
                                    {{ $batchCost->calculator->name ?? 'System' }}
                                    <br><small class="text-muted">{{ $batchCost->created_at->format('d M Y H:i') }}</small>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Direct Costs Breakdown -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-hand-holding-usd mr-1"></i>Direct Costs Breakdown</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th width="50%">Cost Category</th>
                                <th width="25%" class="text-right">Amount</th>
                                <th width="25%" class="text-right">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fas fa-egg text-warning mr-2"></i><strong>Chick Cost</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->chick_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_direct_cost > 0 ? number_format(($batchCost->chick_cost / $batchCost->total_direct_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-seedling text-success mr-2"></i><strong>Feed Cost</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->feed_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_direct_cost > 0 ? number_format(($batchCost->feed_cost / $batchCost->total_direct_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-pills text-primary mr-2"></i><strong>Medication Cost</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->medication_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_direct_cost > 0 ? number_format(($batchCost->medication_cost / $batchCost->total_direct_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-syringe text-info mr-2"></i><strong>Vaccination Cost</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->vaccination_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_direct_cost > 0 ? number_format(($batchCost->vaccination_cost / $batchCost->total_direct_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-users text-secondary mr-2"></i><strong>Labor Cost</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->labor_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_direct_cost > 0 ? number_format(($batchCost->labor_cost / $batchCost->total_direct_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr class="bg-success">
                                <td><strong>Total Direct Costs</strong></td>
                                <td class="text-right"><strong>KES {{ number_format($batchCost->total_direct_cost, 2) }}</strong></td>
                                <td class="text-right"><strong>100%</strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Visual Breakdown -->
                    <div class="progress mt-3" style="height: 30px;">
                        @php
                            $directTotal = max($batchCost->total_direct_cost, 1);
                        @endphp
                        <div class="progress-bar bg-warning" role="progressbar" 
                            style="width: {{ ($batchCost->chick_cost / $directTotal) * 100 }}%">
                            @if(($batchCost->chick_cost / $directTotal) * 100 > 10)
                                Chick: {{ number_format(($batchCost->chick_cost / $directTotal) * 100, 0) }}%
                            @endif
                        </div>
                        <div class="progress-bar bg-success" role="progressbar" 
                            style="width: {{ ($batchCost->feed_cost / $directTotal) * 100 }}%">
                            @if(($batchCost->feed_cost / $directTotal) * 100 > 10)
                                Feed: {{ number_format(($batchCost->feed_cost / $directTotal) * 100, 0) }}%
                            @endif
                        </div>
                        <div class="progress-bar bg-primary" role="progressbar" 
                            style="width: {{ ($batchCost->medication_cost / $directTotal) * 100 }}%">
                        </div>
                        <div class="progress-bar bg-info" role="progressbar" 
                            style="width: {{ ($batchCost->vaccination_cost / $directTotal) * 100 }}%">
                        </div>
                        <div class="progress-bar bg-secondary" role="progressbar" 
                            style="width: {{ ($batchCost->labor_cost / $directTotal) * 100 }}%">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overhead Costs Breakdown -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cogs mr-1"></i>Overhead Costs Breakdown</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th width="50%">Cost Category</th>
                                <th width="25%" class="text-right">Amount</th>
                                <th width="25%" class="text-right">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fas fa-bolt text-warning mr-2"></i><strong>Utilities</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->utilities_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->utilities_cost / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-tools text-info mr-2"></i><strong>Equipment Depreciation</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->equipment_depreciation, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->equipment_depreciation / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-warehouse text-secondary mr-2"></i><strong>Building Depreciation</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->building_depreciation, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->building_depreciation / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-wrench text-primary mr-2"></i><strong>Maintenance</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->maintenance_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->maintenance_cost / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-truck text-success mr-2"></i><strong>Transport</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->transport_cost, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->transport_cost / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-ellipsis-h text-muted mr-2"></i><strong>Other Overhead</strong></td>
                                <td class="text-right">KES {{ number_format($batchCost->other_overhead, 2) }}</td>
                                <td class="text-right">
                                    {{ $batchCost->total_overhead_cost > 0 ? number_format(($batchCost->other_overhead / $batchCost->total_overhead_cost) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                            <tr class="bg-warning">
                                <td><strong>Total Overhead Costs</strong></td>
                                <td class="text-right"><strong>KES {{ number_format($batchCost->total_overhead_cost, 2) }}</strong></td>
                                <td class="text-right"><strong>100%</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            @if($batchCost->notes)
            <!-- Notes -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $batchCost->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Cost Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calculator mr-1"></i>Cost Summary</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h4>KES {{ number_format($batchCost->total_direct_cost, 2) }}</h4>
                                    <p>Direct Costs</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h4>KES {{ number_format($batchCost->total_overhead_cost, 2) }}</h4>
                                    <p>Overhead Costs</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="small-box bg-primary">
                                <div class="inner">
                                    <h3>KES {{ number_format($batchCost->total_cost, 2) }}</h3>
                                    <p>Total Cost</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calculator"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Per Unit Costs -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-percent mr-1"></i>Per Unit Costs</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-7">Cost per Bird:</dt>
                        <dd class="col-sm-5 text-right">
                            @if($batchCost->cost_per_bird)
                                <span class="badge badge-info badge-lg">
                                    KES {{ number_format($batchCost->cost_per_bird, 2) }}
                                </span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </dd>

                        <dt class="col-sm-7">Cost per Kg:</dt>
                        <dd class="col-sm-5 text-right">
                            @if($batchCost->cost_per_kg)
                                <span class="badge badge-success badge-lg">
                                    KES {{ number_format($batchCost->cost_per_kg, 2) }}
                                </span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </dd>
                    </dl>

                    <hr>

                    <dl class="row mb-0">
                        <dt class="col-sm-7">Direct Cost Ratio:</dt>
                        <dd class="col-sm-5 text-right">
                            <strong>
                                {{ $batchCost->total_cost > 0 ? number_format(($batchCost->total_direct_cost / $batchCost->total_cost) * 100, 1) : 0 }}%
                            </strong>
                        </dd>

                        <dt class="col-sm-7">Overhead Ratio:</dt>
                        <dd class="col-sm-5 text-right">
                            <strong>
                                {{ $batchCost->total_cost > 0 ? number_format(($batchCost->total_overhead_cost / $batchCost->total_cost) * 100, 1) : 0 }}%
                            </strong>
                        </dd>
                    </dl>
                </div>
            </div>

            <!-- Cost Distribution Chart -->
            <div class="card card-secondary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Cost Distribution</h3>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 30px;">
                        @php
                            $directPct = $batchCost->total_cost > 0 ? ($batchCost->total_direct_cost / $batchCost->total_cost) * 100 : 0;
                            $overheadPct = $batchCost->total_cost > 0 ? ($batchCost->total_overhead_cost / $batchCost->total_cost) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" role="progressbar" 
                            style="width: {{ $directPct }}%" aria-valuenow="{{ $directPct }}">
                            @if($directPct > 15)
                                Direct: {{ number_format($directPct, 0) }}%
                            @endif
                        </div>
                        <div class="progress-bar bg-warning" role="progressbar" 
                            style="width: {{ $overheadPct }}%" aria-valuenow="{{ $overheadPct }}">
                            @if($overheadPct > 15)
                                Overhead: {{ number_format($overheadPct, 0) }}%
                            @endif
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-8"><span class="badge badge-success">■</span> Direct Costs:</dt>
                        <dd class="col-sm-4 text-right">{{ number_format($directPct, 1) }}%</dd>

                        <dt class="col-sm-8"><span class="badge badge-warning">■</span> Overhead Costs:</dt>
                        <dd class="col-sm-4 text-right">{{ number_format($overheadPct, 1) }}%</dd>
                    </dl>
                </div>
            </div>

            <!-- Batch Information -->
            <div class="card card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group mr-1"></i>Batch Details</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-6">Batch Number:</dt>
                        <dd class="col-sm-6">
                            <a href="{{ route('poultry.batches.show', $batchCost->batch) }}">
                                {{ $batchCost->batch->batch_number }}
                            </a>
                        </dd>

                        <dt class="col-sm-6">Type:</dt>
                        <dd class="col-sm-6">{{ $batchCost->batch->batch_type }}</dd>

                        <dt class="col-sm-6">Current Count:</dt>
                        <dd class="col-sm-6">{{ number_format($batchCost->batch->current_count) }}</dd>

                        <dt class="col-sm-6">Initial Count:</dt>
                        <dd class="col-sm-6">{{ number_format($batchCost->batch->initial_count) }}</dd>

                        <dt class="col-sm-6">Placement Date:</dt>
                        <dd class="col-sm-6">{{ $batchCost->batch->placement_date->format('d M Y') }}</dd>

                        <dt class="col-sm-6">Age:</dt>
                        <dd class="col-sm-6">{{ $batchCost->batch->age_in_weeks }} weeks</dd>

                        <dt class="col-sm-6">Status:</dt>
                        <dd class="col-sm-6">
                            <span class="badge badge-{{ $batchCost->batch->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($batchCost->batch->status) }}
                            </span>
                        </dd>
                    </dl>

                    <a href="{{ route('poultry.batches.show', $batchCost->batch) }}" class="btn btn-sm btn-block btn-info mt-2">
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
                    <a href="{{ route('poultry.batch-costs.edit', $batchCost) }}" class="btn btn-warning btn-block">
                        <i class="fas fa-edit mr-2"></i>Edit Record
                    </a>

                    <button type="button" class="btn btn-info btn-block" onclick="window.print()">
                        <i class="fas fa-print mr-2"></i>Print Report
                    </button>

                    <form action="{{ route('poultry.batch-costs.destroy', $batchCost) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block" 
                            onclick="return confirm('Are you sure you want to delete this cost record? This action cannot be undone.')">
                            <i class="fas fa-trash mr-2"></i>Delete Record
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.small-box {
    border-radius: 0.25rem;
}
.small-box .icon {
    font-size: 50px;
}
.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 0.75rem;
}
@media print {
    .btn, .card-tools {
        display: none !important;
    }
}
</style>
@stop
