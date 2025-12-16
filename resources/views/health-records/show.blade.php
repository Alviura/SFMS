@extends('layouts.dashboard')

@section('title', 'Health Record Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>Health Record #{{ $healthRecord->id }} <small class="text-muted">({{ $healthRecord->record_date->format('M d, Y') }})</small></h1>
            <p class="text-muted mb-0">Detailed health information and treatment records</p>
        </div>
        <div>
            <a href="{{ route('health-records.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Health Records
            </a>
            <a href="{{ route('health-records.edit', $healthRecord) }}" class="btn btn-primary">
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

    <!-- Health Record Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Record Date</span>
                    <span class="info-box-number">{{ $healthRecord->record_date->format('M d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $healthRecord->record_date->diffForHumans() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-{{ $healthRecord->status == 'resolved' ? 'success' : ($healthRecord->status == 'active' ? 'warning' : 'primary') }} elevation-1">
                    <i class="fas fa-{{ $healthRecord->status == 'resolved' ? 'check-circle' : ($healthRecord->status == 'active' ? 'exclamation-circle' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($healthRecord->status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $healthRecord->status == 'resolved' ? 'success' : ($healthRecord->status == 'active' ? 'warning' : 'primary') }}" style="width: {{ $healthRecord->status == 'resolved' ? '100' : ($healthRecord->status == 'active' ? '75' : '50') }}%"></div>
                    </div>
                    <span class="progress-description">
                        @if($healthRecord->status == 'resolved')
                            <span class="text-success">
                                <i class="fas fa-check"></i> Treatment completed
                            </span>
                        @elseif($healthRecord->status == 'active')
                            <span class="text-warning">
                                <i class="fas fa-clock"></i> Under treatment
                            </span>
                        @else
                            <span class="text-primary">
                                <i class="fas fa-hourglass-half"></i> {{ ucfirst($healthRecord->status) }}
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
                    <span class="info-box-text">Treatment Cost</span>
                    <span class="info-box-number">Kes {{ number_format($healthRecord->cost, 2) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        Medical expenses
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-user-md"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Recorded By</span>
                    <span class="info-box-number">{{ Str::limit($healthRecord->user->name, 10) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $healthRecord->user->role ? ucfirst(str_replace('_', ' ', $healthRecord->user->role)) : 'Staff' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Health Record Information with Tabs -->
            <div class="card card-danger card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="healthRecordTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="diagnosis-tab" data-toggle="tab" href="#diagnosis" role="tab" aria-controls="diagnosis" aria-selected="false">
                                <i class="fas fa-stethoscope mr-1"></i> Diagnosis
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="treatment-tab" data-toggle="tab" href="#treatment" role="tab" aria-controls="treatment" aria-selected="false">
                                <i class="fas fa-pills mr-1"></i> Treatment
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="follow-up-tab" data-toggle="tab" href="#follow-up" role="tab" aria-controls="follow-up" aria-selected="false">
                                <i class="fas fa-calendar-check mr-1"></i> Follow-up
                            </a>
                        </li>
                        @if($healthRecord->notes)
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="healthRecordTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Record ID</th>
                                                <td><span class="badge badge-primary">{{ $healthRecord->id }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-info"></i>Animal</th>
                                                <td>
                                                    <a href="{{ route('cows.show', $healthRecord->cow) }}" class="text-decoration-none">
                                                        <strong>{{ $healthRecord->cow->tag_id }}</strong>
                                                        @if($healthRecord->cow->name)
                                                            - {{ $healthRecord->cow->name }}
                                                        @endif
                                                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-success"></i>Record Date</th>
                                                <td>{{ $healthRecord->record_date->format('F d, Y') }} ({{ $healthRecord->record_date->diffForHumans() }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    @if($healthRecord->status == 'active')
                                                        <span class="badge badge-warning">Active</span>
                                                    @elseif($healthRecord->status == 'resolved')
                                                        <span class="badge badge-success">Resolved</span>
                                                    @elseif($healthRecord->status == 'pending')
                                                        <span class="badge badge-info">Pending</span>
                                                    @elseif($healthRecord->status == 'in_progress')
                                                        <span class="badge badge-primary">In Progress</span>
                                                    @elseif($healthRecord->status == 'completed')
                                                        <span class="badge badge-success">Completed</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-user-md mr-2 text-secondary"></i>Recorded By</th>
                                                <td>{{ $healthRecord->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Cost</th>
                                                <td><strong>Kes {{ number_format($healthRecord->cost, 2) }}</strong></td>
                                            </tr>
                                            @if($healthRecord->follow_up_date)
                                            <tr>
                                                <th><i class="fas fa-calendar-check mr-2 text-info"></i>Follow-up Date</th>
                                                <td>
                                                    {{ $healthRecord->follow_up_date->format('F d, Y') }}
                                                    @if($healthRecord->follow_up_date->isPast())
                                                        <span class="badge badge-danger">Overdue</span>
                                                    @elseif($healthRecord->follow_up_date->diffInDays() <= 3)
                                                        <span class="badge badge-warning">Due Soon</span>
                                                    @else
                                                        <span class="badge badge-info">Scheduled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-muted"></i>Created</th>
                                                <td>{{ $healthRecord->created_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-edit mr-2 text-muted"></i>Last Updated</th>
                                                <td>{{ $healthRecord->updated_at->format('F d, Y g:i A') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Diagnosis Tab -->
                        <div class="tab-pane fade" id="diagnosis" role="tabpanel" aria-labelledby="diagnosis-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-stethoscope mr-2"></i>Medical Diagnosis</h5>
                                    
                                    @if($healthRecord->symptoms)
                                    <div class="card bg-light mb-3">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-thermometer-half mr-2 text-warning"></i>Symptoms Observed</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $healthRecord->symptoms }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="card border-primary">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-diagnoses mr-2 text-primary"></i>Primary Diagnosis</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $healthRecord->diagnosis }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Treatment Tab -->
                        <div class="tab-pane fade" id="treatment" role="tabpanel" aria-labelledby="treatment-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-pills mr-2"></i>Treatment Plan</h5>
                                    
                                    <div class="card border-success">
                                        <div class="card-header">
                                            <h6 class="mb-0"><i class="fas fa-procedures mr-2 text-success"></i>Treatment Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $healthRecord->treatment }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="small-box bg-success">
                                                    <div class="inner">
                                                        <h4>Kes {{ number_format($healthRecord->cost, 2) }}</h4>
                                                        <p>Treatment Cost</p>
                                                    </div>
                                                    <div class="icon">
                                                        <i class="fas fa-dollar-sign"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="small-box bg-{{ $healthRecord->status == 'resolved' ? 'success' : 'warning' }}">
                                                    <div class="inner">
                                                        <h4>{{ ucfirst($healthRecord->status) }}</h4>
                                                        <p>Current Status</p>
                                                    </div>
                                                    <div class="icon">
                                                        <i class="fas fa-{{ $healthRecord->status == 'resolved' ? 'check-circle' : 'clock' }}"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Follow-up Tab -->
                        <div class="tab-pane fade" id="follow-up" role="tabpanel" aria-labelledby="follow-up-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-calendar-check mr-2"></i>Follow-up Information</h5>
                                    
                                    @if($healthRecord->follow_up_date)
                                        <div class="card border-info">
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-calendar-alt mr-2 bg-info"></i>Scheduled Follow-up</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <p class="mb-1"><strong>Date:</strong> {{ $healthRecord->follow_up_date->format('F d, Y') }}</p>
                                                        <p class="mb-0"><strong>Days from now:</strong> 
                                                            @if($healthRecord->follow_up_date->isPast())
                                                                <span class="text-danger">{{ abs($healthRecord->follow_up_date->diffInDays()) }} days overdue</span>
                                                            @else
                                                                <span class="text-success">{{ $healthRecord->follow_up_date->diffInDays() }} days remaining</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                    <div>
                                                        @if($healthRecord->follow_up_date->isPast())
                                                            <span class="badge badge-danger badge-lg">Overdue</span>
                                                        @elseif($healthRecord->follow_up_date->diffInDays() <= 3)
                                                            <span class="badge badge-warning badge-lg">Due Soon</span>
                                                        @else
                                                            <span class="badge badge-success badge-lg">Scheduled</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            No follow-up appointment scheduled for this health record.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($healthRecord->notes)
                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Notes</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0"><i class="fas fa-file-alt mr-2"></i>Veterinary Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $healthRecord->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('health-records.destroy', $healthRecord) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this health record? This action cannot be undone.')">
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
            <!-- Health Record Image -->
            @if($healthRecord->image_path)
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">Medical Image</h3>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ asset('storage/' . $healthRecord->image_path) }}" alt="Health Record Image" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                </div>
            </div>
            @endif

            <!-- Animal Information -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cow mr-1"></i>
                        Animal Information
                    </h3>
                </div>
                <div class="card-body">
                    @if($healthRecord->cow->photo)
                    <div class="text-center mb-3">
                        <img src="{{ $healthRecord->cow->photo_url }}" alt="Animal Photo" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    @endif
                    
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>Tag ID:</th>
                                <td><span class="badge badge-primary">{{ $healthRecord->cow->tag_id }}</span></td>
                            </tr>
                            <tr>
                                <th>Name:</th>
                                <td>{{ $healthRecord->cow->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Breed:</th>
                                <td><span class="badge badge-info">{{ $healthRecord->cow->breed }}</span></td>
                            </tr>
                            <tr>
                                <th>Gender:</th>
                                <td>
                                    @if($healthRecord->cow->gender == 'male')
                                        <span class="badge badge-primary">Male</span>
                                    @else
                                        <span class="badge badge-pink">Female</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Age:</th>
                                <td>{{ $healthRecord->cow->age }} years</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    @if ($healthRecord->cow->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif ($healthRecord->cow->status == 'sold')
                                        <span class="badge badge-warning">Sold</span>
                                    @elseif ($healthRecord->cow->status == 'deceased')
                                        <span class="badge badge-danger">Deceased</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($healthRecord->cow->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <a href="{{ route('cows.show', $healthRecord->cow) }}" class="btn btn-info btn-block">
                        <i class="fas fa-eye mr-2"></i> View Animal Details
                    </a>
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Treatment Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">Kes {{ number_format($healthRecord->cost, 0) }}</h5>
                                <span class="description-text">TREATMENT COST</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $healthRecord->record_date->diffInDays() }}</h5>
                                <span class="description-text">DAYS AGO</span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header text-{{ $healthRecord->status == 'resolved' ? 'success' : 'warning' }}">
                                    <i class="fas fa-{{ $healthRecord->status == 'resolved' ? 'check' : 'clock' }}"></i>
                                </h5>
                                <span class="description-text">STATUS</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                @if($healthRecord->follow_up_date)
                                    <h5 class="description-header text-{{ $healthRecord->follow_up_date->isPast() ? 'danger' : 'success' }}">
                                        {{ abs($healthRecord->follow_up_date->diffInDays()) }}
                                    </h5>
                                    <span class="description-text">FOLLOW-UP {{ $healthRecord->follow_up_date->isPast() ? 'OVERDUE' : 'DAYS' }}</span>
                                @else
                                    <h5 class="description-header text-muted">N/A</h5>
                                    <span class="description-text">NO FOLLOW-UP</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Veterinary Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-md mr-1"></i>
                        Veterinary Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Recorded By:</span>
                        <span class="font-weight-bold">{{ $healthRecord->user->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Role:</span>
                        <span>{{ $healthRecord->user->role ? ucfirst(str_replace('_', ' ', $healthRecord->user->role)) : 'Staff' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Record Date:</span>
                        <span>{{ $healthRecord->record_date->format('M d, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Last Updated:</span>
                        <span>{{ $healthRecord->updated_at->format('M d, Y') }}</span>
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

.badge-lg {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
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
