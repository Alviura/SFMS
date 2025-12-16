@extends('layouts.dashboard')

@section('title', 'Record Batch Costs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Record Batch Costs</h1>
            <p class="text-muted mb-0">Comprehensive batch production cost tracking and analysis</p>
        </div>
        <div>
            <a href="{{ route('poultry.batch-costs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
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
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Batches</span>
                    <span class="info-box-number">{{ \App\Models\PoultryBatch::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-layer-group"></i> All batches
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-hand-holding-usd"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Direct Cost</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\BatchCost::avg('total_direct_cost') ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> Per batch
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-cogs"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg Overhead</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\BatchCost::avg('total_overhead_cost') ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 40%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-percentage"></i> Overhead ratio
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Records</span>
                    <span class="info-box-number">{{ \App\Models\BatchCost::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-database"></i> Cost entries
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('poultry.batch-costs.store') }}" method="POST" id="batchCostForm">
                @csrf
                
                <!-- Basic Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle mr-1"></i>
                            Basic Information
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select name="batch_id" id="batch_id" class="form-control select2 @error('batch_id') is-invalid @enderror" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                data-birds="{{ $batch->current_count }}"
                                                data-weight="{{ $batch->current_weight ?? 0 }}"
                                                {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_number }} - {{ $batch->batch_type }} 
                                                ({{ number_format($batch->current_count) }} birds)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Select the batch for cost tracking</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost_date"><i class="fas fa-calendar-alt mr-1"></i>Cost Date <span class="text-danger">*</span></label>
                                    <input type="date" name="cost_date" id="cost_date" 
                                        class="form-control @error('cost_date') is-invalid @enderror" 
                                        value="{{ old('cost_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                                    @error('cost_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="batch_info" style="display:none;">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <i class="fas fa-drumstick-bite mr-2"></i>
                                            <strong>Current Bird Count:</strong> <span id="current_birds">0</span>
                                        </div>
                                        <div class="col-md-6">
                                            <i class="fas fa-balance-scale mr-2"></i>
                                            <strong>Total Weight:</strong> <span id="current_weight">0 kg</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Direct Costs -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-hand-holding-usd mr-1"></i>
                            Direct Costs
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="chick_cost">
                                        <i class="fas fa-egg text-warning mr-1"></i>Chick Cost (KES)
                                    </label>
                                    <input type="number" name="chick_cost" id="chick_cost" 
                                        class="form-control @error('chick_cost') is-invalid @enderror" 
                                        value="{{ old('chick_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Day-old chicks cost">
                                    @error('chick_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Day-old chicks purchase cost</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_cost">
                                        <i class="fas fa-seedling text-success mr-1"></i>Feed Cost (KES)
                                    </label>
                                    <input type="number" name="feed_cost" id="feed_cost" 
                                        class="form-control @error('feed_cost') is-invalid @enderror" 
                                        value="{{ old('feed_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Total feed expenses">
                                    @error('feed_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Total feed expenses</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="medication_cost">
                                        <i class="fas fa-pills text-primary mr-1"></i>Medication (KES)
                                    </label>
                                    <input type="number" name="medication_cost" id="medication_cost" 
                                        class="form-control @error('medication_cost') is-invalid @enderror" 
                                        value="{{ old('medication_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Medication expenses">
                                    @error('medication_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vaccination_cost">
                                        <i class="fas fa-syringe text-info mr-1"></i>Vaccination (KES)
                                    </label>
                                    <input type="number" name="vaccination_cost" id="vaccination_cost" 
                                        class="form-control @error('vaccination_cost') is-invalid @enderror" 
                                        value="{{ old('vaccination_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Vaccination costs">
                                    @error('vaccination_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="labor_cost">
                                        <i class="fas fa-users text-secondary mr-1"></i>Labor (KES)
                                    </label>
                                    <input type="number" name="labor_cost" id="labor_cost" 
                                        class="form-control @error('labor_cost') is-invalid @enderror" 
                                        value="{{ old('labor_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Labor costs">
                                    @error('labor_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-success mt-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-calculator mr-2"></i>Total Direct Costs:</strong>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4 id="total_direct_display">KES 0.00</h4>
                                    <input type="hidden" name="total_direct_cost" id="total_direct_cost" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overhead Costs -->
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-cogs mr-1"></i>
                            Overhead Costs
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="utilities_cost">
                                        <i class="fas fa-bolt text-warning mr-1"></i>Utilities (KES)
                                    </label>
                                    <input type="number" name="utilities_cost" id="utilities_cost" 
                                        class="form-control @error('utilities_cost') is-invalid @enderror" 
                                        value="{{ old('utilities_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Electricity, water, gas">
                                    @error('utilities_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Electricity, water, gas</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="equipment_depreciation">
                                        <i class="fas fa-tools text-info mr-1"></i>Equipment Depreciation (KES)
                                    </label>
                                    <input type="number" name="equipment_depreciation" id="equipment_depreciation" 
                                        class="form-control @error('equipment_depreciation') is-invalid @enderror" 
                                        value="{{ old('equipment_depreciation', 0) }}" min="0" step="0.01"
                                        placeholder="Equipment wear">
                                    @error('equipment_depreciation')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="building_depreciation">
                                        <i class="fas fa-warehouse text-secondary mr-1"></i>Building Depreciation (KES)
                                    </label>
                                    <input type="number" name="building_depreciation" id="building_depreciation" 
                                        class="form-control @error('building_depreciation') is-invalid @enderror" 
                                        value="{{ old('building_depreciation', 0) }}" min="0" step="0.01"
                                        placeholder="Building wear">
                                    @error('building_depreciation')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="maintenance_cost">
                                        <i class="fas fa-wrench text-primary mr-1"></i>Maintenance (KES)
                                    </label>
                                    <input type="number" name="maintenance_cost" id="maintenance_cost" 
                                        class="form-control @error('maintenance_cost') is-invalid @enderror" 
                                        value="{{ old('maintenance_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Repairs & maintenance">
                                    @error('maintenance_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="transport_cost">
                                        <i class="fas fa-truck text-success mr-1"></i>Transport (KES)
                                    </label>
                                    <input type="number" name="transport_cost" id="transport_cost" 
                                        class="form-control @error('transport_cost') is-invalid @enderror" 
                                        value="{{ old('transport_cost', 0) }}" min="0" step="0.01"
                                        placeholder="Transportation costs">
                                    @error('transport_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="other_overhead">
                                        <i class="fas fa-ellipsis-h text-muted mr-1"></i>Other Overhead (KES)
                                    </label>
                                    <input type="number" name="other_overhead" id="other_overhead" 
                                        class="form-control @error('other_overhead') is-invalid @enderror" 
                                        value="{{ old('other_overhead', 0) }}" min="0" step="0.01"
                                        placeholder="Miscellaneous overhead">
                                    @error('other_overhead')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-calculator mr-2"></i>Total Overhead Costs:</strong>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4 id="total_overhead_display">KES 0.00</h4>
                                    <input type="hidden" name="total_overhead_cost" id="total_overhead_cost" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-sticky-note mr-1"></i>
                            Additional Notes
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="notes"><i class="fas fa-comment mr-1"></i>Notes</label>
                            <textarea name="notes" id="notes" rows="4" 
                                class="form-control @error('notes') is-invalid @enderror" 
                                placeholder="Add any additional cost notes, special circumstances, or important details...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>Save Cost Record
                            </button>
                            <a href="{{ route('poultry.batch-costs.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.col-lg-8 -->

        <div class="col-lg-4">
            <!-- Cost Summary -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator mr-1"></i>
                        Cost Summary
                    </h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-7">Direct Costs:</dt>
                        <dd class="col-sm-5 text-right">
                            <strong class="text-success" id="summary_direct">KES 0.00</strong>
                        </dd>

                        <dt class="col-sm-7">Overhead Costs:</dt>
                        <dd class="col-sm-5 text-right">
                            <strong class="text-warning" id="summary_overhead">KES 0.00</strong>
                        </dd>

                        <dt class="col-sm-7 border-top pt-2">Total Cost:</dt>
                        <dd class="col-sm-5 text-right border-top pt-2">
                            <strong class="text-primary" id="summary_total">KES 0.00</strong>
                            <input type="hidden" name="total_cost" id="total_cost" value="0">
                        </dd>
                    </dl>

                    <hr>

                    <dl class="row mb-0">
                        <dt class="col-sm-7">Cost per Bird:</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-info" id="cost_per_bird_display">KES 0.00</span>
                            <input type="hidden" name="cost_per_bird" id="cost_per_bird" value="0">
                        </dd>

                        <dt class="col-sm-7">Cost per Kg:</dt>
                        <dd class="col-sm-5 text-right">
                            <span class="badge badge-success" id="cost_per_kg_display">KES 0.00</span>
                            <input type="hidden" name="cost_per_kg" id="cost_per_kg" value="0">
                        </dd>
                    </dl>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Breakdown -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Cost Breakdown
                    </h3>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-success" role="progressbar" id="direct_bar" 
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            <span id="direct_pct_text"></span>
                        </div>
                        <div class="progress-bar bg-warning" role="progressbar" id="overhead_bar" 
                            style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            <span id="overhead_pct_text"></span>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-8"><span class="badge badge-success">■</span> Direct:</dt>
                        <dd class="col-sm-4 text-right" id="direct_pct">0%</dd>

                        <dt class="col-sm-8"><span class="badge badge-warning">■</span> Overhead:</dt>
                        <dd class="col-sm-4 text-right" id="overhead_pct">0%</dd>
                    </dl>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Management Guidelines -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Cost Tracking Guidelines
                    </h3>
                </div>
                <div class="card-body">
                    <div class="cost-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Accurate Recording</div>
                                <small class="text-muted">Record all costs as they occur</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-receipt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Keep Receipts</div>
                                <small class="text-muted">Maintain documentation for all expenses</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calculator text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Allocate Properly</div>
                                <small class="text-muted">Categorize costs accurately</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-danger rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Track Timing</div>
                                <small class="text-muted">Record dates accurately</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Cost Categories -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-ul mr-1"></i>
                        Cost Categories
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success alert-sm mb-2">
                        <h6><i class="fas fa-hand-holding-usd mr-2"></i>Direct Costs</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Day-old chicks</li>
                            <li>Feed & supplements</li>
                            <li>Medication & vaccines</li>
                            <li>Direct labor</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning alert-sm">
                        <h6><i class="fas fa-cogs mr-2"></i>Overhead Costs</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Utilities (power, water)</li>
                            <li>Equipment depreciation</li>
                            <li>Building depreciation</li>
                            <li>Maintenance & repairs</li>
                            <li>Transportation</li>
                            <li>Other miscellaneous</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3 small">
                        <li>Track costs by batch for accurate profitability</li>
                        <li>Include all hidden or indirect costs</li>
                        <li>Review and verify entries before submission</li>
                        <li>Use consistent cost categories</li>
                        <li>Document special circumstances in notes</li>
                        <li>Compare against industry benchmarks</li>
                        <li>Monitor cost trends over time</li>
                    </ul>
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
.info-box-number {
    font-weight: bold;
    font-size: 1.5rem;
}

.cost-guidelines {
    font-size: 0.9rem;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 0.5rem;
}

.alert-sm h6 {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.card-body label {
    font-weight: 600;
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

    let batchBirds = 0;
    let batchWeight = 0;

    // Calculate totals
    function calculateTotals() {
        // Direct costs
        const chickCost = parseFloat($('#chick_cost').val()) || 0;
        const feedCost = parseFloat($('#feed_cost').val()) || 0;
        const medicationCost = parseFloat($('#medication_cost').val()) || 0;
        const vaccinationCost = parseFloat($('#vaccination_cost').val()) || 0;
        const laborCost = parseFloat($('#labor_cost').val()) || 0;
        
        const totalDirect = chickCost + feedCost + medicationCost + vaccinationCost + laborCost;
        
        // Overhead costs
        const utilitiesCost = parseFloat($('#utilities_cost').val()) || 0;
        const equipmentDep = parseFloat($('#equipment_depreciation').val()) || 0;
        const buildingDep = parseFloat($('#building_depreciation').val()) || 0;
        const maintenanceCost = parseFloat($('#maintenance_cost').val()) || 0;
        const transportCost = parseFloat($('#transport_cost').val()) || 0;
        const otherOverhead = parseFloat($('#other_overhead').val()) || 0;
        
        const totalOverhead = utilitiesCost + equipmentDep + buildingDep + maintenanceCost + transportCost + otherOverhead;
        
        // Total cost
        const totalCost = totalDirect + totalOverhead;
        
        // Update displays
        $('#total_direct_display').text('KES ' + totalDirect.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#total_overhead_display').text('KES ' + totalOverhead.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        
        $('#summary_direct').text('KES ' + totalDirect.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#summary_overhead').text('KES ' + totalOverhead.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#summary_total').text('KES ' + totalCost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        
        // Update hidden fields
        $('#total_direct_cost').val(totalDirect.toFixed(2));
        $('#total_overhead_cost').val(totalOverhead.toFixed(2));
        $('#total_cost').val(totalCost.toFixed(2));
        
        // Calculate per-unit costs
        if (batchBirds > 0) {
            const costPerBird = totalCost / batchBirds;
            $('#cost_per_bird_display').text('KES ' + costPerBird.toFixed(2));
            $('#cost_per_bird').val(costPerBird.toFixed(2));
        } else {
            $('#cost_per_bird_display').text('KES 0.00');
            $('#cost_per_bird').val('0');
        }
        
        if (batchWeight > 0) {
            const costPerKg = totalCost / batchWeight;
            $('#cost_per_kg_display').text('KES ' + costPerKg.toFixed(2));
            $('#cost_per_kg').val(costPerKg.toFixed(2));
        } else {
            $('#cost_per_kg_display').text('KES 0.00');
            $('#cost_per_kg').val('0');
        }
        
        // Update breakdown chart
        if (totalCost > 0) {
            const directPct = (totalDirect / totalCost) * 100;
            const overheadPct = (totalOverhead / totalCost) * 100;
            
            $('#direct_bar').css('width', directPct + '%');
            $('#overhead_bar').css('width', overheadPct + '%');
            
            $('#direct_pct').text(directPct.toFixed(1) + '%');
            $('#overhead_pct').text(overheadPct.toFixed(1) + '%');
            
            if (directPct > 15) {
                $('#direct_pct_text').text('Direct: ' + directPct.toFixed(0) + '%');
            } else {
                $('#direct_pct_text').text('');
            }
            
            if (overheadPct > 15) {
                $('#overhead_pct_text').text('Overhead: ' + overheadPct.toFixed(0) + '%');
            } else {
                $('#overhead_pct_text').text('');
            }
        } else {
            $('#direct_bar').css('width', '0%');
            $('#overhead_bar').css('width', '0%');
            $('#direct_pct').text('0%');
            $('#overhead_pct').text('0%');
            $('#direct_pct_text').text('');
            $('#overhead_pct_text').text('');
        }
    }

    // Batch selection
    $('#batch_id').on('change', function() {
        const selected = $(this).find(':selected');
        batchBirds = parseFloat(selected.data('birds')) || 0;
        batchWeight = parseFloat(selected.data('weight')) || 0;
        
        if (batchBirds > 0) {
            $('#current_birds').text(batchBirds.toLocaleString());
            $('#current_weight').text(batchWeight.toFixed(2) + ' kg');
            $('#batch_info').show();
        } else {
            $('#batch_info').hide();
        }
        
        calculateTotals();
    });

    // Event listeners for all cost inputs
    $('#chick_cost, #feed_cost, #medication_cost, #vaccination_cost, #labor_cost, ' +
      '#utilities_cost, #equipment_depreciation, #building_depreciation, ' +
      '#maintenance_cost, #transport_cost, #other_overhead').on('input', function() {
        calculateTotals();
    });

    // Trigger on page load if batch is selected
    if ($('#batch_id').val()) {
        $('#batch_id').trigger('change');
    }

    // Initial calculation
    calculateTotals();
});
</script>
@stop
