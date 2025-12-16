@extends('layouts.dashboard')

@section('title', $category->name . ' - Help Center')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item">
                        <a href="{{ route('help-center.index') }}">
                            <i class="fas fa-question-circle mr-1"></i>Help Center
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>
            <h1>
                <i class="{{ $category->icon ?? 'fas fa-folder' }} mr-2" style="color: {{ $category->color }};"></i>
                {{ $category->name }}
            </h1>
            @if($category->description)
                <p class="text-muted mb-0">{{ $category->description }}</p>
            @endif
        </div>
        <div>
            <span class="badge badge-info">
                {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }}
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Filters and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('help-center.category', $category) }}" method="GET" class="row align-items-end">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search in {{ $category->name }}</label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       id="search"
                                       name="search" 
                                       placeholder="Search articles..." 
                                       value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="difficulty" class="form-label">Difficulty Level</label>
                            <select class="form-control" id="difficulty" name="difficulty">
                                <option value="">All Levels</option>
                                <option value="beginner" {{ request('difficulty') == 'beginner' ? 'selected' : '' }}>
                                    Beginner
                                </option>
                                <option value="intermediate" {{ request('difficulty') == 'intermediate' ? 'selected' : '' }}>
                                    Intermediate
                                </option>
                                <option value="advanced" {{ request('difficulty') == 'advanced' ? 'selected' : '' }}>
                                    Advanced
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="sort" class="form-label">Sort By</label>
                            <select class="form-control" id="sort" name="sort">
                                <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                                    Latest First
                                </option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>
                                    Most Popular
                                </option>
                                <option value="helpful" {{ request('sort') == 'helpful' ? 'selected' : '' }}>
                                    Most Helpful
                                </option>
                                <option value="alphabetical" {{ request('sort') == 'alphabetical' ? 'selected' : '' }}>
                                    Alphabetical
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="btn-group" role="group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter mr-1"></i>Filter
                                </button>
                                <a href="{{ route('help-center.category', $category) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times mr-1"></i>Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Statistics -->
    @if($articles->total() > 0)
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $articles->total() }}</h3>
                        <p>Total Articles</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $articles->where('difficulty_level', 'beginner')->count() }}</h3>
                        <p>Beginner Articles</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $articles->where('difficulty_level', 'intermediate')->count() }}</h3>
                        <p>Intermediate Articles</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $articles->where('difficulty_level', 'advanced')->count() }}</h3>
                        <p>Advanced Articles</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Articles List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-2"></i>
                        Articles in {{ $category->name }}
                    </h3>
                    @if(request()->hasAny(['search', 'difficulty', 'sort']) && request('sort') != 'latest')
                        <div class="card-tools">
                            <span class="badge badge-secondary">
                                Filtered Results
                            </span>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($articles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Article</th>
                                        <th>Difficulty</th>
                                        <th>Stats</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($articles as $article)
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-1">
                                                        <a href="{{ route('help-center.article', $article) }}" 
                                                           class="text-decoration-none">
                                                            {{ $article->title }}
                                                        </a>
                                                    </h6>
                                                    <p class="mb-0 text-muted small">
                                                        {{ Str::limit(strip_tags($article->content), 120) }}
                                                    </p>
                                                    @if($article->tags && count($article->tags) > 0)
                                                        <div class="mt-1">
                                                            @foreach($article->tags as $tag)
                                                                <span class="badge badge-light badge-sm">{{ $tag }}</span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $article->difficulty_badge }}">
                                                    {{ ucfirst($article->difficulty_level) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <div>
                                                        <i class="fas fa-eye text-info mr-1"></i>
                                                        {{ $article->views_count }} views
                                                    </div>
                                                    <div>
                                                        <i class="fas fa-clock text-muted mr-1"></i>
                                                        {{ $article->reading_time }} min read
                                                    </div>
                                                    @if($article->helpfulness_percentage > 0)
                                                        <div>
                                                            <i class="fas fa-thumbs-up text-success mr-1"></i>
                                                            {{ $article->helpfulness_percentage }}% helpful
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <div>{{ $article->updated_at->format('M d, Y') }}</div>
                                                    <div class="text-muted">{{ $article->updated_at->diffForHumans() }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('help-center.article', $article) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye mr-1"></i>Read
                                                    </a>
                                                    @if($article->video_url)
                                                        <a href="{{ $article->video_url }}" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-success">
                                                            <i class="fas fa-play mr-1"></i>Video
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($articles->hasPages())
                            <div class="card-footer">
                                {{ $articles->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5>No articles found</h5>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'difficulty']))
                                    No articles match your current filters.
                                @else
                                    This category doesn't have any articles yet.
                                @endif
                            </p>
                            <div class="mt-3">
                                @if(request()->hasAny(['search', 'difficulty']))
                                    <a href="{{ route('help-center.category', $category) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-times mr-1"></i>Clear Filters
                                    </a>
                                @endif
                                <a href="{{ route('help-center.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left mr-1"></i>Back to Help Center
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Categories -->
    @if($allCategories->count() > 1)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-sitemap mr-2"></i>Other Categories</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($allCategories->where('id', '!=', $category->id) as $relatedCategory)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <a href="{{ route('help-center.category', $relatedCategory) }}" class="text-decoration-none">
                                        <div class="card h-100 border-0 category-card" 
                                             style="background: linear-gradient(135deg, {{ $relatedCategory->color }}15, {{ $relatedCategory->color }}25);">
                                            <div class="card-body text-center">
                                                <div class="mb-3" style="color: {{ $relatedCategory->color }};">
                                                    <i class="{{ $relatedCategory->icon ?? 'fas fa-folder' }} fa-2x"></i>
                                                </div>
                                                <h6 class="card-title">{{ $relatedCategory->name }}</h6>
                                                @if($relatedCategory->description)
                                                    <p class="card-text text-muted small">
                                                        {{ Str::limit($relatedCategory->description, 60) }}
                                                    </p>
                                                @endif
                                                <span class="badge badge-primary">
                                                    {{ $relatedCategory->getArticleCountForRole(auth()->user()->role) }} articles
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@stop

@section('css')
    <style>
        .category-card {
            transition: all 0.3s ease;
            border-radius: 10px;
        }
        
        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        
        .small-box {
            position: relative;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            margin-bottom: 20px;
        }
        
        .small-box > .inner {
            padding: 10px;
        }
        
        .small-box > .inner h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: #fff;
        }
        
        .small-box > .inner p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            margin: 5px 0 0;
        }
        
        .small-box .icon {
            position: absolute;
            top: 15px;
            right: 15px;
            color: rgba(255, 255, 255, 0.3);
        }
        
        .small-box .icon i {
            font-size: 2rem;
        }
        
        .small-box.bg-info {
            background: linear-gradient(135deg, #17a2b8, #138496);
        }
        
        .small-box.bg-success {
            background: linear-gradient(135deg, #28a745, #1e7e34);
        }
        
        .small-box.bg-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
        }
        
        .small-box.bg-danger {
            background: linear-gradient(135deg, #dc3545, #bd2130);
        }
        
        .badge-sm {
            font-size: 0.65em;
        }
    </style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        // Auto-submit form when select inputs change
        $('#difficulty, #sort').on('change', function() {
            $(this).closest('form').submit();
        });
        
        // Add loading state to filter button
        $('form').on('submit', function() {
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i>Loading...');
            submitBtn.prop('disabled', true);
            
            // Re-enable after a delay (in case of same-page reload)
            setTimeout(function() {
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }, 3000);
        });
        
        // Highlight search terms
        const searchTerm = '{{ request("search") }}';
        if (searchTerm && searchTerm.length > 0) {
            highlightSearchTerm(searchTerm);
        }
    });
    
    function highlightSearchTerm(term) {
        $('tbody td').each(function() {
            const text = $(this).html();
            const regex = new RegExp(`(${term})`, 'gi');
            const highlighted = text.replace(regex, '<mark>$1</mark>');
            $(this).html(highlighted);
        });
    }
</script>
@stop
