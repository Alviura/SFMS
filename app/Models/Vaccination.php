<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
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
        'vaccine_name',
        'vaccine_type',
        'batch_number',
        'administered_by',
        'cost',
        'vaccination_date',
        'next_vaccination_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cost' => 'decimal:2',
        'vaccination_date' => 'date',
        'next_vaccination_date' => 'date',
    ];

    /**
     * Get the cow that owns the vaccination record.
     */
    public function cow(): BelongsTo
    {
        return $this->belongsTo(Cow::class);
    }

    /**
     * Get the user that created the vaccination record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include vaccinations that are due.
     */
    public function scopeDue($query, $date = null)
    {
        $date = $date ?? now();
        return $query->whereNotNull('next_vaccination_date')
            ->where('next_vaccination_date', '<=', $date);
    }

    /**
     * Scope a query to only include vaccinations of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('vaccine_type', $type);
    }
}
