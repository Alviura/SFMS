<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cow_id',
        'user_id',
        'feed_id',
        'quantity',
        'feeding_time',
        'feeding_date',
        'was_consumed',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'feeding_date' => 'date',
        'was_consumed' => 'boolean',
    ];

    /**
     * Get the cow that owns the feeding record.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the user that created the feeding record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the feed that was used in this feeding record.
     */
    public function feed(): BelongsTo
    {
        return $this->belongsTo(Feed::class);
    }

    /**
     * Get the cost of this feeding.
     *
     * @return float|null
     */
    public function getCostAttribute(): ?float
    {
        if (!$this->feed || !$this->feed->price_per_kg) {
            return null;
        }
        return $this->quantity * $this->feed->price_per_kg;
    }

    /**
     * Scope a query to only include feeding records from a specific time.
     */
    public function scopeTime($query, $time)
    {
        return $query->where('feeding_time', $time);
    }

    /**
     * Scope a query to only include feeding records from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('feeding_date', $date);
    }

    /**
     * Scope a query to only include feeding records from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('feeding_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include feeding records that were consumed.
     */
    public function scopeConsumed($query)
    {
        return $query->where('was_consumed', true);
    }

    /**
     * Scope a query to only include feeding records that were not consumed.
     */
    public function scopeNotConsumed($query)
    {
        return $query->where('was_consumed', false);
    }
}
