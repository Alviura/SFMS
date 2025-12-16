@extends('layouts.dashboard')

@section('title', 'Health Records Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-heartbeat mr-2"></i>Health Records Management</h1>
            <p class="text-muted mb-0">Comprehensive flock health monitoring and disease tracking</p>
        </div>
        <div>
            <a href="{{ route('poultry.health-records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Health Record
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
                    <i class="fas fa-notes-medical"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ $records->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-caret-up"></i> Health
                        </span>
                        tracking records
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-syringe"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Vaccinations</span>
                    <span class="info-box-number">{{ $records->where('record_type', 'vaccination')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ $records->total() > 0 ? round(($records->where('record_type', 'vaccination')->count() / $records->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Prevention
                        </span>
                        programs
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-procedures"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Treatments</span>
                    <span class="info-box-number">{{ $records->where('record_type', 'treatment')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ $records->total() > 0 ? round(($records->where('record_type', 'treatment')->count() / $records->total()) * 100) : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-medkit"></i> Active
                        </span>
                        interventions
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-danger elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Birds Affected</span>
                    <span class="info-box-number">{{ number_format($records->sum('birds_affected') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-danger">
                            <i class="fas fa-heartbeat"></i> Total
                        </span>
                        cases recorded
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Health Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Health Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 140px;" onchange="filterByType(this.value)">
                                <option value="">All Types</option>
                                <option value="vaccination" {{ request('record_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                <option value="treatment" {{ request('record_type') == 'treatment' ? 'selected' : '' }}>Treatment</option>
                                <option value="diagnosis" {{ request('record_type') == 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                                <option value="checkup" {{ request('record_type') == 'checkup' ? 'selected' : '' }}>Checkup</option>
                            </select>
                            <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#advancedSearchModal">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Record Details</th>
                                    <th>Batch</th>
                                    <th>Type</th>
                                    <th>Condition</th>
                                    <th>Affected</th>
                                    <th>Treatment</th>
                                    <th>Outcome</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-heartbeat text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $record->record_date->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $record->record_date->format('l') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $record->batch->batch_number }}</div>
                                            <small class="text-muted">{{ $record->batch->farm->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $record->record_type == 'vaccination' ? 'success' : ($record->record_type == 'treatment' ? 'warning' : ($record->record_type == 'diagnosis' ? 'info' : 'secondary')) }}">
                                            <i class="fas fa-{{ $record->record_type == 'vaccination' ? 'syringe' : ($record->record_type == 'treatment' ? 'medkit' : 'stethoscope') }}"></i>
                                            {{ ucfirst(str_replace('_', ' ', $record->record_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $record->disease_condition ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @if($record->birds_affected)
                                            <span class="badge badge-{{ $record->birds_affected > 50 ? 'danger' : 'warning' }}">
                                                {{ number_format($record->birds_affected) }} birds
                                            </span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($record->treatment_given)
                                            <div class="text-truncate" style="max-width: 150px;" title="{{ $record->treatment_given }}">
                                                <i class="fas fa-check text-success"></i> {{ $record->treatment_given }}
                                            </div>
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($record->outcome)
                                            <span class="badge badge-{{ $record->outcome == 'recovered' ? 'success' : ($record->outcome == 'recovering' ? 'info' : ($record->outcome == 'died' ? 'danger' : 'warning')) }}">
                                                {{ ucfirst($record->outcome) }}
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('poultry.health-records.show', $record) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('poultry.health-records.edit', $record) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-heartbeat fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Health Records</h5>
                                            <p class="text-muted">Start monitoring flock health by adding your first record.</p>
                                            <a href="{{ route('poultry.health-records.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add First Record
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
                        {{ $records->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $records->firstItem() ?? 0 }} to {{ $records->lastItem() ?? 0 }} of {{ $records->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Record Type Distribution -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Record Types
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-success">{{ $records->where('record_type', 'vaccination')->count() }}</h5>
                                <span class="description-text">VACCINATION</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-warning">{{ $records->where('record_type', 'treatment')->count() }}</h5>
                                <span class="description-text">TREATMENT</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header text-info">{{ $records->where('record_type', 'diagnosis')->count() }}</h5>
                                <span class="description-text">DIAGNOSIS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header text-secondary">{{ $records->where('record_type', 'checkup')->count() }}</h5>
                                <span class="description-text">CHECKUP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Status -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Health Outcomes
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $recovered = $records->where('outcome', 'recovered')->count();
                        $recovering = $records->where('outcome', 'recovering')->count();
                        $died = $records->where('outcome', 'died')->count();
                    @endphp
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-success">Recovered Cases</div>
                            <div class="text-muted small">{{ $recovered }} records</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-muted">Successful treatments</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-info">Recovering</div>
                            <div class="text-muted small">{{ $recovering }} records</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 75%"></div>
                            </div>
                            <small class="text-muted">In progress</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-danger">Mortality</div>
                            <div class="text-muted small">{{ $died }} cases</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: {{ $records->count() > 0 ? min(($died / $records->count()) * 100, 100) : 0 }}%"></div>
                            </div>
                            <small class="text-muted">Unsuccessful outcomes</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('poultry.vaccination-schedules.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-syringe mr-1"></i>Vaccination Schedule
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Quick Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $records->total() }}</h5>
                                <span class="description-text text-primary">TOTAL RECORDS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ number_format($records->sum('birds_affected')) }}</h5>
                                <span class="description-text text-danger">BIRDS AFFECTED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $recovered }}</h5>
                                <span class="description-text text-success">RECOVERED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $recovering }}</h5>
                                <span class="description-text text-info">RECOVERING</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <div class="row">
                        <div class="col-6">
                            <a href="{{ route('poultry.batches.index') }}" class="btn btn-sm btn-outline-primary btn-block">
                                <i class="fas fa-layer-group mr-1"></i>Batches
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('poultry.production-records.index') }}" class="btn btn-sm btn-outline-info btn-block">
                                <i class="fas fa-clipboard-list mr-1"></i>Production
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Search Modal -->
    <div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-search mr-2"></i>Advanced Search
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('poultry.health-records.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id">Batch</label>
                                    <select class="form-control" id="batch_id" name="batch_id">
                                        <option value="">All Batches</option>
                                        @foreach($batches ?? [] as $batch)
                                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="record_type">Record Type</label>
                                    <select class="form-control" id="record_type" name="record_type">
                                        <option value="">All Types</option>
                                        <option value="vaccination" {{ request('record_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                                        <option value="treatment" {{ request('record_type') == 'treatment' ? 'selected' : '' }}>Treatment</option>
                                        <option value="diagnosis" {{ request('record_type') == 'diagnosis' ? 'selected' : '' }}>Diagnosis</option>
                                        <option value="checkup" {{ request('record_type') == 'checkup' ? 'selected' : '' }}>Checkup</option>
                                        <option value="mortality_investigation" {{ request('record_type') == 'mortality_investigation' ? 'selected' : '' }}>Mortality Investigation</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="outcome">Outcome</label>
                                    <select class="form-control" id="outcome" name="outcome">
                                        <option value="">All Outcomes</option>
                                        <option value="recovered" {{ request('outcome') == 'recovered' ? 'selected' : '' }}>Recovered</option>
                                        <option value="recovering" {{ request('outcome') == 'recovering' ? 'selected' : '' }}>Recovering</option>
                                        <option value="died" {{ request('outcome') == 'died' ? 'selected' : '' }}>Died</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="disease_condition">Disease/Condition</label>
                                    <input type="text" class="form-control" id="disease_condition" name="disease_condition" value="{{ request('disease_condition') }}" placeholder="Enter disease name">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('poultry.health-records.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo mr-1"></i>Reset
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.85em;
}
.table td {
    vertical-align: middle;
}
.info-box-number {
    font-size: 1.8rem;
    font-weight: 700;
}
.progress {
    background-color: #f4f4f4;
}
.description-header {
    margin: 0;
    padding: 0;
    font-weight: bold;
    font-size: 1.5rem;
}
.description-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    text-transform: uppercase;
}
</style>
@stop

@section('js')
<script>
// Filter function
function filterByType(type) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (type) {
        url.searchParams.set('record_type', type);
    } else {
        url.searchParams.delete('record_type');
    }
    
    window.location.href = url.toString();
}

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@stop
