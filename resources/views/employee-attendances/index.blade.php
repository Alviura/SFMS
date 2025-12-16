@extends('layouts.dashboard')

@section('title', 'Employee Attendance')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-calendar-check mr-2"></i>Employee Attendance</h1>
            <p class="text-muted mb-0">Track and manage employee attendance, working hours, and time records</p>
        </div>
        <div>
            <a href="{{ route('employee-attendances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Mark Attendance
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
                    <i class="fas fa-users"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Present Today</span>
                    <span class="info-box-number">{{ $presentToday ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> 75%
                        </span>
                        attendance rate
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Hours</span>
                    <span class="info-box-number">{{ $totalHours ?? '192' }}hrs</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Good productivity
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-hourglass-half"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Late Arrivals</span>
                    <span class="info-box-number">{{ $lateArrivals ?? '3' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 12%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clock"></i> 12% late
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-user-times"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Absent</span>
                    <span class="info-box-number">{{ $absentToday ?? '8' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 25%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i> Monitor closely
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Attendance Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Attendance Records
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="department_filter">
                                <option value="">All Departments</option>
                                <option value="livestock" {{ request('department') == 'livestock' ? 'selected' : '' }}>Livestock</option>
                                <option value="farming" {{ request('department') == 'farming' ? 'selected' : '' }}>Farming</option>
                                <option value="administration" {{ request('department') == 'administration' ? 'selected' : '' }}>Administration</option>
                            </select>
                            <input type="date" class="form-control form-control-sm" name="date_filter" value="{{ request('date') ?? date('Y-m-d') }}" style="width: 140px;">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Total Hours</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances ?? [] as $attendance)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">{{ $attendance->employee->first_name ?? 'John' }} {{ $attendance->employee->last_name ?? 'Doe' }}</div>
                                                <small class="text-muted">{{ $attendance->employee->employee_id ?? 'EMP-001' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $attendance->employee->department ?? 'Livestock' }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '08:00' }}</div>
                                            <small class="text-muted">{{ $attendance->attendance_date ? $attendance->attendance_date->format('M d, Y') : 'Today' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @if($attendance->check_out_time ?? false)
                                                <div class="font-weight-bold">{{ $attendance->check_out_time->format('H:i') }}</div>
                                                <small class="text-success"><i class="fas fa-check-circle"></i> Completed</small>
                                            @else
                                                <div class="text-muted">--:--</div>
                                                <small class="text-warning"><i class="fas fa-clock"></i> Working</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @php 
                                                $hours = $attendance->total_hours ?? 8.5;
                                                $status = $attendance->status ?? 'present';
                                            @endphp
                                            <div class="font-weight-bold">{{ number_format($hours, 1) }}h</div>
                                            <small class="text-muted">
                                                @if($hours >= 8)
                                                    <span class="text-success">Full day</span>
                                                @elseif($hours >= 4)
                                                    <span class="text-info">Partial day</span>
                                                @else
                                                    <span class="text-warning">Short day</span>
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $statusColors = [
                                                'present' => 'success',
                                                'absent' => 'danger', 
                                                'late' => 'warning',
                                                'sick_leave' => 'info',
                                                'vacation' => 'secondary'
                                            ];
                                            $statusColor = $statusColors[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employee-attendances.show', $attendance->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employee-attendances.edit', $attendance->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $attendance->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Attendance Records Found</h5>
                                            <p class="text-muted">Start tracking employee attendance and working hours.</p>
                                            <a href="{{ route('employee-attendances.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Mark First Attendance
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
                            <button class="btn btn-sm btn-outline-success" onclick="exportAttendance()">
                                <i class="fas fa-download mr-1"></i>Export
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="printAttendance()">
                                <i class="fas fa-print mr-1"></i>Print
                            </button>
                        </div>
                    </div>
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($attendances ?? []) }} attendance records
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Attendance Chart -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Attendance Summary
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="attendance-chart" style="height: 250px; display: flex; align-items: center; justify-content: center; border: 2px dashed #dee2e6; border-radius: 0.25rem;">
                        <div>
                            <canvas id="attendanceChart" style="width: 100%; height: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Today's Status -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Today's Status
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="todays-status">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-success">Present</div>
                                <div class="text-muted small">24 employees checked in</div>
                                <small class="text-success"><i class="fas fa-check-circle"></i> 75% attendance</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-warning">Late Arrivals</div>
                                <div class="text-muted small">3 employees came late</div>
                                <small class="text-warning"><i class="fas fa-clock"></i> Monitor punctuality</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold text-danger">Absent</div>
                                <div class="text-muted small">8 employees absent</div>
                                <small class="text-danger"><i class="fas fa-user-times"></i> Follow up required</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('employee-attendances.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-plus mr-1"></i>Mark Attendance
                    </a>
                </div>
            </div>
            <!-- /.card -->

            <!-- Attendance Statistics -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Attendance Stats
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">24</h5>
                                <span class="description-text text-success">PRESENT</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">192h</h5>
                                <span class="description-text text-primary">TOTAL</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">3</h5>
                                <span class="description-text text-warning">LATE</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">8</h5>
                                <span class="description-text text-danger">ABSENT</span>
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
.attendance-chart {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
// Attendance Chart
$(function() {
    var ctx = document.getElementById('attendanceChart').getContext('2d');
    var attendanceChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'On Leave'],
            datasets: [{
                data: [24, 8, 3, 2],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107', '#17a2b8'],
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
function confirmDelete(attendanceId) {
    if (confirm('Are you sure you want to delete this attendance record? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/employee-attendances/' + attendanceId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function exportAttendance() {
    const params = new URLSearchParams(window.location.search);
    params.set('export', 'csv');
    window.location.search = params.toString();
}

function printAttendance() {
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

document.querySelector('select[name="department_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('department', this.value);
    } else {
        params.delete('department');
    }
    window.location.search = params.toString();
});

document.querySelector('input[name="date_filter"]').addEventListener('change', function() {
    const params = new URLSearchParams(window.location.search);
    if (this.value) {
        params.set('date', this.value);
    } else {
        params.delete('date');
    }
    window.location.search = params.toString();
});
</script>
@stop
