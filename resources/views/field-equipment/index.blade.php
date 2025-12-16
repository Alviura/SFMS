@extends('layouts.responsive-dashboard')

@section('title', 'Field Equipment')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">Field Equipment</h2>
            <p class="text-muted mb-0">Manage your farm's machinery and equipment</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-warning" onclick="showMaintenanceDue()">
                <i class="fas fa-exclamation-triangle me-2"></i>Maintenance Due
            </button>
            <button class="btn btn-outline-info" onclick="generateReport()">
                <i class="fas fa-chart-line me-2"></i>Usage Report
            </button>
            <button class="btn btn-outline-success" onclick="exportEquipment()">
                <i class="fas fa-download me-2"></i>Export
            </button>
            <a href="{{ route('field-equipment.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Equipment
            </a>
        </div>
    </div>

    <!-- Equipment Overview Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-tractor text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-1">{{ $totalEquipment ?? 0 }}</h3>
                            <p class="text-muted mb-0">Total Equipment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-1 text-success">{{ $operationalEquipment ?? 0 }}</h3>
                            <p class="text-muted mb-0">Operational</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="fas fa-tools text-warning fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-1 text-warning">{{ $maintenanceRequired ?? 0 }}</h3>
                            <p class="text-muted mb-0">Maintenance Due</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-info bg-opacity-10 p-3 rounded">
                                <i class="fas fa-calendar-alt text-info fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-1 text-info">{{ $todayUsage ?? 0 }}</h3>
                            <p class="text-muted mb-0">In Use Today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" id="filterForm" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search equipment..." 
                           value="{{ request('search') }}" onchange="submitFilters()">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="submitFilters()">
                        <option value="">All Status</option>
                        <option value="operational" {{ request('status') == 'operational' ? 'selected' : '' }}>Operational</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="broken" {{ request('status') == 'broken' ? 'selected' : '' }}>Broken</option>
                        <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select" onchange="submitFilters()">
                        <option value="">All Types</option>
                        <option value="tractor" {{ request('type') == 'tractor' ? 'selected' : '' }}>Tractor</option>
                        <option value="harvester" {{ request('type') == 'harvester' ? 'selected' : '' }}>Harvester</option>
                        <option value="planter" {{ request('type') == 'planter' ? 'selected' : '' }}>Planter</option>
                        <option value="cultivator" {{ request('type') == 'cultivator' ? 'selected' : '' }}>Cultivator</option>
                        <option value="sprayer" {{ request('type') == 'sprayer' ? 'selected' : '' }}>Sprayer</option>
                        <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select" onchange="submitFilters()">
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="-name" {{ request('sort') == '-name' ? 'selected' : '' }}>Name Z-A</option>
                        <option value="last_maintenance" {{ request('sort') == 'last_maintenance' ? 'selected' : '' }}>Maintenance Due</option>
                        <option value="-usage_hours" {{ request('sort') == '-usage_hours' ? 'selected' : '' }}>Most Used</option>
                        <option value="-created_at" {{ request('sort') == '-created_at' ? 'selected' : '' }}>Recently Added</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="btn-group w-100">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="fas fa-times me-1"></i>Clear
                        </button>
                        <button type="button" class="btn btn-outline-primary" onclick="toggleView()">
                            <i class="fas fa-th" id="viewToggleIcon"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Equipment Grid/List -->
    <div id="equipmentContainer">
        @if(isset($equipment) && $equipment->count() > 0)
            <div class="row" id="equipmentGrid">
                @foreach($equipment as $item)
                <div class="col-lg-4 col-md-6 mb-4 equipment-card">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                        @if($item->type == 'tractor')
                                            <i class="fas fa-tractor text-primary fa-lg"></i>
                                        @elseif($item->type == 'harvester')
                                            <i class="fas fa-cut text-primary fa-lg"></i>
                                        @elseif($item->type == 'sprayer')
                                            <i class="fas fa-spray-can text-primary fa-lg"></i>
                                        @else
                                            <i class="fas fa-tools text-primary fa-lg"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ $item->name }}</h5>
                                        <small class="text-muted">{{ ucfirst($item->type ?? 'Equipment') }}</small>
                                    </div>
                                </div>
                                @php
                                    $status = $item->status ?? 'operational';
                                    if ($status == 'operational') {
                                        $statusClass = 'success';
                                    } elseif ($status == 'maintenance') {
                                        $statusClass = 'warning';
                                    } elseif ($status == 'broken') {
                                        $statusClass = 'danger';
                                    } elseif ($status == 'retired') {
                                        $statusClass = 'secondary';
                                    } else {
                                        $statusClass = 'info';
                                    }
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">{{ ucfirst($status) }}</span>
                            </div>
                            
                            <div class="mb-3">
                                @if($item->model)
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Model:</span>
                                    <span class="fw-medium">{{ $item->model }}</span>
                                </div>
                                @endif
                                @if($item->serial_number)
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Serial:</span>
                                    <span class="fw-medium">{{ $item->serial_number }}</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between text-sm mb-1">
                                    <span class="text-muted">Usage Hours:</span>
                                    <span class="fw-medium">{{ number_format($item->usage_hours ?? 0) }}h</span>
                                </div>
                                @if($item->last_maintenance_date)
                                <div class="d-flex justify-content-between text-sm">
                                    <span class="text-muted">Last Maintenance:</span>
                                    <span class="fw-medium">{{ $item->last_maintenance_date->format('M d, Y') }}</span>
                                </div>
                                @endif
                            </div>

                            <!-- Maintenance Alert -->
                            @php
                                $daysSinceLastMaintenance = $item->last_maintenance_date ? 
                                    $item->last_maintenance_date->diffInDays(now()) : 999;
                                $needsMaintenance = $daysSinceLastMaintenance > 90 || ($item->usage_hours ?? 0) > 500;
                            @endphp
                            @if($needsMaintenance && $status != 'maintenance')
                                <div class="alert alert-warning py-2 mb-3">
                                    <small>
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Maintenance recommended
                                    </small>
                                </div>
                            @endif

                            <!-- Current Usage -->
                            @if($item->current_field)
                                <div class="alert alert-info py-2 mb-3">
                                    <small>
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        Currently at: {{ $item->current_field }}
                                    </small>
                                </div>
                            @endif

                            <div class="btn-group w-100">
                                <a href="{{ route('field-equipment.show', $item) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                                <a href="{{ route('field-equipment.edit', $item) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-outline-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog me-1"></i>Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('field-equipment-usages.create', ['equipment_id' => $item->id]) }}">
                                            <i class="fas fa-play me-2"></i>Log Usage
                                        </a></li>
                                        <li><a class="dropdown-item" href="{{ route('field-equipment-maintenances.create', ['equipment_id' => $item->id]) }}">
                                            <i class="fas fa-tools me-2"></i>Schedule Maintenance
                                        </a></li>
                                        <li><a class="dropdown-item" href="{{ route('field-equipment-fuels.create', ['equipment_id' => $item->id]) }}">
                                            <i class="fas fa-gas-pump me-2"></i>Add Fuel Record
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteEquipment({{ $item->id }})">
                                            <i class="fas fa-trash me-2"></i>Delete
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- List View (hidden by default) -->
            <div class="card border-0 shadow-sm" id="equipmentList" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Equipment</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Usage Hours</th>
                                <th>Last Maintenance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($equipment as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                            @if($item->type == 'tractor')
                                                <i class="fas fa-tractor text-primary"></i>
                                            @elseif($item->type == 'harvester')
                                                <i class="fas fa-cut text-primary"></i>
                                            @elseif($item->type == 'sprayer')
                                                <i class="fas fa-spray-can text-primary"></i>
                                            @else
                                                <i class="fas fa-tools text-primary"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-medium">{{ $item->name }}</div>
                                            @if($item->model)
                                                <small class="text-muted">{{ $item->model }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ ucfirst($item->type ?? 'Equipment') }}</td>
                                <td>
                                    @php
                                        $status = $item->status ?? 'operational';
                                        if ($status == 'operational') {
                                            $statusClass = 'success';
                                        } elseif ($status == 'maintenance') {
                                            $statusClass = 'warning';
                                        } elseif ($status == 'broken') {
                                            $statusClass = 'danger';
                                        } elseif ($status == 'retired') {
                                            $statusClass = 'secondary';
                                        } else {
                                            $statusClass = 'info';
                                        }
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ ucfirst($status) }}</span>
                                </td>
                                <td>{{ number_format($item->usage_hours ?? 0) }}h</td>
                                <td>
                                    @if($item->last_maintenance_date)
                                        {{ $item->last_maintenance_date->format('M d, Y') }}
                                    @else
                                        <span class="text-muted">Never</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('field-equipment.show', $item) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('field-equipment.edit', $item) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="fas fa-cog"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('field-equipment-usages.create', ['equipment_id' => $item->id]) }}">
                                                <i class="fas fa-play me-2"></i>Log Usage
                                            </a></li>
                                            <li><a class="dropdown-item" href="{{ route('field-equipment-maintenances.create', ['equipment_id' => $item->id]) }}">
                                                <i class="fas fa-tools me-2"></i>Schedule Maintenance
                                            </a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(method_exists($equipment, 'links'))
                <div class="d-flex justify-content-center mt-4">
                    {{ $equipment->appends(request()->query())->links() }}
                </div>
            @endif

        @else
            <div class="text-center py-5">
                <i class="fas fa-tractor fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Field Equipment Found</h5>
                <p class="text-muted mb-4">
                    @if(request()->hasAny(['search', 'status', 'type']))
                        No equipment matches your current filters. Try adjusting your search criteria.
                    @else
                        Start managing your farm equipment by adding your first machine.
                    @endif
                </p>
                <a href="{{ route('field-equipment.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add First Equipment
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this equipment? This action cannot be undone and will also remove all associated usage records and maintenance history.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Equipment</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentView = 'grid';

