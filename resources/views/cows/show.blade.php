@extends('layouts.dashboard')

@section('title', 'Livestock Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-cow mr-2"></i>{{ $cow->name ?? 'Animal' }} <small class="text-muted">({{ $cow->tag_id }})</small></h1>
            <p class="text-muted mb-0">Detailed information and records for this animal</p>
        </div>
        <div>
            <a href="{{ route('cows.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Livestock
            </a>
            <a href="{{ route('cows.edit', $cow) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Animal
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

    <!-- Animal Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Age</span>
                    <span class="info-box-number">{{ $cow->age }} <small>years</small></span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min($cow->age * 10, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Born {{ $cow->date_of_birth->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Weight</span>
                    <span class="info-box-number">{{ $cow->current_weight ?? 'N/A' }} <small>kg</small></span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        @if($cow->weight_at_birth)
                            <span class="text-success">
                                <i class="fas fa-caret-up"></i> From {{ $cow->weight_at_birth }}kg at birth
                            </span>
                        @else
                            Weight tracking
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-heartbeat"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Health Records</span>
                    <span class="info-box-number">{{ $healthRecords->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> {{ $healthRecords->where('status', 'resolved')->count() }} resolved
                        </span>
                    </span>
                </div>
            </div>
        </div>

        @if($cow->gender == 'female' && Auth::user()->canAccessMilk())
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Milk Records</span>
                    <span class="info-box-number">{{ $milkRecords->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        Status: 
                        @if ($cow->reproductive_status == 'lactating')
                            <span class="text-success">Lactating</span>
                        @else
                            <span class="text-muted">{{ ucfirst($cow->reproductive_status) }}</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
        @elseif($cow->gender == 'male')
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-secondary elevation-1">
                    <i class="fas fa-mars"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Bull Status</span>
                    <span class="info-box-number">Active</span>
                    <div class="progress">
                        <div class="progress-bar bg-secondary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Breeding potential available
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Animal Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="cowTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="health-tab" data-toggle="tab" href="#health" role="tab" aria-controls="health" aria-selected="false">
                                <i class="fas fa-heartbeat mr-1"></i> Health
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="weight-tab" data-toggle="tab" href="#weight" role="tab" aria-controls="weight" aria-selected="false">
                                <i class="fas fa-weight mr-1"></i> Weight
                            </a>
                        </li>
                        @if($cow->gender == 'female' && Auth::user()->canAccessMilk())
                        <li class="nav-item">
                            <a class="nav-link" id="milk-tab" data-toggle="tab" href="#milk" role="tab" aria-controls="milk" aria-selected="false">
                                <i class="fas fa-tint mr-1"></i> Milk
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" id="vaccination-tab" data-toggle="tab" href="#vaccination" role="tab" aria-controls="vaccination" aria-selected="false">
                                <i class="fas fa-syringe mr-1"></i> Vaccinations
                            </a>
                        </li>
                        @if($cow->gender == 'female')
                        <li class="nav-item">
                            <a class="nav-link" id="breeding-tab" data-toggle="tab" href="#breeding" role="tab" aria-controls="breeding" aria-selected="false">
                                <i class="fas fa-venus-mars mr-1"></i> Breeding
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="cowTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-tag mr-2 text-primary"></i>Tag ID</th>
                                                <td>{{ $cow->tag_id }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-signature mr-2 text-success"></i>Name</th>
                                                <td>{{ $cow->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-paw mr-2 text-info"></i>Breed</th>
                                                <td><span class="badge badge-info">{{ $cow->breed }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-venus-mars mr-2 text-warning"></i>Gender</th>
                                                <td>
                                                    @if($cow->gender == 'male')
                                                        <span class="badge badge-primary">Male</span>
                                                    @else
                                                        <span class="badge badge-pink">Female</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-birthday-cake mr-2 text-danger"></i>Date of Birth</th>
                                                <td>{{ $cow->date_of_birth->format('M d, Y') }} ({{ $cow->age }} years old)</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-palette mr-2 text-secondary"></i>Color</th>
                                                <td>{{ $cow->color ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if ($cow->status == 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @elseif ($cow->status == 'sold')
                                                        <span class="badge badge-warning">Sold</span>
                                                    @elseif ($cow->status == 'deceased')
                                                        <span class="badge badge-danger">Deceased</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($cow->status) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($cow->gender == 'female')
                                            <tr>
                                                <th><i class="fas fa-heart mr-2 text-pink"></i>Reproductive Status</th>
                                                <td>
                                                    @if ($cow->reproductive_status == 'open')
                                                        <span class="badge badge-info">Open</span>
                                                    @elseif ($cow->reproductive_status == 'pregnant')
                                                        <span class="badge badge-primary">Pregnant</span>
                                                    @elseif ($cow->reproductive_status == 'lactating')
                                                        <span class="badge badge-success">Lactating</span>
                                                    @elseif ($cow->reproductive_status == 'dry')
                                                        <span class="badge badge-warning">Dry</span>
                                                    @elseif ($cow->reproductive_status == 'heifer')
                                                        <span class="badge badge-light">Heifer</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($cow->reproductive_status) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            @if($cow->purchase_date)
                                            <tr>
                                                <th><i class="fas fa-shopping-cart mr-2 text-success"></i>Purchase Date</th>
                                                <td>{{ $cow->purchase_date->format('M d, Y') }}</td>
                                            </tr>
                                            @endif
                                            @if($cow->purchase_price)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Purchase Price</th>
                                                <td>${{ number_format($cow->purchase_price, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($cow->purchase_from)
                                            <tr>
                                                <th><i class="fas fa-store mr-2 text-info"></i>Purchased From</th>
                                                <td>{{ $cow->purchase_from }}</td>
                                            </tr>
                                            @endif
                                            @if($cow->notes)
                                            <tr>
                                                <th><i class="fas fa-sticky-note mr-2 text-warning"></i>Notes</th>
                                                <td>{{ $cow->notes }}</td>
                                            </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Health Tab -->
                        <div class="tab-pane fade" id="health" role="tabpanel" aria-labelledby="health-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-heartbeat mr-2"></i>Health Records</h5>
                                <a href="{{ route('health-records.create', ['cow_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Health Record
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Diagnosis</th>
                                            <th>Treatment</th>
                                            <th>Status</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($healthRecords as $record)
                                            <tr>
                                                <td>{{ $record->date->format('M d, Y') }}</td>
                                                <td>{{ $record->diagnosis }}</td>
                                                <td>{{ Str::limit($record->treatment, 50) }}</td>
                                                <td>
                                                    @if ($record->status == 'resolved')
                                                        <span class="badge badge-success">Resolved</span>
                                                    @else
                                                        <span class="badge badge-warning">Ongoing</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('health-records.show', $record) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="fas fa-heartbeat fa-2x mb-2"></i>
                                                    <br>No health records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Weight Tab -->
                        <div class="tab-pane fade" id="weight" role="tabpanel" aria-labelledby="weight-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-weight mr-2"></i>Weight Records</h5>
                                <a href="{{ route('weight-records.create', ['cow_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Weight Record
                                </a>
                            </div>
                            
                            @if (count($weightRecords) > 0)
                            <!-- Weight Chart -->
                            <div class="card bg-gradient-light mb-3">
                                <div class="card-body">
                                    <div style="height: 200px;">
                                        <canvas id="weightHistoryChart" 
                                            data-labels="{{ json_encode($weightRecords->pluck('record_date')->map->format('M d')) }}"
                                            data-values="{{ json_encode($weightRecords->pluck('weight')) }}">
                                        </canvas>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Weight (kg)</th>
                                            <th>Notes</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($weightRecords as $record)
                                            <tr>
                                                <td>{{ $record->record_date->format('M d, Y') }}</td>
                                                <td><strong>{{ $record->weight }} kg</strong></td>
                                                <td>{{ $record->notes ?? 'N/A' }}</td>
                                                <td>
                                                    <a href="{{ route('weight-records.show', $record) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="fas fa-weight fa-2x mb-2"></i>
                                                    <br>No weight records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if($cow->gender == 'female' && Auth::user()->canAccessMilk())
                        <!-- Milk Tab -->
                        <div class="tab-pane fade" id="milk" role="tabpanel" aria-labelledby="milk-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-tint mr-2"></i>Milk Records</h5>
                                <a href="{{ route('milk-records.records.create', ['cow_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Milk Record
                                </a>
                            </div>
                            
                            @if (count($milkRecords) > 0)
                            <!-- Milk Production Stats -->
                            <div class="row mb-3">
                                <div class="col-md-6 col-lg-3">
                                    <div class="small-box bg-info">
                                        <div class="inner">
                                            <h3>{{ $milkRecords->first(function ($record) { return $record->record_date->isToday(); })?->total_amount ?? 0 }}L</h3>
                                            <p>Today's Production</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fas fa-tint"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="small-box bg-success">
                                        <div class="inner">
                                            <h3>{{ round($milkRecords->take(7)->avg('total_amount'), 1) ?? 0 }}L</h3>
                                            <p>Weekly Average</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="small-box bg-warning">
                                        <div class="inner">
                                            <h3>{{ $milkRecords->where('record_date', '>=', now()->startOfMonth())->sum('total_amount') ?? 0 }}L</h3>
                                            <p>Monthly Total</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="small-box bg-danger">
                                        <div class="inner">
                                            <h3>{{ $milkRecords->max('total_amount') ?? 0 }}L</h3>
                                            <p>Best Day</p>
                                        </div>
                                        <div class="icon">
                                            <i class="fas fa-trophy"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Morning (L)</th>
                                            <th>Afternoon (L)</th>
                                            <th>Evening (L)</th>
                                            <th>Total (L)</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($milkRecords as $record)
                                            <tr>
                                                <td>{{ $record->record_date->format('M d, Y') }}</td>
                                                <td>{{ $record->morning_amount }}</td>
                                                <td>{{ $record->afternoon_amount }}</td>
                                                <td>{{ $record->evening_amount }}</td>
                                                <td><strong>{{ $record->total_amount }}</strong></td>
                                                <td>
                                                    <a href="{{ route('milk-records.records.show', $record->id) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    <i class="fas fa-tint fa-2x mb-2"></i>
                                                    <br>No milk records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                        <!-- Vaccination Tab -->
                        <div class="tab-pane fade" id="vaccination" role="tabpanel" aria-labelledby="vaccination-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-syringe mr-2"></i>Vaccinations</h5>
                                <a href="{{ route('vaccinations.create', ['cow_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus mr-1"></i> Add Vaccination
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Vaccine</th>
                                            <th>Dosage</th>
                                            <th>Next Due Date</th>
                                            <th width="100">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($vaccinations as $vaccination)
                                            <tr>
                                                <td>{{ $vaccination->vaccination_date->format('M d, Y') }}</td>
                                                <td>{{ $vaccination->vaccine_name }}</td>
                                                <td>{{ $vaccination->dosage }}</td>
                                                <td>
                                                    @if($vaccination->next_vaccination_date)
                                                        {{ $vaccination->next_vaccination_date->format('M d, Y') }}
                                                        @if($vaccination->next_vaccination_date->isPast())
                                                            <span class="badge badge-danger">Overdue</span>
                                                        @elseif($vaccination->next_vaccination_date->diffInDays() <= 7)
                                                            <span class="badge badge-warning">Due Soon</span>
                                                        @endif
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('vaccinations.show', $vaccination) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="fas fa-syringe fa-2x mb-2"></i>
                                                    <br>No vaccinations found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if($cow->gender == 'female')
                        <!-- Breeding Tab -->
                        <div class="tab-pane fade" id="breeding" role="tabpanel" aria-labelledby="breeding-tab">
                            <!-- Inseminations -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-venus-mars mr-2"></i>Inseminations</h6>
                                        <a href="{{ route('inseminations.create', ['cow_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Add Insemination
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Sire</th>
                                                    <th>Method</th>
                                                    <th>Status</th>
                                                    <th width="100">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($inseminations as $insemination)
                                                    <tr>
                                                        <td>{{ $insemination->insemination_date->format('M d, Y') }}</td>
                                                        <td>{{ $insemination->sire_id ?? 'N/A' }}</td>
                                                        <td>{{ ucfirst($insemination->method) }}</td>
                                                        <td>
                                                            @if ($insemination->success === true)
                                                                <span class="badge badge-success">Successful</span>
                                                            @elseif ($insemination->success === false)
                                                                <span class="badge badge-danger">Failed</span>
                                                            @else
                                                                <span class="badge badge-warning">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('inseminations.show', $insemination) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4 text-muted">
                                                            <i class="fas fa-venus-mars fa-2x mb-2"></i>
                                                            <br>No inseminations found.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Calvings -->
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><i class="fas fa-baby mr-2"></i>Calvings</h6>
                                        <a href="{{ route('calvings.create', ['dam_id' => $cow->id]) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Add Calving
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Calf Tag ID</th>
                                                    <th>Gender</th>
                                                    <th>Birth Weight</th>
                                                    <th>Status</th>
                                                    <th width="100">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($calvings as $calving)
                                                    <tr>
                                                        <td>{{ $calving->calving_date->format('M d, Y') }}</td>
                                                        <td>{{ $calving->calf_tag_id }}</td>
                                                        <td>{{ ucfirst($calving->calf_gender) }}</td>
                                                        <td>{{ $calving->calf_weight ? $calving->calf_weight . ' kg' : 'N/A' }}</td>
                                                        <td>
                                                            @if ($calving->status == 'alive')
                                                                <span class="badge badge-success">Alive</span>
                                                            @elseif ($calving->status == 'stillborn')
                                                                <span class="badge badge-danger">Stillborn</span>
                                                            @elseif ($calving->status == 'deceased')
                                                                <span class="badge badge-warning">Deceased</span>
                                                            @else
                                                                <span class="badge badge-secondary">{{ ucfirst($calving->status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('calvings.show', $calving) }}" class="btn btn-info btn-sm" data-toggle="tooltip" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4 text-muted">
                                                            <i class="fas fa-baby fa-2x mb-2"></i>
                                                            <br>No calvings found.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('cows.destroy', $cow) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this cow? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Animal
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Animal Photo -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Animal Photo</h3>
                </div>
                <div class="card-body">
                    @if($cow->photo)
                        <div class="text-center">
                            <img src="{{ $cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-camera fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No photo available</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $healthRecords->count() }}</h5>
                                <span class="description-text">HEALTH RECORDS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $weightRecords->count() }}</h5>
                                <span class="description-text">WEIGHT RECORDS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-warning">{{ $vaccinations->count() }}</h5>
                                <span class="description-text">VACCINATIONS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($cow->gender == 'female' && Auth::user()->canAccessMilk())
                                    <h5 class="description-header text-pink">{{ $milkRecords->count() }}</h5>
                                    <span class="description-text">MILK RECORDS</span>
                                @elseif($cow->gender == 'female')
                                    <h5 class="description-header text-info">{{ $calvings->count() ?? 0 }}</h5>
                                    <span class="description-text">CALVINGS</span>
                                @else
                                    <h5 class="description-header text-secondary">{{ $inseminations->count() ?? 0 }}</h5>
                                    <span class="description-text">BREEDING USES</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Animal Value Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-dollar-sign mr-1"></i>
                        Asset Information
                    </h3>
                </div>
                <div class="card-body">
                    @if($cow->purchase_price)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Price:</span>
                        <span class="font-weight-bold">${{ number_format($cow->purchase_price, 2) }}</span>
                    </div>
                    @endif
                    @if($cow->purchase_date)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Purchase Date:</span>
                        <span>{{ $cow->purchase_date->format('M d, Y') }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Days in Herd:</span>
                        <span>{{ $cow->purchase_date ? $cow->purchase_date->diffInDays(now()) : $cow->date_of_birth->diffInDays(now()) }}</span>
                    </div>
                    @if($cow->current_weight)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Current Weight:</span>
                        <span class="font-weight-bold">{{ $cow->current_weight }} kg</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.badge-pink {
    background-color: #ff69b4;
    color: white;
}

.text-pink {
    color: #ff69b4 !important;
}
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>

@if(!empty($weightRecords) && count($weightRecords) > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const weightCtx = document.getElementById('weightHistoryChart');
    if (weightCtx) {
        const weightLabels = JSON.parse(weightCtx.getAttribute('data-labels'));
        const weightValues = JSON.parse(weightCtx.getAttribute('data-values'));
        
        new Chart(weightCtx, {
            type: 'line',
            data: {
                labels: weightLabels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: weightValues,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});
</script>
@endif
@stop
