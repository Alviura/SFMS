<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpArticleFeedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'help_article_id',
        'user_id',
        'is_helpful',
        'comment',
        'rating',
    ];

    protected $casts = [
        'is_helpful' => 'boolean',
    ];

    /**
     * Get the article this feedback belongs to.
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(HelpArticle::class, 'help_article_id');
    }

    /**
     * Get the user who gave this feedback.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get helpful feedback.
     */
    public function scopeHelpful($query)
    {
        return $query->where('is_helpful', true);
    }

    /**
     * Scope to get not helpful feedback.
     */
    public function scopeNotHelpful($query)
    {
        return $query->where('is_helpful', false);
    }

    /**
     * Scope to get feedback with comments.
     */
    public function scopeWithComments($query)
    {
        return $query->whereNotNull('comment');
    }

    /**
     * Scope to get feedback with ratings.
     */
    public function scopeWithRatings($query)
    {
        return $query->whereNotNull('rating');
    }
}