function submitFilters() {
    document.getElementById('filterForm').submit();
}

function clearFilters() {
    const form = document.getElementById('filterForm');
    form.querySelectorAll('input, select').forEach(element => {
        if (element.name !== '_token') {
            element.value = '';
        }
    });
    form.submit();
}

function toggleView() {
    const grid = document.getElementById('equipmentGrid');
    const list = document.getElementById('equipmentList');
    const icon = document.getElementById('viewToggleIcon');
    
    if (currentView === 'grid') {
        grid.style.display = 'none';
        list.style.display = 'block';
        icon.className = 'fas fa-list';
        currentView = 'list';
        localStorage.setItem('equipmentView', 'list');
    } else {
        grid.style.display = 'flex';
        list.style.display = 'none';
        icon.className = 'fas fa-th';
        currentView = 'grid';
        localStorage.setItem('equipmentView', 'grid');
    }
}

function deleteEquipment(equipmentId) {
    const form = document.getElementById('deleteForm');
    form.action = '{{ route("field-equipment.index") }}/' + equipmentId;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function showMaintenanceDue() {
    window.location.href = '{{ route("field-equipment.index") }}?maintenance_due=true';
}

function generateReport() {
    window.location.href = '{{ route("field-equipment.index") }}?report=usage&format=pdf';
}

function exportEquipment() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', '1');
    window.location.href = '{{ route("field-equipment.index") }}?' + params.toString();
}

// Initialize view from localStorage
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('equipmentView');
    if (savedView === 'list') {
        toggleView();
    }
});
</script>
@endpush

@push('styles')
<style>
.equipment-card {
    transition: transform 0.2s ease-in-out;
}

.equipment-card:hover {
    transform: translateY(-2px);
}

.alert {
    border-radius: 8px;
}

.badge {
    font-size: 0.75em;
}

.text-sm {
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        border-radius: 0.375rem !important;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush
@endsection
