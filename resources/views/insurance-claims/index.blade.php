@extends('layouts.dashboard')

@section('title', 'Insurance Claims')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-file-medical mr-2"></i>Insurance Claims</h1>
            <p class="text-muted mb-0">Track and manage insurance claim submissions and settlements</p>
        </div>
        <div>
            <a href="{{ route('insurance-claims.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>File Claim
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
                    <i class="fas fa-file-medical"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Claims</span>
                    <span class="info-box-number">{{ $totalClaims ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> 6 this year
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Approved Claims</span>
                    <span class="info-box-number">{{ $approvedClaims ?? '18' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-percentage"></i> 75% success rate
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Claims</span>
                    <span class="info-box-number">{{ $pendingClaims ?? '4' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 17%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> In review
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
                    <span class="info-box-text">Total Payouts</span>
                    <span class="info-box-number">KSh {{ $totalPayouts ?? '2.4' }}M</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 65%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Settlements received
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
                        Insurance Claims
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="type_filter">
                                <option value="">All Types</option>
                                <option value="property" {{ request('type') == 'property' ? 'selected' : '' }}>Property</option>
                                <option value="vehicle" {{ request('type') == 'vehicle' ? 'selected' : '' }}>Vehicle</option>
                                <option value="crop" {{ request('type') == 'crop' ? 'selected' : '' }}>Crop</option>
                                <option value="livestock" {{ request('type') == 'livestock' ? 'selected' : '' }}>Livestock</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="settled" {{ request('status') == 'settled' ? 'selected' : '' }}>Settled</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search claims..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Claim Details</th>
                                    <th>Policy</th>
                                    <th>Claim Amount</th>
                                    <th>Settlement Amount</th>
                                    <th>Filed Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($claims ?? [] as $claim)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-file-medical text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $claim->claim_number ?? 'CLM-2024-001' }}</div>
                                                <small class="text-muted">{{ $claim->claim_type ?? 'Property Damage' }} - {{ $claim->description ?? 'Storm damage to barn roof' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $claim->policy->policy_number ?? 'POL-2024-001' }}</div>
                                            <small class="text-muted">{{ $claim->policy->provider->company_name ?? 'Heritage Insurance' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold text-warning">KSh {{ number_format($claim->claim_amount ?? 180000) }}</div>
                                            <small class="text-muted">{{ $claim->incident_date ? $claim->incident_date->format('M d, Y') : 'Aug 15, 2024' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @if(($claim->status ?? 'pending') == 'settled')
                                                <div class="font-weight-bold text-success">KSh {{ number_format($claim->settlement_amount ?? 165000) }}</div>
                                                <small class="text-muted">{{ round((($claim->settlement_amount ?? 165000) / ($claim->claim_amount ?? 180000)) * 100, 1) }}% of claim</small>
                                            @elseif(($claim->status ?? 'pending') == 'approved')
                                                <div class="font-weight-bold text-info">KSh {{ number_format($claim->approved_amount ?? 165000) }}</div>
                                                <small class="text-muted">Approved amount</small>
                                            @else
                                                <div class="font-weight-bold text-muted">Pending</div>
                                                <small class="text-muted">Under review</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $claim->filed_date ? $claim->filed_date->format('M d, Y') : 'Aug 20, 2024' }}</div>
                                            <small class="text-muted">{{ $claim->filed_date ? $claim->filed_date->diffForHumans() : '28 days ago' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $claim->status ?? 'pending';
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'approved' => 'info',
                                                'settled' => 'success',
                                                'rejected' => 'danger',
                                                'cancelled' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('insurance-claims.show', $claim->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('insurance-claims.edit', $claim->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-success" onclick="downloadDocs({{ $claim->id ?? 1 }})">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-file-medical fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Insurance Claims Found</h5>
                                            <p class="text-muted">File insurance claims for incidents and damages.</p>
                                            <a href="{{ route('insurance-claims.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>File Claim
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportClaims()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printClaims()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($claims ?? []) }} claims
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
                        Claim Types
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="claimChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Recent Claims
                    </h3>
                </div>
                <div class="card-body">
                    <div class="recent-claims">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Vehicle Accident</div>
                                <div class="text-muted small">KSh 250K claim - Filed 3 days ago</div>
                                <small class="text-warning"><i class="fas fa-clock"></i> Under review</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Crop Loss</div>
                                <div class="text-muted small">KSh 180K settled - 2 weeks ago</div>
                                <small class="text-success"><i class="fas fa-check"></i> Completed</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Equipment Theft</div>
                                <div class="text-muted small">KSh 120K rejected - 1 month ago</div>
                                <small class="text-danger"><i class="fas fa-times"></i> Denied</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('insurance-claims.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>File Claim
                    </a>
                </div>
            </div>

            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Claims Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">18</h5>
                                <span class="description-text text-success">APPROVED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">4</h5>
                                <span class="description-text text-warning">PENDING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2.4M</h5>
                                <span class="description-text text-info">PAYOUTS</span>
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
    var ctx = document.getElementById('claimChart').getContext('2d');
    var claimChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Property', 'Vehicle', 'Crop', 'Livestock', 'Equipment'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
                backgroundColor: ['#17a2b8', '#28a745', '#ffc107', '#007bff', '#6c757d'],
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

function downloadDocs(claimId) {
    window.open('/insurance-claims/' + claimId + '/documents', '_blank');
}

function exportClaims() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printClaims() {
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
