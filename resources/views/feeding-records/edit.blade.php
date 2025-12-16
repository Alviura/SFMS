@extends('layouts.dashboard')

@section('title', 'Edit Feeding Record')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Feeding Record</h1>
            <p class="text-muted mb-0">Update feeding record for {{ $feedingRecord->cow->tag_id }} - {{ $feedingRecord->feeding_date->format('M d, Y') }}</p>
        </div>
        <div>
            <a href="{{ route('feeding-records.show', $feedingRecord) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Details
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
                    <i class="fas fa-hashtag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Record ID</span>
                    <span class="info-box-number">{{ $feedingRecord->id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-edit"></i> Editing mode
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-cow"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Cow</span>
                    <span class="info-box-number">{{ $feedingRecord->cow->tag_id }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> {{ $feedingRecord->cow->name ?? 'Unnamed' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-seedling"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Feed</span>
                    <span class="info-box-number">{{ number_format($feedingRecord->quantity, 1) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-balance-scale"></i> {{ $feedingRecord->unit ?? 'KG' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Feed Date</span>
                    <span class="info-box-number">{{ $feedingRecord->feeding_date->format('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-clock"></i> {{ $feedingRecord->feeding_date->format('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feeding Record Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-utensils mr-1"></i>
                        Feeding Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('feeding-records.update', $feedingRecord) }}" method="POST" id="feedingForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="unit" id="unit" value="{{ old('unit', $feedingRecord->unit) }}">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cow_id"><i class="fas fa-cow mr-1"></i>Cow <span class="text-danger">*</span></label>
                                    <select name="cow_id" id="cow_id" class="form-control select2 @error('cow_id') is-invalid @enderror" required>
                                        <option value="">Select Cow</option>
                                        @foreach($cows as $cow)
                                            <option value="{{ $cow->id }}" {{ old('cow_id', $feedingRecord->cow_id) == $cow->id ? 'selected' : '' }}>{{ $cow->tag_id }} - {{ $cow->name ?? 'Unnamed' }}</option>
                                        @endforeach
                                    </select>
                                    @error('cow_id')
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
                                            <option value="{{ $feed->id }}" {{ old('feed_id', $feedingRecord->feed_id) == $feed->id ? 'selected' : '' }} data-price="{{ $feed->cost_per_unit ?? 0 }}" data-unit="{{ $feed->unit ?: 'KG' }}">{{ $feed->name }} ({{ $feed->type }})</option>
                                        @endforeach
                                    </select>
                                    @error('feed_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feeding_date"><i class="fas fa-calendar mr-1"></i>Feeding Date <span class="text-danger">*</span></label>
                                    <input type="date" name="feeding_date" id="feeding_date" class="form-control @error('feeding_date') is-invalid @enderror" value="{{ old('feeding_date', $feedingRecord->feeding_date->format('Y-m-d')) }}" required>
                                    @error('feeding_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feeding_time"><i class="fas fa-clock mr-1"></i>Feeding Time <span class="text-danger">*</span></label>
                                    <select name="feeding_time" id="feeding_time" class="form-control @error('feeding_time') is-invalid @enderror" required>
                                        <option value="">Select Session</option>
                                        <option value="morning" {{ old('feeding_time', $feedingRecord->feeding_time) == 'morning' ? 'selected' : '' }}>Morning</option>
                                        <option value="afternoon" {{ old('feeding_time', $feedingRecord->feeding_time) == 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                                        <option value="evening" {{ old('feeding_time', $feedingRecord->feeding_time) == 'evening' ? 'selected' : '' }}>Evening</option>
                                    </select>
                                    @error('feeding_time')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity"><i class="fas fa-balance-scale mr-1"></i>Quantity ({{ $feedingRecord->unit ?? 'KG' }}) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $feedingRecord->quantity) }}" required>
                                    @error('quantity')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_cost"><i class="fas fa-money-bill-wave mr-1"></i>Unit Cost (KES/{{ $feedingRecord->unit ?? 'KG' }})</label>
                                    <input type="number" step="0.01" min="0" name="unit_cost" id="unit_cost" class="form-control @error('unit_cost') is-invalid @enderror" value="{{ old('unit_cost', $feedingRecord->cost ? ($feedingRecord->cost / $feedingRecord->quantity) : '') }}">
                                    @error('unit_cost')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_cost"><i class="fas fa-calculator mr-1"></i>Total Cost (KES)</label>
                                    <div class="input-group">
                                        <input type="text" id="total_cost" class="form-control" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">KES</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Auto-calculated</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fed_by"><i class="fas fa-user mr-1"></i>Fed By</label>
                                    <input type="text" name="fed_by" id="fed_by" class="form-control @error('fed_by') is-invalid @enderror" value="{{ old('fed_by', $feedingRecord->fed_by ?? auth()->user()->name) }}" placeholder="Person who fed the animal">
                                    @error('fed_by')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="feeding_method"><i class="fas fa-hand-holding mr-1"></i>Feeding Method</label>
                                    <select name="feeding_method" id="feeding_method" class="form-control @error('feeding_method') is-invalid @enderror">
                                        <option value="">Select Method</option>
                                        <option value="Hand Feeding" {{ old('feeding_method', $feedingRecord->feeding_method) == 'Hand Feeding' ? 'selected' : '' }}>Hand Feeding</option>
                                        <option value="Trough Feeding" {{ old('feeding_method', $feedingRecord->feeding_method) == 'Trough Feeding' ? 'selected' : '' }}>Trough Feeding</option>
                                        <option value="Pasture Feeding" {{ old('feeding_method', $feedingRecord->feeding_method) == 'Pasture Feeding' ? 'selected' : '' }}>Pasture Feeding</option>
                                        <option value="Automated Feeding" {{ old('feeding_method', $feedingRecord->feeding_method) == 'Automated Feeding' ? 'selected' : '' }}>Automated Feeding</option>
                                    </select>
                                    @error('feeding_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="appetite_rating"><i class="fas fa-star mr-1"></i>Appetite Rating (1-5)</label>
                                    <select name="appetite_rating" id="appetite_rating" class="form-control @error('appetite_rating') is-invalid @enderror">
                                        <option value="">Rate Appetite</option>
                                        <option value="1" {{ old('appetite_rating', $feedingRecord->appetite_rating) == '1' ? 'selected' : '' }}>1 - Poor</option>
                                        <option value="2" {{ old('appetite_rating', $feedingRecord->appetite_rating) == '2' ? 'selected' : '' }}>2 - Fair</option>
                                        <option value="3" {{ old('appetite_rating', $feedingRecord->appetite_rating) == '3' ? 'selected' : '' }}>3 - Good</option>
                                        <option value="4" {{ old('appetite_rating', $feedingRecord->appetite_rating) == '4' ? 'selected' : '' }}>4 - Very Good</option>
                                        <option value="5" {{ old('appetite_rating', $feedingRecord->appetite_rating) == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                    </select>
                                    @error('appetite_rating')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="leftover_amount"><i class="fas fa-minus-circle mr-1"></i>Leftover ({{ $feedingRecord->unit ?? 'KG' }})</label>
                                    <input type="number" step="0.01" min="0" name="leftover_amount" id="leftover_amount" class="form-control @error('leftover_amount') is-invalid @enderror" value="{{ old('leftover_amount', $feedingRecord->leftover_amount ?? 0) }}">
                                    @error('leftover_amount')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="actual_consumed"><i class="fas fa-check-circle mr-1"></i>Actually Consumed ({{ $feedingRecord->unit ?? 'KG' }})</label>
                                    <div class="input-group">
                                        <input type="text" id="actual_consumed" class="form-control" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ $feedingRecord->unit ?? 'KG' }}</span>
                                        </div>
                                    </div>
                                    <small class="text-info"><i class="fas fa-info-circle"></i> Quantity - Leftover</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes"><i class="fas fa-sticky-note mr-1"></i>Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Additional notes about the feeding session, behavior observations, etc.">{{ old('notes', $feedingRecord->notes) }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Update Feeding Record
                                        </button>
                                        <a href="{{ route('feeding-records.show', $feedingRecord) }}" class="btn btn-secondary btn-lg">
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
            <!-- Current Record Summary -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Current Record
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="current-record-info">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Record ID:</span>
                            <span class="font-weight-bold">#{{ $feedingRecord->id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cow:</span>
                            <span class="font-weight-bold">{{ $feedingRecord->cow->tag_id }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Feed:</span>
                            <span class="font-weight-bold">{{ $feedingRecord->feed->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Original Date:</span>
                            <span class="font-weight-bold">{{ $feedingRecord->feeding_date->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Original Quantity:</span>
                            <span class="font-weight-bold">{{ number_format($feedingRecord->quantity, 2) }} {{ $feedingRecord->unit ?? 'KG' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Feeding Time:</span>
                            <span class="badge badge-info">{{ ucfirst($feedingRecord->feeding_time) }}</span>
                        </div>
                        @if($feedingRecord->was_consumed !== null)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Status:</span>
                            <span class="badge badge-{{ $feedingRecord->was_consumed ? 'success' : 'danger' }}">
                                {{ $feedingRecord->was_consumed ? 'Consumed' : 'Not Consumed' }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feeding Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Feeding Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="feeding-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Feeding Schedule</div>
                                <small class="text-muted">3 times daily: Morning, Afternoon, Evening</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-balance-scale text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Daily Portions</div>
                                <small class="text-muted">Lactating cows: 20-30kg per day</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-tint text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Water Access</div>
                                <small class="text-muted">Ensure clean water is always available</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-eye text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Monitor Intake</div>
                                <small class="text-muted">Record appetite and leftovers daily</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Feed Tips -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Editing Tips
                    </h3>
                </div>
                <div class="card-body">
                    <div class="feeding-tips">
                        <div class="alert alert-info alert-sm">
                            <h6><i class="fas fa-edit mr-2"></i>Update Guidelines</h6>
                            <ul class="mb-0 pl-3">
                                <li>Verify all information before saving</li>
                                <li>Update quantities if measured accurately</li>
                                <li>Add notes about any changes made</li>
                                <li>Check consumption vs. leftover amounts</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning alert-sm">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes</h6>
                            <ul class="mb-0 pl-3">
                                <li>Record actual consumption if different</li>
                                <li>Update appetite rating if observed</li>
                                <li>Note any behavioral changes</li>
                                <li>Save changes before navigating away</li>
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
.feeding-guidelines, .feeding-tips, .current-record-info {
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

.current-record-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.25rem;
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
    
    // Auto-populate unit cost and unit when feed is selected
    $('#feed_id').on('change', function() {
        var selectedOption = $(this).find(':selected');
        var price = selectedOption.data('price');
        var unit = selectedOption.data('unit');

        if (price) {
            $('#unit_cost').val(price);
            calculateTotalCost();
        }

        if (unit) {
            $('#unit').val(unit);
            // Update labels that use the unit
            $('label[for="quantity"]').html('<i class="fas fa-balance-scale mr-1"></i>Quantity (' + unit + ') <span class="text-danger">*</span>');
            $('label[for="unit_cost"]').html('<i class="fas fa-money-bill-wave mr-1"></i>Unit Cost (KES/' + unit + ')');
            $('label[for="leftover_amount"]').html('<i class="fas fa-minus-circle mr-1"></i>Leftover (' + unit + ')');
            $('#actual_consumed').next().find('.input-group-text').text(unit);
        }
    });
    
    // Calculate total cost
    function calculateTotalCost() {
        var quantity = parseFloat($('#quantity').val()) || 0;
        var unitCost = parseFloat($('#unit_cost').val()) || 0;
        
        var totalCost = quantity * unitCost;
        $('#total_cost').val(totalCost.toFixed(2));
    }
    
    // Calculate actual consumed
    function calculateConsumed() {
        var quantity = parseFloat($('#quantity').val()) || 0;
        var leftover = parseFloat($('#leftover_amount').val()) || 0;
        
        var consumed = Math.max(0, quantity - leftover);
        $('#actual_consumed').val(consumed.toFixed(2));
    }
    
    // Recalculate when inputs change
    $('#quantity, #unit_cost').on('input', calculateTotalCost);
    $('#quantity, #leftover_amount').on('input', calculateConsumed);
    
    // Initial calculations
    calculateTotalCost();
    calculateConsumed();
    
    // Set the unit and cost for the initially selected feed, if any
    function setInitialFeedData() {
        var selectedOption = $('#feed_id').find(':selected');
        if (selectedOption.length && selectedOption.val() !== '') {
            var unit = selectedOption.data('unit');
            if (unit) {
                $('#unit').val(unit);
                // Update labels that use the unit
                $('label[for="quantity"]').html('<i class="fas fa-balance-scale mr-1"></i>Quantity (' + unit + ') <span class="text-danger">*</span>');
                $('label[for="unit_cost"]').html('<i class="fas fa-money-bill-wave mr-1"></i>Unit Cost (KES/' + unit + ')');
                $('label[for="leftover_amount"]').html('<i class="fas fa-minus-circle mr-1"></i>Leftover (' + unit + ')');
                $('#actual_consumed').next().find('.input-group-text').text(unit);
            }
        }
    }

    // Run on page load
    setInitialFeedData();
    
    // Appetite rating validation
    $('#appetite_rating').on('change', function() {
        var rating = parseInt($(this).val());
        var $group = $(this).closest('.form-group');
        
        $group.find('.appetite-alert').remove();
        
        if (!isNaN(rating)) {
            var alertClass = '';
            var alertText = '';
            
            if (rating <= 2) {
                alertClass = 'alert-danger';
                alertText = '<i class="fas fa-exclamation-triangle"></i> Poor appetite - check health';
            } else if (rating >= 4) {
                alertClass = 'alert-success';
                alertText = '<i class="fas fa-check"></i> Good appetite';
            }
            
            if (alertClass) {
                $group.append('<div class="alert ' + alertClass + ' alert-sm mt-2 appetite-alert">' + alertText + '</div>');
            }
        }
    });
    
    // Leftover validation
    $('#leftover_amount').on('input', function() {
        var leftover = parseFloat($(this).val()) || 0;
        var quantity = parseFloat($('#quantity').val()) || 0;
        var $group = $(this).closest('.form-group');
        
        $group.find('.leftover-alert').remove();
        
        if (leftover > quantity) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 leftover-alert"><i class="fas fa-exclamation-triangle"></i> Leftover cannot exceed quantity fed</div>');
            $(this).val(quantity.toFixed(2));
            calculateConsumed();
        } else if (leftover > (quantity * 0.3)) {
            $group.append('<div class="alert alert-info alert-sm mt-2 leftover-alert"><i class="fas fa-info-circle"></i> High leftover amount - check appetite</div>');
        }
    });
    
    // Form validation
    $('#feedingForm').on('submit', function(e) {
        var isValid = true;
        var errorMessages = [];
        
        // Check required fields
        var requiredFields = ['cow_id', 'feed_id', 'feeding_date', 'quantity', 'feeding_time'];
        
        requiredFields.forEach(function(field) {
            if (!$('#' + field).val()) {
                errorMessages.push('Please fill in the ' + field.replace('_', ' '));
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Validate quantity
        var quantity = parseFloat($('#quantity').val());
        if (isNaN(quantity) || quantity <= 0) {
            errorMessages.push('Please enter a valid quantity');
            $('#quantity').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate leftover amount
        var leftover = parseFloat($('#leftover_amount').val()) || 0;
        if (leftover > quantity) {
            errorMessages.push('Leftover amount cannot exceed quantity fed');
            $('#leftover_amount').addClass('is-invalid');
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
});
</script>
@stop
