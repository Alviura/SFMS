<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilkStorage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'milk_storage';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tank_id',
        'tank_name',
        'capacity',
        'current_volume',
        'status',
        'storage_date',
        'storage_location',
        'batch_number',
        'quality_test_results',
        'user_id',
        'temperature',
        'last_cleaning_date',
        'cleaned_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'capacity' => 'decimal:2',
        'current_volume' => 'decimal:2',
        'temperature' => 'decimal:2',
        'last_cleaning_date' => 'date',
        'storage_date' => 'date',
    ];

    /**
     * Get the milk dispatches for this storage tank.
     */
    public function dispatches(): HasMany
    {
        return $this->hasMany(MilkDispatch::class, 'tank_id');
    }
    
    /**
     * Get the user who created this milk storage record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the milk records associated with this storage.
     */
    public function milkRecords(): HasMany
    {
        return $this->hasMany(MilkRecord::class);
    }

    /**
     * Get the available capacity of the tank.
     *
     * @return float
     */
    public function getAvailableCapacityAttribute(): float
    {
        return $this->capacity - $this->current_volume;
    }

    /**
     * Get the fill percentage of the tank.
     *
     * @return float
     */
    public function getFillPercentageAttribute(): float
    {
        if ($this->capacity == 0) {
            return 0;
        }
        return ($this->current_volume / $this->capacity) * 100;
    }

    /**
     * Check if the tank needs cleaning (e.g., if it's been more than 3 days since last cleaning).
     *
     * @return bool
     */
    public function getNeedsCleaningAttribute(): bool
    {
        if (!$this->last_cleaning_date) {
            return true;
        }
        return $this->last_cleaning_date->diffInDays(now()) > 3;
    }

    /**
     * Scope a query to only include tanks that need cleaning.
     */
    public function scopeNeedsCleaning($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('last_cleaning_date')
                ->orWhere('last_cleaning_date', '<=', now()->subDays(3));
        });
    }

    /**
     * Scope a query to only include tanks that are almost full (e.g., more than 90% full).
     */
    public function scopeAlmostFull($query, $percentage = 90)
    {
        return $query->whereRaw('(current_volume / capacity) * 100 >= ?', [$percentage]);
    }

    /**
     * Scope a query to only include tanks that are almost empty (e.g., less than 10% full).
     */
    public function scopeAlmostEmpty($query, $percentage = 10)
    {
        return $query->whereRaw('(current_volume / capacity) * 100 <= ?', [$percentage]);
    }
}
