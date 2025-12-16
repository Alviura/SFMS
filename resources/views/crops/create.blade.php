@extends('layouts.dashboard')

@section('title', 'Add Crop')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-seedling mr-2"></i>Add Crop</h1>
            <p class="text-muted mb-0">Register crop varieties for systematic agricultural planning and rotation management</p>
        </div>
        <div>
            <a href="{{ route('crops.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Crops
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
                    <span class="info-box-text">Crop Varieties</span>
                    <span class="info-box-number">{{ $totalCrops ?? 18 }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 90%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-seedling"></i> Active varieties
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box elevation-2">
                <span class="info-box-icon bg-success elevation-1">
                    <i class="fas fa-calendar-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Growing Season</span>
                    <span class="info-box-number">{{ $currentSeason ?? 'Long Rain' }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-success">
                            <i class="fas fa-cloud-rain"></i> Current season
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
                    <span class="info-box-text">Avg Growth Period</span>
                    <span class="info-box-number">{{ $avgGrowthDays ?? 90 }}</span>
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
                    <span class="info-box-text">Register Date</span>
                    <span class="info-box-number">{{ date('d') }}</span>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 100%"></div>
                    </div>
                    <span class="progress-description">
                        <span class="text-info">
                            <i class="fas fa-calendar"></i> {{ date('M Y') }}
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
                        <i class="fas fa-seedling mr-1"></i>
                        Crop Information
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('crops.store') }}" method="POST" id="cropForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="crop_name"><i class="fas fa-leaf mr-1"></i>Crop Name <span class="text-danger">*</span></label>
                                    <input type="text" name="crop_name" id="crop_name" class="form-control @error('crop_name') is-invalid @enderror" value="{{ old('crop_name') }}" placeholder="e.g., Maize, Beans" required>
                                    @error('crop_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="scientific_name"><i class="fas fa-dna mr-1"></i>Scientific Name</label>
                                    <input type="text" name="scientific_name" id="scientific_name" class="form-control @error('scientific_name') is-invalid @enderror" value="{{ old('scientific_name') }}" placeholder="e.g., Zea mays, Phaseolus vulgaris">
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
                                        <option value="cereal" {{ old('category') == 'cereal' ? 'selected' : '' }}>Cereal</option>
                                        <option value="legume" {{ old('category') == 'legume' ? 'selected' : '' }}>Legume</option>
                                        <option value="vegetable" {{ old('category') == 'vegetable' ? 'selected' : '' }}>Vegetable</option>
                                        <option value="fruit" {{ old('category') == 'fruit' ? 'selected' : '' }}>Fruit</option>
                                        <option value="root" {{ old('category') == 'root' ? 'selected' : '' }}>Root</option>
                                        <option value="tuber" {{ old('category') == 'tuber' ? 'selected' : '' }}>Tuber</option>
                                        <option value="forage" {{ old('category') == 'forage' ? 'selected' : '' }}>Forage</option>
                                        <option value="fiber" {{ old('category') == 'fiber' ? 'selected' : '' }}>Fiber</option>
                                        <option value="oil" {{ old('category') == 'oil' ? 'selected' : '' }}>Oil</option>
                                        <option value="sugar" {{ old('category') == 'sugar' ? 'selected' : '' }}>Sugar</option>
                                        <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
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
                                        <option value="annual" {{ old('type', 'annual') == 'annual' ? 'selected' : '' }}>Annual</option>
                                        <option value="perennial" {{ old('type') == 'perennial' ? 'selected' : '' }}>Perennial</option>
                                        <option value="biennial" {{ old('type') == 'biennial' ? 'selected' : '' }}>Biennial</option>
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
                                    <input type="number" min="1" max="365" name="growing_period_days" id="growing_period_days" class="form-control @error('growing_period_days') is-invalid @enderror" value="{{ old('growing_period_days') }}" placeholder="90" onchange="validateGrowingPeriod()">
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
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Describe the crop characteristics, growing requirements, yield expectations, and any special considerations">{{ old('description') }}</textarea>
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
                                    <textarea name="planting_instructions" id="planting_instructions" class="form-control @error('planting_instructions') is-invalid @enderror" rows="3" placeholder="Include planting method, spacing, depth, seed rate, and other planting details">{{ old('planting_instructions') }}</textarea>
                                    @error('planting_instructions')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harvesting_instructions"><i class="fas fa-cut mr-1"></i>Harvesting Instructions</label>
                                    <textarea name="harvesting_instructions" id="harvesting_instructions" class="form-control @error('harvesting_instructions') is-invalid @enderror" rows="3" placeholder="Include harvesting methods, timing indicators, post-harvest handling">{{ old('harvesting_instructions') }}</textarea>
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
                                            <i class="fas fa-save mr-2"></i>Register Crop
                                        </button>
                                        <a href="{{ route('crops.index') }}" class="btn btn-secondary btn-lg">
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
            <!-- Crop Guidelines -->
            <div class="card card-success card-outline elevation-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book mr-1"></i>
                        Crop Guidelines
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="crop-guidelines">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-success rounded-circle p-2 mr-3">
                                <i class="fas fa-seedling text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Variety Selection</div>
                                <small class="text-muted">Choose varieties suited to local climate and soil</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-info rounded-circle p-2 mr-3">
                                <i class="fas fa-sync-alt text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Crop Rotation</div>
                                <small class="text-muted">Plan rotations to maintain soil health</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0 bg-warning rounded-circle p-2 mr-3">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Timing</div>
                                <small class="text-muted">Plant according to seasonal rainfall patterns</small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 bg-primary rounded-circle p-2 mr-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <div>
                                <div class="font-weight-bold">Record Keeping</div>
                                <small class="text-muted">Track performance for future planning</small>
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
                        <h6><i class="fas fa-lightbulb mr-2"></i>Quick Tips</h6>
                        <ul class="mb-0 pl-3">
                            <li>Select appropriate varieties for your region</li>
                            <li>Consider market demand and profitability</li>
                            <li>Plan for proper crop rotation sequences</li>
                            <li>Keep detailed growing records</li>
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
                        <button type="button" class="btn btn-outline-info btn-block mb-2" onclick="suggestVariety()">
                            <i class="fas fa-seedling mr-2"></i>Suggest Variety
                        </button>
                        <button type="button" class="btn btn-outline-success btn-block mb-2" onclick="calculateSeasonTiming()">
                            <i class="fas fa-calendar mr-2"></i>Calculate Season Timing
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-block mb-2" onclick="showCropRotation()">
                            <i class="fas fa-sync-alt mr-2"></i>Crop Rotation Guide
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="previewCrop()">
                            <i class="fas fa-eye mr-2"></i>Preview Crop Info
                        </button>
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
.crop-guidelines, .crop-actions {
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

.card.border-success {
    border: 2px solid #28a745 !important;
}
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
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
        'cash_crop': {
            title: 'Cash Crops',
            description: 'Commercial crops grown for export',
            examples: 'Coffee, Tea, Cotton, Tobacco',
            characteristics: 'High value, export market',
            color: '#DAA520'
        },
        'forage': {
            title: 'Forage Crops',
            description: 'Animal feed crops and pasture grasses',
            examples: 'Napier grass, Rhodes grass, Lucerne',
            characteristics: 'Animal nutrition, high protein',
            color: '#9ACD32'
        },
        'tuber': {
            title: 'Tuber Crops',
            description: 'Underground storage organs',
            examples: 'Potatoes, Sweet potatoes, Cassava',
            characteristics: 'Starchy roots, carbohydrates',
            color: '#CD853F'
        },
        'spice': {
            title: 'Spice Crops',
            description: 'Aromatic and flavoring crops',
            examples: 'Ginger, Turmeric, Chili',
            characteristics: 'High value, medicinal properties',
            color: '#DC143C'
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

function showSeasonInfo() {
    var season = document.getElementById('season').value;
    var $group = $('#season').closest('.form-group');
    
    $group.find('.season-alert').remove();
    
    switch(season) {
        case 'short_rain':
            $group.append('<div class="alert alert-info alert-sm mt-2 season-alert"><i class="fas fa-cloud-rain"></i> Short rains (Oct-Jan) - Good for quick maturing crops</div>');
            break;
        case 'long_rain':
            $group.append('<div class="alert alert-success alert-sm mt-2 season-alert"><i class="fas fa-cloud-rain"></i> Long rains (Mar-Jul) - Ideal for most crops</div>');
            break;
        case 'dry_season':
            $group.append('<div class="alert alert-warning alert-sm mt-2 season-alert"><i class="fas fa-sun"></i> Dry season (Jan-Mar) - Requires irrigation</div>');
            break;
        case 'year_round':
            $group.append('<div class="alert alert-primary alert-sm mt-2 season-alert"><i class="fas fa-calendar"></i> Year round - Suitable for greenhouse or irrigated crops</div>');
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

function suggestVariety() {
    var cropName = document.getElementById('crop_name').value.toLowerCase();
    
    var suggestions = {
        'maize': 'H614, H516, DH04, SC Duma',
        'beans': 'GLP 1004, Rose Coco, Canadian Wonder',
        'wheat': 'Kenya Fahari, Kenya Tai',
        'rice': 'Basmati, ITA 310, NERICA',
        'tomato': 'Cal J, Money Maker, Roma VF',
        'onion': 'Red Pinoy, Bombay Red',
        'coffee': 'SL28, SL34, Ruiru 11',
        'tea': 'TRFK 6/8, TRFK 31/8'
    };
    
    var variety = suggestions[cropName] || 'Contact agricultural extension for variety recommendations';
    
    if (suggestions[cropName]) {
        document.getElementById('variety').value = suggestions[cropName].split(',')[0].trim();
        alert('Suggested varieties for ' + cropName + ':\n\n' + suggestions[cropName]);
    } else {
        alert('Variety suggestions:\n\n' + variety);
    }
}

function calculateSeasonTiming() {
    var season = document.getElementById('season').value;
    var growingPeriod = parseInt(document.getElementById('growing_period_days').value || 0);
    
    if (!season || !growingPeriod) {
        alert('Please select a growing season and enter the growing period first.');
        return;
    }
    
    var timing = '';
    var today = new Date();
    var currentMonth = today.getMonth() + 1;
    
    switch(season) {
        case 'short_rain':
            timing = 'Best planting: October-November\nHarvest: December-February\nCurrent status: ';
            if (currentMonth >= 10 || currentMonth <= 2) {
                timing += 'Good time to plant or harvest';
            } else {
                timing += 'Wait for October to plant';
            }
            break;
        case 'long_rain':
            timing = 'Best planting: March-April\nHarvest: May-August\nCurrent status: ';
            if (currentMonth >= 3 && currentMonth <= 8) {
                timing += 'In season - good time to plant or harvest';
            } else {
                timing += 'Wait for March to plant';
            }
            break;
        case 'dry_season':
            timing = 'Planting: January-March (with irrigation)\nHarvest: Based on growing period\nNote: Requires consistent irrigation';
            break;
        case 'year_round':
            timing = 'Can be planted any time with proper conditions\nConsider greenhouse or controlled environment';
            break;
    }
    
    if (growingPeriod > 0) {
        var harvestDate = new Date(today);
        harvestDate.setDate(harvestDate.getDate() + growingPeriod);
        timing += '\n\nIf planted today, harvest date: ' + harvestDate.toLocaleDateString();
    }
    
    alert('Season Timing Information:\n\n' + timing);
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
    var variety = document.getElementById('variety').value;
    var category = document.getElementById('category').value;
    var season = document.getElementById('season').value;
    var growingPeriod = document.getElementById('growing_period_days').value;
    var status = document.getElementById('status').value;
    
    if (!cropName || !category) {
        alert('Please fill in crop name and category first.');
        return;
    }
    
    var preview = `
CROP PREVIEW:

Crop Name: ${cropName}
Variety: ${variety || 'Not specified'}
Category: ${category ? category.charAt(0).toUpperCase() + category.slice(1).replace('_', ' ') : 'Not specified'}
Growing Season: ${season ? season.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'Not specified'}
Growing Period: ${growingPeriod ? growingPeriod + ' days' : 'Not specified'}
Status: ${status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Active'}

This crop information will be saved to the database.`;
    
    alert(preview);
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
