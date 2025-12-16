@extends('layouts.dashboard')

@section('title', 'Employee Training')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-graduation-cap mr-2"></i>Employee Training</h1>
            <p class="text-muted mb-0">Manage employee training and development programs</p>
        </div>
        <div>
            <a href="{{ route('employee-trainings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Schedule New Training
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
                    <i class="fas fa-graduation-cap"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Trainings</span>
                    <span class="info-box-number">{{ $totalTrainings ?? '24' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> 15%
                        </span>
                        vs last month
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
                    <span class="info-box-text">Completed</span>
                    <span class="info-box-number">{{ $completedTrainings ?? '18' }}</span>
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
                    <i class="fas fa-play"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">In Progress</span>
                    <span class="info-box-number">{{ $inProgressTrainings ?? '4' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 17%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-caret-up"></i> 2
                        </span>
                        from yesterday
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
                    <span class="info-box-text">Scheduled</span>
                    <span class="info-box-number">{{ $scheduledTrainings ?? '2' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 8%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-caret-up"></i> Next week
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-md-8">
            <!-- Training Programs Table -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i>
                        Training Programs
                    </h3>
                    <div class="card-tools">
                        <div class="d-flex">
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="employee_filter">
                                <option value="">All Employees</option>
                                @if(isset($employees))
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->first_name }} {{ $employee->last_name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="training_type_filter">
                                <option value="">All Types</option>
                                <option value="orientation" {{ request('training_type') == 'orientation' ? 'selected' : '' }}>Orientation</option>
                                <option value="safety" {{ request('training_type') == 'safety' ? 'selected' : '' }}>Safety</option>
                                <option value="technical" {{ request('training_type') == 'technical' ? 'selected' : '' }}>Technical</option>
                                <option value="leadership" {{ request('training_type') == 'leadership' ? 'selected' : '' }}>Leadership</option>
                            </select>
                            <select class="form-control form-control-sm mr-2" style="width: 120px;" name="status_filter">
                                <option value="">All Status</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Training ID</th>
                                    <th>Employee</th>
                                    <th>Program</th>
                                    <th>Type</th>
                                    <th>Schedule</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trainings ?? [] as $training)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-graduation-cap text-white"></i>
                                            </div>
                                            <div>
                                                <div class="font-weight-bold">#TR{{ str_pad($training->id ?? 1, 4, '0', STR_PAD_LEFT) }}</div>
                                                <small class="text-muted">{{ $training->created_at ? $training->created_at->format('M d, Y') : date('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $training->employee->first_name ?? 'John' }} {{ $training->employee->last_name ?? 'Doe' }}</div>
                                            <small class="text-muted">{{ $training->employee->employee_id ?? 'EMP-001' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="font-weight-bold">{{ $training->training_name ?? 'Safety Training Program' }}</div>
                                            @if($training->trainer ?? 'Dr. Smith')
                                                <small class="text-muted">Trainer: {{ $training->trainer ?? 'Dr. Smith' }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-light">
                                            {{ ucfirst(str_replace('_', ' ', $training->training_type ?? 'safety')) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $training->start_date ? $training->start_date->format('M d, Y') : date('M d, Y') }}</div>
                                            @if($training->end_date ?? true)
                                                <small class="text-muted">to {{ $training->end_date ? $training->end_date->format('M d, Y') : date('M d, Y', strtotime('+7 days')) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php $status = $training->status ?? 'scheduled'; @endphp
                                        <span class="badge badge-{{ $status == 'completed' ? 'success' : ($status == 'in_progress' ? 'info' : ($status == 'scheduled' ? 'warning' : 'secondary')) }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php $progress = $training->completion_percentage ?? ($status == 'completed' ? 100 : ($status == 'in_progress' ? 45 : 0)); @endphp
                                        @if($progress > 0)
                                            <div class="progress" style="height: 8px; width: 60px;">
                                                <div class="progress-bar bg-{{ $progress == 100 ? 'success' : 'info' }}" style="width: {{ $progress }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $progress }}%</small>
                                        @else
                                            <span class="text-muted">Not Started</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employee-trainings.show', $training->id ?? 1) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employee-trainings.edit', $training->id ?? 1) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($status == 'scheduled')
                                            <button class="btn btn-sm btn-success" onclick="startTraining({{ $training->id ?? 1 }})">
                                                <i class="fas fa-play"></i>
                                            </button>
                                            @endif
                                            @if($status == 'in_progress')
                                            <button class="btn btn-sm btn-primary" onclick="markCompleted({{ $training->id ?? 1 }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            @endif
                                            @if($status != 'completed')
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $training->id ?? 1 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-center">
                                            <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No Training Programs Found</h5>
                                            <p class="text-muted">Start by scheduling your first employee training program.</p>
                                            <a href="{{ route('employee-trainings.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus mr-2"></i>Schedule First Training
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
                    <div class="float-right">
                        <small class="text-muted">
                            Showing {{ count($trainings ?? []) }} training programs
                        </small>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-md-8 -->

        <div class="col-md-4">
            <!-- Training Calendar -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Training Calendar
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="training-calendar bg-light rounded p-4 text-center" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                        <div>
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h6>Training Schedule</h6>
                            <p class="text-muted mb-3">Upcoming training sessions and deadlines</p>
                            <div class="d-flex justify-content-center">
                                <div class="mr-3">
                                    <span class="badge badge-warning">{{ $scheduledTrainings ?? '2' }}</span>
                                    <small class="text-muted ml-1">Scheduled</small>
                                </div>
                                <div>
                                    <span class="badge badge-info">{{ $inProgressTrainings ?? '4' }}</span>
                                    <small class="text-muted ml-1">In Progress</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Active Training Sessions -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-play-circle mr-1"></i>
                        Active Sessions
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="active-sessions">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">Safety Training</div>
                                <div class="text-muted small">John Smith - EMP-001</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: 60%"></div>
                                </div>
                                <small class="text-muted">60% Complete</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">Equipment Operation</div>
                                <div class="text-muted small">Jane Doe - EMP-002</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-warning" style="width: 30%"></div>
                                </div>
                                <small class="text-muted">30% Complete</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="font-weight-bold">Leadership Development</div>
                                <div class="text-muted small">Mike Johnson - EMP-003</div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <small class="text-muted">85% Complete</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-success">
                        <i class="fas fa-eye mr-1"></i>View All Sessions
                    </button>
                </div>
            </div>
            <!-- /.card -->

            <!-- Training Summary -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        This Month's Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $inProgressTrainings ?? '4' }}</h5>
                                <span class="description-text text-info">IN PROGRESS</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $completedTrainings ?? '18' }}</h5>
                                <span class="description-text text-success">COMPLETED</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 text-center">
                            <div class="description-block border-right">
                                <h5 class="description-header">{{ $scheduledTrainings ?? '2' }}</h5>
                                <span class="description-text">SCHEDULED</span>
                            </div>
                        </div>
                        <div class="col-6 text-center">
                            <div class="description-block">
                                <h5 class="description-header">{{ $totalTrainings ?? '24' }}</h5>
                                <span class="description-text">TOTAL</span>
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

<!-- Start Training Modal -->
<div class="modal fade" id="startTrainingModal" tabindex="-1" role="dialog" aria-labelledby="startTrainingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="startTrainingModalLabel">
                    <i class="fas fa-play-circle mr-2"></i>Start Training Program
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-graduation-cap fa-3x text-success mb-3"></i>
                                <h6 class="card-title">Training Program</h6>
                                <p class="card-text" id="trainingName">Loading...</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h6><i class="fas fa-info-circle text-info mr-2"></i>Training Details</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="30%">Employee:</th>
                                <td id="employeeName">Loading...</td>
                            </tr>
                            <tr>
                                <th>Training Type:</th>
                                <td id="trainingType">Loading...</td>
                            </tr>
                            <tr>
                                <th>Start Date:</th>
                                <td id="startDate">Loading...</td>
                            </tr>
                            <tr>
                                <th>End Date:</th>
                                <td id="endDate">Loading...</td>
                            </tr>
                            <tr>
                                <th>Trainer:</th>
                                <td id="trainer">Loading...</td>
                            </tr>
                        </table>
                        
                        <div class="alert alert-info">
                            <h6><i class="fas fa-lightbulb mr-2"></i>What happens when you start this training?</h6>
                            <ul class="mb-0">
                                <li>Training status will change to <strong>"In Progress"</strong></li>
                                <li>Progress tracking will be activated</li>
                                <li>Employee will be notified about the training start</li>
                                <li>Training timeline will begin</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-success" id="confirmStartTraining">
                    <i class="fas fa-play mr-2"></i>Start Training Program
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Training Modal -->
<div class="modal fade" id="deleteTrainingModal" tabindex="-1" role="dialog" aria-labelledby="deleteTrainingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteTrainingModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Delete Training Program
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light border-danger">
                            <div class="card-body text-center">
                                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                <h6 class="card-title">Delete Training</h6>
                                <p class="card-text" id="deleteTrainingName">Loading...</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h6><i class="fas fa-info-circle text-danger mr-2"></i>Training Details</h6>
                        <table class="table table-sm">
                            <tr>
                                <th width="30%">Employee:</th>
                                <td id="deleteEmployeeName">Loading...</td>
                            </tr>
                            <tr>
                                <th>Training ID:</th>
                                <td id="deleteTrainingId">Loading...</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td id="deleteTrainingStatus">Loading...</td>
                            </tr>
                            <tr>
                                <th>Schedule:</th>
                                <td id="deleteTrainingSchedule">Loading...</td>
                            </tr>
                        </table>
                        
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Warning: This action cannot be undone!</h6>
                            <ul class="mb-0">
                                <li>All training data will be <strong>permanently deleted</strong></li>
                                <li>Training progress and records will be lost</li>
                                <li>Employee training history will be affected</li>
                                <li>Any certificates or completion records will be removed</li>
                            </ul>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" id="confirmDeleteCheckbox" class="form-check-input">
                                I understand this action is permanent and cannot be undone
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteTraining" disabled>
                    <i class="fas fa-trash mr-2"></i>Delete Training Program
                </button>
            </div>
        </div>
    </div>
</div>

@section('css')
<style>
.training-calendar {
    border: 2px dashed #dee2e6;
}
</style>
@stop

@section('js')
<script>
let currentTrainingId = null;

// Quick actions
function startTraining(id) {
    currentTrainingId = id;
    
    // Find the training row to get details
    const row = event.target.closest('tr');
    const trainingName = row.querySelector('td:nth-child(3) .font-weight-bold').textContent;
    const employeeName = row.querySelector('td:nth-child(2) .font-weight-bold').textContent;
    const trainingType = row.querySelector('td:nth-child(4) .badge').textContent;
    const startDate = row.querySelector('td:nth-child(5) > div').textContent;
    const endDateElement = row.querySelector('td:nth-child(5) small');
    const endDate = endDateElement ? endDateElement.textContent.replace('to ', '') : 'Not specified';
    const trainerElement = row.querySelector('td:nth-child(3) small');
    const trainer = trainerElement ? trainerElement.textContent.replace('Trainer: ', '') : 'Not specified';
    
    // Populate modal with training details
    document.getElementById('trainingName').textContent = trainingName;
    document.getElementById('employeeName').textContent = employeeName;
    document.getElementById('trainingType').textContent = trainingType;
    document.getElementById('startDate').textContent = startDate;
    document.getElementById('endDate').textContent = endDate;
    document.getElementById('trainer').textContent = trainer;
    
    // Show the modal
    $('#startTrainingModal').modal('show');
}

// Handle confirm start training
document.getElementById('confirmStartTraining').addEventListener('click', function() {
    if (currentTrainingId) {
        // Show loading state
        this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Starting...';
        this.disabled = true;
        
        // Get training details from the row
        const row = document.querySelector('button[onclick="startTraining(' + currentTrainingId + ')"]').closest('tr');
        const trainingName = row.querySelector('td:nth-child(3) .font-weight-bold').textContent;
        const employeeId = row.querySelector('td:nth-child(2)').dataset.employeeId || '1'; // fallback
        const startDate = new Date().toISOString().split('T')[0]; // today's date
        
        // Create form to update training status
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/employee-trainings/' + currentTrainingId;
        
        // Add all required fields
        const fields = {
            '_token': document.querySelector('meta[name="csrf-token"]').content,
            '_method': 'PUT',
            'employee_id': employeeId,
            'training_name': trainingName,
            'start_date': startDate,
            'status': 'in_progress'
        };
        
        Object.keys(fields).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
});

// Reset modal when hidden
$('#startTrainingModal').on('hidden.bs.modal', function () {
    document.getElementById('confirmStartTraining').innerHTML = '<i class="fas fa-play mr-2"></i>Start Training Program';
    document.getElementById('confirmStartTraining').disabled = false;
    currentTrainingId = null;
});

function markCompleted(id) {
    if (confirm('Mark this training as completed?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/employee-trainings/' + id;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PUT';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = 'completed';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Delete training functionality
let deleteTrainingId = null;

function confirmDelete(id) {
    deleteTrainingId = id;
    
    // Find the training row to get details
    const row = event.target.closest('tr');
    const trainingName = row.querySelector('td:nth-child(3) .font-weight-bold').textContent;
    const employeeName = row.querySelector('td:nth-child(2) .font-weight-bold').textContent;
    const trainingId = row.querySelector('td:nth-child(1) .font-weight-bold').textContent;
    const status = row.querySelector('td:nth-child(6) .badge').textContent;
    const startDate = row.querySelector('td:nth-child(5) > div').textContent;
    const endDateElement = row.querySelector('td:nth-child(5) small');
    const schedule = startDate + (endDateElement ? ' - ' + endDateElement.textContent.replace('to ', '') : '');
    
    // Populate delete modal with training details
    document.getElementById('deleteTrainingName').textContent = trainingName;
    document.getElementById('deleteEmployeeName').textContent = employeeName;
    document.getElementById('deleteTrainingId').textContent = trainingId;
    document.getElementById('deleteTrainingStatus').innerHTML = '<span class="badge badge-' + (status.toLowerCase().includes('completed') ? 'success' : (status.toLowerCase().includes('progress') ? 'info' : 'warning')) + '">' + status + '</span>';
    document.getElementById('deleteTrainingSchedule').textContent = schedule;
    
    // Reset checkbox and button state
    document.getElementById('confirmDeleteCheckbox').checked = false;
    document.getElementById('confirmDeleteTraining').disabled = true;
    
    // Show the delete modal
    $('#deleteTrainingModal').modal('show');
}

// Handle checkbox change for delete confirmation
document.getElementById('confirmDeleteCheckbox').addEventListener('change', function() {
    document.getElementById('confirmDeleteTraining').disabled = !this.checked;
});

// Handle confirm delete training
document.getElementById('confirmDeleteTraining').addEventListener('click', function() {
    if (deleteTrainingId && document.getElementById('confirmDeleteCheckbox').checked) {
        // Show loading state
        this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Deleting...';
        this.disabled = true;
        
        // Create form to delete training
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/employee-trainings/' + deleteTrainingId;
        form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
            '<input type="hidden" name="_token" value="' + document.querySelector('meta[name="csrf-token"]').content + '">';
        document.body.appendChild(form);
        form.submit();
    }
});

// Reset delete modal when hidden
$('#deleteTrainingModal').on('hidden.bs.modal', function () {
    document.getElementById('confirmDeleteTraining').innerHTML = '<i class="fas fa-trash mr-2"></i>Delete Training Program';
    document.getElementById('confirmDeleteTraining').disabled = true;
    document.getElementById('confirmDeleteCheckbox').checked = false;
    deleteTrainingId = null;
});

// Filter functionality
if (document.querySelector('select[name="employee_filter"]')) {
    document.querySelector('select[name="employee_filter"]').addEventListener('change', function() {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('employee_id', this.value);
        } else {
            params.delete('employee_id');
        }
        window.location.search = params.toString();
    });
}

if (document.querySelector('select[name="training_type_filter"]')) {
    document.querySelector('select[name="training_type_filter"]').addEventListener('change', function() {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('training_type', this.value);
        } else {
            params.delete('training_type');
        }
        window.location.search = params.toString();
    });
}

if (document.querySelector('select[name="status_filter"]')) {
    document.querySelector('select[name="status_filter"]').addEventListener('change', function() {
        const params = new URLSearchParams(window.location.search);
        if (this.value) {
            params.set('status', this.value);
        } else {
            params.delete('status');
        }
        window.location.search = params.toString();
    });
}
</script>
@stop
