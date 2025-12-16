<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Insemination extends Model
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
        'bull_id',
        'bull_name',
        'bull_breed',
        'method',
        'technician_name',
        'cost',
        'insemination_date',
        'heat_date',
        'expected_pregnancy_check_date',
        'expected_calving_date',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cost' => 'decimal:2',
        'insemination_date' => 'date',
        'heat_date' => 'date',
        'expected_pregnancy_check_date' => 'date',
        'expected_calving_date' => 'date',
    ];

    /**
     * Get the cow that owns the insemination record.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the user that created the insemination record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the calving record associated with this insemination.
     */
    public function calving(): HasOne
    {
        return $this->hasOne(Calving::class);
    }

    /**
     * Scope a query to only include successful inseminations.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'successful');
    }

    /**
     * Scope a query to only include failed inseminations.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope a query to only include pending inseminations.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include inseminations that need pregnancy check.
     */
    public function scopeNeedsPregnancyCheck($query, $date = null)
    {
        $date = $date ?? now();
        return $query->where('status', 'pending')
            ->whereNotNull('expected_pregnancy_check_date')
            ->where('expected_pregnancy_check_date', '<=', $date);
    }
}
