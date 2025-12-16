@extends('layouts.responsive-dashboard')

@section('title', 'Equipment Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-2 mb-md-0">
            <h2 class="h4 mb-1">{{ $equipment->name ?? 'Equipment Details' }}</h2>
            <p class="text-muted mb-0">
                {{ ucfirst($equipment->type ?? 'Equipment') }}
                @if($equipment->manufacturer || $equipment->model)
                    - {{ $equipment->manufacturer }} {{ $equipment->model }}
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('field-equipment.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Equipment
            </a>
            <a href="{{ route('field-equipment.edit', $equipment) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-2"></i>Edit Equipment
            </a>
            <div class="btn-group">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-cogs me-2"></i>Actions
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('field-equipment-usages.create', ['equipment_id' => $equipment->id]) }}">
                        <i class="fas fa-play me-2"></i>Log Usage
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('field-equipment-maintenances.create', ['equipment_id' => $equipment->id]) }}">
                        <i class="fas fa-tools me-2"></i>Schedule Maintenance
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('field-equipment-fuels.create', ['equipment_id' => $equipment->id]) }}">
                        <i class="fas fa-gas-pump me-2"></i>Add Fuel Record
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#" onclick="generateReport('{{ $equipment->id }}')">
                        <i class="fas fa-chart-line me-2"></i>Generate Report
                    </a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportData('{{ $equipment->id }}')">
                        <i class="fas fa-download me-2"></i>Export Data
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Equipment Overview -->
        <div class="col-lg-8">
            <!-- Status Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <div class="equipment-photo">
                                @if($equipment->photo)
                                    <img src="{{ asset('storage/' . $equipment->photo) }}" alt="{{ $equipment->name }}" 
                                         class="img-fluid rounded shadow-sm equipment-image">
                                @else
                                    <div class="bg-primary bg-opacity-10 p-4 rounded d-inline-block">
                                        @php
                                            $iconMap = [
                                                'tractor' => 'fas fa-tractor',
                                                'harvester' => 'fas fa-cut',
                                                'planter' => 'fas fa-seedling',
                                                'cultivator' => 'fas fa-tools',
                                                'sprayer' => 'fas fa-spray-can',
                                                'mower' => 'fas fa-cut',
                                                'disc' => 'fas fa-compact-disc',
                                                'plow' => 'fas fa-tools',
                                                'seeder' => 'fas fa-seedling',
                                                'spreader' => 'fas fa-fan',
                                                'other' => 'fas fa-cogs'
                                            ];
                                            $icon = $iconMap[$equipment->type ?? 'other'] ?? 'fas fa-tools';
                                        @endphp
                                        <i class="{{ $icon }} text-primary fa-4x"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small">Status</label>
                                    @php
                                        $status = $equipment->status ?? 'operational';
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
                                    <div>
                                        <span class="badge bg-{{ $statusClass }} fs-6">
                                            <i class="fas fa-circle me-2"></i>{{ ucfirst($status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-muted small">Usage Hours</label>
                                    <div class="h5 mb-0">{{ number_format($equipment->usage_hours ?? 0) }}h</div>
                                </div>
                            </div>

                            <!-- Maintenance Alert -->
                            @php
                                $daysSinceLastMaintenance = $equipment->last_maintenance_date ? 
                                    $equipment->last_maintenance_date->diffInDays(now()) : 999;
                                $needsMaintenance = $daysSinceLastMaintenance > 90 || ($equipment->usage_hours ?? 0) > 500;
                            @endphp
                            @if($needsMaintenance && $status != 'maintenance')
                                <div class="alert alert-warning">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                                        <div>
                                            <strong>Maintenance Required</strong>
                                            <div class="small">
                                                @if($daysSinceLastMaintenance > 90)
                                                    Last maintenance was {{ $daysSinceLastMaintenance }} days ago.
                                                @endif
                                                @if(($equipment->usage_hours ?? 0) > 500)
                                                    Equipment has exceeded recommended usage hours.
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Current Assignment -->
                            @if($equipment->current_location || $equipment->assigned_operator)
                                <div class="alert alert-info">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-map-marker-alt me-3 fa-lg"></i>
                                        <div>
                                            @if($equipment->current_location)
                                                <strong>Location:</strong> {{ $equipment->current_location }}
                                            @endif
                                            @if($equipment->assigned_operator && $equipment->operator)
                                                <div class="small">
                                                    <strong>Operator:</strong> {{ $equipment->operator->name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Equipment Details Tabs -->
            <div class="card border-0 shadow-sm">
                <div class="card-header border-0">
                    <ul class="nav nav-tabs card-header-tabs" id="equipmentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" 
                                    type="button" role="tab">
                                <i class="fas fa-info-circle me-2"></i>Details
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="maintenance-tab" data-bs-toggle="tab" data-bs-target="#maintenance" 
                                    type="button" role="tab">
                                <i class="fas fa-wrench me-2"></i>Maintenance
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="usage-tab" data-bs-toggle="tab" data-bs-target="#usage" 
                                    type="button" role="tab">
                                <i class="fas fa-chart-bar me-2"></i>Usage History
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="costs-tab" data-bs-toggle="tab" data-bs-target="#costs" 
                                    type="button" role="tab">
                                <i class="fas fa-money-bill-wave me-2"></i>Costs
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="equipmentTabsContent">
                        <!-- Details Tab -->
                        <div class="tab-pane fade show active" id="details" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Equipment Type</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ ucfirst($equipment->type ?? 'Not specified') }}</div>
                                        </div>
                                    </div>
                                    
                                    @if($equipment->manufacturer)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Manufacturer</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->manufacturer }}</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->model)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Model</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->model }}</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->serial_number)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Serial Number</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->serial_number }}</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->year)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Year</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->year }}</div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    @if($equipment->power_rating)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Power Rating</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->power_rating }} HP</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->engine_capacity)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Engine Capacity</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->engine_capacity }} L</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->fuel_type)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Fuel Type</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ ucfirst($equipment->fuel_type) }}</div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($equipment->purchase_date)
                                    <div class="row mb-3">
                                        <div class="col-sm-5">
                                            <label class="form-label text-muted small">Purchase Date</label>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="fw-medium">{{ $equipment->purchase_date->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($equipment->description)
                            <div class="mt-4">
                                <label class="form-label text-muted small">Description & Notes</label>
                                <div class="bg-light p-3 rounded">{{ $equipment->description }}</div>
                            </div>
                            @endif
                        </div>

                        <!-- Maintenance Tab -->
                        <div class="tab-pane fade" id="maintenance" role="tabpanel">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    @if($equipment->last_maintenance_date)
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-calendar-check text-success fa-2x mb-2"></i>
                                            <h6 class="card-title">Last Maintenance</h6>
                                            <p class="card-text">{{ $equipment->last_maintenance_date->format('M d, Y') }}</p>
                                            <small class="text-muted">{{ $equipment->last_maintenance_date->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if($equipment->next_maintenance_date)
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-calendar-alt text-warning fa-2x mb-2"></i>
                                            <h6 class="card-title">Next Maintenance</h6>
                                            <p class="card-text">{{ $equipment->next_maintenance_date->format('M d, Y') }}</p>
                                            <small class="text-muted">{{ $equipment->next_maintenance_date->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Recent Maintenance Records -->
                            @if(isset($maintenanceRecords) && $maintenanceRecords->count() > 0)
                            <div>
                                <h6 class="mb-3">Recent Maintenance Records</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Description</th>
                                                <th>Cost</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($maintenanceRecords as $record)
                                            <tr>
                                                <td>{{ $record->maintenance_date->format('M d, Y') }}</td>
                                                <td>{{ ucfirst($record->maintenance_type) }}</td>
                                                <td>{{ Str::limit($record->description, 50) }}</td>
                                                <td>KSh {{ number_format($record->cost, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $record->status === 'completed' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($record->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-wrench fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No Maintenance Records</h6>
                                <p class="text-muted">No maintenance activities have been recorded for this equipment.</p>
                                <a href="{{ route('field-equipment-maintenances.create', ['equipment_id' => $equipment->id]) }}" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Schedule Maintenance
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Usage History Tab -->
                        <div class="tab-pane fade" id="usage" role="tabpanel">
                            @if(isset($usageRecords) && $usageRecords->count() > 0)
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="h3 text-primary">{{ number_format($equipment->usage_hours ?? 0) }}</div>
                                        <div class="text-muted small">Total Hours</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="h3 text-success">{{ $usageRecords->count() }}</div>
                                        <div class="text-muted small">Usage Sessions</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="h3 text-info">{{ number_format($usageRecords->avg('hours_used') ?? 0, 1) }}</div>
                                        <div class="text-muted small">Avg Hours/Session</div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Operator</th>
                                            <th>Activity</th>
                                            <th>Hours Used</th>
                                            <th>Field/Location</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($usageRecords as $record)
                                        <tr>
                                            <td>{{ $record->usage_date->format('M d, Y') }}</td>
                                            <td>{{ $record->operator->name ?? 'N/A' }}</td>
                                            <td>{{ $record->activity_type }}</td>
                                            <td>{{ number_format($record->hours_used, 1) }}h</td>
                                            <td>{{ $record->location ?? $record->field->name ?? 'N/A' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No Usage Records</h6>
                                <p class="text-muted">No usage activities have been recorded for this equipment.</p>
                                <a href="{{ route('field-equipment-usages.create', ['equipment_id' => $equipment->id]) }}" 
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i>Log Usage
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Costs Tab -->
                        <div class="tab-pane fade" id="costs" role="tabpanel">
                            <div class="row mb-4">
                                @if($equipment->purchase_price)
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light text-center">
                                        <div class="card-body">
                                            <h6 class="text-primary">KSh {{ number_format($equipment->purchase_price, 2) }}</h6>
                                            <small class="text-muted">Purchase Price</small>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if($equipment->current_value)
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light text-center">
                                        <div class="card-body">
                                            <h6 class="text-success">KSh {{ number_format($equipment->current_value, 2) }}</h6>
                                            <small class="text-muted">Current Value</small>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if(isset($totalMaintenanceCost))
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light text-center">
                                        <div class="card-body">
                                            <h6 class="text-warning">KSh {{ number_format($totalMaintenanceCost, 2) }}</h6>
                                            <small class="text-muted">Maintenance Costs</small>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                @if(isset($totalFuelCost))
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light text-center">
                                        <div class="card-body">
                                            <h6 class="text-info">KSh {{ number_format($totalFuelCost, 2) }}</h6>
                                            <small class="text-muted">Fuel Costs</small>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            @if($equipment->depreciation_rate)
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-chart-line me-3"></i>
                                    <div>
                                        <strong>Depreciation Information</strong>
                                        <div class="small">
                                            Annual depreciation rate: {{ $equipment->depreciation_rate }}%
                                            @if($equipment->purchase_price && $equipment->current_value)
                                                | Total depreciation: KSh {{ number_format($equipment->purchase_price - $equipment->current_value, 2) }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($equipment->warranty_expiry)
                            <div class="alert alert-{{ $equipment->warranty_expiry->isPast() ? 'warning' : 'success' }}">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-shield-alt me-3"></i>
                                    <div>
                                        <strong>Warranty Status</strong>
                                        <div class="small">
                                            Warranty expires: {{ $equipment->warranty_expiry->format('M d, Y') }}
                                            ({{ $equipment->warranty_expiry->diffForHumans() }})
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('field-equipment-usages.create', ['equipment_id' => $equipment->id]) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-play me-2"></i>Log Usage
                        </a>
                        <a href="{{ route('field-equipment-maintenances.create', ['equipment_id' => $equipment->id]) }}" 
                           class="btn btn-outline-warning">
                            <i class="fas fa-tools me-2"></i>Schedule Maintenance
                        </a>
                        @if($equipment->fuel_type && $equipment->fuel_type !== 'none')
                        <a href="{{ route('field-equipment-fuels.create', ['equipment_id' => $equipment->id]) }}" 
                           class="btn btn-outline-success">
                            <i class="fas fa-gas-pump me-2"></i>Add Fuel Record
                        </a>
                        @endif
                        <a href="{{ route('field-equipment.edit', $equipment) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-edit me-2"></i>Edit Equipment
                        </a>
                    </div>
                </div>
            </div>

            <!-- Equipment Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Equipment Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6">
                            <div class="h5 text-primary mb-1">{{ number_format($equipment->usage_hours ?? 0) }}</div>
                            <div class="small text-muted">Total Hours</div>
                        </div>
                        <div class="col-6">
                            <div class="h5 text-success mb-1">
                                @if($equipment->last_maintenance_date)
                                    {{ $equipment->last_maintenance_date->diffInDays(now()) }}
                                @else
                                    ∞
                                @endif
                            </div>
                            <div class="small text-muted">Days Since Maintenance</div>
                        </div>
                    </div>

                    @if($equipment->purchase_date)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Equipment Age</span>
                            <span class="fw-medium">{{ $equipment->purchase_date->diffForHumans() }}</span>
                        </div>
                    </div>
                    @endif

                    @if($equipment->maintenance_interval_hours)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Maintenance Interval</span>
                            <span class="fw-medium">{{ $equipment->maintenance_interval_hours }}h</span>
                        </div>
                    </div>
                    @endif

                    <div class="progress mb-2" style="height: 8px;">
                        @php
                            $usagePercent = $equipment->maintenance_interval_hours ? 
                                min(100, (($equipment->usage_hours ?? 0) % $equipment->maintenance_interval_hours) / $equipment->maintenance_interval_hours * 100) : 0;
                        @endphp
                        <div class="progress-bar {{ $usagePercent > 80 ? 'bg-warning' : 'bg-success' }}" 
                             style="width: {{ $usagePercent }}%"></div>
                    </div>
                    <div class="small text-muted">Usage until next maintenance</div>
                </div>
            </div>

            <!-- Recent Activity -->
            @if(isset($recentActivity) && $recentActivity->count() > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($recentActivity as $activity)
                    <div class="d-flex align-items-start mb-3">
                        <div class="flex-shrink-0 me-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle">
                                <i class="fas fa-{{ $activity->type === 'usage' ? 'play' : ($activity->type === 'maintenance' ? 'wrench' : 'gas-pump') }} text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ ucfirst($activity->type) }} Activity</div>
                            <div class="text-muted small">{{ $activity->description }}</div>
                            <div class="text-muted small">{{ $activity->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">No Recent Activity</h6>
                    <p class="text-muted mb-0">No activities have been recorded for this equipment recently.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function generateReport(equipmentId) {
    // Redirect to report generation with equipment filter
    window.location.href = '/reports/equipment?equipment_id=' + equipmentId;
}

function exportData(equipmentId) {
    // Export equipment data
    window.location.href = '/field-equipment/' + equipmentId + '/export';
}

// Initialize Bootstrap tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush

@push('styles')
<style>
.equipment-image {
    max-width: 200px;
    max-height: 200px;
    object-fit: cover;
}

.nav-tabs .nav-link {
    border-radius: 0;
    border: none;
    border-bottom: 2px solid transparent;
    color: #6c757d;
}

.nav-tabs .nav-link.active {
    background: none;
    border-bottom-color: #0d6efd;
    color: #0d6efd;
}

.nav-tabs .nav-link:hover {
    border-bottom-color: #0d6efd;
    color: #0d6efd;
}

.progress {
    background-color: #e9ecef;
}

.alert {
    border-radius: 8px;
}

.card {
    border-radius: 12px;
}

.badge {
    font-size: 0.875em;
}

@media (max-width: 768px) {
    .equipment-image {
        max-width: 150px;
        max-height: 150px;
    }
    
    .nav-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    
    .nav-tabs .nav-link {
        white-space: nowrap;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
}
</style>
@endpush
@endsection
