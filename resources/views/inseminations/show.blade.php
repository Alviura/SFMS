@extends('layouts.dashboard')

@section('title', 'Insemination Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-venus-mars mr-2"></i>Insemination #{{ $insemination->id }} <small class="text-muted">({{ $insemination->insemination_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Breeding record and reproductive management information</p>
        </div>
        <div>
            <a href="{{ route('inseminations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Inseminations
            </a>
            <a href="{{ route('inseminations.edit', $insemination) }}" class="btn btn-primary">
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

    <!-- Insemination Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Insemination Date</span>
                    <span class="info-box-number">{{ $insemination->insemination_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $insemination->insemination_date->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $insemination->status == 'successful' ? 'success' : ($insemination->status == 'failed' ? 'danger' : 'warning') }} elevation-1">
                    <i class="fas fa-{{ $insemination->status == 'successful' ? 'check-circle' : ($insemination->status == 'failed' ? 'times-circle' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($insemination->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $insemination->status == 'successful' ? 'success' : ($insemination->status == 'failed' ? 'danger' : 'warning') }}" style="width: {{ $insemination->status == 'successful' ? '100' : ($insemination->status == 'failed' ? '30' : '60') }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($insemination->status == 'successful')
                            <span class="text-success">
                                <i class="fas fa-check"></i> Confirmed pregnancy
                            </span>
                        @elseif($insemination->status == 'failed')
                            <span class="text-danger">
                                <i class="fas fa-times"></i> Pregnancy failed
                            </span>
                        @else
                            <span class="text-warning">
                                <i class="fas fa-clock"></i> Awaiting confirmation
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Service Cost</span>
                    <span class="info-box-number">${{ number_format($insemination->insemination_cost ?? 0, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Breeding expenses
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Since AI</span>
                    <span class="info-box-number">{{ $insemination->insemination_date->diffInDays() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min($insemination->insemination_date->diffInDays() * 0.36, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($insemination->expected_calving_date)
                            Due {{ $insemination->expected_calving_date->format('M d') }}
                        @else
                            Monitoring progress
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Insemination Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="inseminationTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="breeding-tab" data-toggle="tab" href="#breeding" role="tab" aria-controls="breeding" aria-selected="false">
                                <i class="fas fa-dna mr-1"></i> Breeding Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="timeline-tab" data-toggle="tab" href="#timeline" role="tab" aria-controls="timeline" aria-selected="false">
                                <i class="fas fa-clock mr-1"></i> Timeline
                            </a>
                        </li>
                        @if($insemination->calving)
                        <li class="nav-item">
                            <a class="nav-link" id="outcome-tab" data-toggle="tab" href="#outcome" role="tab" aria-controls="outcome" aria-selected="false">
                                <i class="fas fa-baby mr-1"></i> Outcome
                            </a>
                        </li>
                        @endif
                        @if($insemination->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="inseminationTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $insemination->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Animal</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $insemination->cow) }}" class="text-decoration-none">
                                                        <strong>{{ $insemination->cow->tag_id }}</strong>
                                                        @if($insemination->cow->name)
                                                            - {{ $insemination->cow->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Insemination Date</th>
                                                <td>{{ $insemination->insemination_date->format('F d, Y') }} ({{ $insemination->insemination_date->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if($insemination->status == 'pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($insemination->status == 'successful')
                                                        <span class="badge badge-success">Successful</span>
                                                    @elseif($insemination->status == 'failed')
                                                        <span class="badge badge-danger">Failed</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-md mr-2 text-secondary"></i>Inseminator</th>
                                                <td>{{ $insemination->inseminator ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Cost</th>
                                                <td><strong>${{ number_format($insemination->insemination_cost ?? 0, 2) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $insemination->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $insemination->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $insemination->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Breeding Details Tab -->
                        <div class="tab-pane fade" id="breeding" role="tabpanel" aria-labelledby="breeding-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-dna mr-2"></i>Genetic Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-primary">
                                                <div class="card-header bg-primary text-white">
                                                    <h6 class="mb-0"><i class="fas fa-mars mr-2"></i>Sire Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Bull Name:</th>
                                                            <td>{{ $insemination->bull_name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bull Breed:</th>
                                                            <td>
                                                                @if($insemination->bull_breed)
                                                                    <span class="badge badge-info">{{ $insemination->bull_breed }}</span>
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Semen Type:</th>
                                                            <td><span class="badge badge-secondary">{{ $insemination->semen_type }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Batch Number:</th>
                                                            <td>{{ $insemination->straw_batch_number ?? 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="card border-info">
                                                <div class="card-header bg-info text-white">
                                                    <h6 class="mb-0"><i class="fas fa-venus mr-2"></i>Dam Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Tag ID:</th>
                                                            <td><span class="badge badge-primary">{{ $insemination->cow->tag_id }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Name:</th>
                                                            <td>{{ $insemination->cow->name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Breed:</th>
                                                            <td><span class="badge badge-info">{{ $insemination->cow->breed }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Age:</th>
                                                            <td>{{ $insemination->cow->age }} years</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline Tab -->
                        <div class="tab-pane fade" id="timeline" role="tabpanel" aria-labelledby="timeline-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-clock mr-2"></i>Breeding Timeline</h5>
                                    
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <span class="time"><i class="fas fa-calendar"></i> {{ $insemination->insemination_date->format('M d, Y') }}</span>
                                            <h3 class="timeline-header">
                                                <span class="badge badge-primary">Artificial Insemination</span>
                                            </h3>
                                            <div class="timeline-body">
                                                Insemination performed by {{ $insemination->inseminator ?? 'Unknown' }}
                                                @if($insemination->insemination_cost)
                                                    <br><strong>Cost:</strong> ${{ number_format($insemination->insemination_cost, 2) }}
                                                @endif
                                            </div>
                                        </div>
                                        
                                        @if($insemination->expected_pregnancy_check_date)
                                        <div class="timeline-item">
                                            <span class="time">
                                                <i class="fas fa-calendar-check"></i> {{ $insemination->expected_pregnancy_check_date->format('M d, Y') }}
                                                @if($insemination->expected_pregnancy_check_date->isPast() && $insemination->status == 'pending')
                                                    <span class="badge badge-danger ml-2">Overdue</span>
                                                @elseif($insemination->expected_pregnancy_check_date->diffInDays() <= 3 && $insemination->status == 'pending')
                                                    <span class="badge badge-warning ml-2">Due Soon</span>
                                                @endif
                                            </span>
                                            <h3 class="timeline-header">
                                                <span class="badge badge-warning">Pregnancy Check</span>
                                            </h3>
                                            <div class="timeline-body">
                                                @if($insemination->status == 'pending')
                                                    Scheduled pregnancy confirmation via palpation or ultrasound
                                                @elseif($insemination->status == 'successful')
                                                    <i class="fas fa-check text-success"></i> Pregnancy confirmed
                                                @else
                                                    <i class="fas fa-times text-danger"></i> Pregnancy not detected
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                        
                                        @if($insemination->expected_calving_date)
                                        <div class="timeline-item">
                                            <span class="time"><i class="fas fa-baby"></i> {{ $insemination->expected_calving_date->format('M d, Y') }}</span>
                                            <h3 class="timeline-header">
                                                <span class="badge badge-success">Expected Calving</span>
                                            </h3>
                                            <div class="timeline-body">
                                                Estimated delivery date (280 days from insemination)
                                                @if($insemination->expected_calving_date->isFuture())
                                                    <br><strong>{{ $insemination->expected_calving_date->diffInDays() }} days remaining</strong>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($insemination->calving)
                        <!-- Outcome Tab -->
                        <div class="tab-pane fade" id="outcome" role="tabpanel" aria-labelledby="outcome-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-baby mr-2"></i>Calving Outcome</h5>
                                    
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0">
                                                <i class="fas fa-check-circle mr-2"></i>Successful Birth Record
                                                <a href="{{ route('calvings.show', $insemination->calving) }}" class="btn btn-sm btn-light float-right">
                                                    <i class="fas fa-external-link-alt"></i> View Details
                                                </a>
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Calving ID:</th>
                                                            <td><span class="badge badge-success">#{{ $insemination->calving->id }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Calving Date:</th>
                                                            <td>{{ $insemination->calving->calving_date->format('F d, Y') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Gestation Period:</th>
                                                            <td>{{ $insemination->insemination_date->diffInDays($insemination->calving->calving_date) }} days</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Calf Tag ID:</th>
                                                            <td>{{ $insemination->calving->calf_tag_id ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Calf Gender:</th>
                                                            <td>
                                                                @if($insemination->calving->calf_gender == 'male')
                                                                    <span class="badge badge-primary">Male</span>
                                                                @elseif($insemination->calving->calf_gender == 'female')
                                                                    <span class="badge badge-pink">Female</span>
                                                                @else
                                                                    {{ ucfirst($insemination->calving->calf_gender) }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Birth Weight:</th>
                                                            <td>{{ $insemination->calving->calf_weight ? $insemination->calving->calf_weight . ' kg' : 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($insemination->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Breeding Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $insemination->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('inseminations.destroy', $insemination) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this insemination record? This action cannot be undone.')">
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
                    @if($insemination->cow->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $insemination->cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $insemination->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $insemination->cow->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $insemination->cow->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $insemination->cow->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($insemination->cow->reproductive_status == 'pregnant')
                                        <span class="badge badge-primary">Pregnant</span>
                                    @elseif ($insemination->cow->reproductive_status == 'lactating')
                                        <span class="badge badge-success">Lactating</span>
                                    @elseif ($insemination->cow->reproductive_status == 'open')
                                        <span class="badge badge-info">Open</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($insemination->cow->reproductive_status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $insemination->cow) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Animal Details
                    </a>
                </div>
            </div>

            <!-- Breeding Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Breeding Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">${{ number_format($insemination->insemination_cost ?? 0, 0) }}</h5>
                                <span class="description-text">SERVICE COST</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $insemination->insemination_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $insemination->status == 'successful' ? 'success' : ($insemination->status == 'failed' ? 'danger' : 'warning') }}">
                                    <i class="fas fa-{{ $insemination->status == 'successful' ? 'check' : ($insemination->status == 'failed' ? 'times' : 'clock') }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($insemination->expected_calving_date)
                                    <h5 class="description-header text-{{ $insemination->expected_calving_date->isPast() ? 'danger' : 'success' }}">
                                        {{ abs($insemination->expected_calving_date->diffInDays()) }}
                                    </h5>
                                    <span class="description-text">{{ $insemination->expected_calving_date->isPast() ? 'DAYS OVERDUE' : 'DAYS TO CALVING' }}</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO CALVING DATE</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog mr-1"></i>
                        Technical Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Semen Type:</span>
                        <span class="font-weight-bold">{{ $insemination->semen_type }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Bull Name:</span>
                        <span>{{ $insemination->bull_name ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Bull Breed:</span>
                        <span>{{ $insemination->bull_breed ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Batch Number:</span>
                        <span>{{ $insemination->straw_batch_number ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Inseminator:</span>
                        <span>{{ $insemination->inseminator ?? 'N/A' }}</span>
                    </div>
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

.timeline {
    position: relative;
    margin: 0 0 30px 0;
}

.timeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 4px;
    background: #dee2e6;
    left: 31px;
    margin: 0;
    border-radius: 2px;
}

.timeline-item {
    position: relative;
    margin-bottom: 10px;
}

.timeline-item:before {
    content: '';
    position: absolute;
    left: 25px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #007bff;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #dee2e6;
    z-index: 2;
}

.timeline .time {
    color: #999;
    float: right;
    padding: 10px;
    font-size: 12px;
}

.timeline .timeline-header {
    margin: 0;
    color: #555;
    border-bottom: 1px solid #f4f4f4;
    padding: 5px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 14px;
}

.timeline .timeline-body {
    padding: 10px;
    background: #fff;
    margin-left: 60px;
    background: #f8f9fa;
    border-left: 3px solid #007bff;
    border-radius: 5px;
    position: relative;
}

.timeline .timeline-body > p,
.timeline .timeline-body > ul {
    margin: 0;
}
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
