<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Crop extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'crop_id',
        'name',
        'scientific_name',
        'category',
        'type',
        'growing_days_min',
        'growing_days_max',
        'planting_instructions',
        'harvesting_instructions',
        'description',
        'expected_yield_min',
        'expected_yield_max',
        'yield_unit',
        'water_requirement',
        'optimal_temperature_min',
        'optimal_temperature_max',
        'optimal_ph_min',
        'optimal_ph_max',
        'nutrient_requirements',
        'pest_disease_info',
        'image_path',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'growing_days_min' => 'integer',
        'growing_days_max' => 'integer',
        'expected_yield_min' => 'decimal:2',
        'expected_yield_max' => 'decimal:2',
        'water_requirement' => 'decimal:2',
        'optimal_temperature_min' => 'decimal:2',
        'optimal_temperature_max' => 'decimal:2',
        'optimal_ph_min' => 'decimal:2',
        'optimal_ph_max' => 'decimal:2',
    ];

    /**
     * Get the user who created the crop.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the crop plantings for this crop.
     */
    public function cropPlantings(): HasMany
    {
        return $this->hasMany(CropPlanting::class);
    }

    /**
     * Get the average growing days.
     *
     * @return float|null
     */
    public function getAverageGrowingDaysAttribute(): ?float
    {
        if (!$this->growing_days_min && !$this->growing_days_max) {
            return null;
        }
        
        if (!$this->growing_days_min) {
            return (float) $this->growing_days_max;
        }
        
        if (!$this->growing_days_max) {
            return (float) $this->growing_days_min;
        }
        
        return ($this->growing_days_min + $this->growing_days_max) / 2;
    }

    /**
     * Get the average expected yield.
     *
     * @return float|null
     */
    public function getAverageExpectedYieldAttribute(): ?float
    {
        if (!$this->expected_yield_min && !$this->expected_yield_max) {
            return null;
        }
        
        if (!$this->expected_yield_min) {
            return (float) $this->expected_yield_max;
        }
        
        if (!$this->expected_yield_max) {
            return (float) $this->expected_yield_min;
        }
        
        return ($this->expected_yield_min + $this->expected_yield_max) / 2;
    }

    /**
     * Get the average optimal temperature.
     *
     * @return float|null
     */
    public function getAverageOptimalTemperatureAttribute(): ?float
    {
        if (!$this->optimal_temperature_min && !$this->optimal_temperature_max) {
            return null;
        }
        
        if (!$this->optimal_temperature_min) {
            return (float) $this->optimal_temperature_max;
        }
        
        if (!$this->optimal_temperature_max) {
            return (float) $this->optimal_temperature_min;
        }
        
        return ($this->optimal_temperature_min + $this->optimal_temperature_max) / 2;
    }

    /**
     * Get the average optimal pH.
     *
     * @return float|null
     */
    public function getAverageOptimalPhAttribute(): ?float
    {
        if (!$this->optimal_ph_min && !$this->optimal_ph_max) {
            return null;
        }
        
        if (!$this->optimal_ph_min) {
            return (float) $this->optimal_ph_max;
        }
        
        if (!$this->optimal_ph_max) {
            return (float) $this->optimal_ph_min;
        }
        
        return ($this->optimal_ph_min + $this->optimal_ph_max) / 2;
    }

    /**
     * Get the formatted growing days range.
     *
     * @return string|null
     */
    public function getGrowingDaysRangeAttribute(): ?string
    {
        if (!$this->growing_days_min && !$this->growing_days_max) {
            return null;
        }
        
        if (!$this->growing_days_min) {
            return "Up to {$this->growing_days_max} days";
        }
        
        if (!$this->growing_days_max) {
            return "At least {$this->growing_days_min} days";
        }
        
        return "{$this->growing_days_min} - {$this->growing_days_max} days";
    }

    /**
     * Get the formatted expected yield range.
     *
     * @return string|null
     */
    public function getExpectedYieldRangeAttribute(): ?string
    {
        if (!$this->expected_yield_min && !$this->expected_yield_max) {
            return null;
        }
        
        $unit = $this->yield_unit ?: '';
        
        if (!$this->expected_yield_min) {
            return "Up to {$this->expected_yield_max} {$unit}";
        }
        
        if (!$this->expected_yield_max) {
            return "At least {$this->expected_yield_min} {$unit}";
        }
        
        return "{$this->expected_yield_min} - {$this->expected_yield_max} {$unit}";
    }

    /**
     * Get the formatted optimal temperature range.
     *
     * @return string|null
     */
    public function getOptimalTemperatureRangeAttribute(): ?string
    {
        if (!$this->optimal_temperature_min && !$this->optimal_temperature_max) {
            return null;
        }
        
        if (!$this->optimal_temperature_min) {
            return "Up to {$this->optimal_temperature_max}°C";
        }
        
        if (!$this->optimal_temperature_max) {
            return "At least {$this->optimal_temperature_min}°C";
        }
        
        return "{$this->optimal_temperature_min} - {$this->optimal_temperature_max}°C";
    }

    /**
     * Get the formatted optimal pH range.
     *
     * @return string|null
     */
    public function getOptimalPhRangeAttribute(): ?string
    {
        if (!$this->optimal_ph_min && !$this->optimal_ph_max) {
            return null;
        }
        
        if (!$this->optimal_ph_min) {
            return "Up to pH {$this->optimal_ph_max}";
        }
        
        if (!$this->optimal_ph_max) {
            return "At least pH {$this->optimal_ph_min}";
        }
        
        return "pH {$this->optimal_ph_min} - {$this->optimal_ph_max}";
    }

    /**
     * Check if the crop is annual.
     *
     * @return bool
     */
    public function getIsAnnualAttribute(): bool
    {
        return $this->type === 'annual';
    }

    /**
     * Check if the crop is perennial.
     *
     * @return bool
     */
    public function getIsPerennialAttribute(): bool
    {
        return $this->type === 'perennial';
    }

    /**
     * Check if the crop is biennial.
     *
     * @return bool
     */
    public function getIsBiennialAttribute(): bool
    {
        return $this->type === 'biennial';
    }

    /**
     * Get the total number of plantings for this crop.
     *
     * @return int
     */
    public function getTotalPlantingsAttribute(): int
    {
        return $this->cropPlantings()->count();
    }

    /**
     * Get the total area planted with this crop.
     *
     * @return float
     */
    public function getTotalAreaPlantedAttribute(): float
    {
        return $this->cropPlantings()
            ->join('fields', 'crop_plantings.field_id', '=', 'fields.id')
            ->sum('fields.size');
    }

    /**
     * Get the average actual yield for this crop.
     *
     * @return float|null
     */
    public function getAverageActualYieldAttribute(): ?float
    {
        $totalHarvests = $this->cropPlantings()
            ->join('field_harvests', 'crop_plantings.id', '=', 'field_harvests.crop_planting_id')
            ->count();
            
        if ($totalHarvests === 0) {
            return null;
        }
        
        $totalYield = $this->cropPlantings()
            ->join('field_harvests', 'crop_plantings.id', '=', 'field_harvests.crop_planting_id')
            ->sum('field_harvests.quantity');
            
        return $totalYield / $totalHarvests;
    }

    /**
     * Scope a query to only include crops of a specific category.
     */
    public function scopeInCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to only include crops of a specific type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include annual crops.
     */
    public function scopeAnnual($query)
    {
        return $query->where('type', 'annual');
    }

    /**
     * Scope a query to only include perennial crops.
     */
    public function scopePerennial($query)
    {
        return $query->where('type', 'perennial');
    }

    /**
     * Scope a query to only include biennial crops.
     */
    public function scopeBiennial($query)
    {
        return $query->where('type', 'biennial');
    }

    /**
     * Scope a query to only include crops with a growing period less than or equal to the specified days.
     */
    public function scopeWithMaxGrowingDays($query, $days)
    {
        return $query->where(function ($query) use ($days) {
            $query->where('growing_days_min', '<=', $days)
                ->orWhere('growing_days_max', '<=', $days)
                ->orWhereNull('growing_days_min')
                ->orWhereNull('growing_days_max');
        });
    }

    /**
     * Scope a query to only include crops with a growing period greater than or equal to the specified days.
     */
    public function scopeWithMinGrowingDays($query, $days)
    {
        return $query->where(function ($query) use ($days) {
            $query->where('growing_days_min', '>=', $days)
                ->orWhere('growing_days_max', '>=', $days);
        });
    }

    /**
     * Scope a query to only include crops with an expected yield greater than or equal to the specified value.
     */
    public function scopeWithMinExpectedYield($query, $yield)
    {
        return $query->where(function ($query) use ($yield) {
            $query->where('expected_yield_min', '>=', $yield)
                ->orWhere('expected_yield_max', '>=', $yield);
        });
    }

    /**
     * Scope a query to only include crops created by a specific user.
     */
    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include active crops.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include inactive crops.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}
