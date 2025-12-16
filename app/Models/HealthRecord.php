<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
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
        'health_record_id',
        'record_date',
        'symptoms',
        'diagnosis',
        'treatment',
        'notes',
        'status',
        'follow_up_date',
        'cost',
        'image_path',
        'record_type',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cost' => 'decimal:2',
        'record_date' => 'date',
        'date' => 'date',
        'follow_up_date' => 'date',
    ];
    
    /**
     * Get the date attribute (alias for record_date).
     *
     * @return \Illuminate\Support\Carbon|null
     */
    public function getDateAttribute()
    {
        return $this->record_date;
    }
    
    /**
     * Set the date attribute (maps to record_date).
     *
     * @param  mixed  $value
     * @return void
     */
    public function setDateAttribute($value)
    {
        $this->attributes['record_date'] = $value;
    }

    /**
     * Scope a query to only include completed health records.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    /**
     * Scope a query to only include resolved health records.
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }
    
    /**
     * Scope a query to only include active (not resolved) health records.
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'resolved');
    }

    /**
     * Get the user that created the health record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the cow that this health record belongs to.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Scope a query to only include records of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('record_type', $type);
    }

    /**
     * Scope a query to only include records with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include records that need follow-up.
     */
    public function scopeNeedsFollowUp($query)
    {
        return $query->whereNotNull('follow_up_date')
            ->where('follow_up_date', '>=', now())
            ->where('status', '!=', 'completed');
    }
}
