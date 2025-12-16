<?php

namespace App\Http\Controllers;

use App\Models\HelpArticle;
use App\Models\HelpCategory;
use App\Models\HelpArticleFeedback;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HelpCenterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the help center homepage.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        
        // Get categories visible to current user
        $categories = HelpCategory::active()
            ->visibleToRole($user->role)
            ->ordered()
            ->get()
            ->map(function ($category) use ($user) {
                $category->article_count = $category->getArticleCountForRole($user->role);
                return $category;
            })
            ->filter(function ($category) {
                return $category->article_count > 0;
            });

        // Get recent articles (since featured doesn't exist)
        $featuredArticles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->latest()
            ->limit(6)
            ->get();

        // Get recent articles
        $recentArticles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->latest()
            ->limit(8)
            ->get();

        // Get popular articles (by views)
        $popularArticles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->orderBy('views_count', 'desc')
            ->limit(6)
            ->get();

        // Search functionality
        $searchQuery = $request->get('search');
        $searchResults = null;

        if ($searchQuery) {
            $searchResults = HelpArticle::published()
                ->visibleToRole($user->role)
                ->search($searchQuery)
                ->with(['creator', 'categoryModel'])
                ->orderByRaw("
                    CASE 
                        WHEN title LIKE ? THEN 1
                        WHEN title LIKE ? THEN 2
                        ELSE 3
                    END
                ", ["{$searchQuery}%", "%{$searchQuery}%"])
                ->paginate(10)
                ->appends(['search' => $searchQuery]);
        }

        return view('help-center.index', compact(
            'categories',
            'featuredArticles', 
            'recentArticles',
            'popularArticles',
            'searchQuery',
            'searchResults'
        ));
    }

    /**
     * Display articles in a specific category.
     */
    public function category(HelpCategory $category, Request $request): View
    {
        $user = Auth::user();

        // Check if user can view this category
        if (!$category->canBeViewedBy($user)) {
            abort(404);
        }

        $query = $category->articles()
            ->published()
            ->visibleToRole($user->role)
            ->with(['creator']);

        // Apply filters
        if ($request->filled('difficulty')) {
            $query->difficultyLevel($request->get('difficulty'));
        }

        if ($request->filled('search')) {
            $query->search($request->get('search'));
        }

        // Sort options
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'alphabetical':
                $query->orderBy('title', 'asc');
                break;
            case 'views':
                $query->orderBy('views_count', 'desc');
                break;
            default:
                $query->latest();
        }

        $articles = $query->paginate(12)->appends($request->query());

        // Get all categories for breadcrumb
        $allCategories = HelpCategory::active()
            ->visibleToRole($user->role)
            ->ordered()
            ->get();

        return view('help-center.category', compact(
            'category',
            'articles',
            'allCategories'
        ));
    }

    /**
     * Display a specific article.
     */
    public function article(HelpArticle $article): View
    {
        $user = Auth::user();

        // Check if user can view this article
        if (!$article->canBeViewedBy($user)) {
            abort(404);
        }

        // Increment view count
        $article->incrementViews();

        // Get user's existing feedback
        $userFeedback = HelpArticleFeedback::where('help_article_id', $article->id)
            ->where('user_id', $user->id)
            ->first();

        // Get related articles
        $relatedArticles = $article->getRelatedArticlesModels();

        // If no manually set related articles, get similar ones
        if ($relatedArticles->isEmpty()) {
            $relatedArticles = HelpArticle::published()
                ->visibleToRole($user->role)
                ->where('category', $article->category)
                ->where('id', '!=', $article->id)
                ->limit(4)
                ->get();
        }

        // Get category information
        $category = HelpCategory::where('slug', $article->category)->first();

        return view('help-center.article', compact(
            'article',
            'userFeedback',
            'relatedArticles',
            'category'
        ));
    }

    /**
     * Store feedback for an article.
     */
    public function feedback(Request $request, HelpArticle $article): JsonResponse
    {
        $request->validate([
            'is_helpful' => 'required|boolean',
            'comment' => 'nullable|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $user = Auth::user();

        // Check if user can view this article
        if (!$article->canBeViewedBy($user)) {
            return response()->json(['error' => 'Article not found'], 404);
        }

        // Update or create feedback
        $feedback = HelpArticleFeedback::updateOrCreate(
            [
                'help_article_id' => $article->id,
                'user_id' => $user->id,
            ],
            [
                'is_helpful' => $request->is_helpful,
                'comment' => $request->comment,
                'rating' => $request->rating,
            ]
        );

        // Update article counters
        $this->updateArticleCounters($article);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your feedback!',
            'helpfulness_percentage' => $article->fresh()->helpfulness_percentage,
        ]);
    }

    /**
     * Get contextual help for specific pages/modules.
     */
    public function contextualHelp(Request $request): JsonResponse
    {
        $request->validate([
            'context' => 'required|string',
        ]);

        $user = Auth::user();
        $context = $request->get('context');

        // Map contexts to categories or tags
        $contextMappings = [
            'dashboard' => ['getting-started', 'dashboard'],
            'livestock' => ['livestock-management', 'animal-care'],
            'milk-production' => ['milk-production', 'dairy-operations'],
            'feed-management' => ['feed-management', 'nutrition'],
            'human-resources' => ['human-resources', 'payroll'],
            'financial' => ['financial-management', 'accounting'],
            'agricultural' => ['agricultural-operations', 'crop-management'],
            'fleet' => ['fleet-management', 'vehicle-maintenance'],
            'insurance' => ['insurance-management', 'risk-management'],
        ];

        $tags = $contextMappings[$context] ?? [$context];

        $articles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->where(function ($query) use ($tags, $context) {
                foreach ($tags as $tag) {
                    $query->orWhereJsonContains('tags', $tag)
                          ->orWhere('category', $tag);
                }
                $query->orWhere('title', 'LIKE', "%{$context}%");
            })
            ->orderBy('is_featured', 'desc')
            ->orderBy('views_count', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'difficulty_level', 'reading_time']);

        return response()->json(['articles' => $articles]);
    }

    /**
     * Search articles via AJAX.
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|min:2',
            'limit' => 'nullable|integer|max:20',
        ]);

        $user = Auth::user();
        $query = $request->get('query');
        $limit = $request->get('limit', 10);

        $articles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->search($query)
            ->orderByRaw("
                CASE 
                    WHEN title LIKE ? THEN 1
                    WHEN title LIKE ? THEN 2
                    ELSE 3
                END
            ", ["{$query}%", "%{$query}%"])
            ->limit($limit)
            ->get(['id', 'title', 'slug', 'category', 'difficulty_level', 'reading_time']);

        return response()->json(['articles' => $articles]);
    }

    /**
     * Get quick help suggestions.
     */
    public function quickHelp(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        // Get role-specific quick help articles
        $quickHelpTags = [
            'admin' => ['system-administration', 'user-management', 'system-settings'],
            'farm_manager' => ['daily-operations', 'task-management', 'operational-reports'],
            'veterinarian' => ['health-records', 'vaccination', 'treatment-protocols'],
            'milker' => ['milk-recording', 'production-tracking', 'equipment-care'],
            'accountant' => ['financial-recording', 'payroll-processing', 'financial-reports'],
            'user' => ['getting-started', 'basic-navigation', 'profile-management'],
        ];

        $tags = $quickHelpTags[$user->role] ?? ['getting-started'];

        $articles = HelpArticle::published()
            ->visibleToRole($user->role)
            ->where(function ($query) use ($tags) {
                foreach ($tags as $tag) {
                    $query->orWhereJsonContains('tags', $tag);
                }
            })
            ->orderBy('is_featured', 'desc')
            ->orderBy('views_count', 'desc')
            ->limit(8)
            ->get(['id', 'title', 'slug', 'difficulty_level', 'reading_time']);

        return response()->json(['articles' => $articles]);
    }

    /**
     * Update article helpful/not helpful counters.
     */
    private function updateArticleCounters(HelpArticle $article): void
    {
        $helpfulCount = HelpArticleFeedback::where('help_article_id', $article->id)
            ->where('is_helpful', true)
            ->count();

        $notHelpfulCount = HelpArticleFeedback::where('help_article_id', $article->id)
            ->where('is_helpful', false)
            ->count();

        $article->update([
            'helpful_count' => $helpfulCount,
            'not_helpful_count' => $notHelpfulCount,
        ]);
    }
}
