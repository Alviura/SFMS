@extends('layouts.dashboard')

@section('title', 'Create Production Cycle')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-sync-alt mr-2"></i>Create Production Cycle</h1>
            <p class="text-muted mb-0">Plan and initiate a new production cycle with comprehensive planning and target setting</p>
        </div>
        <div>
            <a href="{{ route('poultry.cycles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Cycles
            </a>
        </div>
    </div>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <h5><i class="icon fas fa-ban"></i> Validation Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-primary elevation-1">
                    <i class="fas fa-sync-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cycles</span>
                    <span class="info-box-number">{{ $totalCycles ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> All time
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-play-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Cycles</span>
                    <span class="info-box-number">{{ $activeCycles ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-spinner"></i> In progress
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
                    <span class="info-box-text">Planned Cycles</span>
                    <span class="info-box-number">{{ $plannedCycles ?? 0 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-calendar-alt"></i> Upcoming
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Target Birds</span>
                    <span class="info-box-number">{{ number_format($totalTargetBirds ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-bullseye"></i> Combined target
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Production Cycle Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Production Cycle Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.cycles.store') }}" method="POST" enctype="multipart/form-data" id="cycleForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_id"><i class="fas fa-warehouse mr-1"></i>Farm <span class="text-danger">*</span></label>
                                    <select name="farm_id" id="farm_id" class="form-control select2 @error('farm_id') is-invalid @enderror" required>
                                        <option value="">Select Farm</option>
                                        @foreach($farms as $farm)
                                            <option value="{{ $farm->id }}" data-code="{{ $farm->code }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->name }} ({{ $farm->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('farm_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Select the farm for this production cycle</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_type"><i class="fas fa-tag mr-1"></i>Cycle Type <span class="text-danger">*</span></label>
                                    <select name="cycle_type" id="cycle_type" class="form-control select2 @error('cycle_type') is-invalid @enderror" required>
                                        <option value="">Select Type</option>
                                        <option value="broiler" {{ old('cycle_type') == 'broiler' ? 'selected' : '' }}>Broiler (Meat Production)</option>
                                        <option value="layer" {{ old('cycle_type') == 'layer' ? 'selected' : '' }}>Layer (Egg Production)</option>
                                        <option value="mixed" {{ old('cycle_type') == 'mixed' ? 'selected' : '' }}>Mixed (Both Types)</option>
                                    </select>
                                    @error('cycle_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_name"><i class="fas fa-signature mr-1"></i>Cycle Name <span class="text-danger">*</span></label>
                                    <input type="text" name="cycle_name" id="cycle_name" class="form-control @error('cycle_name') is-invalid @enderror" value="{{ old('cycle_name') }}" placeholder="e.g., Q1 2025 Broiler Production" required>
                                    @error('cycle_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Descriptive name for this production cycle</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cycle_number"><i class="fas fa-barcode mr-1"></i>Cycle Number <span class="text-danger">*</span></label>
                                    <input type="text" name="cycle_number" id="cycle_number" class="form-control @error('cycle_number') is-invalid @enderror" value="{{ old('cycle_number') }}" placeholder="e.g., CYC-2025-001" required>
                                    @error('cycle_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Unique identifier for tracking</small>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline & Targets -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-calendar-alt mr-2"></i>Timeline & Targets</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date"><i class="fas fa-play mr-1"></i>Start Date <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                                    @error('start_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">When the cycle begins</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_end_date"><i class="fas fa-stop mr-1"></i>Expected End Date</label>
                                    <input type="date" name="expected_end_date" id="expected_end_date" class="form-control @error('expected_end_date') is-invalid @enderror" value="{{ old('expected_end_date') }}">
                                    @error('expected_end_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Projected completion date (auto-calculated)</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="duration_display"><i class="fas fa-hourglass-half mr-1"></i>Estimated Duration</label>
                                    <input type="text" id="duration_display" class="form-control bg-light" readonly placeholder="Auto-calculated">
                                    <small class="form-text text-muted">Based on cycle type and dates. Target birds will be tracked through batches.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Operational Status -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-tasks mr-2"></i>Operational Status</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select Status</option>
                                        <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>Planned</option>
                                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Current cycle status</small>
                                </div>
                            </div>
                        </div>

                        <!-- Planning Notes -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-sticky-note mr-2"></i>Planning & Notes</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-file-alt mr-1"></i>Cycle Notes & Planning Details</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="4" placeholder="Production goals, market conditions, special requirements, resource planning, expected challenges, etc...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Document important planning details and objectives</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>Create Production Cycle
                                        </button>
                                        <a href="{{ route('poultry.cycles.index') }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times mr-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Cycle Planning Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Cycle Planning Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="cycle-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Market Analysis</div>
                                <small class="text-muted">Assess demand and pricing before starting</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-boxes text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Resource Planning</div>
                                <small class="text-muted">Ensure feed, medicine, and supplies availability</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-syringe text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Health Planning</div>
                                <small class="text-muted">Schedule vaccinations and health checks</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Labor Planning</div>
                                <small class="text-muted">Ensure adequate staffing throughout</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-dollar-sign text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Financial Planning</div>
                                <small class="text-muted">Budget for all cycle expenses</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cycle Type Information -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Cycle Type Specifications
                    </h3>
                </div>
                <div class="card-body">
                    <div class="cycle-type-info">
                        <div class="mb-3 p-2 border-left border-primary" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-primary mb-1">
                                <i class="fas fa-drumstick-bite mr-1"></i>Broiler Cycles
                            </div>
                            <small class="text-muted">
                                <strong>Duration:</strong> 6-8 weeks (42-56 days)<br>
                                <strong>Focus:</strong> Meat production<br>
                                <strong>Target Weight:</strong> 2.0-3.0 kg<br>
                                <strong>Turnover:</strong> High (6-7 cycles/year)
                            </small>
                        </div>

                        <div class="mb-3 p-2 border-left border-warning" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-warning mb-1">
                                <i class="fas fa-egg mr-1"></i>Layer Cycles
                            </div>
                            <small class="text-muted">
                                <strong>Duration:</strong> 72-80 weeks<br>
                                <strong>Focus:</strong> Egg production<br>
                                <strong>Peak Period:</strong> 22-30 weeks<br>
                                <strong>Production:</strong> Continuous monitoring
                            </small>
                        </div>

                        <div class="p-2 border-left border-success" style="border-left-width: 3px !important;">
                            <div class="font-weight-bold text-success mb-1">
                                <i class="fas fa-sync-alt mr-1"></i>Mixed Cycles
                            </div>
                            <small class="text-muted">
                                <strong>Type:</strong> Combined operations<br>
                                <strong>Management:</strong> Complex<br>
                                <strong>Benefits:</strong> Diversified income<br>
                                <strong>Planning:</strong> Requires careful coordination
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Success Factors -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Success Factors
                    </h3>
                </div>
                <div class="card-body">
                    <div class="success-factors">
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Critical Success Factors</h6>
                            <ul class="mb-0 pl-3">
                                <li>Quality day-old chicks (DOCs)</li>
                                <li>Nutritious, balanced feed</li>
                                <li>Proper biosecurity measures</li>
                                <li>Optimal environmental conditions</li>
                                <li>Regular health monitoring</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-calendar-check mr-2"></i>Key Milestones</h6>
                            <ul class="mb-0 pl-3">
                                <li>Chick placement (Day 0)</li>
                                <li>First vaccination (Day 1-7)</li>
                                <li>Weight checks (Weekly)</li>
                                <li>Market preparation (Final week)</li>
                                <li>Harvesting/Culling</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Risk Management</h6>
                            <ul class="mb-0 pl-3">
                                <li>Disease outbreak prevention</li>
                                <li>Feed price volatility</li>
                                <li>Market price fluctuations</li>
                                <li>Weather/climate impacts</li>
                                <li>Power supply disruptions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->
@stop

@section('css')
<style>
.cycle-guidelines, .cycle-type-info, .success-factors {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 1rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.btn-lg {
    padding: 0.75rem 1.5rem;
    font-size: 1.1rem;
}

.select2-container {
    width: 100% !important;
}

h5 {
    color: #495057;
    font-weight: 600;
}

.border-left {
    background-color: #f8f9fa;
}

.info-box {
    min-height: 90px;
}

.progress {
    height: 3px;
}

.bg-light {
    background-color: #f8f9fc !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips and select2
    $('[data-toggle="tooltip"]').tooltip();
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Auto-generate cycle number
    function generateCycleNumber() {
        var farmId = $('#farm_id').val();
        var cycleType = $('#cycle_type').val();
        
        if (farmId && cycleType) {
            var farmCode = $('#farm_id option:selected').data('code');
            var year = new Date().getFullYear();
            var typePrefix = cycleType.substring(0, 3).toUpperCase();
            var randomNum = Math.floor(100 + Math.random() * 900);
            
            var cycleNumber = 'CYC-' + farmCode + '-' + typePrefix + '-' + year + '-' + String(randomNum).padStart(3, '0');
            $('#cycle_number').val(cycleNumber);
        }
    }
    
    $('#farm_id, #cycle_type').on('change', function() {
        if (!$('#cycle_number').val() || $('#cycle_number').val().startsWith('CYC-')) {
            generateCycleNumber();
        }
    });
    
    // Auto-calculate expected end date and duration based on cycle type and start date
    function calculateExpectedEndDate() {
        var cycleType = $('#cycle_type').val();
        var startDate = $('#start_date').val();
        
        if (cycleType && startDate) {
            var start = new Date(startDate);
            var expectedEnd = new Date(start);
            var durationWeeks = 0;
            var durationText = '';
            
            // Calculate based on cycle type
            switch(cycleType) {
                case 'broiler':
                    durationWeeks = 7; // 7 weeks (49 days)
                    expectedEnd.setDate(expectedEnd.getDate() + (durationWeeks * 7));
                    durationText = durationWeeks + ' weeks (49 days)';
                    break;
                case 'layer':
                    durationWeeks = 76; // 76 weeks (~18 months)
                    expectedEnd.setDate(expectedEnd.getDate() + (durationWeeks * 7));
                    durationText = durationWeeks + ' weeks (~18 months)';
                    break;
                case 'mixed':
                    durationWeeks = 52; // 1 year default for mixed
                    expectedEnd.setDate(expectedEnd.getDate() + (durationWeeks * 7));
                    durationText = durationWeeks + ' weeks (1 year)';
                    break;
            }
            
            // Format date to YYYY-MM-DD
            var formattedDate = expectedEnd.toISOString().split('T')[0];
            $('#expected_end_date').val(formattedDate);
            $('#duration_display').val(durationText);
        } else {
            $('#expected_end_date').val('');
            $('#duration_display').val('');
        }
    }
    
    $('#cycle_type, #start_date').on('change', calculateExpectedEndDate);
    
    // Cycle type change - provide suggestions
    $('#cycle_type').on('change', function() {
        var cycleType = $(this).val();
        var $targetGroup = $('#target_quantity').closest('.form-group');
        
        // Remove existing suggestions
        $targetGroup.find('.type-suggestion').remove();
        
        if (cycleType) {
            var suggestion = '';
            switch(cycleType) {
                case 'broiler':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical broiler cycle: 10,000 - 100,000 birds</div>';
                    break;
                case 'layer':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Typical layer cycle: 5,000 - 50,000 birds</div>';
                    break;
                case 'mixed':
                    suggestion = '<div class="alert alert-info alert-sm mt-2 type-suggestion">' +
                        '<i class="fas fa-info-circle"></i> Mixed cycles require separate tracking for each type</div>';
                    break;
            }
            $targetGroup.append(suggestion);
        }
    });
    
    // Status change handling
    $('#status').on('change', function() {
        var status = $(this).val();
        var $select = $(this);
        var $group = $(this).closest('.form-group');
        
        $select.removeClass('border-success border-warning border-danger border-info');
        $group.find('.status-info').remove();
        
        var info = '';
        switch(status) {
            case 'planned':
                $select.addClass('border-warning');
                info = '<div class="alert alert-info alert-sm mt-2 status-info">' +
                    '<i class="fas fa-info-circle"></i> Cycle is in planning stage</div>';
                break;
            case 'active':
                $select.addClass('border-success');
                info = '<div class="alert alert-success alert-sm mt-2 status-info">' +
                    '<i class="fas fa-check-circle"></i> Cycle is currently running</div>';
                break;
            case 'completed':
                $select.addClass('border-info');
                info = '<div class="alert alert-info alert-sm mt-2 status-info">' +
                    '<i class="fas fa-flag-checkered"></i> Cycle has been completed</div>';
                break;
            case 'cancelled':
                $select.addClass('border-danger');
                info = '<div class="alert alert-danger alert-sm mt-2 status-info">' +
                    '<i class="fas fa-times-circle"></i> Cycle was cancelled</div>';
                break;
        }
        
        if (info) {
            $group.append(info);
        }
    });
    
    // Start date validation
    $('#start_date').on('change', function() {
        var startDate = new Date($(this).val());
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        var $group = $(this).closest('.form-group');
        
        $group.find('.date-alert').remove();
        
        var daysInPast = Math.floor((today - startDate) / (1000 * 60 * 60 * 24));
        
        if (daysInPast > 30) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 date-alert">' +
                '<i class="fas fa-exclamation-triangle"></i> Start date is more than 30 days in the past</div>');
        } else if (daysInPast < 0 && Math.abs(daysInPast) > 90) {
            $group.append('<div class="alert alert-info alert-sm mt-2 date-alert">' +
                '<i class="fas fa-info-circle"></i> Planning well in advance - good practice!</div>');
        }
    });
    
    // End date validation
    $('#expected_end_date').on('change', function() {
        var endDate = new Date($(this).val());
        var startDate = new Date($('#start_date').val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.end-date-alert').remove();
        
        if (endDate <= startDate) {
            $group.append('<div class="alert alert-danger alert-sm mt-2 end-date-alert">' +
                '<i class="fas fa-times-circle"></i> End date must be after start date</div>');
        } else {
            var daysDiff = Math.floor((endDate - startDate) / (1000 * 60 * 60 * 24));
            var cycleType = $('#cycle_type').val();
            
            if (cycleType === 'broiler' && daysDiff > 70) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 end-date-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Unusually long for a broiler cycle (typical: 42-56 days)</div>');
            } else if (cycleType === 'layer' && daysDiff < 400) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 end-date-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Unusually short for a layer cycle (typical: 500+ days)</div>');
            }
        }
    });
    
    // Target quantity validation
    $('#target_quantity').on('input', function() {
        var quantity = parseInt($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.quantity-alert').remove();
        
        if (!isNaN(quantity)) {
            if (quantity < 1000) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 quantity-alert">' +
                    '<i class="fas fa-exclamation-triangle"></i> Small cycle - consider economies of scale</div>');
            } else if (quantity > 100000) {
                $group.append('<div class="alert alert-info alert-sm mt-2 quantity-alert">' +
                    '<i class="fas fa-info-circle"></i> Large cycle - ensure adequate facilities and resources</div>');
            }
        }
    });
    
    // Form validation
    $('#cycleForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = {
            'farm_id': 'Farm',
            'cycle_type': 'Cycle Type',
            'cycle_name': 'Cycle Name',
            'cycle_number': 'Cycle Number',
            'start_date': 'Start Date',
            'status': 'Status'
        };
        
        $.each(requiredFields, function(field, label) {
            if (!$('#' + field).val()) {
                errorMessages.push(label + ' is required');
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate dates
        var startDate = new Date($('#start_date').val());
        var endDate = $('#expected_end_date').val() ? new Date($('#expected_end_date').val()) : null;
        
        if (endDate && endDate <= startDate) {
            errorMessages.push('Expected end date must be after start date');
            $('#expected_end_date').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            
            // Show error message
            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show">' +
                '<h5><i class="icon fas fa-ban"></i> Validation Error!</h5>' +
                '<ul class="mb-0">';
            
            errorMessages.forEach(function(message) {
                errorHtml += '<li>' + message + '</li>';
            });
            
            errorHtml += '</ul>' +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            
            // Remove existing alerts
            $('.alert-danger').remove();
            
            // Add new alert at top of content
            $('.content').prepend(errorHtml);
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            return false;
        }
        
        return true;
    });
    
    // Initialize status color on page load
    $('#status').trigger('change');
    
    // Calculate on page load if values exist
    calculateExpectedEndDate();
});
</script>
@stop
