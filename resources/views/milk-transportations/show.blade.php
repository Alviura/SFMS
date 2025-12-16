@extends('layouts.enhanced-responsive-dashboard')

@section('title', 'Transportation Details')

@section('page_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title mb-2">Transportation Details</h1>
            <p class="page-subtitle">Complete information about milk collection and delivery</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('milk-transportations.edit', $transportation->id ?? 1) }}" class="btn-modern primary">
                <i class="fas fa-edit"></i>
                Edit Transportation
            </a>
            <a href="{{ route('milk-transportations.index') }}" class="btn-modern outline">
                <i class="fas fa-arrow-left"></i>
                Back to Transportation
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Transportation Overview -->
        <div class="dashboard-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-truck text-primary me-2"></i>
                        Transportation Overview
                    </h5>
                    <div class="transportation-badges">
                        @php 
                            $status = $transportation->status ?? 'scheduled';
                            $priority = $transportation->priority ?? 'normal';
                            $statusColor = $status == 'completed' ? 'success' : ($status == 'in_progress' ? 'info' : ($status == 'cancelled' ? 'danger' : 'warning'));
                            $priorityColor = $priority == 'urgent' ? 'danger' : ($priority == 'high' ? 'warning' : 'secondary');
                        @endphp
                        <span class="badge bg-{{ $statusColor }} me-2">{{ ucfirst($status) }}</span>
                        @if($priority !== 'normal')
                        <span class="badge bg-{{ $priorityColor }}">{{ ucfirst($priority) }} Priority</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Route Name</label>
                            <div class="detail-value">{{ $transportation->route_name ?? 'North District Route' }}</div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Transportation Date</label>
                            <div class="detail-value">{{ $transportation->transportation_date ? $transportation->transportation_date->format('M d, Y') : date('M d, Y') }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Vehicle</label>
                            <div class="detail-value">
                                <div class="fw-semibold">{{ $transportation->vehicle->make ?? 'Toyota' }} {{ $transportation->vehicle->model ?? 'Hiace' }}</div>
                                <small class="text-muted">{{ $transportation->vehicle->license_plate ?? 'KAB 123A' }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Driver</label>
                            <div class="detail-value">
                                <div class="fw-semibold">{{ $transportation->driver->first_name ?? 'John' }} {{ $transportation->driver->last_name ?? 'Doe' }}</div>
                                <small class="text-muted">{{ $transportation->driver->phone ?? '+254 700 000000' }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Planned Schedule</label>
                            <div class="detail-value">
                                <div>Departure: {{ $transportation->departure_time ?? '05:00' }}</div>
                                <div>Expected Return: {{ $transportation->expected_return_time ?? '14:00' }}</div>
                            </div>
                        </div>
                    </div>

                    @if($transportation->actual_departure_time || $transportation->actual_return_time)
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label class="detail-label">Actual Schedule</label>
                            <div class="detail-value">
                                @if($transportation->actual_departure_time)
                                <div>Departed: {{ $transportation->actual_departure_time }}</div>
                                @endif
                                @if($transportation->actual_return_time)
                                <div>Returned: {{ $transportation->actual_return_time }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($transportation->route_description)
                    <div class="col-12">
                        <div class="detail-group">
                            <label class="detail-label">Route Description</label>
                            <div class="detail-value">{{ $transportation->route_description }}</div>
                        </div>
                    </div>
                    @endif

                    @if($transportation->notes)
                    <div class="col-12">
                        <div class="detail-group">
                            <label class="detail-label">Notes</label>
                            <div class="detail-value">{{ $transportation->notes }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Collection Points -->
        <div class="dashboard-card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-map-marker-alt text-success me-2"></i>
                    Collection Points & Performance
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Location</th>
                                <th>Expected (L)</th>
                                <th>Collected (L)</th>
                                <th>Arrival Time</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $collectionPoints = $transportation->collection_points ?? [
                                    ['location' => 'Farm A - Collection Center', 'expected_quantity' => 150, 'collected_quantity' => 145, 'arrival_time' => '06:00', 'actual_arrival_time' => '06:05'],
                                    ['location' => 'Farm B - Dairy Cooperative', 'expected_quantity' => 200, 'collected_quantity' => 195, 'arrival_time' => '06:30', 'actual_arrival_time' => '06:35'],
                                    ['location' => 'Farm C - Collection Point', 'expected_quantity' => 120, 'collected_quantity' => 118, 'arrival_time' => '07:00', 'actual_arrival_time' => '07:10']
                                ];
                                if (is_string($collectionPoints)) {
                                    $collectionPoints = json_decode($collectionPoints, true) ?? [];
                                }
                            @endphp
                            @foreach($collectionPoints as $point)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $point['location'] ?? 'Unknown Location' }}</div>
                                </td>
                                <td>{{ number_format($point['expected_quantity'] ?? 0, 1) }}L</td>
                                <td>
                                    <span class="fw-bold">{{ number_format($point['collected_quantity'] ?? $point['expected_quantity'] ?? 0, 1) }}L</span>
                                </td>
                                <td>
                                    <div>Expected: {{ $point['arrival_time'] ?? '00:00' }}</div>
                                    @if(isset($point['actual_arrival_time']))
                                    <div class="text-muted">Actual: {{ $point['actual_arrival_time'] }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $expected = $point['expected_quantity'] ?? 0;
                                        $collected = $point['collected_quantity'] ?? $expected;
                                        $performance = $expected > 0 ? ($collected / $expected) * 100 : 100;
                                        $performanceColor = $performance >= 95 ? 'success' : ($performance >= 85 ? 'warning' : 'danger');
                                    @endphp
                                    <div class="performance-indicator">
                                        <span class="badge bg-{{ $performanceColor }}">{{ number_format($performance, 1) }}%</span>
                                        <div class="progress mt-1" style="height: 4px;">
                                            <div class="progress-bar bg-{{ $performanceColor }}" style="width: {{ min($performance, 100) }}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Performance Analytics -->
        <div class="dashboard-card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line text-info me-2"></i>
                    Performance Analytics
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="performance-chart">
                            <canvas id="collectionChart" style="height: 200px;"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="performance-metrics">
                            <div class="metric-item">
                                <div class="metric-label">Collection Efficiency</div>
                                <div class="metric-value text-success">96.8%</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 96.8%"></div>
                                </div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">Route Completion</div>
                                <div class="metric-value text-info">{{ $transportation->status == 'completed' ? '100%' : ($transportation->status == 'in_progress' ? '60%' : '0%') }}</div>
                                <small class="text-muted">{{ count($collectionPoints) }} stops planned</small>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">Time Performance</div>
                                <div class="metric-value text-warning">+5 min</div>
                                <small class="text-muted">Average delay per stop</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Capacity & Load Information -->
        <div class="dashboard-card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Capacity & Load</h6>
            </div>
            <div class="card-body">
                @php
                    $vehicleCapacity = $transportation->vehicle_capacity ?? 500;
                    $expectedLoad = collect($collectionPoints)->sum('expected_quantity');
                    $totalCollected = collect($collectionPoints)->sum('collected_quantity') ?: $expectedLoad;
                    $capacityUsed = ($totalCollected / $vehicleCapacity) * 100;
                @endphp
                <div class="capacity-summary">
                    <div class="summary-item">
                        <div class="summary-icon">
                            <i class="fas fa-truck text-primary"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-value">{{ number_format($vehicleCapacity) }}L</div>
                            <div class="summary-label">Vehicle Capacity</div>
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-icon">
                            <i class="fas fa-weight text-success"></i>
                        </div>
                        <div class="summary-content">
                            <div class="summary-value">{{ number_format($totalCollected, 1) }}L</div>
                            <div class="summary-label">{{ $transportation->status == 'completed' ? 'Total Collected' : 'Expected Load' }}</div>
                        </div>
                    </div>

                    <div class="capacity-indicator mt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Capacity Usage</span>
                            <span class="fw-bold">{{ number_format($capacityUsed, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar {{ $capacityUsed > 90 ? 'bg-warning' : 'bg-success' }}" style="width: {{ min($capacityUsed, 100) }}%"></div>
                        </div>
                        <small class="text-muted mt-1">
                            {{ $capacityUsed > 90 ? 'Near capacity' : 'Good capacity usage' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cost Information -->
        <div class="dashboard-card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Cost Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="cost-summary">
                    @php
                        $totalDistance = $transportation->actual_distance ?? $transportation->total_distance ?? 45.5;
                        $fuelCostPerKm = $transportation->fuel_cost_per_km ?? 0.15;
                        $fuelCost = $transportation->actual_fuel_cost ?? ($totalDistance * $fuelCostPerKm);
                        $driverCost = 50;
                        $totalCost = $transportation->total_cost ?? ($fuelCost + $driverCost);
                    @endphp
                    <div class="cost-item">
                        <span>Distance Covered:</span>
                        <span class="fw-bold">{{ number_format($totalDistance, 1) }} km</span>
                    </div>
                    <div class="cost-item">
                        <span>Fuel Cost:</span>
                        <span class="fw-bold">${{ number_format($fuelCost, 2) }}</span>
                    </div>
                    <div class="cost-item">
                        <span>Driver Cost:</span>
                        <span class="fw-bold">${{ number_format($driverCost, 2) }}</span>
                    </div>
                    @if($transportation->fuel_consumed)
                    <div class="cost-item">
                        <span>Fuel Consumed:</span>
                        <span class="fw-bold">{{ number_format($transportation->fuel_consumed, 1) }}L</span>
                    </div>
                    @endif
                    <div class="cost-item border-top pt-2 mt-2">
                        <span class="fw-bold">Total Cost:</span>
                        <span class="fw-bold text-primary">${{ number_format($totalCost, 2) }}</span>
                    </div>
                    <div class="cost-item">
                        <span>Cost per Liter:</span>
                        <span class="fw-bold text-success">${{ number_format($totalCost / max($totalCollected, 1), 3) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Route Timeline -->
        @if($transportation->status !== 'scheduled')
        <div class="dashboard-card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Route Timeline</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Departure</div>
                            <div class="timeline-time">{{ $transportation->actual_departure_time ?? $transportation->departure_time ?? '05:00' }}</div>
                        </div>
                    </div>
                    
                    @foreach($collectionPoints as $index => $point)
                    <div class="timeline-item {{ $transportation->status == 'completed' || ($transportation->status == 'in_progress' && $index < 2) ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="timeline-title">{{ $point['location'] }}</div>
                            <div class="timeline-time">{{ $point['actual_arrival_time'] ?? $point['arrival_time'] ?? '00:00' }}</div>
                            <small class="text-muted">{{ number_format($point['collected_quantity'] ?? $point['expected_quantity'] ?? 0, 1) }}L collected</small>
                        </div>
                    </div>
                    @endforeach

                    <div class="timeline-item {{ $transportation->status == 'completed' ? 'completed' : '' }}">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="timeline-title">Return</div>
                            <div class="timeline-time">{{ $transportation->actual_return_time ?? $transportation->expected_return_time ?? '14:00' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="dashboard-card">
            <div class="card-header">
                <h6 class="card-title mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="{{ route('milk-transportations.edit', $transportation->id ?? 1) }}" class="action-btn">
                        <i class="fas fa-edit"></i>
                        <span>Edit Transportation</span>
                    </a>
                    <a href="#" onclick="printTransportReport()" class="action-btn">
                        <i class="fas fa-print"></i>
                        <span>Print Report</span>
                    </a>
                    <a href="#" onclick="exportTransportData()" class="action-btn">
                        <i class="fas fa-download"></i>
                        <span>Export Data</span>
                    </a>
                    <a href="{{ route('milk-transportations.create') }}" class="action-btn">
                        <i class="fas fa-plus"></i>
                        <span>New Transportation</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Collection performance chart
const ctx = document.getElementById('collectionChart').getContext('2d');
const collectionChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Collected', 'Shortfall'],
        datasets: [{
            data: [{{ $totalCollected }}, {{ max(0, $expectedLoad - $totalCollected) }}],
            backgroundColor: ['#28a745', '#dc3545'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        cutout: '70%'
    }
});

// Action functions
function printTransportReport() {
    window.print();
}

function exportTransportData() {
    const data = {
        transportation_id: {{ $transportation->id ?? 1 }},
        route_name: '{{ $transportation->route_name ?? "North District Route" }}',
        transportation_date: '{{ $transportation->transportation_date ? $transportation->transportation_date->format("Y-m-d") : date("Y-m-d") }}',
        status: '{{ $transportation->status ?? "scheduled" }}',
        total_collected: {{ $totalCollected }},
        vehicle_capacity: {{ $vehicleCapacity }},
        total_cost: {{ $totalCost }}
    };
    
    const dataStr = JSON.stringify(data, null, 2);
    const dataBlob = new Blob([dataStr], {type: 'application/json'});
    
    const link = document.createElement('a');
    link.href = window.URL.createObjectURL(dataBlob);
    link.download = 'transportation_{{ $transportation->id ?? 1 }}_{{ $transportation->transportation_date ? $transportation->transportation_date->format("Y_m_d") : date("Y_m_d") }}.json';
    link.click();
}
</script>
@endsection

@section('css')
<style>
.detail-group {
    margin-bottom: 1.5rem;
}

.detail-label {
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
    display: block;
    font-weight: 500;
}

.detail-value {
    font-weight: 500;
    color: #212529;
}

.transportation-badges .badge {
    font-size: 0.75rem;
}

.performance-indicator {
    min-width: 100px;
}

.summary-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f8f9fa;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
    flex-shrink: 0;
}

.summary-value {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.summary-label {
    font-size: 0.875rem;
    color: #6c757d;
}

.cost-summary .cost-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.capacity-indicator .progress {
    border-radius: 6px;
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

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
}

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 0.375rem;
    text-decoration: none;
    color: #212529;
    transition: all 0.2s ease;
    text-align: center;
}

.action-btn:hover {
    background: #e9ecef;
    color: #007bff;
    transform: translateY(-1px);
}

.action-btn i {
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
}

.action-btn span {
    font-size: 0.875rem;
    font-weight: 500;
}

.performance-metrics {
    padding: 1rem;
}

.metric-item {
    margin-bottom: 1rem;
}

.metric-item:last-child {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .quick-actions {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
