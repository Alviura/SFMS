@extends('layouts.dashboard')

@section('title', 'Help Center')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-question-circle mr-2"></i>Help Center</h1>
            <p class="text-muted mb-0">Find answers to your questions and get support</p>
        </div>
        <div>
            <span class="badge badge-info">
                <i class="fas fa-clock mr-1"></i>24/7 Available
            </span>
        </div>
    </div>
@stop

@section('content')
    <!-- Search Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="card-title mb-3">
                                <i class="fas fa-search mr-2"></i>How can we help you?
                            </h3>
                            <form action="{{ route('help-center.index') }}" method="GET" class="form-inline">
                                <div class="input-group input-group-lg w-100">
                                    <input type="search" 
                                           name="search" 
                                           class="form-control form-control-lg" 
                                           placeholder="Search help articles..." 
                                           value="{{ $searchQuery }}"
                                           autocomplete="off">
                                    <div class="input-group-append">
                                        <button class="btn btn-light" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-life-ring fa-4x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Overview -->
    @if(!$searchQuery && $categories->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-th-large mr-2"></i>Help Categories
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-info">{{ $categories->count() }} categories available</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="60"><i class="fas fa-folder"></i></th>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th width="120" class="text-center">Articles</th>
                                        <th width="100" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $category)
                                        <tr>
                                            <td class="text-center">
                                                <div class="category-icon" style="color: {{ $category->color }};">
                                                    <i class="{{ $category->icon ?? 'fas fa-folder' }} fa-lg"></i>
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $category->name }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-muted">{{ $category->description ?? 'No description available' }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-primary">{{ $category->article_count }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('help-center.category', $category) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye mr-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Search Results or All Articles Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    @if($searchQuery && $searchResults)
                        <h3 class="card-title">
                            <i class="fas fa-search-plus mr-2"></i>
                            Search Results for "{{ $searchQuery }}"
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-light">{{ $searchResults->total() }} articles found</span>
                            <a href="{{ route('help-center.index') }}" class="btn btn-sm btn-outline-secondary ml-2">
                                <i class="fas fa-times mr-1"></i>Clear Search
                            </a>
                        </div>
                    @else
                        <h3 class="card-title">
                            <i class="fas fa-star mr-2"></i>Recent Articles
                        </h3>
                        <div class="card-tools">
                            <span class="badge badge-info">Latest help articles</span>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @php
                        $articles = $searchQuery && $searchResults ? $searchResults : $recentArticles->take(20);
                    @endphp
                    
                    @if($articles->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50" class="text-center">#</th>
                                        <th>Article Title</th>
                                        <th width="150">Category</th>
                                        <th width="120" class="text-center">Reading Time</th>
                                        <th width="100" class="text-center">Views</th>
                                        <th width="120" class="text-center">Published</th>
                                        <th width="100" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($articles as $index => $article)
                                        <tr>
                                            <td class="text-center">
                                                <span class="text-muted">{{ ($searchQuery && $searchResults) ? (($searchResults->currentPage() - 1) * $searchResults->perPage() + $index + 1) : ($index + 1) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <a href="{{ route('help-center.article', $article) }}" 
                                                           class="text-decoration-none font-weight-bold">
                                                            {{ $article->title }}
                                                        </a>
                                                        @if($article->content)
                                                            <div class="text-muted small mt-1">
                                                                {{ Str::limit(strip_tags($article->content), 80) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($article->categoryModel)
                                                    <span class="badge badge-secondary">
                                                        <i class="{{ $article->categoryModel->icon ?? 'fas fa-folder' }} mr-1"></i>
                                                        {{ $article->categoryModel->name }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info">
                                                    <i class="fas fa-clock mr-1"></i>{{ $article->reading_time ?? 3 }} min
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="text-muted">
                                                    <i class="fas fa-eye mr-1"></i>0
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <small class="text-muted">
                                                    {{ $article->created_at->format('M d, Y') }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('help-center.article', $article) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-book-open mr-1"></i>Read
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if($searchQuery && $searchResults && $searchResults->hasPages())
                            <div class="card-footer">
                                {{ $searchResults->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            @if($searchQuery)
                                <i class="fas fa-search-minus fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No articles found</h5>
                                <p class="text-muted">No articles found matching your search criteria.</p>
                                <a href="{{ route('help-center.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left mr-1"></i>Browse All Articles
                                </a>
                            @else
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No articles available</h5>
                                <p class="text-muted">No help articles are available for your role at this time.</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Help Section -->
    @if(!$searchQuery)
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5><i class="fas fa-rocket mr-2 text-primary"></i>Quick Help</h5>
                        <p class="text-muted mb-3">Get instant help for common tasks based on your role.</p>
                        <button class="btn btn-primary btn-sm" onclick="loadQuickHelp()">
                            <i class="fas fa-bolt mr-1"></i>Get Quick Help
                        </button>
                        <div id="quick-help-container" class="mt-3" style="display: none;">
                            <div class="row" id="quick-help-articles">
                                <!-- Quick help articles will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5><i class="fas fa-chart-line mr-2 text-success"></i>Popular Articles</h5>
                        <p class="text-muted mb-3">Most viewed articles this week.</p>
                        @if($popularArticles->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($popularArticles->take(3) as $article)
                                    <a href="{{ route('help-center.article', $article) }}" 
                                       class="list-group-item list-group-item-action border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong class="small">{{ Str::limit($article->title, 35) }}</strong>
                                                <br><small class="text-muted">{{ $article->reading_time ?? 3 }} min read</small>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small">No popular articles available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
@stop

@section('css')
    <style>
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        
        .category-icon {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover .category-icon {
            transform: scale(1.1);
        }
        
        .help-search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
            z-index: 1000;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .search-suggestion {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #eee;
        }
        
        .search-suggestion:hover {
            background-color: #f8f9fa;
        }
        
        .search-suggestion:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .table-responsive table th,
            .table-responsive table td {
                font-size: 0.875rem;
            }
            
            .table-responsive table th:nth-child(3),
            .table-responsive table td:nth-child(3),
            .table-responsive table th:nth-child(5),
            .table-responsive table td:nth-child(5),
            .table-responsive table th:nth-child(6),
            .table-responsive table td:nth-child(6) {
                display: none;
            }
        }
    </style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        // Search suggestions
        let searchTimeout;
        $('input[name="search"]').on('input', function() {
            clearTimeout(searchTimeout);
            const query = $(this).val();
            
            if (query.length > 2) {
                searchTimeout = setTimeout(() => {
                    loadSearchSuggestions(query);
                }, 300);
            } else {
                hideSuggestions();
            }
        });
        
        // Hide suggestions when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.input-group').length) {
                hideSuggestions();
            }
        });
    });
    
    function loadSearchSuggestions(query) {
        $.ajax({
            url: '{{ route("help-center.search") }}',
            method: 'GET',
            data: { query: query, limit: 5 },
            success: function(response) {
                showSuggestions(response.articles);
            },
            error: function() {
                hideSuggestions();
            }
        });
    }
    
    function showSuggestions(articles) {
        hideSuggestions(); // Remove any existing suggestions
        
        if (articles.length === 0) return;
        
        const suggestionsHtml = articles.map(article => `
            <div class="search-suggestion" onclick="window.location.href='{{ route('help-center.article', '') }}/${article.slug}'">
                <div class="fw-bold">${article.title}</div>
                <small class="text-muted">
                    ${article.reading_time || 3} min read
                </small>
            </div>
        `).join('');
        
        const suggestionsContainer = $(`
            <div class="help-search-suggestions">
                ${suggestionsHtml}
                <div class="search-suggestion text-center" onclick="$('form').submit();">
                    <small class="text-primary">
                        <i class="fas fa-search mr-1"></i>Search all articles
                    </small>
                </div>
            </div>
        `);
        
        $('.input-group').append(suggestionsContainer);
    }
    
    function hideSuggestions() {
        $('.help-search-suggestions').remove();
    }
    
    function loadQuickHelp() {
        const container = $('#quick-help-container');
        const articlesDiv = $('#quick-help-articles');
        
        // Show loading state
        container.show();
        articlesDiv.html('<div class="col-12 text-center"><i class="fas fa-spinner fa-spin"></i> Loading quick help...</div>');
        
        $.ajax({
            url: '{{ route("help-center.quick-help") }}',
            method: 'GET',
            success: function(response) {
                if (response.articles.length > 0) {
                    const articlesHtml = response.articles.map(article => `
                        <div class="col-12 mb-2">
                            <a href="{{ route('help-center.article', '') }}/${article.slug}" class="btn btn-outline-primary btn-sm btn-block text-left">
                                <i class="fas fa-file-alt mr-1"></i>${article.title}
                                <small class="d-block text-muted">${article.reading_time || 3} min read</small>
                            </a>
                        </div>
                    `).join('');
                    articlesDiv.html(articlesHtml);
                } else {
                    articlesDiv.html('<div class="col-12 text-center text-muted">No quick help articles found for your role.</div>');
                }
            },
            error: function() {
                articlesDiv.html('<div class="col-12 text-center text-danger">Failed to load quick help articles.</div>');
            }
        });
    }
</script>
@stop
