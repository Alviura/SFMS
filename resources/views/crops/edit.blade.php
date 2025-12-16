@extends('layouts.dashboard')

@section('title', 'Edit Crop')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-edit mr-2"></i>Edit Crop</h1>
            <p class="text-muted mb-0">Update crop variety information for systematic agricultural planning and rotation management</p>
        </div>
        <div>
            <a href="{{ route('crops.show', $crop) }}" class="btn btn-secondary">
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
                    <i class="fas fa-leaf"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Current Crop</span>
                    <span class="info-box-number">{{ $crop->name }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-seedling"></i> Editing variety
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-tag"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Category</span>
                    <span class="info-box-number">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-tags"></i> Current category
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
                    <span class="info-box-text">Growing Period</span>
                    <span class="info-box-number">{{ $crop->growing_days_min ?? $crop->growing_days_max ?? 'N/A' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-warning">
                            <i class="fas fa-hourglass-half"></i> Days to maturity
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-calendar-day"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Last Updated</span>
                    <span class="info-box-number">{{ $crop->updated_at->format('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ $crop->updated_at->format('M Y') }}
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->

    <div class="row">
        <div class="col-lg-8">
            <!-- Crop Information Form -->
            <div class="card card-primary card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-1"></i>
                        Edit Crop Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('crops.update', $crop) }}" method="POST" id="cropForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="crop_name"><i class="fas fa-leaf mr-1"></i>Crop Name <span class="text-danger">*</span></label>
                                    <input type="text" name="crop_name" id="crop_name" class="form-control @error('crop_name') is-invalid @enderror" value="{{ old('crop_name', $crop->name) }}" placeholder="e.g., Maize, Beans" required>
                                    @error('crop_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="scientific_name"><i class="fas fa-dna mr-1"></i>Scientific Name</label>
                                    <input type="text" name="scientific_name" id="scientific_name" class="form-control @error('scientific_name') is-invalid @enderror" value="{{ old('scientific_name', $crop->scientific_name) }}" placeholder="e.g., Zea mays, Phaseolus vulgaris">
                                    @error('scientific_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category"><i class="fas fa-tags mr-1"></i>Category <span class="text-danger">*</span></label>
                                    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required onchange="showCategoryInfo()">
                                        <option value="">Select Category</option>
                                        <option value="cereal" {{ old('category', $crop->category) == 'cereal' ? 'selected' : '' }}>Cereal</option>
                                        <option value="legume" {{ old('category', $crop->category) == 'legume' ? 'selected' : '' }}>Legume</option>
                                        <option value="vegetable" {{ old('category', $crop->category) == 'vegetable' ? 'selected' : '' }}>Vegetable</option>
                                        <option value="fruit" {{ old('category', $crop->category) == 'fruit' ? 'selected' : '' }}>Fruit</option>
                                        <option value="root" {{ old('category', $crop->category) == 'root' ? 'selected' : '' }}>Root</option>
                                        <option value="tuber" {{ old('category', $crop->category) == 'tuber' ? 'selected' : '' }}>Tuber</option>
                                        <option value="forage" {{ old('category', $crop->category) == 'forage' ? 'selected' : '' }}>Forage</option>
                                        <option value="fiber" {{ old('category', $crop->category) == 'fiber' ? 'selected' : '' }}>Fiber</option>
                                        <option value="oil" {{ old('category', $crop->category) == 'oil' ? 'selected' : '' }}>Oil</option>
                                        <option value="sugar" {{ old('category', $crop->category) == 'sugar' ? 'selected' : '' }}>Sugar</option>
                                        <option value="other" {{ old('category', $crop->category) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type"><i class="fas fa-clock mr-1"></i>Crop Type</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" onchange="showTypeInfo()">
                                        <option value="">Select Type</option>
                                        <option value="annual" {{ old('type', $crop->type ?? 'annual') == 'annual' ? 'selected' : '' }}>Annual</option>
                                        <option value="perennial" {{ old('type', $crop->type) == 'perennial' ? 'selected' : '' }}>Perennial</option>
                                        <option value="biennial" {{ old('type', $crop->type) == 'biennial' ? 'selected' : '' }}>Biennial</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="growing_period_days"><i class="fas fa-calendar-alt mr-1"></i>Growing Period (Days)</label>
                                    <input type="number" min="1" max="365" name="growing_period_days" id="growing_period_days" class="form-control @error('growing_period_days') is-invalid @enderror" value="{{ old('growing_period_days', $crop->growing_days_min ?? $crop->growing_days_max) }}" placeholder="90" onchange="validateGrowingPeriod()">
                                    @error('growing_period_days')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"><i class="fas fa-align-left mr-1"></i>Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Describe the crop characteristics, growing requirements, yield expectations, and any special considerations">{{ old('description', $crop->description) }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="planting_instructions"><i class="fas fa-tractor mr-1"></i>Planting Instructions</label>
                                    <textarea name="planting_instructions" id="planting_instructions" class="form-control @error('planting_instructions') is-invalid @enderror" rows="3" placeholder="Include planting method, spacing, depth, seed rate, and other planting details">{{ old('planting_instructions', $crop->planting_instructions) }}</textarea>
                                    @error('planting_instructions')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvesting_instructions"><i class="fas fa-cut mr-1"></i>Harvesting Instructions</label>
                                    <textarea name="harvesting_instructions" id="harvesting_instructions" class="form-control @error('harvesting_instructions') is-invalid @enderror" rows="3" placeholder="Include harvesting methods, timing indicators, post-harvest handling">{{ old('harvesting_instructions', $crop->harvesting_instructions) }}</textarea>
                                    @error('harvesting_instructions')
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
                                            <i class="fas fa-save mr-2"></i>Update Crop
                                        </button>
                                        <a href="{{ route('crops.show', $crop) }}" class="btn btn-secondary btn-lg">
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
            <!-- Current Crop Info -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-seedling mr-1"></i>
                        Current Crop Info
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="current-crop-info">
                        <div class="text-center mb-3">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; border: 3px solid #28a745;">
                                <i class="fas fa-seedling fa-3x text-success"></i>
                            </div>
                        </div>
                        
                        <h5 class="text-center">{{ $crop->name }}</h5>
                        @if($crop->scientific_name)
                        <p class="text-center text-muted"><em>{{ $crop->scientific_name }}</em></p>
                        @endif
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Category</div>
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $crop->category)) }}</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Type</div>
                                <small class="text-muted">{{ ucfirst($crop->type ?? 'Annual') }}</small>
                            </div>
                        </div>
                        
                        @if($crop->growing_days_min || $crop->growing_days_max)
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Growing Period</div>
                                <small class="text-muted">
                                    @if($crop->growing_days_min && $crop->growing_days_max && $crop->growing_days_min != $crop->growing_days_max)
                                        {{ $crop->growing_days_min }}-{{ $crop->growing_days_max }} days
                                    @else
                                        {{ $crop->growing_days_min ?? $crop->growing_days_max }} days
                                    @endif
                                </small>
                            </div>
                        </div>
                        @endif
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Last Updated</div>
                                <small class="text-muted">{{ $crop->updated_at->format('F d, Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Category Information -->
            <div class="card card-warning card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Category Information
                    </h3>
                </div>
                <div class="card-body">
                    <div id="categoryInfo" style="display: none;">
                        <!-- Category information will be populated by JavaScript -->
                    </div>
                    
                    <div class="alert alert-info alert-sm">
                        <h6><i class="fas fa-lightbulb mr-2"></i>Edit Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Update based on field experience</li>
                            <li>Ensure category matches actual crop type</li>
                            <li>Include specific variety information</li>
                            <li>Update growing periods from actual data</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Quick Actions -->
            <div class="card card-info card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="crop-actions">
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="calculateMaturity()">
                            <i class="fas fa-calculator mr-2"></i>Calculate Maturity
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="showCropRotation()">
                            <i class="fas fa-sync-alt mr-2"></i>Crop Rotation Guide
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block mb-2" onclick="previewCrop()">
                            <i class="fas fa-eye mr-2"></i>Preview Changes
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-block" onclick="confirmDelete()">
                            <i class="fas fa-trash mr-2"></i>Delete Crop
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col-lg-4 -->
    </div>
    <!-- /.row -->

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                        Confirm Deletion
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-exclamation-triangle text-warning fa-3x"></i>
                    </div>
                    <p class="text-center">Are you sure you want to delete this crop?</p>
                    <p class="text-center text-muted">
                        <strong>{{ $crop->name }}</strong>
                        @if($crop->scientific_name) - <em>{{ $crop->scientific_name }}</em> @endif
                    </p>
                    <p class="text-center text-muted">This action cannot be undone and may affect existing planting records.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('crops.destroy', $crop) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-2"></i>Delete Crop
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
.crop-actions {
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

.current-crop-info {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Show category info on load if category is selected
    showCategoryInfo();
});

function showCategoryInfo() {
    var category = document.getElementById('category').value;
    var categoryInfoDiv = document.getElementById('categoryInfo');
    
    var categoryData = {
        'cereal': {
            title: 'Cereal Crops',
            description: 'Grains and seed crops including maize, wheat, rice',
            examples: 'Maize, Wheat, Rice, Sorghum, Millet',
            characteristics: 'High carbohydrate content, staple foods',
            color: '#F4A460'
        },
        'legume': {
            title: 'Legume Crops',
            description: 'Nitrogen-fixing crops that improve soil fertility',
            examples: 'Beans, Peas, Groundnuts, Cowpeas',
            characteristics: 'Fix nitrogen, protein-rich, improve soil',
            color: '#32CD32'
        },
        'vegetable': {
            title: 'Vegetable Crops',
            description: 'Fresh vegetables for direct consumption',
            examples: 'Tomatoes, Onions, Kale, Spinach',
            characteristics: 'High nutritional value, short growing period',
            color: '#228B22'
        },
        'fruit': {
            title: 'Fruit Crops',
            description: 'Tree and vine fruits',
            examples: 'Mangoes, Bananas, Avocados, Passion fruit',
            characteristics: 'Perennial, high value, vitamins',
            color: '#FF6347'
        },
        'root': {
            title: 'Root Crops',
            description: 'Crops grown for their underground roots',
            examples: 'Carrots, Beets, Radishes',
            characteristics: 'Underground storage, nutritious',
            color: '#8B4513'
        },
        'tuber': {
            title: 'Tuber Crops',
            description: 'Underground storage organs',
            examples: 'Potatoes, Sweet potatoes, Cassava',
            characteristics: 'Starchy tubers, carbohydrates',
            color: '#CD853F'
        },
        'forage': {
            title: 'Forage Crops',
            description: 'Animal feed crops and pasture grasses',
            examples: 'Napier grass, Rhodes grass, Lucerne',
            characteristics: 'Animal nutrition, high protein',
            color: '#9ACD32'
        },
        'fiber': {
            title: 'Fiber Crops',
            description: 'Crops grown for fiber production',
            examples: 'Cotton, Sisal, Flax',
            characteristics: 'Industrial use, fiber content',
            color: '#DEB887'
        },
        'oil': {
            title: 'Oil Crops',
            description: 'Crops grown for oil extraction',
            examples: 'Sunflower, Groundnuts, Soybeans',
            characteristics: 'High oil content, industrial use',
            color: '#FFD700'
        },
        'sugar': {
            title: 'Sugar Crops',
            description: 'Crops grown for sugar production',
            examples: 'Sugarcane, Sugar beet',
            characteristics: 'High sugar content, industrial processing',
            color: '#E6E6FA'
        },
        'other': {
            title: 'Other Crops',
            description: 'Miscellaneous crops not in other categories',
            examples: 'Various specialty crops',
            characteristics: 'Diverse characteristics',
            color: '#708090'
        }
    };
    
    if (category && categoryData[category]) {
        var data = categoryData[category];
        categoryInfoDiv.innerHTML = `
            <div class="alert alert-info" style="border-left: 4px solid ${data.color};">
                <h6><strong>${data.title}</strong></h6>
                <p class="mb-2"><strong>Description:</strong> ${data.description}</p>
                <p class="mb-2"><strong>Examples:</strong> ${data.examples}</p>
                <p class="mb-0"><strong>Characteristics:</strong> ${data.characteristics}</p>
            </div>
        `;
        categoryInfoDiv.style.display = 'block';
    } else {
        categoryInfoDiv.style.display = 'none';
    }
}

function showTypeInfo() {
    var type = document.getElementById('type').value;
    var $group = $('#type').closest('.form-group');
    
    $group.find('.type-alert').remove();
    
    switch(type) {
        case 'annual':
            $group.append('<div class="alert alert-success alert-sm mt-2 type-alert"><i class="fas fa-calendar"></i> Annual crops complete lifecycle in one year</div>');
            break;
        case 'perennial':
            $group.append('<div class="alert alert-warning alert-sm mt-2 type-alert"><i class="fas fa-infinity"></i> Perennial crops live for many years</div>');
            break;
        case 'biennial':
            $group.append('<div class="alert alert-info alert-sm mt-2 type-alert"><i class="fas fa-calendar-alt"></i> Biennial crops complete lifecycle in two years</div>');
            break;
    }
}

function validateGrowingPeriod() {
    var days = parseInt(document.getElementById('growing_period_days').value || 0);
    var $group = $('#growing_period_days').closest('.form-group');
    
    $group.find('.period-alert').remove();
    
    if (days > 0) {
        if (days < 30) {
            $group.append('<div class="alert alert-info alert-sm mt-2 period-alert"><i class="fas fa-clock"></i> Very short season crop</div>');
        } else if (days <= 90) {
            $group.append('<div class="alert alert-success alert-sm mt-2 period-alert"><i class="fas fa-check-circle"></i> Short season crop - good for quick returns</div>');
        } else if (days <= 150) {
            $group.append('<div class="alert alert-info alert-sm mt-2 period-alert"><i class="fas fa-calendar-alt"></i> Medium season crop</div>');
        } else if (days <= 365) {
            $group.append('<div class="alert alert-warning alert-sm mt-2 period-alert"><i class="fas fa-hourglass-half"></i> Long season crop - plan carefully</div>');
        }
    }
}

function calculateMaturity() {
    var growingPeriod = $('#growing_period_days').val();
    if (growingPeriod) {
        var today = new Date();
        var maturityDate = new Date(today);
        maturityDate.setDate(today.getDate() + parseInt(growingPeriod));
        
        alert('Season Timing Information:\n\nIf planted today, harvest date: ' + maturityDate.toLocaleDateString());
    } else {
        alert('Please enter growing period in days first');
    }
}

function showCropRotation() {
    var category = document.getElementById('category').value;
    
    var rotationInfo = `
CROP ROTATION GUIDELINES:

🌾 CEREAL CROPS (Maize, Wheat)
• Follow with legumes to restore nitrogen
• Good rotation: Maize → Beans → Vegetables
• Avoid continuous cereal growing

🫘 LEGUME CROPS (Beans, Peas)
• Excellent for soil improvement
• Fix nitrogen for next crop
• Good rotation: Legumes → Cereals → Cash crops

🥬 VEGETABLE CROPS
• Short season allows multiple rotations
• Good for intensive farming
• Rotate families to prevent disease

🌳 CASH CROPS (Coffee, Tea)
• Usually perennial crops
• Plan intercropping with annuals
• Consider nitrogen-fixing cover crops

💡 GENERAL PRINCIPLES:
• Different plant families in sequence
• Deep rooted → Shallow rooted
• Heavy feeders → Light feeders → Soil builders
• Include fallow periods when possible`;
    
    if (category) {
        rotationInfo += '\n\nSelected category: ' + category.toUpperCase();
    }
    
    alert(rotationInfo);
}

function previewCrop() {
    var cropName = document.getElementById('crop_name').value;
    var scientificName = document.getElementById('scientific_name').value;
    var category = document.getElementById('category').value;
    var type = document.getElementById('type').value;
    var growingPeriod = document.getElementById('growing_period_days').value;
    
    if (!cropName || !category) {
        alert('Please fill in crop name and category first.');
        return;
    }
    
    var preview = `
CROP PREVIEW:

Crop Name: ${cropName}
Scientific Name: ${scientificName || 'Not specified'}
Category: ${category ? category.charAt(0).toUpperCase() + category.slice(1).replace('_', ' ') : 'Not specified'}
Type: ${type ? type.charAt(0).toUpperCase() + type.slice(1) : 'Annual'}
Growing Period: ${growingPeriod ? growingPeriod + ' days' : 'Not specified'}

These changes will update the existing crop record.`;
    
    alert(preview);
}

function confirmDelete() {
    $('#deleteModal').modal('show');
}

// Form validation
document.getElementById('cropForm').addEventListener('submit', function(e) {
    var requiredFields = ['crop_name', 'category'];
    var isValid = true;
    var errorMessages = [];
    
    requiredFields.forEach(function(fieldId) {
        var field = document.getElementById(fieldId);
        if (!field.value) {
            errorMessages.push('Please fill in the ' + fieldId.replace('_', ' '));
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    // Validate growing period if provided
    var growingPeriod = parseInt(document.getElementById('growing_period_days').value || 0);
    if (growingPeriod > 0 && (growingPeriod < 1 || growingPeriod > 365)) {
        errorMessages.push('Growing period must be between 1 and 365 days');
        document.getElementById('growing_period_days').classList.add('is-invalid');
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
        
        // Remove existing error alerts
        document.querySelectorAll('.alert-danger').forEach(function(alert) {
            alert.remove();
        });
        
        // Add new alert at top of content
        var content = document.querySelector('.content');
        if (content) {
            content.insertAdjacentHTML('afterbegin', errorHtml);
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        return false;
    }
    
    return true;
});
</script>
@stop
