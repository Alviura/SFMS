@extends('layouts.dashboard')

@section('title', 'Issue Feed')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-dolly mr-2"></i>Issue Feed to Batch</h1>
            <p class="text-muted mb-0">Track feed distribution and manage stock depletion with cost monitoring</p>
        </div>
        <div>
            <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Issuances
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
                    <i class="fas fa-dolly"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Today's Issuances</span>
                    <span class="info-box-number">{{ number_format(\App\Models\FeedIssuance::whereDate('issuance_date', today())->count()) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-calendar-day"></i> Transactions
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-weight"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Issued (Month)</span>
                    <span class="info-box-number">{{ number_format(\App\Models\FeedIssuance::whereMonth('issuance_date', now()->month)->sum('quantity_kg') ?? 0) }} KG</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 80%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-chart-line"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-drumstick-bite"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Avg per Bird</span>
                    <span class="info-box-number">{{ number_format((\App\Models\FeedIssuance::whereDate('issuance_date', today())->sum('quantity_kg') / max(\App\Models\PoultryBatch::where('status', 'active')->sum('current_quantity'), 1)) * 1000, 0) }} g</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-balance-scale"></i> Today
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Cost (Month)</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\FeedIssuance::whereMonth('issuance_date', now()->month)->sum('total_cost') ?? 0, 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> This month
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feed Issuance Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Issuance Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('poultry.feed-issuances.store') }}" method="POST" id="feedIssuanceForm">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="form-group">
                            <h5><i class="fas fa-clipboard mr-2"></i>Basic Information</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="batch_id"><i class="fas fa-layer-group mr-1"></i>Batch <span class="text-danger">*</span></label>
                                    <select name="batch_id" id="batch_id" class="form-control select2 @error('batch_id') is-invalid @enderror" required>
                                        <option value="">Select Batch</option>
                                        @foreach($batches as $batch)
                                            <option value="{{ $batch->id }}" 
                                                    data-birds="{{ $batch->current_quantity }}"
                                                    data-age="{{ $batch->current_age }}"
                                                    {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                                {{ $batch->batch_code }} - {{ $batch->farm->name }} 
                                                ({{ number_format($batch->current_quantity) }} birds, Age: {{ $batch->current_age }} days)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('batch_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feed_id"><i class="fas fa-seedling mr-1"></i>Feed Type <span class="text-danger">*</span></label>
                                    <select name="feed_id" id="feed_id" class="form-control select2 @error('feed_id') is-invalid @enderror" required>
                                        <option value="">Select Feed</option>
                                        @foreach($feeds as $feed)
                                            <option value="{{ $feed->id }}" 
                                                    data-stock="{{ $feed->quantity_in_stock }}"
                                                    data-unit="{{ $feed->unit_of_measure }}"
                                                    data-cost="{{ $feed->cost_per_unit }}"
                                                    data-reorder="{{ $feed->reorder_level ?? 0 }}"
                                                    {{ old('feed_id') == $feed->id ? 'selected' : '' }}>
                                                {{ $feed->name }} (Stock: {{ number_format($feed->quantity_in_stock) }} {{ $feed->unit_of_measure }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('feed_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small id="stock-info" class="form-text text-muted"></small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="issuance_date"><i class="fas fa-calendar-alt mr-1"></i>Issuance Date <span class="text-danger">*</span></label>
                                    <input type="date" name="issuance_date" id="issuance_date" 
                                           class="form-control @error('issuance_date') is-invalid @enderror" 
                                           value="{{ old('issuance_date', date('Y-m-d')) }}" 
                                           required max="{{ date('Y-m-d') }}">
                                    @error('issuance_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="warehouse_id"><i class="fas fa-warehouse mr-1"></i>Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control select2 @error('warehouse_id') is-invalid @enderror">
                                        <option value="">Select Warehouse</option>
                                        @foreach(\App\Models\PoultryWarehouse::where('status', 'active')->get() as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->warehouse_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Quantity & Cost -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-calculator mr-2"></i>Quantity & Cost</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity_kg"><i class="fas fa-weight mr-1"></i>Quantity (KG) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="quantity_kg" id="quantity_kg" 
                                           class="form-control @error('quantity_kg') is-invalid @enderror" 
                                           value="{{ old('quantity_kg') }}" 
                                           min="0" 
                                           required
                                           placeholder="Enter quantity in KG">
                                    @error('quantity_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="unit-display">Quantity in kilograms</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_cost"><i class="fas fa-tag mr-1"></i>Unit Cost (KES) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="unit_cost" id="unit_cost" 
                                           class="form-control bg-light @error('unit_cost') is-invalid @enderror" 
                                           value="{{ old('unit_cost') }}" 
                                           min="0" 
                                           required
                                           readonly>
                                    @error('unit_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Auto-filled from feed data</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_cost_display"><i class="fas fa-money-bill-wave mr-1"></i>Total Cost (KES)</label>
                                    <input type="text" id="total_cost_display" 
                                           class="form-control form-control-lg bg-light font-weight-bold" 
                                           value="KES 0.00" 
                                           readonly>
                                    <input type="hidden" name="total_cost" id="total_cost" value="0">
                                    <small class="form-text text-muted">Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <!-- Per Bird Analysis -->
                        <div class="alert alert-info">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-drumstick-bite mr-2"></i>Per Bird Analysis</h6>
                                    <p class="mb-0" id="per-bird-text">Select batch and enter quantity</p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <div class="mb-2">
                                        <strong>Feed per Bird:</strong> <span id="feed-per-bird">0 g</span>
                                    </div>
                                    <div>
                                        <strong>Cost per Bird:</strong> <span id="cost-per-bird">KES 0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details -->
                        <div class="form-group mt-4">
                            <h5><i class="fas fa-info mr-2"></i>Additional Details</h5>
                            <hr>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="issued_by"><i class="fas fa-user mr-1"></i>Issued By</label>
                                    <input type="text" name="issued_by" id="issued_by" 
                                           class="form-control @error('issued_by') is-invalid @enderror" 
                                           value="{{ old('issued_by', auth()->user()->name) }}">
                                    @error('issued_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="purpose"><i class="fas fa-bullseye mr-1"></i>Purpose</label>
                                    <select name="purpose" id="purpose" class="form-control @error('purpose') is-invalid @enderror">
                                        <option value="">Select Purpose</option>
                                        <option value="regular_feeding" {{ old('purpose') == 'regular_feeding' ? 'selected' : 'selected' }}>Regular Feeding</option>
                                        <option value="supplementary" {{ old('purpose') == 'supplementary' ? 'selected' : '' }}>Supplementary Feeding</option>
                                        <option value="emergency" {{ old('purpose') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                        <option value="trial" {{ old('purpose') == 'trial' ? 'selected' : '' }}>Trial/Testing</option>
                                        <option value="other" {{ old('purpose') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('purpose')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror" 
                                              placeholder="Any additional notes, observations, or special instructions...">{{ old('notes') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Issue Feed
                                        </button>
                                        <a href="{{ route('poultry.feed-issuances.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Feed Management Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Feed Management Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="feed-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Verify Stock</div>
                                <small class="text-muted">Check available stock before issuing</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-calculator text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Calculate Needs</div>
                                <small class="text-muted">100-150g per bird per day (broilers)</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-clipboard-check text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Document</div>
                                <small class="text-muted">Record all issuances accurately</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-bell text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Monitor Levels</div>
                                <small class="text-muted">Track stock and reorder when needed</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Issuance Best Practices -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <div class="best-practices">
                        <div class="alert alert-success alert-sm">
                            <h6><i class="fas fa-check-circle mr-2"></i>Feeding Guidelines</h6>
                            <ul class="mb-0 pl-3">
                                <li>Feed 2-3 times daily</li>
                                <li>Ensure fresh water availability</li>
                                <li>Store feed in dry conditions</li>
                                <li>Use FIFO method (First In, First Out)</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Watch For</h6>
                            <ul class="mb-0 pl-3">
                                <li>Low stock levels (reorder point)</li>
                                <li>Feed quality and freshness</li>
                                <li>Wastage and spillage</li>
                                <li>Consumption patterns</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-info-circle mr-2"></i>Daily Consumption</h6>
                            <ul class="mb-0 pl-3">
                                <li>Broilers (0-3 wks): 30-50g/day</li>
                                <li>Broilers (4-6 wks): 100-150g/day</li>
                                <li>Layers: 110-120g/day</li>
                                <li>Adjust based on age and weight</li>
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
.feed-guidelines, .best-practices {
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
    
    // Update stock info and unit cost when feed is selected
    $('#feed_id').on('change', function() {
        var selectedOption = $(this).find(':selected');
        var stock = parseFloat(selectedOption.data('stock')) || 0;
        var unit = selectedOption.data('unit') || 'KG';
        var cost = parseFloat(selectedOption.data('cost')) || 0;
        var reorder = parseFloat(selectedOption.data('reorder')) || 0;
        
        if (selectedOption.val()) {
            // Display stock info with color coding
            var stockClass = 'text-success';
            var stockIcon = 'check-circle';
            
            if (stock <= reorder) {
                stockClass = 'text-danger';
                stockIcon = 'exclamation-triangle';
            } else if (stock <= reorder * 1.5) {
                stockClass = 'text-warning';
                stockIcon = 'exclamation-circle';
            }
            
            $('#stock-info').html('<i class="fas fa-' + stockIcon + ' ' + stockClass + '"></i> <span class="' + stockClass + '">Available: ' + stock.toLocaleString() + ' ' + unit + '</span>');
            $('#unit-display').text('in ' + unit);
            $('#unit_cost').val(cost.toFixed(2));
            
            calculateTotals();
        } else {
            $('#stock-info').text('');
            $('#unit-display').text('Unit will display after feed selection');
            $('#unit_cost').val('');
        }
    });
    
    // Calculate totals and per-bird metrics
    function calculateTotals() {
        var quantity = parseFloat($('#quantity_kg').val()) || 0;
        var unitCost = parseFloat($('#unit_cost').val()) || 0;
        var totalCost = quantity * unitCost;
        
        // Update total cost display
        $('#total_cost').val(totalCost.toFixed(2));
        $('#total_cost_display').val('KES ' + totalCost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        
        // Calculate per-bird metrics
        var birdCount = parseInt($('#batch_id').find(':selected').data('birds')) || 0;
        
        if (birdCount > 0 && quantity > 0) {
            var feedPerBird = (quantity / birdCount) * 1000; // Convert to grams
            var costPerBird = totalCost / birdCount;
            
            $('#feed-per-bird').text(feedPerBird.toFixed(1) + ' g');
            $('#cost-per-bird').text('KES ' + costPerBird.toFixed(2));
            
            // Analysis message
            var message = '';
            if (feedPerBird < 80) {
                message = '<i class="fas fa-exclamation-triangle text-warning"></i> Below recommended feeding rate';
            } else if (feedPerBird > 180) {
                message = '<i class="fas fa-exclamation-circle text-danger"></i> Above recommended feeding rate';
            } else {
                message = '<i class="fas fa-check-circle text-success"></i> Within recommended range';
            }
            
            $('#per-bird-text').html(message);
        } else {
            $('#feed-per-bird').text('0 g');
            $('#cost-per-bird').text('KES 0.00');
            $('#per-bird-text').text('Select batch and enter quantity');
        }
        
        // Check stock availability
        var selectedFeed = $('#feed_id').find(':selected');
        var availableStock = parseFloat(selectedFeed.data('stock')) || 0;
        
        if (quantity > 0 && availableStock > 0) {
            var $quantityGroup = $('#quantity_kg').closest('.form-group');
            $quantityGroup.find('.stock-alert').remove();
            
            if (quantity > availableStock) {
                $quantityGroup.append('<div class="alert alert-danger alert-sm mt-2 stock-alert"><i class="fas fa-times-circle"></i> Insufficient stock! Available: ' + availableStock.toFixed(2) + '</div>');
            } else if (quantity > availableStock * 0.9) {
                $quantityGroup.append('<div class="alert alert-warning alert-sm mt-2 stock-alert"><i class="fas fa-exclamation-triangle"></i> This will deplete most of the stock</div>');
            }
        }
    }
    
    // Bind calculation to inputs
    $('#quantity_kg, #unit_cost, #batch_id').on('input change', calculateTotals);
    
    // Form validation
    $('#feedIssuanceForm').on('submit', function(e) {
        var selectedFeed = $('#feed_id').find(':selected');
        var availableStock = parseFloat(selectedFeed.data('stock')) || 0;
        var quantity = parseFloat($('#quantity_kg').val()) || 0;
        
        if (quantity > availableStock) {
            if (!confirm('Quantity exceeds available stock (' + availableStock + '). Continue anyway?')) {
                e.preventDefault();
                return false;
            }
        }
    });
    
    // Trigger change on page load if feed is pre-selected
    if ($('#feed_id').val()) {
        $('#feed_id').trigger('change');
    }
    
    // Initial calculation
    calculateTotals();
});
</script>
@stop
