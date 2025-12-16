@extends('layouts.dashboard')

@section('title', isset($feed) ? 'Edit Feed' : 'Add New Feed')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-wheat-awn mr-2"></i>{{ isset($feed) ? 'Edit' : 'Add New' }} Feed</h1>
            <p class="text-muted mb-0">{{ isset($feed) ? 'Update feed information and nutritional details' : 'Register a new feed type with complete nutritional profile' }}</p>
        </div>
        <div>
            <a href="{{ route('poultry.feeds.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Feeds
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
                    <i class="fas fa-boxes"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Feed Types</span>
                    <span class="info-box-number">{{ \App\Models\PoultryFeed::count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-primary">
                            <i class="fas fa-chart-line"></i> In catalog
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-warehouse"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Stock</span>
                    <span class="info-box-number">{{ number_format(\App\Models\PoultryFeed::sum('current_stock_kg') ?? 0) }} kg</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 85%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-check-circle"></i> Available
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
                    <span class="info-box-text">Low Stock Items</span>
                    <span class="info-box-number">{{ \App\Models\PoultryFeed::whereRaw('current_stock_kg <= reorder_level_kg')->count() }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-bell"></i> Need reorder
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-dollar-sign"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Value</span>
                    <span class="info-box-number">KES {{ number_format(\App\Models\PoultryFeed::sum(\DB::raw('current_stock_kg * cost_per_kg')) ?? 0) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-coins"></i> Inventory value
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Feed Form -->
            <form action="{{ isset($feed) ? route('poultry.feeds.update', $feed) : route('poultry.feeds.store') }}" 
                  method="POST" id="feedForm">
                @csrf
                @if(isset($feed))
                    @method('PUT')
                @endif
                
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="current_stock_kg"><i class="fas fa-boxes mr-1"></i>Opening Stock (KG) <span class="text-danger">*</span></label>
                                    <input type="number"
                                           class="form-control @error('current_stock_kg') is-invalid @enderror"
                                           id="current_stock_kg"
                                           name="current_stock_kg"
                                           value="{{ old('current_stock_kg', $feed->current_stock_kg ?? 0) }}"
                                           step="0.01"
                                           required>
                                    @error('current_stock_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name"><i class="fas fa-tag mr-1"></i>Feed Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $feed->name ?? '') }}" 
                                           placeholder="e.g., Layer Mash Premium"
                                           required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="feed_type"><i class="fas fa-layer-group mr-1"></i>Feed Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('feed_type') is-invalid @enderror" 
                                            id="feed_type" 
                                            name="feed_type" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="starter" {{ old('feed_type', $feed->feed_type ?? '') == 'starter' ? 'selected' : '' }}>Starter (0-6 weeks)</option>
                                        <option value="grower" {{ old('feed_type', $feed->feed_type ?? '') == 'grower' ? 'selected' : '' }}>Grower (6-18 weeks)</option>
                                        <option value="finisher" {{ old('feed_type', $feed->feed_type ?? '') == 'finisher' ? 'selected' : '' }}>Finisher (Broilers)</option>
                                        <option value="layer" {{ old('feed_type', $feed->feed_type ?? '') == 'layer' ? 'selected' : '' }}>Layer (18+ weeks)</option>
                                        <option value="breeder" {{ old('feed_type', $feed->feed_type ?? '') == 'breeder' ? 'selected' : '' }}>Breeder</option>
                                    </select>
                                    @error('feed_type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nutritional Composition -->
                <div class="card card-success card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-dna mr-1"></i>
                            Nutritional Composition
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="protein_percentage"><i class="fas fa-flask mr-1"></i>Protein (%)</label>
                                    <input type="number" 
                                           class="form-control @error('protein_percentage') is-invalid @enderror" 
                                           id="protein_percentage" 
                                           name="protein_percentage" 
                                           value="{{ old('protein_percentage', $feed->protein_percentage ?? '') }}" 
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 18.5">
                                    @error('protein_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="energy_kcal_per_kg"><i class="fas fa-bolt mr-1"></i>Energy (kcal/kg)</label>
                                    <input type="number" 
                                           class="form-control @error('energy_kcal_per_kg') is-invalid @enderror" 
                                           id="energy_kcal_per_kg" 
                                           name="energy_kcal_per_kg" 
                                           value="{{ old('energy_kcal_per_kg', $feed->energy_kcal_per_kg ?? '') }}" 
                                           step="1"
                                           min="0"
                                           placeholder="e.g., 2800">
                                    @error('energy_kcal_per_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fiber_percentage"><i class="fas fa-seedling mr-1"></i>Fiber (%)</label>
                                    <input type="number" 
                                           class="form-control @error('fiber_percentage') is-invalid @enderror" 
                                           id="fiber_percentage" 
                                           name="fiber_percentage" 
                                           value="{{ old('fiber_percentage', $feed->fiber_percentage ?? '') }}" 
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 4.5">
                                    @error('fiber_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fat_percentage"><i class="fas fa-tint mr-1"></i>Fat (%)</label>
                                    <input type="number" 
                                           class="form-control @error('fat_percentage') is-invalid @enderror" 
                                           id="fat_percentage" 
                                           name="fat_percentage" 
                                           value="{{ old('fat_percentage', $feed->fat_percentage ?? '') }}" 
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 3.5">
                                    @error('fat_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="calcium_percentage"><i class="fas fa-bone mr-1"></i>Calcium (%)</label>
                                    <input type="number" 
                                           class="form-control @error('calcium_percentage') is-invalid @enderror" 
                                           id="calcium_percentage" 
                                           name="calcium_percentage" 
                                           value="{{ old('calcium_percentage', $feed->calcium_percentage ?? '') }}" 
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 3.8">
                                    @error('calcium_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Important for egg shell formation</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phosphorus_percentage"><i class="fas fa-atom mr-1"></i>Phosphorus (%)</label>
                                    <input type="number" 
                                           class="form-control @error('phosphorus_percentage') is-invalid @enderror" 
                                           id="phosphorus_percentage" 
                                           name="phosphorus_percentage" 
                                           value="{{ old('phosphorus_percentage', $feed->phosphorus_percentage ?? '') }}" 
                                           step="0.1"
                                           min="0"
                                           max="100"
                                           placeholder="e.g., 0.65">
                                    @error('phosphorus_percentage')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Essential for bone development</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inventory & Pricing -->
                <div class="card card-warning card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-coins mr-1"></i>
                            Inventory & Pricing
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
                                    <label for="warehouse_id"><i class="fas fa-warehouse mr-1"></i>Warehouse <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('warehouse_id') is-invalid @enderror" 
                                            id="warehouse_id" 
                                            name="warehouse_id" 
                                            required>
                                        <option value="">Select Warehouse</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" 
                                                    {{ old('warehouse_id', $feed->warehouse_id ?? '') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_of_measure"><i class="fas fa-balance-scale mr-1"></i>Unit <span class="text-danger">*</span></label>
                                    <select class="form-control @error('unit_of_measure') is-invalid @enderror" 
                                            id="unit_of_measure" 
                                            name="unit_of_measure" 
                                            required>
                                        <option value="kg" {{ old('unit_of_measure', $feed->unit_of_measure ?? '') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                        <option value="bag" {{ old('unit_of_measure', $feed->unit_of_measure ?? '') == 'bag' ? 'selected' : '' }}>Bag (50kg)</option>
                                        <option value="ton" {{ old('unit_of_measure', $feed->unit_of_measure ?? '') == 'ton' ? 'selected' : '' }}>Ton</option>
                                    </select>
                                    @error('unit_of_measure')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="quantity_in_stock"><i class="fas fa-boxes mr-1"></i>Opening Stock <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('quantity_in_stock') is-invalid @enderror" 
                                           id="quantity_in_stock" 
                                           name="quantity_in_stock" 
                                           value="{{ old('quantity_in_stock', $feed->quantity_in_stock ?? 0) }}" 
                                           step="0.01"
                                           min="0"
                                           required>
                                    @error('quantity_in_stock')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cost_per_unit"><i class="fas fa-dollar-sign mr-1"></i>Cost Per Unit (KES) <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('cost_per_unit') is-invalid @enderror" 
                                           id="cost_per_unit" 
                                           name="cost_per_unit" 
                                           value="{{ old('cost_per_unit', $feed->cost_per_unit ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           required
                                           placeholder="Enter cost per unit">
                                    @error('cost_per_unit')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted" id="total-value-info"></small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="reorder_level"><i class="fas fa-bell mr-1"></i>Reorder Level</label>
                                    <input type="number" 
                                           class="form-control @error('reorder_level') is-invalid @enderror" 
                                           id="reorder_level" 
                                           name="reorder_level" 
                                           value="{{ old('reorder_level', $feed->reorder_level ?? '') }}" 
                                           step="0.01"
                                           min="0"
                                           placeholder="Minimum stock level">
                                    @error('reorder_level')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Alert when stock falls below this level</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Supplier & Batch Info -->
                <div class="card card-info card-outline elevation-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-truck mr-1"></i>
                            Supplier & Batch Information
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
                                    <label for="supplier"><i class="fas fa-user-tie mr-1"></i>Supplier</label>
                                    <input type="text" 
                                           class="form-control @error('supplier') is-invalid @enderror" 
                                           id="supplier" 
                                           name="supplier" 
                                           value="{{ old('supplier', $feed->supplier ?? '') }}" 
                                           placeholder="Supplier name">
                                    @error('supplier')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="manufacturer"><i class="fas fa-industry mr-1"></i>Manufacturer</label>
                                    <input type="text" 
                                           class="form-control @error('manufacturer') is-invalid @enderror" 
                                           id="manufacturer" 
                                           name="manufacturer" 
                                           value="{{ old('manufacturer', $feed->manufacturer ?? '') }}" 
                                           placeholder="Manufacturer name">
                                    @error('manufacturer')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="batch_number"><i class="fas fa-hashtag mr-1"></i>Batch Number</label>
                                    <input type="text" 
                                           class="form-control @error('batch_number') is-invalid @enderror" 
                                           id="batch_number" 
                                           name="batch_number" 
                                           value="{{ old('batch_number', $feed->batch_number ?? '') }}" 
                                           placeholder="Batch/Lot number">
                                    @error('batch_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="manufacturing_date"><i class="fas fa-calendar-plus mr-1"></i>Manufacturing Date</label>
                                    <input type="date" 
                                           class="form-control @error('manufacturing_date') is-invalid @enderror" 
                                           id="manufacturing_date" 
                                           name="manufacturing_date" 
                                           value="{{ old('manufacturing_date', isset($feed) && $feed->manufacturing_date ? $feed->manufacturing_date->format('Y-m-d') : '') }}">
                                    @error('manufacturing_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="expiry_date"><i class="fas fa-calendar-times mr-1"></i>Expiry Date</label>
                                    <input type="date" 
                                           class="form-control @error('expiry_date') is-invalid @enderror" 
                                           id="expiry_date" 
                                           name="expiry_date" 
                                           value="{{ old('expiry_date', isset($feed) && $feed->expiry_date ? $feed->expiry_date->format('Y-m-d') : '') }}">
                                    @error('expiry_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">Feed shelf life</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-sticky-note mr-1"></i>Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="3" 
                                              placeholder="Additional information about this feed...">{{ old('description', $feed->description ?? '') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card elevation-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save mr-2"></i>{{ isset($feed) ? 'Update Feed' : 'Save Feed' }}
                            </button>
                            <a href="{{ route('poultry.feeds.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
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
                                <div class="font-weight-bold">Quality Control</div>
                                <small class="text-muted">Verify nutritional content matches label specifications</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-warehouse text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Storage</div>
                                <small class="text-muted">Store in cool, dry place away from sunlight</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Expiry Tracking</div>
                                <small class="text-muted">Monitor expiry dates and use FIFO method</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-bell text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Reorder Alerts</div>
                                <small class="text-muted">Set appropriate reorder levels to avoid stockouts</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Nutritional Requirements Reference -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nutritional Requirements
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info alert-sm mb-2">
                        <h6><i class="fas fa-drumstick-bite mr-2"></i>Broiler Feed</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Starter: 21-23% protein, 2900-3000 kcal/kg</li>
                            <li>Finisher: 19-20% protein, 3000-3100 kcal/kg</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning alert-sm mb-2">
                        <h6><i class="fas fa-egg mr-2"></i>Layer Feed</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Layer: 16-18% protein, 2700-2800 kcal/kg</li>
                            <li>Calcium: 3.5-4.5% for shell quality</li>
                        </ul>
                    </div>

                    <div class="alert alert-success alert-sm">
                        <h6><i class="fas fa-seedling mr-2"></i>Growth Stages</h6>
                        <ul class="mb-0 pl-3 small">
                            <li>Grower: 18-19% protein, 2800-2900 kcal/kg</li>
                            <li>Adjust based on performance</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Best Practices -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Best Practices
                    </h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 pl-3">
                        <li>Source from certified manufacturers</li>
                        <li>Check for pest damage before storage</li>
                        <li>Maintain proper humidity levels</li>
                        <li>Record batch numbers for traceability</li>
                        <li>Calculate feed conversion ratios</li>
                        <li>Regular quality testing</li>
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
.feed-guidelines {
    font-size: 0.9rem;
}

.info-box-number {
    font-weight: bold;
}

.alert-sm {
    padding: 0.5rem;
    margin-bottom: 0.5rem;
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
    
    // Calculate total inventory value
    function calculateTotalValue() {
        var quantity = parseFloat($('#current_stock_kg').val()) || 0;
        var cost = parseFloat($('#cost_per_kg').val()) || 0;
        var total = quantity * cost;
        
        if (quantity && cost) {
            $('#total-value-info').html('<i class="fas fa-calculator"></i> Total inventory value: KES ' + 
                                      total.toLocaleString('en-KE', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#total-value-info').html('');
        }
    }
    
    $('#current_stock_kg, #cost_per_kg').on('input', calculateTotalValue);
    
    // Expiry date validation
    $('#feedForm').on('submit', function(e) {
        var mfgDate = $('#manufacturing_date').val();
        var expDate = $('#expiry_date').val();
        
        if (mfgDate && expDate && new Date(expDate) <= new Date(mfgDate)) {
            e.preventDefault();
            alert('Error: Expiry date must be after manufacturing date.');
            return false;
        }
        
        return true;
    });

    // Calculate on page load
    calculateTotalValue();
});
</script>
@stop
