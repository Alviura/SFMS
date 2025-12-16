@extends('layouts.dashboard')

@section('title', 'Vaccination Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-syringe mr-2"></i>Vaccination #{{ $vaccination->id }} <small class="text-muted">({{ $vaccination->vaccination_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Animal vaccination record and immunization management information</p>
        </div>
        <div>
            <a href="{{ route('vaccinations.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Vaccinations
            </a>
            <a href="{{ route('vaccinations.edit', $vaccination) }}" class="btn btn-primary">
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

    <!-- Vaccination Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vaccination Date</span>
                    <span class="info-box-number">{{ $vaccination->vaccination_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $vaccination->vaccination_date->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vaccine Type</span>
                    <span class="info-box-number">{{ Str::limit($vaccination->vaccine_type, 8) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Immunization applied
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-check"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Next Due</span>
                    <span class="info-box-number">
                        @if($vaccination->next_vaccination_date)
                            {{ $vaccination->next_vaccination_date->format('M d') }}
                        @else
                            N/A
                        @endif
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $vaccination->next_vaccination_date ? ($vaccination->next_vaccination_date->isPast() ? '100' : '70') : '0' }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($vaccination->next_vaccination_date)
                            @if($vaccination->next_vaccination_date->isPast())
                                <span class="text-danger">Overdue</span>
                            @else
                                {{ $vaccination->next_vaccination_date->diffInDays() }} days remaining
                            @endif
                        @else
                            No follow-up scheduled
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-user-md"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Administered By</span>
                    <span class="info-box-number">{{ Str::limit($vaccination->administered_by ?? 'Unknown', 8) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        Veterinary staff
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Vaccination Information with Tabs -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="vaccinationTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="vaccine-tab" data-toggle="tab" href="#vaccine" role="tab" aria-controls="vaccine" aria-selected="false">
                                <i class="fas fa-vial mr-1"></i> Vaccine Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab" aria-controls="schedule" aria-selected="false">
                                <i class="fas fa-calendar mr-1"></i> Schedule
                            </a>
                        </li>
                        @if($vaccination->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="vaccinationTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $vaccination->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Animal</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $vaccination->cow) }}" class="text-decoration-none">
                                                        <strong>{{ $vaccination->cow->tag_id }}</strong>
                                                        @if($vaccination->cow->name)
                                                            - {{ $vaccination->cow->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-syringe mr-2 text-success"></i>Vaccine Type</th>
                                                <td><span class="badge badge-success">{{ $vaccination->vaccine_type }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Vaccination Date</th>
                                                <td>{{ $vaccination->vaccination_date->format('F d, Y') }} ({{ $vaccination->vaccination_date->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tint mr-2 text-info"></i>Dosage</th>
                                                <td><strong>{{ $vaccination->dosage }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-md mr-2 text-warning"></i>Administered By</th>
                                                <td>{{ $vaccination->administered_by ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-map-marker-alt mr-2 text-secondary"></i>Location</th>
                                                <td>{{ $vaccination->location ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user mr-2 text-muted"></i>Recorded By</th>
                                                <td>{{ $vaccination->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $vaccination->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $vaccination->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Vaccine Details Tab -->
                        <div class="tab-pane fade" id="vaccine" role="tabpanel" aria-labelledby="vaccine-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-vial mr-2"></i>Vaccine Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header">
                                                    <h6 class="mb-0"><i class="fas fa-shield-alt mr-2 bg-success"></i>Product Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Vaccine Type:</th>
                                                            <td><span class="badge badge-success">{{ $vaccination->vaccine_type }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Manufacturer:</th>
                                                            <td>{{ $vaccination->manufacturer ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Batch Number:</th>
                                                            <td><span class="badge badge-info">{{ $vaccination->batch_number ?? 'N/A' }}</span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Expiry Date:</th>
                                                            <td>
                                                                @if($vaccination->expiry_date)
                                                                    {{ $vaccination->expiry_date->format('F d, Y') }}
                                                                    @if($vaccination->expiry_date->isPast())
                                                                        <span class="badge badge-danger ml-2">Expired</span>
                                                                    @endif
                                                                @else
                                                                    N/A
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
                                                    <h6 class="mb-0"><i class="fas fa-syringe mr-2 bg-info"></i>Administration Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm mb-0">
                                                        <tr>
                                                            <th>Dosage:</th>
                                                            <td><strong>{{ $vaccination->dosage }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Administration Date:</th>
                                                            <td>{{ $vaccination->vaccination_date->format('F d, Y') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Administered By:</th>
                                                            <td>{{ $vaccination->administered_by ?? 'N/A' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Location:</th>
                                                            <td>{{ $vaccination->location ?? 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Tab -->
                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calendar mr-2"></i>Vaccination Schedule</h5>
                                    
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <span class="time"><i class="fas fa-calendar"></i> {{ $vaccination->vaccination_date->format('M d, Y') }}</span>
                                            <h3 class="timeline-header">
                                                <span class="badge badge-success">Vaccination Administered</span>
                                            </h3>
                                            <div class="timeline-body">
                                                {{ $vaccination->vaccine_type }} vaccine administered by {{ $vaccination->administered_by ?? 'veterinary staff' }}
                                                <br><strong>Dosage:</strong> {{ $vaccination->dosage }}
                                            </div>
                                        </div>
                                        
                                        @if($vaccination->next_vaccination_date)
                                        <div class="timeline-item">
                                            <span class="time">
                                                <i class="fas fa-calendar-check"></i> {{ $vaccination->next_vaccination_date->format('M d, Y') }}
                                                @if($vaccination->next_vaccination_date->isPast())
                                                    <span class="badge badge-danger ml-2">Overdue</span>
                                                @elseif($vaccination->next_vaccination_date->diffInDays() <= 7)
                                                    <span class="badge badge-warning ml-2">Due Soon</span>
                                                @endif
                                            </span>
                                            <h3 class="timeline-header">
                                                <span class="badge badge-warning">Next Vaccination Due</span>
                                            </h3>
                                            <div class="timeline-body">
                                                @if($vaccination->next_vaccination_date->isPast())
                                                    <i class="fas fa-exclamation-triangle text-danger"></i> This vaccination is overdue by {{ abs($vaccination->next_vaccination_date->diffInDays()) }} days
                                                @else
                                                    Next {{ $vaccination->vaccine_type }} vaccination scheduled in {{ $vaccination->next_vaccination_date->diffInDays() }} days
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($vaccination->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Vaccination Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $vaccination->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('vaccinations.destroy', $vaccination) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this vaccination record? This action cannot be undone.')">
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
                    @if($vaccination->cow->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $vaccination->cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $vaccination->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $vaccination->cow->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $vaccination->cow->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $vaccination->cow->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($vaccination->cow->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif ($vaccination->cow->status == 'sold')
                                        <span class="badge badge-warning">Sold</span>
                                    @elseif ($vaccination->cow->status == 'deceased')
                                        <span class="badge badge-danger">Deceased</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($vaccination->cow->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $vaccination->cow) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Animal Details
                    </a>
                </div>
            </div>

            <!-- Vaccination Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Vaccination Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-primary">{{ $vaccination->vaccination_date->format('M d') }}</h5>
                                <span class="description-text">VACCINATION DATE</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $vaccination->vaccination_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">
                                    <i class="fas fa-shield-alt"></i>
                                </h5>
                                <span class="description-text">IMMUNIZED</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($vaccination->next_vaccination_date)
                                    <h5 class="description-header text-{{ $vaccination->next_vaccination_date->isPast() ? 'danger' : 'warning' }}">
                                        {{ abs($vaccination->next_vaccination_date->diffInDays()) }}
                                    </h5>
                                    <span class="description-text">{{ $vaccination->next_vaccination_date->isPast() ? 'DAYS OVERDUE' : 'DAYS TO NEXT' }}</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO FOLLOW-UP</span>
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
                        <i class="fas fa-vial mr-1"></i>
                        Technical Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Vaccine Type:</span>
                        <span class="font-weight-bold">{{ $vaccination->vaccine_type }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Dosage:</span>
                        <span>{{ $vaccination->dosage }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Batch Number:</span>
                        <span>{{ $vaccination->batch_number ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Manufacturer:</span>
                        <span>{{ $vaccination->manufacturer ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Administered By:</span>
                        <span>{{ $vaccination->administered_by ?? 'N/A' }}</span>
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
