<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cow extends Model
{
    use HasFactory, SoftDeletes;
    
    /**
     * Default cow image URL
     * 
     * @var string
     */
    const DEFAULT_IMAGE = 'https://placehold.co/400x300/brown/white?text=Cow';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tag_id',
        'name',
        'breed',
        'date_of_birth',
        'gender',
        'origin',
        'purchase_date',
        'purchase_price',
        'purchase_from',
        'color',
        'weight_at_birth',
        'parity',
        'current_weight',
        'dam_id',
        'sire_id',
        'status',
        'reproductive_status',
        'notes',
        'photo',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
        'current_weight' => 'decimal:2',
    ];

    /**
     * Get the cow's age in years
     *
     * @return int
     */
    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->diffInYears(now());
    }

    /**
     * Get the cow's weight records
     */
    public function weightRecords(): HasMany
    {
        return $this->hasMany(WeightRecord::class);
    }

    /**
     * Get the cow's health records
     */
    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    /**
     * Get the cow's vaccination records
     */
    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    /**
     * Get the cow's insemination records
     */
    public function inseminations(): HasMany
    {
        return $this->hasMany(Insemination::class);
    }

    /**
     * Get the cow's calving records
     */
    public function calvings(): HasMany
    {
        return $this->hasMany(Calving::class, 'dam_id');
    }

    /**
     * Get the cow's milk records
     */
    public function milkRecords(): HasMany
    {
        return $this->hasMany(MilkRecord::class);
    }

    /**
     * Get the cow's feeding records
     */
    public function feedingRecords(): HasMany
    {
        return $this->hasMany(FeedingRecord::class);
    }

    public function milkProductionTargets(): HasMany
    {
        return $this->hasMany(MilkProductionTarget::class);
    }
    
    /**
     * Get the cow's photo URL
     * 
     * @return string
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo ? asset('storage/' . $this->photo) : self::DEFAULT_IMAGE;
    }
}
