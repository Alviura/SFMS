<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feed extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'description',
        'unit',
        'cost_per_unit',
        'current_quantity',
        'minimum_quantity',
        'storage_location',
        'old_quantity_in_stock',
        'old_price_per_kg',
        'purchase_date',
        'expiry_date',
        'supplier',
        'protein_percentage',
        'fat_percentage',
        'fiber_percentage',
        'moisture_percentage',
        'nutritional_value',
        'notes',
        // 'status', // Will be added in a future migration
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'old_quantity_in_stock' => 'decimal:2',
        'old_price_per_kg' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
        'current_quantity' => 'decimal:2',
        'minimum_quantity' => 'decimal:2',
        'purchase_date' => 'date',
        'expiry_date' => 'date',
        'protein_percentage' => 'decimal:2',
        'fat_percentage' => 'decimal:2',
        'fiber_percentage' => 'decimal:2',
        'moisture_percentage' => 'decimal:2',
        'nutritional_value' => 'json',
    ];

    /**
     * Get the feeding records for this feed.
     */
    public function feedingRecords(): HasMany
    {
        return $this->hasMany(FeedingRecord::class);
    }

    /**
     * Get the total value of the feed in stock.
     *
     * @return float
     */
    public function getTotalValueAttribute(): float
    {
        return $this->current_quantity * $this->cost_per_unit;
    }

    /**
     * Check if the feed is expired.
     *
     * @return bool
     */
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    /**
     * Check if the feed is low in stock.
     *
     * @return bool
     */
    public function getIsLowInStockAttribute(): bool
    {
        return $this->current_quantity < $this->minimum_quantity;
    }

    /**
     * Scope a query to only include feeds of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include feeds that are expired.
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now());
    }

    /**
     * Scope a query to only include feeds that are expiring soon (e.g., within 30 days).
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    /**
     * Scope a query to only include feeds that are low in stock.
     */
    public function scopeLowInStock($query)
    {
        return $query->whereRaw('current_quantity < minimum_quantity');
    }

    // Status field will be added in a future migration
    // Commenting out status-related scopes for now
    
    // /**
    //  * Scope a query to only include feeds with 'available' status.
    //  */
    // public function scopeAvailable($query)
    // {
    //     return $query->where('status', 'available');
    // }

    // /**
    //  * Scope a query to only include feeds with 'low_stock' status.
    //  */
    // public function scopeLowStock($query)
    // {
    //     return $query->where('status', 'low_stock');
    // }

    // /**
    //  * Scope a query to only include feeds with 'out_of_stock' status.
    //  */
    // public function scopeOutOfStock($query)
    // {
    //     return $query->where('status', 'out_of_stock');
    // }

    // /**
    //  * Scope a query to only include feeds with 'expired' status.
    //  */
    // public function scopeExpiredStatus($query)
    // {
    //     return $query->where('status', 'expired');
    // }
}
