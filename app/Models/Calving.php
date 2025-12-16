<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calving extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'dam_id',
        'insemination_id',
        'user_id',
        'calving_date',
        'calving_ease',
        'calf_gender',
        'calf_weight',
        'calf_tag_id',
        'is_alive',
        'is_retained_placenta',
        'notes',
        'assisted_by',
        'complications',
        'calf_status',
        'calving_status',
        'total_cost',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'calving_date' => 'date',
        'calf_weight' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'is_alive' => 'boolean',
        'is_retained_placenta' => 'boolean',
    ];

    /**
     * Get the dam (mother cow) that owns the calving record.
     */
    public function dam(): BelongsTo
    {
        return $this->belongsTo(Cow::class, 'dam_id');
    }

    /**
     * Get the insemination that resulted in this calving.
     */
    public function insemination(): BelongsTo
    {
        return $this->belongsTo(Insemination::class);
    }

    /**
     * Get the user that created the calving record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the calf record if it was registered as a new cow.
     */
    public function calf(): BelongsTo
    {
        return $this->belongsTo(Cow::class, 'calf_tag_id', 'tag_id');
    }

    /**
     * Scope a query to only include calvings with live calves.
     */
    public function scopeLiveCalves($query)
    {
        return $query->where('is_alive', true);
    }

    /**
     * Scope a query to only include calvings with retained placenta.
     */
    public function scopeRetainedPlacenta($query)
    {
        return $query->where('is_retained_placenta', true);
    }

    /**
     * Scope a query to only include calvings with a specific ease level.
     */
    public function scopeWithEase($query, $ease)
    {
        return $query->where('calving_ease', $ease);
    }

    /**
     * Scope a query to only include calvings with a specific calf gender.
     */
    public function scopeWithCalfGender($query, $gender)
    {
        return $query->where('calf_gender', $gender);
    }
}
