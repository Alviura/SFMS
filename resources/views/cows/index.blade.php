@extends('layouts.dashboard')

@section('title', 'Livestock Management')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-cow mr-2"></i>Livestock Management</h1>
            <p class="text-muted mb-0">Monitor and manage your livestock herd</p>
        </div>
        <div>
            <a href="{{ route('cows.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add New Cow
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
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Livestock</span>
                    <span class="info-box-number">{{ $cows->total() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Active
                        </span>
                        animals in herd
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tint"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Lactating Cows</span>
                    <span class="info-box-number">{{ $cows->where('reproductive_status', 'lactating')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 8%
                        </span>
                        vs last month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-baby"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Pregnant Cows</span>
                    <span class="info-box-number">{{ $cows->where('reproductive_status', 'pregnant')->count() ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 5
                        </span>
                        new this month
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-heart"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Health Records</span>
                    <span class="info-box-number">{{ $cows->sum(function($cow) { return $cow->healthRecords()->count(); }) ?? '0' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Updated
                        </span>
                        this week
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Livestock Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Livestock Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByBreed(this.value)">
                                <option value="">All Breeds</option>
                                @foreach($breeds ?? [] as $breed)
                                    <option value="{{ $breed }}" {{ request('breed') == $breed ? 'selected' : '' }}>{{ $breed }}</option>
                                @endforeach
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" onchange="filterByStatus(this.value)">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                <option value="deceased" {{ request('status') == 'deceased' ? 'selected' : '' }}>Deceased</option>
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
                                    <th>Photo</th>
                                    <th>Tag ID</th>
                                    <th>Name</th>
                                    <th>Breed</th>
                                    <th>Age</th>
                                    <th>Gender</th>
                                    <th>Status</th>
                                    <th>Reproductive</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cows as $cow)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $cow->photo_url }}" alt="{{ $cow->name ?? 'Cow' }}" class="rounded-circle mr-2" style="width: 35px; height: 35px; object-fit: cover;">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-tag text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $cow->tag_id }}</div>
                                                <small class="text-muted">ID: {{ $cow->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $cow->name ?? 'Unnamed' }}</div>
                                            <small class="text-muted">{{ $cow->breed }}</small>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-primary">{{ $cow->breed }}</td>
                                    <td>
                                        <div>
                                            <div>{{ $cow->age }} years</div>
                                            <small class="text-muted">{{ $cow->date_of_birth ? $cow->date_of_birth->format('M d, Y') : 'Unknown DOB' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($cow->gender == 'male')
                                            <span class="badge badge-info">Male</span>
                                        @else
                                            <span class="badge badge-pink">Female</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($cow->status == 'active')
                                            <span class="badge badge-success">Active</span>
                                        @elseif ($cow->status == 'sold')
                                            <span class="badge badge-warning">Sold</span>
                                        @elseif ($cow->status == 'deceased')
                                            <span class="badge badge-danger">Deceased</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($cow->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($cow->gender == 'female')
                                            @if ($cow->reproductive_status == 'lactating')
                                                <span class="badge badge-info">Lactating</span>
                                            @elseif ($cow->reproductive_status == 'pregnant')
                                                <span class="badge badge-primary">Pregnant</span>
                                            @elseif ($cow->reproductive_status == 'dry')
                                                <span class="badge badge-warning">Dry</span>
                                            @elseif ($cow->reproductive_status == 'heifer')
                                                <span class="badge badge-light">Heifer</span>
                                            @else
                                                <span class="badge badge-secondary">Open</span>
                                            @endif
                                        @else
                                            <span class="badge badge-dark">Bull</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('cows.show', $cow) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('cows.edit', $cow) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $cow->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-cow fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Livestock Records</h5>
                                            <p class="text-muted">Start by adding your first cow to the herd.</p>
                                            <a href="{{ route('cows.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Add New Cow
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
                        {{ $cows->appends(request()->query())->links() }}
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ $cows->firstItem() ?? 0 }} to {{ $cows->lastItem() ?? 0 }} of {{ $cows->total() }} entries
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Breeding Calendar -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Breeding Calendar
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="breeding-calendar bg-light rounded p-4 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                        <div>
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h6>Upcoming Events</h6>
                            <p class="text-muted mb-3">Track breeding schedules and due dates</p>
                            <div class="d-flex justify-content-center">
                                <div class="mr-3">
                                    <span class="badge badge-warning">{{ $cows->where('reproductive_status', 'pregnant')->count() }}</span>
                                    <small class="text-muted ml-1">Due Soon</small>
                                </div>
                                <div>
                                    <span class="badge badge-info">{{ $cows->where('reproductive_status', 'open')->count() }}</span>
                                    <small class="text-muted ml-1">Ready</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Health Status -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat mr-1"></i>
                        Health Overview
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="health-overview">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Healthy Animals</div>
                                <div class="text-muted small">{{ $cows->where('status', 'active')->count() }} animals in good health</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 90%"></div>
                                </div>
                                <small class="text-muted">90% of herd</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Needs Attention</div>
                                <div class="text-muted small">Regular checkups required</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 10%"></div>
                                </div>
                                <small class="text-muted">Scheduled visits</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('health-records.index') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-eye mr-1"></i>View Health Records
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Production Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Production Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $cows->where('reproductive_status', 'lactating')->count() }}</h5>
                                <span class="description-text text-info">LACTATING</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $cows->where('reproductive_status', 'dry')->count() }}</h5>
                                <span class="description-text text-warning">DRY COWS</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $cows->where('gender', 'female')->count() }}</h5>
                                <span class="description-text">FEMALES</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $cows->where('gender', 'male')->count() }}</h5>
                                <span class="description-text">MALES</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-4 -->
    </div>
    <!-- /.row -->

    <!-- Advanced Search Modal -->
    <div class="modal fade" id="advancedSearchModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Advanced Search</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('cows.index') }}" method="GET" id="search-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tag_id">Tag ID</label>
                                    <input type="text" class="form-control" id="tag_id" name="tag_id" value="{{ request('tag_id') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ request('name') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reproductive_status">Reproductive Status</label>
                                    <select class="form-control" id="reproductive_status" name="reproductive_status">
                                        <option value="">All</option>
                                        <option value="open" {{ request('reproductive_status') == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="pregnant" {{ request('reproductive_status') == 'pregnant' ? 'selected' : '' }}>Pregnant</option>
                                        <option value="lactating" {{ request('reproductive_status') == 'lactating' ? 'selected' : '' }}>Lactating</option>
                                        <option value="dry" {{ request('reproductive_status') == 'dry' ? 'selected' : '' }}>Dry</option>
                                        <option value="heifer" {{ request('reproductive_status') == 'heifer' ? 'selected' : '' }}>Heifer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select class="form-control" id="gender" name="gender">
                                        <option value="">All Genders</option>
                                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('cows.index') }}" class="btn btn-secondary">Reset</a>
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.badge-pink {
    background-color: #ff69b4;
    color: white;
}
</style>
@stop

@section('js')
<script>
// Filter functions
function filterByBreed(breed) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (breed) {
        url.searchParams.set('breed', breed);
    } else {
        url.searchParams.delete('breed');
    }
    
    window.location.href = url.toString();
}

function filterByStatus(status) {
    var currentUrl = window.location.href;
    var url = new URL(currentUrl);
    
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    
    window.location.href = url.toString();
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this cow?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '/livestock/cows/' + id;
        
        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        var tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(tokenField);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@stop
