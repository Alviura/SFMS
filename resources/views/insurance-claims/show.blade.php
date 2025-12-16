@extends('layouts.dashboard')

@section('title', 'Insurance Claim Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-medical mr-2"></i>{{ $claim->claim_number ?? 'CLM-2025-842' }} <small class="text-muted">({{ ucwords(str_replace('_', ' ', $claim->claim_type ?? 'livestock_death')) }})</small></h1>
            <p class="text-muted mb-0">Comprehensive insurance claim details and processing status tracking</p>
        </div>
        <div>
            <a href="{{ route('insurance-claims.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Claims
            </a>
            @if(in_array(($claim->status ?? 'under_review'), ['draft', 'filed', 'under_review']))
            <a href="{{ route('insurance-claims.edit', $claim->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Claim
            </a>
            @endif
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

    <!-- Claim Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Claimed Amount</span>
                    <span class="info-box-number">KSh {{ number_format(($claim->claimed_amount ?? 150000) / 1000) }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min((($claim->claimed_amount ?? 150000) / 500000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total claimed
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $claim->status ?? 'under_review';
                    $statusColor = $status == 'settled' ? 'success' : ($status == 'approved' ? 'info' : ($status == 'rejected' ? 'danger' : ($status == 'under_review' ? 'warning' : 'secondary')));
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'settled' ? 'check-circle' : ($status == 'approved' ? 'thumbs-up' : ($status == 'rejected' ? 'times-circle' : 'clock')) }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Claim Status</span>
                    <span class="info-box-number">{{ ucfirst($status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'settled' ? 100 : ($status == 'approved' ? 80 : ($status == 'rejected' ? 0 : 50)) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $settlementAmount = $claim->settlement_amount ?? 0;
                    $settlementColor = $settlementAmount > 0 ? 'success' : 'secondary';
                @endphp
                <span class="info-box-icon bg-{{ $settlementColor }} elevation-1">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Settlement Amount</span>
                    <span class="info-box-number">KSh {{ number_format($settlementAmount) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $settlementColor }}" style="width: {{ $settlementAmount > 0 ? min(($settlementAmount / ($claim->claimed_amount ?? 150000)) * 100, 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $settlementAmount > 0 ? 'Approved amount' : 'Pending approval' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $daysElapsed = $claim->incident_date ? now()->diffInDays($claim->incident_date) : 5;
                    $daysColor = $daysElapsed < 7 ? 'success' : ($daysElapsed < 30 ? 'warning' : 'danger');
                @endphp
                <span class="info-box-icon bg-{{ $daysColor }} elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Elapsed</span>
                    <span class="info-box-number">{{ $daysElapsed }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $daysColor }}" style="width: {{ min(($daysElapsed / 60) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Since incident
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Claim Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="claimTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="incident-tab" data-toggle="tab" href="#incident" role="tab" aria-controls="incident" aria-selected="false">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Incident Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="financial-tab" data-toggle="tab" href="#financial" role="tab" aria-controls="financial" aria-selected="false">
                                <i class="fas fa-dollar-sign mr-1"></i> Financial Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="documents-tab" data-toggle="tab" href="#documents" role="tab" aria-controls="documents" aria-selected="false">
                                <i class="fas fa-paperclip mr-1"></i> Documents
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab" aria-controls="notes" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Notes
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="claimTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Claim Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Claim ID</th>
                                                <td><span class="badge badge-primary">{{ $claim->id ?? '1' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-file-medical mr-2 text-info"></i>Claim Number</th>
                                                <td><strong>{{ $claim->claim_number ?? 'CLM-2025-842' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-success"></i>Claim Type</th>
                                                <td><strong>{{ ucwords(str_replace('_', ' ', $claim->claim_type ?? 'livestock_death')) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Incident Date</th>
                                                <td>{{ $claim->incident_date ? $claim->incident_date->format('F d, Y') : 'September 26, 2025' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-plus mr-2 text-info"></i>Filed Date</th>
                                                <td>{{ $claim->created_at ? $claim->created_at->format('F d, Y') : 'September 27, 2025' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-file-contract mr-2 text-success"></i>Policy Number</th>
                                                <td>
                                                    <a href="{{ route('insurance-policies.show', $claim->policy_id ?? 2) }}" class="text-primary">
                                                        {{ $claim->policy->policy_number ?? 'POL-2023-002' }}
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-building mr-2 text-warning"></i>Insurance Provider</th>
                                                <td>{{ $claim->provider->provider_name ?? 'APA Insurance' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-cow mr-2 text-secondary"></i>Affected Animal</th>
                                                <td>{{ $claim->cow ? $claim->cow->ear_tag_number : 'COW-001' }} ({{ $claim->cow ? $claim->cow->breed : 'Friesian' }})</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $claim->created_at ? $claim->created_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $claim->updated_at ? $claim->updated_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Incident Details Tab -->
                        <div class="tab-pane fade" id="incident" role="tabpanel" aria-labelledby="incident-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-exclamation-triangle mr-2"></i>Incident Details</h5>
                                    
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0 text-dark"><i class="fas fa-info-circle mr-2"></i>Incident Summary</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <strong><i class="fas fa-calendar mr-2 text-primary"></i>Date & Time:</strong><br>
                                                    {{ $claim->incident_date ? $claim->incident_date->format('F d, Y') : 'September 26, 2025' }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong><i class="fas fa-list mr-2 text-success"></i>Type:</strong><br>
                                                    {{ ucwords(str_replace('_', ' ', $claim->claim_type ?? 'livestock_death')) }}
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <strong><i class="fas fa-align-left mr-2 text-info"></i>Description:</strong>
                                            </div>
                                            <div class="bg-light p-3 rounded">
                                                {{ $claim->incident_description ?? 'Cow #COW-001 (Friesian breed) died due to sudden illness. The animal showed signs of distress in the morning and despite immediate veterinary attention, died in the evening. Post-mortem examination suggested acute pneumonia as the cause of death.' }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Livestock Specific Details -->
                                    <div class="table-responsive mt-4">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Animal Details</th>
                                                    <th>Information</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-tag mr-2 text-success"></i>Ear Tag Number</th>
                                                    <td>{{ $claim->cow ? $claim->cow->ear_tag_number : 'COW-001' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-dna mr-2 text-primary"></i>Breed</th>
                                                    <td>{{ $claim->cow ? $claim->cow->breed : 'Friesian' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-info"></i>Age</th>
                                                    <td>{{ $claim->cow && $claim->cow->date_of_birth ? $claim->cow->date_of_birth->diffInYears(now()) . ' years' : '4 years' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-weight mr-2 text-warning"></i>Last Recorded Weight</th>
                                                    <td>{{ $claim->cow ? ($claim->cow->current_weight ?? 450) : 450 }} kg</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-heart mr-2 text-danger"></i>Health Status</th>
                                                    <td><span class="badge badge-{{ ($claim->cow ? ($claim->cow->health_status ?? 'sick') : 'sick') == 'healthy' ? 'success' : 'danger' }}">{{ ucfirst($claim->cow ? ($claim->cow->health_status ?? 'Deceased') : 'Deceased') }}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Details Tab -->
                        <div class="tab-pane fade" id="financial" role="tabpanel" aria-labelledby="financial-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-dollar-sign mr-2"></i>Financial Details</h5>
                                    
                                    <!-- Financial Summary Cards -->
                                    <div class="row mb-4">
                                        <div class="col-md-3">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body text-center">
                                                    <h4>KSh {{ number_format($claim->claimed_amount ?? 150000) }}</h4>
                                                    <p class="mb-0">Claimed Amount</p>
                                                </div>
                                            </div>
                                        </div>
                                        @if($claim->settlement_amount ?? false)
                                        <div class="col-md-3">
                                            <div class="card bg-success text-white">
                                                <div class="card-body text-center">
                                                    <h4>KSh {{ number_format($claim->settlement_amount ?? 0) }}</h4>
                                                    <p class="mb-0">Settlement Amount</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-md-3">
                                            <div class="card bg-warning text-white">
                                                <div class="card-body text-center">
                                                    @php 
                                                        $policyDeductible = $claim->policy->deductible_amount ?? 5000;
                                                    @endphp
                                                    <h4>KSh {{ number_format($policyDeductible) }}</h4>
                                                    <p class="mb-0">Policy Deductible</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card bg-info text-white">
                                                <div class="card-body text-center">
                                                    @php
                                                        $netPayable = ($claim->settlement_amount ?? $claim->claimed_amount ?? 150000) - $policyDeductible;
                                                    @endphp
                                                    <h4>KSh {{ number_format(max($netPayable, 0)) }}</h4>
                                                    <p class="mb-0">Net Payable</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Financial Component</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-file-invoice mr-2 text-primary"></i>Initial Claim Amount</th>
                                                    <td class="font-weight-bold">KSh {{ number_format($claim->claimed_amount ?? 150000) }}</td>
                                                    <td><span class="badge badge-primary">Filed</span></td>
                                                </tr>
                                                @if($claim->settlement_amount ?? false)
                                                <tr>
                                                    <th><i class="fas fa-check-circle mr-2 text-success"></i>Approved Settlement</th>
                                                    <td class="font-weight-bold">KSh {{ number_format($claim->settlement_amount) }}</td>
                                                    <td><span class="badge badge-success">Approved</span></td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th><i class="fas fa-minus-circle mr-2 text-warning"></i>Policy Deductible</th>
                                                    <td class="font-weight-bold">-KSh {{ number_format($policyDeductible) }}</td>
                                                    <td><span class="badge badge-warning">Applied</span></td>
                                                </tr>
                                                <tr class="table-info">
                                                    <th><i class="fas fa-hand-holding-usd mr-2 text-info"></i>Net Amount Payable</th>
                                                    <td class="font-weight-bold">KSh {{ number_format(max($netPayable, 0)) }}</td>
                                                    <td><span class="badge badge-{{ $status == 'settled' ? 'success' : 'secondary' }}">{{ $status == 'settled' ? 'Paid' : 'Pending' }}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents Tab -->
                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-paperclip mr-2"></i>Supporting Documents</h5>
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-upload mr-2"></i>Upload Document
                                        </button>
                                    </div>
                                    
                                    @php
                                        $documents = [
                                            ['name' => 'Death Certificate (Veterinary).pdf', 'type' => 'pdf', 'size' => '2.3 MB', 'date' => '2025-09-26', 'status' => 'verified'],
                                            ['name' => 'Post-Mortem Report.pdf', 'type' => 'pdf', 'size' => '1.8 MB', 'date' => '2025-09-26', 'status' => 'verified'],
                                            ['name' => 'Animal Photos.jpg', 'type' => 'image', 'size' => '4.1 MB', 'date' => '2025-09-26', 'status' => 'pending'],
                                            ['name' => 'Purchase Receipt.pdf', 'type' => 'pdf', 'size' => '756 KB', 'date' => '2023-03-15', 'status' => 'verified']
                                        ];
                                    @endphp

                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Document Name</th>
                                                    <th>Type</th>
                                                    <th>Size</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($documents as $document)
                                                <tr>
                                                    <td>
                                                        @if($document['type'] == 'pdf')
                                                            <i class="fas fa-file-pdf text-danger mr-2"></i>
                                                        @elseif($document['type'] == 'image')
                                                            <i class="fas fa-file-image text-success mr-2"></i>
                                                        @else
                                                            <i class="fas fa-file text-secondary mr-2"></i>
                                                        @endif
                                                        {{ $document['name'] }}
                                                    </td>
                                                    <td><span class="badge badge-secondary">{{ strtoupper($document['type']) }}</span></td>
                                                    <td>{{ $document['size'] }}</td>
                                                    <td>{{ date('M d, Y', strtotime($document['date'])) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $document['status'] == 'verified' ? 'success' : 'warning' }}">
                                                            {{ ucfirst($document['status']) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-info mr-1" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-success" title="Download">
                                                            <i class="fas fa-download"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Additional Information</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Claim Notes & Remarks</h6>
                                        </div>
                                        <div class="card-body">
                                            <div style="white-space: pre-wrap;">{{ $claim->notes ?? 'The animal was healthy and in good condition before the incident. Local veterinarian was contacted immediately upon discovering the animal in distress. Despite best efforts and immediate medical attention, the animal could not be saved. Cause of death has been confirmed as acute pneumonia.' }}</div>
                                        </div>
                                    </div>

                                    @if($claim->insurer_remarks ?? true)
                                    <div class="card border-warning mb-3">
                                        <div class="card-header bg-warning">
                                            <h6 class="mb-0 text-dark"><i class="fas fa-building mr-2"></i>Insurer Remarks</h6>
                                        </div>
                                        <div class="card-body">
                                            {{ $claim->insurer_remarks ?? 'Claim has been reviewed and all required documentation has been provided. Settlement amount approved as per policy terms and conditions.' }}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    @if(in_array($status, ['draft', 'filed', 'under_review']))
                    <a href="{{ route('insurance-claims.edit', $claim->id ?? 1) }}" class="btn btn-primary">
                        <i class="fas fa-edit mr-2"></i> Edit Claim
                    </a>
                    @endif
                    <button type="button" class="btn btn-secondary" onclick="printClaim()">
                        <i class="fas fa-print mr-2"></i> Print Claim
                    </button>
                    @if($status == 'under_review')
                    <form action="{{ route('insurance-claims.destroy', $claim->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to withdraw this insurance claim? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times mr-2"></i> Withdraw Claim
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Claim Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-medical mr-1"></i>
                        Claim Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border border-4 border-primary" style="width: 120px; height: 120px;">
                            <i class="fas fa-file-medical fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $claim->claim_number ?? 'CLM-2025-842' }}</h4>
                    <p class="text-muted">{{ ucwords(str_replace('_', ' ', $claim->claim_type ?? 'livestock_death')) }}</p>
                    <p class="text-muted">Animal: {{ $claim->cow->ear_tag_number ?? 'COW-001' }}</p>
                    <p>
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $claim->id ?? '1' }}</h5>
                                <span class="description-text">CLAIM ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">KSh {{ number_format(($claim->claimed_amount ?? 150000) / 1000) }}K</h5>
                                <span class="description-text">CLAIMED</span>
                            </div>
                        </div>
                    </div>
                    
                    @if(in_array($status, ['draft', 'filed', 'under_review']))
                    <a href="{{ route('insurance-claims.edit', $claim->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Claim
                    </a>
                    @endif
                </div>
            </div>

            <!-- Claim Timeline -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Claim Timeline
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Incident Occurred</div>
                                <div class="timeline-time">{{ $claim->incident_date ? $claim->incident_date->format('M d, Y') : 'Sep 26, 2025' }}</div>
                                <small class="text-muted">Initial incident reported</small>
                            </div>
                        </div>

                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Claim Filed</div>
                                <div class="timeline-time">{{ $claim->created_at ? $claim->created_at->format('M d, Y') : 'Sep 27, 2025' }}</div>
                                <small class="text-muted">Claim submitted to insurer</small>
                            </div>
                        </div>

                        @if(in_array($status, ['under_review', 'approved', 'settled', 'rejected']))
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Under Review</div>
                                <div class="timeline-time">{{ date('M d, Y', strtotime('+1 day', strtotime($claim->created_at ?? '2025-09-27'))) }}</div>
                                <small class="text-muted">Assessment in progress</small>
                            </div>
                        </div>
                        @endif

                        @if(in_array($status, ['approved', 'settled']))
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Claim Approved</div>
                                <div class="timeline-time">{{ $claim->settlement_date ? $claim->settlement_date->format('M d, Y') : date('M d, Y', strtotime('+5 days', strtotime($claim->created_at ?? '2025-09-27'))) }}</div>
                                <small class="text-muted">Settlement approved</small>
                            </div>
                        </div>
                        @endif

                        @if($status == 'settled')
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Payment Issued</div>
                                <div class="timeline-time">{{ date('M d, Y', strtotime('+7 days', strtotime($claim->created_at ?? '2025-09-27'))) }}</div>
                                <small class="text-muted">Settlement paid</small>
                            </div>
                        </div>
                        @endif

                        @if($status == 'rejected')
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Claim Rejected</div>
                                <div class="timeline-time">{{ date('M d, Y', strtotime('+5 days', strtotime($claim->created_at ?? '2025-09-27'))) }}</div>
                                <small class="text-muted">Claim denied</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Related Policy -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract mr-1"></i>
                        Related Policy
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">{{ $claim->policy->policy_number ?? 'POL-2023-002' }}</h5>
                                <span class="description-text">POLICY NUMBER</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">KSh {{ number_format(($claim->policy->coverage_amount ?? 45000) / 1000) }}K</h5>
                                <span class="description-text">COVERAGE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-info">{{ $claim->provider->provider_name ?? 'APA Insurance' }}</h5>
                                <span class="description-text">PROVIDER</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('insurance-policies.show', $claim->policy_id ?? 2) }}" class="btn btn-info btn-block mt-3">
                        <i class="fas fa-eye mr-2"></i> View Policy
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(in_array($status, ['draft', 'filed', 'under_review']))
                        <a href="{{ route('insurance-claims.edit', $claim->id ?? 1) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-2"></i> Edit Claim
                        </a>
                        @endif
                        <button class="btn btn-success btn-block" onclick="downloadClaim()">
                            <i class="fas fa-download mr-2"></i> Download Documents
                        </button>
                        <button class="btn btn-info btn-block" onclick="printClaim()">
                            <i class="fas fa-print mr-2"></i> Print Claim
                        </button>
                        @if($status == 'under_review')
                        <button class="btn btn-warning btn-block" onclick="contactInsurer()">
                            <i class="fas fa-phone mr-2"></i> Contact Insurer
                        </button>
                        @endif
                        <button class="btn btn-secondary btn-block" onclick="shareClaim()">
                            <i class="fas fa-share mr-2"></i> Share Claim
                        </button>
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
.info-box-number {
    font-weight: bold;
}

.description-block {
    text-align: center;
}

.description-header {
    font-size: 1.1rem;
    font-weight: bold;
}

.description-text {
    font-size: 0.8rem;
    color: #6c757d;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}

.btn-block {
    display: block;
    width: 100%;
    margin-bottom: 0.5rem;
}

.timeline {
    position: relative;
    padding-left: 1.5rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    padding-bottom: 1.5rem;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-marker {
    position: absolute;
    left: -1rem;
    top: 0.25rem;
    width: 12px;
    height: 12px;
    background: #dee2e6;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-item.completed .timeline-marker {
    background: #28a745;
}

.timeline-content {
    margin-left: 0.5rem;
}

.timeline-title {
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.timeline-time {
    font-size: 0.875rem;
    color: #6c757d;
}
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function printClaim() {
    window.print();
}

function downloadClaim() {
    // Simulate claim download
    alert('Claim documents download started...');
}

function contactInsurer() {
    const phone = '{{ $claim->provider->phone ?? "+254 20 2730000" }}';
    window.open(`tel:${phone}`, '_self');
}

function shareClaim() {
    if (navigator.share) {
        navigator.share({
            title: 'Insurance Claim - {{ $claim->claim_number ?? "CLM-2025-842" }}',
            text: 'Claim Details for {{ $claim->claim_type ?? "livestock death" }}',
            url: window.location.href
        });
    } else {
        // Fallback - copy URL to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Claim URL copied to clipboard');
        });
    }
}
</script>
@stop
