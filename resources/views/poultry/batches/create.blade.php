@extends('layouts.dashboard')

@section('title', isset($batch) ? 'Edit Batch' : 'Add New Batch')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-drumstick-bite mr-2"></i>{{ isset($batch) ? 'Edit' : 'Add New' }} Batch</h1>
            <p class="text-muted mb-0">{{ isset($batch) ? 'Update batch information and manage poultry production records' : 'Create a new poultry batch with comprehensive tracking details' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.batches.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Batches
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
                    <i class="fas fa-layer-group"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Active Batches</span>
                    <span class="info-box-number">{{ \App\Models\PoultryBatch::where('status', 'active')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> Currently running
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Birds</span>
                    <span class="info-box-number">{{ number_format(\App\Models\PoultryBatch::where('status', 'active')->sum('current_quantity') ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> In production
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-home"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Houses Available</span>
                    <span class="info-box-number">{{ \App\Models\PoultryHouse::where('status', 'active')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-warehouse"></i> Ready for use
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Cycle Days</span>
                    <span class="info-box-number">{{ \App\Models\PoultryBatch::where('status', 'completed')->avg(\DB::raw('DATEDIFF(actual_harvest_date, placement_date)')) ? round(\App\Models\PoultryBatch::where('status', 'completed')->avg(\DB::raw('DATEDIFF(actual_harvest_date, placement_date)'))) : 42 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-clock"></i> Production time
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Batch Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Batch Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ isset($batch) ? route('poultry.batches.update', $batch) : route('poultry.batches.store') }}" 
                          method="POST" id="batchForm">
                        @csrf
                        @if(isset($batch))
                            @method('PUT')
                        @endif
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-info-circle mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_number"><i class="fas fa-barcode mr-1"></i>Batch Number <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control @error('batch_number') is-invalid @enderror"
                                           id="batch_number"
                                           name="batch_number"
                                           value="{{ old('batch_number', $batch->batch_number ?? 'BATCH-' . date('Ymd') . '-' . rand(100, 999)) }}"
                                           placeholder="Unique batch identifier"
                                           required>
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_type"><i class="fas fa-tag mr-1"></i>Batch Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('batch_type') is-invalid @enderror" 
                                            id="batch_type" 
                                            name="batch_type" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="broiler" {{ old('batch_type', $batch->batch_type ?? '') == 'broiler' ? 'selected' : '' }}>Broiler (Meat Production)</option>
                                        <option value="layer" {{ old('batch_type', $batch->batch_type ?? '') == 'layer' ? 'selected' : '' }}>Layer (Egg Production)</option>
                                    </select>
                                    @error('batch_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Location Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-map-marker-alt mr-2"></i>Location Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="farm_id"><i class="fas fa-tractor mr-1"></i>Farm <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('farm_id') is-invalid @enderror" 
                                            id="farm_id" 
                                            name="farm_id" 
                                            required>
                                        <option value="">Select Farm</option>
                                        @foreach(\App\Models\PoultryFarm::where('status', 'active')->get() as $farm)
                                            <option value="{{ $farm->id }}" 
                                                    {{ old('farm_id', $batch->farm_id ?? '') == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->name }} ({{ ucfirst($farm->farm_type) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('farm_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="house_id"><i class="fas fa-home mr-1"></i>House <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('house_id') is-invalid @enderror"
                                            id="house_id"
                                            name="house_id"
                                            required>
                                        <option value="">Select House</option>
                                        @foreach(\App\Models\PoultryHouse::with('farm')->where('status', 'active')->orderBy('farm_id')->orderBy('name')->get() as $house)
                                            <option value="{{ $house->id }}"
                                                    data-capacity="{{ $house->capacity }}"
                                                    {{ old('house_id', $batch->house_id ?? '') == $house->id ? 'selected' : '' }}>
                                                {{ $house->farm->name }} - {{ $house->name }} ({{ $house->house_number }}) - Capacity: {{ number_format($house->capacity) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('house_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Bird Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-kiwi-bird mr-2"></i>Bird Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="breed"><i class="fas fa-dna mr-1"></i>Breed <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('breed') is-invalid @enderror" 
                                           id="breed" 
                                           name="breed" 
                                           value="{{ old('breed', $batch->breed ?? '') }}" 
                                           placeholder="e.g., Kuroiler, Rainbow Rooster, ISA Brown"
                                           required>
                                    @error('breed')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="initial_quantity"><i class="fas fa-sort-numeric-up mr-1"></i>Initial Quantity (Birds) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('initial_quantity') is-invalid @enderror" 
                                           id="initial_quantity" 
                                           name="initial_quantity" 
                                           value="{{ old('initial_quantity', $batch->initial_quantity ?? '') }}" 
                                           min="1"
                                           placeholder="Number of birds"
                                           required>
                                    @error('initial_quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="capacity-info"></small>
                                </div>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-calendar-alt mr-2"></i>Timeline</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="placement_date"><i class="fas fa-calendar-plus mr-1"></i>Placement Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('placement_date') is-invalid @enderror" 
                                           id="placement_date" 
                                           name="placement_date" 
                                           value="{{ old('placement_date', isset($batch) ? $batch->placement_date->format('Y-m-d') : date('Y-m-d')) }}" 
                                           required>
                                    @error('placement_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_harvest_date"><i class="fas fa-calendar-check mr-1"></i>Expected Harvest Date</label>
                                    <input type="date" 
                                           class="form-control @error('expected_harvest_date') is-invalid @enderror" 
                                           id="expected_harvest_date" 
                                           name="expected_harvest_date" 
                                           value="{{ old('expected_harvest_date', isset($batch) && $batch->expected_harvest_date ? $batch->expected_harvest_date->format('Y-m-d') : '') }}">
                                    @error('expected_harvest_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Auto-calculated based on type</small>
                                </div>
                            </div>
                        </div>

                        <!-- Source and Cost -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-money-bill-wave mr-2"></i>Source and Cost</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="chick_source"><i class="fas fa-truck mr-1"></i>Chick Source</label>
                                    <input type="text" 
                                           class="form-control @error('chick_source') is-invalid @enderror" 
                                           id="chick_source" 
                                           name="chick_source" 
                                           value="{{ old('chick_source', $batch->chick_source ?? '') }}" 
                                           placeholder="Hatchery or supplier name">
                                    @error('chick_source')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost_per_chick"><i class="fas fa-coins mr-1"></i>Cost Per Chick (KES)</label>
                                    <input type="number" 
                                           class="form-control @error('cost_per_chick') is-invalid @enderror" 
                                           id="cost_per_chick" 
                                           name="cost_per_chick" 
                                           value="{{ old('cost_per_chick', $batch->cost_per_chick ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           placeholder="0.00">
                                    @error('cost_per_chick')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="total-cost-info"></small>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-cogs mr-2"></i>Additional Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="production_cycle_id"><i class="fas fa-sync-alt mr-1"></i>Production Cycle</label>
                                    <select class="form-control select2 @error('production_cycle_id') is-invalid @enderror" 
                                            id="production_cycle_id" 
                                            name="production_cycle_id">
                                        <option value="">None - Create later</option>
                                        @foreach(\App\Models\ProductionCycle::where('status', 'active')->get() as $cycle)
                                            <option value="{{ $cycle->id }}" 
                                                    {{ old('production_cycle_id', $batch->production_cycle_id ?? '') == $cycle->id ? 'selected' : '' }}>
                                                {{ $cycle->cycle_name }} ({{ $cycle->start_date->format('M Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('production_cycle_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            @if(isset($batch))
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><i class="fas fa-toggle-on mr-1"></i>Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="active" {{ old('status', $batch->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="completed" {{ old('status', $batch->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="harvested" {{ old('status', $batch->status) == 'harvested' ? 'selected' : '' }}>Harvested</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" 
                                              name="notes" 
                                              rows="3" 
                                              placeholder="Any additional information about this batch...">{{ old('notes', $batch->notes ?? '') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save mr-2"></i>{{ isset($batch) ? 'Update Batch' : 'Create Batch' }}
                                        </button>
                                        <a href="{{ route('poultry.batches.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Batch Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Batch Management Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="batch-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Proper Planning</div>
                                <small class="text-muted">Ensure housing capacity matches batch size</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timeline</div>
                                <small class="text-muted">Broilers: ~42 days, Layers: 18-20 months</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-list text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Documentation</div>
                                <small class="text-muted">Record all details for traceability</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-heartbeat text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Health Monitoring</div>
                                <small class="text-muted">Regular health checks and vaccinations</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Batch Management Tips -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <div class="batch-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-star mr-2"></i>Production Tips</h6>
                            <ul class="mb-0 pl-3">
                                <li>Source quality day-old chicks from certified hatcheries</li>
                                <li>Maintain optimal stocking density</li>
                                <li>Keep accurate records from day one</li>
                                <li>Plan feed requirements in advance</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify house capacity before placement</li>
                                <li>Schedule vaccinations properly</li>
                                <li>Monitor mortality rates daily</li>
                                <li>Track all costs for profitability analysis</li>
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
.batch-guidelines, .batch-tips {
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
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });

    // Auto-calculate expected harvest date based on batch type
    $('#batch_type, #placement_date').on('change', function() {
        var batchType = $('#batch_type').val();
        var placementDate = $('#placement_date').val();

        if (batchType && placementDate) {
            var date = new Date(placementDate);
            if (batchType === 'broiler') {
                date.setDate(date.getDate() + 42);
            } else if (batchType === 'layer') {
                date.setMonth(date.getMonth() + 18);
            }

            var harvestDate = date.toISOString().split('T')[0];
            $('#expected_harvest_date').val(harvestDate);
        }
    });

    // Update capacity info when house is selected
    $('#house_id').on('change', function() {
        var capacity = $(this).find(':selected').data('capacity');
        if (capacity) {
            $('#capacity-info').html('<i class="fas fa-info-circle"></i> Maximum capacity: ' +
                                     Number(capacity).toLocaleString() + ' birds');
            validateCapacity();
        }
    });

    // Validate quantity against capacity
    $('#initial_quantity').on('input', validateCapacity);

    function validateCapacity() {
        var quantity = parseInt($('#initial_quantity').val());
        var capacity = parseInt($('#house_id').find(':selected').data('capacity'));
        var $group = $('#initial_quantity').closest('.form-group');

        $group.find('.capacity-alert').remove();

        if (quantity && capacity) {
            if (quantity > capacity) {
                $group.append('<div class="alert alert-danger alert-sm mt-2 capacity-alert"><i class="fas fa-exclamation-triangle"></i> Quantity exceeds house capacity!</div>');
            } else if (quantity > capacity * 0.9) {
                $group.append('<div class="alert alert-warning alert-sm mt-2 capacity-alert"><i class="fas fa-info-circle"></i> Near maximum capacity - ensure adequate space</div>');
            }
        }
    }

    // Calculate total cost
    $('#initial_quantity, #cost_per_chick').on('input', function() {
        var quantity = parseFloat($('#initial_quantity').val()) || 0;
        var cost = parseFloat($('#cost_per_chick').val()) || 0;
        var total = quantity * cost;

        if (quantity && cost) {
            $('#total-cost-info').html('<i class="fas fa-calculator"></i> Total cost: KES ' +
                                       total.toLocaleString('en-KE', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#total-cost-info').html('');
        }
    });

    // Form validation
    $('#batchForm').on('submit', function(e) {
        var quantity = parseInt($('#initial_quantity').val());
        var capacity = parseInt($('#house_id').find(':selected').data('capacity'));

        if (quantity > capacity) {
            e.preventDefault();
            alert('Error: Initial quantity exceeds house capacity. Please select a larger house or reduce the quantity.');
            return false;
        }

        return true;
    });

    // Run initial calculations on load in case values are pre-filled
    $('#batch_type').trigger('change');
    $('#initial_quantity').trigger('input');
});
</script>
@stop
