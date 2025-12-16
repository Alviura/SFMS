<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MilkRecord extends Model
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
        'session',
        'quantity',
        'fat_percentage',
        'snf_percentage',
        'protein_percentage',
        'somatic_cell_count',
        'temperature',
        'is_contaminated',
        'milker_name',
        'record_date',
        'record_time',
        'notes',
        'storage_status',
        'milk_storage_id',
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
        'protein_percentage' => 'decimal:2',
        'temperature' => 'decimal:2',
        'is_contaminated' => 'boolean',
        'record_date' => 'date',
        'record_time' => 'datetime:H:i',
    ];

    /**
     * Get the cow that owns the milk record.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the user that created the milk record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the milk storage that this record belongs to.
     */
    public function milkStorage(): BelongsTo
    {
        return $this->belongsTo(MilkStorage::class);
    }

    /**
     * Scope a query to only include milk records from a specific session.
     */
    public function scopeSession($query, $session)
    {
        return $query->where('session', $session);
    }

    /**
     * Scope a query to only include milk records from a specific date.
     */
    public function scopeDate($query, $date)
    {
        return $query->where('record_date', $date);
    }

    /**
     * Scope a query to only include milk records from a date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('record_date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include contaminated milk records.
     */
    public function scopeContaminated($query)
    {
        return $query->where('is_contaminated', true);
    }

    /**
     * Scope a query to only include non-contaminated milk records.
     */
    public function scopeNotContaminated($query)
    {
        return $query->where('is_contaminated', false);
    }
}
