@extends('layouts.dashboard')

@section('title', 'Edit Batch Costs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-money-bill-wave mr-2"></i>Edit Batch Costs</h1>
            <p class="text-muted mb-0">Update batch production costs</p>
        </div>
        <div>
            <a href="{{ route('poultry.batch-costs.show', $batchCost) }}" class="btn btn-info">
                <i class="fas fa-eye mr-2"></i>View Details
            </a>
            <a href="{{ route('poultry.batch-costs.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>
@stop

@section('content')
    <form action="{{ route('poultry.batch-costs.update', $batchCost) }}" method="POST" id="batchCostForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Main Form -->
            <div class="col-md-8">
                <!-- Basic Information -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Basic Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <input type="text" class="form-control bg-light" 
                                        value="{{ $batchCost->batch->batch_number }} - {{ $batchCost->batch->batch_type }}" readonly>
                                    <small class="form-text text-muted">Batch cannot be changed</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost_date">Cost Date <span class="text-danger">*</span></label>
                                    <input type="date" name="cost_date" id="cost_date" 
                                        class="form-control @error('cost_date') is-invalid @enderror" 
                                        value="{{ old('cost_date', $batchCost->cost_date->format('Y-m-d')) }}" 
                                        required max="{{ date('Y-m-d') }}">
                                    @error('cost_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Current Bird Count:</strong> {{ number_format($batchCost->batch->current_count) }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Batch Age:</strong> {{ $batchCost->batch->age_in_weeks }} weeks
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
                        <h3 class="card-title"><i class="fas fa-hand-holding-usd mr-1"></i>Direct Costs</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="chick_cost"><i class="fas fa-egg text-warning mr-1"></i>Chick Cost (KES)</label>
                                    <input type="number" name="chick_cost" id="chick_cost" 
                                        class="form-control @error('chick_cost') is-invalid @enderror" 
                                        value="{{ old('chick_cost', $batchCost->chick_cost) }}" 
                                        min="0" step="0.01">
                                    @error('chick_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_cost"><i class="fas fa-seedling text-success mr-1"></i>Feed Cost (KES)</label>
                                    <input type="number" name="feed_cost" id="feed_cost" 
                                        class="form-control @error('feed_cost') is-invalid @enderror" 
                                        value="{{ old('feed_cost', $batchCost->feed_cost) }}" 
                                        min="0" step="0.01">
                                    @error('feed_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="medication_cost"><i class="fas fa-pills text-primary mr-1"></i>Medication (KES)</label>
                                    <input type="number" name="medication_cost" id="medication_cost" 
                                        class="form-control @error('medication_cost') is-invalid @enderror" 
                                        value="{{ old('medication_cost', $batchCost->medication_cost) }}" 
                                        min="0" step="0.01">
                                    @error('medication_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="vaccination_cost"><i class="fas fa-syringe text-info mr-1"></i>Vaccination (KES)</label>
                                    <input type="number" name="vaccination_cost" id="vaccination_cost" 
                                        class="form-control @error('vaccination_cost') is-invalid @enderror" 
                                        value="{{ old('vaccination_cost', $batchCost->vaccination_cost) }}" 
                                        min="0" step="0.01">
                                    @error('vaccination_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="labor_cost"><i class="fas fa-users text-secondary mr-1"></i>Labor (KES)</label>
                                    <input type="number" name="labor_cost" id="labor_cost" 
                                        class="form-control @error('labor_cost') is-invalid @enderror" 
                                        value="{{ old('labor_cost', $batchCost->labor_cost) }}" 
                                        min="0" step="0.01">
                                    @error('labor_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-success mt-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Total Direct Costs:</strong>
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
                        <h3 class="card-title"><i class="fas fa-cogs mr-1"></i>Overhead Costs</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="utilities_cost"><i class="fas fa-bolt text-warning mr-1"></i>Utilities (KES)</label>
                                    <input type="number" name="utilities_cost" id="utilities_cost" 
                                        class="form-control @error('utilities_cost') is-invalid @enderror" 
                                        value="{{ old('utilities_cost', $batchCost->utilities_cost) }}" 
                                        min="0" step="0.01">
                                    @error('utilities_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="equipment_depreciation"><i class="fas fa-tools text-info mr-1"></i>Equipment Depreciation (KES)</label>
                                    <input type="number" name="equipment_depreciation" id="equipment_depreciation" 
                                        class="form-control @error('equipment_depreciation') is-invalid @enderror" 
                                        value="{{ old('equipment_depreciation', $batchCost->equipment_depreciation) }}" 
                                        min="0" step="0.01">
                                    @error('equipment_depreciation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="building_depreciation"><i class="fas fa-warehouse text-secondary mr-1"></i>Building Depreciation (KES)</label>
                                    <input type="number" name="building_depreciation" id="building_depreciation" 
                                        class="form-control @error('building_depreciation') is-invalid @enderror" 
                                        value="{{ old('building_depreciation', $batchCost->building_depreciation) }}" 
                                        min="0" step="0.01">
                                    @error('building_depreciation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="maintenance_cost"><i class="fas fa-wrench text-primary mr-1"></i>Maintenance (KES)</label>
                                    <input type="number" name="maintenance_cost" id="maintenance_cost" 
                                        class="form-control @error('maintenance_cost') is-invalid @enderror" 
                                        value="{{ old('maintenance_cost', $batchCost->maintenance_cost) }}" 
                                        min="0" step="0.01">
                                    @error('maintenance_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="transport_cost"><i class="fas fa-truck text-success mr-1"></i>Transport (KES)</label>
                                    <input type="number" name="transport_cost" id="transport_cost" 
                                        class="form-control @error('transport_cost') is-invalid @enderror" 
                                        value="{{ old('transport_cost', $batchCost->transport_cost) }}" 
                                        min="0" step="0.01">
                                    @error('transport_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="other_overhead"><i class="fas fa-ellipsis-h text-muted mr-1"></i>Other Overhead (KES)</label>
                                    <input type="number" name="other_overhead" id="other_overhead" 
                                        class="form-control @error('other_overhead') is-invalid @enderror" 
                                        value="{{ old('other_overhead', $batchCost->other_overhead) }}" 
                                        min="0" step="0.01">
                                    @error('other_overhead')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Total Overhead Costs:</strong>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4 id="total_overhead_display">KES 0.00</h4>
                                    <input type="hidden" name="total_overhead_cost" id="total_overhead_cost" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Panel -->
            <div class="col-md-4">
                <!-- Cost Summary -->
                <div class="card card-primary card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-calculator mr-1"></i>Cost Summary</h3>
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

                <!-- Cost Breakdown Chart -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Cost Breakdown</h3>
                    </div>
                    <div class="card-body">
                        <div class="progress mb-3" style="height: 25px;">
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

                <!-- Notes -->
                <div class="card card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-sticky-note mr-1"></i>Notes</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <textarea name="notes" id="notes" rows="5" 
                                class="form-control @error('notes') is-invalid @enderror" 
                                placeholder="Add any additional cost notes...">{{ old('notes', $batchCost->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card card-outline elevation-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-2"></i>Update Cost Record
                        </button>
                        <a href="{{ route('poultry.batch-costs.show', $batchCost) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('css')
<style>
.card-body label {
    font-weight: 600;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    let batchBirds = {{ $batchCost->batch->current_count }};
    let batchWeight = {{ $batchCost->batch->current_weight ?? 0 }};

    // Calculate totals (same as create form)
    function calculateTotals() {
        const chickCost = parseFloat($('#chick_cost').val()) || 0;
        const feedCost = parseFloat($('#feed_cost').val()) || 0;
        const medicationCost = parseFloat($('#medication_cost').val()) || 0;
        const vaccinationCost = parseFloat($('#vaccination_cost').val()) || 0;
        const laborCost = parseFloat($('#labor_cost').val()) || 0;
        
        const totalDirect = chickCost + feedCost + medicationCost + vaccinationCost + laborCost;
        
        const utilitiesCost = parseFloat($('#utilities_cost').val()) || 0;
        const equipmentDep = parseFloat($('#equipment_depreciation').val()) || 0;
        const buildingDep = parseFloat($('#building_depreciation').val()) || 0;
        const maintenanceCost = parseFloat($('#maintenance_cost').val()) || 0;
        const transportCost = parseFloat($('#transport_cost').val()) || 0;
        const otherOverhead = parseFloat($('#other_overhead').val()) || 0;
        
        const totalOverhead = utilitiesCost + equipmentDep + buildingDep + maintenanceCost + transportCost + otherOverhead;
        const totalCost = totalDirect + totalOverhead;
        
        $('#total_direct_display').text('KES ' + totalDirect.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#total_overhead_display').text('KES ' + totalOverhead.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#summary_direct').text('KES ' + totalDirect.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#summary_overhead').text('KES ' + totalOverhead.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        $('#summary_total').text('KES ' + totalCost.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
        
        $('#total_direct_cost').val(totalDirect.toFixed(2));
        $('#total_overhead_cost').val(totalOverhead.toFixed(2));
        $('#total_cost').val(totalCost.toFixed(2));
        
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

    // Event listeners
    $('#chick_cost, #feed_cost, #medication_cost, #vaccination_cost, #labor_cost, ' +
      '#utilities_cost, #equipment_depreciation, #building_depreciation, ' +
      '#maintenance_cost, #transport_cost, #other_overhead').on('input', function() {
        calculateTotals();
    });

    // Initial calculation
    calculateTotals();
});
</script>
@stop
