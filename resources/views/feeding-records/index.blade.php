@extends('layouts.dashboard')

@section('title', 'Feeding Records')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-utensils mr-2"></i>Feeding Records</h1>
            <p class="text-muted mb-0">Track and manage cattle feeding schedules and nutritional requirements</p>
        </div>
        <div>
            <a href="{{ route('feeding-records.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Record Feeding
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
                    <i class="fas fa-utensils"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Feedings</span>
                    <span class="info-box-number">{{ $todaysFeedings ?? '142' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 95%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> 95%
                        </span>
                        completed
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight-hanging"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Consumed</span>
                    <span class="info-box-number">{{ $feedConsumed ?? '2,850' }}kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 88%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Normal range
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Feed Time</span>
                    <span class="info-box-number">{{ $avgFeedTime ?? '45' }}min</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-stopwatch"></i> Efficient
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Missed Feedings</span>
                    <span class="info-box-number">{{ $missedFeedings ?? '7' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 15%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Need attention
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Feeding Records Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Feeding Schedule
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="missed" {{ request('status') == 'missed' ? 'selected' : '' }}>Missed</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="feed_filter">
                                <option value="">All Feeds</option>
                                <option value="concentrate" {{ request('feed') == 'concentrate' ? 'selected' : '' }}>Concentrate</option>
                                <option value="hay" {{ request('feed') == 'hay' ? 'selected' : '' }}>Hay</option>
                                <option value="silage" {{ request('feed') == 'silage' ? 'selected' : '' }}>Silage</option>
                            </select>
                            <input type="text" class="form-control form-control-sm" name="search" placeholder="Search records..." value="{{ request('search') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Feeding Info</th>
                                    <th>Animal</th>
                                    <th>Feed Type</th>
                                    <th>Amount</th>
                                    <th>Schedule</th>
                                    <th>Fed By</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feedingRecords ?? [] as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-utensils text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">FR-{{ $record->id ?? '001' }}</div>
                                                <small class="text-muted">{{ $record->feeding_date->format('M d, Y') }} ({{ ucfirst($record->feeding_time) }})</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->cow->tag_number ?? 'KS-001' }}</div>
                                            <small class="text-muted">{{ $record->cow->name ?? 'Holstein Cow' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge badge-info">{{ $record->feed->name ?? 'Dairy Concentrate' }}</span>
                                            <div class="text-muted small mt-1">{{ $record->feed->type ?? 'Concentrate' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->quantity ?? '5.5' }}kg</div>
                                            <small class="text-muted">
                                                @php $quantity = $record->quantity ?? 5.5; @endphp
                                                @if($quantity >= 6)
                                                    <span class="text-success">High portion</span>
                                                @elseif($quantity >= 4)
                                                    <span class="text-info">Normal portion</span>
                                                @else
                                                    <span class="text-warning">Light portion</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->scheduled_time ? $record->scheduled_time->format('H:i') : '06:30' }}</div>
                                            <small class="text-muted">{{ $record->meal_type ?? 'Morning Feed' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $record->employee->name ?? 'John Doe' }}</div>
                                            <small class="text-muted">{{ $record->employee->role ?? 'Feeder' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $status = $record->status ?? 'completed';
                                            $statusColors = [
                                                'completed' => 'success',
                                                'pending' => 'warning',
                                                'missed' => 'danger',
                                                'partial' => 'info'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('feeding-records.show', $record->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('feeding-records.edit', $record->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $record->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Feeding Records Found</h5>
                                            <p class="text-muted">Start recording feeding activities to track nutrition management.</p>
                                            <a href="{{ route('feeding-records.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Record First Feeding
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportRecords()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printRecords()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($feedingRecords ?? []) }} feeding records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Feeding Schedule Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Feeding Distribution
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="feeding-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="feedingChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Today's Schedule -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Today's Schedule
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="todays-schedule">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">06:00 AM - Morning Feed</div>
                                <div class="text-muted small">45 cattle • Concentrate + Hay</div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Completed</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-info">12:00 PM - Midday Feed</div>
                                <div class="text-muted small">45 cattle • Silage</div>
                                <small class="text-info"><i class="fas fa-clock"></i> In progress</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">06:00 PM - Evening Feed</div>
                                <div class="text-muted small">45 cattle • Concentrate + Minerals</div>
                                <small class="text-warning"><i class="fas fa-hourglass-half"></i> Scheduled</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('feeding-records.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Add Record
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feed Consumption Stats -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Feed Statistics
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">142</h5>
                                <span class="description-text text-primary">TODAY</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">2,850kg</h5>
                                <span class="description-text text-success">CONSUMED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">45min</h5>
                                <span class="description-text">AVG TIME</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">7</h5>
                                <span class="description-text text-warning">MISSED</span>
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
@stop

@section('css')
<style>
.feeding-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Feeding Distribution Chart
$(function() {
    var ctx = document.getElementById('feedingChart').getContext('2d');
    var feedingChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'Missed', 'Partial'],
            datasets: [{
                data: [142, 15, 7, 3],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#17a2b8'],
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

// Quick actions
function confirmDelete(recordId) {
    if (confirm('Are you sure you want to delete this feeding record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/feeding-records/' + recordId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportRecords() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printRecords() {
    window.print();
}

// Filter functionality
document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('status', this.value);
    } else {
        params.delete('status');
    }
    window.location.search = params.toString();
});

document.querySelector('select[name="feed_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('feed', this.value);
    } else {
        params.delete('feed');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="search"]').addEventListener('keypress', function(e) {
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
</script>
@stop
