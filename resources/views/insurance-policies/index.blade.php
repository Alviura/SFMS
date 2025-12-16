@extends('layouts.dashboard')

@section('title', 'Insurance Policies')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-contract mr-2"></i>Insurance Policies</h1>
            <p class="text-muted mb-0">Manage active insurance policies and coverage details</p>
        </div>
        <div>
            <a href="{{ route('insurance-policies.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Policy
            </a>
        </div>
    </div>
@stop

@section('content')
    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-file-contract"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Policies</span>
                    <span class="info-box-number">{{ $activePolicies ?? '18' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check"></i> All current
                        </span>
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
                    <span class="info-box-text">Total Coverage</span>
                    <span class="info-box-number">KSh {{ $totalCoverage ?? '12.5' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-umbrella"></i> Protected
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-times"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Expiring Soon</span>
                    <span class="info-box-number">{{ $expiringSoon ?? '4' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 22%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Next 30 days
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Monthly Premium</span>
                    <span class="info-box-number">KSh {{ $monthlyPremium ?? '45' }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar-alt"></i> Recurring cost
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Insurance Policies
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="general" {{ request('type') == 'general' ? 'selected' : '' }}>General</option>
                                <option value="vehicle" {{ request('type') == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                                <option value="crop" {{ request('type') == 'crop' ? 'selected' : '' }}>Crop</option>
                                <option value="livestock" {{ request('type') == 'livestock' ? 'selected' : '' }}>Livestock</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search policies..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Policy Details</th>
                                    <th>Provider</th>
                                    <th>Coverage Amount</th>
                                    <th>Premium</th>
                                    <th>Expiry Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($policies ?? [] as $policy)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-file-contract text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $policy->policy_number ?? 'POL-2024-001' }}</div>
                                                <small class="text-muted">{{ $policy->policy_type ?? 'General Liability' }} - {{ $policy->description ?? 'Farm operations coverage' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $policy->provider->company_name ?? 'Heritage Insurance' }}</div>
                                            <small class="text-muted">{{ $policy->provider->contact_person ?? 'John Doe' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($policy->coverage_amount ?? 850000) }}</div>
                                            <small class="text-muted">{{ $policy->deductible_amount ? 'Deductible: KSh ' . number_format($policy->deductible_amount) : 'No deductible' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">KSh {{ number_format($policy->premium_amount ?? 8500) }}</div>
                                            <small class="text-muted">{{ $policy->premium_frequency ?? 'Monthly' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $policy->expiry_date ? $policy->expiry_date->format('M d, Y') : 'Dec 31, 2024' }}</div>
                                            @php 
                                                $expiryDate = $policy->expiry_date ?? now()->addMonths(3);
                                                $daysUntilExpiry = now()->diffInDays($expiryDate, false);
                                            @endphp
                                            @if($daysUntilExpiry < 30 && $daysUntilExpiry > 0)
                                                <small class="text-warning">{{ $daysUntilExpiry }} days left</small>
                                            @elseif($daysUntilExpiry <= 0)
                                                <small class="text-danger">Expired</small>
                                            @else
                                                <small class="text-muted">{{ abs($daysUntilExpiry) }} days left</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $policy->status ?? 'active';
                                            $statusColors = [
                                                'active' => 'success',
                                                'expired' => 'danger',
                                                'cancelled' => 'secondary',
                                                'suspended' => 'warning'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('insurance-policies.show', $policy->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('insurance-policies.edit', $policy->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-success" onclick="renewPolicy({{ $policy->id ?? 1 }})">
                                                <i class="fas fa-redo-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Insurance Policies Found</h5>
                                            <p class="text-muted">Add insurance policies to protect your farm operations.</p>
                                            <a href="{{ route('insurance-policies.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Policy
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-left">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-success" onclick="exportPolicies()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printPolicies()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($policies ?? []) }} policies
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Policy Distribution
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="policyChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Renewal Alerts
                    </h3>
                </div>
                <div class="card-body">
                    <div class="renewal-alerts">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Vehicle Insurance</div>
                                <div class="text-muted small">Expires in 15 days - KSh 45K annual</div>
                                <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Renew soon</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Crop Insurance</div>
                                <div class="text-muted small">Expired 3 days ago - KSh 120K annual</div>
                                <small class="text-danger"><i class="fas fa-exclamation-circle"></i> Overdue</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Property Insurance</div>
                                <div class="text-muted small">Expires in 28 days - KSh 85K annual</div>
                                <small class="text-info"><i class="fas fa-clock"></i> Plan renewal</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('insurance-policies.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Policy
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Policy Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">18</h5>
                                <span class="description-text text-primary">ACTIVE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">12.5M</h5>
                                <span class="description-text text-success">COVERAGE</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">45K</h5>
                                <span class="description-text text-warning">PREMIUM</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">4</h5>
                                <span class="description-text text-info">EXPIRING</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(function() {
    var ctx = document.getElementById('policyChart').getContext('2d');
    var policyChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['General', 'Vehicle', 'Crop', 'Livestock', 'Property'],
            datasets: [{
                data: [30, 25, 20, 15, 10],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8', '#6c757d'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

function renewPolicy(policyId) {
    if (confirm('Start renewal process for this policy?')) {
        window.location.href = '/insurance-policies/' + policyId + '/renew';
    }
}

function exportPolicies() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printPolicies() {
    window.print();
}

document.addEventListener('DOMContentLoaded', function() {
    const typeFilter = document.querySelector('select[name="type_filter"]');
    const statusFilter = document.querySelector('select[name="status_filter"]');
    const searchInput = document.querySelector('input[name="search"]');

    if (typeFilter) {
        typeFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('type', this.value);
            } else {
                params.delete('type');
            }
            window.location.search = params.toString();
        });
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            const params = new URLSearchParams(window.location.search);
            if (this.value) {
                params.set('status', this.value);
            } else {
                params.delete('status');
            }
            window.location.search = params.toString();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const params = new URLSearchParams(window.location.search);
                if (this.value) {
                    params.set('search', this.value);
                } else {
                    params.delete('search');
                }
                window.location.search = params.toString();
            }
        });
    }
});
</script>
@stop
