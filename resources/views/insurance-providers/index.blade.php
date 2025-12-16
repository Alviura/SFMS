@extends('layouts.dashboard')

@section('title', 'Insurance Providers')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-shield-alt mr-2"></i>Insurance Providers</h1>
            <p class="text-muted mb-0">Manage insurance companies and coverage providers</p>
        </div>
        <div>
            <a href="{{ route('insurance-providers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Provider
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
                    <i class="fas fa-shield-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Providers</span>
                    <span class="info-box-number">{{ $totalProviders ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 2 new
                        </span>
                        this year
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-file-contract"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Policies</span>
                    <span class="info-box-number">{{ $activePolicies ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 78%"></div>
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
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-money-bill-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Premiums</span>
                    <span class="info-box-number">KSh {{ $totalPremiums ?? '280' }}K</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar-alt"></i> Annual cost
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Claims</span>
                    <span class="info-box-number">{{ $pendingClaims ?? '3' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clock"></i> In process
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
                        Insurance Providers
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
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search providers..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Provider Details</th>
                                    <th>Specialization</th>
                                    <th>Active Policies</th>
                                    <th>Annual Premium</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($providers ?? [] as $provider)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-shield-alt text-white"></i>
                                            </div>
                                            <div>
                                <div class="font-weight-bold">{{ $provider->name ?? 'Heritage Insurance' }}</div>
                                <small class="text-muted">{{ $provider->contact_person ?? 'John Doe' }} - {{ $provider->phone ?? '+254 700 123 456' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $policyTypes = explode(',', $provider->policy_types_offered ?? 'General,Vehicle');
                                            $colors = ['primary', 'success', 'info', 'warning'];
                                        @endphp
                                        @foreach(array_slice($policyTypes, 0, 2) as $index => $type)
                                            <span class="badge badge-{{ $colors[$index % 4] }}">
                                                {{ trim($type) }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-primary">{{ $provider->insurancePolicies->where('status', 'active')->count() ?? 0 }}</div>
                                            <small class="text-muted">{{ $provider->insurancePolicies->count() ?? 0 }} total</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-success">KSh {{ number_format($provider->insurancePolicies->sum('premium_amount') ?? 0, 0) }}</div>
                                            <small class="text-muted">Annual cost</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $rating = 4.2; // Default rating since not in database
                                            $ratingColor = $rating >= 4.5 ? 'success' : ($rating >= 3.5 ? 'warning' : 'danger');
                                        @endphp
                                        <div>
                                            <div class="font-weight-bold text-{{ $ratingColor }}">{{ $rating }}/5</div>
                                            <small class="text-muted">N/A reviews</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $provider->is_active ? 'active' : 'inactive';
                                            $statusColor = $status == 'active' ? 'success' : 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('insurance-providers.show', $provider->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('insurance-providers.edit', $provider->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-success" onclick="contactProvider({{ $provider->id ?? 1 }})">
                                                <i class="fas fa-phone"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Insurance Providers Found</h5>
                                            <p class="text-muted">Add insurance providers to manage your coverage needs.</p>
                                            <a href="{{ route('insurance-providers.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add Provider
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportProviders()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printProviders()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($providers ?? []) }} providers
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
                        Coverage Types
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="providerChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i>
                        Top Providers
                    </h3>
                </div>
                <div class="card-body">
                    <div class="top-providers">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Heritage Insurance</div>
                                <div class="text-muted small">6 policies - 4.5/5 rating</div>
                                <small class="text-success"><i class="fas fa-star"></i> Top rated</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">Kenya Re Insurance</div>
                                <div class="text-muted small">4 policies - 4.2/5 rating</div>
                                <small class="text-info"><i class="fas fa-shield-alt"></i> Comprehensive</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Jubilee Insurance</div>
                                <div class="text-muted small">3 policies - 4.0/5 rating</div>
                                <small class="text-warning"><i class="fas fa-certificate"></i> Reliable</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('insurance-policies.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-file-contract mr-1"></i>View Policies
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Insurance Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-primary">PROVIDERS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-success">POLICIES</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">280K</h5>
                                <span class="description-text text-warning">PREMIUMS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">3</h5>
                                <span class="description-text text-info">CLAIMS</span>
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
    var ctx = document.getElementById('providerChart').getContext('2d');
    var providerChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['General', 'Vehicle', 'Crop', 'Livestock'],
            datasets: [{
                data: [40, 30, 20, 10],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8'],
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

function contactProvider(providerId) {
    alert('Contacting provider...');
}

function exportProviders() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printProviders() {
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
