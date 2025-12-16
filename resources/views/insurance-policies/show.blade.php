@extends('layouts.dashboard')

@section('title', 'Insurance Policy Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-contract mr-2"></i>{{ $policy->policy_number ?? 'POL-2023-001' }} <small class="text-muted">({{ ucwords(str_replace('_', ' ', $policy->policy_type ?? 'Livestock Insurance')) }})</small></h1>
            <p class="text-muted mb-0">Comprehensive insurance policy coverage details and financial tracking</p>
        </div>
        <div>
            <a href="{{ route('insurance-policies.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Policies
            </a>
            <a href="{{ route('insurance-policies.edit', $policy->id ?? 1) }}" class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Policy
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

    <!-- Policy Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Coverage Amount</span>
                    <span class="info-box-number">${{ number_format(($policy->coverage_amount ?? 45000) / 1000) }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: {{ min((($policy->coverage_amount ?? 45000) / 100000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Total coverage
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $status = $policy->status ?? 'active';
                    $statusColor = $status == 'active' ? 'success' : ($status == 'expired' ? 'danger' : ($status == 'pending' ? 'warning' : 'secondary'));
                @endphp
                <span class="info-box-icon bg-{{ $statusColor }} elevation-1">
                    <i class="fas fa-{{ $status == 'active' ? 'check-circle' : ($status == 'expired' ? 'times-circle' : 'clock') }}"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Policy Status</span>
                    <span class="info-box-number">{{ ucfirst($status) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $statusColor }}" style="width: {{ $status == 'active' ? 100 : ($status == 'expired' ? 0 : 50) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Current status
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Annual Premium</span>
                    <span class="info-box-number">${{ number_format($policy->premium_amount ?? 2250) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min((($policy->premium_amount ?? 2250) / 5000) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Yearly payment
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                @php 
                    $daysLeft = $policy->end_date ? now()->diffInDays($policy->end_date, false) : 30;
                    $daysColor = $daysLeft > 90 ? 'success' : ($daysLeft > 30 ? 'warning' : 'danger');
                @endphp
                <span class="info-box-icon bg-{{ $daysColor }} elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Days Remaining</span>
                    <span class="info-box-number">{{ max($daysLeft, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-{{ $daysColor }}" style="width: {{ min(($daysLeft / 365) * 100, 100) }}%"></div>
                    </div>
                    <span class="progress-description">
                        Until expiry
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Policy Information with Tabs -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="policyTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                <i class="fas fa-info-circle mr-1"></i> Overview
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="coverage-tab" data-toggle="tab" href="#coverage" role="tab" aria-controls="coverage" aria-selected="false">
                                <i class="fas fa-shield-alt mr-1"></i> Coverage Details
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="provider-tab" data-toggle="tab" href="#provider" role="tab" aria-controls="provider" aria-selected="false">
                                <i class="fas fa-building mr-1"></i> Provider Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payments-tab" data-toggle="tab" href="#payments" role="tab" aria-controls="payments" aria-selected="false">
                                <i class="fas fa-credit-card mr-1"></i> Payments
                            </a>
                        </li>
                        @if($policy->terms_conditions ?? true)
                        <li class="nav-item">
                            <a class="nav-link" id="terms-tab" data-toggle="tab" href="#terms" role="tab" aria-controls="terms" aria-selected="false">
                                <i class="fas fa-file-contract mr-1"></i> Terms
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="policyTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-info-circle mr-2"></i>Policy Information</h5>
                                    <table class="table table-hover">
                                        <tbody>
                                            <tr>
                                                <th style="width: 25%"><i class="fas fa-hashtag mr-2 text-primary"></i>Policy ID</th>
                                                <td><span class="badge badge-primary">{{ $policy->id ?? '1' }}</span></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-file-contract mr-2 text-info"></i>Policy Number</th>
                                                <td><strong>{{ $policy->policy_number ?? 'POL-2023-001' }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-tag mr-2 text-success"></i>Policy Type</th>
                                                <td><strong>{{ ucwords(str_replace('_', ' ', $policy->policy_type ?? 'livestock')) }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-flag mr-2 text-warning"></i>Status</th>
                                                <td>
                                                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Start Date</th>
                                                <td>{{ $policy->start_date ? $policy->start_date->format('F d, Y') : 'January 15, 2023' }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-danger"></i>End Date</th>
                                                <td>{{ $policy->end_date ? $policy->end_date->format('F d, Y') : 'December 15, 2023' }}</td>
                                            </tr>
                                            @if($policy->policy_title ?? false)
                                            <tr>
                                                <th><i class="fas fa-heading mr-2 text-info"></i>Policy Title</th>
                                                <td>{{ $policy->policy_title ?? 'Dairy Cattle Insurance Coverage' }}</td>
                                            </tr>
                                            @endif
                                            @if($policy->payment_frequency ?? false)
                                            <tr>
                                                <th><i class="fas fa-clock mr-2 text-success"></i>Payment Frequency</th>
                                                <td>{{ ucwords(str_replace('_', ' ', $policy->payment_frequency ?? 'annual')) }}</td>
                                            </tr>
                                            @endif
                                            @if($policy->auto_renewal ?? true)
                                            <tr>
                                                <th><i class="fas fa-sync-alt mr-2 text-warning"></i>Auto Renewal</th>
                                                <td>
                                                    @if($policy->auto_renewal ?? true)
                                                        <span class="badge badge-success">Enabled</span>
                                                    @else
                                                        <span class="badge badge-secondary">Disabled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th><i class="fas fa-calendar mr-2 text-primary"></i>Created</th>
                                                <td>{{ $policy->created_at ? $policy->created_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th><i class="fas fa-calendar-alt mr-2 text-info"></i>Last Updated</th>
                                                <td>{{ $policy->updated_at ? $policy->updated_at->format('F d, Y') : date('F d, Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Coverage Details Tab -->
                        <div class="tab-pane fade" id="coverage" role="tabpanel" aria-labelledby="coverage-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-shield-alt mr-2"></i>Coverage & Financial Details</h5>
                                    
                                    <!-- Financial Summary -->
                                    <div class="row mb-4">
                                        <div class="col-md-3">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body text-center">
                                                    <h4>${{ number_format($policy->coverage_amount ?? 45000) }}</h4>
                                                    <p class="mb-0">Total Coverage</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card bg-success text-white">
                                                <div class="card-body text-center">
                                                    <h4>${{ number_format($policy->premium_amount ?? 2250) }}</h4>
                                                    <p class="mb-0">Annual Premium</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card bg-warning text-white">
                                                <div class="card-body text-center">
                                                    <h4>${{ number_format($policy->deductible_amount ?? 500) }}</h4>
                                                    <p class="mb-0">Deductible</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card bg-info text-white">
                                                <div class="card-body text-center">
                                                    @php
                                                        $coverage = $policy->coverage_amount ?? 45000;
                                                        $premium = $policy->premium_amount ?? 2250;
                                                        $premiumRate = $coverage > 0 ? ($premium / $coverage) * 100 : 0;
                                                    @endphp
                                                    <h4>{{ number_format($premiumRate, 1) }}%</h4>
                                                    <p class="mb-0">Premium Rate</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if(($policy->policy_type ?? 'livestock') == 'livestock')
                                    <!-- Livestock Specific Details -->
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Coverage Item</th>
                                                    <th>Details</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-cow mr-2 text-success"></i>Number of Animals</th>
                                                    <td>{{ ucfirst($policy->animal_type ?? 'cattle') }}</td>
                                                    <td><strong>{{ $policy->number_of_animals ?? 25 }} head</strong></td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-dollar-sign mr-2 text-primary"></i>Value per Animal</th>
                                                    <td>Individual coverage amount</td>
                                                    <td><strong>${{ number_format($policy->value_per_animal ?? 1800) }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar mr-2 text-info"></i>Age Range</th>
                                                    <td>Covered livestock age</td>
                                                    <td>{{ $policy->age_range ?? '2-5 years' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calculator mr-2 text-warning"></i>Total Value</th>
                                                    <td>Combined coverage amount</td>
                                                    <td><strong>${{ number_format(($policy->number_of_animals ?? 25) * ($policy->value_per_animal ?? 1800)) }}</strong></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <h6 class="mt-4 mb-3">Coverage Breakdown</h6>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Coverage Type</th>
                                                    <th>Coverage Limit</th>
                                                    <th>Deductible</th>
                                                    <th>Premium Portion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $totalValue = ($policy->number_of_animals ?? 25) * ($policy->value_per_animal ?? 1800);
                                                    $basePremium = $policy->premium_amount ?? 2250;
                                                    $baseDeductible = $policy->deductible_amount ?? 500;
                                                @endphp
                                                <tr>
                                                    <td><i class="fas fa-heartbeat mr-2 text-danger"></i>Mortality Coverage</td>
                                                    <td class="font-weight-bold">${{ number_format($totalValue * 0.8) }}</td>
                                                    <td>${{ number_format($baseDeductible * 0.6) }}</td>
                                                    <td>${{ number_format($basePremium * 0.6) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><i class="fas fa-fire mr-2 text-warning"></i>Theft & Fire</td>
                                                    <td class="font-weight-bold">${{ number_format($totalValue * 0.9) }}</td>
                                                    <td>${{ number_format($baseDeductible * 0.3) }}</td>
                                                    <td>${{ number_format($basePremium * 0.3) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><i class="fas fa-virus mr-2 text-info"></i>Disease Coverage</td>
                                                    <td class="font-weight-bold">${{ number_format($totalValue * 0.7) }}</td>
                                                    <td>${{ number_format($baseDeductible * 0.1) }}</td>
                                                    <td>${{ number_format($basePremium * 0.1) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Provider Info Tab -->
                        <div class="tab-pane fade" id="provider" role="tabpanel" aria-labelledby="provider-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-building mr-2"></i>Insurance Provider Details</h5>
                                    
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h4>{{ $policy->provider->name ?? 'AXA Insurance Kenya' }}</h4>
                                                    <p class="text-muted mb-3">Leading agricultural insurance provider with comprehensive farm coverage solutions.</p>
                                                    
                                                    <div class="table-responsive">
                                                        <table class="table table-hover">
                                                            <tbody>
                                                                <tr>
                                                                    <th><i class="fas fa-envelope mr-2 text-primary"></i>Email</th>
                                                                    <td>{{ $policy->provider->email ?? 'info@axa.co.ke' }}</td>
                                                                    <td>
                                                                        <a href="mailto:{{ $policy->provider->email ?? 'info@axa.co.ke' }}" class="btn btn-sm btn-primary">
                                                                            <i class="fas fa-envelope"></i> Email
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th><i class="fas fa-phone mr-2 text-success"></i>Phone</th>
                                                                    <td>{{ $policy->provider->phone ?? '+254 20 2730000' }}</td>
                                                                    <td>
                                                                        <a href="tel:{{ $policy->provider->phone ?? '+254 20 2730000' }}" class="btn btn-sm btn-success">
                                                                            <i class="fas fa-phone"></i> Call
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th><i class="fas fa-globe mr-2 text-info"></i>Website</th>
                                                                    <td>{{ $policy->provider->website ?? 'www.axa.co.ke' }}</td>
                                                                    <td>
                                                                        <a href="{{ $policy->provider->website ?? 'https://www.axa.co.ke' }}" target="_blank" class="btn btn-sm btn-info">
                                                                            <i class="fas fa-external-link-alt"></i> Visit
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <div class="provider-logo mb-3">
                                                        @php
                                                            $providerName = $policy->provider->name ?? 'AXA Insurance';
                                                        @endphp
                                                        <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                                            <i class="fas fa-building fa-3x text-white"></i>
                                                        </div>
                                                    </div>
                                                    <h5>{{ $providerName }}</h5>
                                                    <span class="badge badge-success">Verified Provider</span>
                                                </div>
                                            </div>

                                            @if($policy->agent_name ?? true)
                                            <hr>
                                            <h6><i class="fas fa-user-tie mr-2"></i>Agent Information</h6>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <strong>Agent Name:</strong><br>
                                                    {{ $policy->agent_name ?? 'John Kamau' }}
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Contact:</strong><br>
                                                    {{ $policy->agent_contact ?? '+254 700 123456' }}
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Email:</strong><br>
                                                    {{ $policy->agent_email ?? 'j.kamau@axa.co.ke' }}
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payments Tab -->
                        <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5><i class="fas fa-credit-card mr-2"></i>Payment History</h5>
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i>Record Payment
                                        </button>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Payment Date</th>
                                                    <th>Amount</th>
                                                    <th>Method</th>
                                                    <th>Status</th>
                                                    <th>Reference</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $payments = [
                                                        ['date' => '2023-01-15', 'amount' => 2250, 'method' => 'Bank Transfer', 'status' => 'paid', 'reference' => 'TXN001'],
                                                        ['date' => '2023-06-15', 'amount' => 1125, 'method' => 'M-Pesa', 'status' => 'paid', 'reference' => 'MP123456'],
                                                        ['date' => '2023-12-15', 'amount' => 1125, 'method' => 'Pending', 'status' => 'due', 'reference' => '-']
                                                    ];
                                                @endphp
                                                @foreach($payments as $payment)
                                                <tr>
                                                    <td>{{ date('M d, Y', strtotime($payment['date'])) }}</td>
                                                    <td class="font-weight-bold">${{ number_format($payment['amount']) }}</td>
                                                    <td>{{ $payment['method'] }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $payment['status'] == 'paid' ? 'success' : ($payment['status'] == 'due' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($payment['status']) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $payment['reference'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="thead-light">
                                                <tr>
                                                    <th>Total Paid</th>
                                                    <th>${{ number_format(3375) }}</th>
                                                    <th>Outstanding</th>
                                                    <th>${{ number_format(1125) }}</th>
                                                    <th>-</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($policy->terms_conditions ?? true)
                        <!-- Terms Tab -->
                        <div class="tab-pane fade" id="terms" role="tabpanel" aria-labelledby="terms-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="mb-3"><i class="fas fa-file-contract mr-2"></i>Terms & Conditions</h5>
                                    
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info">
                                            <h6 class="mb-0 text-white"><i class="fas fa-file-alt mr-2"></i>Policy Terms & Conditions</h6>
                                        </div>
                                        <div class="card-body">
                                            <div style="white-space: pre-wrap;">{{ $policy->terms_conditions ?? 'Coverage includes natural death, accidents, theft, and specified diseases. Excludes pre-existing conditions, war risks, and nuclear hazards. Claims must be reported within 48 hours of incident. Coverage is valid within Kenya borders only.' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('insurance-policies.destroy', $policy->id ?? 1) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this insurance policy? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times mr-2"></i> Cancel Policy
                        </button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Policy Profile -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract mr-1"></i>
                        Policy Profile
                    </h3>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border border-4 border-primary" style="width: 120px; height: 120px;">
                            <i class="fas fa-shield-alt fa-4x text-primary"></i>
                        </div>
                    </div>
                    
                    <h4>{{ $policy->policy_number ?? 'POL-2023-001' }}</h4>
                    <p class="text-muted">{{ ucwords(str_replace('_', ' ', $policy->policy_type ?? 'livestock')) }}</p>
                    <p class="text-muted">{{ $policy->policy_title ?? 'Dairy Cattle Insurance Coverage' }}</p>
                    <p>
                        <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                    </p>

                    <div class="row">
                        <div class="col-6">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $policy->id ?? '1' }}</h5>
                                <span class="description-text">POLICY ID</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="description-block">
                                <h5 class="description-header">${{ number_format(($policy->coverage_amount ?? 45000) / 1000) }}K</h5>
                                <span class="description-text">COVERAGE</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('insurance-policies.edit', $policy->id ?? 1) }}" class="btn btn-primary btn-block mt-3">
                        <i class="fas fa-edit mr-2"></i> Edit Policy
                    </a>
                </div>
            </div>

            <!-- Policy Timeline -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock mr-1"></i>
                        Policy Timeline
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Policy Created</div>
                                <div class="timeline-time">{{ $policy->created_at ? $policy->created_at->format('M d, Y') : 'Jan 15, 2023' }}</div>
                                <small class="text-muted">Initial policy setup</small>
                            </div>
                        </div>

                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Policy Activated</div>
                                <div class="timeline-time">{{ $policy->start_date ? $policy->start_date->format('M d, Y') : 'Jan 15, 2023' }}</div>
                                <small class="text-muted">Coverage became effective</small>
                            </div>
                        </div>

                        @if($policy->updated_at && $policy->updated_at != $policy->created_at)
                        <div class="timeline-item completed">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Policy Updated</div>
                                <div class="timeline-time">{{ $policy->updated_at->format('M d, Y') }}</div>
                                <small class="text-muted">Coverage details modified</small>
                            </div>
                        </div>
                        @endif

                        <div class="timeline-item {{ ($policy->status ?? 'active') == 'expired' ? 'completed' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Policy Expires</div>
                                <div class="timeline-time">{{ $policy->end_date ? $policy->end_date->format('M d, Y') : 'Dec 15, 2023' }}</div>
                                <small class="text-muted">Coverage ends</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Claims Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Claims Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-success">1</h5>
                                <span class="description-text">APPROVED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">1</h5>
                                <span class="description-text">PENDING</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-primary">$3,200</h5>
                                <span class="description-text">TOTAL CLAIMED</span>
                            </div>
                        </div>
                    </div>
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
                        <button class="btn btn-success btn-block" onclick="renewPolicy()">
                            <i class="fas fa-sync-alt mr-2"></i> Renew Policy
                        </button>
                        <a href="{{ route('insurance-claims.create', ['policy_id' => $policy->id ?? 1]) }}" class="btn btn-warning btn-block">
                            <i class="fas fa-clipboard-list mr-2"></i> File Claim
                        </a>
                        <button class="btn btn-info btn-block" onclick="downloadCertificate()">
                            <i class="fas fa-certificate mr-2"></i> Download Certificate
                        </button>
                        <button class="btn btn-secondary btn-block" onclick="printPolicy()">
                            <i class="fas fa-print mr-2"></i> Print Policy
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

function renewPolicy() {
    if (confirm('Would you like to create a renewal for this policy?')) {
        window.location.href = '{{ route("insurance-policies.edit", $policy->id ?? 1) }}?action=renew';
    }
}

function downloadCertificate() {
    // Simulate certificate download
    alert('Certificate download started...');
}

function printPolicy() {
    window.print();
}
</script>
@stop
