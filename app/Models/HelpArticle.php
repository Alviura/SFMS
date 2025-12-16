<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class HelpArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'category',
        'roles',
        'difficulty_level',
        'views_count',
        'helpful_count',
        'not_helpful_count',
        'is_featured',
        'is_published',
        'tags',
        'related_articles',
        'video_url',
        'attachments',
        'created_by',
        'updated_by',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'roles' => 'array',
        'tags' => 'array',
        'related_articles' => 'array',
        'attachments' => 'array',
        'published_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
            // Only set created_by if it's not already set and we have an authenticated user
            if (empty($article->created_by) && auth()->id()) {
                $article->created_by = auth()->id();
            }
        });

        static::updating(function ($article) {
            $article->updated_by = auth()->id();
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the user who created this article.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this article.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the feedback for this article.
     */
    public function feedback(): HasMany
    {
        return $this->hasMany(HelpArticleFeedback::class);
    }

    /**
     * Get the category this article belongs to.
     */
    public function categoryModel(): BelongsTo
    {
        return $this->belongsTo(HelpCategory::class, 'category', 'slug');
    }

    /**
     * Scope to get articles visible to a specific user role.
     */
    public function scopeVisibleToRole($query, $role)
    {
        return $query->where(function ($q) use ($role) {
            $q->whereNull('roles')
              ->orWhereJsonContains('roles', $role);
        });
    }

    /**
     * Scope to get published articles.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to search articles.
     */
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope to filter by category slug.
     */
    public function scopeCategory($query, $categorySlug)
    {
        if (!$categorySlug) {
            return $query;
        }

        return $query->where('category', $categorySlug);
    }

    /**
     * Scope to filter by difficulty level.
     */
    public function scopeDifficultyLevel($query, $difficultyLevel)
    {
        if (!$difficultyLevel) {
            return $query;
        }

        return $query->where('difficulty_level', $difficultyLevel);
    }

    /**
     * Check if user can view this article.
     */
    public function canBeViewedBy(User $user): bool
    {
        if (!$this->is_published) {
            return false;
        }

        if (is_null($this->roles) || empty($this->roles)) {
            return true;
        }

        return in_array($user->role, $this->roles);
    }

    /**
     * Increment view count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Get difficulty level badge class.
     */
    public function getDifficultyBadgeAttribute(): string
    {
        return match ($this->difficulty_level) {
            'beginner' => 'badge-success',
            'intermediate' => 'badge-warning',
            'advanced' => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Get reading time estimate.
     */
    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200)); // 200 words per minute
    }

    /**
     * Get helpfulness percentage.
     */
    public function getHelpfulnessPercentageAttribute(): float
    {
        $total = $this->helpful_count + $this->not_helpful_count;
        
        if ($total === 0) {
            return 0;
        }

        return round(($this->helpful_count / $total) * 100, 1);
    }

    /**
     * Get related articles.
     */
    public function getRelatedArticlesModels()
    {
        if (empty($this->related_articles)) {
            return collect();
        }

        return static::whereIn('id', $this->related_articles)
                    ->published()
                    ->visibleToRole(auth()->user()->role)
                    ->get();
    }
}
