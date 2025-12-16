@extends('layouts.dashboard')

@section('title', $article->title)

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
                    @if($category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('help-center.category', $category) }}">{{ $category->name }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $article->title }}</li>
                </ol>
            </nav>
            <h1>{{ $article->title }}</h1>
            <div class="article-meta">
                <span class="badge {{ $article->difficulty_badge }} mr-2">
                    {{ ucfirst($article->difficulty_level) }}
                </span>
                <span class="text-muted">
                    <i class="fas fa-clock mr-1"></i>{{ $article->reading_time }} min read • 
                    <i class="fas fa-eye mr-1"></i>{{ $article->views_count }} views • 
                    <i class="fas fa-calendar mr-1"></i>{{ $article->updated_at->format('M d, Y') }}
                </span>
            </div>
        </div>
        <div>
            @if($article->video_url)
                <a href="{{ $article->video_url }}" target="_blank" class="btn btn-primary btn-sm mr-2">
                    <i class="fas fa-play mr-1"></i>Watch Video
                </a>
            @endif
            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>Print
            </button>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <!-- Article Content -->
            <div class="card">
                <div class="card-body article-content">
                    {!! $article->content !!}
                    
                    @if($article->attachments && count($article->attachments) > 0)
                        <div class="mt-4">
                            <h5><i class="fas fa-paperclip mr-2"></i>Attachments</h5>
                            <div class="list-group">
                                @foreach($article->attachments as $attachment)
                                    <a href="{{ $attachment['url'] }}" 
                                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                       target="_blank">
                                        <div>
                                            <i class="fas fa-file mr-2"></i>
                                            {{ $attachment['name'] }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $attachment['size'] ?? '' }}
                                        </small>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if($article->tags && count($article->tags) > 0)
                        <div class="mt-4">
                            <h6>Tags:</h6>
                            @foreach($article->tags as $tag)
                                <span class="badge badge-light mr-1">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Feedback Section -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-thumbs-up mr-2"></i>Was this article helpful?</h5>
                </div>
                <div class="card-body">
                    @if($userFeedback)
                        <div class="alert alert-info">
                            <i class="fas fa-check-circle mr-2"></i>
                            Thank you for your feedback! You rated this article as 
                            <strong>{{ $userFeedback->is_helpful ? 'helpful' : 'not helpful' }}</strong>.
                            @if($userFeedback->rating)
                                <br>Rating: 
                                <div class="d-inline-block">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $userFeedback->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                            @endif
                        </div>
                        
                        @if($userFeedback->comment)
                            <div class="alert alert-secondary">
                                <strong>Your comment:</strong><br>
                                {{ $userFeedback->comment }}
                            </div>
                        @endif
                    @else
                        <div class="row">
                            <div class="col-md-6">
                                <div class="text-center">
                                    <button class="btn btn-success btn-lg" onclick="submitFeedback(true)">
                                        <i class="fas fa-thumbs-up mr-2"></i>
                                        Yes, helpful!
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-center">
                                    <button class="btn btn-outline-danger btn-lg" onclick="submitFeedback(false)">
                                        <i class="fas fa-thumbs-down mr-2"></i>
                                        No, not helpful
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div id="feedback-form" class="mt-4" style="display: none;">
                            <form id="detailed-feedback-form">
                                @csrf
                                <input type="hidden" id="is_helpful" name="is_helpful">
                                
                                <div class="form-group">
                                    <label>Rate this article (optional):</label>
                                    <div class="star-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star star-rating-star" 
                                               data-rating="{{ $i }}" 
                                               onclick="setRating({{ $i }})"></i>
                                        @endfor
                                    </div>
                                    <input type="hidden" id="rating" name="rating">
                                </div>
                                
                                <div class="form-group">
                                    <label for="comment">Additional comments (optional):</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3"
                                              placeholder="Tell us how we can improve this article..."></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane mr-1"></i>Submit Feedback
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary ml-2" onclick="hideFeedbackForm()">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            This article has been helpful to {{ $article->helpfulness_percentage }}% of {{ $article->helpful_count + $article->not_helpful_count }} readers.
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Table of Contents -->
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h6><i class="fas fa-list mr-2"></i>Table of Contents</h6>
                </div>
                <div class="card-body p-2">
                    <div id="table-of-contents">
                        <!-- Will be populated by JavaScript -->
                    </div>
                </div>
            </div>
            
            <!-- Article Info -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6><i class="fas fa-info-circle mr-2"></i>Article Information</h6>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <strong>Category:</strong>
                        @if($category)
                            <a href="{{ route('help-center.category', $category) }}" class="text-decoration-none">
                                {{ $category->name }}
                            </a>
                        @else
                            {{ ucfirst($article->category) }}
                        @endif
                    </div>
                    <div class="info-item">
                        <strong>Difficulty:</strong>
                        <span class="badge {{ $article->difficulty_badge }}">
                            {{ ucfirst($article->difficulty_level) }}
                        </span>
                    </div>
                    <div class="info-item">
                        <strong>Reading Time:</strong>
                        {{ $article->reading_time }} minutes
                    </div>
                    <div class="info-item">
                        <strong>Last Updated:</strong>
                        {{ $article->updated_at->format('M d, Y') }}
                    </div>
                    <div class="info-item">
                        <strong>Views:</strong>
                        {{ $article->views_count }}
                    </div>
                    @if($article->creator)
                        <div class="info-item">
                            <strong>Author:</strong>
                            {{ $article->creator->name }}
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Related Articles -->
            @if($relatedArticles->count() > 0)
                <div class="card mt-3">
                    <div class="card-header">
                        <h6><i class="fas fa-link mr-2"></i>Related Articles</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($relatedArticles as $relatedArticle)
                                <a href="{{ route('help-center.article', $relatedArticle) }}" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $relatedArticle->title }}</h6>
                                        <small class="text-muted">{{ $relatedArticle->reading_time }}m</small>
                                    </div>
                                    <p class="mb-1 text-muted small">
                                        {{ Str::limit(strip_tags($relatedArticle->content), 80) }}
                                    </p>
                                    <small class="text-muted">
                                        <span class="badge {{ $relatedArticle->difficulty_badge }} badge-sm">
                                            {{ ucfirst($relatedArticle->difficulty_level) }}
                                        </span>
                                    </small>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6><i class="fas fa-bolt mr-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('help-center.index') }}" class="btn btn-outline-primary btn-sm btn-block mb-2">
                        <i class="fas fa-arrow-left mr-1"></i>Back to Help Center
                    </a>
                    @if($category)
                        <a href="{{ route('help-center.category', $category) }}" class="btn btn-outline-secondary btn-sm btn-block mb-2">
                            <i class="fas fa-folder mr-1"></i>Browse {{ $category->name }}
                        </a>
                    @endif
                    <button class="btn btn-outline-info btn-sm btn-block" onclick="loadContextualHelp()">
                        <i class="fas fa-lightbulb mr-1"></i>Get More Help
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .article-content {
            font-size: 16px;
            line-height: 1.7;
        }
        
        .article-content h1, 
        .article-content h2, 
        .article-content h3, 
        .article-content h4, 
        .article-content h5, 
        .article-content h6 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        
        .article-content h1 { font-size: 2rem; }
        .article-content h2 { font-size: 1.75rem; }
        .article-content h3 { font-size: 1.5rem; }
        .article-content h4 { font-size: 1.25rem; }
        
        .article-content p {
            margin-bottom: 1rem;
        }
        
        .article-content ul, 
        .article-content ol {
            margin-bottom: 1rem;
            padding-left: 2rem;
        }
        
        .article-content li {
            margin-bottom: 0.5rem;
        }
        
        .article-content pre {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 1rem;
            overflow-x: auto;
        }
        
        .article-content code {
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.9em;
        }
        
        .article-content blockquote {
            border-left: 4px solid #007bff;
            background: #f8f9fa;
            padding: 1rem;
            margin: 1rem 0;
            font-style: italic;
        }
        
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 1rem 0;
        }
        
        .article-content table {
            width: 100%;
            margin: 1rem 0;
            border-collapse: collapse;
        }
        
        .article-content th,
        .article-content td {
            border: 1px solid #dee2e6;
            padding: 0.75rem;
            text-align: left;
        }
        
        .article-content th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .info-item {
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .star-rating {
            font-size: 1.5rem;
        }
        
        .star-rating-star {
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .star-rating-star:hover,
        .star-rating-star.active {
            color: #ffc107;
        }
        
        #table-of-contents {
            max-height: 400px;
            overflow-y: auto;
        }
        
        #table-of-contents a {
            display: block;
            padding: 0.25rem 0.5rem;
            text-decoration: none;
            color: #495057;
            border-radius: 3px;
            font-size: 0.9rem;
        }
        
        #table-of-contents a:hover {
            background: #f8f9fa;
            color: #007bff;
        }
        
        #table-of-contents a.level-2 { padding-left: 1rem; }
        #table-of-contents a.level-3 { padding-left: 1.5rem; }
        #table-of-contents a.level-4 { padding-left: 2rem; }
        
        @media print {
            .card:not(.article-content .card) {
                display: none !important;
            }
            
            .breadcrumb,
            .btn,
            .card-header {
                display: none !important;
            }
        }
    </style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        generateTableOfContents();
        addSmoothScrolling();
    });
    
    function generateTableOfContents() {
        const headings = $('.article-content').find('h1, h2, h3, h4, h5, h6');
        const toc = $('#table-of-contents');
        
        if (headings.length === 0) {
            toc.html('<p class="text-muted small">No headings found</p>');
            return;
        }
        
        let tocHtml = '';
        headings.each(function(index) {
            const $heading = $(this);
            const level = parseInt($heading.prop('tagName').charAt(1));
            const text = $heading.text();
            const id = 'heading-' + index;
            
            // Add ID to heading for smooth scrolling
            $heading.attr('id', id);
            
            tocHtml += `<a href="#${id}" class="level-${level}">${text}</a>`;
        });
        
        toc.html(tocHtml);
    }
    
    function addSmoothScrolling() {
        $('#table-of-contents a').on('click', function(e) {
            e.preventDefault();
            const target = $($(this).attr('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });
    }
    
    function submitFeedback(isHelpful) {
        $('#is_helpful').val(isHelpful ? '1' : '0');
        $('#feedback-form').show();
        
        // Scroll to feedback form
        $('html, body').animate({
            scrollTop: $('#feedback-form').offset().top - 100
        }, 500);
    }
    
    function hideFeedbackForm() {
        $('#feedback-form').hide();
        $('#detailed-feedback-form')[0].reset();
        $('#rating').val('');
        $('.star-rating-star').removeClass('active');
    }
    
    function setRating(rating) {
        $('#rating').val(rating);
        $('.star-rating-star').removeClass('active');
        
        for (let i = 1; i <= rating; i++) {
            $(`.star-rating-star[data-rating="${i}"]`).addClass('active');
        }
    }
    
    $('#detailed-feedback-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            is_helpful: $('#is_helpful').val() === '1',
            rating: $('#rating').val() || null,
            comment: $('#comment').val() || null,
            _token: $('input[name="_token"]').val()
        };
        
        $.ajax({
            url: '{{ route("help-center.feedback", $article) }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    location.reload(); // Reload to show thank you message
                } else {
                    alert('Error submitting feedback. Please try again.');
                }
            },
            error: function() {
                alert('Error submitting feedback. Please try again.');
            }
        });
    });
    
    function loadContextualHelp() {
        // This could load contextual help based on the current article's category/tags
        const category = '{{ $article->category }}';
        
        $.ajax({
            url: '{{ route("help-center.contextual") }}',
            method: 'POST',
            data: {
                context: category,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.articles && response.articles.length > 0) {
                    let html = '<h6>Related Help Topics:</h6><div class="list-group">';
                    response.articles.forEach(function(article) {
                        html += `
                            <a href="/help/article/${article.slug}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">${article.title}</h6>
                                    <small>${article.reading_time}m</small>
                                </div>
                                <small class="badge badge-${getDifficultyBadgeClass(article.difficulty_level)}">${article.difficulty_level}</small>
                            </a>
                        `;
                    });
                    html += '</div>';
                    
                    // Show in a modal or update a section
                    showModal('Contextual Help', html);
                } else {
                    alert('No additional help topics found for this category.');
                }
            },
            error: function() {
                alert('Failed to load contextual help-center.');
            }
        });
    }
    
    function showModal(title, content) {
        const modalHtml = `
            <div class="modal fade" id="contextualHelpModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${title}</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            ${content}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHtml);
        $('#contextualHelpModal').modal('show');
        
        // Remove modal from DOM when closed
        $('#contextualHelpModal').on('hidden.bs.modal', function() {
            $(this).remove();
        });
    }
    
    function getDifficultyBadgeClass(level) {
        switch(level) {
            case 'beginner': return 'success';
            case 'intermediate': return 'warning';
            case 'advanced': return 'danger';
            default: return 'secondary';
        }
    }
</script>
@stop
