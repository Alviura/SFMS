<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MilkCollection extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'supplier_id',
        'user_id',
        'storage_id',
        'collection_id',
        'quantity',
        'fat_percentage',
        'snf_percentage',
        'density',
        'price_per_liter',
        'total_value',
        'rejected_quantity',
        'rejection_reason',
        'payment_status',
        'collection_center',
        'collection_route',
        'collector_name',
        'collection_date',
        'collection_time',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'decimal:2',
        'fat_percentage' => 'decimal:2',
        'snf_percentage' => 'decimal:2',
        'density' => 'decimal:2',
        'price_per_liter' => 'decimal:2',
        'total_value' => 'decimal:2',
        'rejected_quantity' => 'decimal:2',
        'collection_date' => 'date',
        'collection_time' => 'datetime:H:i',
    ];

    /**
     * Get the supplier that owns the milk collection.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(MilkSupplier::class, 'supplier_id');
    }

    /**
     * Get the user that created the milk collection.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the storage tank that the milk was added to.
     */
    public function storage(): BelongsTo
    {
        return $this->belongsTo(MilkStorage::class, 'storage_id');
    }

    /**
     * Get the payments for this milk collection.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class, 'milk_collection_id');
    }

    /**
     * Get the accepted quantity (total - rejected).
     *
     * @return float
     */
    public function getAcceptedQuantityAttribute(): float
    {
        return $this->quantity - $this->rejected_quantity;
    }

    /**
     * Get the amount paid for this collection.
     *
     * @return float
     */
    public function getAmountPaidAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Get the amount due for this collection.
     *
     * @return float
     */
    public function getAmountDueAttribute(): float
    {
        return $this->total_value - $this->amount_paid;
    }

    /**
     * Check if the collection is fully paid.
     *
     * @return bool
     */
    public function getIsFullyPaidAttribute(): bool
    {
        return $this->payment_status === 'paid' || $this->amount_due <= 0;
    }

    /**
     * Boot the model and set up event listeners.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($milkCollection) {
            if (empty($milkCollection->collection_id)) {
                $milkCollection->collection_id = static::generateCollectionId();
            }
        });
    }

    /**
     * Generate a unique collection ID.
     *
     * @return string
     */
    protected static function generateCollectionId(): string
    {
        $date = now()->format('Ymd');
        $prefix = 'MC-' . $date . '-';
        
        // Get the last collection ID for today
        $lastCollection = static::where('collection_id', 'like', $prefix . '%')
            ->orderBy('collection_id', 'desc')
            ->first();
        
        if ($lastCollection) {
            // Extract the sequence number and increment
            $lastSequence = (int) substr($lastCollection->collection_id, -4);
            $sequence = $lastSequence + 1;
        } else {
            $sequence = 1;
        }
        
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope a query to only include collections with a specific payment status.
     */
    public function scopeWithPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope a query to only include collections from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('collection_date', $date);
    }

    /**
     * Scope a query to only include collections from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('collection_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include collections from a specific center.
     */
    public function scopeFromCenter($query, $center)
    {
        return $query->where('collection_center', $center);
    }

    /**
     * Scope a query to only include collections from a specific route.
     */
    public function scopeFromRoute($query, $route)
    {
        return $query->where('collection_route', $route);
    }

    /**
     * Scope a query to only include collections with rejected milk.
     */
    public function scopeWithRejectedMilk($query)
    {
        return $query->where('rejected_quantity', '>', 0);
    }
}
