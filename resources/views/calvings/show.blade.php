@extends('layouts.dashboard')

@section('title', 'Calving Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-baby mr-2"></i>Calving #{{ $calving->id }} <small class="text-muted">({{ $calving->calving_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Birth record and reproductive outcome management information</p>
        </div>
        <div>
            <a href="{{ route('calvings.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Calvings
            </a>
            <a href="{{ route('calvings.edit', $calving) }}" class="btn btn-primary">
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

    <!-- Calving Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calving Date</span>
                    <span class="info-box-number">{{ $calving->calving_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $calving->calving_date->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $calving->calving_status == 'normal' ? 'success' : ($calving->calving_status == 'assisted' ? 'warning' : 'danger') }} elevation-1">
                    <i class="fas fa-{{ $calving->calving_status == 'normal' ? 'check-circle' : ($calving->calving_status == 'assisted' ? 'hand-paper' : 'exclamation-triangle') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calving Status</span>
                    <span class="info-box-number">
                        @if($calving->calving_status == 'normal')
                            Normal
                        @elseif($calving->calving_status == 'assisted')
                            Assisted
                        @else
                            Complicated
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $calving->calving_status == 'normal' ? 'success' : ($calving->calving_status == 'assisted' ? 'warning' : 'danger') }}" style="width: {{ $calving->calving_status == 'normal' ? '100' : ($calving->calving_status == 'assisted' ? '75' : '50') }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($calving->calving_status == 'normal')
                            <span class="text-success">
                                <i class="fas fa-check"></i> Natural birth
                            </span>
                        @elseif($calving->calving_status == 'assisted')
                            <span class="text-warning">
                                <i class="fas fa-hand-paper"></i> Assistance required
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-exclamation-triangle"></i> Complications occurred
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $calving->calf_status == 'alive' ? 'success' : 'danger' }} elevation-1">
                    <i class="fas fa-{{ $calving->calf_status == 'alive' ? 'heart' : 'heart-broken' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calf Status</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $calving->calf_status)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $calving->calf_status == 'alive' ? 'success' : 'danger' }}" style="width: {{ $calving->calf_status == 'alive' ? '100' : '30' }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($calving->calf_status == 'alive')
                            <span class="text-success">
                                <i class="fas fa-check"></i> Healthy birth
                            </span>
                        @else
                            <span class="text-danger">
                                <i class="fas fa-times"></i> Birth complications
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Calf Weight</span>
                    <span class="info-box-number">
                        @if($calving->calf_weight)
                            {{ number_format($calving->calf_weight) }} kg
                        @else
                            N/A
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ $calving->calf_weight ? '100' : '0' }}%"></div>
                    </div>
                    <span class="progress-description">
                        Birth weight recorded
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Calving Information with Tabs -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="calvingTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="dam-tab" data-toggle="tab" href="#dam" role="tab" aria-controls="dam" aria-selected="false">
                                <i class="fas fa-venus mr-1"></i> Dam Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="calf-tab" data-toggle="tab" href="#calf" role="tab" aria-controls="calf" aria-selected="false">
                                <i class="fas fa-baby mr-1"></i> Calf Details
                            </a>
                        </li>
                        @if($calving->insemination)
                        <li class="nav-item">
                            <a class="nav-link" id="breeding-tab" data-toggle="tab" href="#breeding" role="tab" aria-controls="breeding" aria-selected="false">
                                <i class="fas fa-dna mr-1"></i> Breeding Info
                            </a>
                        </li>
                        @endif
                        @if($calving->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="calvingTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Birth Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $calving->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Dam (Mother)</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $calving->dam) }}" class="text-decoration-none">
                                                        <strong>{{ $calving->dam->tag_id }}</strong>
                                                        @if($calving->dam->name)
                                                            - {{ $calving->dam->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Calving Date</th>
                                                <td>{{ $calving->calving_date->format('F d, Y') }} ({{ $calving->calving_date->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Calving Status</th>
                                                <td>
                                                    @if($calving->calving_status == 'normal')
                                                        <span class="badge badge-success">Normal</span>
                                                    @elseif($calving->calving_status == 'assisted')
                                                        <span class="badge badge-warning">Assisted</span>
                                                    @else
                                                        <span class="badge badge-danger">Complicated</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($calving->calving_status != 'normal' && $calving->assisted_by)
                                            <tr>
                                                <th><i class="fas fa-hand-paper mr-2 text-warning"></i>Assisted By</th>
                                                <td>{{ $calving->assisted_by }}</td>
                                            </tr>
                                            @endif
                                            @if($calving->calving_status == 'complicated' && $calving->complications)
                                            <tr>
                                                <th><i class="fas fa-exclamation-triangle mr-2 text-danger"></i>Complications</th>
                                                <td>{{ $calving->complications }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $calving->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $calving->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $calving->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Dam Details Tab -->
                        <div class="tab-pane fade" id="dam" role="tabpanel" aria-labelledby="dam-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-venus mr-2"></i>Dam Information</h5>
                                    
                                    <div class="card border-info">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0"><i class="fas fa-cow mr-2"></i>Mother Cow Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Tag ID:</th>
                                                            <td><span class="badge badge-primary">{{ $calving->dam->tag_id }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Name:</th>
                                                            <td>{{ $calving->dam->name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Breed:</th>
                                                            <td><span class="badge badge-info">{{ $calving->dam->breed }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Age:</th>
                                                            <td>{{ $calving->dam->age }} years</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Weight:</th>
                                                            <td>{{ $calving->dam->weight ? $calving->dam->weight . ' kg' : 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                @if ($calving->dam->status == 'active')
                                                                    <span class="badge badge-success">Active</span>
                                                                @else
                                                                    <span class="badge badge-secondary">{{ ucfirst($calving->dam->status) }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Reproductive Status:</th>
                                                            <td>
                                                                @if ($calving->dam->reproductive_status == 'lactating')
                                                                    <span class="badge badge-success">Lactating</span>
                                                                @else
                                                                    <span class="badge badge-info">{{ ucfirst($calving->dam->reproductive_status) }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <a href="{{ route('cows.show', $calving->dam) }}" class="btn btn-sm btn-info">
                                                                    <i class="fas fa-eye mr-1"></i> View Full Details
                                                                </a>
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

                        <!-- Calf Details Tab -->
                        <div class="tab-pane fade" id="calf" role="tabpanel" aria-labelledby="calf-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-baby mr-2"></i>Calf Information</h5>
                                    
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fas fa-baby mr-2"></i>Newborn Calf Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Tag ID:</th>
                                                            <td>{{ $calving->calf_tag_id ?? 'Not Assigned' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Gender:</th>
                                                            <td>
                                                                @if($calving->calf_gender == 'male')
                                                                    <span class="badge badge-primary">Male</span>
                                                                @elseif($calving->calf_gender == 'female')
                                                                    <span class="badge badge-pink">Female</span>
                                                                @else
                                                                    {{ ucfirst($calving->calf_gender) }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Birth Weight:</th>
                                                            <td>
                                                                @if($calving->calf_weight)
                                                                    <strong>{{ $calving->calf_weight }} kg</strong>
                                                                @else
                                                                    Not recorded
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                @if($calving->calf_status == 'alive')
                                                                    <span class="badge badge-success">Alive</span>
                                                                @elseif($calving->calf_status == 'stillborn')
                                                                    <span class="badge badge-danger">Stillborn</span>
                                                                @elseif($calving->calf_status == 'died_after_birth')
                                                                    <span class="badge badge-warning">Died After Birth</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    @if(isset($calf))
                                                        <div class="alert alert-success">
                                                            <h6><i class="fas fa-check-circle mr-2"></i>Calf Record Available</h6>
                                                            <p>This calf has been registered in the system.</p>
                                                            <a href="{{ route('cows.show', $calf) }}" class="btn btn-sm btn-success">
                                                                <i class="fas fa-eye mr-1"></i> View Calf Record
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="alert alert-info">
                                                            <h6><i class="fas fa-info-circle mr-2"></i>No Calf Record</h6>
                                                            <p>The calf hasn't been registered as a separate animal record yet.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($calving->insemination)
                        <!-- Breeding Info Tab -->
                        <div class="tab-pane fade" id="breeding" role="tabpanel" aria-labelledby="breeding-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-dna mr-2"></i>Related Breeding Information</h5>
                                    
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0">
                                                <i class="fas fa-venus-mars mr-2"></i>Related Insemination Record
                                                <a href="{{ route('inseminations.show', $calving->insemination) }}" class="btn btn-sm btn-light float-right">
                                                    <i class="fas fa-external-link-alt"></i> View Details
                                                </a>
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Insemination ID:</th>
                                                            <td><span class="badge badge-primary">#{{ $calving->insemination->id }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>AI Date:</th>
                                                            <td>{{ $calving->insemination->insemination_date->format('F d, Y') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Gestation Period:</th>
                                                            <td>{{ $calving->insemination->insemination_date->diffInDays($calving->calving_date) }} days</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Bull Name:</th>
                                                            <td>{{ $calving->insemination->bull_name ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bull Breed:</th>
                                                            <td>{{ $calving->insemination->bull_breed ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Semen Type:</th>
                                                            <td>{{ $calving->insemination->semen_type ?? 'N/A' }}</td>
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

                        @if($calving->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Calving Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $calving->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('calvings.destroy', $calving) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this calving record? This action cannot be undone.')">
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
            <!-- Dam Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cow mr-1"></i>
                        Dam Information
                    </h3>
                </div>
                <div class="card-body">
                    @if($calving->dam->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $calving->dam->photo_url }}" alt="Dam Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $calving->dam->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $calving->dam->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $calving->dam->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $calving->dam->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($calving->dam->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif ($calving->dam->status == 'sold')
                                        <span class="badge badge-warning">Sold</span>
                                    @elseif ($calving->dam->status == 'deceased')
                                        <span class="badge badge-danger">Deceased</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($calving->dam->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $calving->dam) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Dam Details
                    </a>
                </div>
            </div>

            <!-- Calving Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Birth Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $calving->calving_date->format('M d') }}</h5>
                                <span class="description-text">BIRTH DATE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $calving->calving_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $calving->calf_status == 'alive' ? 'success' : 'danger' }}">
                                    <i class="fas fa-{{ $calving->calf_status == 'alive' ? 'heart' : 'heart-broken' }}"></i>
                                </h5>
                                <span class="description-text">CALF STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($calving->calf_weight)
                                    <h5 class="description-header text-success">{{ $calving->calf_weight }}</h5>
                                    <span class="description-text">KG BIRTH WEIGHT</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO WEIGHT RECORDED</span>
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
                        <i class="fas fa-baby mr-1"></i>
                        Calf Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tag ID:</span>
                        <span class="font-weight-bold">{{ $calving->calf_tag_id ?? 'Not Assigned' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Gender:</span>
                        <span>
                            @if($calving->calf_gender == 'male')
                                <span class="badge badge-primary">Male</span>
                            @elseif($calving->calf_gender == 'female')
                                <span class="badge badge-pink">Female</span>
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Birth Weight:</span>
                        <span>{{ $calving->calf_weight ? $calving->calf_weight . ' kg' : 'Not recorded' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Calving Status:</span>
                        <span>
                            @if($calving->calving_status == 'normal')
                                <span class="badge badge-success">Normal</span>
                            @elseif($calving->calving_status == 'assisted')
                                <span class="badge badge-warning">Assisted</span>
                            @else
                                <span class="badge badge-danger">Complicated</span>
                            @endif
                        </span>
                    </div>
                    @if($calving->assisted_by)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Assisted By:</span>
                        <span>{{ $calving->assisted_by }}</span>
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
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
