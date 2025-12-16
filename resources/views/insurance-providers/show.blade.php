@extends('layouts.dashboard')

@section('title', 'Insurance Provider Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shield-alt mr-2"></i>{{ $insuranceProvider->name ?? 'SafeGuard Insurance' }} <small class="text-muted">({{ $insuranceProvider->license_number ?? 'INS-2023-001' }})</small></h1>
            <p class="text-muted mb-0">Comprehensive insurance provider information, policies and financial tracking</p>
        </div>
        <div>
            <a href="{{ route('insurance-providers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Providers
            </a>
            <a href="{{ route('insurance-providers.edit', $insuranceProvider->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Provider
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

    <!-- Provider Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-calendar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Years Active</span>
                    <span class="info-box-number">{{ $insuranceProvider->established_year ? date('Y') - $insuranceProvider->established_year : 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min(((date('Y') - ($insuranceProvider->established_year ?? date('Y'))) / 50) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        {{ $insuranceProvider->established_year ? 'years established' : 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $insuranceProvider->status ?? 'active';
                    $statusColor = $status == 'active' ? 'success' : ($status == 'suspended' ? 'warning' : 'danger');
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'active' ? 'check-circle' : 'times-circle' }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status</span>
                    <span class="info-box-number">{{ ucfirst($status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'active' ? 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Capital Amount</span>
                    <span class="info-box-number">{{ $insuranceProvider->capital_amount ? number_format($insuranceProvider->capital_amount / 1000000, 1) : '0' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: {{ min((($insuranceProvider->capital_amount ?? 0) / 10000000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        USD
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $rating = $insuranceProvider->rating ?? 'AA';
                    $ratingColor = in_array($rating, ['AAA', 'AA']) ? 'success' : (in_array($rating, ['A', 'BBB']) ? 'info' : 'warning');
                @endphp
                <span class="info-box-icon bg-{{ $ratingColor }} elevation-1">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Financial Rating</span>
                    <span class="info-box-number">{{ $rating }}</span>
                    <div class="progress">
                        @php
                            $ratingValues = ['AAA' => 100, 'AA' => 90, 'A' => 80, 'BBB' => 70, 'BB' => 60, 'B' => 50];
                            $ratingPercent = $ratingValues[$rating] ?? 0;
                        @endphp
                        <div class="progress-bar bg-{{ $ratingColor }}" style="width: {{ $ratingPercent }}%"></div>
                    </div>
                    <span class="progress-description">
                        Credit rating
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Provider Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="providerTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">
                                <i class="fas fa-address-book mr-1"></i> Contact Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="coverage-tab" data-toggle="tab" href="#coverage" role="tab" aria-controls="coverage" aria-selected="false">
                                <i class="fas fa-shield-alt mr-1"></i> Coverage Areas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="policies-tab" data-toggle="tab" href="#policies" role="tab" aria-controls="policies" aria-selected="false">
                                <i class="fas fa-file-contract mr-1"></i> Active Policies
                            </a>
                        </li>
                        @if($insuranceProvider->description ?? false)
                        <li class="nav-item">
                            <a class="nav-link" id="description-tab" data-toggle="tab" href="#description" role="tab" aria-controls="description" aria-selected="false">
                                <i class="fas fa-sticky-note mr-1"></i> Description
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="providerTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Provider Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Provider ID</th>
                                                <td><span class="badge badge-primary">{{ $insuranceProvider->id ?? '1' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-id-card mr-2 text-info"></i>License Number</th>
                                                <td><strong>{{ $insuranceProvider->license_number ?? 'INS-2023-001' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-building mr-2 text-success"></i>Provider Type</th>
                                                <td><strong>{{ ucfirst(str_replace('_', ' ', $insuranceProvider->type ?? 'agricultural')) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-star mr-2 text-primary"></i>Financial Rating</th>
                                                <td>
                                                    <span class="badge badge-{{ $ratingColor }}">{{ $rating }}</span>
                                                    <small class="text-muted ml-2">
                                                        @switch($rating)
                                                            @case('AAA') (Excellent) @break
                                                            @case('AA') (Very Good) @break
                                                            @case('A') (Good) @break
                                                            @case('BBB') (Fair) @break
                                                            @case('BB') (Marginal) @break
                                                            @case('B') (Weak) @break
                                                            @default (Not Rated)
                                                        @endswitch
                                                    </small>
                                                </td>
                                            </tr>
                                            @if($insuranceProvider->established_year ?? false)
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Established</th>
                                                <td>{{ $insuranceProvider->established_year }}</td>
                                            </tr>
                                            @endif
                                            @if($insuranceProvider->capital_amount ?? false)
                                            <tr>
                                                <th><i class="fas fa-dollar-sign mr-2 text-success"></i>Capital Amount</th>
                                                <td>${{ number_format($insuranceProvider->capital_amount) }}</td>
                                            </tr>
                                            @endif
                                            @if($insuranceProvider->min_premium ?? false)
                                            <tr>
                                                <th><i class="fas fa-coins mr-2 text-info"></i>Minimum Premium</th>
                                                <td>${{ number_format($insuranceProvider->min_premium, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($insuranceProvider->max_coverage ?? false)
                                            <tr>
                                                <th><i class="fas fa-shield-alt mr-2 text-success"></i>Maximum Coverage</th>
                                                <td>${{ number_format($insuranceProvider->max_coverage) }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Registered</th>
                                                <td>{{ $insuranceProvider->created_at ? $insuranceProvider->created_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $insuranceProvider->updated_at ? $insuranceProvider->updated_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Tab -->
                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-address-book mr-2"></i>Contact Details</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Contact Type</th>
                                                    <th>Details</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-envelope mr-2 text-primary"></i>Email</th>
                                                    <td>{{ $insuranceProvider->email ?? 'contact@safeguardins.com' }}</td>
                                                    <td>
                                                        <a href="mailto:{{ $insuranceProvider->email ?? 'contact@safeguardins.com' }}" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-envelope"></i> Send Email
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                    <td>{{ $insuranceProvider->phone ?? '+1 (555) 123-4567' }}</td>
                                                    <td>
                                                        <a href="tel:{{ $insuranceProvider->phone ?? '+1 (555) 123-4567' }}" class="btn btn-sm btn-success">
                                                            <i class="fas fa-phone"></i> Call
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-globe mr-2 text-info"></i>Website</th>
                                                    <td>{{ $insuranceProvider->website ?? 'www.safeguardins.com' }}</td>
                                                    <td>
                                                        <a href="{{ $insuranceProvider->website ?? 'https://www.safeguardins.com' }}" target="_blank" class="btn btn-sm btn-info">
                                                            <i class="fas fa-external-link-alt"></i> Visit
                                                        </a>
                                                    </td>
                                                </tr>
                                                @if($insuranceProvider->fax ?? false)
                                                <tr>
                                                    <th><i class="fas fa-fax mr-2 text-secondary"></i>Fax</th>
                                                    <td>{{ $insuranceProvider->fax }}</td>
                                                    <td>-</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    @if($insuranceProvider->address ?? false)
                                    <div class="card border-info mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-map-marker-alt mr-2"></i>Address Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-12">
                                                    <p class="mb-0">{{ $insuranceProvider->address ?? '123 Insurance Plaza, Suite 400, Business District, City, State 12345' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Coverage Areas Tab -->
                        <div class="tab-pane fade" id="coverage" role="tabpanel" aria-labelledby="coverage-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-shield-alt mr-2"></i>Coverage Areas & Services</h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Coverage Area</th>
                                                    <th>Status</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $coverageAreas = $insuranceProvider->coverage_areas ?? ['livestock', 'crops', 'equipment'];
                                                    if (is_string($coverageAreas)) {
                                                        $coverageAreas = json_decode($coverageAreas, true) ?? [];
                                                    }
                                                    $descriptions = [
                                                        'livestock' => 'Comprehensive livestock insurance coverage',
                                                        'crops' => 'Agricultural crop protection and yield insurance',
                                                        'equipment' => 'Farm equipment and machinery coverage',
                                                        'property' => 'Farm property and building insurance',
                                                        'liability' => 'General farm liability protection'
                                                    ];
                                                @endphp
                                                @forelse($coverageAreas as $area)
                                                <tr>
                                                    <th><i class="fas fa-check-circle text-success mr-2"></i>{{ ucfirst(str_replace('_', ' ', $area)) }}</th>
                                                    <td><span class="badge badge-success">Available</span></td>
                                                    <td>{{ $descriptions[$area] ?? 'Specialized insurance coverage' }}</td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="3" class="text-center">No coverage areas specified</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Active Policies Tab -->
                        <div class="tab-pane fade" id="policies" role="tabpanel" aria-labelledby="policies-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-file-contract mr-2"></i>Active Policies</h5>
                                        <a href="{{ route('insurance-policies.create', ['provider_id' => $insuranceProvider->id ?? 1]) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>New Policy
                                        </a>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Policy Number</th>
                                                    <th>Type</th>
                                                    <th>Coverage</th>
                                                    <th>Premium</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($insuranceProvider->insurancePolicies ?? [] as $policy)
                                                <tr>
                                                    <td>
                                                        <div class="font-weight-bold">{{ $policy->policy_number ?? 'POL-2023-001' }}</div>
                                                        <small class="text-muted">{{ $policy->created_at ? $policy->created_at->format('M d, Y') : date('M d, Y') }}</small>
                                                    </td>
                                                    <td>{{ ucfirst(str_replace('_', ' ', $policy->type ?? 'livestock')) }}</td>
                                                    <td class="font-weight-bold text-primary">${{ number_format($policy->coverage_amount ?? 50000) }}</td>
                                                    <td>${{ number_format($policy->premium_amount ?? 1250, 2) }}</td>
                                                    <td>
                                                        @php $policyStatus = $policy->status ?? 'active'; @endphp
                                                        <span class="badge badge-{{ $policyStatus == 'active' ? 'success' : ($policyStatus == 'expired' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($policyStatus) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('insurance-policies.show', $policy->id ?? 1) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('insurance-policies.edit', $policy->id ?? 1) }}" class="btn btn-sm btn-outline-secondary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="fas fa-file-contract fa-2x mb-3 d-block"></i>
                                                            <p>No active policies with this provider.</p>
                                                            <a href="{{ route('insurance-policies.create', ['provider_id' => $insuranceProvider->id ?? 1]) }}" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-plus"></i> Create First Policy
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($insuranceProvider->description ?? false)
                        <!-- Description Tab -->
                        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-sticky-note mr-2"></i>Provider Description</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Additional Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0" style="white-space: pre-wrap;">{{ $insuranceProvider->description ?? 'Leading agricultural insurance provider offering comprehensive coverage for farms, livestock, and equipment.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('insurance-providers.destroy', $insuranceProvider->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this insurance provider? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i> Delete Provider
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Provider Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Provider Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($insuranceProvider->logo ?? false)
                            <img src="{{ asset('storage/logos/' . $insuranceProvider->logo) }}" class="rounded-circle border border-4 border-primary" style="width: 120px; height: 120px; object-fit: cover;" alt="Provider Logo">
                        @else
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border border-4 border-primary" style="width: 120px; height: 120px;">
                                <i class="fas fa-building fa-4x text-primary"></i>
                            </div>
                        @endif
                    </div>
                    
                    <h4>{{ $insuranceProvider->name ?? 'SafeGuard Insurance' }}</h4>
                    <p class="text-muted">{{ $insuranceProvider->license_number ?? 'INS-2023-001' }}</p>
                    <p class="text-muted">{{ $insuranceProvider->type ? ucfirst(str_replace('_', ' ', $insuranceProvider->type)) : 'Agricultural Insurance' }}</p>
                    <p>
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $insuranceProvider->id ?? '1' }}</h5>
                                <span class="description-text">PROVIDER ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">{{ $rating }}</h5>
                                <span class="description-text">RATING</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('insurance-providers.edit', $insuranceProvider->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Provider
                    </a>
                </div>
            </div>

            <!-- Provider Summary -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info mr-1"></i>
                        Provider Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Provider Type:</span>
                        <span class="font-weight-bold">{{ ucfirst(str_replace('_', ' ', $insuranceProvider->type ?? 'agricultural')) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Financial Rating:</span>
                        <span>
                            <span class="badge badge-{{ $ratingColor }}">{{ $rating }}</span>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span>
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                        </span>
                    </div>
                    @if($insuranceProvider->established_year ?? false)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Established:</span>
                        <span>{{ $insuranceProvider->established_year }}</span>
                    </div>
                    @endif
                    @if($insuranceProvider->capital_amount ?? false)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Capital Amount:</span>
                        <span class="text-info font-weight-bold">${{ number_format($insuranceProvider->capital_amount / 1000000, 1) }}M</span>
                    </div>
                    @endif
                    @if($insuranceProvider->min_premium ?? false)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Min Premium:</span>
                        <span>${{ number_format($insuranceProvider->min_premium, 2) }}</span>
                    </div>
                    @endif
                    @if($insuranceProvider->max_coverage ?? false)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Max Coverage:</span>
                        <span class="text-primary font-weight-bold">${{ number_format($insuranceProvider->max_coverage) }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span>Active Policies:</span>
                        <span class="text-success font-weight-bold">{{ count($insuranceProvider->insurancePolicies ?? []) }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('insurance-policies.create', ['provider_id' => $insuranceProvider->id ?? 1]) }}" class="btn btn-info btn-block">
                            <i class="fas fa-file-contract mr-2"></i> Create Policy
                        </a>
                        <a href="{{ route('insurance-claims.create', ['provider_id' => $insuranceProvider->id ?? 1]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-clipboard-list mr-2"></i> File Claim
                        </a>
                        <a href="mailto:{{ $insuranceProvider->email ?? 'contact@safeguardins.com' }}" class="btn btn-primary btn-block">
                            <i class="fas fa-envelope mr-2"></i> Send Email
                        </a>
                        <a href="tel:{{ $insuranceProvider->phone ?? '+1 (555) 123-4567' }}" class="btn btn-success btn-block">
                            <i class="fas fa-phone mr-2"></i> Call Provider
                        </a>
                        <button class="btn btn-secondary btn-block" onclick="printProviderInfo()">
                            <i class="fas fa-print mr-2"></i> Print Details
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
</style>
@stop

@section('js')
<script>
// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});

function printProviderInfo() {
    window.print();
}
</script>
@stop
