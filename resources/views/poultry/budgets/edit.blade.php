@extends('layouts.dashboard')

@section('title', 'Edit Budget')

@section('content_header')
    <h1>Edit Budget</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Budget</h1>
        <a href="{{ route('poultry.budgets.show', $budget->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Back to Details
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Error!</strong> Please fix the following issues:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('poultry.budgets.update', $budget->id) }}" method="POST" id="budgetForm">
        @csrf
        @method('PUT')

        <!-- Budget Information -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-info-circle mr-2"></i>Budget Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Budget Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $budget->name) }}" 
                                   required
                                   placeholder="e.g., Q1 2025 Operations Budget">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="period">Budget Period <span class="text-danger">*</span></label>
                            <select class="form-control @error('period') is-invalid @enderror" 
                                    id="period" 
                                    name="period" 
                                    required>
                                <option value="">Select Period</option>
                                <option value="monthly" {{ old('period', $budget->period) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="quarterly" {{ old('period', $budget->period) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                <option value="annual" {{ old('period', $budget->period) == 'annual' ? 'selected' : '' }}>Annual</option>
                                <option value="custom" {{ old('period', $budget->period) == 'custom' ? 'selected' : '' }}>Custom Period</option>
                            </select>
                            @error('period')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Start Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('start_date') is-invalid @enderror" 
                                   id="start_date" 
                                   name="start_date" 
                                   value="{{ old('start_date', $budget->start_date->format('Y-m-d')) }}" 
                                   required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('end_date') is-invalid @enderror" 
                                   id="end_date" 
                                   name="end_date" 
                                   value="{{ old('end_date', $budget->end_date->format('Y-m-d')) }}" 
                                   required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3"
                                      placeholder="Optional: Add notes about this budget">{{ old('description', $budget->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Budget Items -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-list mr-2"></i>Budget Items
                </h6>
                <button type="button" class="btn btn-sm btn-light" id="addItemBtn">
                    <i class="fas fa-plus mr-1"></i> Add Item
                </button>
            </div>
            <div class="card-body">
                <div id="budgetItemsContainer">
                    <!-- Existing budget items will be loaded here -->
                </div>

                <!-- Totals Row -->
                <div class="row mt-3 pt-3 border-top">
                    <div class="col-md-8">
                        <h5 class="mb-0">Total Budget</h5>
                    </div>
                    <div class="col-md-4">
                        <h4 class="mb-0 text-right text-primary">
                            KES <span id="totalAmount">0.00</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('poultry.budgets.show', $budget->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Update Budget
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Budget Item Template -->
<template id="budgetItemTemplate">
    <div class="budget-item border rounded p-3 mb-3">
        <div class="row">
            <div class="col-md-5">
                <div class="form-group mb-md-0">
                    <label>Category <span class="text-danger">*</span></label>
                    <select class="form-control item-category" name="items[INDEX][category]" required>
                        <option value="">Select Category</option>
                        @foreach($costCategories as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-md-0">
                    <label>Amount (KES) <span class="text-danger">*</span></label>
                    <input type="number" 
                           class="form-control item-amount" 
                           name="items[INDEX][amount]" 
                           step="0.01" 
                           min="0" 
                           required 
                           placeholder="0.00">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-md-0">
                    <label>Notes</label>
                    <input type="text" 
                           class="form-control" 
                           name="items[INDEX][notes]" 
                           placeholder="Optional notes">
                </div>
            </div>
            <div class="col-md-1">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger btn-block remove-item-btn">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <input type="hidden" name="items[INDEX][id]" value="">
    </div>
</template>
@endsection

@push('scripts')
<script>
    let itemIndex = 0;
    const existingItems = @json($budget->budgetItems);

    // Load existing items on page load
    $(document).ready(function() {
        if (existingItems.length > 0) {
            existingItems.forEach(item => {
                addBudgetItem(item);
            });
        } else {
            addBudgetItem();
        }
    });

    // Add budget item button
    $('#addItemBtn').click(function() {
        addBudgetItem();
    });

    // Add budget item function
    function addBudgetItem(existingItem = null) {
        const template = $('#budgetItemTemplate').html();
        const newItem = template.replace(/INDEX/g, itemIndex);
        $('#budgetItemsContainer').append(newItem);
        
        if (existingItem) {
            const itemElement = $('.budget-item').last();
            itemElement.find('.item-category').val(existingItem.name);
            itemElement.find('.item-amount').val(existingItem.amount);
            itemElement.find('input[name*="[notes]"]').val(existingItem.notes || '');
            itemElement.find('input[name*="[id]"]').val(existingItem.id);
        }
        
        itemIndex++;
        updateTotal();
    }

    // Remove budget item
    $(document).on('click', '.remove-item-btn', function() {
        if ($('.budget-item').length > 1) {
            $(this).closest('.budget-item').remove();
            updateTotal();
        } else {
            alert('Budget must have at least one item.');
        }
    });

    // Update total when amounts change
    $(document).on('input', '.item-amount', function() {
        updateTotal();
    });

    // Calculate and update total
    function updateTotal() {
        let total = 0;
        $('.item-amount').each(function() {
            const value = parseFloat($(this).val()) || 0;
            total += value;
        });
        $('#totalAmount').text(total.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }));
    }

    // Form validation
    $('#budgetForm').submit(function(e) {
        // Check if at least one item exists
        if ($('.budget-item').length === 0) {
            e.preventDefault();
            alert('Please add at least one budget item.');
            return false;
        }

        // Check if all items have category and amount
        let valid = true;
        $('.budget-item').each(function() {
            const category = $(this).find('.item-category').val();
            const amount = $(this).find('.item-amount').val();
            
            if (!category || !amount || parseFloat(amount) <= 0) {
                valid = false;
                $(this).addClass('border-danger');
            } else {
                $(this).removeClass('border-danger');
            }
        });

        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields for each budget item.');
            return false;
        }
    });

    // Date validation
    $('#end_date').change(function() {
        const startDate = new Date($('#start_date').val());
        const endDate = new Date($(this).val());
        
        if (endDate <= startDate) {
            alert('End date must be after start date');
            $(this).val('');
        }
    });
</script>
@endpush
